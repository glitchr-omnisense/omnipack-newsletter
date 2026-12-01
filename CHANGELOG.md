# Changelog

## 3.1.0

- The back office's actions are pages of their own (omnipack/admin 2.2's `#[CrudAction]`, required):
  `Controller\Admin\Campaign\Test`, `Send` and `Subscriber\Export`, each with the services it uses.
  `CampaignCrudController::setNewsletterServices()` takes the site's languages alone;
  `SubscriberCrudController::setNewsletterServices()` is gone. Routes, addresses, tokens and permissions unchanged.
Doctrine is the site's choice: the bundle requires no Doctrine package and runs on omnibridge/eloquent as on
omnibridge/doctrine (omnisense/omnibase 7.2, omnibridge/symfony 3.2). Nothing changes in its code.

- `doctrine/orm` and `doctrine/doctrine-bundle` leave `require` (they stay in `require-dev` for the Doctrine half of
  the suite). A site on Doctrine requires them itself, with `omnibridge/doctrine`; one on Eloquent requires
  `omnibridge/eloquent` and makes its tables with `omnibridge:schema:create` (`omnibridge:schema:update --force` after
  an upgrade). `omnisense/omnibase` `^7.2`, `omnibridge/symfony` `^3.2`; both bridges suggested.
- Tested without Doctrine: `tests/Kernel/WithoutDoctrineTest` boots the bundle on `Base\Testing\PackageKernel`, Doctrine's namespaces
  absent, makes the schema with `omnibridge:schema:create` and writes and reads a subscriber.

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
