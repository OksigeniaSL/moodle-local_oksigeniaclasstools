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
 * Upgrade steps. Stored data is never removed, only added to.
 *
 * @package    local_oksigeniaclasstools
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Upgrade the plugin.
 *
 * @param int $oldversion
 * @return bool
 */
function xmldb_local_oksigeniaclasstools_upgrade($oldversion) {
    global $DB;
    $dbman = $DB->get_manager();

    if ($oldversion < 2026100703) {
        // What each teacher keeps of each tool in each course (scoreboard, letter wheels…).
        $table = new xmldb_table('local_oksigeniaclasstools_state');
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('courseid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('tool', XMLDB_TYPE_CHAR, '32', null, XMLDB_NOTNULL, null, null);
        $table->add_field('data', XMLDB_TYPE_TEXT, null, null, XMLDB_NOTNULL, null, null);
        $table->add_field('timemodified', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $table->add_key('courseid', XMLDB_KEY_FOREIGN, ['courseid'], 'course', ['id']);
        $table->add_key('userid', XMLDB_KEY_FOREIGN, ['userid'], 'user', ['id']);
        $table->add_index('courseid-userid-tool', XMLDB_INDEX_UNIQUE, ['courseid', 'userid', 'tool']);
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }
        upgrade_plugin_savepoint(true, 2026100703, 'local', 'oksigeniaclasstools');
    }

    if ($oldversion < 2026100800) {
        // The user tour that shows teachers where the classroom tools are (new installs get it in install.php).
        \local_oksigeniaclasstools\local\tour::install();
        upgrade_plugin_savepoint(true, 2026100800, 'local', 'oksigeniaclasstools');
    }

    if ($oldversion < 2026101100) {
        // Live sessions: votes and team buzzers from the students' devices, and the teacher's phone as a remote.
        $table = new xmldb_table('local_oksigeniaclasstools_live');
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('courseid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('code', XMLDB_TYPE_CHAR, '8', null, XMLDB_NOTNULL, null, null);
        $table->add_field('kind', XMLDB_TYPE_CHAR, '16', null, XMLDB_NOTNULL, null, null);
        $table->add_field('identity', XMLDB_TYPE_CHAR, '8', null, XMLDB_NOTNULL, null, null);
        $table->add_field('state', XMLDB_TYPE_TEXT, null, null, XMLDB_NOTNULL, null, null);
        $table->add_field('round', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('timemodified', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('timeend', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $table->add_key('courseid', XMLDB_KEY_FOREIGN, ['courseid'], 'course', ['id']);
        $table->add_key('userid', XMLDB_KEY_FOREIGN, ['userid'], 'user', ['id']);
        $table->add_index('code', XMLDB_INDEX_NOTUNIQUE, ['code']);
        $table->add_index('timeend-timemodified', XMLDB_INDEX_NOTUNIQUE, ['timeend', 'timemodified']);
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }
        $table = new xmldb_table('local_oksigeniaclasstools_livein');
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('liveid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('round', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('device', XMLDB_TYPE_CHAR, '40', null, XMLDB_NOTNULL, null, null);
        $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('team', XMLDB_TYPE_INTEGER, '4', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('answer', XMLDB_TYPE_CHAR, '32', null, XMLDB_NOTNULL, null, null);
        $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '15', null, XMLDB_NOTNULL, null, null);
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $table->add_key('liveid', XMLDB_KEY_FOREIGN, ['liveid'], 'local_oksigeniaclasstools_live', ['id']);
        $table->add_index('liveid-round-device', XMLDB_INDEX_UNIQUE, ['liveid', 'round', 'device']);
        $table->add_index('userid', XMLDB_INDEX_NOTUNIQUE, ['userid']);
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }
        upgrade_plugin_savepoint(true, 2026101100, 'local', 'oksigeniaclasstools');
    }

    if ($oldversion < 2026102300) {
        // The calculator and the score came after the choice of materials was saved: they are shown too.
        require_once(__DIR__ . '/../lib.php');
        local_oksigeniaclasstools_show_new('materials', ['calc', 'score']);
        upgrade_plugin_savepoint(true, 2026102300, 'local', 'oksigeniaclasstools');
    }
    if ($oldversion < 2026110500) {
        // Four games on the shared exercise format: shown on sites that already chose their games.
        require_once(__DIR__ . '/../lib.php');
        local_oksigeniaclasstools_show_new('games', ['ordenar', 'clasificar', 'errores', 'quiensoy']);
        upgrade_plugin_savepoint(true, 2026110500, 'local', 'oksigeniaclasstools');
    }
    if ($oldversion < 2026110800) {
        // The balance scale: shown on sites that already chose their materials.
        require_once(__DIR__ . '/../lib.php');
        local_oksigeniaclasstools_show_new('materials', ['balanza']);
        upgrade_plugin_savepoint(true, 2026110800, 'local', 'oksigeniaclasstools');
    }
    if ($oldversion < 2026110900) {
        // The coordinate plane: shown on sites that already chose their materials.
        require_once(__DIR__ . '/../lib.php');
        local_oksigeniaclasstools_show_new('materials', ['plano']);
        upgrade_plugin_savepoint(true, 2026110900, 'local', 'oksigeniaclasstools');
    }
    if ($oldversion < 2026111300) {
        // The fixed remote of each teacher.
        $table = new xmldb_table('local_oksigeniaclasstools_remote');
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('token', XMLDB_TYPE_CHAR, '40', null, XMLDB_NOTNULL, null, null);
        $table->add_field('enabled', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('state', XMLDB_TYPE_TEXT, null, null, null, null, null);
        $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('timemodified', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $table->add_key('userid', XMLDB_KEY_FOREIGN_UNIQUE, ['userid'], 'user', ['id']);
        $table->add_index('token', XMLDB_INDEX_UNIQUE, ['token']);
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }
        upgrade_plugin_savepoint(true, 2026111300, 'local', 'oksigeniaclasstools');
    }
    if ($oldversion < 2026111600) {
        // Real uses of the tools, for the teacher's stickers.
        $table = new xmldb_table('local_oksigeniaclasstools_uses');
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('courseid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('cromo', XMLDB_TYPE_CHAR, '20', null, XMLDB_NOTNULL, null, null);
        $table->add_field('day', XMLDB_TYPE_INTEGER, '8', null, XMLDB_NOTNULL, null, null);
        $table->add_field('week', XMLDB_TYPE_INTEGER, '6', null, XMLDB_NOTNULL, null, null);
        $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $table->add_key('userid', XMLDB_KEY_FOREIGN, ['userid'], 'user', ['id']);
        $table->add_index('userid-cromo-courseid-day', XMLDB_INDEX_UNIQUE, ['userid', 'cromo', 'courseid', 'day']);
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }
        upgrade_plugin_savepoint(true, 2026111600, 'local', 'oksigeniaclasstools');
    }
    if ($oldversion < 2026111700) {
        // The answers of an exit ticket are sentences: room for them.
        $table = new xmldb_table('local_oksigeniaclasstools_livein');
        $field = new xmldb_field('answer', XMLDB_TYPE_CHAR, '255', null, XMLDB_NOTNULL, null, null, 'team');
        $dbman->change_field_precision($table, $field);
        upgrade_plugin_savepoint(true, 2026111700, 'local', 'oksigeniaclasstools');
    }
    if ($oldversion < 2026112500) {
        // The timeline: shown on sites that already chose their materials.
        require_once(__DIR__ . '/../lib.php');
        local_oksigeniaclasstools_show_new('materials', ['tiempo']);
        upgrade_plugin_savepoint(true, 2026112500, 'local', 'oksigeniaclasstools');
    }
    if ($oldversion < 2026112700) {
        // Clap echo: shown on sites that already chose their games.
        require_once(__DIR__ . '/../lib.php');
        local_oksigeniaclasstools_show_new('games', ['eco']);
        upgrade_plugin_savepoint(true, 2026112700, 'local', 'oksigeniaclasstools');
    }
    if ($oldversion < 2026112800) {
        // The 3D shapes: shown on sites that already chose their materials.
        require_once(__DIR__ . '/../lib.php');
        local_oksigeniaclasstools_show_new('materials', ['cuerpos']);
        upgrade_plugin_savepoint(true, 2026112800, 'local', 'oksigeniaclasstools');
    }
    if ($oldversion < 2026112900) {
        // The stickers learned in the guided helps.
        $table = new xmldb_table('local_oksigeniaclasstools_learnt');
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('courseid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('cromo', XMLDB_TYPE_CHAR, '20', null, XMLDB_NOTNULL, null, null);
        $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $table->add_key('userid', XMLDB_KEY_FOREIGN, ['userid'], 'user', ['id']);
        $table->add_index('userid-cromo', XMLDB_INDEX_UNIQUE, ['userid', 'cromo']);
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }
        upgrade_plugin_savepoint(true, 2026112900, 'local', 'oksigeniaclasstools');
    }
    if ($oldversion < 2026114300) {
        // How much each tool, game and material is used, for the administrator's report.
        $table = new xmldb_table('local_oksigeniaclasstools_tally');
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('courseid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('day', XMLDB_TYPE_INTEGER, '8', null, XMLDB_NOTNULL, null, null);
        $table->add_field('who', XMLDB_TYPE_CHAR, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('tool', XMLDB_TYPE_CHAR, '40', null, XMLDB_NOTNULL, null, null);
        $table->add_field('opens', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('seconds', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $table->add_key('courseid', XMLDB_KEY_FOREIGN, ['courseid'], 'course', ['id']);
        $table->add_index('courseid-day-who-tool', XMLDB_INDEX_UNIQUE, ['courseid', 'day', 'who', 'tool']);
        $table->add_index('day', XMLDB_INDEX_NOTUNIQUE, ['day']);
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }
        upgrade_plugin_savepoint(true, 2026114300, 'local', 'oksigeniaclasstools');
    }
    if ($oldversion < 2026120102) {
        // The last step of the teachers' tour: the video or guide of help.
        \local_oksigeniaclasstools\local\tour::add_help_step();
        upgrade_plugin_savepoint(true, 2026120102, 'local', 'oksigeniaclasstools');
    }
    if ($oldversion < 2026120105) {
        // What teachers share with the whole site: class lists, letter wheels and locks.
        $table = new xmldb_table('local_oksigeniaclasstools_shared');
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('kind', XMLDB_TYPE_CHAR, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('name', XMLDB_TYPE_CHAR, '100', null, XMLDB_NOTNULL, null, null);
        $table->add_field('data', XMLDB_TYPE_TEXT, null, null, XMLDB_NOTNULL, null, null);
        $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('timemodified', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $table->add_key('userid', XMLDB_KEY_FOREIGN, ['userid'], 'user', ['id']);
        $table->add_index('kind-name', XMLDB_INDEX_NOTUNIQUE, ['kind', 'name']);
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }
        upgrade_plugin_savepoint(true, 2026120105, 'local', 'oksigeniaclasstools');
    }
    if ($oldversion < 2026120107) {
        // The presentation tab (Canva) is gone: its recent presentations, what it was used for, and its place among the
        // tabs the site shows.
        $DB->delete_records('local_oksigeniaclasstools_state', ['tool' => 'presentaciones']);
        $DB->delete_records('local_oksigeniaclasstools_tally', ['tool' => 'presentacion']);
        $tools = get_config('local_oksigeniaclasstools', 'tools');
        if ($tools !== false) {
            $tools = implode(',', array_diff(explode(',', $tools), ['presentacion']));
            set_config('tools', $tools, 'local_oksigeniaclasstools');
        }
        upgrade_plugin_savepoint(true, 2026120107, 'local', 'oksigeniaclasstools');
    }
    if ($oldversion < 2026120500) {
        // «Sugerencias» and «No entiendo algo» of the kit of Oksigenia (copied from Marandu): their own tables.
        if (!$dbman->table_exists('local_oksigeniaclasstools_proposal')) {
            $dbman->install_one_table_from_xmldb_file(__DIR__ . '/install.xml', 'local_oksigeniaclasstools_proposal');
        }
        $table = new xmldb_table('local_oksigeniaclasstools_proposal');
        // Since Marandu 0.76.0, what each mark rounds; since 0.77.0, the piece of a doubt and its answer.
        $fields = [
            new xmldb_field('anchors', XMLDB_TYPE_TEXT, null, null, null, null, null, 'marks'),
            new xmldb_field('piece', XMLDB_TYPE_CHAR, '255', null, null, null, null, 'anchors'),
            new xmldb_field('noteid', XMLDB_TYPE_INTEGER, '10', null, null, null, null, 'piece'),
        ];
        foreach ($fields as $field) {
            if (!$dbman->field_exists($table, $field)) {
                $dbman->add_field($table, $field);
            }
        }
        foreach (['local_oksigeniaclasstools_note', 'local_oksigeniaclasstools_help'] as $name) {
            if (!$dbman->table_exists($name)) {
                $dbman->install_one_table_from_xmldb_file(__DIR__ . '/install.xml', $name);
            }
        }
        // Since Marandu 0.80.0, the scope of each: a centre of a site that several share (README, «Ámbitos»).
        $scopes = [
            'local_oksigeniaclasstools_proposal' => 'noteid',
            'local_oksigeniaclasstools_note' => 'timemissed',
            'local_oksigeniaclasstools_help' => 'timemodified',
        ];
        foreach ($scopes as $name => $after) {
            $field = new xmldb_field('scope', XMLDB_TYPE_CHAR, '100', null, null, null, null, $after);
            if (!$dbman->field_exists(new xmldb_table($name), $field)) {
                $dbman->add_field(new xmldb_table($name), $field);
            }
        }
        upgrade_plugin_savepoint(true, 2026120500, 'local', 'oksigeniaclasstools');
    }
    return true;
}
