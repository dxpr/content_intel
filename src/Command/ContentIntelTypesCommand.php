<?php

declare(strict_types=1);

namespace Drupal\content_intel\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * Lists available entity types.
 */
#[AsCommand(
  name: 'ci:types',
  description: 'List available entity types.',
  aliases: ['cit'],
)]
class ContentIntelTypesCommand extends ContentIntelCommandBase {

  /**
   * {@inheritdoc}
   */
  protected function configure(): void {
    $this
      ->addRowFormatOptions([
        'id' => 'ID',
        'label' => 'Label',
        'bundle_entity_type' => 'Bundle Type',
      ], ['id', 'label'])
      ->addExamples([
        'ci:types' => 'List all content entity types',
        'ci:types --format=json' => 'Get entity types as JSON',
      ]);
  }

  /**
   * {@inheritdoc}
   */
  protected function execute(InputInterface $input, OutputInterface $output): int {
    $this->renderRows($input, $output, $this->collector->getEntityTypes());
    return self::SUCCESS;
  }

}
