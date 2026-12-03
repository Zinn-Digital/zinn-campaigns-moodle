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

use local_zinncampaigns\local\lead_payload;

/**
 * Tests for the lead body, the observers and the queued task.
 *
 * @package    local_zinncampaigns
 * @copyright  2026 Neil Lock — CEO, Zinn Digital® Ltd {@link https://zinndigital.com}
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(\local_zinncampaigns\local\lead_payload::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(\local_zinncampaigns\observer::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(\local_zinncampaigns\task\send_lead::class)]
final class lead_payload_test extends \advanced_testcase {
    /**
     * An enrolment is labelled with the course and queued once; the body carries consent.
     */
    public function test_enrolment_queues_a_labelled_lead(): void {
        $this->resetAfterTest();
        set_config('enabled', 1, 'local_zinncampaigns');
        set_config('sitekey', 'zcs_test', 'local_zinncampaigns');
        set_config('sendsignup', 1, 'local_zinncampaigns');
        set_config('sendenrol', 1, 'local_zinncampaigns');
        set_config('extralabels', "Students\nVIP", 'local_zinncampaigns');

        $gen = $this->getDataGenerator();
        $user = $gen->create_user(['email' => 'ann@example.com', 'firstname' => 'Ann']);
        $course = $gen->create_course(['fullname' => 'Introduction to Biology', 'shortname' => 'BIO1']);
        $gen->enrol_user($user->id, $course->id);

        $tasks = \core\task\manager::get_adhoc_tasks(task\send_lead::class);
        $kinds = array_map(fn($t) => $t->get_custom_data()->kind, $tasks);
        sort($kinds);
        $this->assertSame(['enrol', 'signup'], $kinds);

        foreach ($tasks as $task) {
            if ($task->get_custom_data()->kind !== 'enrol') {
                continue;
            }
            $body = $task->build_body();
            $this->assertSame('ann@example.com', $body['email']);
            $this->assertSame(['Moodle: Introduction to Biology', 'Students', 'VIP'], $body['labels']);
            $this->assertSame('enrol:BIO1', $body['form']);
            $this->assertFalse($body['consent']);
            $this->assertStringContainsString('/course/view.php?id=' . $course->id, $body['page_url']);
        }
    }

    /**
     * Switched off or without a key, nothing is queued.
     */
    public function test_nothing_queued_when_off(): void {
        $this->resetAfterTest();
        set_config('enabled', 0, 'local_zinncampaigns');
        set_config('sitekey', 'zcs_test', 'local_zinncampaigns');
        $this->getDataGenerator()->create_user();
        $this->assertCount(0, \core\task\manager::get_adhoc_tasks(task\send_lead::class));
    }

    /**
     * The pure builder: label cap, stable idempotency key, UTC timestamp.
     */
    public function test_builder_rules(): void {
        $a = lead_payload::build(['kind' => 'signup', 'email' => ' a@b.co ', 'userid' => 7, 'siteid' => 's',
            'timecreated' => 0, 'consent' => true]);
        $b = lead_payload::build(['kind' => 'signup', 'email' => 'a@b.co', 'userid' => 7, 'siteid' => 's',
            'timecreated' => 99]);
        $this->assertSame($a['idempotency_key'], $b['idempotency_key']);
        $this->assertSame('1970-01-01T00:00:00Z', $a['submitted_at']);
        $this->assertSame(['Moodle: signup'], $a['labels']);
        $this->assertTrue($a['consent']);
        $this->assertSame(80, \core_text::strlen(lead_payload::label(str_repeat('x', 200))));
    }
}
