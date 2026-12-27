# Smart Feature Toggle System: Kill Switch Sketch

A Laravel sketch with feature flag middleware, a cached global boolean per flag, and an artisan monitor that asks a model whether recent log errors should disable a feature.

Write-up with honest limits: https://muhammadrauf.com/smart-feature-toggle-laravel-kill-switch/

## Honest scope first

This is a middleware, a model, and a monitor command, not a feature flag platform. Do not put it in front of a risky launch until targeting, propagation, measurement, and audit below are built.

- One global boolean for everybody: no user, session, segment, percentage rollout, variant, environment, schedule, owner, purpose, or expiry. The requirements promise user specific flags; evaluation has no user in it.
- No operator surface: no admin screen, API, or artisan command to create, enable, disable, or list flags, and no migration or seeder, so flags are hand inserted into a table the repository does not create.
- Unknown flag names evaluate to disabled with a 403, indistinguishable from an intentional kill. Fail closed is defensible; silent typo outages are the cost.
- Flags cache for five minutes. Manual database flips can stay stale for up to five minutes because the only cache invalidation is inside the automated monitor. Negative results cache too, and there is no cache lock.
- The monitor reads only the last 5,000 characters of the log with no timestamps, offset, fingerprint, or deduplication. Old exceptions look current, the same tail is analysed and billed on every run, and busy logs scroll the relevant trace out of the window.
- No error rate: no error count, request volume, baseline, evaluation window, minimum sample, or threshold. One exception can disable a feature serving everyone. The spike promise has no counting behind it.
- The raw log tail is sent to an external model without redaction or disclosure. Stack traces carry paths, SQL fragments, request data, and user input, and log text is attacker influenced prompt input.
- Model output is unvalidated: a string disable value is truthy in PHP even when the word is false, missing keys warn, null decode breaks branch logic, and the named flag is not checked for currently enabled. It must exist in the table, which limits blast radius to real flags.
- Mock mode hides missing configuration: an absent key defaults to mock, always answers do not disable, and the console reports analysis clear. An empty key fails the live call, the exception is caught, and the command still exits zero, so schedulers record success while monitoring is down.
- No alert, audit record, persisted reason, cooldown, or re-enable path when the switch fires. The reason prints to a console and is gone.
- The shell is missing: no artisan, bootstrap, configuration, environment example, migration, factory, middleware registration, schedule, welcome view, lockfile, or tests. Composer type is project, not package, with no service provider, despite package language in the README. The old README contained a key shaped value in its setup example; it is removed here, and if it was ever real it must be revoked and rotated.

## What is in the code

- Middleware that evaluates a named flag through a five minute cache and returns 403 JSON or abort when disabled.
- Monitor command that tails the log, gates on Exception or Error substrings, prompts a model with active feature names, and disables plus cache-forgets on a positive decision.
- Flag model with name, description, and boolean cast, plus one experimental demo route.

## Installation

The committed code cannot assemble until the missing Laravel shell, migration, and configuration are added, or the classes are copied into an existing Laravel application. The intended local flow is:

```bash
git clone https://github.com/muhammadrauf786/Smart-Feature-Toggle-System.git
cd Smart-Feature-Toggle-System
composer install
```

Keep it local with fixture flags and fixture logs until targeting, thresholds, and audit exist.

## Configuration

Environment variable names referenced by the code and setup text:

- `OPENAI_API_KEY`

No environment example or boot time validation is committed. An absent key selects mock mode that always answers do not disable and reports clear, which must be fixed before any real use. Use placeholders only in documentation, never a real key.

## Testing

No test suite is committed. Before real use, add tests covering unknown flags, cache propagation on manual flips, percentage bucketing, log offset and deduplication, error rate thresholds, redaction, prompt injection through log lines, typed decision validation, mock and empty key failure visibility, audit records, and re-enable.

Dependencies, Laravel, monitor, and model were not run in the 27 December 2026 check. This README is based on a static trace of the committed source.

## Build order

1. Ship the shell and schema: artisan, bootstrap, configuration, environment example, migration, seeder, middleware registration, lockfile, tests.
2. Add targeting: user, segment, percentage rollout, environment, schedule, owner, purpose, expiry, and an operator surface.
3. Publish a propagation guarantee with invalidation on every change, manual included.
4. Measure error rate against traffic with windows, samples, and thresholds before any automated disable.
5. Parse structured logs with state, redact secrets, treat log text as untrusted.
6. Validate decisions, require policy or approval for high blast radius, write audit records, alert, support re-enable.
7. Fail loudly on missing key, unreadable log, and model failure with non-zero exit.

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md). Fixture flags and fixture logs only in issues and tests, never real production logs or keys.

## License

MIT, see [LICENSE](LICENSE).
