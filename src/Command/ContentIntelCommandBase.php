<?php

declare(strict_types=1);

namespace Drupal\content_intel\Command;

use Drupal\Core\Entity\ContentEntityInterface;
use Drupal\content_intel\Service\ContentIntelCollectorInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Helper\Table;
use Symfony\Component\Console\Helper\TableStyle;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Yaml\Yaml;

/**
 * Base class for the Content Intelligence console commands.
 *
 * The commands are plain Symfony Console commands. They run in Drupal's own
 * console (vendor/bin/dr, Drupal 11.4+), where this class renders the output,
 * and through the thin subclasses in src/Drush/Commands in Drush 12 and 13,
 * where Drush's output formatters do.
 */
abstract class ContentIntelCommandBase extends Command {

  /**
   * Labels of the fields in each row, keyed by field name.
   *
   * @var array<string, string>
   */
  protected array $fieldLabels = [];

  /**
   * Constructs the command.
   *
   * @param \Drupal\content_intel\Service\ContentIntelCollectorInterface $collector
   *   The content intel collector service.
   */
  public function __construct(
    #[Autowire(service: 'content_intel.collector')]
    protected readonly ContentIntelCollectorInterface $collector,
  ) {
    parent::__construct();
  }

  /**
   * Adds help text built from usage examples.
   *
   * @param array<string, string> $examples
   *   Descriptions keyed by example command line.
   * @param string $intro
   *   Optional introduction shown above the examples.
   */
  protected function addExamples(array $examples, string $intro = ''): static {
    $lines = $intro !== '' ? [$intro, ''] : [];
    $lines[] = 'Examples:';
    foreach ($examples as $example => $description) {
      $lines[] = '  ' . $example;
      $lines[] = '      ' . $description;
    }
    return $this->setHelp(implode("\n", $lines));
  }

  /**
   * Adds the --format, --fields and --field options for rows of fields.
   *
   * @param array<string, string> $labels
   *   Field labels keyed by field name.
   * @param string[] $defaultFields
   *   Names of the fields shown by default; empty for all fields.
   */
  protected function addRowFormatOptions(array $labels, array $defaultFields = []): static {
    $this->fieldLabels = $labels;
    $available = array_map(fn ($name, $label) => "$label ($name)", array_keys($labels), $labels);
    return $this
      ->addOption('format', NULL, InputOption::VALUE_REQUIRED, 'Format the result data. Available formats: ' . implode(',', $this->rowFormats()), 'table')
      ->addOption('fields', NULL, InputOption::VALUE_REQUIRED, 'Available fields: ' . implode(', ', $available), $defaultFields ?: '')
      ->addOption('field', NULL, InputOption::VALUE_REQUIRED, 'Select just one field, and force format to *string*.', '');
  }

  /**
   * Gets the output formats available for rows of fields.
   *
   * @return string[]
   *   The format names.
   */
  protected function rowFormats(): array {
    return ['csv', 'json', 'list', 'string', 'table', 'tsv', 'yaml'];
  }

  /**
   * Gets the value of an integer option.
   *
   * An option given without a value counts as 1, as it did in Drush.
   */
  protected function intOption(InputInterface $input, string $name): int {
    return (int) ($input->getOption($name) ?? 1);
  }

  /**
   * Gets the value of an option that takes a comma-separated list.
   *
   * @return string[]
   *   The trimmed items.
   */
  protected function listOption(InputInterface $input, string $name): array {
    $value = (string) $input->getOption($name);
    return $value ? array_map('trim', explode(',', $value)) : [];
  }

  /**
   * Loads an entity, or fails when it does not exist.
   */
  protected function loadEntity(string $entity_type, string $entity_id): ContentEntityInterface {
    return $this->collector->loadEntity($entity_type, $entity_id)
      ?? throw new \InvalidArgumentException("Entity {$entity_type}/{$entity_id} not found.");
  }

  /**
   * Renders structured data as YAML or JSON.
   *
   * @param \Symfony\Component\Console\Input\InputInterface $input
   *   The input, with the --format option.
   * @param \Symfony\Component\Console\Output\OutputInterface $output
   *   The output.
   * @param array $data
   *   The data.
   */
  protected function renderData(InputInterface $input, OutputInterface $output, array $data): void {
    $format = (string) $input->getOption('format');
    $output->writeln(match ($format) {
      'json' => json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES),
      'yaml' => Yaml::dump($data, PHP_INT_MAX, 2),
      default => throw $this->unknownFormat($format, ['json', 'yaml']),
    });
  }

  /**
   * Renders rows of fields in the requested format.
   *
   * @param \Symfony\Component\Console\Input\InputInterface $input
   *   The input, with the --format, --fields and --field options.
   * @param \Symfony\Component\Console\Output\OutputInterface $output
   *   The output.
   * @param array<int|string, array<string, mixed>> $rows
   *   The rows, each keyed by field name.
   */
  protected function renderRows(InputInterface $input, OutputInterface $output, array $rows): void {
    $format = $input->getOption('field') ? 'string' : (string) $input->getOption('format');
    if (!in_array($format, $this->rowFormats(), TRUE)) {
      throw $this->unknownFormat($format, $this->rowFormats());
    }

    // Leave out fields that the rows do not have, such as the bundle of a user.
    $labels = array_intersect_key($this->selectedFields($input), reset($rows) ?: $this->fieldLabels);
    $names = array_keys($labels);
    $rows = array_map(fn ($row) => array_combine($names, array_map(fn ($name) => $row[$name] ?? NULL, $names)), $rows);

    switch ($format) {
      case 'json':
        $output->writeln((string) json_encode($rows, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        break;

      case 'yaml':
        $output->writeln(Yaml::dump($rows, PHP_INT_MAX, 2));
        break;

      case 'list':
        $output->writeln(implode("\n", array_keys($rows)));
        break;

      case 'csv':
        $output->write(array_map($this->csvLine(...), [$labels, ...array_values($rows)]));
        break;

      case 'table':
        $style = (new TableStyle())
          ->setHorizontalBorderChars('-')
          ->setVerticalBorderChars(' ')
          ->setDefaultCrossingChar(' ');
        (new Table($output))
          ->setStyle($style)
          ->setHeaders(array_values($labels))
          ->setRows(array_map(array_values(...), $rows))
          ->render();
        break;

      default:
        foreach ($rows as $row) {
          $output->writeln(implode("\t", array_map(fn ($value) => str_replace(["\t", "\n"], ['\t', '\n'], (string) $value), $row)));
        }
    }
  }

  /**
   * Gets the fields selected with --field or --fields.
   *
   * Fields are selected by name or label, with * as a wildcard.
   *
   * @return array<string, string>
   *   Labels of the selected fields, keyed by field name.
   */
  private function selectedFields(InputInterface $input): array {
    $requested = $input->getOption('field') ?: $input->getOption('fields');
    if (!$requested) {
      return $this->fieldLabels;
    }
    $selected = [];
    foreach (is_array($requested) ? $requested : explode(',', $requested) as $pattern) {
      $regex = '/^' . str_replace('\*', '.*', preg_quote($pattern, '/')) . '$/D';
      $matches = array_filter($this->fieldLabels, fn ($label, $name) => preg_match($regex, $name) || preg_match($regex, $label), ARRAY_FILTER_USE_BOTH);
      if (!$matches) {
        throw new \InvalidArgumentException("The requested field, '$pattern', is not defined.");
      }
      $selected += $matches;
    }
    return $selected;
  }

  /**
   * Formats one CSV line.
   */
  private function csvLine(array $values): string {
    $buffer = fopen('php://temp', 'r+');
    fputcsv($buffer, $values, ',', '"', '\\');
    rewind($buffer);
    $line = (string) stream_get_contents($buffer);
    fclose($buffer);
    return $line;
  }

  /**
   * Creates the exception for a format that does not exist.
   *
   * @param string $format
   *   The requested format.
   * @param string[] $formats
   *   The available formats.
   */
  private function unknownFormat(string $format, array $formats): \InvalidArgumentException {
    return new \InvalidArgumentException("The requested format, '$format', is not available. Available formats: " . implode(',', $formats));
  }

}
