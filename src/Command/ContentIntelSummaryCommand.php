<?php

declare(strict_types=1);

namespace Drupal\content_intel\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * Gets a summary view of an entity.
 */
#[AsCommand(
  name: 'ci:summary',
  description: 'Get a summary view of an entity (basic info only, no intel).',
  aliases: ['cis'],
)]
class ContentIntelSummaryCommand extends ContentIntelCommandBase {

  /**
   * {@inheritdoc}
   */
  protected function configure(): void {
    $this
      ->addArgument('entity_type', InputArgument::REQUIRED, 'The entity type ID')
      ->addArgument('entity_id', InputArgument::REQUIRED, 'The entity ID')
      ->addOption('format', NULL, InputOption::VALUE_OPTIONAL, 'Output format: json, yaml (default: yaml)', 'yaml')
      ->addExamples([
        'ci:summary node 1' => 'Get summary for node 1',
      ]);
  }

  /**
   * {@inheritdoc}
   */
  protected function execute(InputInterface $input, OutputInterface $output): int {
    $entity = $this->loadEntity($input->getArgument('entity_type'), $input->getArgument('entity_id'));
    $this->renderData($input, $output, $this->collector->getEntitySummary($entity));
    return self::SUCCESS;
  }

}
