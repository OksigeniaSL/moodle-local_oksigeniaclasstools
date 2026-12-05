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

namespace local_oksigeniaclasstools\local;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/local/oksigeniaclasstools/lib.php');

/**
 * Tests for the named pieces of the board and of «Which class?», and their help.
 *
 * @package    local_oksigeniaclasstools
 * @category   test
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_oksigeniaclasstools\local\pieces
 * @covers     ::local_oksigeniaclasstools_oks_ayudas
 */
#[\PHPUnit\Framework\Attributes\CoversClass(pieces::class)]
#[\PHPUnit\Framework\Attributes\CoversFunction('local_oksigeniaclasstools_oks_ayudas')]
final class pieces_test extends \advanced_testcase {
    /**
     * Every tool, game and material of the board has a common name, so a new one is not left without it.
     */
    public function test_every_tool_game_and_material_has_a_name(): void {
        $this->assertSame(array_keys(LOCAL_OKSIGENIACLASSTOOLS_TOOLS), array_keys(pieces::TOOLS));
        $this->assertEqualsCanonicalizing(array_keys(LOCAL_OKSIGENIACLASSTOOLS_GAMES), array_keys(pieces::GAMES));
        $this->assertEqualsCanonicalizing(array_keys(LOCAL_OKSIGENIACLASSTOOLS_MATERIALS), array_keys(pieces::MATERIALS));
    }

    /**
     * The names are as the kit asks: English, lower case, the screen and the piece with a dot; and each one once.
     */
    public function test_names_are_well_formed_and_unique(): void {
        $names = array_merge(array_values(pieces::board()), array_keys(pieces::CHOOSE));
        foreach ($names as $name) {
            $this->assertMatchesRegularExpression('/^[a-z]+\.[a-z0-9]+$/', $name);
        }
        $this->assertSame(count($names), count(array_unique($names)));
    }

    /**
     * Every named piece has its help, a string the plugin has in both of its languages; the tools, games, materials and
     * pieces of «Which class?» also a title, and the buttons and tabs, which already say their name, none.
     */
    public function test_every_piece_has_its_help(): void {
        $helps = pieces::helps();
        foreach (array_merge(array_values(pieces::board()), array_keys(pieces::CHOOSE)) as $name) {
            $this->assertArrayHasKey($name, $helps, $name);
            if (preg_match('/^(bar|tabs)\./', $name)) {
                $this->assertArrayNotHasKey('titulo', $helps[$name], $name);
            } else {
                $this->assertNotSame('', trim($helps[$name]['titulo']), $name);
            }
            foreach (['en', 'es'] as $lang) {
                $text = get_string_manager()->get_string($helps[$name]['cadena'], 'local_oksigeniaclasstools', null, $lang);
                $this->assertNotSame('', trim($text), $name . ' (' . $lang . ')');
            }
        }
    }

    /**
     * The kit finds the help through the callback of the plugin, and gives it in the language of whoever asks.
     */
    public function test_the_kit_reads_the_help(): void {
        $this->resetAfterTest();
        $this->assertSame(pieces::helps(), local_oksigeniaclasstools_oks_ayudas());
        $this->assertSame(pieces::helps(), notes::tool_helps('local_oksigeniaclasstools'));
        $help = notes::help('local_oksigeniaclasstools', 'tools.picker');
        $this->assertSame(get_string('app_tab_picker', 'local_oksigeniaclasstools'), $help['title']);
        $this->assertSame(get_string('app_gd_quien_what', 'local_oksigeniaclasstools'), $help['text']);
        $this->assertNull(notes::help('local_oksigeniaclasstools', 'tools.nothing'));
    }

    /**
     * The buttons of the top bar that carry a name are on the board, and the pieces of «Which class?» are named in its
     * template, all of them and no others.
     */
    public function test_the_named_pieces_are_on_the_pages(): void {
        global $CFG;
        $dir = $CFG->dirroot . '/local/oksigeniaclasstools';
        $board = file_get_contents($dir . '/app/index.html') . file_get_contents($dir . '/app/app.js');
        foreach (array_keys(pieces::BAR) as $id) {
            $this->assertMatchesRegularExpression('/id(="| = \')' . preg_quote($id, '/') . '["\']/', $board, $id);
        }
        preg_match_all('/data-oks-anchor="([^"]+)"/', file_get_contents($dir . '/templates/choose.mustache'), $m);
        $this->assertEqualsCanonicalizing(array_keys(pieces::CHOOSE), array_unique($m[1]));
    }
}
