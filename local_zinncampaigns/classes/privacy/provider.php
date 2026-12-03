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

namespace local_zinncampaigns\privacy;

use core_privacy\local\metadata\collection;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\contextlist;
use core_privacy\local\request\userlist;

/**
 * Privacy API: this plugin stores nothing locally and sends a contact to Zinn Campaigns.
 *
 * @package    local_zinncampaigns
 * @copyright  2026 Neil Lock — CEO, Zinn Digital® Ltd {@link https://zinndigital.com}
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class provider implements
    \core_privacy\local\metadata\provider,
    \core_privacy\local\request\core_userlist_provider,
    \core_privacy\local\request\plugin\provider {
    /**
     * Describes the data sent to Zinn Campaigns.
     *
     * @param collection $collection
     * @return collection
     */
    public static function get_metadata(collection $collection): collection {
        $collection->add_external_location_link('zinncampaigns', [
            'email' => 'privacy:metadata:zinncampaigns:email',
            'firstname' => 'privacy:metadata:zinncampaigns:firstname',
            'lastname' => 'privacy:metadata:zinncampaigns:lastname',
            'course' => 'privacy:metadata:zinncampaigns:course',
            'consent' => 'privacy:metadata:zinncampaigns:consent',
        ], 'privacy:metadata:zinncampaigns');
        return $collection;
    }

    /**
     * Nothing is stored in Moodle, so no context holds this plugin's data.
     *
     * @param int $userid
     * @return contextlist
     */
    public static function get_contexts_for_userid(int $userid): contextlist {
        return new contextlist();
    }

    /**
     * Nothing is stored in Moodle, so no user is listed.
     *
     * @param userlist $userlist
     */
    public static function get_users_in_context(userlist $userlist): void {
    }

    /**
     * Nothing is stored in Moodle to export; the contact lives in Zinn Campaigns.
     *
     * @param approved_contextlist $contextlist
     */
    public static function export_user_data(approved_contextlist $contextlist): void {
    }

    /**
     * Nothing is stored in Moodle to delete.
     *
     * @param \context $context
     */
    public static function delete_data_for_all_users_in_context(\context $context): void {
    }

    /**
     * Nothing is stored in Moodle to delete.
     *
     * @param approved_contextlist $contextlist
     */
    public static function delete_data_for_user(approved_contextlist $contextlist): void {
    }

    /**
     * Nothing is stored in Moodle to delete.
     *
     * @param approved_userlist $userlist
     */
    public static function delete_data_for_users(approved_userlist $userlist): void {
    }
}
