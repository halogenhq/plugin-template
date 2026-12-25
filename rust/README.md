# Halogen Example for Laravel Rust

The example plugin of [Halogen](https://halogenhq.dev), as `make:halogen-plugin` writes it. It shows a notice at the end of the sidebar.

## Install

You need Halogen 0.6 on Laravel 0.5.

```shell
cargo add halogen-example
```

Add the plugin to the panel, in `src/admin/mod.rs`:

```rust
Panel::new(AdminPolicy::view_panel)
    .plugin::<halogen_example::Example>()
```

Then run `migrate`, which creates the plugin's tables.

The plugin registers its own service provider, so don't add it yourself.

## Options

The example has no options. A plugin of yours adds each one as a field of its config, with its environment variable, such as `#[env("EXAMPLE_ENABLED", default = true)]`, and lists it here.

## Compatibility

| halogen | halogen-example |
|---|---|
| 0.6 | 0.1 |

## Help

Ask in [Discussions](https://github.com/halogenhq/halogen/discussions). Report a vulnerability [privately](https://github.com/halogenhq/plugin-template/blob/main/SECURITY.md).

## License

[MIT](LICENSE)
