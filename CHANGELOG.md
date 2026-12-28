# Changelog — waffle-commons/event-dispatcher

All notable changes to this component are documented in this file.
The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and the project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).
Released in lockstep with the Waffle Commons umbrella tag.

## [Unreleased]

### Security
- S-B1-02 (MEDIUM, queue).
- S-B1-07 (LOW, queue).
- S-B1-08 (LOW, queue).
- S-A03-04 (LOW, event-dispatcher).
- Second audit, S-A03-01 (MEDIUM, skeleton).

### Fixed
- `EventDispatcher` checks `isPropagationStopped()` before each listener, as PSR-14 requires: an event stopped before it is dispatched no longer reaches the first listener.
- M-console-ops-02: a listener registered on an interface the event implements now fires (class, then parents, then interfaces); `#[AsEventListener]` gains an optional `method` for class-level handlers (else `__invoke`, else the only public method), and an attribute that resolves to no single handler or event type throws `InvalidListenerException` at registration instead of being skipped.
- M-console-ops-14: `EventDispatcher::dispatch()` narrows each listener natively and throws `InvalidListenerException` for a value that is not callable, which removes its `invalid-callable` Mago suppression; `ListenerProvider::getListenersForEvent()` returns a native `array`, documented as `list<callable>`. Two suppressions are left, both inherent to the PSR-14 1.0.0 `iterable[callable]` docblock: `invalid-iterator` and `mixed-assignment` in the dispatcher, re-measured against Mago 1.59 and 1.61 (a typed `@var`, an `is_iterable()` guard, a `Traversable` ternary and an `(array)` cast are all rejected); and `incompatible-return-type` on the provider, which the native `array` removed under Mago 1.59 and Mago 1.61 brings back, since no return type is covariant with that docblock.
- M-console-ops-03: `AbstractStoppableEvent::isPropagationStopped()` carries `#[\Override]`; a reflection test now holds every overriding method in the component to it.

### Changed
- `InvalidListenerException` implements contracts' root `WaffleExceptionInterface` (§10.5, B12).
- **Breaking:** requires PHP `^8.5.14` (was `^8.5`), the security release of December 2026.
- CI: TruffleHog v3.100.1 (pinned with its `version:` input), igor-php 0.11.0 (pinned for every step of the igor job), Composer 2.11.2 and the Codecov CLI v11.3.2, each a fixed release.
- Development dependencies: PHPUnit 12.5.45, psalm 6.21.4, igor-php `^0.11.0` and mago `^1.61`. `phpunit.xml` drops `cacheResult`, the PHPUnit 12.5 default.
- `composer igor` runs `scripts/igor-pinned.sh`: igor-php 0.11.0, the release pinned there, kept in `vendor/` after its first download.
- `composer mago` runs `scripts/mago-pinned.sh`: Mago 1.61.0, the release pinned there, checked against its SHA-256 before it runs, kept in `vendor/` after its first download.
- `igor.json`: `Psr\` is back among the safe namespaces, which igor's own defaults include.
- The README, `addListener()` and `#[AsEventListener]` say what `priority` orders: the listeners registered under one event type. Those of the event's class run first, then those of its parents, then of its interfaces, whatever their priorities (M-console-ops-03).

## [0.1.0-beta7] — 2026-11

### Changed
- Lockstep version bump with the Beta-7 wave. No behavioural changes in this component since `0.1.0-beta6`. Development only: the toolchain moved to mago 1.59, psalm 6.20 and igor-php 0.10.1, and `phpunit.xml` now validates against the installed PHPUnit schema.

## [0.1.0-beta6] — 2026-09

**Theme: documentation.**

### Documentation
- The README now links into the central Diátaxis documentation tree (DOC-02).

## [0.1.0-beta5] — 2026-07-08

**Theme: static-analysis hardening.**

### Changed
- Enabled the `cyclomatic-complexity` linter rule with a `threshold = 50` ratchet in [`mago.toml`](./mago.toml) (previously disabled), bringing the component under the Beta-5 complexity gate without any baseline.
- Documented the two PSR-14 scoped Mago ignores (POLICY-05). Mago mis-resolves PSR-14's `@return iterable<callable>` stub into a contradictory `iterable<mixed,mixed>[(callable…)]` type — reported as simultaneously "not iterable" and "not callable" — which no source narrowing can satisfy. `EventDispatcher::dispatch()` and `ListenerProvider::getListenersForEvent()` now carry explanatory comments above their `@mago-ignore` annotations recording these as irreducible, accepted idioms rather than baselines or suppressions.

## [0.1.0-beta4] — 2026-06-13

### Changed
- Lockstep version bump with the Beta-4 wave. No behavioural changes in this component since `0.1.0-beta3`; the new kernel lifecycle events (`RequestReceivedEvent`, `ResponseGeneratedEvent`, `TerminateEvent`) live in `waffle` and dispatch through this PSR-14 component unchanged.

## [0.1.0-beta3] — 2026-06-07

**Theme: identity federation & stateless persistence (ecosystem wave).**

### Added
- Igor-PHP wiring: `igor-php/igor-php` dev dependency, the component `igor.json`, and the `composer igor` script — the provider now sits under the monorepo memory-leak audit (`igor.sh`).

### Changed
- `ListenerProvider` documented as boot-time-only registration (the listener map is never mutated while serving a request, so the shared instance is worker-safe), with scoped audit annotations on the registration path.
- Lockstep version bump; `composer.lock` refreshed with the beta-3 dependency wave.

## [0.1.0-beta2.1] — 2026-05-30

### Changed
- Lockstep re-tag of `0.1.0-beta2` (umbrella housekeeping patch) — no source changes in this component.

## [0.1.0-beta2] — 2026-05-29

### Changed
- Lockstep version bump only. No behavioural changes since `0.1.0-beta1`.
- `composer.lock` refreshed to align with the ecosystem-wide dependency wave.

## [0.1.0-beta1]

See the umbrella [CHANGELOG](../CHANGELOG.md#010-beta1) for the full Beta-1 narrative — PSR-14 dispatcher and listener provider, `#[AsEventListener]` discovery.
