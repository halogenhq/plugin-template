# Halogen Example for Laravel Go

The example plugin of [Halogen](https://halogenhq.dev), as `make:halogen-plugin` writes it. It shows a notice at the end of the sidebar.

## Install

You need Halogen 0.6 on Laravel 0.5.

```shell
go get github.com/halogenhq/halogen-example/go
```

Add the plugin to the panel, in `admin/panel.go`:

```go
import example "github.com/halogenhq/halogen-example/go"

halogen.NewPanel("admin", viewPanel).
	Plugins(example.New[models.User]())
```

Then run `migrate`, which creates the plugin's tables.

The panel installs the settings and the migrations, so don't list the package yourself.

## Options

The example has no options. A plugin of yours adds each one as a field of `Config`, reads it in `configFrom`, such as `env.Bool("EXAMPLE_ENABLED", true)`, and lists it here. `example.ConfigOf(ctx)` returns them.

## Compatibility

| halogen | halogen-example |
|---|---|
| 0.6 | 0.1 |

## Help

Ask in [Discussions](https://github.com/halogenhq/halogen/discussions). Report a vulnerability [privately](https://github.com/halogenhq/plugin-template/blob/main/SECURITY.md).

## License

[MIT](../LICENSE)
