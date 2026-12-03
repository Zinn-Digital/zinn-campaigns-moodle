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
 * Admin settings: Site administration > Plugins > Local plugins > Zinn Campaigns.
 *
 * @package    local_zinncampaigns
 * @copyright  2026 Neil Lock — CEO, Zinn Digital® Ltd {@link https://zinndigital.com}
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings = new admin_settingpage('local_zinncampaigns', get_string('pluginname', 'local_zinncampaigns'));
    $ADMIN->add('localplugins', $settings);

    if ($ADMIN->fulltree) {
        $settings->add(new admin_setting_heading('local_zinncampaigns/intro', '',
            get_string('intro', 'local_zinncampaigns')));
        $settings->add(new admin_setting_configcheckbox('local_zinncampaigns/enabled',
            get_string('enabled', 'local_zinncampaigns'), get_string('enabled_desc', 'local_zinncampaigns'), 0));
        $settings->add(new admin_setting_configpasswordunmask('local_zinncampaigns/sitekey',
            get_string('sitekey', 'local_zinncampaigns'), get_string('sitekey_desc', 'local_zinncampaigns'), ''));
        $settings->add(new admin_setting_configtext('local_zinncampaigns/apiurl',
            get_string('apiurl', 'local_zinncampaigns'), get_string('apiurl_desc', 'local_zinncampaigns'),
            'https://api.zinndigital.com', PARAM_URL));
        $settings->add(new admin_setting_configcheckbox('local_zinncampaigns/sendsignup',
            get_string('sendsignup', 'local_zinncampaigns'), get_string('sendsignup_desc', 'local_zinncampaigns'), 1));
        $settings->add(new admin_setting_configcheckbox('local_zinncampaigns/sendenrol',
            get_string('sendenrol', 'local_zinncampaigns'), get_string('sendenrol_desc', 'local_zinncampaigns'), 1));
        $settings->add(new admin_setting_configtext('local_zinncampaigns/consentfield',
            get_string('consentfield', 'local_zinncampaigns'), get_string('consentfield_desc', 'local_zinncampaigns'),
            '', PARAM_ALPHANUMEXT));
        $settings->add(new admin_setting_configtextarea('local_zinncampaigns/consenttext',
            get_string('consenttext', 'local_zinncampaigns'), get_string('consenttext_desc', 'local_zinncampaigns'),
            get_string('consenttext_default', 'local_zinncampaigns')));
        $settings->add(new admin_setting_configtextarea('local_zinncampaigns/extralabels',
            get_string('extralabels', 'local_zinncampaigns'), get_string('extralabels_desc', 'local_zinncampaigns'), ''));
    }
}
