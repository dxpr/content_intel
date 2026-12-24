<?php

declare(strict_types=1);

namespace Drupal\content_intel\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * Lists entities of a given type.
 */
#[AsCommand(
  name: 'ci:list',
  description: 'List entities of a given type.',
  aliases: ['cil'],
)]
class ContentIntelListCommand extends ContentIntelCommandBase {

  /**
   * {@inheritdoc}
   */
  protected function configure(): void {
    $this
      ->addArgument('entity_type', InputArgument::REQUIRED, 'The entity type ID')
      ->addArgument('bundle', InputArgument::OPTIONAL, 'Optional bundle to filter by')
      ->addOption('limit', NULL, InputOption::VALUE_OPTIONAL, 'Maximum entities to return (default: 50)', 50)
      ->addOption('offset', NULL, InputOption::VALUE_OPTIONAL, 'Offset for pagination (default: 0)', 0)
      ->addRowFormatOptions([
        'id' => 'ID',
        'uuid' => 'UUID',
        'label' => 'Label',
        'bundle' => 'Bundle',
        'langcode' => 'Language',
      ], ['id', 'label', 'bundle'])
      ->addExamples([
        'ci:list node' => 'List all nodes',
        'ci:list node article --limit=10' => 'List 10 articles',
        'ci:list taxonomy_term tags --format=json' => 'List tags as JSON',
      ]);
  }

  /**
   * {@inheritdoc}
   */
  protected function execute(InputInterface $input, OutputInterface $output): int {
    $this->renderRows($input, $output, $this->collector->listEntities(
      $input->getArgument('entity_type'),
      $input->getArgument('bundle'),
      $this->intOption($input, 'limit'),
      $this->intOption($input, 'offset'),
    ));
    return self::SUCCESS;
  }

}
