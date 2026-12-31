# Accessibility audit

[Informe de la versión 0.4.0 en español](auditoria-0.4.0.es.md) ·
[Test results by Moodle version](../README.md#verification) ·
[Method and manual checklist](accessibility.md)

This log records the checks we ran and the results we observed. Rows marked
**Pending** still need human verification.

## Primary redesign, version 0.4.0 (2026-12-31)

The local automated sample passed on both LTS versions. The extra Moodle 5.0
run found two issues also present in Boost. **Manual verification and the
EVAGD pre-production audit remain pending.** These results do not establish
WCAG conformance.

| Environment | Moodle 4.5 | Moodle 5.3 |
|---|---|---|
| Local test runner, PostgreSQL 19.0, Chromium 156 | 4.5.17+ (20261215), PHP 8.3.38 | 5.3.2+ (20261215), PHP 8.4.29 |
| `make test-a11y` | axe-core 4.10, 12 scenarios and 198 steps passed | axe-core 4.13, 12 scenarios and 198 steps passed |
| Separate development sites with synthetic courses | 4.5.15 | 5.3.0 |

The Behat sample covers the login, Dashboard, My courses, a course, the
completion message, an activity, assignment submission, quizzes, choice,
book, forum, display settings and pictogram management. My courses was
checked at 0 and 100 percent, including the text alternative and the
completion label. The scope of the additional best-practice rules varies
by page as recorded in `tests/behat/accessibility.feature`. The previous
core findings below remain historical observations.

### Additional checks on intermediate versions

On Moodle 5.1.10+ and 5.2.6+ (both 20261215), all 12 scenarios and all
198 steps passed. The three intermediate versions used PHP 8.3.38,
PostgreSQL 19 and Chromium 156.

On Moodle 5.0.12 (20261112), axe-core 4.10 passed 9 of 12 scenarios. The
other three failed again on rerun. Two separate scenarios with the site
theme set to Boost reproduced the same findings on the same selectors.

| ID | Page | Rule and impact | Result with both Chinijo and Boost |
|---|---|---|---|
| F-08 | Assignment submission, online text enabled | `aria-prohibited-attr`, serious | TinyMCE sets `aria-label` on a generic `div.tox-statusbar__resize-handle` without a role that supports the name. Assistive technology may miss the instructions for resizing the editor. |
| F-09 | Book chapter, standard and high contrast in Chinijo | `heading-order`, moderate, best practice | The first chapter follows the page title at `#mod_book-chapter > h3`. Moodle 5.0 prints level 3 directly. The other four branches get the level from the activity header. |

Both findings remain open on 5.0.12. The theme leaves the editor controls and
the Book renderer intact. The original Behat assertions remain in place.
We ran the steps skipped after the failures separately. Both forum and
discussion scenarios passed. Testing the submission form's main region
alone reproduced F-08.

### Browser measurements on the development sites

- On the [Spanish course](screenshots/chinijo-course-es.png) at 1280 × 800,
  Start was 76 CSS pixels high. Its bottom edge was at 524 px on 4.5 and
  552 px on 5.3, both with the course index open and closed. The banner and
  the entire button were visible without scrolling. The return link was
  announced in the accessibility tree as “Volver al curso Educación Artística”.
- [My courses](screenshots/chinijo-my-courses-es.png) showed three columns at
  1280 px, two at 768 and one at 390 and 320. We compared the five generated
  card colours with the banner, section headings and monochrome icon circles.
  Another course used a teacher's uploaded image. A long name wrapped in full.
- Chromium used separate profiles at 200 % and 400 % zoom. A 1280 px window
  yielded 640 and 320 CSS pixels. On both sites the course, a long-title
  course without completion, assignment, My courses, book, choice, forum
  and quiz attempt had no horizontal page overflow with normal or Huge text
  (64 measurements). The path can scroll independently.
- Playwright also measured the seven main views at 320 and 390 CSS pixels
  with normal and Huge text in Chromium, Firefox 162 and WebKit 27.2.
  The measured pages fit. Browser engines in a test harness do not cover
  real tablets, assistive technologies or the full Safari application.
- With Huge, Atkinson Hyperlegible and maximum letter, word and line
  spacing, the Spanish and English assignments fit at 320 px. At 768 px,
  saving and resetting the display dialogue reflowed the navigation links
  within the fixed bar. We checked the saved settings again after reloading.
- Keyboard simulation reached Start and the first path link. Enter opened
  the assignment and the course link returned to the corresponding module.
  Focus used a 3 px dark outline and a 2 px white gap on white and on links
  in all five course colours. The submission scenario uses Tab and Enter.
- In a follow-up check on both sites we expanded and collapsed **General**
  in the [course index](screenshots/chinijo-course-index.png). The underline
  followed the active section and activity. It remained visible in high
  contrast and Chromium's forced colours. The section link measured 44 px
  high and showed a separate 3 px outline on keyboard focus. We opened
  and closed the drawer at 320 and 390 CSS pixels with normal and Huge
  text. The page fit the viewport in each settled state.
- Marking and reopening an activity updated the count, next card, current
  section, stops and [activity rows](screenshots/chinijo-course-full-es.png)
  without reloading. Two successive completions took the count from 3 to 5
  of 12 and undoing both restored the original stops and count. The manual button
  remained available without a second Done label. We also exercised a locked
  stop, the last available activity, the completed path and teacher editing.
- We inspected standard and high contrast on both sites, Chromium's emulated
  forced colours and Boost's experimental dark mode on 5.3. The decorative
  course art disappeared in high contrast and forced colours. In dark mode
  the section headings used a light tint. The [contrast table](accessibility.md#theme-colours-and-contrast-wcag-143-1411)
  records the default palette.
- With teacher editing enabled, the generated banner, greeting, path, extra
  verbs and pictograms were absent. All 13 activity action areas were visible
  on both sites. Behat also hid a section using Moodle's editing controls.

### Findings addressed in this version

The first axe runs flagged links in footer text and a forum post header.
Underlining these links fixed the findings. Browser checks also found a
non-wrapping Moodle 4.5 completion requirement and competition for space
between activity names and completion controls. Requirements now wrap and
the controls move to their own line when the course column is narrow.

On Moodle 5.3 in dark mode, the ungraded assignment cell used black text on
a dark background (1.29:1). Some controls had boundaries below 3:1. The cell
now uses Boost's body text colour and those controls have lighter outlines.
We repeated the axe-core 4.13 contrast and link checks plus measurements of
selected control boundaries on seven views in standard, dark and high contrast.
No failures were found in that sample. The same checks passed in standard
and high contrast on 4.5.

At 320 × 208 CSS pixels with Huge text, the original fixed offset placed
part of the message's Close button above the viewport. On short screens,
the message now sits near the bottom and allows the focused action to use
more height. Chromium verified that Close could be clicked and that the
entire Keep going button was in view when reached with the keyboard.

## Earlier results (versions 0.3.0 and 0.3.1)

- **Automated (axe-core through Moodle Behat)**: the sampled pages and states
  pass WCAG 2.0/2.1/2.2 A and AA on Moodle 5.3 (axe-core 4.13) and the theme's
  regions pass the best-practice rules; the same scenarios pass on Moodle 4.5
  (axe-core 4.10). Version 0.3.0 adds the quiz attempt, the choice, the book,
  the forum with "More options" open and a forum discussion, in standard and in
  high contrast.
- **Findings not attributable to the theme** (best-practice rules, not WCAG
  success criteria), reproduced with theme_boost: F-01 (5.3, `region`), F-03
  (4.5, `landmark-unique`), F-06 (quiz, `heading-order`) and F-07 (forum
  discussion, `landmark-unique`). Theme findings were fixed (F-02, F-04, F-05).
- **Version 0.3.1** (2026-10-13) removes the EU funding (FEDER) notice; the
  `@accessibility` scenarios, the login page included, pass again on 4.5 and 5.3.
- **Manual review, screen readers, devices and EVAGD pre-production**: pending.
- **Conformance claim**: none. The audit is incomplete until the manual part is
  done on the EVAGD pre-production sample.

### Environment of the earlier automated runs

| Item | Moodle 5.3 run | Moodle 4.5 run |
|---|---|---|
| Moodle | 5.3 (Build 20261005), `MOODLE_503_STABLE` | 4.5.15 (Build 20261005), `MOODLE_405_STABLE` |
| PHP / DB | 8.4.26 / PostgreSQL 18.6 (0.3.0; 17.11 before) | 8.3.35 / PostgreSQL 18.6 (0.3.0; 17.11 before) |
| Browser | Chromium 152 (selenium/standalone-chromium:152.0), headless | same |
| axe-core | 4.13 (bundled with Moodle 5.3) | 4.10 (bundled with Moodle 4.5) |
| Runner | `make test-a11y` / `make test-behat` (dev/ci, moodle-plugin-ci 4.5.11) | same |

### Earlier automated results by page (WCAG-EM structured sample)

`accessibility.feature`, tags WCAG 2.0/2.1/2.2 A and AA; "+BP" adds axe's
best-practice rules on the scope shown.

| Page / state | Scope of +BP | 5.3 | 4.5 |
|---|---|---|---|
| Login page, not logged in, with display settings toolbar (and the FEDER text, removed in 0.3.1) | whole page | Pass | Pass |
| Dashboard (learner) | whole page | Pass | Pass |
| Course page with "Next", "My path" and pictograms (learner) | main region | Pass (whole page: F-01 only under +BP) | Pass (whole page: F-03 only under +BP) |
| Encouragement after marking an activity as done | the message | Pass | Pass after fixing F-05 |
| Activity page (page resource) | main region | Pass | Pass |
| Assignment, "Add submission" form | main region | Pass | Pass |
| Display settings dialogue: default, with the ready-made combinations | dialogue | Pass | Pass |
| Display settings dialogue: high contrast + huge text + legible font | dialogue | Pass | Pass |
| Display settings dialogue: high contrast + large text | dialogue | Pass | Pass |
| Stand-alone display settings page | whole page | Pass | Pass |
| Pictogram management page (teacher) | main region | Pass | Pass |
| Pictogram edit form | main region | Pass | Pass |
| Pictogram edit form with validation errors | main region | Pass | Pass |
| Quiz attempt, first and second question (0.3.0), standard and high contrast | — (WCAG A/AA on the page and the main region; see F-06) | Pass | Pass |
| Choice with option cards (0.3.0), standard and high contrast | main region | Pass | Pass |
| Book chapter with chapter buttons (0.3.0), standard and high contrast | main region | Pass | Pass |
| Forum with "More options" open (0.3.0), standard and high contrast | main region | Pass | Pass |
| Forum discussion (0.3.0), standard and high contrast | — (WCAG A/AA on the page and the main region; see F-07) | Pass | Pass |

Behaviour (`content_types.feature`, 4.5 and 5.3): activity verbs and the
teacher's note on the course page; the assignment steps and the handed-in
message; quiz answers and choice options selected by pressing the card; "More
options" opens and closes and is absent for teachers; the book's next-chapter
button; sizes of at least 56 px for the main actions and answer cards.

Keyboard (Behat, Chromium): an assignment was reached from the course page,
opened, filled in and submitted with Tab and Enter only (`keyboard_submission.feature`);
the display settings dialogue opens with Space, previews, saves, closes with
Escape and returns focus to its control (`preferences.feature`). Spanish
interface after a language switch: `language.feature`.

### Earlier findings

| ID | Page | Criterion / rule | Description | Attributable to | Evidence | Action |
|---|---|---|---|---|---|---|
| F-01 | Pages with the course index (Moodle 5.3) | axe `region` (best practice, not a WCAG success criterion) | `#theme_boost-drawers-courseindex > .drawerheader > .drawerheadertop > .drawerheading` is not inside a landmark. The element was added to Boost in 5.3 (MDL-89050). | Moodle core (Boost) | Same result with `?theme=boost` and with Chinijo on the 5.3 development site (axe-core 4.10.2, 2026-10-08). | Not changed in the theme (it would require overriding Boost's drawer). To be reported to Moodle HQ. Behat checks these pages as a whole against WCAG A/AA and their main region against best practices. |
| F-02 | Course page and course index | axe `presentation-role-conflict` (minor, best practice) | Decorative pictograms in the course index (empty `alt`) were flagged. | Theme | Behat run 2026-10-08 | **Fixed**: they are now inside an `aria-hidden` wrapper; the rule passes. |
| F-03 | Pages with primary and secondary navigation (Moodle 4.5) | axe `landmark-unique` (best practice, not a WCAG success criterion) | The primary navigation, the secondary navigation and the course index are `nav` landmarks without names. | Moodle core (Boost) | Same result with `?theme=boost` on the 4.5 development site once Boost's user tour was closed (axe-core 4.10.2, 2026-10-08). With the tour open, Boost hides the page from assistive technologies, which makes Boost look clean. | Not changed in the theme. Covered in Behat as F-01. |
| F-04 | Pages rendered after the main region (4.5 and 5.3) | Layout (WCAG 2.4.11 risk) | The pictogram credits and the FEDER notice are printed by Boost outside `#page`, so an open drawer covered their left edge. | Theme | Behat on 4.5 (click intercepted by the course index drawer) | **Fixed**: the blocks follow Boost's drawer offsets. The FEDER notice itself was removed in 0.3.1 (D22). |
| F-05 | Course page, encouragement after completion (version 0.2.0) | WCAG 1.4.3 (axe `color-contrast`) | The message faded in; axe measured the "Keep going" button half-way through the fade (3.76:1 on a run on 4.5). | Theme | Behat on 4.5 (passed on the automatic rerun) | **Fixed**: the message only slides in, without fading, so its colours have their full contrast from the first frame. |
| F-06 | Quiz attempt (Moodle 5.3; same markup on 4.5) | axe `heading-order` (best practice, not a WCAG success criterion) | The question number (`h3.no`, "Question 1") follows the page's `h1` with no `h2` between them. | Moodle core (question engine) | Same result with `?theme=boost` and with Chinijo on the 5.3 development site, main region only (axe-core 4.10.2, 2026-10-12). Chinijo adds no heading to that region. | Not changed in the theme (heading levels come from core's renderers). Behat checks the quiz attempt against WCAG A/AA, page and main region. |
| F-07 | Forum discussion (Moodle 5.3) | axe `landmark-unique` (best practice, not a WCAG success criterion) | The discussion has two `nav` landmarks named "Browse discussions" (above and below the posts). | Moodle core (mod_forum) | Same result with `?theme=boost` and with Chinijo on the 5.3 development site, main region only (axe-core 4.10.2, 2026-10-12). | Not changed in the theme. Behat checks the discussion against WCAG A/AA, page and main region. |

## Manual checks (to be done in EVAGD pre-production)

| Check | Tool / device | Tester | Date | Result |
|---|---|---|---|---|
| Keyboard path: login → course → assignment → submission | Keyboard only, Chrome and Firefox | | | Pending |
| Same path with NVDA | NVDA + Firefox/Chrome (Windows) | | | Pending |
| Same path with VoiceOver | VoiceOver + Safari (macOS, iPadOS) | | | Pending |
| TalkBack | TalkBack + Chrome (Android tablet) | | | Pending |
| 200 % and 400 % zoom, reflow at 320 px | Chrome, Firefox, Safari, Edge | | | Pending (automated Chromium measurements above) |
| WCAG 1.4.12 text spacing (bookmarklet and the theme's "extra wide" options) | Browsers | | | Pending (theme options checked visually on 4.5 and 5.3 during development) |
| Display settings in all modes, every browser | Two latest Chrome, Firefox, Safari, Edge | | | Pending |
| Reduced motion (system and personal setting) | macOS/iPadOS/Windows/Android settings | | | Pending |
| High contrast and Windows forced colours | Windows contrast themes | | | Pending |
| Tablets 10" and 12", both orientations | Android and iPadOS devices | | | Pending |
| Pictogram management and learner view | Keyboard, screen reader | | | Pending |
| Random sample pages (WCAG-EM step 3.e) | — | | | Pending |
