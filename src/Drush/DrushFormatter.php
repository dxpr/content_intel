<?php

declare(strict_types=1);

namespace Drupal\content_intel\Drush;

use Consolidation\OutputFormatters\FormatterManager;
use Consolidation\OutputFormatters\Options\FormatterOptions;
use Consolidation\OutputFormatters\StructuredData\RowsOfFields;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Terminal;

/**
 * Writes command output with the output formatters that come with Drush.
 */
final class DrushFormatter {

  /**
   * Gets the output formats available for rows of fields.
   *
   * @return string[]
   *   The format names.
   */
  public static function rowFormats(): array {
    $manager = new FormatterManager();
    $manager->addDefaultFormatters();
    return $manager->validFormats(RowsOfFields::class);
  }

  /**
   * Writes structured data.
   *
   * @param \Symfony\Component\Console\Input\InputInterface $input
   *   The input, with the --format option.
   * @param \Symfony\Component\Console\Output\OutputInterface $output
   *   The output.
   * @param array $data
   *   The data.
   */
  public static function writeData(InputInterface $input, OutputInterface $output, array $data): void {
    (new FormatterManager())->write($output, (string) $input->getOption('format'), $data, new FormatterOptions([], $input->getOptions()));
  }

  /**
   * Writes rows of fields.
   *
   * @param \Symfony\Component\Console\Input\InputInterface $input
   *   The input, with the --format, --fields and --field options.
   * @param \Symfony\Component\Console\Output\OutputInterface $output
   *   The output.
   * @param array $rows
   *   The rows, each keyed by field name.
   * @param array<string, string> $labels
   *   Field labels keyed by field name.
   */
  public static function writeRows(InputInterface $input, OutputInterface $output, array $rows, array $labels): void {
    $options = new FormatterOptions([
      FormatterOptions::FIELD_LABELS => $labels,
      FormatterOptions::TERMINAL_WIDTH => (new Terminal())->getWidth(),
    ], $input->getOptions());
    $format = $input->getOption('field') ? 'string' : (string) $input->getOption('format');
    (new FormatterManager())->write($output, $format, new RowsOfFields($rows), $options);
  }

}
