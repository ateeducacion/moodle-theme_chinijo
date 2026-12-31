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

namespace theme_chinijo\local;

/**
 * Stable identities for courses and Moodle's generated group pictures.
 *
 * @package    theme_chinijo
 * @copyright  2026 Área de Tecnología Educativa (ATE), Gobierno de Canarias
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class course_look {
    /** @var string[] Background colours in the order of the illustrations in pix/courses. */
    public const COLOURS = ['#7a3db8', '#b5175e', '#b24a00', '#00707e', '#7a5900'];

    /**
     * Pick a picture without inspecting the course name.
     *
     * @param int $courseid Course or group id.
     * @return int Zero-based index.
     */
    public static function get_index(int $courseid): int {
        return $courseid % count(self::COLOURS);
    }

    /**
     * Read only the original illustrations shipped with the theme.
     *
     * @param int $courseid Course or group id.
     * @return string SVG source.
     */
    public static function get_svg(int $courseid): string {
        return file_get_contents(__DIR__ . '/../../pix/courses/' . self::get_index($courseid) . '.svg');
    }
}
