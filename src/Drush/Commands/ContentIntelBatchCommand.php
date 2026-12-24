<?php

declare(strict_types=1);

namespace Drupal\content_intel\Drush\Commands;

use Drupal\content_intel\Command\ContentIntelBatchCommand as BaseCommand;
use Drupal\content_intel\Drush\DrushFormatterTrait;
use Drupal\Core\DependencyInjection\AutowireTrait;
use Symfony\Component\Console\Attribute\AsCommand;

/**
 * Makes ci:batch available to Drush 12 and 13.
 *
 * Drupal 11.4+ runs the parent class through vendor/bin/dr.
 */
#[AsCommand(
  name: 'ci:batch',
  description: 'Batch collect intel for multiple entities.',
  aliases: ['cibt'],
)]
final class ContentIntelBatchCommand extends BaseCommand {

  use AutowireTrait;
  use DrushFormatterTrait;

}
