<?php

declare(strict_types=1);

namespace Drupal\content_intel\Drush\Commands;

use Drupal\content_intel\Command\ContentIntelFieldsCommand as BaseCommand;
use Drupal\content_intel\Drush\DrushFormatterTrait;
use Drupal\Core\DependencyInjection\AutowireTrait;
use Symfony\Component\Console\Attribute\AsCommand;

/**
 * Makes ci:fields available to Drush 12 and 13.
 *
 * Drupal 11.4+ runs the parent class through vendor/bin/dr.
 */
#[AsCommand(
  name: 'ci:fields',
  description: 'List fields for an entity type and bundle.',
  aliases: ['cif'],
)]
final class ContentIntelFieldsCommand extends BaseCommand {

  use AutowireTrait;
  use DrushFormatterTrait;

}
