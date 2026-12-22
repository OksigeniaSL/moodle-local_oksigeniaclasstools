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
 * After installing: the user tour that shows teachers where the classroom tools are.
 *
 * @package    local_tekoclasstools
 * @copyright  2026 Eraorahan
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Takes the data of the plugin under its old name (local_oksigeniaclasstools, until its version 1.6.1), if the site has
 * it, and adds the tour if it is not there.
 *
 * @return bool
 */
function xmldb_local_tekoclasstools_install() {
    \local_tekoclasstools\local\from_old_name::run(__DIR__ . '/install.xml');
    \local_tekoclasstools\local\tour::install();
    return true;
}
