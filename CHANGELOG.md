# Changelog

All notable changes to this module are documented in this file.

The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).

> Draft generated from the module Git history; entries are commit messages,
> not user-facing release notes. Review before publication.

## [Unreleased]

### Changed

- Translated Romanian changelog text into English.

## [1.2.6] - 2026-10-19

### Changed

- Requires SMCstylus Main Core 1.8.4 or later: before 1.7.5 Main Core writes no module log in production mode, errors included, and before 1.8.3 the About page links documentation and support to a site that does not exist yet.

## [1.2.5] - 2026-10-19

### Changed

- PHP support is stated as 8.1 – 8.2, the versions Magento 2.4.6 supports; it said 8.3, which needs Magento 2.4.7 or later.

## [1.2.4] - 2026-10-19

### Changed

- The documentation and support links in `composer.json`, the README and the module catalogue point at the GitHub repository: its README and its issues.

## [1.2.3] - 2026-10-19

### Changed

- File headers give the author with email, website and the module's GitHub repository, in one format; the per-file `@version` tags, which no longer matched the module version, and the repeated feature lists are gone.
- The changelog, issues and home page links in `composer.json`, the README and the module catalogue point at the GitHub repository.

### Fixed

- `composer.json` held a copy of the `support` block inside each author.

## [1.2.2] - 2026-10-19

### Fixed

- `composer.json` requires SMCstylus Main Core 1.7.0 or later, the version that provides the shared Help page this module uses (it asked for 1.6.0).

## [1.2.1] - 2026-10-18

### Added

- A warning in `var/log/smcstylus_stagingbridge.log` when a `*.localhost` request cannot be pinned to the host gateway, which used to fail without a trace.

## [1.2.0] - 2026-10-18

### Fixed

- The plugin set `CURLOPT_RESOLVE` with `setOptions()`, which replaces every option the
  calling module had set on the client (timeouts, TLS or redirect settings); it now adds the
  option with `setOption()` and leaves the caller's own untouched.
- Bare `localhost` is no longer pinned to the host gateway: inside the container it means
  the container itself. Only `*.localhost` names are.

### Added

- Translations: en, ro, fr, de, it (`xx.csv` and `xx_XX.csv`).
- `Test/check-loopback-resolver.php`, a self-check run in the stage container.

### Changed

- README and Help no longer promise an About-page status report that does not exist.
- Correct tested Magento version (2.4.6-p15), magento2-* repository naming and links.

## [1.1.1] - 2026-09-16

### Changed

- Unify admin page titles

## [1.1.0] - 2026-09-16

### Changed

- Add shared Help page

## [1.0.2] - 2026-09-16

### Added

- About page on the shared SMCstylus layout

## [1.0.1] - 2026-09-16

### Added

- Reach neighbouring .localhost services from the container

### Changed

- Relicense under MIT

