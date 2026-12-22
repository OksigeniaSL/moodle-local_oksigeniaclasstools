<?php
// This file is part of Moodle - http://moodle.org/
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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace local_tekoclasstools\local;

/**
 * Takes the data of the plugin under the name it had until its version 1.6.1, when a site has it: this plugin is the
 * same one with a new name, and installs with everything the old one kept.
 *
 * - the rows of each old table are copied into its new one, with the same ids. The old tables stay as they were, so the
 *   old plugin's code, if it is still on disk, does not break before it is uninstalled (that drops them);
 * - the settings, the site's message defaults, the files, the user preferences, the tasks (with a schedule of their
 *   own, or waiting to run) and the notifications already received pass to the new name;
 * - the addresses of the old plugin kept in the site's settings (a menu entry) point to the new one;
 * - what the board left in the courses under the old name is found again: the folders of the boards shared with a
 *   class and the groupings saved from the board;
 * - the teachers' tour, with what each teacher already saw of it.
 *
 * The capabilities are copied by Moodle itself (clonepermissionsfrom in db/access.php), in every context. Afterwards the
 * old plugin is uninstalled: what it still owns is empty or was already copied.
 *
 * @package    local_tekoclasstools
 * @copyright  2026 Eraorahan
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class from_old_name {
    /** The component of the plugin until its version 1.6.1. */
    public const OLD = 'local_oksigeniaclasstools';

    /** The component of this plugin. */
    public const NEW = 'local_tekoclasstools';

    /** The version of the old plugin since which its tables are the ones copied here (1.5.0). */
    public const OLDEST = 2026120500;

    /** @var string[] Tables of Moodle with a component column whose rows are the plugin's own and keep working. */
    private const COMPONENT_TABLES = ['notifications', 'event', 'favourite', 'tag_instance', 'comments', 'rating'];

    /** @var string[] Columns of the plugin's own tables that name a plugin. */
    private const COMPONENT_COLUMNS = ['component', 'plugin', 'tool'];

    /** @var string[] Columns of the plugin's own tables that hold the address of a page. */
    private const PATH_COLUMNS = ['pageurl', 'pagepath'];

    /**
     * Whether the site has the old plugin, or had it and its data is still there.
     *
     * @return bool
     */
    public static function there(): bool {
        global $DB;
        return $DB->record_exists('config_plugins', ['plugin' => self::OLD, 'name' => 'version']);
    }

    /**
     * Moves everything of the old plugin to this one, if the site had the old one.
     *
     * @param string $installxml This plugin's db/install.xml.
     * @return int[] What was moved, by kind, for the tests; empty on a site without the old plugin.
     * @throws \moodle_exception If the old plugin is older than its version 1.5.0: it has to be updated first.
     */
    public static function run(string $installxml): array {
        global $DB;
        if (!self::there()) {
            return [];
        }
        $version = (int) $DB->get_field('config_plugins', 'value', ['plugin' => self::OLD, 'name' => 'version']);
        if ($version < self::OLDEST) {
            throw new \moodle_exception('oldnametooold', self::NEW, '', self::OLD);
        }
        $paths = ['/local/oksigeniaclasstools/' => '/local/tekoclasstools/'];
        $moved = [];
        $moved['tables'] = self::tables($installxml);
        $moved['settings'] = self::settings($paths);
        $moved['paths'] = self::paths($paths);
        $moved['files'] = self::files();
        $moved['preferences'] = self::preferences();
        $moved['tasks'] = self::tasks();
        $moved['rows'] = self::component_rows($paths);
        $moved['course'] = self::course_marks();
        $moved['tour'] = self::tour();
        // Whatever the caches keep of the old plugin's tables or settings.
        purge_all_caches();
        return $moved;
    }

    /**
     * The rows of each old table, into its new one (just made, empty), with the same ids; then the new table's sequence
     * goes on from the last id. Only the columns both tables have: the new table is the old one's last version.
     *
     * @param string $installxml This plugin's db/install.xml.
     * @return int How many tables.
     */
    private static function tables(string $installxml): int {
        global $DB;
        $dbman = $DB->get_manager();
        $file = new \xmldb_file($installxml);
        if (!$file->loadXMLStructure()) {
            throw new \coding_exception('Cannot read ' . $installxml);
        }
        $count = 0;
        foreach ($file->getStructure()->getTables() as $table) {
            $newname = $table->getName();
            $oldname = self::OLD . substr($newname, strlen(self::NEW));
            if (strpos($newname, self::NEW) !== 0 || !$dbman->table_exists($oldname) || !$dbman->table_exists($newname)) {
                continue;
            }
            // Never over data: the new table must be the one Moodle has just made.
            if ($DB->count_records($newname) > 0) {
                throw new \moodle_exception('generalexceptionmessage', 'error', '', "$newname is not empty");
            }
            $columns = array_intersect(array_keys($DB->get_columns($newname)), array_keys($DB->get_columns($oldname)));
            $list = implode(', ', $columns);
            $DB->execute("INSERT INTO {{$newname}} ($list) SELECT $list FROM {{$oldname}}");
            $dbman->reset_sequence(new \xmldb_table($newname));
            $count++;
        }
        return $count;
    }

    /**
     * The old plugin's settings, and the site's defaults for its notifications (plugin «message»), with the new name.
     *
     * @param string[] $paths Old web path => new.
     * @return int How many settings.
     */
    private static function settings(array $paths): int {
        global $DB;
        $count = 0;
        foreach ($DB->get_records('config_plugins', ['plugin' => self::OLD]) as $row) {
            if ($row->name === 'version') {
                continue;
            }
            set_config($row->name, strtr((string) $row->value, $paths), self::NEW);
            $count++;
        }
        $like = $DB->sql_like('name', ':name');
        $rows = $DB->get_records_select(
            'config_plugins',
            "plugin = 'message' AND $like",
            ['name' => '%' . $DB->sql_like_escape('_provider_' . self::OLD . '_') . '%']
        );
        foreach ($rows as $row) {
            $name = str_replace('_provider_' . self::OLD . '_', '_provider_' . self::NEW . '_', $row->name);
            set_config($name, $row->value, 'message');
            $count++;
        }
        return $count;
    }

    /**
     * The old plugin's addresses kept in the site's settings (a menu entry), to this plugin's.
     *
     * @param string[] $paths Old web path => new.
     * @return int How many settings changed.
     */
    private static function paths(array $paths): int {
        global $DB;
        $count = 0;
        foreach ($paths as $from => $to) {
            $like = $DB->sql_like('value', ':value');
            $params = ['value' => '%' . $DB->sql_like_escape($from) . '%'];
            foreach ($DB->get_records_select('config', $like, $params) as $row) {
                set_config($row->name, str_replace($from, $to, $row->value));
                $count++;
            }
            $notold = 'plugin <> :old AND ' . $like;
            foreach ($DB->get_records_select('config_plugins', $notold, $params + ['old' => self::OLD]) as $row) {
                set_config($row->name, str_replace($from, $to, $row->value), $row->plugin);
                $count++;
            }
        }
        return $count;
    }

    /**
     * The old plugin's files, to this component, with the hash of their new path.
     *
     * @return int How many files.
     */
    private static function files(): int {
        global $DB;
        $count = 0;
        $fields = 'id, contextid, filearea, itemid, filepath, filename';
        $rs = $DB->get_recordset('files', ['component' => self::OLD], 'id', $fields);
        foreach ($rs as $file) {
            $DB->update_record('files', (object) [
                'id' => $file->id,
                'component' => self::NEW,
                'pathnamehash' => \file_storage::get_pathname_hash(
                    (int) $file->contextid,
                    self::NEW,
                    $file->filearea,
                    (int) $file->itemid,
                    $file->filepath,
                    $file->filename
                ),
            ]);
            $count++;
        }
        $rs->close();
        return $count;
    }

    /**
     * The user preferences with the old name inside (the plugin's own, and its notifications'), renamed.
     *
     * @return int How many preferences.
     */
    private static function preferences(): int {
        global $DB;
        $count = 0;
        $rs = $DB->get_recordset_select(
            'user_preferences',
            $DB->sql_like('name', ':name'),
            ['name' => '%' . $DB->sql_like_escape(self::OLD) . '%'],
            'id',
            'id, userid, name'
        );
        foreach ($rs as $pref) {
            $name = str_replace(self::OLD, self::NEW, $pref->name);
            if ($DB->record_exists('user_preferences', ['userid' => $pref->userid, 'name' => $name])) {
                continue;
            }
            $DB->set_field('user_preferences', 'name', $name, ['id' => $pref->id]);
            $count++;
        }
        $rs->close();
        return $count;
    }

    /**
     * The scheduled tasks (with their schedule, if the site changed it) and the ad hoc tasks still waiting, to this
     * plugin's classes. Moodle then sets the defaults of the scheduled ones that kept the plugin's own.
     *
     * @return int How many tasks.
     */
    private static function tasks(): int {
        global $DB;
        $count = 0;
        foreach (['task_scheduled', 'task_adhoc'] as $table) {
            foreach ($DB->get_records($table, ['component' => self::OLD], 'id', 'id, classname') as $task) {
                $DB->update_record($table, (object) [
                    'id' => $task->id,
                    'component' => self::NEW,
                    'classname' => self::renamed($task->classname),
                ]);
                $count++;
            }
        }
        return $count;
    }

    /**
     * Rows of Moodle that name the plugin (its notifications, its calendar events, favourites, tags, comments,
     * ratings), and, in the plugin's own tables, the plugins named by a row (the tool of a suggestion, of a note or of
     * a help) and the addresses of this plugin's pages (where a note was pinned).
     *
     * @param string[] $paths Old web path => new.
     * @return int How many rows.
     */
    private static function component_rows(array $paths): int {
        global $DB;
        $dbman = $DB->get_manager();
        $count = 0;
        foreach (self::COMPONENT_TABLES as $table) {
            if (!$dbman->field_exists($table, 'component')) {
                continue;
            }
            $count += $DB->count_records($table, ['component' => self::OLD]);
            $DB->set_field($table, 'component', self::NEW, ['component' => self::OLD]);
        }
        foreach ($DB->get_tables(false) as $table) {
            if (strpos($table, self::NEW . '_') !== 0) {
                continue;
            }
            $columns = array_keys($DB->get_columns($table));
            foreach (array_intersect(self::COMPONENT_COLUMNS, $columns) as $column) {
                $count += $DB->count_records($table, [$column => self::OLD]);
                $DB->set_field($table, $column, self::NEW, [$column => self::OLD]);
            }
            foreach (array_intersect(self::PATH_COLUMNS, $columns) as $column) {
                foreach ($paths as $from => $to) {
                    $like = $DB->sql_like($column, ':value');
                    $params = ['value' => '%' . $DB->sql_like_escape($from) . '%'];
                    foreach ($DB->get_records_select($table, $like, $params, 'id', "id, $column") as $row) {
                        $DB->set_field($table, $column, str_replace($from, $to, $row->$column), ['id' => $row->id]);
                        $count++;
                    }
                }
            }
        }
        return $count;
    }

    /**
     * What the board left in the courses under the old name, so that it is found again: the folders of the boards
     * shared with a class (the id number of their course module) and the groupings saved from the board (theirs).
     *
     * @return int How many folders and groupings.
     */
    private static function course_marks(): int {
        global $DB;
        $count = 0;
        $marks = [
            'course_modules' => ['oksigeniaclasstools-board-', boards::IDNUMBER_PREFIX],
            'groupings' => ['oksigeniaclasstools-', teams::GROUPING_PREFIX],
        ];
        foreach ($marks as $table => [$from, $to]) {
            $like = $DB->sql_like('idnumber', ':value');
            $params = ['value' => $DB->sql_like_escape($from) . '%'];
            foreach ($DB->get_records_select($table, $like, $params, 'id', 'id, idnumber') as $row) {
                $DB->set_field($table, 'idnumber', $to . substr($row->idnumber, strlen($from)), ['id' => $row->id]);
                $count++;
            }
        }
        return $count;
    }

    /**
     * The teachers' tour of the old plugin, with this plugin's strings and links: the same tour, so whoever saw it does
     * not see it again.
     *
     * @return int How many tours and steps changed.
     */
    private static function tour(): int {
        global $DB;
        $dbman = $DB->get_manager();
        if (!$dbman->table_exists('tool_usertours_tours')) {
            return 0;
        }
        $count = 0;
        $columns = [
            'tool_usertours_tours' => ['name', 'description', 'configdata'],
            'tool_usertours_steps' => ['title', 'content', 'targetvalue', 'configdata'],
        ];
        foreach ($columns as $table => $fields) {
            $where = [];
            $params = [];
            foreach ($fields as $n => $field) {
                $where[] = $DB->sql_like($field, ':v' . $n);
                $params['v' . $n] = '%' . $DB->sql_like_escape(self::OLD) . '%';
            }
            foreach ($DB->get_records_select($table, implode(' OR ', $where), $params) as $row) {
                $update = ['id' => $row->id];
                foreach ($fields as $field) {
                    $update[$field] = str_replace(
                        [self::OLD, 'local/oksigeniaclasstools'],
                        [self::NEW, 'local/tekoclasstools'],
                        (string) $row->$field
                    );
                }
                $DB->update_record($table, (object) $update);
                $count++;
            }
        }
        return $count;
    }

    /**
     * A class of the old plugin with this plugin's name.
     *
     * @param string $class The class, with or without the first backslash.
     * @return string The new class.
     */
    private static function renamed(string $class): string {
        return (string) preg_replace('/^(\\\\?)' . preg_quote(self::OLD, '/') . '\\\\/', '$1' . self::NEW . '\\\\', $class);
    }
}
