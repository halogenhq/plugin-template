# Halogen plugin template

This is what `make:halogen-plugin` writes: a complete plugin for [Halogen](https://halogenhq.dev), with its code, its tests and its workflows for GitHub. Read it to see how a plugin is laid out.

## Start your own plugin

Run the command in your application instead of copying this repository. It uses your plugin's name everywhere.

Laravel Rust:

```shell
laravel make:halogen-plugin LinkChecker --crate --element --repository https://github.com/acme/halogen-link-checker
```

Laravel Go:

```shell
laravel make:halogen-plugin LinkChecker --module --element --repository https://github.com/acme/halogen-link-checker
```

Laravel PHP:

```shell
php artisan make:halogen-plugin LinkChecker --package --element --vendor acme --repository https://github.com/acme/acme-halogen-link-checker
```

It writes the plugin under `packages/`. Add `--migration` if your plugin has a table.

Publishing a plugin takes you from there to the first release, in [Rust](https://halogenhq.dev/rust/docs/0.x/plugins/publish-a-plugin), in [Go](https://halogenhq.dev/go/docs/0.x/plugins/publish-a-plugin) and in [PHP](https://halogenhq.dev/php/docs/0.x/plugins/publish-a-plugin).

## What is in it

| Path | Contents |
|---|---|
| [`rust/`](rust/README.md) | The crate, `halogen-example` |
| [`go/`](go/README.md) | The Go module, `github.com/halogenhq/halogen-example/go` |
| [`php/`](php/README.md) | The Composer package, `halogen/example`, whose `composer.json` is at the root |
| `ui/` | The custom element and the schema of its props, which the build copies into each package |
| `.github/workflows/` | The tests, the [plugin directory](https://github.com/halogenhq/plugins)'s check and the release |

[CONTRIBUTING.md](CONTRIBUTING.md) has the commands to test, build and release.

## Help

Ask in [Discussions](https://github.com/halogenhq/halogen/discussions), or report a vulnerability [privately](SECURITY.md).

## License

[MIT](LICENSE)
