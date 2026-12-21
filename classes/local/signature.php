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

/**
 * The signature of the product, «Classtools, by Oksigenia»: small and at the foot of what the board hands over (the
 * pages of the teacher, the report, the mail of a shared board, the sheet of a score, the picture of a wall of ideas).
 * The plugin leads nowhere by itself: the signature is text, and a link only to the address the site's settings give.
 *
 * @package    local_oksigeniaclasstools
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class signature {
    /** @var string The plugin. */
    private const COMPONENT = 'local_oksigeniaclasstools';

    /**
     * Whether the site goes without the signature. Only the server sets it, in config.php
     * ($CFG->forced_plugin_settings['local_oksigeniaclasstools']['unsigned'] = 1), for an owner who wants it so: there
     * is no setting on screen, and every other site keeps the signature.
     *
     * @return bool
     */
    public static function unsigned(): bool {
        return !empty(get_config(self::COMPONENT, 'unsigned'));
    }

    /**
     * The words of the signature.
     *
     * @param string|null $lang The language of whoever reads it; the current one if not given.
     * @return string Empty on a site without it.
     */
    public static function text(?string $lang = null): string {
        if (self::unsigned()) {
            return '';
        }
        return get_string_manager()->get_string('app_sign', self::COMPONENT, null, $lang);
    }

    /**
     * Where the signature leads: the address of the setting «signurl», if it is one.
     *
     * @return string Empty for a signature without a link.
     */
    public static function url(): string {
        if (self::unsigned()) {
            return '';
        }
        $url = trim((string) get_config(self::COMPONENT, 'signurl'));
        return preg_match('~^https?://~i', $url) ? $url : '';
    }

    /**
     * The signature for the board and for a template: its words and its address.
     *
     * @return string[]|null text and url (empty without a link); null on a site without it.
     */
    public static function pieces(): ?array {
        $text = self::text();
        return $text === '' ? null : ['text' => $text, 'url' => self::url()];
    }

    /**
     * The signature as the foot of a page of Moodle.
     *
     * @return string HTML, empty on a site without it.
     */
    public static function foot(): string {
        $text = self::text();
        if ($text === '') {
            return '';
        }
        $url = self::url();
        $said = $url === '' ? s($text) : \html_writer::link($url, s($text), ['rel' => 'noopener']);
        return \html_writer::tag('p', $said, ['class' => 'ct-firma', 'translate' => 'no']);
    }
}
