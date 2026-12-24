<?php

declare(strict_types=1);

namespace Drupal\content_intel\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * Lists bundles for an entity type.
 */
#[AsCommand(
  name: 'ci:bundles',
  description: 'List bundles for an entity type.',
  aliases: ['cib'],
)]
class ContentIntelBundlesCommand extends ContentIntelCommandBase {

  /**
   * {@inheritdoc}
   */
  protected function configure(): void {
    $this
      ->addArgument('entity_type', InputArgument::REQUIRED, 'The entity type ID')
      ->addRowFormatOptions([
        'id' => 'Bundle ID',
        'label' => 'Label',
      ])
      ->addExamples([
        'ci:bundles node' => 'List all node bundles',
        'ci:bundles taxonomy_term --format=json' => 'Get taxonomy vocabularies as JSON',
      ]);
  }

  /**
   * {@inheritdoc}
   */
  protected function execute(InputInterface $input, OutputInterface $output): int {
    $this->renderRows($input, $output, $this->collector->getBundles($input->getArgument('entity_type')));
    return self::SUCCESS;
  }

}
