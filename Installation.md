# Installation

Require the ``republique-et-canton-de-geneve/menu-bundle`` package in your composer.json and update your dependencies:
```
composer require republique-et-canton-de-geneve/menu-bundle
```


The bundle should be automatically enabled by Symfony Flex. If you don't use Flex, you'll need to manually enable the bundle by adding the following line in the config/bundles.php file of your project:

```
<?php
// config/bundles.php

return [
    // ...
    EtatGeneve\MenuBundle\MenuBundle::class => ['all' => true],
    // ...
];
```

Add your config file menu.yaml in config/packages

A example of menu.yaml
```
---
menu:
  menus:
    main:
      class: App\Menu\Menu
    admin:
      class: App\Menu\MenuAdmin
...
```