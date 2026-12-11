# Response Filter Bundle

[![Latest Stable Version](https://poser.pugx.org/hengebytes/response-filter-bundle/v/stable.svg)](https://packagist.org/packages/hengebytes/response-filter-bundle)
[![Total Downloads](https://poser.pugx.org/hengebytes/response-filter-bundle/downloads.svg)](https://packagist.org/packages/hengebytes/response-filter-bundle)
[![License](https://poser.pugx.org/hengebytes/response-filter-bundle/license.svg)](https://packagist.org/packages/hengebytes/response-filter-bundle)

This bundle provides a way to filter the response of async web services core bundle.


## Add the bundle to your Kernel

```php
// config/bundles.php
return [
    // ...
    Hengebytes\ResponseFilterBundle\HBResponseFilterBundle::class => ['all' => true],
];
```

## Doctrine mapping
The rules are stored in the `ResponseFilterRule` entity. DoctrineBundle 3 does not map bundle entities automatically:
```yaml
# config/packages/doctrine.yaml
doctrine:
    orm:
        mappings:
            HBResponseFilterBundle:
                type: attribute
                is_bundle: false
                dir: '%kernel.project_dir%/vendor/hengebytes/response-filter-bundle/src/Entity'
                prefix: 'Hengebytes\ResponseFilterBundle\Entity'
```

## Middleware priority
The filter runs as response middleware with `#[AsTaggedItem(priority: 180)]`: after the response is parsed (220) and
logged (210), before it is stored in the cache (-200). So the log has the original response and the cache the filtered one.

## Generate migration
```bash
php bin/console doctrine:migrations:diff
php bin/console doctrine:migrations:migrate
```

## Routes
```yaml
# config/routes/hb_response_filter.yaml
hb_response_filter:
    resource: '@HBResponseFilterBundle/Resources/config/routes.yaml'
    prefix: /admin
```

## Assets
```bash
php bin/console assets:install --symlink
```

## Override templates
```bash
php bin/console make:twig:template templates/bundles/HBResponseFilterBundle
```
or manually create the file `templates/bundles/HBResponseFilterBundle/layout.html.twig`
