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

namespace local_zinncampaigns\local;

/**
 * Builds the JSON body for POST /v1/public/email-marketing/connect/leads.
 *
 * Pure: no Moodle API calls, so the same rules are unit-tested inside and outside Moodle.
 * Labels follow the connector table: "Moodle: <course>" for an enrolment, "Moodle: signup"
 * for a new account, plus any extra labels the admin configured.
 *
 * @package    local_zinncampaigns
 * @copyright  2026 Neil Lock — CEO, Zinn Digital® Ltd {@link https://zinndigital.com}
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class lead_payload {
    /** @var int Endpoint limit on labels per lead. */
    const MAX_LABELS = 20;
    /** @var int Endpoint limit on one label's length. */
    const MAX_LABEL_LENGTH = 80;
    /** @var string The source value sent as X-Zinn-Source (evidence.via). */
    const VIA = 'moodle';

    /**
     * One label, "Moodle: <thing>", whitespace collapsed, cut to the 80-character limit.
     *
     * @param string $thing Course name or "signup".
     * @return string
     */
    public static function label(string $thing): string {
        $thing = trim(preg_replace('/\s+/u', ' ', strip_tags($thing)));
        $label = 'Moodle: ' . $thing;
        if (mb_strlen($label, 'UTF-8') > self::MAX_LABEL_LENGTH) {
            $label = rtrim(mb_substr($label, 0, self::MAX_LABEL_LENGTH, 'UTF-8'));
        }
        return $label;
    }

    /**
     * Builds the request body.
     *
     * @param array $in Keys: kind ('signup'|'enrol'), email, firstname, lastname, coursename,
     *                  courseshortname, pageurl, timecreated (unix), consent (bool), consenttext,
     *                  extralabels (comma/newline separated), siteid, userid, courseid.
     * @return array The body; its idempotency_key is stable per site, user and course.
     */
    public static function build(array $in): array {
        $kind = ($in['kind'] ?? 'signup') === 'enrol' ? 'enrol' : 'signup';
        $labels = [self::label($kind === 'enrol' ? (string)($in['coursename'] ?? '') : 'signup')];
        foreach (preg_split('/[,\n]+/', (string)($in['extralabels'] ?? '')) as $extra) {
            $extra = trim($extra);
            if ($extra !== '') {
                $labels[] = mb_substr($extra, 0, self::MAX_LABEL_LENGTH, 'UTF-8');
            }
        }
        $labels = array_slice(array_values(array_unique($labels)), 0, self::MAX_LABELS);

        $form = $kind === 'enrol' ? 'enrol:' . (string)($in['courseshortname'] ?? '') : 'signup';
        $scope = $kind === 'enrol' ? 'c' . (int)($in['courseid'] ?? 0) : 'signup';
        $site = substr(hash('sha256', (string)($in['siteid'] ?? '')), 0, 16);

        $body = [
            'email' => trim((string)($in['email'] ?? '')),
            'idempotency_key' => 'moodle:' . $site . ':u' . (int)($in['userid'] ?? 0) . ':' . $scope,
            'consent' => !empty($in['consent']),
            'labels' => $labels,
            'form' => mb_substr($form, 0, 200, 'UTF-8'),
            'submitted_at' => gmdate('Y-m-d\TH:i:s\Z', (int)($in['timecreated'] ?? time())),
        ];
        $pageurl = (string)($in['pageurl'] ?? '');
        if ($pageurl !== '') {
            $body['page_url'] = substr($pageurl, 0, 500);
        }
        foreach (['firstname' => 'first_name', 'lastname' => 'last_name'] as $from => $to) {
            $value = trim((string)($in[$from] ?? ''));
            if ($value !== '') {
                $body[$to] = $value;
            }
        }
        $text = trim((string)($in['consenttext'] ?? ''));
        if ($text !== '') {
            $body['consent_text'] = $text;
        }
        return $body;
    }
}
