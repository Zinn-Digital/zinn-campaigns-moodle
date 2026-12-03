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

namespace local_zinncampaigns\task;

use local_zinncampaigns\local\lead_payload;

/**
 * Sends one queued lead to Zinn Campaigns.
 *
 * A network failure, a 429 or a 5xx throws, so Moodle retries the task with its back-off; a
 * 4xx answer (bad key, site switched off, invalid address) is final and only logged.
 *
 * @package    local_zinncampaigns
 * @copyright  2026 Neil Lock — CEO, Zinn Digital® Ltd {@link https://zinndigital.com}
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class send_lead extends \core\task\adhoc_task {
    /** @var string The endpoint path (CAMPANY's connector contract, docs/1371). */
    const PATH = '/v1/public/email-marketing/connect/leads';

    /**
     * Task name shown in the admin task list.
     *
     * @return string
     */
    public function get_name(): string {
        return get_string('tasksendlead', 'local_zinncampaigns');
    }

    /**
     * Builds the request body from the queued ids and the current settings.
     *
     * @return array|null Null when there is nothing to send.
     */
    public function build_body(): ?array {
        global $CFG, $DB;
        require_once($CFG->dirroot . '/user/profile/lib.php');
        $data = (array)$this->get_custom_data();
        $config = get_config('local_zinncampaigns');
        $user = $DB->get_record('user', ['id' => (int)$data['userid'], 'deleted' => 0]);
        if (!$user || isguestuser($user) || !validate_email($user->email)) {
            return null;
        }
        $consent = false;
        $field = trim((string)($config->consentfield ?? ''));
        if ($field !== '') {
            $profile = profile_user_record($user->id, false);
            $consent = !empty($profile->$field);
        }
        $in = [
            'kind' => $data['kind'],
            'email' => $user->email,
            'firstname' => $user->firstname,
            'lastname' => $user->lastname,
            'timecreated' => (int)$data['timecreated'],
            'consent' => $consent,
            'consenttext' => (string)($config->consenttext ?? ''),
            'extralabels' => (string)($config->extralabels ?? ''),
            'siteid' => get_site_identifier(),
            'userid' => (int)$user->id,
            'courseid' => (int)$data['courseid'],
            'pageurl' => $CFG->wwwroot . '/',
        ];
        if ($data['kind'] === 'enrol') {
            $course = $DB->get_record('course', ['id' => (int)$data['courseid']]);
            if (!$course) {
                return null;
            }
            $context = \context_course::instance($course->id);
            $in['coursename'] = format_string($course->fullname, true, ['context' => $context, 'escape' => false]);
            $in['courseshortname'] = format_string($course->shortname, true, ['context' => $context, 'escape' => false]);
            $in['pageurl'] = (new \moodle_url('/course/view.php', ['id' => $course->id]))->out(false);
        }
        return lead_payload::build($in);
    }

    /**
     * Sends the lead.
     */
    public function execute(): void {
        $config = get_config('local_zinncampaigns');
        if (empty($config->enabled) || empty($config->sitekey)) {
            return;
        }
        $body = $this->build_body();
        if ($body === null) {
            return;
        }
        $base = rtrim((string)($config->apiurl ?: 'https://api.zinndigital.com'), '/');
        $client = new \core\http_client();
        try {
            $response = $client->post($base . self::PATH, [
                'http_errors' => false,
                'timeout' => 15,
                'headers' => [
                    'Authorization' => 'Bearer ' . $config->sitekey,
                    'Accept' => 'application/json',
                    'Idempotency-Key' => $body['idempotency_key'],
                    'X-Zinn-Source' => lead_payload::VIA,
                ],
                'json' => $body,
            ]);
        } catch (\Throwable $e) {
            throw new \moodle_exception('errorsend', 'local_zinncampaigns', '', get_class($e));
        }
        $status = $response->getStatusCode();
        if ($status === 429 || $status >= 500) {
            throw new \moodle_exception('errorsend', 'local_zinncampaigns', '', 'HTTP ' . $status);
        }
        mtrace('local_zinncampaigns: lead ' . $body['form'] . ' -> HTTP ' . $status);
    }
}
