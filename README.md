> **Content Intelligence** is a Drupal module by [DXPR](https://dxpr.com) that
> provides CLI and API access to Drupal entity data, making site content
> available to AI coding assistants and automation pipelines.
> By [DXPR](https://dxpr.com).
>
> [Getting Started](https://dxpr.com/c/marketing-cms) |
> [Pricing](https://dxpr.com/pricing) |
> [Try Free Demo](https://try.dxpr.com)

# Content Intelligence - Drupal Entity Data and Analytics CLI for AI Tools

Provides CLI access to entity data and intelligence from multiple sources.

## Features

- **Entity Agnostic**: Works with all content entity types
- **Plugin System**: Extensible architecture using PHP 8 Attributes
- **Drush Commands**: Full CLI access for AI tool consumption
- **Built-in Integrations**: Statistics and Content Translation plugins included
- **Contrib Integrations**: Plugins for Analyze and AI Social Posts modules

## Installation

```bash
composer require drupal/content_intel
drush en content_intel
```

## Configuration

Visit `/admin/config/content/content-intel` to enable/disable plugins.

## Drush Commands

On Drupal 12 use Drupal's own console instead, because Drush 15 does not load
the commands of modules. The commands, aliases and options are the same:
`vendor/bin/dr ci:types`.

### Discovery Commands

```bash
# List all content entity types
drush ci:types
drush ci:types --format=json

# List bundles for an entity type
drush ci:bundles node
drush ci:bundles taxonomy_term --format=json

# List fields for an entity type/bundle
drush ci:fields node article
drush ci:fields user

# List available intel plugins
drush ci:plugins
drush ci:plugins --format=json
```

### Entity Commands

```bash
# List entities
drush ci:list node
drush ci:list node article --limit=10
drush ci:list taxonomy_term tags --format=json

# Get full intel for a single entity
drush ci:entity node 1
drush ci:entity node 1 --format=json
drush ci:entity node 1 --fields=title,body
drush ci:entity node 1 --plugins=statistics,content_translation

# Get entity summary (basic info only)
drush ci:summary node 1

# Batch collect intel for multiple entities
drush ci:batch node --bundle=article --limit=5 --format=json
drush ci:batch node --ids=1,2,3 --plugins=statistics
```

## Plugin System

### Creating a Plugin

Create a class in `src/Plugin/ContentIntel/` with the attribute:

```php
<?php

namespace Drupal\mymodule\Plugin\ContentIntel;

use Drupal\content_intel\Attribute\ContentIntel;
use Drupal\content_intel\ContentIntelPluginBase;
use Drupal\Core\Entity\ContentEntityInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;

/**
 * Example ContentIntel plugin.
 */
#[ContentIntel(
  id: 'my_plugin',
  label: new TranslatableMarkup('My Plugin'),
  description: new TranslatableMarkup('Description here.'),
  entity_types: ['node'],
  weight: 50,
)]
class MyPlugin extends ContentIntelPluginBase {

  /**
   * {@inheritdoc}
   */
  public function isAvailable(): bool {
    return TRUE;
  }

  /**
   * {@inheritdoc}
   */
  public function applies(ContentEntityInterface $entity): bool {
    return TRUE;
  }

  /**
   * {@inheritdoc}
   */
  public function collect(ContentEntityInterface $entity): array {
    return [
      'metric' => 123,
      'status' => 'active',
    ];
  }

}
```

### Built-in Plugins

- **statistics**: Page view counts from Statistics module (nodes only)
- **content_translation**: Translation status and coverage

### Contrib Plugins

- **analyze**: Analysis data from Analyze module plugins
- **ai_social_posts**: Social media posts linked to nodes

## Service API

Other modules can use the collector service directly:

```php
$collector = \Drupal::service('content_intel.collector');

// Get entity types.
$types = $collector->getEntityTypes();

// Get bundles.
$bundles = $collector->getBundles('node');

// Get fields.
$fields = $collector->getFields('node', 'article');

// List entities.
$entities = $collector->listEntities('node', 'article', limit: 10);

// Load and analyze entity.
$entity = $collector->loadEntity('node', 1);
$intel = $collector->collectIntel($entity);

// Get available plugins.
$plugins = $collector->getPlugins();
```

## Requirements

- Drupal 10.3+, 11.x or 12.x
- PHP 8.1+

## Optional Integrations

- **Statistics module**: Enables view count tracking
- **Content Translation module**: Enables translation status
- **Analyze module**: Enables content analysis plugins
- **AI Social Posts module**: Enables social post tracking

## Related Modules

- [Analyze](https://www.drupal.org/project/analyze) - Content analysis framework for Drupal. Content Intelligence includes a contrib plugin that surfaces Analyze data through its CLI and API
- [AI Social Posts](https://www.drupal.org/project/ai_social_posts) - AI-generated social media posts. Content Intelligence includes a contrib plugin that exposes social post data linked to content entities
- [Statistics](https://www.drupal.org/project/statistics) - Core module for page view tracking. Content Intelligence ships a built-in plugin that collects view counts for nodes
- [Content Translation](https://www.drupal.org/docs/8/core/modules/content-translation) - Core module for multilingual content. Content Intelligence ships a built-in plugin that reports translation coverage and missing languages
- [Drush Webmaster](https://www.drupal.org/project/drush_webmaster) - AI-assisted Drupal site management via Drush. Can consume Content Intelligence's JSON output to make data-driven content decisions
