# Changelog

## 1.7.1 (2026-12-22)

- A site that installs the plugin from the repository (`git archive`, or the source archive of a release) gets the same
  files as with the zip of the release: the development tools, the notes for developers and the provenance seals stay
  in the repository.

## 1.7.0 (2026-12-22)

- **The plugin has a new component name, `local_tekoclasstools`** (before, `local_oksigeniaclasstools`), and its pages
  are at `/local/tekoclasstools/`. It is the same plugin: on a site that has the old one (1.5.0 or later, better
  1.6.1), installing this one brings everything by itself: the tables with their ids, the settings, the permissions of
  each role, the preferences of each teacher, the pictures, the scheduled tasks, the teachers' tour, and the folders of
  shared boards and the groupings that the board left in the courses. Then the old plugin is uninstalled. The links of
  the menu of the site are changed by the install; a permanent redirect in the web server from the old folder keeps
  the other links working. Backups of courses made with the old plugin do not carry its data into this one.
- The names that follow the component change with it: the capabilities (`local/tekoclasstools:use` and the rest), the
  web service functions (`local_tekoclasstools_…`), the tables and the preferences.

## 1.6.1 (2026-12-22)

- The plugin is called **Class tools (Classtools)** and its signature says **Classtools**. The copyright holder of the
  code is Eraorahan; the licence is still the GNU GPL v3 or later.
- The last step of the teachers' tour, on a site without a guide of its own, opens the guide of Classtools in the
  repository of the plugin, in the language of the teacher, and says **Read the guide**.
- **Suggestions**: no suggestion leaves the site by default. **Pass to development** and its tab only show on a site
  whose administrator sets a receiver (`proposalreceiver`, an https address); before, a site that signed had one of
  series. The answers greet a person by the name of use of Family under its new name too.
- With Marandu on the site, the mail of a shared board finds it by its new name (`local_tekomarandu`) and by the one
  it had before; the notices of the suggestions stay out of its channel under both names.
- For other plugins: the pieces of the board are named with `data-sg-anchor` and their help is given by
  `local_tekoclasstools_sg_ayudas()` (before, `data-oks-anchor` and `_oks_ayudas()`).

## 1.6.0 (2026-12-21)

- In the middle of a game on a low screen (a whiteboard at 1280 × 664, a Chromebook at 1366 × 768): the keyboard of
  Hangman no longer falls out at the foot of its panel, also with the settings open again, and the squares of Word are
  larger. Balloons, slots, message and keys take their size from the room there is; on a low board the squares of Word
  go beside the keyboard.
- On a narrow screen the top bar keeps to two rows: the buttons that fell to a third one lose their names and stay
  beside the name of the board.
- Old whiteboard browsers without container queries (Firefox before 110, Chrome before 105): the board measures its
  boxes itself, so Word shows its squares, the pads of Simon and Clap echo stay inside, the calculator and two tools at
  once keep their layout, the zones of the templates of ideas keep their tint, and the guided helps find their
  switches. Checked in a real Firefox 98 at 1280 × 664, 1280 × 600, 960 × 540, 1366 × 768 and 1517 × 717.
- Touch screens: a button no longer stays highlighted after a tap (the highlight of the pointer is only for a pointer),
  and the keyboard gets the same look when it reaches a button.
- Groups: a long name stays beside the photo and breaks inside itself; the role goes after it, or under it.
- The buttons that ask to be pressed twice say what they do (**Press again to delete it**) instead of **Sure? Press
  again**.
- **The signature of the product**, small at the foot of what the board hands over: the page to choose a class, the teacher's
  guide, the report of use, the page of a live session on a phone while it waits, the mail of a shared board, the sheet
  of a score and the picture of a wall of ideas. Plain text: it is a link only to the address of the new site setting
  **Where the signature leads**. A site can go without it from `config.php`
  (`$CFG->forced_plugin_settings['local_tekoclasstools']['unsigned'] = 1`).
- **Suggestions**: the mail of a suggestion no longer fails on a site with a Marandu older than 0.70; at most
  10 suggestions an hour and 30 a day from one person; and on a site that goes without the signature, or with another
  receiver, its texts name nobody.
- Looks: the small labels in sentence case, the cards with their colour all around, and what comes in grows into place.
- The code of a live session is written in capitals as it is typed.
- For developers: the Moodle CI runs on a version tag (the lowest and the highest branch, with PostgreSQL and MariaDB)
  or by hand (every branch); `tools/cq_reserve.py` writes the reserve block of `app/styles.css`; the browser checks
  `in-play-fits` and `student-games`.

## 1.5.0 (2026-12-05)

- «Suggestions» is now part of Classtools and no longer needs Marandu. In the head of the teacher's guide and
  in the panel of «Which class?», a teacher marks on a picture of the screen an idea or something that does not work.
  Whoever gathers them reads, answers and closes them on their own page (Site administration › Reports › Class tools:
  Suggestions), with a summary of the ideas each day, and whoever proposed gets the answer. What is about the tool
  itself can be passed to development, without the name or the email of the person. With Marandu on the site, what does
  not work also arrives by Telegram.
- «I don't understand something», in the same sheet: the teacher rounds a piece of the board (a tab, a tool, a game, a
  material, a button of the top bar) or of «Which class?», and its help comes up at once (for the tools, games and
  materials, what the teacher's guide says they are for). If it does not make it clear, they ask; the answer can stay
  pinned on that piece for every teacher, and become its help.
- New capabilities: `local/tekoclasstools:propose` (every account) and `local/tekoclasstools:proposals`
  (managers). The button on the board is now called «Suggestions».
- «Which class?» in dark mode: the course cards are no longer underlined where the theme underlines every link of the
  page.

## 1.4.0 (2026-11-27)

- The notice of a board shared with the class names the board in its subject when it has a name of its own
  («New board in Maths 5B: Fractions»).
- By mail, in the common look of the site when it has Marandu 0.70 or later, on Moodle 5.3 and later: its
  name, colour and logo; the board's name as the heading; the board itself inside the mail (on white, at most 1040 px
  wide and 200 KB); the folder and section of the course where it is kept; a button to it; and a link to choose which
  notices reach you, as it goes to the whole class at every board. With a plain text version, and by the way Marandu
  chooses for each address. Without Marandu the mail goes as before.

## 1.3.0 (2026-11-26)

- «Propose an improvement», when the site has Marandu 0.61.2 or later: in the head of the teacher's guide and in
  the panel of «Which class?». The guide closes, the teacher marks on a picture of the board what they would change and
  says it, and it reaches whoever gathers the improvements of the site, with the tool, game or material that was on
  screen. Students never see it. Without Marandu nothing changes.

## 1.2.0 (2026-11-07)

- Score on paper: «Download» shows the sheet as it will be printed, on white with its title, and what goes on it (note
  names, glockenspiel colours, rhythm syllables, lyrics, big notes). It gives a PNG at 300 dpi, about 17 cm wide, for Word,
  Google Docs or LibreOffice; an SVG, sharp at any size; and the text of the song, as before. On paper the rows end at a
  bar line, reach the margin, and the last one ends at the final bar.
- Songs from an AI: the prompt asks it to answer «???» when it does not know a melody note by note, and the board then
  says so and suggests abcnotation.com or writing it by hand. A song whose bars do not fit its time signature is pointed
  out, and after the AI brings one the board asks to listen to it before playing it in class.

## 1.1.1 (2026-11-01)

- Students find the board: on the course bar its link now goes right after «Course», as for teachers. It was the last one,
  so it ended up in the «More» menu when it did not fit.
- Timer: the tortoise, the train, the bee, the balloon, the cheetah and the plane of the bar, painted like the racing car.

## 1.1.0 (2026-11-01)

- Coordinate plane: the points can have a colour, chosen in the panel. With another colour chosen, tapping a point changes
  it; with its own, it goes away.
- Timer: six more travellers for the bar (tortoise, high-speed train, bee, hot-air balloon, cheetah and plane), each with
  its fact, and «A different one each time», which goes on to the next when the time runs out.
- The speaker in the top bar opens the volume, kept on each computer, together with the button to mute. It starts a little
  lower than the sound was, and goes louder too. The voice of the guided helps follows it.
- Traffic light: «By hand», for boards without a microphone: the teacher turns the lights on, on the board or from the
  remote, and nothing is listened to. When the microphone fails, the board offers it.
- Low screens: the balance scale takes the height it has instead of letting its pans go under the buttons; the timeline
  shares its height between events and periods, with its lanes closer, and shortens a name longer than the screen; the
  base blocks fit in 540 pixels.
- Three new guided helps, with voice in Spanish and English: the coordinate plane (Battleship), the timeline (the history
  of the Earth) and 3D shapes (where a face ends up in the net). Two new stickers: Fleet Sinker and Century Hopper.
- The practice board says «example data».

## 1.0.0 (2026-10-31)

- First stable release: everything planned for it is done (language packs, site configuration, AMD modules and web
  services, the five points of the Moodle Marketplace review).
- The «Presentation» tab is gone, and with it the only thing that loaded from outside Moodle (canva.com, and canva.link
  for short links). Upgrading removes the recent presentations kept in each course, their place among the tabs the site
  shows and their rows in «Use of the boards».

## 0.70.1 (2026-10-31)

- «−» and «+» make the whole board smaller or bigger: buttons, tabs and fields kept their size in pixels, so on a low
  screen the bottom of the panels stayed out of reach. In browsers without clamp() (the built-in browser of older
  interactive panels) they did nothing: the board now works out the size of the page itself there.
- The rows of games and materials fit across: when the names do not fit (in Spanish, «Calculator» and «Score» were cut
  off), the long ones go to two lines and, if needed, all get smaller.
- The letter wheel's set-up scrolls on a low screen instead of leaving «Start» out of reach.
- Coordinate plane: the points are seen again (a rule of the dice of «Chance» hid them).
- Printed cards work in older browsers too (no «??» in the script).
- The screen test (#toques) also shows the system, the browser and their versions, the size the board sees and whether
  the browser reads the CSS of the board, for a photo of a panel that misbehaves.

## 0.70.0 (2026-10-24)

- Class lists pasted by hand, letter wheels and locks can be shared with the whole school: every teacher finds them in
  the same pickers, marked «From the school» with their author, and uses them as they are or copies them to change
  them. Their author updates or stops sharing them; managers can remove any (local/tekoclasstools:manageshared).
  The setting «Share with the school» turns it off. A wheel or lock of the school chosen before is chosen again after
  reloading.
- «Which class?» and the notice of a live session follow the colours of Moodle's theme, also in its dark mode (Moodle
  5.3): no white surfaces or dark-blue headings left over a dark page.

## 0.69.0 (2026-10-24)

- «Which class?» runs as an AMD module (`amd/src/choose.js`, initialised by Moodle and calling the plugin's web
  services through `core/ajax`). The board itself stays a web application of its own in `app/`, because the same
  files also run as a SCORM package, in the public demo and in the practice board, outside Moodle. Asked for in the
  Moodle plugins directory review (#2).

## 0.68.0 (2026-10-24)

- The board talks to Moodle through web services of its own (db/services.php, 31 functions), over Moodle's AJAX
  service, instead of its own AJAX scripts: each one checks the course, the capabilities and the switches of the site
  as the scripts did. The devices that join a live session with only the code, and the phone of the fixed remote, use
  service-nologin.php with their own code or key. Asked for in the Moodle plugins directory review (#5).
- Songs written as text accept their headers in Portuguese and Swedish too (origem, compasso, anacruse, upptakt).

## 0.67.0 (2026-10-24)

- «Whose turn?»: fair picking is a weighted draw now. Whoever has been picked fewer times in the last weeks has more
  chances (half as many for each pick more, never none), so turns still even out, but nobody is always left for the
  end of a round. Before, it only drew among those picked fewest times, and whoever had one pick more came out last
  in every round for weeks: an Early years teacher saw the same girl last every time, and she was sad about it.
- Pairs with the faces of the class: the name cards follow «Names in capitals», as everywhere else on the board (on
  by default in Early years).
- The fixed remote with «Live» on the board: «Start» as the big button, and what to do (vote, buzzers, quiz,
  brainstorm, exit ticket, hands up, remote) as big buttons with their icons instead of a list, so the phone invites
  to go straight to one.
- The teachers' tour ends with a video or guide of help: the one the site sets in «Video or guide of help», or the
  official page of Classtools with its video, in each teacher's language. Tours already installed get the step on
  upgrade.

## 0.66.0 (2026-10-21)

- The code is in English throughout: the comments of the board's core script (app/app.js), of its styles and of its
  page, and the names of the core script's variables and functions. What sites and browsers keep stays as it was, so
  nothing saved is lost: the ids of the tools («pizarra», «temporizador»…), the keys stored in the browser, the names
  of the saved data, the CSS classes and the ids of the page. Asked for in the Moodle plugins directory review (#4).

## 0.65.1 (2026-10-20)

- The same as 0.65.0, with a version number that is a real date (YYYYMMDDXX), as the Moodle plugins directory asks.
  The numbers before had gone past the days of the month; from now on they stay valid dates, always going up.
- Release candidate: the board has been in daily use at a school for weeks, and the plugins directory review passed.

## 0.65.0 (2026-10-20)

- Course backups now carry what the board keeps of the course. Always, the use of the boards; with users, what each
  teacher keeps of each tool (scoreboards, letter wheels, quizzes, board pages…), the picks of fair picking, the
  stickers' uses in the course and the pictures of quiz questions. The class the printed cards were made for points
  at the restored group. Restored into a course that already has them, the counts add up and each tool keeps its
  newer version. Live sessions, the fixed remote and the guided helps a teacher did belong to the teacher and stay
  out. Asked for in the Moodle plugins directory review (#1).
- Every source file carries the full Moodle boilerplate, also the scripts of the board, and names its copyright
  holder (#3).

## 0.64.0 (2026-10-19)

- What the boards are used for. Each board counts, per course and day, how many times each tool, game and material
  is chosen and how long it is on screen while in use (while someone has touched the board in the last 15 minutes),
  on teachers' boards and on students' ones apart, and sends it every couple of minutes and when it is closed. The
  administrator sees it in *Site administration → Reports → Use of the boards* (also linked at the top of the
  settings): in a course or in all of them, today, in the last 7 or 30 days or since the start, the most used by
  students first, and downloads it as a spreadsheet. A sixth-grade class explored the site freely for an hour and
  almost all of them ended up on the board, but nothing could say which tools they liked most.

## 0.63.2 (2026-10-18)

- «My stickers» and the teachers' room no longer seem to disagree. Under «4 of 25 stickers», «My stickers» says how
  many were got with the classes and how many learned in the guided helps (when there are any of the second kind).
  In the room, the teacher's own row says what their album has and the room leaves out: the stickers learned in a
  help, and the ones won before the time the room counts. Only the teacher sees it. A teacher saw 4 stickers in one
  place and 3 in the other.

## 0.63.1 (2026-10-17)

- The bar of the board never goes wider than the screen: when the buttons on top do not fit with their names (a long
  course name, the size of the board, longer words in Spanish), they keep only their icon, with the name when hovered.
  It fits again whenever they change size (the font arriving, the size buttons, another course). On campus at
  1280×760, «Full screen» was cut and the page moved sideways. With only icons, the stage button's is centred too.

## 0.63.0 (2026-10-17)

- The fixed remote, redone for the phone. On top, the tool on the board with its icon and colour; a tap opens all the
  tools as tiles. The main button is big, in the colour of the tool, with the icon it has on the board, and goes down
  when pressed; the other buttons carry their icons too, and the options go in a card of their own. «More orders»,
  the printed cards and changing the class are in a bar at the bottom, and open as sheets from below. What was sent
  shows for a moment over the bar.
- «Let a student press it»: the phone keeps only the main button of the tool on the board («Pick», «Make groups»,
  «Spin»…), huge and round, for a child to press. After each press it rests for a moment, with confetti and «Look at
  the board!», so that ten presses are not ten picks; the phone stays awake and on the whole screen; leaving is holding
  «Hold to leave», which a child does not do by chance.

## 0.62.0 (2026-10-17)

- The size of the board: «−» and «+» in its bar make everything smaller or bigger on that screen (from 70 % to 140 %,
  kept by each screen; the percentage goes back to 100 %), with no Ctrl and no browser zoom. And the board now fits
  the height of the screen too: on a wide but low screen the bottom no longer goes out of sight.
- Touch screens: some interactive panels keep a touch that has already gone, and then every tap counts as a second
  finger, which the browser does not turn into a press, so the board seemed to stop answering. The board now presses
  those taps itself (once, never twice). With a finger, the page is no longer zoomed by a pinch (the board has its own
  zoom), nor its text selected, nor the browser's menu opened by a long press.
- The instruments of the full board (ruler, set squares, protractor and compass) no longer leave the browser a drag to
  take for a pinch, and let go when the screen loses the finger, so the next touch moves them again.
- «Clear all» on the board takes the instruments away too (with nothing drawn, at once).
- A test of the screen for touch panels: with #toques at the end of the board's address, each touch the screen thinks
  is down is a circle (red if it stays four seconds), with how many there are and the last ones. A circle left with no
  finger on it is a touch the screen has not let go.

## 0.61.1 (2026-10-13)

- On the fixed remote, a switch that is on is the whole button in green, with white letters, and one that is off is
  white: whether «Scratch to reveal» or «The teacher plays too» is on is seen at a glance, without looking at the board.

## 0.61.0 (2026-10-13)

- In «Whose turn?» and «Groups», the fixed remote first asks which class: the lists of the course (its groups, such as
  a split class) and the teacher's own, as on the board.
- The fixed remote also has the options of the tool on the board, under «Options», as the board has them: the switches
  («Deal them out with suspense», «Scratch to reveal», «A role for each one», «No repeats», the noise meter's waves…),
  each choice with its name (as buttons when it is short, as a list when it is long: the game, the material, the look
  of the timer, the dice, the answers of a vote, the time of the alphabet wheel…) and the sensitivity of the noise
  meter with its two steps. What opens something to type («Numbers…», «Paste names now…») stays on the board.
- A switch or an option touched on the phone shows at once, without waiting for the board to say so.
- With the phone there, the board asks for its orders twice as often, so they arrive sooner.

## 0.60.0 (2026-10-13)

- The fixed remote shows on top the buttons of the tool on the board, with the names they have there and the main one
  first: the timer (start or pause, a minute less or more, quick times), the stopwatch, «Whose turn?», the groups (by
  number or size, how many, «Make groups» and then «Again»), the noise meter, chance (wheel, dice, coin or cards, and
  what each does), the games («Right», «Wrong», «Pass» and the answer of the alphabet wheel, which only the teacher
  sees; starting each game, clues and «Show the word»), the scoreboard (each team's points and its steps, or the class
  goal), «This is how we work», the board (curtain, pages, whose turn), the slides (whose turn, writing on top) and what
  is open in «Live». The orders for any tool go under «More orders». After an order the board says soon how it was
  left, so the phone shows «Pause» or «Again» without waiting; a button the board no longer has is not sent.
- The guided help of the fixed remote presses the timer's own buttons and opens «More orders».
- The Letter Catcher sticker says «From A to Z, letter by letter».

## 0.59.1 (2026-10-12)

- The teachers' room says what it counts: the stickers won using the tools with a class in that time, not the ones
  learned in the guided helps (which «My stickers» does count), so «1 of 25» and «no stickers» no longer look at odds.

## 0.59.0 (2026-10-12)

- The last three guided helps of the art direction, with voice in Spanish and English: printed cards (the kilo of straw
  and the kilo of iron: printed, in groups, two minutes to convince and read by the camera), the calculator (the
  museum trip with brackets, estimating first, step by step and the cube root) and Simon with syllables. With their
  stickers: the Card Raiser (read as many cards with the camera as a live session needs), the Number Cruncher (show a
  result after «Estimate first») and the Light Chaser (get a sequence of 5 or more right). Twenty helps in all.
- The practice board prints the cards as a sheet over it and has a camera of its own that sees a class drawn with the
  real marks, read by the board's own reader: a help never opens the printer or the teacher's camera.
- Printed cards: what the camera (or the phone) reads becomes the hands of the question, in its bars and «In groups»;
  and the list they were printed for is kept in Moodle too, so they keep their names when read on another computer.
- Calculator: brackets left open are closed when it works out («∛(27) = 3»); the guide says how to see an estimated
  result («Show the result», or «=» and Enter with a keyboard).
- Simon with syllables: the word on top is sized by the height too, and nothing is kept for «whose turn» when nobody
  is shown, so the pads keep their size (twice as big in Early years); changing to Early years in a game puts the
  syllables in capitals at once; and the order of the sequence is «When repeating», no longer a second «Same again».
- The browser checks no longer leave what they download in the Downloads folder.

## 0.58.0 (2026-10-12)

- Two more guided helps, from the art direction, with voice in Spanish and English: the balance scale (3x + 1 = x + 9
  and why «move it over and subtract» works) and «My exercises» (the frog's life cycle written in «Order», saved,
  played and checked). With their stickers: the X Finder (solve an equation on the scale) and the Game Maker (play one
  of your own exercises).
- Balance scale: the field of the equation and «Put» keep their size, and working an equation out no longer opens the
  boxes by itself: «Open the boxes» is the check at the end, as the teacher's guide says. The same full-size field in
  the base 10 blocks and the intervals of the number line.
- «My exercises»: the box opens empty, with the examples as a model to follow, so they are not saved again as the
  teacher's own (and those saved before are not listed twice); after saving, the new exercise stays chosen; before
  starting, the four games say «Choose the exercise and press «Start»»; and the editor scrolls inside the screen.

## 0.57.0 (2026-10-12)

- A guided help for the exit ticket, in its teacher's guide: five minutes before break, the faces and two questions,
  the class handing it in, how they are getting on and the doubts in piles; «Now you» opens and closes it. With voice
  in Spanish and English (from the art direction). The practice board has its 21 invented tickets.
- Two new stickers, drawn by the art direction: the Ticket Clipper (close an exit ticket that as many have handed in
  as a live session needs) and the Cube Unfolder (show another net of a 3D shape).

## 0.56.3 (2026-10-12)

- «Which class?»: each teacher can hide from there the courses that are not classes (a dining hall, a staff room with
  hundreds of students), with the button in the corner of the card; «Show the hidden ones» brings them back, faded,
  to open them or show them again. Only for that teacher and only on that page (a user preference, in the privacy
  export); the course and the board in it stay as they were.

## 0.56.2 (2026-10-12)

- The teacher's guide of the exit ticket and of the printed cards also shows the guided helps of «Live», after their
  own: with an exit ticket open, the guide had none.

## 0.56.1 (2026-10-12)

- The presentation has «Whose turn?» over the slide, to ask someone of the class, and «Write on it», a clear sheet with
  five colours, undo and clear; turned off, what was written goes away, so that the slides can be moved on.
- Canva's short links (canva.link, the one «Share» → «Copy link» gives) open too: Moodle asks canva.link where they
  lead. The steps follow Canva's share menu: what lets a presentation show is the access level «Anyone with the link»;
  it does not need to be embedded.

## 0.56.0 (2026-10-12)

- A new tab, «Presentation», off until the administrator turns it on (in the plugin's settings, «Tools»): a Canva
  presentation inside the board, from its embed link (or any other link of the design, or its HTML embed code), with
  the other tools at hand: beside «Whose turn?» on the split screen, or with the small timer. The last twelve of each
  course stay for the teacher in Moodle. Nothing comes from Canva until a teacher opens one.
- The browser check of the bar icons measures them on one row, as they are on a wide screen.

## 0.55.3 (2026-10-12)

- The last «roscos» go too: the privacy notice and the tour say «alphabet wheels» («ruedas de letras» in Spanish),
  like the READMEs.

## 0.55.2 (2026-10-12)

- In Spanish, the letter game is «Rueda de letras» and its button to pass, «Paso», everywhere (the game, its teacher's
  guide, its guided help with its voice taken again, its sticker and the READMEs), with no reference to the TV quiz.
  The READMEs no longer compare the word game with another one by its name.

## 0.55.1 (2026-10-12)

- The button of the teacher's guide shows a question mark instead of an «i»: where the top bar shows only its icons,
  it says «help» by itself.
- The close button of a guided help stands out more and, at the end of the help, turns into a green «Close» that beats
  gently (still with «reduce motion») and takes the focus.
- The name of the course in the top bar leads to the course, like «Back to the course».

## 0.55.0 (2026-10-12)

- A guided help for the fixed remote, in the guide of «Live»: turning it on, the QR, and the teacher's phone beside
  the practice board with the real page of the remote (the timer started and a minute more, «Whose turn?», the
  curtain and the list of classes); «Now you» from the phone. With voice in Spanish and English.
- The practice board of the helps has a fixed remote of its own, with two more invented classes, and its phone keeps
  nothing; going to another class from it is not done.
- The fixed remote: with the timer running, the phone got the name of the timer with its countdown («Timer4:58»), drew
  itself again every second and closed «Go to a tool» and «Change class» while they were open. It gets the name of
  the tab now.
- Four stickers have the English names their helps say: Question Launcher, Bell Ringer, Letter Catcher and Tidy Hand.
- The icons of «Present» and «Back to the course» sit in the middle of their circles (they were a little high).

## 0.54.0 (2026-10-12)

- The looks of the class goal, with the art direction's style: the critter's path on a meadow with a sandy track, an
  arrow at each bend, the tens marked and a flag at the goal (and the squares done in colour, which did not show); the
  plant in a glass pot, with its life cycle in a ring beside it; the rocket with the last planet passed ringed and the
  ones to come dimmed; the song with its time signature and bars, and the colours of the glockenspiel in Early years
  and Primary; and the mosaic without gaps between its tiles, with a grid over what is uncovered to count the pieces.
- A guided help for the class goal, in the guide of the scoreboard: the rocket in Primary, the path in Early years and
  the mosaic in Secondary, then the plant up to its fruit; with voice in Spanish and English.
- The help of the goal and how to get its sticker no longer speak only of the jar.

## 0.53.2 (2026-10-12)

- The teacher's guide can be expanded: a button beside the close one puts it in the middle of the screen, over the
  dimmed board, with bigger letters on small screens and never bigger than the screen; another one takes it back to
  the side, and a tap outside closes it. It opens again the way it was left.

## 0.53.1 (2026-10-12)

- The eleven guided helps of the 0.52 with their voice in English too.
- The quiz, hands up and dice helps brought up to date with the board, with their Spanish voice taken again: the quiz
  shows the «Prompt for your AI» before pasting the questions, hands up is in «Hands up or cards», and the dice end with
  «Many throws», a thousand at once against what is expected.

## 0.53.0 (2026-10-12)

- **The class goal, in more looks** that teach something while they fill, besides the jar of marbles: the critter's
  path (numbered squares, in twos or fives with a big goal), a plant that grows (seed, germination, seedling, flower and
  fruit), a rocket through the solar system (the planets in their order, not to scale, with a fact as it passes each),
  a song of the score note by note (with the names of the notes; at the goal it plays) and a mosaic that uncovers a
  picture (two drawn ones, or one of the teacher's, kept only in that browser). Each level starts with its own look
  (the path in Early years, the rocket in Primary, the mosaic from Secondary on); a goal already begun stays a jar.
- The count of the goal as each level learns it: «18 of 30», what is left in Primary, and the fraction (simplified) and
  the percentage from Secondary on.
- The teacher's guide of the scoreboard tells of the looks and why a common goal works, with its source.

## 0.52.1 (2026-10-12)

- The teachers' room can only be seen by teachers: a student's account could ask for it (with the names and stickers of
  the teachers in it).
- On a student's board (when the site opens it to them), the hangman of Early years plays the whole word: without the
  class list, the first letter of a name has no names to play with, and it is no longer offered.
- A check of the board as a student gets it: only the tools without data of the class, and nothing of the class in any
  tool, game or material, in Primary and in Early years.

## 0.52.0 (2026-10-12)

- **Eleven more guided helps**, each in the teacher's guide of its tool: in «Live», the brainstorm (the cloud of
  doubts), the quiz (written by the class itself), the buzzers (catching the mistake) and hands up (the class pet, also
  in the guide of hands up and cards); the score (the relay song), hangman (the word that opens the topic), rosco
  (Friday revision), dice (the question die) and, on the full drawing board, magic shapes and formulas, the curtain
  and the spotlight, and the ruler, the protractor and the compass. With voice in Spanish and captions in English (its
  voices will come); what is typed in them (the question, the quiz, the pet names, the faces of the die, the hangman's
  word) is in each language.

## 0.51.1 (2026-10-12)

- The teachers' room on the board too: a discreet button of the top bar (only its star) opens it, with the toggle to
  appear in it.
- Whoever comes into the room appears in it at once, also before their first sticker (it said nobody was in yet, and
  invited them again). Only teachers can come in.

## 0.51.0 (2026-10-12)

- **Teachers' room**, on «Which class?», beside «My stickers»: the colleagues who want to be seen, by their names, each
  with their critter and the stickers they got with their classes over a span of time, and how many more colleagues
  play with their classes. Each teacher decides whether to appear (at first, no) with «Appear in the room», and can
  leave whenever they like. Only a critter, a name and stickers with their level are shown: never how many times or
  how long, never an order by use, never a report on anyone.
- The span is the last weeks (12 at first, «Weeks the room counts») or, when the administrator writes seasons («Seasons
  of the room»: «2026-09-08 | First term», one per line), the season on now. The room can be turned off, and it needs
  the stickers on.
- Privacy: whether a teacher appears in the room is exported with their preferences.

## 0.50.1 (2026-10-12)

- The practice class of the guided helps is the one of their videos: «4.º B · Ciencias», with its two split groups and
  the same 24 invented names and drawn faces.
- A help whose step no longer finds its button now fails the board's checks, instead of going out of date unnoticed.

## 0.50.0 (2026-10-12)

- **Guided helps**, in the teacher's guide of «Live»; the first two, «Getting the class in» and «Vote: predict before
  the experiment». The board shows how it is done on a practice board, with an invented class whose devices join and
  vote by themselves: a pointer does what the voice says (Spanish or English; in other languages, captions only), step
  by step, with captions. Then «Now you»: each button is ringed in turn, the teacher presses it, and the sticker of the
  tool is theirs, at the level «Learned», kept in Moodle and shown in the album of «Which class?». Steps can be gone
  back and forward, the captions hidden and «Now you» skipped.
- The practice board reads and saves nothing of the teacher's, and nothing done in it counts as a use for the stickers.
- Privacy: the stickers learned are exported and deleted with the course where their help was opened.

## 0.49.0 (2026-10-12)

- **3D shapes**, among the materials (Infantil to Bachillerato): prisms (cube, cuboid, triangular, pentagonal and
  hexagonal), pyramids (triangular, square, pentagonal and hexagonal), round solids (cylinder, cone and sphere) and the
  regular polyhedra, drawn by the board itself, without a 3D library. They turn with a finger, the mouse or the arrow
  keys, come closer with the wheel or two fingers, and can turn by themselves.
- «Unfold» opens a shape slowly into its net and shows it from above; «Fold» closes it, and a slider stops it halfway.
  The nets are the classic ones: the cross of the cube, the strip of the prisms with a base on each side, the star of
  the pyramids, the sector of the cone, the two flowers of the dodecahedron. «Another net» goes through all the nets
  of the small shapes (the 11 of the cube and of the octahedron, the 2 of the tetrahedron) and makes new ones for the
  big ones. The sphere cannot be unfolded, and says so.
- «Count»: the board numbers the faces, the edges or the vertices one by one (another tap, all at once), seen through.
  The name of the shape with its faces, edges and vertices (or what a round solid has), and in Secondary
  «Faces + vertices − edges», which is always 2.
- A tap paints a face, and its colour stays in the net; «See through» shows the hidden edges dashed; the views from the
  front, from above and from a side are drawn without perspective.
- Each school level starts with its own shape, and Infantil only offers the six it works with. It is shown on sites
  that had already chosen their materials, with its teacher's guide.

## 0.48.0 (2026-10-12)

- **Clap echo**, a new game (Infantil to Secondary): the board counts four and claps a rhythm of one or two bars
  (ta and ti-ti, or harder, with ta-a, a rest and ti-ri-ti-ri), slow or at normal speed, and the class claps it back.
  The echo can be tapped on a big drum on the board (or with the space bar): the board compares the taps with the
  rhythm, allowing for a slightly faster or slower echo; or the teacher, listening, says «Well done!». Then the rhythm
  shows written with its syllables, each beat green or red. A streak of echoes and the record; «Again» and «Another
  rhythm». It is shown on sites that had already chosen their games, with its teacher's guide.

## 0.47.0 (2026-10-12)

- **Music in the live quiz**: «Music», when setting a quiz up, makes a set of questions by itself: «Which song is
  it?» (the beginning of a song of the score, and four titles), «Rhythm dictation» (a bar of claps, and four rhythms
  written with ta, ti-ti, ta-a, ti-ri-ti-ri and the rest) or «Melody dictation» (a few notes from do, and four ways of
  writing them in the names the teacher uses), easier or harder, 5 to 15 questions. The board plays each question as
  it opens, with time to listen and then to answer, and «Again» plays it once more. The set stays with the others and
  is played like any quiz (points, teams, ranking, podium); editing a question keeps what it plays.

## 0.46.0 (2026-10-12)

- **Timeline**, among the materials (Primary and up): events (a point) and periods (a bar) on a line that zooms from
  days to the age of the Earth, dragged to move along it and zoomed with the wheel, two fingers, the magnifier or the
  keyboard; «See it all» fits it. The marks follow the zoom: days and months, years, centuries, thousands of years and
  millions of years ago, with «Today» marked. Dates as they are written: 1969-07-20, 1492, 753 BC, 66 Ma, 300 ka,
  today; a period is two dates with a dash. «Hide the dates» shows only the names, to put them in order first; a tap
  on one shows its name and date, big.
- Examples for each stage (the history of flight, the ages of history, the history of the Earth with the ages of its
  eras from the International Chronostratigraphic Chart), and the teacher's own timelines, written or asked to the AI
  of the site or to any AI.
- The timeline is shown on sites that had already chosen their materials, and its teacher's guide (Pagès and
  Santisteban, 2010, on historical time; Cheek, 2010, on deep time).

## 0.45.0 (2026-10-12)

- **Duel in the materials** (the rods, the number line, the fraction wall, the geoboard, the base 10 blocks and the
  balance scale): «Duel» puts the same material in two halves, for two students with the same challenge, written on
  top. «At once»: both at the same time (on a multi-touch screen each half takes its own fingers) and the first to
  press «Done!» wins. «In turns»: one after the other, each with their own clock (for a projector or a screen of one
  touch); the other half waits, faded. «Compare»: two models side by side, without clocks. «At once» is the default
  only where the screen takes several touches. «Pick two» takes two of the class with the fair draw of «Whose turn?»;
  «Another round» starts both halves again.
- Each half is a copy of the board with only that material: it starts with the teacher's settings but saves nothing,
  neither in the browser nor in the course, and does not take the phone's orders or count stickers.
- The guides of those six materials explain the duel.

## 0.44.0 (2026-10-12)

- **Two tools at once**: «Two tools at once» on the bar splits the board in two halves (the timer next to a game, the
  traffic light next to the work, the board next to a material, the scoreboard next to the quiz…). A half is chosen by
  touching it (it is marked, and its tab too) and its tool with the tabs; the tab of the other half only chooses it.
  Between the halves, «Swap sides» and «One tool only». The board remembers it was split. On screens under 900 pixels
  wide it is not offered.
- In a half, each tool fits it: the side panels go above when there is no room beside them, the timer puts its ring on
  top, the traffic light keeps within its column, the QR and the calculator keep their drawing and their keys. Tools
  that were working go on (the traffic light keeps listening while the other half is used), and the remote and the
  keyboard go to the half chosen.

## 0.43.1 (2026-10-12)

- The prompt of a song asks for the length on every note, and for each bar to add up to its time signature (the
  example too). Tried with the AI of a real site: with the old rule it left lengths out and carried the one before
  (two bars too long in «Frère Jacques»); with the new one the song comes exact.

## 0.43.0 (2026-10-12)

- **A song with the AI of the site, in the score**: «A song with your AI» now has «Generate» when Moodle has an AI
  the teacher can use: the name of the song, and the melody comes straight onto the score, to listen to and check.
  The prompt to copy for any other AI stays. The server builds the prompt (the song's name only), as for the other
  contents.
- Fixed: a melody line that starts with C («C:q C G G…», as in the example of the prompt itself) was taken for the
  composer («C:» in ABC), so the songs that start on C could not be brought in. A line made only of notes and rests
  is now always music; «C: Someone» is still the composer.

## 0.42.0 (2026-10-12)

- **Changing the class from the phone**: «Change the class» on the fixed remote lists the teacher's courses where they
  can use the board, and the open board goes to the one chosen (from 6th Maths to 5th Language without touching the
  computer); the phone follows it. Only the teacher's own courses are accepted.
- **The fixed remote turns itself off** after the hours without orders from the phone that the site chooses (a new
  setting: never, 1, 2, 4 or 8 hours; 2 by default), counting from when it was turned on. It is turned on again on the
  board with one tap.
- **New orders**: the curtain of the board on or off, and «Uncover a little», which pulls it down an eighth at a time
  (as a sheet of paper over a projected page); the relays of «Whose turn?» on (as last chosen, or every minute) or
  off; and opening or closing what is on in «Live» (the vote, the brainstorm question or the exit ticket).
- On the board, the panel of the fixed remote shows each order arriving (the waves go from the phone to the board) and
  says which was the last one.

## 0.41.0 (2026-10-12)

- **Reading the printed cards with a camera.** The card that is turned now carries in its middle a mark of our own,
  open design (`docs/cards-markers.md`): a black border and 4 × 4 cells that say which card it is (1 to 60); the side
  on top is the answer. «Read the cards», in «Hands up or cards», reads them with the camera of the board's computer:
  each card is outlined in the colour of its answer, and the board shows the answers in bars, who is still to be read
  and, only on request, who answered what. A card read again with another answer changes; «Another question» starts
  again. The cards are read with the class list they were printed for.
- **With the phone**: «Read the cards» on the fixed remote turns the phone into the reader, to go round the tables or
  point at the class; it sends the board only card numbers and answers, and the board goes to «Read the cards» by
  itself. The pictures never leave the device.
- The reading works on its own (no libraries): adaptive threshold, the dark patches, their four corners refined with
  straight lines, perspective, and codes that are told apart in any turn even with a cell read wrong. Checked with
  pictures of the 60 cards at once, small marks of 24 pixels, turned up to 35 degrees, blurred and with noise.
- The guide of the cards explains the reading with the camera; the card without a phone works as before.

## 0.40.1 (2026-10-12)

- Wording of the exit ticket, the cards and Simon reviewed in Spanish: the piles say «Lo entiendo» like the faces, the
  list of who is missing is «Sin entregar», a ticket taken off the screen agrees with «billete», Simon's written word is
  «Se escribe y la separan», and the guides speak to the teacher in the same way everywhere.

## 0.40.0 (2026-10-12)

- **Printed cards to vote**, in «Live» › «Hands up or cards» (also outside Moodle): «Print cards» prints, for a class
  list or numbered, one card that is turned so the answer is on top (A, B, C and D, each side in the colour of its
  answer on the board, two cards to a page), four separate cards A, B, C and D, the traffic light, or yes and no (a
  page per student). They work without any phone: the class raises them and the teacher reads the colours, talks,
  asks, or counts with + and −.
- «In groups»: each answer as a big area of its colour on the board, for each one to go to the corner, hoop or table of
  their colour, with the hands counted and «Two minutes to convince» someone of another colour before voting again.
- The teacher's guide of the cards, with hybrid and unplugged ideas (by tables, one by one, with an old phone, a photo
  as a record, the traffic light while they work, hoops in Infantil) and the research on response cards (Narayan et
  al., 1990; Gardner, Heward and Grossi, 1994; Lasry, 2008; Wiliam, 2011).

## 0.39.0 (2026-10-12)

- **The calculator, redesigned for class.** «Step by step» works out a combined operation line by line, one level of
  the order of operations at a time (brackets, then powers, roots and functions, then × and ÷, then + and −; the ones
  of the same level together), with what is about to be done underlined and what has just been worked out in green;
  on by default in Primary. «Estimate first» hides the result («?») until «=» is pressed again, so the class estimates
  before checking. The basic calculator has brackets, the operations in solid blue and a wide «=»; the scientific one
  has a «2nd» key for the inverse functions (sin⁻¹, cos⁻¹, tan⁻¹, x³, ∛, eˣ, 10ˣ) and «×10ˣ» for powers of ten, and
  shows DEG or RAD on the display. Negative numbers read as numbers (−2² = −4).
- **Simon with the syllables of a word** (Spanish and English for now): the pads show the syllables of a word and some
  others, and the word is the sequence: its syllables light up while it builds up on the board, or it is written whole
  for the class to split it. The words grow from two syllables to five; backwards, the word is said from the end; in
  the Infantil mode, in capitals. The content packs can bring their words split into syllables (`syllables`).
- The teacher's guides of the calculator and of Simon, updated (Martínez and Goikoetxea, 2020, on syllables in
  Spanish).

## 0.38.0 (2026-10-12)

- **Exit ticket**, in «Live»: at the end of the lesson each student says from their device how they are getting on
  (four faces, from «not yet» to «could explain it to someone», adapted from Marzano's 0–3 scale) and answers one to
  three short questions, written by the teacher or chosen from ideas grouped by what they ask (what they understood,
  how they worked, how the lesson went, for the teacher). While it is open the board shows only who has handed it in,
  and the device turns green to show at the door. Once closed: the faces of the class in bars, and the answers, which
  do not show until the teacher asks for them, in piles by face («not yet» first), with names only on request, one at
  random without a name to talk about it, cards that can be taken off the screen, and a download as a spreadsheet.
  It can be reopened, and another ticket starts from the last one.
- The teacher's guide of the exit ticket: what it is for, why (formative assessment: Black and Wiliam, 1998; the four
  kinds of prompts of Marzano, 2012; the exit pass of Wiliam, 2011), how to take it to class, with and without
  devices, and what it gives at each stage.
- The answers of live sessions have room for sentences (255 characters).

## 0.37.1 (2026-10-12)

- Scrollbars in the colours of the board (the teacher's guide, the side panels, the editors and the album): thin,
  rounded and soft blue.

## 0.37.0 (2026-10-12)

- **My stickers**: each tool has a sticker for the teacher (the critters of the board in costume, by the art director),
  earned by using it for real with a class and raised a level with the days of use (1, 3, 8, 20 and 50 days). A use
  is real with the thresholds of the site: a live session with 5 devices or more, a vote most of them answered, a
  brainstorm with 5 answers, 3 quiz questions, 5 turns of «Whose turn?» in a class, groups from a course list of 8
  students left on screen or kept, a timer of a minute that reaches zero, a song played to its end, a game finished,
  the goal of the class reached, a magic shape, the curtain or an instrument on the board… At most one per sticker,
  course and day. When a sticker goes up, it comes in and sticks on the board (a sober badge in the Advanced mode).
- The album, on «Which class?»: the stickers got, with their level and days, the gaps with how to get them, and the
  weeks of use. Each teacher sees only their own; there is never a ranking between teachers.
- Settings: the stickers on or off, and the devices, turns and students that make a use real. A new table keeps one
  use per sticker, course and day, with its privacy provider.

## 0.36.1 (2026-10-12)

- «Which class?» starts higher: Moodle's page header, empty on that page, is left out.

## 0.36.0 (2026-10-12)

- **«Which class?», with the look of the board**: its letter, colours and rounded shapes, and everything on one screen
  (a compact layout for laptops). A greeting with the date; the courses in one grid, each with its picture, category,
  some faces of the class and how many students, and a tag with its mode only when one was chosen; the stages as
  buttons and the categories as a list, with the search; and a panel at the side: carry on with the last class, the
  board without a course and the fixed remote with its QR. Its styles load only on that page.

## 0.35.0 (2026-10-11)

- **«Which class?», redesigned**: the teacher's courses as cards, by category (in the order of the site), each with its
  picture (or the pattern Moodle makes for a course without one), its students and a tag with the screen mode it starts
  in. A search when there are more than eight courses, and, for a teacher with classes in more than one stage, a
  button for each stage. The board without a course, above, in a band that will also hold the teacher's achievements.

## 0.34.0 (2026-10-11)

- **Fixed remote**: an address for the teacher's phone that does not change and does not ask to log in, turned on in
  «Live», «Remote», with its QR. The phone sees the teacher's boards that are open (one per course; nothing about the
  students) and drives the chosen one. The address can be changed (the old one stops working) and the remote turned
  off; it only works while a board is open. The remote with a code, which asks to log in on the phone, is still there.
- **More orders for the remote** (fixed or with a code): going to any tool, «Pick someone here» in the game or
  material on screen, and the next question of a quiz.
- New table for the fixed remote of each teacher, in the privacy provider (its key is not exported).
- **Pairs**: a glance at the start (every card face up for 3, 5 or 10 seconds), the class against the tries (twice as
  many as pairs; out of them, the rest shows), and **trios**, three cards that go together: the built-in dots (dots,
  figure and word) and lists «a = b = c», which the «Prompt for your AI» of the lists editor can also write.
- **Teacher's guides** for Chance, Scoreboard, Whiteboard and Calculator, with their sources.

## 0.33.0 (2026-10-11)

- **Prompt for your AI, everywhere content is written**: quiz questions (in «Paste several questions»), a rosco (a line
  per letter, each into its row; whether the answer starts with the letter or contains it is worked out on the board),
  and words or pairs in the lists editor. The same box as «My exercises»: the topic, the level and how many, a text to
  copy into any AI and, with the AI of the site (Moodle 4.5 and later), «Generate». What comes back goes into the
  editor, to check before saving.

## 0.32.0 (2026-10-11)

- **Screen mode by category**: in the settings, a choice for each category of the site, so that its courses start in
  Early years, Primary, Secondary or Advanced. A subcategory without one takes the one of the category above, and a
  category without one the mode of the site. The teacher still chooses another in each course.
- **Teacher's guide**: where a tool has no guide of its own, the sheet shows the index of all the guides, by group, a
  tap away; each guide ends with a way back to the index.

## 0.31.0 (2026-10-11)

- **Simon variants**: the sequence repeated backwards; four, six or nine pads; and besides colours, pads with arrows
  (all alike, in a cross), numbers with a rule (the number shown is transformed: add 1, take away 1, what it needs to
  make 10, its double) or notes without colours (only heard, the pads named).
- **Teacher's guides** for Order, Sort, Spot the mistakes and Who am I?, with their sources.

## 0.30.0 (2026-10-11)

- **Coordinate plane**, a new material: the first quadrant (Primary) or all four (from Secondary). Points go on with a
  tap or typed, named A, B, C with their coordinates (which can be hidden to ask where each one is), apart, joined in a
  line or a shape, or as vectors with their components. **Battleship**: seven ships hidden on the crossings and one to
  four teams calling points in turns; a hit shoots again. With its teacher's guide.
- **Number line, intervals** (Secondary and Advanced): an interval, an inequality or an absolute value is drawn and
  written the other ways («[−2, 3) · −2 ≤ x < 3»); a tap on an end opens or closes it, and one at random can come with
  its notation hidden. In Early years, a frog does the jumps.
- The upgrade shows the coordinate plane on sites that had already chosen which materials to show.

## 0.29.0 (2026-10-11)

- **Balance scale**, a new material. To compare, in Early years (plain cubes) and Primary (weights of 1, 2, 5 and 10):
  the beam leans to the heavier pan and the sign says it. For equations, from Secondary: boxes of weight x and ones in
  balance, written as an equation («2x + 3 = 11»). What comes off one pan only tips the scale; taking the same off both
  pans, or sharing both out, leaves x on its own. A new equation, or one written by the teacher, with a whole solution
  above zero. With its teacher's guide.
- The upgrade shows the balance scale on sites that had already chosen which materials to show.

## 0.28.0 (2026-10-11)

- **Generate with the AI of the site** in «My exercises»: from Moodle 4.5, when the site has an AI provider that
  generates text (Moodle 5.3 brings Anthropic, Gemini, OpenAI and others), teachers get «Generate» next to the prompt.
  The plugin builds the prompt from the game, the topic, the level and how many, Moodle shows its AI policy before the
  first use and keeps a record of each request, and the exercises are added to the box to check before saving.
  Administrators can turn it off in the plugin settings, and from Moodle 5.1 each course can turn its AI tools off.
  New capability `local/tekoclasstools:generate`, for teachers.

## 0.27.0 (2026-10-11)

- **Dice, many throws**: 10, 100 or 1000 throws at once, with a chart of how often each number (or sum) came out next
  to how often it should, to see chance settle as the throws add up.
- **Base blocks in other bases**: 2, 3, 4, 5, 8, 10 and 16. The blocks take the size of the base, grouping and
  breaking follow it, and the total reads both ways («2 × 25 + 3 × 5 + 4 = 69 · 234 in base 5»).
- **Examples for each level** in Order, Sort, Spot the mistakes and Who am I?: five or six for Primary, Secondary and
  Advanced, following the level of the board. Sort takes up to six groups.
- **Prompt for your AI** in «My exercises»: the topic, the level and how many; it copies a text with the rules of the
  format and an example, to paste in any AI and bring its answer back to the box.

## 0.26.0 (2026-10-11)

- **Four new games**, played with taps on the board, each with an example and the teacher's own exercises («My
  exercises»), kept in the browser and, inside Moodle, in the course:
  - **Order**: cards tapped into their order; «Check» keeps the right ones and sends the others back.
  - **Sort**: a card and then its box; also as **Odd one out** (three of a group and one of another) and **Venn**
    (one group, the other, or both).
  - **Spot the mistakes**: a text where any word can be tapped; a mistake tapped once is marked, and again shows its
    correction.
  - **Who am I?**: clues one by one, the hardest first; the answer is worth less with each clue.
  A wrong answer brings its «why», when the exercise has one. The exercises are plain text in a format shared with
  Tesapé (docs/exercise-format.md), so that one written for a game works in the other.
- New games appear on sites that had already chosen which games to show.

## 0.25.0 (2026-10-11)

- **Teacher's guide**: a button in the top bar opens a sheet with the guide of what is on screen: what it is for,
  what it works on, why (with its sources), how to take it to class, what it gives at each school level and a scene
  from a class. Nineteen guides: «Whose turn?», groups, live sessions, the noise light, «How we work», the clock, the
  rosco, Simon, hangman, word, pairs, the secret code, the rods, the tangram, the number line, the fraction wall, the
  geoboard, the base-ten blocks and the score. Their texts are language strings, so they can be translated.
- Only teachers see it: inside Moodle, those who teach in the course, or in any of their courses when the board is
  open without one. Students never do.

## 0.24.0 (2026-10-11)

- **By school level**: in each screen mode the Games and Materials bars show first what suits that level; the rest
  waits in «Other levels», which says what each one is for. Nothing is taken away, and what is open always shows.
- **Words from the course**: Hangman and Word can take their words from a glossary of the course (the concept is the
  word and the start of its definition the clue, with the word itself hidden). Pairs can take a glossary (each
  concept with its definition) or the matching questions of the question bank (each subquestion with its answer).
- **Language of the words**: Hangman and Word can play in another language of the board (for a language class),
  with its words, its alphabet and its keyboard; it is kept for each course.
- **Hangman by level**: in Early years it plays «First letter of a name»: a classmate's photo, their name without its
  first letter and three big letters to choose from. Spent balloons go, or stay grey and deflated (the default from
  Secondary on), and «Uncover a letter» gives one away for a balloon.
- **Names**: «First name and first surname» took the first word of the surname, so «de la Rosa Báez» showed «de»;
  particles now go with the next word. A new style shows the first name and the initials of the surnames
  («Pablo RB»).
- In Secondary and Advanced, the coloured keys of Hangman and Word were white on white.
- Saving two lists as course groups in the same second could fail now and then.

## 0.23.2 (2026-10-11)

- **Whose turn? everywhere**: a «Whose turn?» button in the Materials bar (rods, tangram, number line…) and in the
  Games bar, for whoever comes to the board.
- **Relays**: the «Whose turn?» card can choose the next one by itself every 30 seconds to 5 minutes. Meanwhile it
  waits in a corner with a bar of the time left, so the one chosen can use the screen; «Stop» ends the relay.
- **Groups**: the roles name the task, not the person, and come in ready sets: group tasks (spokesperson, notes,
  materials, timekeeper), music (flute, glockenspiel, tambourine, choreography), science (measure, write down, set up,
  photograph) and reading, with the four roles of reciprocal teaching (predict, question, clarify, summarise); or the
  teacher's own.
- **Simon**: a mistake no longer sends everyone back to one: the same sequence is played again, for the next student
  or for the class. «From the start» keeps the classic game.
- **Clock**: the learning clock can show its hours in Roman numerals.
- **Hangman**: in the Advanced mode, and wherever the system asks for reduced motion, the popped balloons stayed on
  screen; they now go.
- **QR**: «Same» in the colour of the corners sits on a line of its own, and the colours line up with those above.

## 0.23.1 (2026-10-11)

- **Live vote**: the type of answers chosen between two rounds (yes or no, traffic light, 1 to 5) no longer goes back
  to the one before while the board waits to open the vote; the vote opens with the type the teacher picked.
- **Brainstorm**: the count reads «22 answers · 22 of 22 devices».

## 0.23.0 (2026-10-09)

- **Formulas for science**: chemistry with `ce(…)`, as in mhchem (`ce(H2SO4)`, `ce(Fe^3+)`, `ce(2H2 + O2 -> 2H2O)`,
  `ce(N2 + 3H2 <=> 2NH3)`, states and hydrates), upright with subscripts and charges; units upright with
  `unit(…)` (`ud(…)` in Spanish). A «science» row in the palette from Secondary on: molecule, reaction, equilibrium,
  units and the Greek letters of physics.
- **Board**: «Whose turn?» is a labelled button, not just an icon, so it is found at a glance.
- **Score**: «Done» in the prompt for an AI goes back to bringing the song in.

## 0.22.0 (2026-10-09)

- **Live sessions**: the steps to join show the address with its code already in it, and a tap copies it.
- **Quiz**: «Mode» instead of «Points» over the calm and fast scoring.
- **Score**: a teacher's song can be deleted, also when it is empty («Delete this song», two taps). The prompt for an
  AI moves into «Open», next to bringing in a file, as it is how a song is written to bring it in. The cat and the dog
  give way to a marimba (a choice already saved goes back to the piano).
- **Rods**: with two tables, each has its border and a dashed line parts them.
- **Timer**: a new racing car runs along the bar.
- «Whose turn?»: the empty list of those already picked said «Todavía nadie.» in every language, because the text sat
  in the stylesheet; it now comes from the language pack («Nobody yet.» in English).

## 0.21.0 (2026-10-09)

- **Names in capitals**, a switch in the screen-mode menu for those who are learning to read: on by default in Early
  years, off from Primary on, and each course keeps what its teacher chooses. Only how the names look on the board
  (the picker, groups, who is missing, whose turn, the wheel, cards, Simon, the scoreboard and the quiz ranking):
  the profiles in Moodle do not change.

## 0.20.4 (2026-10-09)

- The supported range ends at Moodle 5.3, the latest release: the Moodle Marketplace only takes released branches.
  The plugin is still tested on the development branch.

## 0.20.3 (2026-10-09)

- **Install** on a new site: the column of live answers had an empty default that Moodle replaces at install and
  warns about; it now has none, as every insert already set it. Installed sites do not change.
- **Moodle 4.3**: the hook callbacks are declared as `class::method` strings, the only form 4.3 takes (4.4 and later
  take both), so 4.3 no longer warns on every page.
- **Formulas**: the palette writes the names of the functions in the language of the screen (`sqrt`, `root` and
  `sin` in English; `raíz` and `sen` in Spanish), and the English hint shows `sqrt(2)`. The parser takes all of them.
- Stylesheet tidied for the stylelint rules of Moodle.

## 0.20.2 (2026-10-08)

- **Score**: the names of the notes can be chosen: as the language (do re mi in Spanish, French, Italian or
  Portuguese; C D E in English; C D E … H in German, Dutch or Swedish, where H is our B), do re mi, C D E, or
  C D E … H. On the notes, the glockenspiel and the songs downloaded as text.

## 0.20.1 (2026-10-08)

- The **calculator** and the **score** were missing where the administrator's choice of materials had been saved
  before they existed (with the defaults of the time): the upgrade adds them to it. From now on, each new tool, game
  or material is added the same way; those left out on purpose stay out.
- «Whose turn?»: its switches go together on the right, instead of each one pushing the next to another line.

## 0.20.0 (2026-10-08)

- **Score**, among the materials: treble or bass clef, 2/4, 3/4, 4/4 or 6/8 and a tempo; notes written with a tap on
  the staff or on the glockenspiel (whole to sixteenth notes, rests, and in Secondary and up dots, sharps and flats),
  moved up and down by dragging, with undo. It plays with sounds made in the browser (piano, glockenspiel, recorder,
  and a cat and a dog that sing the notes), with a metronome and claps if wanted; the note that sounds lights up.
  For the youngest: the colours of the glockenspiel, the names under the notes, the rhythm in syllables (ta, ti-ti)
  and a little quaver that jumps from note to note.
- **Play with me**: the next bar of the glockenspiel lights up and waits for the right note; **Which note is it?**:
  a game with a streak. **Whose turn?** from the score.
- **Songs**: traditional ones in the titles of each language, those of the teacher's country first and each with
  where it is from (Twinkle, Frère Jacques, Au clair de la lune, Ode to Joy, Alle meine Entchen, Hänschen klein,
  Silent Night, Mary Had a Little Lamb, Old MacDonald, Jingle Bells, Happy Birthday). The teacher's own songs are kept
  in the course; they can be brought in as text (a simple format, do re mi or C D E, or ABC from abcnotation.com),
  made with the prompt for an AI that the score gives, and downloaded.
- **Whose turn?** on the board too: someone of the class to the board, as in «Whose turn?» (those who came, the fair
  turns of the course), from a button in its corner.

## 0.19.0 (2026-10-08)

- **Timer in blocks** (a pomodoro for the class): work blocks with a rest between each two; each part starts by
  itself, with a sound and a notice (in the rest, a tip: look far away, stand up and stretch, drink water…). The ring
  turns green in the rests. Shorter blocks for the youngest; each mode remembers the teacher's choice.
- **Magic shapes** on the board: keep the finger still for a moment at the end of a stroke and it becomes a clean
  straight line (level or upright if it nearly is), circle, ellipse, triangle, rectangle or quadrilateral; undo brings
  back the hand-drawn one. Also with the highlighter. A button turns it off.
- **Formulas** on the board: written in one line (3/4, x^2, raíz(2), {2x + y = 5; x − y = 1}) and drawn as in a book,
  with a live preview and buttons of the level of the screen: fractions and mixed numbers, powers, roots and boxes to
  fill in (3 + □ = 5) in Primary; indices, roots of index n, absolute values, systems and Greek letters in Secondary;
  sums, integrals, limits and vectors in Superior. A tap on a formula changes it; they move, grow and change colour
  like the rest.
- **Calculator**, among the materials (not in the Infantil mode): basic with big keys in Primary, following the order
  of operations; scientific in Secondary and Superior (powers, roots, π, trigonometry in degrees or radians,
  logarithms, factorial). Every result stays in a strip beside it and can be used again; the keyboard works too.

## 0.18.0 (2026-10-08)

- **Pictures in the quiz**: a question can have a picture (chosen from a file or pasted with Ctrl+V), shown on the
  board on the left with the answers one under another on the right. Inside Moodle they are kept in the course for
  the teacher who put them (made smaller before sending them; the same picture is kept once), so they are there on
  any computer; the pictures that no set uses go away a day later. Questions of the question bank bring the first
  picture of their text. Outside Moodle, the picture stays in the browser with the set. The devices keep the text and
  the letters.

## 0.17.1 (2026-10-08)

- **The course on top**: opened from a course, the bar shows its name under «Class tools», so a teacher who moves
  from class to class (or comes back to an open laptop) sees which one it is.
- **More room at the sides** of the screen and of the bar, for projectors that are not quite lined up and cut the
  edge of the picture.

## 0.17.0 (2026-10-08)

- **Quiz**, a new kind of live session (a light Kahoot): questions with one right answer (two to four) or true or
  false, on the board in big coloured tiles with A, B, C, D; the devices answer with the same tiles (and the text,
  if the teacher wants it on them). Calm (a right answer is worth 1000) or fast (500 to 1000, by how soon it came).
  The answer is revealed when the time runs out, when everybody has answered or with «Reveal»: the right one marked,
  how many chose each, and on each device right or not, the points, the place (only among the top ones, if the
  teacher shows 3, 4 or 5) and the right answer when it missed. A ranking after each question and/or at the end, a
  podium (a tie shares its step) and the results per question for the teacher. By teams: the groups made on the
  board, or teams the devices choose; the ranking by teams shows them all.
- **Questions** from three places: sets written on the board (kept for the teacher in the course), several pasted at
  once (`Question | *right | other`, `Question | T/F`), or the course's question bank (multiple choice with one
  answer and true/false; Moodle 4.3 to 6.0, also question bank activities).
- **Full board**, with its button (by default from Secondary on; the simple board stays as it was): pages with
  thumbnails (add, duplicate, delete, reorder by dragging), kept for each course in the browser and, inside Moodle,
  for the teacher; a picture or the pages of a PDF as the background of a page, with «as wide as the screen» to read
  a sheet; select to move, resize, copy, recolour, change thickness or delete (with undo); zoom and move around the
  page (buttons, two fingers, the wheel); a laser pointer.
- **Instruments**: ruler, 45° set square, 30°-60° set square, protractor and compass, laid over the board. They move
  and turn (snapping every 15°) and the set squares turn over; the pen goes straight along their edges; the
  protractor has an arm that reads the angle, and the pen follows its arm and base line from the centre; the
  compass opens from its leg and draws circles and arcs. **Curtain** (covers the board, uncovered from any side) and
  **spotlight** (only a circle lit).
- **Chalkboard**: green or black boards, for any background; the inks turn to chalk on them.
- Ideas from OpenBoard (GPL 3), written anew for the web. PDF.js 6.3 (Apache 2.0), only loaded to bring in a PDF.

## 0.16.0 (2026-10-08)

- **Live sessions, easier to join**: students enrolled in the course see a small notice with «Join» on the course
  pages while a session is open (setting «Notice for students», on), so they need not type the code or scan the QR.
  On the board, the steps to get in are written under the code (the notice, the QR, the address and the code; no
  account needed with the code, also for people outside Moodle). The choices of what to do and how they join are
  cards with an icon and a line about each one, instead of pills.
- **Timer**: while it runs (or is paused) and another tab is in front, a small timer in a corner shows the time left,
  pauses it, stops it or goes back to it. Its controls fit in the column: «Save» goes to the header of quick times,
  the five looks fit in one row and the traveller is a list. The racing car is a Formula 1 now.
- **Noise meter**: «Adjust to this class» listens a few seconds to the normal noise of the class and puts it in the
  green; the meter rises more slowly (a single bang does not turn it red) and the sensitivity reaches further.
- **Groups**: drag a group by its header to put it in another place (the numbers follow the order); «Clear the
  result» empties the screen.
- **Cuisenaire rods**: table size from 12 to 40 columns, and «Compare: two tables» side by side, each with its own
  numbers on or off.

## 0.15.0 (2026-10-08)

- **Anonymous with their account**, a third way of joining a live session: only the course's students get in, once
  each, but no user id is kept with the answers and the board shows no names. The device says clearly that the
  teacher does not see their name.
- **Critters**: whoever takes part without their name (anonymous, or with the code only) is a little creature drawn
  from their device's token, with a name made of an animal and a word in the teacher's language («Búho valiente»,
  «Brave owl», «Turbo-Bär»). The board shows the critters of those who are in; the device shows its own. Names in the
  nine content packs (`avatar`), with words that work with every animal.
- **Scratch to reveal**: a silver layer to scratch with a finger or the mouse (it uncovers by itself at about half,
  or with «Reveal»): the name in «Whose turn?», each group in «Groups», and the list dice (or all of them) in Dice.
- **Timer bar travellers**: besides the rocket, a racing car, a snail and a sailing boat travel the bar, with a fact
  under it before it starts; for older students, a phone battery that runs down and a retro loading bar of pixels;
  or just the bar. Each screen mode starts with its own (rocket, battery for Secondary, just the bar for Advanced).
- **Class goal**, in the Scoreboard tab: a jar that fills with marbles for the whole class up to a goal and its
  prize, with a celebration when it is full.
- **Countdown**, in the Clock tab: what the class is waiting for, its day and time, the days, hours, minutes and
  seconds left, and the school days in between.
- **Site settings**: the administrator chooses which tools, games and materials the board shows.
- The board's texts are written from JSON fragments in `tools/i18n/` (`python3 tools/i18n/merge.py`).

## 0.14.0 (2026-10-08)

- **Brainstorm**, a new kind of live session: everyone sends a word or two from their device (1, 2 or 3 answers
  each, which they can take back while it is open), with the question on their screen. On the board the answers
  become a live cloud where the same answer however it is written (capitals, accents, punctuation) counts as one and
  grows. The teacher taps answers to highlight them, joins answers that mean the same, hides any of them, and can
  check every answer before it shows («Check before showing»). Views: cloud, ranking (sorted by how many times or
  dragged by hand), and templates to drag the answers into — SWOT, urgent or important, for and against, a scale
  from 1 to 5. The result is saved as an image or sent to the class like a board. A question can be opened again or
  followed by a new one. Answers are kept like those of a vote (in the same table, one row each; nothing new to
  install).
- **Whiteboard**: more tools — highlighter (see-through, so what is under it still shows), straight line, arrow,
  rectangle, circle or oval, and text — plus redo (also Ctrl+Y) and yellow among the colours. The background is
  chosen in a small panel: plain, squared paper, handwriting lines, double lines (new), lined (new) or music staves,
  now as many as fit and spread over the board; its size can be made smaller or bigger (from 60 % to 250 %, and each
  screen mode starts with its own: bigger for Early years, smaller for Advanced), with a red margin line on the left
  like in the notebooks. Eraser, undo, download and send are icons now, so the bar fits in one row.
- «Send to the class» takes a picture from another tool too (`ClasstoolsWhiteboard.share`).

## 0.13.0 (2026-10-07)

- **Screen modes that show**: each mode has a look of its own, so the class sees at once which one is on.
  - Early years: a toy — bigger and rounder, sunny ground, chunky buttons that press in, each tab with its colour,
    keyboard rows in colours.
  - Primary: the look as it was.
  - Secondary: a notebook — flat cards, square corners, tabs underlined instead of filled, calmer weights.
  - Advanced: an instrument — dark top bar, faint graph-paper ground, the system typeface, light digits, thin lines.
- **Each mode starts with its own values**, and remembers what the teacher changes in it:
  - Hangman: very short words (Early years), primary school words, secondary school subject words, or demanding
    upper secondary and university words; the list says which. Word: four, five, six or seven letters. New lists in
    the nine content packs (`words.early`, `secondary`, `advanced`, `four`, `six`, `seven`).
  - Timer: the red disc for the youngest, the ring, or the bar (which in Secondary and Advanced shows the time left,
    thinner); quick times from 1–10 to 5–30 minutes; the last-10-seconds count on only for the younger ones.
  - Geoboard 5 × 5 with the little squares, 5 × 5, 7 × 7 measuring, 10 × 10 measuring. Number line to 10, to 20,
    −10 to 10, or quarters from −2 to 2 (new). Fraction wall: halves and quarters without numbers, the usual rows,
    every row with the ruler, decimals. Base 10 blocks up to the tens (new), the hundreds or the thousands.
- Settings that were saved before the modes (timer look and the last-10-seconds count) go to the mode in use.

## 0.12.0 (2026-10-07)

- **Content in the user's language**: the games and materials take their content from a pack per language
  (`app/content/`): alphabet and letters that count as another, on-screen keyboard (QWERTY, QWERTZ, AZERTY, with Ñ,
  Ä Ö Ü ß or Å Ä Ö as letters of their own), vowels and «Stop» letters, the words of Hangman and Word, every Pairs set
  (colours, numbers, opposites, elements, units, prefixes, formulas, laws, functions, derivatives, integrals,
  functional groups, constants, Greek letters), the time in words as said in each country's classrooms, and the
  example rosco and lock. Packs: English, Spanish (Spain and Mexico), German, French, Italian, Dutch, Swedish and
  Portuguese (Brazil); Moodle picks the user's language, its parent or base language, or English. A checker
  (`tools/content_check.js`) validates each pack. The Spanish example rosco is neutral now (no Teide).
- Clock: on a 12-hour clock, twelve reads as noon in every language («Midi et quart», not «Minuit et quart»).
- Traffic light: «More on the traffic light» with three switches, all off at first: waves from the light when it
  gets loud, a graph of the last minute over the three colour bands, and a face in the lit light.
- Word: the squares size themselves to the space left by the keyboard, so the last row no longer covers the message
  on short screens.

## 0.11.1 (2026-10-07)

- Live vote: it can close by itself after 10, 20 or 30 seconds, 1 or 2 minutes (or not at all, as before). The
  board and the devices show the time left, the last five seconds tick, and Moodle closes it at the second even if
  the board is late: no answer gets in after the time.

## 0.11.0 (2026-10-07)

- Materials, four new ones (each in a file of its own, added to the Materials bar):
  - **Number line**: 0–10, 0–20, 0–100, 0–1000 in tens, −10 to 10, tenths, halves, thirds, quarters or your own;
    taps draw the jumps as arcs («2 + 3 + 4 − 2 = 7»), and the numbers can be hidden and uncovered one by one.
  - **Fraction wall**: from the whole to twelfths, pieces coloured with a tap, equal amounts named
    («1/2 = 2/4 = 4/8»), fractions, decimals or percentages on the pieces, and a ruler that slides across.
  - **Geoboard**: 5×5, 7×7 or 10×10 pegs, bands stretched with taps and corners dragged to other pegs, area in
    little squares and perimeter.
  - **Base 10 blocks**: ones, tens, hundreds (and thousands), + and − or a tap on a block, ten swapped for one and
    one broken into ten, the number as the sum of its places («100 + 40 + 12 = 152»), which can be hidden.
- Live: **Hands up**, a vote counted on the board with + and − (also outside Moodle, where it is the only kind),
  with the usual answers or your own (2 to 5).
- Groups: **a role for each one** (spokesperson, secretary, materials manager, timekeeper, or your own, up to six),
  handed out fairly: each student gets first the role they have had least; «Other roles» hands them out again.

## 0.10.0 (2026-10-07)

- **Live sessions** (new tab «Live», inside a Moodle course):
  - A vote (A–D, yes or no, a traffic light of «I get it», 1 to 5) answered from tablets, Chromebooks or phones;
    while it is open the board only shows how many have answered, and the bars when it closes (also on the devices,
    if the teacher wants).
  - Team buzzers: each device presses for its team and the board shows who was first, with how much later the
    others pressed.
  - The teacher's phone as a remote: timer, «Whose turn?», previous and next tool and Present, on any tool.
  - Two ways in, chosen for each session: with the code or QR of the board (nobody logs in, no names) or with the
    students' Moodle accounts (only the course's students, with their names).
  - Devices join from a page of buttons only, ask every second and a half, and can be taken out by the teacher.
    The board warns when another live session is open on the site. Sessions end 15 minutes after the board is gone
    and are deleted the next day. A site setting turns them off.
- Groups: «Deal them out with suspense» — a card shuffles the names, stops on one, says its group and the name flies
  there, here and there until the last one (slower at the start and the end); «Place everyone now» skips it.
- Dice: a die can be a class list (with photos, leaving out who is missing) or one of the teacher's lists, alone or
  with other dice («Virginia – 6»), with a record of the turns and «No repeats» until everyone has come out.
- Timer: the bar is a rocket that flies to the finish flag, with a moving trail from green to yellow and red (just
  the bar in Secondary and Advanced).
- Screen modes: each one with its colour in the top bar (Early years yellow, Primary green, Secondary blue,
  Advanced red).
- Present also goes full screen, and leaving it leaves full screen; the pill to bring the tools back has a strip of
  its own and no longer covers the tool's switches.

## 0.9.2 (2026-10-07)

- Timer: the «Pulsar» look is now a neutron star (two turning beams, expanding rings, stars, the time
  in a capsule and a thin arc for the time left); it no longer shakes. The five looks wrap onto a second row instead
  of overflowing the card.
- The board shows the site's icon in the browser tab (the theme's, or the one set in Appearance), like the rest of
  Moodle.

## 0.9.1 (2026-10-07)

- Timer: a believable hourglass (wooden frame, glass bulbs, sand that falls and piles up) and a new «Pulsar» look (a
  core that shrinks with the time and sends out a wave every second). The «1 minute left» switch only shows for
  timers longer than two minutes, where it applies.

## 0.9.0 (2026-10-07)

- **Screen modes**: Early years, Primary, Secondary and Advanced (upper secondary and university).
  - One at a time, remembered for each course (also in Moodle, so it follows the teacher), changed from a button in
    the top bar.
  - The site setting «Screen mode by default», explained in the admin page, sets where courses start. The games'
    content («School levels») stays separate and can combine levels.
  - No mode removes a tool; the mode changes the look and how things start:
    - Early years: bigger, rounder, with the tangram guide lines on, 6 pairs, a clock at o'clock and lots of
      confetti, and only −1 and +1 on the scoreboard.
    - Secondary and Advanced: squarer and more sober.
    - Advanced: everything at full — 12 pairs of every level, a fast Simon, the clock minute by minute, and no
      confetti.
- **Timer**:
  - Four looks: ring, the red disc that shrinks towards twelve, a bar and an hourglass.
  - A warning when one minute is left, only in timers longer than two minutes (it can be switched off).
  - The last 10 seconds, for the class to count them aloud: every second the digits beat, the timer flashes and a tick
    sounds, higher in the last three (on by default; it can be switched off).
  - Up to two of the teacher's own times next to the usual ones, kept in Moodle.
- **Present**: the top bar steps aside so the tool fills the screen; a small button (or Escape) brings it back.
- **Phones**: the tabs go to the bottom, within reach of the thumb.


## 0.8.1 (2026-10-07)

- **Share the drawing board with a class**, for teachers who can add content to the course:
  - The board is saved in the course, in the section «Class boards», in one folder per class. If the class is a
    Moodle group, only that group sees the folder.
  - It can be saved as PNG, or as PDF made with Moodle's own PDF library.
  - Each student of the class gets a Moodle notification in their language, with a link.
- **The teacher plays too**: a switch, off by default, in «Whose turn» and «Groups».
  - The teacher who opens the board joins the class lists, with their photo, in every tool that uses them: picker,
    groups, wheel, Simon's turns, pairs with faces.
  - Their turns are not saved, and in fair picking they count as one more.
- Opened without a course (inside Moodle), the board has a «Back to home» button, which goes to each user's home
  page.


## 0.8.0 (2026-10-07)

- **Languages**:
  - The board's texts come from the language packs: about 570 strings, in English and Spanish. Each teacher sees the
    board in their language; the time zone and the clock follow the site.
  - Outside Moodle (the SCORM package), `app/strings.js` carries the texts. `tools/strings.py` writes it from a
    language pack, and a test checks it is in step with the English pack.
  - Built-in content (word lists, examples, pair sets) is still in Spanish; it becomes per language next.
- **Moodle 4.3 and 4.4**: the plugin now installs from Moodle 4.3. Where there are no navigation hooks, the link goes
  in the course navigation. The course chooser works with Bootstrap 4 and 5. Moodle 4.1 and 4.2 are not possible:
  their table names are limited to 28 characters.
- **Tangram**:
  - 18 figures: the 5 pictures and the 13 convex shapes of the tangram (square, triangle, rectangle, parallelogram,
    trapezium, two right trapeziums, two pentagons and four hexagons). All were found and solved by exhaustive search.
  - Guide lines can be switched on and off (off by default).
  - When a figure is done: confetti, a glow and a big message with «Another shape».
- **Celebrations** also when Pairs, Word and Hangman are won and when the lock opens.
- Continuous integration from Moodle 4.3.


## 0.7.0 (2026-10-07)

- **Drawing board** (new tab): pens in six colours and three thicknesses, an eraser, undo (also Ctrl+Z), clearing
  with confirmation, and backgrounds: plain, squared paper, handwriting lines and music staves. Several fingers can draw
  at once on a touch board. The drawing can be downloaded as a PNG.
- **Learning to tell the time**, in the Clock tab:
  - The hands are dragged with a finger, and the minute hand takes the hour hand along.
  - The time is shown in digits and in words («las tres y cuarto»); each can be hidden, and digits can be 12 or 24
    hours.
  - Five levels: o'clock, half past, quarters, five minutes, any minute.
  - Two whole-class games: «What time is it?» and «Set the time», where the board checks the answer.
- **Open the board to students** (site setting, off by default). Students get a link in each course with only the
  tools that use no data of the class: games, materials, drawing board, timer, stopwatch, clock and QR. They never see
  names, photos, picks or groups, and nothing of theirs is saved.
- **User tour for teachers**, added on install or upgrade. It shows once per teacher, points at the link in the
  course bar and in the main menu, and says what is inside. Its texts are language strings.
- **Higher education** level in Pairs: integrals, functional groups, physical constants, Greek letters.
- Games step their settings aside while being played («Ajustes» brings them back; they return when the game ends).
  Pairs shows one counter instead of two.
- The tab bar keeps fitting as tools are added. If the tabs do not fit in two rows, the ones not chosen show only
  their icon, with the name on hover.
- Fixes:
  - Roscos, locks and the QR text are kept per course, so one course no longer overwrites another's.
  - The wheel no longer shortens the teacher's own phrases to their first word.
  - Group, cohort and course names with «&» no longer show «&amp;».
  - The clock uses the site's time zone and language.
  - When the Moodle session expires, the board says so instead of losing picks and saved state silently; what is
    pending stays and is sent again.
  - The space bar never acts behind an open dialog.
  - The picker can no longer change lists in the middle of a shuffle, and says when a list is empty or everyone is
    absent.
  - Separate groups: only the teacher's own groups, nothing if they are in none, and picks and teams only with their
    members. Visible groups: all groups.
  - Saving kept state is safe with two tabs, and only for the tools that keep something.
  - Saving teams as groups is all or nothing, with names that always fit.
  - Old picks are deleted every night (older than the days counted for fair picking).
  - The scoreboard no longer wipes a team name being typed when a point is added.
  - Pages scroll on phones over the materials.
  - The tangram is kept after reloading and its silhouette shows better on projectors.
  - The lock's code is hidden while typed.
  - The PNG of a QR code never fails because of the logo.
- Board browsers without container queries (Android WebView before 105) get sizes from the screen instead of zero.
  Better contrast for small grey text and for the letters that are not in the word. 44 px touch areas for the small
  round buttons.
- Capability `local/tekoclasstools:use` is now of type write (its endpoints save picks and state).


## 0.6.0 (2026-10-07)

- **Materials** tab:
  - **Cuisenaire rods**: a staircase from 1 to 10 and a table with a grid. Drag a rod out, or tap it to place it.
    Tap a rod twice to turn it, and drag it back to the staircase to remove it. Numbers can be shown or hidden.
  - **Tangram**: free play or seven silhouettes (square, triangle, house, boat, fish, cat, sailing boat). Each
    silhouette was solved beforehand, so all of them can be made with the seven pieces. Pieces are turned 45° at a
    time and can be flipped. They snap to each other and to the silhouette. The board says when the figure is done,
    and a hint shows where each piece goes.
  - Everything works with fingers on touch boards (pointer events, own double-tap detection) as well as with a mouse
    or the keyboard.
- **Pairs**: built-in sets by school level.
  - Early years: shapes, colours, animal shadows, dots and numbers, capital and small letters.
  - Primary: numbers in words, times tables, clocks, fractions, opposites.
  - Secondary: chemical elements, quantities and units, SI prefixes, equations.
  - Upper secondary: chemical formulas, physics laws, graphs of functions, derivatives.
  - New site setting **School levels** chooses which levels are offered, and teachers can narrow them on the board
    (remembered per course).
- **Noise meter**:
  - The lit light breathes with the noise: it grows and glows more the louder the class is.
  - **Calm streak**: time in green, paused in yellow and reset in red.
  - **Patience**: a reserve that sustained noise uses up and calm refills. A single shout barely touches it. When it
    runs out, the light shakes and a bell sounds.


## 0.5.2 (2026-10-07)

- **QR code**, nicer but still readable: square, rounded (joined) or dot modules; square, rounded or round corners;
  colours that keep strong contrast on white, and a different colour for the corners if wanted; the site's icon in
  the middle (or an image of the teacher's), with the highest error correction and the middle kept clear. Download as
  PNG (1200 px) or SVG, with the logo inside. The code is now centred, and inside a course it starts with the course
  address.
- **Wheel**: with «remove the one that comes out», the last one left is announced instead of spinning for it.
- **Secret code**: the lock opens by itself when the code is complete, so there is no «Open» key; once it is open
  (or the time is up), «Erase» becomes «Again» and starts a new round. Smaller lock on short screens.

## 0.5.1 (2026-10-07)

- **Automated tests**: PHPUnit covers the lists of a course (groups, cohorts, saved teams, separate groups, name
  styles), picks, kept tools, saving teams as groups, the clean-up when a course or user is deleted, the links in
  the course bar and the main menu, and the privacy provider. Behat checks that teachers find the tools in the
  course bar and students do not. GitHub Actions runs `moodle-plugin-ci` on Moodle 4.5 to 5.3 and main.
- The logic behind picks, kept tools and saved teams moved to classes (`classes/local/`); the AJAX scripts only
  check access and call them.
- Code follows the Moodle coding style (codechecker with no warnings).

## 0.5.0 (2026-10-07)

- Four more whole-class games:
  - **Hangman**, made friendly for primary school: seven balloons, and each wrong letter pops one.
  - **Word** (like Wordle): 5 to 8 tries, green, yellow and grey, coloured keyboard; any try of the right length
    counts.
  - **Pairs**: shapes and colours, a colour and its name, a number and its name, a student's face and their name, or
    the teacher's lists («dog = perro» per line); the whole class or two teams.
  - **Secret code**: an escape-room lock with clues revealed one by one, optional countdown and a final message;
    an example lock and an editor, kept in Moodle like the roscos.
- Word games share a Spanish on-screen keyboard (with Ñ), accent-insensitive letters and a hidden or random word.

## 0.4.1 (2026-10-07)

- Scripts and styles are requested with the plugin version in their address, so after an upgrade the browser does
  not mix old cached files with new ones (a stale `icons.js` broke the tabs).
- A missing icon is left blank instead of stopping the whole screen.

## 0.4.0 (2026-10-07)

- **Games** tab for the whole class: **Rosco** (letter ring with a clue per letter; the whole class or two teams
  with their own rosco and clock; right, wrong and «pasapalabra» with Enter, Backspace and the space bar; an
  example rosco and an editor for the teacher's own) and **Simon** (4 or 6 pads with notes, normal or fast; with a
  class list, a different student repeats the sequence each round, shown with their face, and the record is kept).
- **Kept in Moodle**: what each teacher keeps of each tool in each course (scoreboard, roscos) is saved in the new
  table `local_tekoclasstools_state`, so it goes on from any computer. Covered by the privacy provider and
  removed with its course or user.
- Shorter tab labels so that all tabs fit at 1280 px.

## 0.3.0 (2026-10-07)

- **Chance** replaces «dice and coin»: a configurable wheel (class lists with faces, own lists, numbers; optionally
  removing what comes out), dice of 4, 6, 8, 10, 12 and 20 faces plus operations, directions, colours, vowels,
  letters and custom faces (number–operation–number dice show the result), coins with motifs (heads or tails,
  yes or no, true or false, teams, thumbs, even or odd, custom) and cards (letters, letters for the «Stop» game,
  numbers, class lists with faces, own lists; with or without repeating).
- **Scoreboard**: 2 to 8 teams with big buttons (−1, +1, +5, +10), the leader crowned, teams taken from the groups
  made on the board (with their faces), kept per course in the browser.
- The board's internal API (`window.ClasstoolsCore`) lets new tools live in their own files.

## 0.2.0 (2026-10-07)

- First release under the final component name `local_tekoclasstools` (prototype: `local_miclase`).
- Lists per group and per enrolled cohort; whole course last.
- Fair picking with recorded picks, «Participation», «Save as course groups» (opt-in).
- Course bar and main menu links; full privacy provider.
