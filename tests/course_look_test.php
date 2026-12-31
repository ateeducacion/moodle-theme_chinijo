<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

namespace theme_chinijo;

use core_course\external\course_summary_exporter;
use theme_chinijo\local\course_look;
use theme_chinijo\output\core_renderer;

#[\PHPUnit\Framework\Attributes\CoversClass(course_look::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(core_renderer::class)]
/**
 * Course colours, generated files and the image exported for My courses.
 *
 * @package    theme_chinijo
 * @category   test
 * @copyright  2026 Área de Tecnología Educativa (ATE), Gobierno de Canarias
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \theme_chinijo\local\course_look
 * @covers     \theme_chinijo\output\core_renderer
 */
final class course_look_test extends \advanced_testcase {
    /**
     * Both personal layouts greet the signed-in user and omit the greeting for guests.
     */
    public function test_personal_greeting(): void {
        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user(['firstname' => 'Leo']);
        foreach (['mycourses', 'mydashboard'] as $layout) {
            $this->setUser($user);
            $page = new \moodle_page();
            $page->set_context(\context_system::instance());
            $page->set_url('/my/');
            $page->set_pagelayout($layout);
            $page->force_theme('chinijo');
            $output = $page->get_renderer('core', null, RENDERER_TARGET_GENERAL);
            $this->assertStringContainsString(get_string('greeting', 'theme_chinijo', 'Leo'), $output->course_header());
            $this->setGuestUser();
            $this->assertStringNotContainsString('theme-chinijo-greeting', $output->course_header());
        }
    }

    /**
     * The same id always selects the same flat, self-contained illustration and colour.
     */
    public function test_generated_pictures(): void {
        $this->resetAfterTest();
        $page = new \moodle_page();
        $page->set_context(\context_system::instance());
        $page->set_url('/');
        $page->force_theme('chinijo');
        $output = $page->get_renderer('core', null, RENDERER_TARGET_GENERAL);
        $this->assertInstanceOf(core_renderer::class, $output);
        $colours = ['#7a3db8', '#b5175e', '#b24a00', '#00707e', '#7a5900'];
        foreach ($colours as $index => $colour) {
            $id = $index + 5;
            $this->assertSame($index, course_look::get_index($id));
            $this->assertSame($colour, $output->get_generated_color_for_id($id));
            $svg = course_look::get_svg($index);
            $this->assertSame($svg, $output->get_generated_svg_for_id($id));
            $this->assertSame('data:image/svg+xml;base64,' . base64_encode($svg), $output->get_generated_image_for_id($id));
            $image = simplexml_load_string($svg);
            $this->assertSame('0 0 340 170', (string) $image['viewBox']);
            $this->assertSame($colour, (string) $image->path[0]['fill']);
            $this->assertDoesNotMatchRegularExpression('/<script|<text|gradient|href=|url\(/i', $svg);
        }
    }

    /**
     * A teacher's own overview image takes priority over the fallback in the course summary.
     */
    public function test_overview_image_priority(): void {
        global $PAGE, $USER;
        $this->resetAfterTest();
        $this->setAdminUser();
        $PAGE->force_theme('chinijo');
        $output = $PAGE->get_renderer('core', null, RENDERER_TARGET_GENERAL);
        $course = $this->getDataGenerator()->create_course();
        $exporter = new course_summary_exporter($course, ['context' => \context_course::instance($course->id)]);
        $this->assertSame($output->get_generated_image_for_id($course->id), $exporter->export($output)->courseimage);

        $draftid = file_get_unused_draft_itemid();
        get_file_storage()->create_file_from_pathname([
            'contextid' => \context_user::instance($USER->id)->id,
            'component' => 'user',
            'filearea' => 'draft',
            'itemid' => $draftid,
            'filename' => 'sun.png',
            'filepath' => '/',
        ], __DIR__ . '/fixtures/pictogram-sun.png');
        $course = $this->getDataGenerator()->create_course(['overviewfiles_filemanager' => $draftid]);
        $exporter = new course_summary_exporter($course, ['context' => \context_course::instance($course->id)]);
        $this->assertStringEndsWith('/course/overviewfiles/sun.png', $exporter->export($output)->courseimage);
    }
}
