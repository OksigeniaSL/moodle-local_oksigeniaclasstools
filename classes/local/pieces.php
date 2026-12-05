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
 * The pieces of the board and of «Which class?» with a common name (data-oks-anchor="<screen>.<piece>"), for
 * «Sugerencias» and «No entiendo algo» of the kit of Oksigenia: what each one is called, where it is on the board and its
 * help. A name never changes once given: the suggestions and the helps of the site are kept under it.
 *
 * @package    local_oksigeniaclasstools
 * @copyright  2026 Oksigenia SL <dev@oksigenia.cc>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class pieces {
    /** @var string The plugin. */
    private const COMPONENT = 'local_oksigeniaclasstools';

    /** @var string[] The tools of the board: their id there => their common name (tabs.<name>, tools.<name>). */
    public const TOOLS = [
        'temporizador' => 'timer', 'cronometro' => 'stopwatch', 'quien' => 'picker', 'grupos' => 'groups',
        'semaforo' => 'noise', 'azar' => 'chance', 'juegos' => 'games', 'material' => 'materials',
        'pizarra' => 'whiteboard', 'marcador' => 'scoreboard', 'asi' => 'rules', 'reloj' => 'clock', 'qr' => 'qr',
        'envivo' => 'live',
    ];

    /** @var string[] The games: their id => their common name (games.<name>). */
    public const GAMES = [
        'rosco' => 'letterwheel', 'simon' => 'simon', 'ahorcado' => 'hangman', 'palabra' => 'word', 'parejas' => 'pairs',
        'codigo' => 'code', 'ordenar' => 'order', 'clasificar' => 'sort', 'errores' => 'mistakes', 'quiensoy' => 'whoami',
        'eco' => 'echo',
    ];

    /** @var string[] The materials: their id => their common name (materials.<name>). */
    public const MATERIALS = [
        'rods' => 'rods', 'tangram' => 'tangram', 'line' => 'numberline', 'fractions' => 'fractions',
        'geoboard' => 'geoboard', 'base10' => 'base10', 'balanza' => 'balance', 'plano' => 'plane', 'calc' => 'calculator',
        'score' => 'score', 'tiempo' => 'timeline', 'cuerpos' => 'solids',
    ];

    /** @var array The buttons of the top bar of the board: their id => [common name, string of its name, its help]. */
    public const BAR = [
        'b-modo' => ['bar.mode', 'app_bar_mode', 'help_bar_mode'],
        'b-presentar' => ['bar.present', 'app_bar_present', 'help_bar_present'],
        'b-dividir' => ['bar.split', 'app_bar_split', 'help_bar_split'],
        'b-guia' => ['bar.guide', 'app_gd_button', 'help_bar_guide'],
        'b-sonido' => ['bar.sound', 'app_bar_sound', 'help_bar_sound'],
        'b-sala' => ['bar.room', 'app_sl_button', 'help_bar_room'],
        'b-ventana' => ['bar.window', 'app_bar_window', 'help_bar_window'],
        'b-pantalla' => ['bar.fullscreen', 'app_bar_fullscreen', 'help_bar_fullscreen'],
    ];

    /** @var array The pieces of «Which class?» (named in its template): common name => [string of its name, its help]. */
    public const CHOOSE = [
        'choose.classes' => ['choose', 'choose_desc'],
        'choose.stages' => ['choose_filter', 'help_choose_stages'],
        'choose.hide' => ['choose_hide', 'help_choose_hide'],
        'choose.continue' => ['choose_continue', 'help_choose_continue'],
        'choose.album' => ['app_cr_album', 'help_choose_album'],
        'choose.room' => ['sala', 'sala_intro'],
        'choose.standalone' => ['standalone', 'choose_standalone_desc'],
        'choose.remote' => ['choose_remote', 'help_choose_remote'],
    ];

    /** @var string[] The help of the tools without a teacher's guide; the others say what their guide says they are for. */
    private const TOOL_HELP = [
        'temporizador' => 'help_timer', 'cronometro' => 'help_stopwatch', 'qr' => 'help_qr', 'juegos' => 'help_games',
        'material' => 'help_materials',
    ];

    /**
     * The common names the board gives its pieces (app/anchors.js): a selector of the board => its name.
     *
     * @return string[]
     */
    public static function board(): array {
        $out = [];
        foreach (self::BAR as $id => [$name]) {
            $out['#' . $id] = $name;
        }
        foreach (self::TOOLS as $id => $name) {
            $out['.pestana[data-h="' . $id . '"]'] = 'tabs.' . $name;
            $out['#h-' . $id] = 'tools.' . $name;
        }
        foreach (self::GAMES as $id => $name) {
            $out['.ct-game[data-game="' . $id . '"]'] = 'games.' . $name;
        }
        foreach (self::MATERIALS as $id => $name) {
            $out['.ct-panel[data-panel="' . $id . '"]'] = 'materials.' . $name;
        }
        return $out;
    }

    /**
     * The help of each named piece, as the kit reads it (local_oksigeniaclasstools_oks_ayudas()): the string of its
     * help, which the kit reads in the language of whoever asks, and a title where what was rounded says other words (a
     * tool, a game, a material, a piece of «Which class?»). A button or a tab already says its name above the help.
     *
     * @return array Name => [cadena, and titulo where it has one].
     */
    public static function helps(): array {
        global $CFG;
        require_once($CFG->dirroot . '/local/oksigeniaclasstools/lib.php');
        $out = [];
        $add = function (string $name, string $title, string $help) use (&$out): void {
            if (get_string_manager()->string_exists($help, self::COMPONENT)) {
                $out[$name] = ($title !== '' ? ['titulo' => get_string($title, self::COMPONENT)] : []) + ['cadena' => $help];
            }
        };
        foreach (self::BAR as [$name, , $help]) {
            $add($name, '', $help);
        }
        foreach (self::TOOLS as $id => $name) {
            $help = self::TOOL_HELP[$id] ?? 'app_gd_' . $id . '_what';
            $add('tabs.' . $name, '', $help);
            $add('tools.' . $name, LOCAL_OKSIGENIACLASSTOOLS_TOOLS[$id], $help);
        }
        foreach (self::GAMES as $id => $name) {
            $add('games.' . $name, LOCAL_OKSIGENIACLASSTOOLS_GAMES[$id], 'app_gd_' . $id . '_what');
        }
        foreach (self::MATERIALS as $id => $name) {
            $add('materials.' . $name, LOCAL_OKSIGENIACLASSTOOLS_MATERIALS[$id], 'app_gd_' . $id . '_what');
        }
        foreach (self::CHOOSE as $name => [$title, $help]) {
            $add($name, $title, $help);
        }
        return $out;
    }
}
