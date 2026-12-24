<?php

declare(strict_types=1);

namespace Drupal\content_intel\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * Gets full intelligence data for an entity.
 */
#[AsCommand(
  name: 'ci:entity',
  description: 'Get full intelligence data for an entity.',
  aliases: ['cie'],
)]
class ContentIntelEntityCommand extends ContentIntelCommandBase {

  /**
   * {@inheritdoc}
   */
  protected function configure(): void {
    $this
      ->addArgument('entity_type', InputArgument::REQUIRED, 'The entity type ID')
      ->addArgument('entity_id', InputArgument::REQUIRED, 'The entity ID')
      ->addOption('fields', NULL, InputOption::VALUE_OPTIONAL, 'Comma-separated list of fields to include', '')
      ->addOption('plugins', NULL, InputOption::VALUE_OPTIONAL, 'Comma-separated list of plugins to use', '')
      ->addOption('format', NULL, InputOption::VALUE_OPTIONAL, 'Output format: json, yaml (default: yaml)', 'yaml')
      ->addExamples([
        'ci:entity node 1' => 'Get intel for node 1',
        'ci:entity node 1 --fields=title,body --format=json' => 'Get specific fields as JSON',
        'ci:entity node 1 --plugins=statistics,content_translation' => 'Use only specific plugins',
      ], 'Returns entity fields and data from all applicable intel plugins.');
  }

  /**
   * {@inheritdoc}
   */
  protected function execute(InputInterface $input, OutputInterface $output): int {
    $entity = $this->loadEntity($input->getArgument('entity_type'), $input->getArgument('entity_id'));
    $this->renderData($input, $output, $this->collector->collectIntel(
      $entity,
      $this->listOption($input, 'fields'),
      $this->listOption($input, 'plugins'),
    ));
    return self::SUCCESS;
  }

}
