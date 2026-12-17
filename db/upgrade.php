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
 * Upgrade steps.
 *
 * @package    enrol_credit
 * @copyright  2026 bdecent gmbh <https://bdecent.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Upgrade the plugin.
 *
 * @param int $oldversion the version we are upgrading from
 * @return bool
 */
function xmldb_enrol_credit_upgrade($oldversion) {
    global $DB;

    if ($oldversion < 2026121701) {
        // From 1.3 on, credits are only read from and written to text fields that users cannot change. Lock the
        // configured credit field and take it off the signup page, so that sites keep working; other problems
        // (another field type, unique values) are reported in the plugin settings and the security checks.
        $fieldid = (int) get_config('enrol_credit', 'credit_field');
        if ($fieldid) {
            $DB->set_field_select(
                'user_info_field',
                'locked',
                1,
                'id = :id AND datatype = :datatype',
                ['id' => $fieldid, 'datatype' => 'text']
            );
            $DB->set_field_select(
                'user_info_field',
                'signup',
                0,
                'id = :id AND datatype = :datatype',
                ['id' => $fieldid, 'datatype' => 'text']
            );
        }

        upgrade_plugin_savepoint(true, 2026121701, 'enrol', 'credit');
    }

    return true;
}
