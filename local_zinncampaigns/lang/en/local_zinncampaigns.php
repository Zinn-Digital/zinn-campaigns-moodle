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

/**
 * English strings for local_zinncampaigns.
 *
 * @package    local_zinncampaigns
 * @copyright  2026 Neil Lock — CEO, Zinn Digital® Ltd {@link https://zinndigital.com}
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['apiurl'] = 'API address';
$string['apiurl_desc'] = 'Leave as https://api.zinndigital.com unless Zinn support asks you to change it.';
$string['consentfield'] = 'Consent profile field';
$string['consentfield_desc'] = 'Short name of a checkbox user profile field (for example marketingconsent). A ticked box is sent as marketing consent. Leave empty to send every contact without marketing consent.';
$string['consenttext'] = 'Consent wording';
$string['consenttext_default'] = 'Yes, email me news and course updates. I can unsubscribe at any time.';
$string['consenttext_desc'] = 'The exact words shown beside the consent box. They are stored with each contact as evidence.';
$string['enabled'] = 'Send contacts to Zinn Campaigns';
$string['enabled_desc'] = 'When on, new sign-ups and course enrolments are sent in the background.';
$string['errorsend'] = 'Zinn Campaigns could not be reached ({$a}); the task will retry.';
$string['extralabels'] = 'Extra labels';
$string['extralabels_desc'] = 'Labels added to every contact, one per line or comma separated. Each contact also gets "Moodle: signup" or "Moodle: <course name>".';
$string['intro'] = 'Sends each new user and each course enrolment to your Zinn Campaigns account, labelled with the course. Create a site key in your Zinn dashboard: Campaigns > Connect a website.';
$string['pluginname'] = 'Zinn Campaigns';
$string['privacy:metadata:zinncampaigns'] = 'Contact details are sent to Zinn Campaigns, the email marketing service of the site owner\'s Zinn Digital account.';
$string['privacy:metadata:zinncampaigns:consent'] = 'Whether the user agreed to receive marketing email, and the wording they saw.';
$string['privacy:metadata:zinncampaigns:course'] = 'The name of the course the user enrolled in, sent as a label.';
$string['privacy:metadata:zinncampaigns:email'] = 'The user\'s email address.';
$string['privacy:metadata:zinncampaigns:firstname'] = 'The user\'s first name.';
$string['privacy:metadata:zinncampaigns:lastname'] = 'The user\'s last name.';
$string['sendenrol'] = 'Send course enrolments';
$string['sendenrol_desc'] = 'Send a contact labelled "Moodle: <course name>" when a user is enrolled in a course.';
$string['sendsignup'] = 'Send new sign-ups';
$string['sendsignup_desc'] = 'Send a contact labelled "Moodle: signup" when a user account is created.';
$string['sitekey'] = 'Site key';
$string['sitekey_desc'] = 'The secret key (zcs_...) from Campaigns > Connect a website in your Zinn dashboard.';
$string['tasksendlead'] = 'Send a contact to Zinn Campaigns';
