# Halogen Example for Laravel PHP

The example plugin of [Halogen](https://halogenhq.dev), as `make:halogen-plugin` writes it. It shows a notice at the end of the sidebar.

## Install

You need Halogen 0.8 on Laravel 13.47 or later.

```shell
composer require halogen/example
```

Add the plugin to the panel, in its provider:

```php
use Halogen\Example\Example;

return Panel::make('admin')
    ->plugins([Example::make()]);
```

Then run `php artisan migrate`, which creates the plugin's table.

Laravel finds the plugin's service provider by itself.

## Compatibility

| halogen/halogen | halogen/example |
|---|---|
| 0.8 | 0.1 |

## Help

Ask in [Discussions](https://github.com/halogenhq/halogen/discussions). Report a vulnerability [privately](https://github.com/halogenhq/plugin-template/blob/main/SECURITY.md).

## License

[MIT](../LICENSE)
