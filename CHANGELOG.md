# Changelog

## [0.1.0] - 2026-12-27

Initial public release, published 2026-12-27.

Repository created: 2026-08-01. First commit committer date: 2024-01-09, which predates repository creation. It is labelled here for honesty, not as the release date.

### Added

- Smart Feature Toggle System sketch: flag middleware with five minute cache, monitor command, flag model, demo route.
- Professional README with honest limits, contributing guide, code of conduct, security policy, and issue and pull request templates.

### Known limits

- Global boolean only, no targeting, rollout, operator surface, migration, or audit.
- Monitor reads a 5,000 character log tail with no rate, threshold, state, or redaction; mock mode reports clear. See README.
