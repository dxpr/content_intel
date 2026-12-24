<?php

declare(strict_types=1);

namespace Drupal\content_intel\Drush\Commands;

use Drupal\content_intel\Command\ContentIntelSummaryCommand as BaseCommand;
use Drupal\content_intel\Drush\DrushFormatterTrait;
use Drupal\Core\DependencyInjection\AutowireTrait;
use Symfony\Component\Console\Attribute\AsCommand;

/**
 * Makes ci:summary available to Drush 12 and 13.
 *
 * Drupal 11.4+ runs the parent class through vendor/bin/dr.
 */
#[AsCommand(
  name: 'ci:summary',
  description: 'Get a summary view of an entity (basic info only, no intel).',
  aliases: ['cis'],
)]
final class ContentIntelSummaryCommand extends BaseCommand {

  use AutowireTrait;
  use DrushFormatterTrait;

}
