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

namespace enrol_credit\check;

use core\check\check;
use core\check\result;

/**
 * Security check: users cannot change the profile fields that hold their credits.
 *
 * @package    enrol_credit
 * @copyright  2026 bdecent gmbh <https://bdecent.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class credit_fields extends check {
    #[\Override]
    public function get_name(): string {
        return get_string('check_creditfields_name', 'enrol_credit');
    }

    #[\Override]
    public function get_action_link(): ?\action_link {
        return new \action_link(
            new \moodle_url('/admin/settings.php', ['section' => 'enrolsettingscredit']),
            get_string('pluginname', 'enrol_credit')
        );
    }

    #[\Override]
    public function get_result(): result {
        global $CFG;
        require_once($CFG->dirroot . '/enrol/credit/lib.php');

        $details = get_string('check_creditfields_details', 'enrol_credit');
        if (!enrol_is_enabled('credit')) {
            return new result(result::NA, get_string('check_creditfields_disabled', 'enrol_credit'), $details);
        }
        if (!\enrol_credit_plugin::get_credit_fieldid()) {
            return new result(result::WARNING, get_string('check_creditfields_notset', 'enrol_credit'), $details);
        }
        if ($problems = \enrol_credit_plugin::get_configured_field_problems()) {
            $list = \html_writer::alist(array_values($problems));
            return new result(result::CRITICAL, get_string('check_creditfields_problems', 'enrol_credit'), $list . $details);
        }
        return new result(result::OK, get_string('check_creditfields_ok', 'enrol_credit'), $details);
    }
}
