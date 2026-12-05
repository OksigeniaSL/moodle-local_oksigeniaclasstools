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
    // The help of a piece comes in a balloon under it, or over it. A tool fills the board and the board does not scroll,
    // so when there is no room on either side the balloon stays inside the screen, over the piece. Only the box of the
    // notes is watched, once the piece puts it on the page.
    const inSight = (b) => {
        const r = b.getBoundingClientRect();
        if (!r.height || r.bottom <= innerHeight - 8) { return; }
        b.style.top = (Math.max(8, innerHeight - r.height - 8) + (scrollY || 0)) + 'px';
        b.classList.remove('sg-punta-arriba', 'sg-punta-abajo');
    };
    const watchBox = (box) => {
        new MutationObserver(() => box.querySelectorAll('.sg-globo').forEach(inSight))
            .observe(box, { childList: true, subtree: true, attributes: true, attributeFilter: ['style'] });
    };
    const found = document.querySelector('body > .sg-notas');
    if (found) {
        watchBox(found);
    } else {
        const waiting = new MutationObserver(() => {
            const box = document.querySelector('body > .sg-notas');
            if (box) { waiting.disconnect(); watchBox(box); }
        });
        waiting.observe(document.body, { childList: true });
    }
    window.ClasstoolsPieces = { name };
})();
