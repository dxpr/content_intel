<?php

declare(strict_types=1);

namespace Drupal\content_intel\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * Lists available Content Intel plugins.
 */
#[AsCommand(
  name: 'ci:plugins',
  description: 'List available Content Intel plugins.',
  aliases: ['cip'],
)]
class ContentIntelPluginsCommand extends ContentIntelCommandBase {

  /**
   * {@inheritdoc}
   */
  protected function configure(): void {
    $this
      ->addRowFormatOptions([
        'id' => 'Plugin ID',
        'label' => 'Label',
        'description' => 'Description',
        'provider' => 'Provider',
        'available' => 'Available',
        'weight' => 'Weight',
      ], ['id', 'label', 'provider', 'available'])
      ->addExamples([
        'ci:plugins' => 'List all intel plugins',
        'ci:plugins --format=json' => 'Get plugins as JSON',
      ]);
  }

  /**
   * {@inheritdoc}
   */
  protected function execute(InputInterface $input, OutputInterface $output): int {
    $plugins = $this->collector->getPlugins();

    // Convert boolean to string for table display.
    foreach ($plugins as &$plugin) {
      $plugin['available'] = $plugin['available'] ? 'Yes' : 'No';
    }

    $this->renderRows($input, $output, $plugins);
    return self::SUCCESS;
  }

}
