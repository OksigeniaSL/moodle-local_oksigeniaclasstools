# Class tools for Moodle (Classtools)

[![License: GPLv3](https://img.shields.io/badge/license-GPLv3+-blue.svg)](LICENSE)
![Moodle](https://img.shields.io/badge/Moodle-4.3%2B-orange)
![Status](https://img.shields.io/badge/status-stable-brightgreen)

Board tools for the classroom, **with the course students already loaded and their photos**. Open them from any
course, put them on the classroom screen and the whole class plays along: a name picker that is fair over the
weeks, random groups that can become course groups, a scoreboard, chance tools and whole-class games.

https://github.com/user-attachments/assets/eb6fe1a4-66fb-4d34-bb6d-4b03407691c2

Local plugin (`local_tekoclasstools`). It works with any theme and needs no external service: no CDN, no
tracking, no build step.

[Leer en español](README.es.md)

## From early years to university

Each course picks one of four screen modes. The mode changes the look and how the tools start (bigger buttons and
colours for the youngest, the full board and sober screens for the older ones), never which tools there are.

The students in these screenshots do not exist: their names are made up and their photos were generated.

### Early years

*Reception · Bears*: big buttons, bright colours and nothing to read.

| Timer with the disc look, readable from the back of the room | Score: *Twinkle, Twinkle, Little Star* on the glockenspiel |
|---|---|
| ![Timer in early years mode](docs/screenshots/e1-timer.webp) | ![Score with a song and the glockenspiel](docs/screenshots/e2-score.webp) |
| **Tangram with guide lines; the pieces snap together** | **Learning to tell the time, with the hands dragged by a finger** |
| ![Tangram](docs/screenshots/e3-tangram.webp) | ![Learning to tell the time](docs/screenshots/e4-clock.webp) |

### Primary

*Year 5 · Science*: the class list of the course, with photos.

| Name picker, fair over the weeks | Random groups with a role for each one |
|---|---|
| ![Name picker with a student's photo](docs/screenshots/p1-picker.webp) | ![Groups with roles](docs/screenshots/p2-groups.webp) |
| **Live quiz: the class joins with a QR code, and questions can have pictures** | **Fraction wall** |
| ![Live quiz with a picture](docs/screenshots/p3-quiz.webp) | ![Fraction wall](docs/screenshots/p4-fractions.webp) |

### Secondary

*Year 9 · Maths*: the full board and the class's own answers.

| Full board: formulas, a magic triangle, ruler and protractor | Brainstorm: the answers become a live word cloud | Scientific calculator with its history |
|---|---|---|
| ![Full board with instruments](docs/screenshots/s1-board.webp) | ![Word cloud from a brainstorm](docs/screenshots/s2-ideas.webp) | ![Scientific calculator](docs/screenshots/s3-calc.webp) |

### Advanced

*Physics · Year 12* (upper secondary and university): sober, with no confetti.

| Formulas written in one line and drawn as in a book | Vote from the phones, with the results as bars | Countdown to the exams, with the school days left |
|---|---|---|
| ![Formulas on the board](docs/screenshots/a1-formulas.webp) | ![Live vote](docs/screenshots/a2-vote.webp) | ![Countdown](docs/screenshots/a3-countdown.webp) |

## What's inside

| Tool | What it does |
|---|---|
| Timer and stopwatch | Big, readable from the back of the room, with sound and five looks; on the bar, a rocket, a snail, a train, a bee and more travel towards the end, or a different one each time. **Work and rest blocks** (a pomodoro for the class), a notice with a minute left, the last ten seconds to count aloud, and a small timer in a corner while another tool is in front. |
| Name picker | Pick a student with their photo. No repeats until everyone has been picked, and **fair picking**: whoever has been picked fewer times in the last weeks is more likely to come out (with any teacher of the course), and nobody is always left for the end. **Participation** shows the counts; **scratch to reveal** if wanted. The same picker sends someone **to the board or to the glockenspiel** from those tools. |
| Who is missing today | Tap absent students and they are left out of picks and groups for the day. |
| Groups | Random groups with faces, a role for each one, reordered by dragging. Optionally **saved as course groups** (only when the teacher asks). |
| Scoreboard and class goal | 2 to 8 teams, big buttons, the leader crowned; or a goal of the whole class, as a jar that fills with marbles or in looks that teach something on the way (the critter's path, a plant that grows, a rocket through the solar system, a song note by note, a mosaic that uncovers a picture), with the count as each level learns it. Kept in Moodle, so it goes on from any computer. |
| Chance | Configurable wheel (students, own lists, numbers), dice (4 to 20 faces, operations, directions, colours, letters, custom; **many throws at once** with a chart of how often each result came out and how often it should), coins with motifs, and cards. |
| Games | Alphabet wheel (letter ring with clues; whole class or two teams), Simon (turns with the class list; colours, arrows, numbers with a rule, notes or the syllables of a word, also backwards), **Clap echo** (the board claps a rhythm and the class claps it back, on a drum that checks the echo), Hangman (with balloons; in Early years, the first letter of a name with its photo), Word (guess the hidden word, with colours that tell which letters are in it and where), Pairs (built-in sets by school level, the course glossaries or matching questions of the question bank; also trios, a glance at the start, or the class against the tries) and Secret code (an escape-room lock with clues). Four more on a format shared with Tesapé: **Order**, **Sort** (also odd one out and Venn), **Spot the mistakes** and **Who am I?**, with examples for each level and the teacher's own exercises, written by hand, with a prompt for any AI or, from Moodle 4.5, with the **AI of the site** (the same for quiz questions, alphabet wheels, words and pairs). |
| Materials | Cuisenaire rods, tangram, number line (with intervals from Secondary), fraction wall, geoboard, base blocks (base 10 or others, from 2 to 16), a **balance scale** (to compare weights, and equations from Secondary), a **coordinate plane** (points, shapes, vectors and battleship by teams), a **timeline** that zooms from days to the age of the Earth (events and periods, examples for each stage, timelines of your own, written or asked to an AI), **3D shapes** (prisms, pyramids, round solids and the regular polyhedra that turn with a finger, unfold slowly into their nets, all of them for the small ones, and count their faces, edges and vertices one by one), a **calculator** (basic in Primary, scientific from Secondary, with step by step and estimating first) and a **score**: treble or bass clef, notes written with a tap, played with sounds made in the browser (piano, glockenspiel, recorder…), **play with me** on a glockenspiel, a note game, traditional songs of many countries, songs brought in as text or ABC (with a prompt for an AI), and the score **on paper**, as a print-ready image to put in a worksheet. |
| Drawing board | The **simple board**: pens, highlighter, shapes, text, eraser, undo, backgrounds (squared paper, handwriting lines, music staves; white, green or black), several fingers at once. The **full board** adds pages with thumbnails kept in the course, a picture or a PDF as background, selecting and moving what is drawn, zoom, a laser pointer, **magic shapes** (a shaky line becomes a straight one), **formulas** written in one line and drawn as in a book, and the **ruler, set squares, protractor and compass**, the curtain and the spotlight. PNG download, or **shared with a class** (saved in the course, the students get a notification). |
| Live sessions | The class joins from tablets or phones with a **QR code or a code** (no account needed, also for people outside Moodle) or with their Moodle account, by name or anonymous. **Vote**, team **buzzers**, the teacher's phone as a **remote** (also with a fixed address that needs no login, which shows the buttons of the tool on the board, such as how many groups and **Make groups**, or **Right**, **Wrong** and the answer of the alphabet wheel, and its options, such as dealing the groups out with suspense, and that can hand a child just the big button to press, which can be changed or turned off and turns itself off after the hours without use the site chooses; from it the board can go to another of the teacher's classes, and the curtain, the relays and opening or closing what is on in **Live** are a tap away), a **brainstorm** (short answers that become a live word cloud, or sorted into templates such as SWOT or urgent/important) and a **quiz** (one right answer or true/false, calm or fast scoring, teams from the groups, a ranking that need not point at the last ones, pictures, questions written, pasted or from the course question bank, and **music** sets that make themselves: which song is it, rhythm dictation and melody dictation), and an **exit ticket** at the end of the lesson (how they are getting on with four faces and one to three short questions; the answers in piles by face, to plan the next lesson). Without devices: hands up or **printed cards** (one card turned so the answer is on top, four separate cards, a traffic light, yes and no), counted by hand, in groups by colour, or read with the camera of the board's computer or of the teacher's phone; the mark on the cards is our own open design ([docs/cards-markers.md](docs/cards-markers.md)) and the pictures never leave the device. Students enrolled in the course get a notice with **Join**. |
| Clock | The time now, **learning to tell the time** (hands dragged with a finger, digits and words, five levels and two class games) and a **countdown** to an event with the school days left. |
| Noise meter | Microphone level only (nothing is recorded or sent). A light that breathes with the noise, a calm streak, a patience reserve that only sustained noise uses up, and **adjust to this class**. With no microphone (or no wish to listen), the teacher turns the lights on by hand, on the board or from the remote. |
| Also | Work symbols and a QR code with styles, the site logo in the middle and PNG/SVG download. |
| My stickers | Each tool has a sticker for the teacher, earned by using it for real with a class and raised a level with the days of use; the album is on **Which class?**. Only each teacher sees theirs, with no rankings, and the administrator can turn it off. On the same page, the **teachers' room**: the colleagues who want to be seen, each with their critter and their stickers of the last weeks (or of the season on now), and how many more play with their classes; each teacher decides whether to appear, never with counts or hours. |
| Shared with the school | A teacher shares a class list pasted by hand, a letter wheel or a lock with every teacher of the site (**Share with the school**, in its editor). The others find it in the same list as their own, marked **From the school** with its author, and use it as it is or copy it to change it. Its author can stop sharing it, and a manager can remove any. |
| Use of the boards | For the administrator, in *Reports*: each tool, game and material, how many times students and teachers chose it and for how long, in a course or in all of them, today, in the last 7 or 30 days or since the start. What classes like most, and what they leave aside. |
| Teacher's guide | A button in the top bar opens the guide of what is on screen: what it is for, what it works on, why (with its sources), how to take it to class and what it gives at each school level, at the side or expanded in the middle of the screen to read it at ease. Only teachers see it. Some tools also have **guided helps**: the board shows how it is done on a practice board with an invented class, with voice and captions, and then the teacher does it (**Now you**) and gets its sticker, **Learned**. |
| Screen modes | Early years, Primary, Secondary or Advanced: one at a time, per course. They change the look and the defaults (bigger notes and colours for the youngest, the full board for the older ones…) and put first what suits the level; the rest stays one tap away, in **Other levels**. **Names in capitals**, in the same menu, shows the students' names in capitals (on by default in Early years). |
| Two at once | **Two tools at once**, each in one half of the screen (the timer beside the quiz, the stopwatch beside a material); and the **duel** in six materials: the same material twice, one for each of two students with the same challenge, at once (on a multi-touch screen), in turns or to compare. |

Lists come from the course: one per group and one per cohort enrolled with cohort sync, and the whole course. A
group and a cohort with the same students appear once. Separate groups mode is respected.

## Requirements

- Moodle 4.3 or later, tested on 4.3, 5.2, 5.3 and 6.0dev. From 4.4 the links go in the course bar and the main menu
  (navigation hooks). In 4.3 the link shows in the course's **More** menu, and the main-menu link is not available:
  admins can add it as a custom menu item (`/local/tekoclasstools/index.php`). Moodle 4.1 and 4.2 cannot hold
  the plugin's table names, which are longer than 28 characters.
- PHP as required by your Moodle.
- Moodle's AJAX service, as it comes: the board talks to Moodle through its own web services (`db/services.php`).
  The devices that join a live session with only the code, and the phone of the fixed remote, use
  `lib/ajax/service-nologin.php`, with no Moodle session; nothing else is needed for them.
- Any theme. A modern browser.

## Install

### From ZIP

1. Download the latest release ZIP from the Releases page.
2. In Moodle: *Site administration → Plugins → Install plugins → Choose file* and pick the ZIP.
3. Confirm the install. Moodle creates four tables (picks, kept tools, live sessions and their answers).

### From Git

```bash
cd /path/to/moodle/public/local/
git clone https://github.com/aguatacuperche/moodle-local_tekoclasstools.git tekoclasstools
```

Then visit *Site administration → Notifications* to finish the install.

### A site that has the plugin under its old name

Until its version 1.6.1 the component was `local_oksigeniaclasstools`. This plugin is the same one, and takes
everything from it by itself when it is installed:

1. Update the old plugin to its version 1.6.1, the last one (1.5.0 at least).
2. Install this one, without removing the old one first. The install copies the tables with their ids, the settings,
   the permissions of each role, the preferences of each teacher, the pictures, the scheduled tasks, the teachers'
   tour, and what the board left in the courses (the folders of the boards shared with a class and the groupings saved
   from the board).
3. Uninstall the old plugin (*Site administration → Plugins → Plugins overview*): what it still holds is a copy.
4. The address changes from `/local/oksigeniaclasstools/` to `/local/tekoclasstools/`. The links of the menu of the
   site are changed by the install; for the ones written by hand in courses, or kept by teachers in their browsers, a
   permanent redirect in the web server from the old folder to the new one keeps them working.

Backups of courses made with the old plugin do not carry its data into this one.

## Who decides what

**Site administrator** — *Site administration → Plugins → Local plugins → Class tools (Classtools)*:

| Setting | Default | Notes |
|---|---|---|
| Name on the board | First name and first surname | Or first name only, or full name. |
| Days counted for fair picking | 90 | Also the period shown in **Participation**. |
| Screen mode by default | Primary | Early years, Primary, Secondary or Advanced (upper secondary and university). One at a time; teachers change it per course. |
| School levels | All | Early years, primary, secondary, upper secondary, higher education: the built-in sets offered by the games. |
| Tools, Games and Materials | All | Which tools, games and materials appear on the board. New ones are added to the choice when the plugin is upgraded. |
| Notice for students | On | While a live session is open, its students see **Join** on the course pages. |
| Open the board to students | Off | Students get only the tools without data of the class (games, materials, drawing board, timer, clock, QR): never names, photos, picks or groups, and nothing of theirs is saved. |
| Share with the school | On | Teachers can share their lists pasted by hand, letter wheels and locks with every teacher of the site. Managers can remove any (capability `local/tekoclasstools:manageshared`). |
| Video or guide of help | The guide | The address the last step of the teachers' tour opens. Empty: the guide of Classtools, in each teacher's language. |
| Link in the main menu | On | Inside each course the link is always in the course bar. |
| Teachers' room | On | On **Which class?**, the teachers who want to appear, with their stickers. Each one decides (at first, no). Needs the stickers on. |
| Weeks the room counts | 12 | The span of its levels, unless a season is on. |
| Seasons of the room | None | One per line, «2026-09-08 \| First term»: the room counts from the beginning of the season on now. |

**Roles** — capability `local/tekoclasstools:use` (teacher, non-editing teacher and manager by default)
opens the tools with the students of a course. Saving teams as course groups also needs
`moodle/course:managegroups`.

**Suggestions** — on the board (in the head of the teacher's guide) and on **Which class?**, a teacher sends an idea or
something that does not work, marked on a picture of the screen, or rounds a piece they do not understand and gets its
help at once; if it does not make it clear, they ask, and the answer can stay pinned on that piece for everyone. They
reach the administrators of the site (or the people of Marandu, when the site has it) and whoever has
`local/tekoclasstools:proposals` (managers by default), who read, answer and close them in *Site administration →
Reports → Class tools: Suggestions*, with a summary of the ideas each day. Proposing needs
`local/tekoclasstools:propose` (every account by default; on the board, only teachers see it).

**Teachers** — inside each tool: their own lists, letter wheels, locks, quizzes, songs and board pages, and the options of
each game. Lists pasted by hand and **who is missing today** stay in their browser; the scoreboard, letter wheels, locks,
quizzes, songs and board pages are also kept in Moodle for the teacher in the course, so they go on from any
computer. Pictures and PDFs put on the board stay in the browser where they were added.

## User tour

On install (or upgrade to 0.7.0) the plugin adds a user tour for teachers. It shows once per teacher, points at the
link in the course bar and in the main menu, and says what is inside; its last step opens the video or guide of help
(the setting **Video or guide of help**; from 0.67.0). Its texts are language strings. It can be edited or switched off
in *Site administration → Appearance → User tours*.

## Privacy

Four tables and one file area, all covered by the privacy provider (export and deletion) and removed with their
course or user:

- `local_tekoclasstools_picks`: each time a student is picked (course, student, teacher, time). Deleted every
  night once older than the days counted for fair picking.
- `local_tekoclasstools_state`: what each teacher keeps of each tool in each course.
- `local_tekoclasstools_live` and `local_tekoclasstools_livein`: live sessions (who opened them and when)
  and the answers of each device. With the code only, a device is a random token; anonymous with an account, a
  token from which the user cannot be known, and no user id is kept; by name, the user id. Deleted after a day.
- The pictures of quiz questions, in the course for the teacher who put them; those that no quiz uses are deleted
  a day later.
- `local_tekoclasstools_tally`: how many times each tool, game and material was chosen and for how long, per
  course and day, on teachers' boards and on students' ones, with no user. The administrator sees it in *Site
  administration → Reports → Use of the boards*. Deleted with its course.
- `local_tekoclasstools_shared`: the class lists, letter wheels and locks a teacher shares with the school, with
  their author. Exported and deleted with the author's data and deleted with the user; they stay when a course is
  deleted.
- `local_tekoclasstools_proposal`, `local_tekoclasstools_note` and `local_tekoclasstools_help`: the
  suggestions (who, the page, the text, the browser and the picture of the screen with its marks), the notes pinned on
  the pieces with the questions they answer, and the helps made from an answer. Exported with the user and deleted with
  them: their suggestions and pictures go; what they answered, closed or pinned stays for the school without their name,
  and their questions leave the answers.

**Course backups** carry what the board keeps of the course: always the use of the boards, and with users what each
teacher keeps of each tool, the picks, the stickers' uses in the course and the pictures of quiz questions. Live
sessions (gone after a day), the fixed remote and the guided helps a teacher did belong to the teacher, not to the
course, and stay out. Restored into a course that already has them, the counts add up and each tool keeps its newer
version (the course settings have to be overwritten for any data of the course to come, as Moodle does).

No CDN and no tracking: everything the board needs comes with the plugin, and nothing leaves the site. Only a site
whose administrator sets a receiver for the suggestions (the setting `proposalreceiver`, an https address, from
`config.php`) gets the button **Pass to development**: with it, whoever reads the suggestions passes on one that is
about the tool and not about the school, with its text, the page, the browser and the picture with its marks, never
the name or the address of the person.

The board is made for the screen of the classroom, so it has no place in the Moodle mobile app. On a phone, the teacher's
remote and the students' side of a live session open in the browser, from their QR code.

## Status and roadmap

Stable since 1.0.0 (31 October 2026). Developed with a school in Tenerife as its test classroom, where it is used
every day. What the first stable release brings:

- **Languages**: the board's texts come from the language packs: English and Spanish in the plugin; German, Dutch,
  Swedish and Mexican Spanish in Moodle's language packs, and French, Italian and Brazilian Portuguese on their way
  through AMOS. The built-in content (alphabet, keyboard, words, pair sets, the time in words, examples) comes from a
  content pack per language in `app/content/`, in those nine languages.
- **Site configuration**: which tools, games and materials are shown, the default screen mode (also by category), the
  school levels of the built-in sets, the help video of the teachers' tour, and class lists, letter wheels and locks
  shared by all the teachers of the school. The signature «Classtools» goes small at the foot of what
  the board hands over (the page to choose a class, the teacher's guide, the report of use, the mail of a shared
  board, the sheet of a score, the picture of a wall of ideas): plain text, and a link only to the address the site
  gives in **Where the signature leads**.
- **Code**: the scripts of Moodle's own pages are AMD modules (`amd/src`, built with Moodle's grunt), and the board
  talks to Moodle through web services (`db/services.php`). The board itself (`app/`) stays a web application of its
  own, in plain modern JavaScript, because the same files also run as a SCORM package and in the practice board of
  the guided helps, outside Moodle. `moodle-plugin-ci` (PHPUnit and Behat on Moodle 4.3 to 5.3)
  runs in GitHub Actions on each version tag.

## Development

The board screen lives in `app/` and is also packaged as a standalone SCORM 1.2 package. `./build.sh` builds the
installable ZIP in `dist/`. The end of `app/styles.css`, between its two marks, is the reserve for browsers without
container queries (old classroom whiteboards): `python3 tools/cq_reserve.py` writes it from the rest of the sheet, and
`./build.sh` stops if it is not up to date. The component name is `local_tekoclasstools` since 1.7.0
(before, `local_oksigeniaclasstools`): each release installs over the previous one and keeps its data.

## License

GNU GPL v3 or later. © 2026 Eraorahan. Third-party parts are listed in `thirdpartylibs.xml`: the QR generator
(MIT), the Nunito font (SIL OFL 1.1, `app/fonts/OFL.txt`), Font Awesome Free icons (CC BY 4.0) and PDF.js (Apache
2.0, loaded only to bring a PDF onto the board). The treble clef of the score is a public domain drawing from
Wikimedia Commons; the songs that come with it are traditional or in the public domain. Ideas for the full board
come from OpenBoard (GPL 3), written anew.
