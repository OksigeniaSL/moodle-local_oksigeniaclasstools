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
 * Plugin settings.
 *
 * @package    local_tekoclasstools
 * @copyright  2026 Eraorahan
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings = new admin_settingpage('local_tekoclasstools', get_string('pluginname', 'local_tekoclasstools'));
    $ADMIN->add('localplugins', $settings);
    // What the boards are used for, among the reports of the site, and a link to it at the top of the settings.
    $ADMIN->add('reports', new admin_externalpage(
        'local_tekoclasstools_usage',
        get_string('usage', 'local_tekoclasstools'),
        new moodle_url('/local/tekoclasstools/usage.php')
    ));
    // The suggestions of the teachers and what they did not understand, among the reports too.
    $ADMIN->add('reports', new admin_externalpage(
        'local_tekoclasstools_proposals',
        get_string('pluginname', 'local_tekoclasstools') . ': ' . get_string('proposals:title', 'local_tekoclasstools'),
        new moodle_url('/local/tekoclasstools/proposals.php'),
        'local/tekoclasstools:proposals'
    ));
    if ($ADMIN->fulltree) {
        $settings->add(new admin_setting_heading(
            'local_tekoclasstools/usage',
            '',
            html_writer::link(
                new moodle_url('/local/tekoclasstools/usage.php'),
                get_string('usage_see', 'local_tekoclasstools')
            )
        ));
        $settings->add(new admin_setting_configselect(
            'local_tekoclasstools/namestyle',
            get_string('namestyle', 'local_tekoclasstools'),
            get_string('namestyle_desc', 'local_tekoclasstools'),
            'firstsurname',
            [
                'firstsurname' => get_string('namestyle_firstsurname', 'local_tekoclasstools'),
                'initials' => get_string('namestyle_initials', 'local_tekoclasstools'),
                'first' => get_string('namestyle_first', 'local_tekoclasstools'),
                'full' => get_string('namestyle_full', 'local_tekoclasstools'),
            ]
        ));
        $settings->add(new admin_setting_configtext(
            'local_tekoclasstools/days',
            get_string('days', 'local_tekoclasstools'),
            get_string('days_desc', 'local_tekoclasstools'),
            90,
            PARAM_INT,
            4
        ));
        require_once(__DIR__ . '/lib.php');
        $modes = [];
        foreach (LOCAL_TEKOCLASSTOOLS_MODES as $mode) {
            $modes[$mode] = get_string('mode_' . $mode, 'local_tekoclasstools');
        }
        $settings->add(new admin_setting_configselect(
            'local_tekoclasstools/defaultmode',
            get_string('defaultmode', 'local_tekoclasstools'),
            get_string('defaultmode_desc', 'local_tekoclasstools'),
            'primary',
            $modes
        ));
        // And by category: a category (and the ones below it) can start in another mode.
        $settings->add(new \local_tekoclasstools\admin\setting_categorymodes());
        $levels = [];
        foreach (LOCAL_TEKOCLASSTOOLS_LEVELS as $level) {
            $levels[$level] = get_string('level_' . $level, 'local_tekoclasstools');
        }
        $settings->add(new admin_setting_configmulticheckbox(
            'local_tekoclasstools/levels',
            get_string('levels', 'local_tekoclasstools'),
            get_string('levels_desc', 'local_tekoclasstools'),
            array_fill_keys(array_keys($levels), 1),
            $levels
        ));
        // What the site shows: tools, games and materials (all of them unless the administrator leaves some out).
        $shown = [
            'tools' => LOCAL_TEKOCLASSTOOLS_TOOLS,
            'games' => LOCAL_TEKOCLASSTOOLS_GAMES,
            'materials' => LOCAL_TEKOCLASSTOOLS_MATERIALS,
        ];
        foreach ($shown as $name => $all) {
            $choices = array_map(fn($key) => get_string($key, 'local_tekoclasstools'), $all);
            $settings->add(new admin_setting_configmulticheckbox(
                'local_tekoclasstools/' . $name,
                get_string('show_' . $name, 'local_tekoclasstools'),
                get_string('show_' . $name . '_desc', 'local_tekoclasstools'),
                array_fill_keys(array_keys($all), 1),
                $choices
            ));
        }
        $settings->add(new admin_setting_configcheckbox(
            'local_tekoclasstools/students',
            get_string('students', 'local_tekoclasstools'),
            get_string('students_desc', 'local_tekoclasstools'),
            0
        ));
        $settings->add(new admin_setting_configtext(
            'local_tekoclasstools/helpurl',
            get_string('helpurl', 'local_tekoclasstools'),
            get_string('helpurl_desc', 'local_tekoclasstools'),
            '',
            PARAM_URL
        ));
        $settings->add(new admin_setting_configcheckbox(
            'local_tekoclasstools/shared',
            get_string('shared', 'local_tekoclasstools'),
            get_string('shared_desc', 'local_tekoclasstools'),
            1
        ));
        $settings->add(new admin_setting_configcheckbox(
            'local_tekoclasstools/menu',
            get_string('menu', 'local_tekoclasstools'),
            get_string('menu_desc', 'local_tekoclasstools'),
            1
        ));
        $settings->add(new admin_setting_configcheckbox(
            'local_tekoclasstools/live',
            get_string('live', 'local_tekoclasstools'),
            get_string('live_desc', 'local_tekoclasstools'),
            1
        ));
        $settings->add(new admin_setting_configcheckbox(
            'local_tekoclasstools/livenotice',
            get_string('livenotice', 'local_tekoclasstools'),
            get_string('livenotice_desc', 'local_tekoclasstools'),
            1
        ));
        // The fixed remote turns itself off after these hours without orders from the phone (0: never).
        $settings->add(new admin_setting_configselect(
            'local_tekoclasstools/remoteoff',
            get_string('remoteoff', 'local_tekoclasstools'),
            get_string('remoteoff_desc', 'local_tekoclasstools'),
            2,
            [
                0 => get_string('remoteoff_never', 'local_tekoclasstools'),
                1 => get_string('remoteoff_one', 'local_tekoclasstools'),
                2 => get_string('remoteoff_hours', 'local_tekoclasstools', 2),
                4 => get_string('remoteoff_hours', 'local_tekoclasstools', 4),
                8 => get_string('remoteoff_hours', 'local_tekoclasstools', 8),
            ]
        ));
        // The teacher's stickers: on or off, and what makes a use real.
        $settings->add(new admin_setting_configcheckbox(
            'local_tekoclasstools/logros',
            get_string('logros', 'local_tekoclasstools'),
            get_string('logros_desc', 'local_tekoclasstools'),
            1
        ));
        foreach (['logros_devices' => 5, 'logros_picks' => 5, 'logros_students' => 8] as $name => $default) {
            $settings->add(new admin_setting_configtext(
                'local_tekoclasstools/' . $name,
                get_string($name, 'local_tekoclasstools'),
                get_string($name . '_desc', 'local_tekoclasstools'),
                $default,
                PARAM_INT,
                4
            ));
        }
        // The teachers' room: on or off, and the span of time it counts (the last weeks, or seasons).
        $settings->add(new admin_setting_configcheckbox(
            'local_tekoclasstools/sala',
            get_string('sala', 'local_tekoclasstools'),
            get_string('sala_desc', 'local_tekoclasstools'),
            1
        ));
        $settings->add(new admin_setting_configtext(
            'local_tekoclasstools/sala_weeks',
            get_string('sala_weeks', 'local_tekoclasstools'),
            get_string('sala_weeks_desc', 'local_tekoclasstools'),
            \local_tekoclasstools\local\sala::WEEKS,
            PARAM_INT,
            4
        ));
        $settings->add(new admin_setting_configtextarea(
            'local_tekoclasstools/sala_seasons',
            get_string('sala_seasons', 'local_tekoclasstools'),
            get_string('sala_seasons_desc', 'local_tekoclasstools'),
            '',
            PARAM_TEXT
        ));
        // Where the signature of the product leads: nowhere, until the site gives an address.
        $settings->add(new admin_setting_configtext(
            'local_tekoclasstools/signurl',
            get_string('signurl', 'local_tekoclasstools'),
            get_string('signurl_desc', 'local_tekoclasstools'),
            '',
            PARAM_URL,
            40
        ));
        // Exercises written by the AI of the site, from Moodle 4.5.
        if (class_exists('\\core_ai\\manager')) {
            $settings->add(new admin_setting_configcheckbox(
                'local_tekoclasstools/ai',
                get_string('ai', 'local_tekoclasstools'),
                get_string('ai_desc', 'local_tekoclasstools'),
                1
            ));
        }
    }
}
