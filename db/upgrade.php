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

/**
 * This file keeps track of upgrades to the securepdf module.
 *
 * Sometimes, changes between versions involve alterations to database
 * structures and other major things that may break installations. The upgrade
 * function in this file will attempt to perform all the necessary actions to
 * upgrade your older installation to the current version. If there's something
 * it cannot do itself, it will tell you what you need to do.  The commands in
 * here will all be database-neutral, using the functions defined in DLL libraries.
 *
 * @package    mod_securepdf
 * @copyright  2020 Yedidia Klein <yedidia@openapp.co.il>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Execute securepdf upgrade from the given old version
 *
 * @param int $oldversion
 * @return bool
 */
function xmldb_securepdf_upgrade($oldversion) {
    global $CFG, $DB;

    $dbman = $DB->get_manager(); // Loads ddl manager and xmldb classes.

    // Add onepageview field to securepdf table.
    if ($oldversion < 2025050400) {
        // Define field onepageview to be added to securepdf.
        $table = new xmldb_table('securepdf');
        $field = new xmldb_field('onepageview', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '0', 'introformat');

        // Conditionally launch add field onepageview.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Securepdf savepoint reached.
        upgrade_mod_savepoint(true, 2025050400, 'securepdf');
    }

       // Add onepageview field to securepdf table.
    if ($oldversion < 2025070500) {
        // Define field onepageview to be added to securepdf.
        $table = new xmldb_table('securepdf');
        $field = new xmldb_field('allowdownload', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '0', 'onepageview');

        // Conditionally launch add field onepageview.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Securepdf savepoint reached.
        upgrade_mod_savepoint(true, 2025070500, 'securepdf');
    }

    if ($oldversion < 2026121800) {
        // The "one page" flag became a three way choice: 0 = site default, 1 = all pages, 2 = page by page.
        // Activities that were page by page (0) keep doing so.
        $DB->set_field('securepdf', 'onepageview', 2, ['onepageview' => 0]);
        upgrade_mod_savepoint(true, 2026121800, 'securepdf');
    }

    // Final return of upgrade result (true, all went good) to Moodle.
    return true;
}
