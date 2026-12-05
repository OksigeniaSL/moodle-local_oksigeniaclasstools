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
 * The common names of the pieces of the board (data-oks-anchor="<screen>.<piece>"), for «Sugerencias» and «No entiendo
 * algo» of the kit of Oksigenia. The site gives them (pieces::board() in PHP, the one list, which also holds the help of
 * each), and this puts them on the tabs, the tools, the games, the materials and the buttons of the top bar, also on
 * those drawn later. The piece draws the notes of the centre when the page loads and when the window changes size; a
 * change of screen on the board is one too, so the notes follow what is in sight.
 *
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
'use strict';
(() => {
    const site = window.CLASSTOOLS_SITE;
    const pieces = site && site.pieces;
    if (!pieces) { return; }
    const name = () => {
        Object.keys(pieces).forEach((selector) => {
            document.querySelectorAll(selector).forEach((node) => {
                if (node.getAttribute('data-oks-anchor') !== pieces[selector]) { node.setAttribute('data-oks-anchor', pieces[selector]); }
            });
        });
    };
    name();
    const changed = () => {
        name();
        if (window.MaranduProposal) { dispatchEvent(new Event('resize')); }
    };
    document.addEventListener('classtools:tab', changed);
    document.addEventListener('classtools:part', changed);
    window.ClasstoolsPieces = { name };
})();
