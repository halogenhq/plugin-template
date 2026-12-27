# Contributing

Ask before a big change, in [Discussions](https://github.com/halogenhq/halogen/discussions). Add what users will notice to `CHANGELOG.md`, under `Unreleased`.

## Run the tests

The tests use SQLite. To use another database, name it in `DATABASE_URL`, or in `DB_CONNECTION` and `DB_DATABASE` for PHP.

Rust, in `rust/`:

```shell
cargo clippy --all-targets --features database-sqlite -- -D warnings
cargo test
DATABASE_URL=postgres://127.0.0.1/example cargo test
DATABASE_URL=mysql://root@127.0.0.1/example cargo test
DATABASE_URL=mariadb://root@127.0.0.1/example cargo test
```

Go, in `go/`:

```shell
go vet ./...
go test ./...
DATABASE_URL=postgres://127.0.0.1/example go test ./...
DATABASE_URL=mysql://root@127.0.0.1/example go test ./...
DATABASE_URL=mariadb://root@127.0.0.1/example go test ./...
```

PHP, from the root of the repository:

```shell
composer install
cd php
vendor/bin/pint
vendor/bin/phpstan analyse
vendor/bin/phpunit
DB_CONNECTION=pgsql DB_DATABASE=example vendor/bin/phpunit
DB_CONNECTION=mysql DB_DATABASE=example vendor/bin/phpunit
DB_CONNECTION=mariadb DB_DATABASE=example vendor/bin/phpunit
```

## Change the frontend

`ui/` holds the plugin's custom element and the schema of its props. After a change there, run:

```shell
cd ui
npm ci
npm test
npm run build
```

The build copies the result into `rust/`, `go/` and `php/`. Commit the copies, and don't edit them by hand. CI checks that they match.

## Release

1. Set the version in `rust/Cargo.toml` and `rust/Cargo.lock`, and give `CHANGELOG.md` a section for it, such as `## [1.2.3]`.
2. Merge to `main`, then push the tag:

```shell
git tag v1.2.3
git push origin v1.2.3
```

The `release` workflow publishes the crate, tags the Go module `go/v1.2.3` and waits until Packagist lists the PHP package. It publishes nothing if the changelog or the version doesn't match, if `Cargo.toml` patches a dependency, if `composer.json` takes Halogen from a branch, or if a package doesn't build.

### The first release

crates.io can only trust a workflow for a crate that exists. So publish the first version yourself, before you push its tag:

1. Run `cargo publish --locked --features database-sqlite` in `rust/` with an API token.
2. In the crate's settings on crates.io, add a trusted publisher with your repository, the workflow `release.yml` and the environment `release`.

Packagist reads the PHP package from the repository. [Submit it](https://packagist.org/packages/submit) once.
