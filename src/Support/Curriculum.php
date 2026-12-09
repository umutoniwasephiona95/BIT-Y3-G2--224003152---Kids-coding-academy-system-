<?php
namespace App\Support;

/**
 * Lesson plans shown on the course page. Kept in code (not in the database) so the
 * project stays at 4 entities and no schema change is needed.
 * A course is matched by words in its title, otherwise by its age group.
 */
final class Curriculum
{
    private const PLANS = [
        'scratch' => [
            'label' => 'Visual block coding',
            'lessons' => [
                ['Meet Scratch', 'Find the stage, sprites and blocks. Learn that a program is a list of instructions.', 'Make a cat say hello and walk across the screen.'],
                ['Motion and Looks', 'Move, turn, change costumes and sizes using blocks.', 'Animate a dancing character.'],
                ['Sound and Music', 'Add sounds and play notes in order.', 'Build a tiny piano with keys.'],
                ['Events', 'Make things happen when a key is pressed or a sprite is clicked.', 'Create a pop-the-balloon game.'],
                ['Loops', 'Repeat actions instead of copying blocks.', 'Draw a square and a star with a loop.'],
                ['Decisions', 'Use if-then to react to what happens.', 'Make a character that stops at a wall.'],
                ['Scores and Variables', 'Store numbers in a variable and show a score.', 'Add a score counter to the balloon game.'],
                ['Show and Tell', 'Combine everything and present it to the class.', 'Final project: your own mini game.'],
            ],
        ],
        'python' => [
            'label' => 'Text coding with Python',
            'lessons' => [
                ['Hello, Python', 'Run your first program and use print() to show messages.', 'A program that introduces you.'],
                ['Variables', 'Store names and numbers and join them in sentences.', 'A name and age greeting card.'],
                ['Numbers and Maths', 'Add, subtract, multiply and divide with code.', 'A simple calculator.'],
                ['Making Decisions', 'Use if, elif and else to choose between actions.', 'A number-guessing hint game.'],
                ['Loops', 'Use for and while to repeat tasks.', 'Print the times table of any number.'],
                ['Lists', 'Keep many items together and loop over them.', 'A favourite-foods list program.'],
                ['Functions', 'Name a block of code and reuse it.', 'A function that draws a shape.'],
                ['Quiz Game', 'Put variables, loops, lists and functions together.', 'Final project: a 5-question quiz with a score.'],
            ],
        ],
        'web' => [
            'label' => 'Build web pages',
            'lessons' => [
                ['How the Web Works', 'Browsers, servers and what a web page is made of.', 'Open a page and inspect its parts.'],
                ['HTML Basics', 'Headings, paragraphs, links and images.', 'A page about yourself.'],
                ['Lists and Tables', 'Organise information with lists and tables.', 'A weekly timetable page.'],
                ['CSS Colours and Fonts', 'Style text, colours and backgrounds.', 'Give your page a colourful theme.'],
                ['The Box Model', 'Margins, padding and borders.', 'Turn content into neat cards.'],
                ['Layout', 'Place items side by side with flexbox.', 'A navigation bar and photo gallery.'],
                ['Forms', 'Text boxes, choices and buttons.', 'A "join our club" form.'],
                ['Publish Your Site', 'Combine pages, check them and share.', 'Final project: a 3-page personal website.'],
            ],
        ],
        'robot' => [
            'label' => 'Electronics and robotics',
            'lessons' => [
                ['Meet the micro:bit', 'Parts of the board and how to load a program.', 'Show your name on the LED screen.'],
                ['Buttons and Inputs', 'React to button presses.', 'A button-powered counter.'],
                ['Sensors', 'Read light, temperature and motion.', 'A digital thermometer.'],
                ['Shake and Tilt', 'Use the accelerometer.', 'A shake-to-roll dice.'],
                ['Sound and Radio', 'Play tunes and send messages between boards.', 'A secret message sender.'],
                ['Motors and Movement', 'Control a small motor safely.', 'Make a simple robot move forward and stop.'],
                ['Line and Obstacle Logic', 'Combine sensors and decisions.', 'A robot that avoids a wall.'],
                ['Robot Challenge', 'Plan, build and test a robot together.', 'Final project: a robot obstacle course.'],
            ],
        ],
        'javascript' => [
            'label' => 'Game development with JavaScript',
            'lessons' => [
                ['JavaScript Basics', 'Variables, numbers, strings and the browser console.', 'Print and calculate in the console.'],
                ['Functions and Logic', 'Conditions, loops and functions.', 'A rock-paper-scissors function.'],
                ['The Canvas', 'Draw shapes and colours on a canvas.', 'Draw a house and a sun.'],
                ['Animation Loop', 'Move things smoothly with requestAnimationFrame.', 'A bouncing ball.'],
                ['Keyboard Controls', 'Listen for key events to move a player.', 'Steer a square around the screen.'],
                ['Collisions', 'Detect when objects touch.', 'Collect coins and avoid enemies.'],
                ['Score, Lives and Levels', 'Track the state of the game.', 'Add a score and game-over screen.'],
                ['Game Showcase', 'Polish, test and present your game.', 'Final project: a complete playable game.'],
            ],
        ],
    ];

    private const BY_AGE = ['5-7' => 'scratch', '8-10' => 'python', '11-13' => 'web', '14-17' => 'javascript'];

    /** @return array{label:string, lessons:array, key:string} */
    public static function for(array $course): array
    {
        $title = strtolower((string) ($course['title'] ?? ''));
        foreach (['scratch' => 'scratch', 'python' => 'python', 'robot' => 'robot', 'micro:bit' => 'robot',
                  'javascript' => 'javascript', 'game' => 'javascript', 'html' => 'web', 'css' => 'web', 'web' => 'web'] as $word => $key) {
            if (str_contains($title, $word)) return self::PLANS[$key] + ['key' => $key];
        }
        $key = self::BY_AGE[$course['age_group'] ?? ''] ?? 'python';
        return self::PLANS[$key] + ['key' => $key];
    }

    /** Which lesson a student is on, from the 0-100 progress value. Returns [number, done]. */
    public static function position(int $progress, int $total): array
    {
        if ($progress >= 100) return [$total, true];
        return [min($total, intdiv($progress * $total, 100) + 1), false];
    }

    public static function label(int $progress, int $total): string
    {
        [$n, $done] = self::position($progress, $total);
        return $done ? 'Course completed' : "Lesson $n of $total";
    }
}