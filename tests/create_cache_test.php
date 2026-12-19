<?php
// This file is part of Moodle - http://moodle.org/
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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace mod_securepdf;

use mod_securepdf\task\create_cache;

defined('MOODLE_INTERNAL') || die();

/**
 * Tests of the task that creates the page cache.
 *
 * @package    mod_securepdf
 * @copyright  2026 Yedidia Klein <yedidia@openapp.co.il>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \mod_securepdf\task\create_cache
 */
final class create_cache_test extends \advanced_testcase {
    /**
     * An activity deleted before the task ran must not make the task fail (Moodle would retry it for ever).
     */
    public function test_deleted_module_does_not_fail(): void {
        $this->resetAfterTest();
        $task = new create_cache();
        $task->set_custom_data(['moduleid' => 987654321]);
        ob_start();
        $task->execute();
        $output = ob_get_clean();
        $this->assertStringContainsString('no longer exists', $output);
    }
}
