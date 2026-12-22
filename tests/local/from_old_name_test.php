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

namespace local_tekoclasstools\local;

/**
 * The data of the plugin under its old name comes to this one.
 *
 * @package    local_tekoclasstools
 * @copyright  2026 Eraorahan
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_tekoclasstools\local\from_old_name
 */
#[\PHPUnit\Framework\Attributes\CoversClass(from_old_name::class)]
final class from_old_name_test extends \advanced_testcase {
    /** @var string[] The tables of the old plugin made for a test. */
    private array $made = [];

    /**
     * The install.xml of this plugin.
     *
     * @return string
     */
    private static function installxml(): string {
        global $CFG;
        return $CFG->dirroot . '/local/tekoclasstools/db/install.xml';
    }

    /**
     * A site that has the plugin under its old name: its version and its tables, empty.
     *
     * @param int $version The version of the old plugin.
     */
    private function old_plugin(int $version = 2026122201): void {
        global $DB;
        $dbman = $DB->get_manager();
        $file = new \xmldb_file(self::installxml());
        $file->loadXMLStructure();
        foreach ($file->getStructure()->getTables() as $table) {
            $name = from_old_name::OLD . substr($table->getName(), strlen(from_old_name::NEW));
            $table->setName($name);
            $table->setPrevious(null);
            $table->setNext(null);
            if (!$dbman->table_exists($name)) {
                $dbman->create_table($table);
            }
            $this->made[] = $name;
        }
        set_config('version', $version, from_old_name::OLD);
    }

    /**
     * The tables of the old plugin go away: a test changed the structure of the database.
     */
    protected function tearDown(): void {
        global $DB;
        $dbman = $DB->get_manager();
        foreach ($this->made as $name) {
            $table = new \xmldb_table($name);
            if ($dbman->table_exists($table)) {
                $dbman->drop_table($table);
            }
        }
        $this->made = [];
        parent::tearDown();
    }

    public function test_a_site_without_the_old_plugin_moves_nothing(): void {
        $this->resetAfterTest();
        $this->assertFalse(from_old_name::there());
        $this->assertSame([], from_old_name::run(self::installxml()));
    }

    public function test_an_old_plugin_before_its_last_tables_is_not_taken(): void {
        $this->resetAfterTest();
        $this->old_plugin(from_old_name::OLDEST - 1);
        $this->expectException(\moodle_exception::class);
        from_old_name::run(self::installxml());
    }

    public function test_everything_of_the_old_plugin_comes(): void {
        global $DB;
        $this->resetAfterTest();
        $this->setAdminUser();
        $old = from_old_name::OLD;
        $new = from_old_name::NEW;
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $teacher = $generator->create_and_enrol($course, 'editingteacher');
        $this->old_plugin();

        // What a teacher kept of a tool, a note of the centre pinned on the board and a suggestion.
        $now = time();
        $DB->insert_record($old . '_state', (object) ['courseid' => $course->id, 'userid' => $teacher->id,
            'tool' => 'scoreboard', 'data' => '{"a":1}', 'timemodified' => $now]);
        $stateid = $DB->insert_record($old . '_state', (object) ['courseid' => $course->id, 'userid' => $teacher->id,
            'tool' => 'timer', 'data' => '{"b":2}', 'timemodified' => $now]);
        $noteid = $DB->insert_record($old . '_note', (object) ['component' => $old, 'piece' => 'tools.timer',
            'pagepath' => '/local/oksigeniaclasstools/index.php', 'kind' => 'centre', 'body' => 'Ten minutes at most',
            'public' => 1, 'adopted' => 0, 'timecreated' => $now, 'timemodified' => $now]);
        $proposalid = $DB->insert_record($old . '_proposal', (object) ['userid' => $teacher->id, 'component' => $old,
            'pageurl' => 'https://school.example/local/oksigeniaclasstools/index.php?id=' . $course->id,
            'body' => 'A bigger clock', 'status' => 'new', 'kind' => 'idea', 'marks' => 0,
            'timecreated' => $now, 'timemodified' => $now]);

        // Its settings, an entry of the menu of the site, a preference, a file, and what it left in the course.
        set_config('days', '21', $old);
        set_config('helpurl', 'https://school.example/local/oksigeniaclasstools/help.php', $old);
        set_config('custommenuitems', "Board|/local/oksigeniaclasstools/index.php\nHome|/");
        set_config('email_provider_' . $old . '_shared_enabled', 'email', 'message');
        set_user_preference($old . '_hidden', '5,9', $teacher);
        $context = \context_course::instance($course->id);
        get_file_storage()->create_file_from_string((object) ['contextid' => $context->id, 'component' => $old,
            'filearea' => quizimages::AREA, 'itemid' => $teacher->id, 'filepath' => '/', 'filename' => 'a.png'], 'png');
        $folder = $generator->create_module('folder', ['course' => $course->id, 'cmidnumber' => 'oksigeniaclasstools-board-c7']);
        $grouping = $generator->create_grouping(['courseid' => $course->id, 'idnumber' => 'oksigeniaclasstools-1766400000-123']);

        // Its tour, as the old plugin made it.
        $DB->delete_records('tool_usertours_tours', ['name' => tour::NAME]);
        $tourid = $DB->insert_record('tool_usertours_tours', (object) ['name' => 'tourname,' . $old,
            'description' => 'tourdescription,' . $old, 'pathmatch' => '/course/view.php%', 'enabled' => 1, 'sortorder' => 0,
            'configdata' => json_encode(['filtervalues' => ['cssselector' => ['li[data-key="' . $old . '"]']]])]);
        $DB->insert_record('tool_usertours_steps', (object) ['tourid' => $tourid, 'title' => 'tourstep1title,' . $old,
            'content' => 'tourstep1content,' . $old, 'targettype' => 0, 'targetvalue' => 'li[data-key="' . $old . '"]',
            'sortorder' => 0, 'configdata' => '{}']);

        $moved = from_old_name::run(self::installxml());

        // The rows, with their ids, and the next one goes on from the last.
        $this->assertGreaterThanOrEqual(3, $moved['tables']);
        $this->assertSame('{"b":2}', $DB->get_field($new . '_state', 'data', ['id' => $stateid]));
        $this->assertSame(2, $DB->count_records($new . '_state'));
        $next = $DB->insert_record($new . '_state', (object) ['courseid' => $course->id, 'userid' => $teacher->id,
            'tool' => 'dice', 'data' => '{}', 'timemodified' => $now]);
        $this->assertGreaterThan($stateid, $next);
        // The old tables stay as they were.
        $this->assertSame(2, $DB->count_records($old . '_state'));

        // The tool of a note and of a suggestion, and the page of each, under the new name.
        $note = $DB->get_record($new . '_note', ['id' => $noteid]);
        $this->assertSame([$new, '/local/tekoclasstools/index.php'], [$note->component, $note->pagepath]);
        $proposal = $DB->get_record($new . '_proposal', ['id' => $proposalid]);
        $this->assertSame($new, $proposal->component);
        $this->assertStringContainsString('/local/tekoclasstools/index.php?id=', $proposal->pageurl);

        // Settings, the menu of the site, the default of a notification, the preference and the file.
        $this->assertSame('21', get_config($new, 'days'));
        $this->assertSame('https://school.example/local/tekoclasstools/help.php', get_config($new, 'helpurl'));
        $this->assertSame("Board|/local/tekoclasstools/index.php\nHome|/", get_config('core', 'custommenuitems'));
        $this->assertSame('email', get_config('message', 'email_provider_' . $new . '_shared_enabled'));
        $pref = ['userid' => $teacher->id, 'name' => $new . '_hidden'];
        $this->assertSame('5,9', $DB->get_field('user_preferences', 'value', $pref));
        $this->assertNotFalse(get_file_storage()->get_file($context->id, $new, quizimages::AREA, $teacher->id, '/', 'a.png'));
        $this->assertSame(0, $DB->count_records('files', ['component' => $old]));

        // What the board left in the course is found again.
        $this->assertSame(
            boards::IDNUMBER_PREFIX . 'c7',
            $DB->get_field('course_modules', 'idnumber', ['id' => $folder->cmid])
        );
        $this->assertSame(
            teams::GROUPING_PREFIX . '1766400000-123',
            $DB->get_field('groupings', 'idnumber', ['id' => $grouping->id])
        );

        // The same tour, with the strings and the link of this plugin: it is not added again.
        $this->assertSame(tour::NAME, $DB->get_field('tool_usertours_tours', 'name', ['id' => $tourid]));
        $step = $DB->get_record('tool_usertours_steps', ['tourid' => $tourid]);
        $this->assertSame(['tourstep1title,' . $new, 'li[data-key="' . $new . '"]'], [$step->title, $step->targetvalue]);
        $this->assertSame($tourid, tour::install());
        $this->assertSame(1, $DB->count_records('tool_usertours_tours', ['name' => tour::NAME]));
    }
}
