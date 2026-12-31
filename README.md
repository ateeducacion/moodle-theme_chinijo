# Chinijo · An accessible Moodle theme for primary schools

[![CI](https://github.com/ateeducacion/moodle-theme_chinijo/actions/workflows/ci.yml/badge.svg)](https://github.com/ateeducacion/moodle-theme_chinijo/actions/workflows/ci.yml)
[![Security](https://github.com/ateeducacion/moodle-theme_chinijo/actions/workflows/security.yml/badge.svg)](https://github.com/ateeducacion/moodle-theme_chinijo/actions/workflows/security.yml)
[![Licence: GPL v3 or later](https://img.shields.io/badge/licence-GPL--3.0--or--later-blue.svg)](LICENSE)

[Español](README.es.md) · [Try the demo](#try-it-in-moodle-playground) · [Installation](#installation) · [Test results](#verification) · [Accessibility audit](docs/accessibility-audit.md)

<a href="https://moodle-playground.com/?blueprint-url=https%3A%2F%2Fraw.githubusercontent.com%2Fateeducacion%2Fmoodle-theme_chinijo%2Fmain%2Fblueprints%2Fchinijo-full-demo.blueprint.json"><img src="https://raw.githubusercontent.com/ateeducacion/action-moodle-playground-pr-preview/refs/heads/main/assets/playground-preview-button.svg" alt="Try it in Moodle Playground" width="224"></a>

Chinijo helps children recognise their course, see what to do next and start
with one button. In this example Leo has finished three activities. **Up next**
shows a pencil and the name of the assignment. **Start** opens it.

[![Year 1 classroom with an orange illustrated banner. My path marks Draw your family as the current activity and shows three of twelve done.](docs/screenshots/chinijo-course.png)](docs/screenshots/chinijo-course.png)

**Chinijo** (`theme_chinijo`) is a Boost child theme for Moodle 4.5 to 5.3.
The Canary Islands Government's Área de Tecnología Educativa develops it for
EVAGD, the regional education platform. It is designed for beginning readers
and learners with specific educational support needs (NEAE).

**0.4.0 is an alpha release.** Read the [known limitations](#accessibility)
before installing it. The screenshots use fictional learners and courses in
Moodle 5.3. Select any image to open it at full size.

## From My courses to the next activity

| Find a course | Hand in an assignment |
|---|---|
| [![Five illustrated course cards with full Spanish course names, progress bars and an All done label on Inglés.](docs/screenshots/chinijo-my-courses.png)](docs/screenshots/chinijo-my-courses.png) | [![Draw your family shows Read, Do your work and Hand it in above the instructions and Add submission button.](docs/screenshots/chinijo-activity.png)](docs/screenshots/chinijo-activity.png) |
| The course ID selects one of five illustrations. A teacher's own image takes priority on the card. | The coloured link returns to the course. Listen reads the page aloud if the device has a local voice. |

With completion tracking enabled, **My path** shows which activities are
done and which one is available next. Once Moodle confirms a change, the
count, path, next activity and list update together. The message leaves
keyboard focus in place. Learners can choose whether to hear a chime.

| Finish one activity | Finish the path |
|---|---|
| [![A Well done message shows the updated count and a Keep going button beside the activity list.](docs/screenshots/chinijo-encouragement.png)](docs/screenshots/chinijo-encouragement.png) | [![All done and four tick marks show that Leo has finished every activity in Inglés.](docs/screenshots/chinijo-completed.png)](docs/screenshots/chinijo-completed.png) |

In quizzes and choices, learners can select an answer anywhere on its
card. In forums, **More options** groups search and subscription controls.
Books have large buttons for moving between chapters.

[Course index and activities](docs/screenshots/chinijo-course-index.png) ·
[Quiz with a selected answer](docs/screenshots/chinijo-quiz.png) ·
[Full course in Spanish](docs/screenshots/chinijo-course-full-es.png) ·
[Mobile view at 390 px](docs/screenshots/chinijo-course-mobile-es.png)

## Personal display settings

| Choose how to read | See the same course in high contrast |
|---|---|
| [![Display settings with four presets and controls for contrast, text size, typeface and spacing.](docs/screenshots/chinijo-display-settings.png)](docs/screenshots/chinijo-display-settings.png) | [![Year 1 classroom in large school letters with black outlines, numbered stops and a white background.](docs/screenshots/chinijo-course-high-contrast.png)](docs/screenshots/chinijo-course-high-contrast.png) |

Learners can change contrast, text size, typeface, spacing between letters,
words and lines, animation and sound. Font options include Andika and
Atkinson Hyperlegible. The theme honours the device's reduced motion setting.
Sound is off by default.

Open **Display settings** in the navigation bar, on the login page or under
**Preferences**. The stand-alone page works without JavaScript. Only the
user can change these settings. Moodle keeps them as user preferences or,
for guests, for the current session. Chinijo stores no diagnoses and sends
no text to external speech services.

## Try it in Moodle Playground

1. Open the [full demo with activities, pictograms and progress](https://moodle-playground.com/?blueprint-url=https%3A%2F%2Fraw.githubusercontent.com%2Fateeducacion%2Fmoodle-theme_chinijo%2Fmain%2Fblueprints%2Fchinijo-full-demo.blueprint.json).
   You start as `admin`. Open **My courses** to find **Year 1 classroom (Chinijo demo)**.
2. Log out and sign in as `student1` with the password `Chinijo-demo-1234`.
   Use these credentials only in the disposable demo.
3. Open **Year 1 classroom (Chinijo demo)**. Select **Start** or mark an
   activity as done to see the path change.

The [portable demo](https://moodle-playground.com/?blueprint-url=https%3A%2F%2Fraw.githubusercontent.com%2Fateeducacion%2Fmoodle-theme_chinijo%2Fmain%2Fblueprint.json)
sets up the theme without the sample activities. Both demos install from
`main`. See [demo accounts and preview instructions](docs/playground.md).

## Compatibility

| Moodle | PHP used in CI | Theme directory from the Moodle root |
|---|---|---|
| 4.5 LTS and 5.0 | 8.3 | `theme/chinijo` |
| 5.1 and 5.2 | 8.3 | `public/theme/chinijo` |
| 5.3 LTS | 8.3 and 8.4 | `public/theme/chinijo` |

The CI matrix uses PostgreSQL 17 on all branches and MariaDB 11.8 on both
LTS branches. See the [version and database requirements](docs/compatibility.md).

## Installation

Download the plugin ZIP and its SHA-256 checksum from
[Chinijo 0.4.0](https://github.com/ateeducacion/moodle-theme_chinijo/releases/tag/v0.4.0)
or build both with `make package`. Upload the plugin ZIP under
*Site administration › Plugins › Install plugins*. For a command-line
installation, put both files in the same directory outside the web root.
From the Moodle root, set `package` to that directory.

```sh
package=/path/to/build
zip=theme_chinijo-0.4.0-2026123100.zip
(cd "$package" && shasum -a 256 -c "$zip.sha256") &&
    unzip "$package/$zip" -d public/theme/   # use theme/ on Moodle 4.5 and 5.0
```

For a development checkout on Moodle 5.1 or later, clone the repository
directly into the theme directory.

```sh
git clone https://github.com/ateeducacion/moodle-theme_chinijo.git public/theme/chinijo
```

After extracting or cloning the theme, run the upgrade from the Moodle root.
The alpha requires `--allow-unstable`. Omit this flag for stable releases.

```sh
php admin/cli/upgrade.php --non-interactive --allow-unstable
php admin/cli/purge_caches.php
```

Select Chinijo in *Site administration › Appearance › Themes* or run
`php admin/cli/cfg.php --name=theme --set=chinijo`. To match the generated
course cards to the banners, set Chinijo as the **site theme**. With course
or category themes only, My courses may
[use the site's default illustrations](docs/compatibility.md#course-pictures-040).
See the [EVAGD deployment, upgrade and rollback guide](docs/deployment-evagd.md).

## Configuration

- Under *Site administration › Appearance › Themes › Chinijo*, configure
  unneeded blocks, brand colour and custom SCSS. If you change the default
  blue, check for at least 4.5 to 1 contrast against white.
- Enable course completion tracking and set activity completion conditions
  for **My path**. Moodle keeps the teacher's notes, dates and restrictions
  visible. Editing uses Boost's controls.
- Teachers with `theme/chinijo:managepictograms` can add PNG, JPEG or WebP
  images to sections and activities under *More › Pictograms*. Names stay
  visible. Course backups include the images, alternative text and credits.
  See the [teacher guide in Spanish](docs/teacher-guide.es.md).
- English and Spanish strings are included. Install Moodle's Spanish
  language pack to use the Spanish interface.

## Development

You need Docker with Compose v2, GNU Make and a POSIX shell. Everything else
runs in containers.

```sh
cp .env.example .env            # optional port and development credentials
make up                         # Moodle 5.3 + PostgreSQL 19, theme installed and active
make seed                       # synthetic users, Primary demo course, pictograms, progress
open http://localhost:8080      # student1 / teacher1 / admin, password in .env.example or above
make up MOODLE_VERSION=4.5      # previous LTS with its own data
```

The repository is bind-mounted **read-only** as the live theme
(`theme/chinijo` before 5.1, `public/theme/chinijo` from 5.1), so edits to PHP,
templates and SCSS show after `make install` (purges caches). JavaScript in
`amd/src` must be rebuilt with `make fix`.

| Target | What it does |
|---|---|
| `make up` / `down` / `logs` / `shell` | Start (waits until ready, installs, activates) / stop (keeps data) / follow logs / shell in Moodle |
| `make install` | Install or upgrade the mounted theme, set it as site theme, purge caches |
| `make seed` | Synthetic demo data (idempotent) |
| `make lint` | Run moodle-plugin-ci checks for PHP, Mustache, JS and SCSS, then check language parity and both blueprints |
| `make fix` | PHPCBF and `amd/build` rebuild, applied to the working tree |
| `make test` / `test-unit` / `test-behat` / `test-a11y` | PHPUnit + Behat / PHPUnit / Behat in Chromium / `@accessibility` (axe-core) scenarios |
| `make coverage` | Write PCOV reports to `build/coverage/` and fail below 80% |
| `make test-matrix` | PHPUnit on 4.5, 5.0, 5.1, 5.2 and 5.3, one after the other |
| `make security` | Write Semgrep and gitleaks reports to `build/security/` |
| `make validate-blueprint` | Official Playground schema, project rules and alpine-moodle's validator |
| `make package` | `build/theme_chinijo-<release>-<version>.zip` + SHA-256, contents checked |
| `make screenshot` | Capture the six English Year 1 classroom views from the seeded site |
| `make reset CONFIRM=yes` | Deletes the stack's volumes for `MOODLE_VERSION` |

The [development test runner](dev/ci/) uses Moodle HQ's PHP image,
moodle-plugin-ci 4.5.11, PostgreSQL 19 and Selenium Chromium. The first run of
each Moodle branch clones and installs Moodle. Later runs reuse it.

**Troubleshooting**

- If the port is in use, try `make up CHINIJO_HTTP_PORT=8085`.
- To avoid redirects to the container's port the development stack sets `REVERSEPROXY=true`.
- If changes are missing, purge caches with `make install` and rebuild JavaScript with `make fix`.
- Keep `/var/www/html` off mounted volumes and avoid setting `SYNC_MOODLE_CODE` to `always` or `auto`. The image's code sync deletes bind-mounted plugin files.
- `make screenshot` uses Docker host networking (Docker Engine on Linux, or Docker Desktop with host networking enabled).

Read [AGENTS.md](AGENTS.md) and [CONTRIBUTING.md](CONTRIBUTING.md) before changing code.

## Verification

We tested **0.4.0** locally on 31 December 2026 with PostgreSQL 19 and
Chromium 156. Static checks completed on all five versions with advisory
PHPMD notices. The Behat columns split the 48 scenarios by purpose.

| Moodle | PHPUnit | Functional Behat | Behat with axe-core | PHP line coverage |
|---|---|---|---|---|
| 4.5.17+ | 90 passed, 1 skipped | 36/36 | 12/12 | 96.78% |
| 5.0.12 | 90 passed, 1 skipped | 36/36 | **9/12** | Unmeasured |
| 5.1.10+ | 90 passed, 1 skipped | 36/36 | 12/12 | Unmeasured |
| 5.2.6+ | 90 passed, 1 skipped | 36/36 | 12/12 | Unmeasured |
| 5.3.2+ | 91 passed | 36/36 | 12/12 | 96.78% |

The skipped test requires Boost's 5.3 colour modes. Both LTS runs passed
751 Behat steps, including the 198 accessibility steps. PCOV covered 721 of
745 executable lines. The [full local report in Spanish](docs/auditoria-0.4.0.es.md)
includes the browser measurements. [GitHub Actions](https://github.com/ateeducacion/moodle-theme_chinijo/actions/workflows/ci.yml?query=branch%3Amain)
reports CI results for `main` separately.

## Accessibility

On **Moodle 5.0.12**, three accessibility scenarios failed. The same
[editor and book findings](docs/accessibility-audit.md#additional-checks-on-intermediate-versions)
occurred with Boost. TinyMCE labels a resize control without a suitable role.
Book skips a heading level in both standard and high contrast.

The design targets WCAG 2.2 AA, EN 301 549 v3.2.1, RD 1112/2018 and
WAI-ARIA 1.2. Automated checks alone cannot establish conformance. Manual
checks with NVDA, VoiceOver, TalkBack, physical devices and EVAGD
pre-production are pending.

[Accessibility audit](docs/accessibility-audit.md) ·
[Method and checklist](docs/accessibility.md) ·
[Draft accessibility statement in Spanish](docs/accessibility-statement-draft.es.md)

## Documentation

[Architecture](docs/architecture.md) ·
[Compatibility](docs/compatibility.md) ·
[EVAGD deployment](docs/deployment-evagd.md) ·
[Teacher guide (es)](docs/teacher-guide.es.md) ·
[Security report](docs/security-report.md) ·
[Requirements traceability](docs/requirements-traceability.md) ·
[Research and decisions](docs/research-and-decisions.md) ·
[Release and reversibility](docs/release-and-reversibility.md) ·
[Third-party licences](docs/third-party-licenses.md) ·
[Canarian curriculum and course size](docs/curriculum-canarias.md) ·
[Changelog](CHANGELOG.md)

## Security

Follow [SECURITY.md](SECURITY.md) to report vulnerabilities privately.

## Licence and credits

Copyright © 2026–2027 Área de Tecnología Educativa (ATE), Consejería de Educación,
Gobierno de Canarias. Licensed under the [GNU GPL version 3 or later](LICENSE).

- Based on Moodle's Boost theme (GPL v3 or later).
- [Andika](fonts/OFL-Andika.txt) by SIL International, SIL Open Font License 1.1.
- [Atkinson Hyperlegible](https://www.brailleinstitute.org/freefont/) by the
  Braille Institute of America, SIL Open Font License 1.1 (`fonts/`).
- Teachers supply their own pictograms. They belong to their authors and
  retain their original licences.

See [CONTRIBUTING.md](CONTRIBUTING.md) to get involved.
