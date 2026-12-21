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
 * Tests for the signature of the product: its words, where it leads and the site that goes without it.
 *
 * @package    local_oksigeniaclasstools
 * @category   test
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_oksigeniaclasstools\local\signature
 * @covers     ::local_oksigeniaclasstools_site
 */
#[\PHPUnit\Framework\Attributes\CoversClass(signature::class)]
#[\PHPUnit\Framework\Attributes\CoversFunction('local_oksigeniaclasstools_site')]
final class signature_test extends \advanced_testcase {
    /**
     * As installed: the words, and no link, because the plugin leads nowhere by itself.
     */
    public function test_text_without_a_link_until_the_site_gives_an_address(): void {
        $this->resetAfterTest();
        $this->assertSame('Classtools, by Oksigenia', signature::text('en'));
        $this->assertSame('', signature::url());
        $this->assertSame(['text' => 'Classtools, by Oksigenia', 'url' => ''], signature::pieces());
        $foot = signature::foot();
        $this->assertStringContainsString('Classtools, by Oksigenia', $foot);
        $this->assertStringNotContainsString('<a ', $foot);
        $this->assertSame(signature::pieces(), local_oksigeniaclasstools_site()['sign']);
    }

    /**
     * The link is the address of the settings, and only if it is a web address.
     */
    public function test_link_from_the_settings(): void {
        $this->resetAfterTest();
        set_config('signurl', 'https://example.com/', 'local_oksigeniaclasstools');
        $this->assertSame('https://example.com/', signature::url());
        $this->assertStringContainsString('href="https://example.com/"', signature::foot());
        set_config('signurl', 'javascript:alert(1)', 'local_oksigeniaclasstools');
        $this->assertSame('', signature::url());
        $this->assertStringNotContainsString('<a ', signature::foot());
    }

    /**
     * A site that goes without it: no words, no link, nothing for the board, and the mail of a shared board without
     * the piece.
     */
    public function test_unsigned_site(): void {
        $this->resetAfterTest();
        $a = (object) ['teacher' => 'Ana Ruiz', 'course' => 'Maths', 'name' => 'Fractions', 'titled' => true];
        $url = new \moodle_url('/course/view.php', ['id' => 2]);
        $this->assertSame('Classtools, by Oksigenia', boards::letter($a, $url, null, 'en')['credit']);
        set_config('signurl', 'https://example.com/', 'local_oksigeniaclasstools');
        set_config('unsigned', 1, 'local_oksigeniaclasstools');
        $this->assertTrue(signature::unsigned());
        $this->assertSame('', signature::text('en'));
        $this->assertSame('', signature::url());
        $this->assertNull(signature::pieces());
        $this->assertSame('', signature::foot());
        $this->assertNull(local_oksigeniaclasstools_site()['sign']);
        $this->assertArrayNotHasKey('credit', boards::letter($a, $url, null, 'en'));
    }
}
