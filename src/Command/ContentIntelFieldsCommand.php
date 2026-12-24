<?php

declare(strict_types=1);

namespace Drupal\content_intel\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * Lists fields for an entity type and bundle.
 */
#[AsCommand(
  name: 'ci:fields',
  description: 'List fields for an entity type and bundle.',
  aliases: ['cif'],
)]
class ContentIntelFieldsCommand extends ContentIntelCommandBase {

  /**
   * {@inheritdoc}
   */
  protected function configure(): void {
    $this
      ->addArgument('entity_type', InputArgument::REQUIRED, 'The entity type ID')
      ->addArgument('bundle', InputArgument::OPTIONAL, 'Optional bundle ID')
      ->addRowFormatOptions([
        'name' => 'Field Name',
        'label' => 'Label',
        'type' => 'Type',
        'required' => 'Required',
        'cardinality' => 'Cardinality',
      ], ['name', 'label', 'type'])
      ->addExamples([
        'ci:fields node article' => 'List fields for article nodes',
        'ci:fields user' => 'List base user fields',
      ]);
  }

  /**
   * {@inheritdoc}
   */
  protected function execute(InputInterface $input, OutputInterface $output): int {
    $this->renderRows($input, $output, $this->collector->getFields(
      $input->getArgument('entity_type'),
      $input->getArgument('bundle'),
    ));
    return self::SUCCESS;
  }

}
