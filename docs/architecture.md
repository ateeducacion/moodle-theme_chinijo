# Architecture

Chinijo is a native Moodle **Boost child theme** (`theme_chinijo`). It adds a
small amount of PHP, Mustache, SCSS and ES-module code on top of Boost and keeps
the override surface as small as possible, so that Moodle upgrades stay cheap.

## Inheritance and override surface

| Mechanism | What Chinijo uses it for | Why this mechanism |
|---|---|---|
| `config.php` (`$THEME->parents = ['boost']`) | Inherit every Boost layout, template and renderer. Only the SCSS callbacks and the renderer factory are Chinijo's own. | Boost's `config.php` is identical on MOODLE_405_STABLE and MOODLE_503_STABLE, so the child declares the same properties. |
| SCSS: `theme_chinijo_get_main_scss_content()` | `scss/pre.scss` (variables) + Boost's `preset/default.scss` + `scss/post.scss` (rules). | Standard child-theme pattern; the Boost preset keeps the 5.3 colour-mode import order (`moodle/dark` last). |
| `classes/output/core_renderer.php` | `course_header()` adds the personal or course greeting, the activity bar above the activity heading and the course data and scripts. `course_content_header()` adds the learning path, assignment steps or forum options. | Both extend the parent output. Boost calls the former from `full_header()` before the heading and the latter at the top of the main region in every supported branch. The parent's duplicate-output guard stays in place. |
| `templates/block_myoverview/progress-bar.mustache` | Native progress with a localised percentage and a completion label. | The original partial only outputs text. This is the only external template override. It preserves core's hasprogress check, course menus and all three views. |
| Generated pictures in the core renderer | `get_generated_color_for_id()`, `get_generated_svg_for_id()` and `get_generated_image_for_id()` use the same local illustration and colour. | The file handler requests SVG for courses and groups. My overview uses the course summary exporter's data URI instead. Both paths need the same fallback, after core has checked for an uploaded image. |
| Hooks (`db/hooks.php`, `classes/hook_callbacks.php`) | `before_http_headers` groups secondary links. `before_html_attributes` sets the course index and display preferences after Boost's colour mode listener. The top-of-body and after-main hooks add the login toolbar and pictogram credits. | Boost exports the secondary menu before calling `course_header()`. Its cached navigation is available in the earlier hook. Every listener checks that Chinijo is active. |
| `lib.php` callbacks | `render_navbar_output` (display settings control), `user_preferences` (validation of the preferences by core_user), `pluginfile` (pictograms), `extend_navigation_course` (Pictograms page), `extend_navigation_user_settings` (link in Preferences). | Documented plugin callbacks still used by core on 4.5–5.3; no hook replaces them. |
| `db/events.php` | Remove pictograms when their course, section or activity is deleted. | Events API. |
| `backup/moodle2/` | Include pictograms in course backups, imports and duplicates. | Moodle's `backup_theme_plugin`/`restore_theme_plugin`. |

No Moodle core file, database table or vendor library is modified. No Boost
Mustache template is copied.

## Components

```
classes/
├── local/preferences.php      Choices, validation, storage (user preferences) and html attributes
├── local/preferences_ui.php   Template data for the control and the form
├── local/pictograms.php       Pictogram records, files, permissions, visibility, credits, file serving
├── local/course_look.php      Five original GPL illustrations and the palette shared with SCSS
├── local/course_progress.php  Progress from Moodle's completion API (per-branch compatible)
├── local/learning_path.php    The learner's path: counted activities in course order, their state and the next one
├── local/activity_verbs.php   The verb of each kind of activity ("Read", "Hand in") for cards and "Up next"
├── local/assign_steps.php     The steps of an assignment (read, do, hand in) from the learner's submission status
├── local/theme.php            "Is Chinijo rendering this page?" checks
├── output/core_renderer.php   Page additions and fallback course and group pictures
├── hook_callbacks.php         Output hooks
├── observer.php               Deletion events
├── form/pictogram_form.php    Moodle form for one pictogram
└── privacy/provider.php       Privacy API (user preferences only)
```

Pages: `preferences.php` (display settings without JavaScript, and session-only
settings for guests and visitors) and `pictograms.php` (teacher management).

JavaScript (`amd/src`, built with Moodle's own Grunt into `amd/build`):

- `theme_chinijo/preferences` turns the navbar link into a button that opens a
  `core/modal` dialogue with the same server-rendered form, previews each choice,
  and saves with `core_user/repository::setUserPreferences()`.
- `theme_chinijo/pictograms` places the pictograms next to section and activity
  names on the course page and in the course index, and re-applies them when the
  course format re-renders.
- `theme_chinijo/completion_feedback` listens to core_course's
  `manualcompletiontoggled` event (dispatched after the server confirmed the
  change), updates the progress, "My path" and "Up next" together, and shows
  a message of encouragement in a `role="status"` region inside the main
  landmark. It never takes the focus; while it is shown the page keeps focused
  elements clear of it (scroll padding, WCAG 2.4.11). With the "Sounds" setting
  on, it plays a short chime made with the Web Audio API (no sound file).
- `theme_chinijo/activity_cards` adds a verb above each activity name outside
  edit mode. It is hidden from screen readers because core announces the type.
  The script reads `data-items` through the same helpers as
  `completion_feedback`. Its observer responds to changes in that attribute
  and to rows replaced by Moodle. A row reuses Moodle's existing completion
  label where present, including the manual toggle.
- `theme_chinijo/more_options` puts the less used controls of the forum toolbar
  (search, subscription) in a panel behind a "More options" button on the same
  page (an `aria-expanded` disclosure). The controls are moved whole into a panel
  in the same row, so Moodle's own scripts keep working on them. It is loaded for
  learners only (users without `moodle/course:manageactivities`).
- `theme_chinijo/read_aloud` shows the "Listen" button on activity pages only
  when the browser has a voice installed on the device (`localService`) for the
  page language, and reads the main region without controls or hidden text.
  Network voices are never used, so no text leaves the device.

## Display preferences

| Preference (`theme_chinijo_*`) | Values (first is the default) | Effect |
|---|---|---|
| `contrast` | default, high | Black on white, underlined links, solid black boundaries, inverted primary actions. |
| `fontsize` | default, large (112.5 %), xlarge (125 %), xxlarge (150 %) | Scales the root font size; Boost sizes in rem. The fixed navbar is capped at 18 px. |
| `font` | default, legible, school | Boost body text, Atkinson Hyperlegible or Andika. Both optional fonts are local. |
| `letterspacing` | default, wide (0.06em), wider (0.12em) | WCAG 1.4.12 letter spacing at the widest value. |
| `wordspacing` | default, wide (0.08em), wider (0.16em) | WCAG 1.4.12 word spacing at the widest value. |
| `lineheight` | default, wide (1.8, paragraphs 1.5em), wider (2, paragraphs 2em) | WCAG 1.4.12 line height and paragraph spacing. |
| `motion` | default (follow `prefers-reduced-motion`), reduce | Reduced motion is always honoured from the system setting; `reduce` forces it. |
| `sound` | default, on | A local chime after completion, off by default. |

Storage and security

- Values are written with `set_user_preference()` for the current user only.
  Logged-in users save through core's REST route
  `/api/rest/v2/user/current/preferences`, which validates the name, the value
  (`theme_chinijo_user_preferences()` → `preferences::get_user_preference_definitions()`)
  and the permission callback `preferences::can_edit()` (only the user themself).
  Teachers, managers and administrators cannot change another user's preferences.
- Guests and visitors who are not logged in use `preferences.php` (POST + `sesskey`);
  Moodle keeps their values in the session only.
- The server writes the choices to the `<html>` element as `data-chinijo-*`
  attributes before the first paint; invalid stored values fall back to the default.
- Only display choices are stored. Nothing describes or infers a person's needs.

Boost colour modes (Moodle 5.3, experimental, off by default): when high contrast
is on, Chinijo pins `data-bs-theme="light"` and `data-colourmode="light"` after
Boost's listener, so the two never contradict each other. The JavaScript preview
does the same and restores the previous mode when high contrast is turned off.

## Pictograms

- Table `theme_chinijo_pictogram` (courseid, itemtype `section|cm`, itemid,
  alttext, author, license, timecreated, timemodified; unique course+item). It
  stores no user data.
- Files: File API, course context, component `theme_chinijo`, file area
  `pictogram`, item id = record id. PNG, JPEG or WebP up to 1 MB, checked by the
  file content (`stored_file::get_imageinfo()`), never SVG.
- Capability `theme/chinijo:managepictograms` (course context; editing teachers
  and managers by default). `pictograms::save()` and `delete()` check it on the
  server and refuse items of other courses.
- Learners only receive pictograms of items they can see on the course page
  (`cm_info::is_visible_on_course_page()`, section visibility); the file
  callback checks the same before sending the image.
- Rendering is progressive: the data travels as JSON in a hidden element and the
  script adds `<img>` elements; names are never replaced, so without JavaScript or
  without pictograms the text links and status labels remain usable.
- Credits (author, licence) are listed in a "Pictogram credits" section of the page.
- Cleanup: observers for course, section and module deletion.
- Backup and restore: `backup/moodle2/backup_theme_chinijo_plugin.class.php` adds
  the records and files to course backups (whatever the course theme is);
  `restore_theme_chinijo_plugin` keeps them until the whole course is restored
  (`after_restore_course()`), maps them to the new section and course module ids
  and restores the files. Covered by `backup_test` (course duplication).

## Course progress and feedback

`local\course_progress::get()` reproduces
`\core_completion\progress::get_course_progress_percentage()` on each branch:
Moodle 4.5 counts every activity with completion; 5.0+ counts only the activities
visible to the user (`get_user_activities_with_completion()`), chosen with
`method_exists()`. Teachers (not tracked) and courses without completion show
nothing. The figure is updated in the page only after core confirms a manual
completion change. Course completion has its own criteria in Moodle. Its
message stays separate from the live activity count, so optional work can
still appear in the path after the course has been completed.

## Settings

General (unneeded blocks, brand colour), Advanced (raw initial
SCSS, raw SCSS). The brand colour only reaches the SCSS when it is a valid
hexadecimal colour.

## Course and activity pages (0.4.0)

`course_look::COLOURS` supplies the five colours to the renderer and SCSS.
`data-chinijo-course` sets the course colour, its tint and the local drawing
from the course id modulo five. My courses uses a 2:1 image, the complete
name supplied by core and a grid with one, two or three columns. The
dashboard defers to the built-in welcome when it appears. Course and
category themes have a [request-specific limitation](compatibility.md#course-pictures-040).

- Course styles are scoped to `body.path-course-view:not(.editing)`. The
  heading sits beside the drawing, or above it on narrow screens. A line
  under each section heading and the background of monochrome activity
  icons use the course colour. Brand icons and pictograms keep their artwork.
  Teacher labels retain their note styling.
- On course views with secondary navigation, users without
  `moodle/course:manageactivities` find Participants, Activities (where
  available) and Competencies in More. The early hook skips editing, managers,
  the site front page and layouts without secondary navigation. It sets
  `set_force_into_more_menu(true)` on existing nodes. Boost exports the same
  cached objects, including to the 5.3 React menu.
- The next activity is the first child of the path region so that a confirmed
  change can replace it or insert it at the start. The shared partial redraws
  the current section's window of up to seven stops. The section label and
  each linked activity name stay available to screen readers. Only the track
  scrolls horizontally. Locked stops are plain text.
- The main action uses the configured primary colour (default `#0f5fbf`).
  While the encouragement offers Keep going, Start has a secondary style.
  High contrast removes decorative drawings, replaces the repeated path
  pictograms with numbers and uses solid black and white boundaries.
- Activity pages retain core's controls, instructions and tables. The return
  link shows the course name and includes “Back to the course” in its accessible
  name. Listen requires a matching local voice. Assignment steps use the
  learner's submission state. Quiz answers and choice labels cover the option,
  with the input and any links still accessible.
- Main actions start at 72 px, Start at 76 px and Add submission at 80 px.
  Answer cards start at 88 px. These values scale with the learner's text size.
  Book navigation displays Moodle's chapter labels. On narrow screens the
  drawer buttons stay above the heading and the course footer can wrap
  below the activity.

## Styling principles

- 18 px base text, comfortable 44 px targets for buttons and form controls in
  content and dialogues (WCAG 2.5.8 needs 24 px), visible focus ring (light gap +
  dark outline) everywhere, scroll padding so focus is not hidden behind the fixed
  navbar or sticky footers, underlined links in text, bold primary buttons, error
  messages with a bar and bold text, course-index names that wrap instead of being
  cut.
- Bootstrap 4.6 (Moodle 4.5) and 5.3 (Moodle 5.x) are both supported: Chinijo's
  own markup uses its own classes and never relies on version-specific utilities.
