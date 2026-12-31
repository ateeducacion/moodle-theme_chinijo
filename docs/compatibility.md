# Compatibility

## Supported versions

| Moodle | Branch | Version build | PHP tested in CI | Local image (`make up MOODLE_VERSION=…`) | Theme path in the image | Database tested |
|---|---|---|---|---|---|---|
| 4.5 LTS | `MOODLE_405_STABLE` | ≥ 2024100700 (4.5.0) | 8.3 | `erseco/alpine-moodle:v4.5.15` (PHP 8.3) | `/var/www/html/theme/chinijo` | PostgreSQL 17, MariaDB 11.8 |
| 5.0 | `MOODLE_500_STABLE` | ≥ 2025041400 (5.0.0) | 8.3 | `v5.0.11` (PHP 8.3) | `/var/www/html/theme/chinijo` | PostgreSQL 17 |
| 5.1 | `MOODLE_501_STABLE` | ≥ 2025100600 (5.1.0) | 8.3 | `v5.1.8` (PHP 8.3) | `/var/www/html/public/theme/chinijo` | PostgreSQL 17 |
| 5.2 | `MOODLE_502_STABLE` | ≥ 2026042000 (5.2.0) | 8.3 | `v5.2.4` (PHP 8.3) | `/var/www/html/public/theme/chinijo` | PostgreSQL 17 |
| 5.3 LTS | `MOODLE_503_STABLE` | ≥ 2026100500 (5.3.0) | 8.4 and 8.3 | `v5.3.0` (PHP 8.4) | `/var/www/html/public/theme/chinijo` | PostgreSQL 17, MariaDB 11.8 |

- `version.php`: `requires = 2024100700` (the build number of the `v4.5.0` tag, read
  from `version.php` at that tag) and `supported = [405, 503]`.
- PHP: Moodle 4.5 supports PHP 8.1–8.3 (8.4 is **not** supported, so the 4.5 jobs
  use 8.3). Moodle 5.3 requires PHP ≥ 8.3 and supports 8.4.
- Databases (from `admin/environment.xml` of each branch): Moodle 5.3 needs
  PostgreSQL ≥ 17 and MariaDB ≥ 11.4, so CI uses PostgreSQL 17 and MariaDB 11.8
  for the LTS jobs. The local Docker stacks (`make up` and the test runner) use
  PostgreSQL 19.0 with a versioned data directory under `/var/lib/postgresql`.
  Preserve existing databases when changing major versions. Use separate
  volumes for disposable tests.
- The [verification table](../README.md#verification) records the local runs
  for the current version. The GitHub Actions matrix also covers 5.0–5.2.

## Install location (Moodle 5.1 `public/` layout)

From Moodle 5.1 the web root is `public/`. A plugin repository has the same
contents everywhere; only its install path changes:

- Moodle 4.5 and 5.0: `<moodle>/theme/chinijo`
- Moodle 5.1, 5.2 and 5.3: `<moodle>/public/theme/chinijo`

`$CFG->dirroot` points to the web root in both layouts, so the theme always uses
`$CFG->dirroot . '/theme/...'`. CLI scripts stay at `<moodle>/admin/cli/` (outside
`public/`) in 5.1+.

## Verified API differences that the theme handles

| Area | 4.5 | 5.0–5.2 | 5.3 | How Chinijo handles it |
|---|---|---|---|---|
| Bootstrap | 4.6.2 | 5.3 (+ deprecated bs4-compat) | 5.3, bs4-compat still imported from `moodle/deprecated` | Chinijo's markup uses its own classes (e.g. `theme-chinijo-visually-hidden`); no `sr-only`/`visually-hidden`/`ms-*` dependency. |
| Bootstrap JS from AMD | `theme_boost/bootstrap/*` | same | `theme_boost/bootstrap/*` deprecated (MDL-88766) | Chinijo imports no Bootstrap module; it uses `core/modal` and `core/toast`. |
| Colour modes | — | — | Experimental light/dark (`data-bs-theme`, MDL-68037), off by default | High contrast pins `light` after Boost's listener (hook priority 0); covered by `hook_callbacks_test`. |
| Default font | system-ui | system-ui | Noto Sans (self-hosted by Boost, MDL-88412) | The "easy to read" choice overrides `font-family`; icon fonts are untouched. |
| Course index drawer header | dropdown | dropdown | single collapse/expand toggle (MDL-89050) | Not overridden. |
| My courses in primary navigation | Shown unless removed by the theme | As in 4.5 until 5.2, which also checks `enablemycourses` | Checks `enablemycourses` | Both [Playground blueprints](playground.md) enable this page explicitly. Installing the theme leaves site navigation settings alone. |
| Login form template | `theme_boost/loginform` | same | moved to core (MDL-89196) | Not overridden; the toolbar is added through a hook. |
| `core/fetch` | AMD module | AMD | ESM build (`lib/js/esm`) | Used only indirectly through `core_user/repository`. |
| User preference REST route | `/api/rest/v2/user/current/preferences` | same | same | `setUserPreferences()` needs `userid: 0`; a `null` value returns HTTP 500 on 5.3, so defaults are sent as the value `default`. |
| Course progress | `count_modules_completed($userid)` over all activities | `get_user_activities_with_completion()` + `count_modules_completed($userid, $cmids)` | same as 5.0 | `method_exists()` picks the branch's own semantics; the test compares with `\core_completion\progress` on every branch. |
| Removed Boost templates | — | — | `flat_navigation`, `nav-drawer` removed in 5.2 | Chinijo never used them. |
| Behat accessibility step | axe-core 4.10 (WCAG 2.0/2.1/2.2 A/AA) | — | axe-core 4.13 | Same step used on both LTS. |
| Favicon | theme's own `pix/favicon.ico` only (no inheritance) | same | same | Chinijo ships Boost's favicon (GPL); sites can set their own under Appearance › Logos. |
| Previous and next activity | `.activity-navigation` links (`#prev-activity-link`, `#next-activity-link`) below the activity | same activity navigation template as 4.5 | sticky course footer `.course-linear-navigation` with `a.course-linear-navigation-link` and the manual completion button | Both are styled as large buttons; whichever the branch prints. |
| Section cards on the course page | `.section-item` has a border and padding | — | `.section-item` without side borders; the section name link sets its own size | Chinijo sets the border, padding and name size of `.section-item` and `.sectionname a` itself. |
| Book chapter navigation | icon links `.btn-previous`/`.btn-next` with `aria-label`, in `div.row` | — | same links, in `div.d-flex`; Boost sizes them 48 × 48 px | Chinijo sizes them to their content and shows the `aria-label` as visible text. |
| Quiz question layout | `.que` is a flex row (column below md), `.info` 7em wide | — | same | `.que` becomes a column at every width and `.info` a line above the question. |
| Multiple-choice answers | the answer text is a `div[data-region="answer-label"]` selected by `qtype_multichoice/answers` on click | — | same | The answer text is stretched over the card; Moodle's own script selects the answer. True/false answers use a `<label>`. |

## Boost upgrade notes consulted

`theme/boost/UPGRADING.md` (and `public/theme/boost/UPGRADING.md`) on
`MOODLE_503_STABLE`, sections 4.5, 5.0, 5.1, 5.2 and 5.3. Relevant points: SCSS now
refers to colours through CSS custom properties so they follow the colour mode
(5.3); a child theme that renders its own navbar must output
`theme_boost\colour_mode::render_menu()` (Chinijo uses Boost's navbar, so nothing
to do); Bootstrap modules must not be imported directly (5.3).

## User tours

Moodle's default user tours are filtered to the Boost theme, so they do not show
with Chinijo unless an administrator adds Chinijo to each tour's "Theme" filter
(*Site administration › Appearance › User tours*). Tours open a modal step that
hides the rest of the page from assistive technologies while it is shown.

## EVAGD integration assumptions (to be verified in pre-production)

These cannot be checked on a generic Moodle and are **pending** until EVAGD
pre-production access is provided (see `docs/deployment-evagd.md`):

- Corporate SSO: the theme does not touch authentication; the login page toolbar
  appears only in the `login` layout, which SSO may bypass.
- EVAGD's own blocks, local plugins and course formats: Chinijo inherits Boost's
  rendering; pictograms rely on the `data-for="cmitem"`, `data-for="section_title"`
  and course index attributes of Moodle's standard course formats.
- Language configuration: the theme ships `en` and `es` strings and never forces a
  language; other installed languages fall back to English for theme strings.
- Other themes: Chinijo's hooks and callbacks do nothing when another theme renders
  a page (course or category themes, `allowcoursethemes`).

## Course pictures (0.4.0)

On all five stable branches, `course/classes/external/course_summary_exporter.php`
uses the first valid overview image, then `get_generated_image_for_id()` (data URI).
This is the path used by My overview. The generated file endpoints in
`lib/filelib.php` call `get_generated_svg_for_id()` for both courses and groups,
with a 60-minute cache. Groups use their own id and a decorative picture with
no course name, subject or state. The same picture can recur every five ids.

On the 4.5.15 and 5.3 development sites, we selected Boost for the site
and Chinijo first for the course and then for its category. In both tests
the course page and the authenticated course and group SVG endpoints used
Chinijo. The responses were `image/svg+xml` with `max-age=3600`. The group
sample retained the central book motif in a circular crop.

The My courses request and its AJAX exporter still used Boost's patterns.
To match the generated card and banner, select Chinijo as the site theme.
A teacher's uploaded image always wins on the card. The banner uses the id
even when the course has its own image.

## Course navigation and cards (0.4.0)

Checked the stable sources from 4.5 to 5.3. Both personal pages use `my-index`
but different layouts (`mycourses`, `mydashboard`). The stock welcome can occur
once per session. The card template supplies a full name and a 55-character
copy. The theme displays the full name and keeps the original link and menu.

On course views, `before_http_headers` runs before Boost's drawers layout
exports the secondary menu. The page caches the initialised navigation.
Only learners with secondary navigation on a real course view need this early
access. The keys are `participants`, `competencies` and, since 5.0,
`courseoverview`. Missing nodes are skipped. The More flag reaches the
4.5–5.2 menu and 5.3 React Nav. CSS targets the links and 5.3 pills.

All branches supply `data-id` on cmitem, `isbranded` on branded icon containers
and `nofilter` on images that must keep their colours. Completed automatic
dropdowns use btn-success in 4.5 and btn-subtle-success in 5.x. The extra
section-content-inner surface appears in 5.3.

On 4.5–5.2, `core/moremenu` measures navbar overflow on load and resize.
Closing the display dialogue requests a new measurement after the font or
spacing changes. The 5.3 React navbar handles its own measurements. Activity
rows use the available course width, including any open drawer, to decide
when the completion controls need a separate line.

On narrow screens the two Boost drawer buttons sit before the heading,
in their original DOM order. This keeps them clear of Start and quiz text.
The forum subscription switch uses a transparent input over a label on 4.5
and a visible input on 5.x. Both retain their Moodle events and labels.

Book's next chapter link uses `navnext` on 5.0 and `navnexttitle` with
the chapter name on 4.5 and 5.1–5.3. Both strings exist on 5.0. The theme
displays the actual `aria-label` in each version. Behat checks the exact
localised name, the dimensions of that link and the chapter it opens.
