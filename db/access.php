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
 * Capabilities: whoever teaches a course can open the tools with its students (names and photos), and ask the AI
 * of the site for exercises.
 *
 * @package    local_tekoclasstools
 * @copyright  2026 Eraorahan
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$capabilities = [
    'local/tekoclasstools:use' => [
        'clonepermissionsfrom' => 'local/oksigeniaclasstools:use',
        'riskbitmask' => RISK_PERSONAL,
        'captype' => 'write',
        'contextlevel' => CONTEXT_COURSE,
        'archetypes' => [
            'editingteacher' => CAP_ALLOW,
            'teacher' => CAP_ALLOW,
            'manager' => CAP_ALLOW,
        ],
    ],
    // Deleting any class list, letter wheel or lock a teacher shared with the school (each author can delete theirs).
    'local/tekoclasstools:manageshared' => [
        'clonepermissionsfrom' => 'local/oksigeniaclasstools:manageshared',
        'riskbitmask' => RISK_DATALOSS,
        'captype' => 'write',
        'contextlevel' => CONTEXT_SYSTEM,
        'archetypes' => [
            'manager' => CAP_ALLOW,
        ],
    ],
    // Asking the AI of the site for exercises (Moodle 4.5 and later, when the site has a provider).
    'local/tekoclasstools:generate' => [
        'clonepermissionsfrom' => 'local/oksigeniaclasstools:generate',
        'captype' => 'write',
        'contextlevel' => CONTEXT_COURSE,
        'archetypes' => [
            'editingteacher' => CAP_ALLOW,
            'teacher' => CAP_ALLOW,
            'manager' => CAP_ALLOW,
        ],
    ],
    // Propose an improvement of a tool, with a picture of its screen: where a tool shows the button, to every account.
    'local/tekoclasstools:propose' => [
        'clonepermissionsfrom' => 'local/oksigeniaclasstools:propose',
        'captype' => 'write',
        'contextlevel' => CONTEXT_SYSTEM,
        'archetypes' => ['user' => CAP_ALLOW],
    ],
    // Read the proposals and close them, besides the people chosen to receive them.
    'local/tekoclasstools:proposals' => [
        'clonepermissionsfrom' => 'local/oksigeniaclasstools:proposals',
        'riskbitmask' => RISK_PERSONAL,
        'captype' => 'read',
        'contextlevel' => CONTEXT_SYSTEM,
        'archetypes' => ['manager' => CAP_ALLOW],
    ],
];
