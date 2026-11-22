# Changelog

## 3.0.0

The bundle presumes no provider: omnibridge/doctrine, the persistence bridge, is suggested.

### Changed

- `omnibridge/doctrine` moves from `require` to `suggest` (and `require-dev`); the bundle names no Doctrine ORM,
  DBAL or bridge class. No behaviour change.

### Added

- `tests/Kernel/WithoutSuggestedPackagesTest`: the bundle boots on its core.

## 2.0.1

- omnibridge/doctrine `^3.0|^4.0`: the bundle runs on omnibridge/doctrine 4.0 (dates read as `\DateTimeImmutable` in UTC) as on 3.x.

## 2.0.0

omnibase/newsletter: subscribers with double opt-in, campaigns sent in batches, a digest drafted from the site's news - on omnisense/omnibase 7.0's agnostic repositories (the finder language), any persistence behind them.
