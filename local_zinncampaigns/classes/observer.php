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

namespace local_zinncampaigns;

/**
 * Turns sign-ups and enrolments into queued lead tasks. Nothing is sent in the request:
 * the visitor's page never waits on Zinn Campaigns, and a failed send retries on cron.
 *
 * @package    local_zinncampaigns
 * @copyright  2026 Neil Lock — CEO, Zinn Digital® Ltd {@link https://zinndigital.com}
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class observer {
    /**
     * Is the connector switched on and holding a key?
     *
     * @param string $toggle The per-event setting name.
     * @return bool
     */
    protected static function active(string $toggle): bool {
        $config = get_config('local_zinncampaigns');
        return !empty($config->enabled) && !empty($config->sitekey) && !empty($config->$toggle);
    }

    /**
     * Queues one lead.
     *
     * @param string $kind 'signup' or 'enrol'.
     * @param int $userid
     * @param int $courseid 0 for a sign-up.
     * @param int $timecreated When it happened.
     */
    protected static function queue(string $kind, int $userid, int $courseid, int $timecreated): void {
        $task = new task\send_lead();
        $task->set_custom_data([
            'kind' => $kind,
            'userid' => $userid,
            'courseid' => $courseid,
            'timecreated' => $timecreated,
        ]);
        $task->set_component('local_zinncampaigns');
        \core\task\manager::queue_adhoc_task($task, true);
    }

    /**
     * A new account.
     *
     * @param \core\event\user_created $event
     */
    public static function user_created(\core\event\user_created $event): void {
        if (!self::active('sendsignup')) {
            return;
        }
        self::queue('signup', (int)$event->objectid, 0, (int)$event->timecreated);
    }

    /**
     * A new course enrolment.
     *
     * @param \core\event\user_enrolment_created $event
     */
    public static function user_enrolment_created(\core\event\user_enrolment_created $event): void {
        if (!self::active('sendenrol') || (int)$event->courseid === SITEID) {
            return;
        }
        self::queue('enrol', (int)$event->relateduserid, (int)$event->courseid, (int)$event->timecreated);
    }
}
