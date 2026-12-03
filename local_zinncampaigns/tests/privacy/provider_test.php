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

/**
 * The Privacy API sees this plugin as compliant and finds no data stored in Moodle.
 *
 * A metadata-only provider fails core's compliance check (a real Moodle 5.3 run caught it),
 * so this test keeps the request provider in place.
 *
 * @package    local_zinncampaigns
 * @copyright  2026 Neil Lock — CEO, Zinn Digital® Ltd {@link https://zinndigital.com}
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(provider::class)]
final class provider_test extends \core_privacy\tests\provider_testcase {
    /**
     * Core's manager accepts the plugin and the external location is declared.
     */
    public function test_component_is_compliant_and_declares_the_export(): void {
        $manager = new \core_privacy\manager();
        $this->assertTrue($manager->component_is_compliant('local_zinncampaigns'));

        $collection = provider::get_metadata(new \core_privacy\local\metadata\collection('local_zinncampaigns'));
        $names = array_map(fn($item) => $item->get_name(), $collection->get_collection());
        $this->assertSame(['zinncampaigns'], $names);
    }

    /**
     * Nothing is stored locally, so a user has no contexts here.
     */
    public function test_no_local_contexts_for_a_user(): void {
        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user();
        $this->assertSame([], provider::get_contexts_for_userid((int) $user->id)->get_contextids());
    }
}
