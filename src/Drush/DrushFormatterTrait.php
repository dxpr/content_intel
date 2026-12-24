<?php

declare(strict_types=1);

namespace Drupal\content_intel\Drush;

use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * Renders the output of a command with Drush's output formatters.
 *
 * This keeps every output format of Drush, and the wrapping of tables to the
 * width of the terminal, for the commands in Drush 12 and 13.
 */
trait DrushFormatterTrait {

  /**
   * {@inheritdoc}
   */
  protected function rowFormats(): array {
    return DrushFormatter::rowFormats();
  }

  /**
   * {@inheritdoc}
   */
  protected function renderData(InputInterface $input, OutputInterface $output, array $data): void {
    DrushFormatter::writeData($input, $output, $data);
  }

  /**
   * {@inheritdoc}
   */
  protected function renderRows(InputInterface $input, OutputInterface $output, array $rows): void {
    DrushFormatter::writeRows($input, $output, $rows, $this->fieldLabels);
  }

}
