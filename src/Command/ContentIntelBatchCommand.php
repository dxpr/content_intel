<?php

declare(strict_types=1);

namespace Drupal\content_intel\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * Collects intel for multiple entities.
 */
#[AsCommand(
  name: 'ci:batch',
  description: 'Batch collect intel for multiple entities.',
  aliases: ['cibt'],
)]
class ContentIntelBatchCommand extends ContentIntelCommandBase {

  /**
   * {@inheritdoc}
   */
  protected function configure(): void {
    $this
      ->addArgument('entity_type', InputArgument::REQUIRED, 'The entity type ID')
      ->addOption('bundle', NULL, InputOption::VALUE_OPTIONAL, 'Filter by bundle', '')
      ->addOption('ids', NULL, InputOption::VALUE_OPTIONAL, 'Comma-separated list of entity IDs', '')
      ->addOption('limit', NULL, InputOption::VALUE_OPTIONAL, 'Maximum entities (default: 10)', 10)
      ->addOption('plugins', NULL, InputOption::VALUE_OPTIONAL, 'Comma-separated list of plugins', '')
      ->addOption('format', NULL, InputOption::VALUE_OPTIONAL, 'Output format: json, yaml (default: json)', 'json')
      ->addExamples([
        'ci:batch node --bundle=article --limit=5' => 'Get intel for 5 articles',
        'ci:batch node --ids=1,2,3' => 'Get intel for specific nodes',
      ]);
  }

  /**
   * {@inheritdoc}
   */
  protected function execute(InputInterface $input, OutputInterface $output): int {
    $entity_type = $input->getArgument('entity_type');
    $plugins = $this->listOption($input, 'plugins');

    $ids = $this->listOption($input, 'ids');
    if (!$ids) {
      $ids = array_column($this->collector->listEntities(
        $entity_type,
        $input->getOption('bundle') ?: NULL,
        $this->intOption($input, 'limit'),
      ), 'id');
    }

    // Use bulk loading for better performance.
    $results = [];
    foreach ($this->collector->loadEntities($entity_type, $ids) as $entity) {
      $results[] = $this->collector->collectIntel($entity, [], $plugins);
    }

    $this->renderData($input, $output, $results);
    return self::SUCCESS;
  }

}
