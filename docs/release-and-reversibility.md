# Releases and reversibility

## Versioning

- `version.php` → `$plugin->version`: `YYYYMMDDXX` (date of the change plus a
  two-digit counter), always increasing. Any database, capability, hook, event or
  setting change needs a new version.
- `$plugin->release`: semantic version `MAJOR.MINOR.PATCH` (patches for fixes,
  minor for compatible features, major for breaking changes).
- `$plugin->maturity`: `MATURITY_ALPHA` during development, `MATURITY_BETA` for
  the tests in EVAGD pre-production, `MATURITY_STABLE` once it runs in EVAGD.
- Git tag: `v<release>` (for example `v1.0.0`), on `main`.
- Package name: `theme_chinijo-<release>-<version>.zip` with
  `theme_chinijo-<release>-<version>.zip.sha256`.

## Release procedure

1. On a branch: update `version.php` (version, release, maturity), add the
   upgrade steps in `db/upgrade.php` if the schema changed, update `CHANGELOG.md`.
2. Run locally: `make lint`, `make test` on 4.5 and 5.3, `make coverage`,
   `make security`, `make validate-blueprint`, `make package`.
3. Merge the pull request once CI is green on all branches.
4. Maintainers review the version, maturity and changelog entry before pushing
   the tag. Run `git tag -a v<release> -m "Chinijo <release>"` on the tested
   commit of `main`, then `git push origin v<release>`. This triggers publication.
5. The [Release workflow](../.github/workflows/release.yml) reruns CI and
   security on the tag. It checks the tag against `$plugin->release`, reads
   the matching changelog section, builds the ZIP and verifies its SHA-256.
   When these checks pass it publishes both files and the version notes on
   GitHub automatically. Alpha, beta and release candidate builds are public
   pre-releases. Only `MATURITY_STABLE` produces a stable release.
6. Install the ZIP in EVAGD pre-production (`docs/deployment-evagd.md`) and record
   the checks in `docs/accessibility-audit.md`.

The package never contains Docker files, tests, development scripts, reports,
`.env` files, coverage data, dependencies or procurement documents
(`dev/package.sh` checks this).

## Reversibility

- The theme changes no core table or file. Its data: user preferences
  `theme_chinijo_*`, table `theme_chinijo_pictogram`, pictogram files (component
  `theme_chinijo`), settings (`theme_chinijo/*`).
- Switching back to Boost (or any theme) is immediate and keeps the data.
- Uninstalling through Moodle's plugin manager removes all of the above.
- Downgrades are not supported by Moodle: keep the backup taken before each
  upgrade (database, moodledata and code) to return to a previous release.
  See `docs/deployment-evagd.md` §8.
