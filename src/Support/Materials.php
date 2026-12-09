<?php
namespace App\Support;

/**
 * Study material for every lesson: notes, example code, practice tasks and a quick-check question.
 * Lesson order matches Curriculum::PLANS. Stored in code so the database keeps its 4 tables.
 */
final class Materials
{
    public static function get(string $key, int $index): ?array
    {
        return self::all()[$key][$index] ?? null;
    }

    public static function resource(string $key): array
    {
        return [
            'scratch'    => ['Scratch (free, in the browser)', 'https://scratch.mit.edu/'],
            'python'     => ['Python for beginners', 'https://www.python.org/about/gettingstarted/'],
            'web'        => ['MDN: Learn web development', 'https://developer.mozilla.org/en-US/docs/Learn'],
            'robot'      => ['micro:bit MakeCode editor', 'https://makecode.microbit.org/'],
            'javascript' => ['MDN: JavaScript guide', 'https://developer.mozilla.org/en-US/docs/Web/JavaScript/Guide'],
        ][$key] ?? ['MDN: Learn web development', 'https://developer.mozilla.org/en-US/docs/Learn'];
    }

    private static function l(array $notes, ?string $code, array $practice, array $quiz): array
    {
        return ['notes' => $notes, 'code' => $code, 'practice' => $practice, 'quiz' => $quiz];
    }

    private static function all(): array
    {
        return [
        'javascript' => [
            self::l(
                ['JavaScript is the language that makes web pages interactive. It runs inside your browser, so you only need a browser to start.',
                 'A variable is a labelled box that stores a value. Use let for a value that will change and const for a value that stays the same. Text goes inside quotes, numbers do not.',
                 'Press F12 in your browser and open the Console tab. You can type JavaScript there and see the answer straight away.'],
                <<<'CODE'
const player = "Aline";
let score = 0;
score = score + 10;
console.log(player + " has " + score + " points");
CODE,
                ['Make variables for your name and age and print one sentence using both.', 'Change score to 50 and print it again.', 'Type 7 * 6 and 10 / 4 in the console. What do you get?'],
                ['Which keyword makes a variable that can change later?', 'let']),
            self::l(
                ['A function is a named set of steps you can use again and again. It can give a value back with return.',
                 'if and else let the program choose. Use === to check if two values are equal. A for loop repeats code a set number of times.'],
                <<<'CODE'
function rollDice() {
  return Math.floor(Math.random() * 6) + 1;
}

const roll = rollDice();
if (roll === 6) {
  console.log("Six! You win");
} else {
  console.log("You rolled " + roll);
}

for (let turn = 1; turn <= 3; turn++) {
  console.log("Turn " + turn);
}
CODE,
                ['Change the game so you win on 5 or 6.', 'Write a function add(a, b) that returns a + b.', 'Use a loop to print the numbers 1 to 10.'],
                ['What does return do inside a function?', 'It sends a value back to the code that called the function.']),
            self::l(
                ['The canvas is an empty drawing board on the page. You draw on it with JavaScript, and later your game will be drawn on it.',
                 'Get the canvas, ask it for a 2d drawing tool called ctx, then set a colour with fillStyle and draw with fillRect (rectangle) or arc (circle). The top-left corner is x = 0, y = 0. x grows to the right, y grows downwards.'],
                <<<'CODE'
<canvas id="game" width="400" height="300"></canvas>
<script>
  const canvas = document.getElementById("game");
  const ctx = canvas.getContext("2d");

  ctx.fillStyle = "skyblue";
  ctx.fillRect(0, 0, 400, 300);      // sky

  ctx.fillStyle = "orange";
  ctx.beginPath();
  ctx.arc(330, 60, 30, 0, Math.PI * 2);
  ctx.fill();                         // sun
</script>
CODE,
                ['Draw a green rectangle for the ground at the bottom.', 'Draw a house with a square and a triangle roof.', 'Add a second cloud-coloured circle.'],
                ['Where is the point x = 0, y = 0 on a canvas?', 'The top-left corner.']),
            self::l(
                ['Animation is drawing, clearing and drawing again very fast. requestAnimationFrame asks the browser to call your function before each new picture, about 60 times a second.',
                 'Each frame you clear the canvas, change the position (x and y), and draw the object again. When the ball reaches an edge, reverse its speed.'],
                <<<'CODE'
const canvas = document.getElementById("game");
const ctx = canvas.getContext("2d");
let x = 50, y = 50, dx = 3, dy = 2;

function frame() {
  ctx.clearRect(0, 0, canvas.width, canvas.height);
  ctx.beginPath();
  ctx.arc(x, y, 15, 0, Math.PI * 2);
  ctx.fillStyle = "tomato";
  ctx.fill();

  x += dx;
  y += dy;
  if (x < 15 || x > canvas.width - 15) dx = -dx;
  if (y < 15 || y > canvas.height - 15) dy = -dy;

  requestAnimationFrame(frame);
}
frame();
CODE,
                ['Make the ball faster and slower by changing dx and dy.', 'Change the ball colour every time it hits a wall.', 'Add a second ball.'],
                ['Why do we call clearRect every frame?', 'To erase the old picture so the ball does not leave a trail.']),
            self::l(
                ['The browser tells you when a key goes down or up through events. Use addEventListener to listen for them.',
                 'Store which keys are pressed in an object, then move the player inside the animation loop. This makes movement smooth and lets two keys work together.'],
                <<<'CODE'
const keys = {};
document.addEventListener("keydown", (e) => { keys[e.key] = true; });
document.addEventListener("keyup",   (e) => { keys[e.key] = false; });

const player = { x: 180, y: 130, size: 30, speed: 4 };

function update() {
  if (keys["ArrowLeft"])  player.x -= player.speed;
  if (keys["ArrowRight"]) player.x += player.speed;
  if (keys["ArrowUp"])    player.y -= player.speed;
  if (keys["ArrowDown"])  player.y += player.speed;
}
CODE,
                ['Add the W, A, S, D keys as well.', 'Stop the player from leaving the canvas.', 'Make the player move faster while Shift is held.'],
                ['Which event fires when a key is pressed down?', 'keydown']),
            self::l(
                ['A collision is when two objects touch. For two rectangles, they overlap when none of the four sides is completely apart from the other.',
                 'Write one function that answers "do these touch?" and reuse it for coins, enemies and walls.'],
                <<<'CODE'
function touching(a, b) {
  return a.x < b.x + b.size &&
         a.x + a.size > b.x &&
         a.y < b.y + b.size &&
         a.y + a.size > b.y;
}

const coin = { x: 250, y: 100, size: 20 };
if (touching(player, coin)) {
  console.log("Coin collected!");
  coin.x = Math.random() * 360;
  coin.y = Math.random() * 260;
}
CODE,
                ['Make the coin jump to a new random place when collected.', 'Add an enemy square that ends the game on touch.', 'Add three coins using an array and a loop.'],
                ['Why is it good to put collision checking in one function?', 'So the same code can be reused for coins, enemies and walls.']),
            self::l(
                ['A game needs state: numbers that describe where the game is now, such as score, lives and level. Keep them together in one object.',
                 'Show the state on the canvas with fillText. When lives reach 0, show Game Over and stop the loop. Raise the level when the score reaches a target.'],
                <<<'CODE'
const game = { score: 0, lives: 3, level: 1, over: false };

function drawHud() {
  ctx.fillStyle = "black";
  ctx.font = "16px sans-serif";
  ctx.fillText("Score: " + game.score + "  Lives: " + game.lives + "  Level: " + game.level, 10, 20);
}

function hitEnemy() {
  game.lives--;
  if (game.lives <= 0) game.over = true;
}
function collectCoin() {
  game.score += 10;
  if (game.score % 50 === 0) game.level++;
}
CODE,
                ['Show a big Game Over message when lives reach 0.', 'Make enemies faster at each new level.', 'Save the best score with localStorage.'],
                ['What is "game state"?', 'The values that describe the game right now, such as score, lives and level.']),
            self::l(
                ['Polish and share. Test every feature, fix bugs and make the game easy to understand with instructions on the screen.',
                 'Use this checklist: the game starts, the player moves, there is a goal, there is a way to lose, the score shows, and a friend can play it without help.',
                 'Prepare a 2 minute demo: show the game, explain one feature you are proud of, and one bug you fixed.'],
                null,
                ['Write instructions for your game in 3 lines.', 'Ask a friend to play and note two things that confuse them.', 'Fix those two things and present the game.'],
                ['Name one thing to check before showing a game to others.', 'For example: it starts, the controls work, and you can win or lose.']),
        ],

        'python' => [
            self::l(['Python is a friendly language that reads almost like English. A program is a list of instructions the computer follows from top to bottom.', 'print() shows text on the screen. Text must be inside quotes.'],
                <<<'CODE'
print("Hello, I am learning Python!")
print("My name is Eric")
CODE,
                ['Print your name, age and favourite game on three lines.', 'Print a rocket picture using several print lines.'], ['What does print() do?', 'It shows text on the screen.']),
            self::l(['A variable stores a value with a name. input() asks the user to type something. An f-string puts variables inside text.'],
                <<<'CODE'
name = input("What is your name? ")
age = 9
print(f"Hi {name}! Next year you will be {age + 1}.")
CODE,
                ['Ask for a favourite colour and print it in a sentence.', 'Make a greeting card with name and age.'], ['How do you store the number 5 in a variable called lives?', 'lives = 5']),
            self::l(['Python can do maths: + - * / and ** for powers. input() always gives text, so use int() or float() to turn it into a number.'],
                <<<'CODE'
a = int(input("First number: "))
b = int(input("Second number: "))
print("Sum:", a + b)
print("Product:", a * b)
CODE,
                ['Add a line that prints the difference a - b.', 'Make a program that converts km to metres.'], ['Why do we use int(input(...))?', 'Because input gives text and we need a number.']),
            self::l(['if checks a condition. elif adds another condition, and else runs when nothing else matched. Indentation (4 spaces) shows which lines belong inside.'],
                <<<'CODE'
secret = 7
guess = int(input("Guess a number 1-10: "))
if guess == secret:
    print("You got it!")
elif guess < secret:
    print("Too low")
else:
    print("Too high")
CODE,
                ['Change the secret number.', 'Print "Even" or "Odd" for any number (hint: number % 2).'], ['What does == do?', 'It checks whether two values are equal.']),
            self::l(['A for loop repeats code for each item. range(1, 6) gives 1 to 5. A while loop repeats while a condition is true.'],
                <<<'CODE'
n = int(input("Times table of: "))
for i in range(1, 11):
    print(n, "x", i, "=", n * i)
CODE,
                ['Print numbers 10 down to 1 using range(10, 0, -1).', 'Use a while loop to ask for a password until it is right.'], ['What numbers does range(1, 4) give?', '1, 2 and 3.']),
            self::l(['A list keeps many items in order inside square brackets. Use append to add and a for loop to go through every item. The first item has index 0.'],
                <<<'CODE'
foods = ["rice", "beans", "mango"]
foods.append("banana")
for food in foods:
    print("I like", food)
print("First:", foods[0], "Count:", len(foods))
CODE,
                ['Add three of your own favourite foods.', 'Print the last item of the list.'], ['What is the index of the first item in a list?', '0']),
            self::l(['A function is a named block of code. def creates it, and you call it by its name. Parameters let you give it information.'],
                <<<'CODE'
def greet(name):
    print("Hello, " + name + "!")

def square(x):
    return x * x

greet("Grace")
print(square(5))
CODE,
                ['Write a function cube(x).', 'Write a function that prints a line of 10 stars.'], ['Why use functions?', 'To reuse code and keep programs tidy.']),
            self::l(['Put everything together: a list of questions, a loop, decisions and a score. This is your final project.',
                     'Plan first: write 5 questions and answers, then build the loop, then add the score message at the end.'],
                <<<'CODE'
questions = [("Capital of Rwanda?", "kigali"), ("2 + 2?", "4"), ("Color of the sky?", "blue")]
score = 0
for q, answer in questions:
    reply = input(q + " ").strip().lower()
    if reply == answer:
        print("Correct!")
        score += 1
    else:
        print("Not quite. Answer:", answer)
print(f"You scored {score} out of {len(questions)}")
CODE,
                ['Add two more questions.', 'Print a special message for a perfect score.'], ['What does .lower() do?', 'It turns text into small letters so answers are easier to compare.']),
        ],

        'web' => [
            self::l(['The web is made of computers. Your browser asks a server for a page, and the server sends back HTML, CSS and JavaScript files. HTML is the structure, CSS is the style and JavaScript is the behaviour.', 'Right-click any page and choose Inspect to see its parts.'],
                null, ['Open a favourite website and Inspect it.', 'Find a heading and a picture in the HTML.'], ['Which language gives a page its structure?', 'HTML']),
            self::l(['An HTML page is made of tags. Headings use h1 to h6, paragraphs use p, links use a and pictures use img. Save the file as index.html and open it in your browser.'],
                <<<'CODE'
<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>About me</title></head>
<body>
  <h1>About Me</h1>
  <p>My name is Grace and I love robots.</p>
  <img src="robot.jpg" alt="A robot">
  <a href="https://scratch.mit.edu">My favourite site</a>
</body>
</html>
CODE,
                ['Add your age and hobby.', 'Add a second heading called My Family.'], ['Which tag makes a link?', 'a']),
            self::l(['Use ul for bullet lists, ol for numbered lists and li for each item. A table has rows (tr), headings (th) and cells (td).'],
                <<<'CODE'
<ul><li>Maths</li><li>Coding</li></ul>
<table border="1">
  <tr><th>Day</th><th>Lesson</th></tr>
  <tr><td>Monday</td><td>Python</td></tr>
  <tr><td>Tuesday</td><td>Web</td></tr>
</table>
CODE,
                ['Build your school timetable as a table.', 'Make a list of your top 5 games.'], ['Which tag is one row of a table?', 'tr']),
            self::l(['CSS styles HTML. A rule has a selector and properties: h1 { color: blue; }. Put CSS in a style.css file and link it from the head.'],
                <<<'CODE'
body { font-family: Arial, sans-serif; background: #fff8e1; }
h1   { color: #4f46e5; text-align: center; }
p    { font-size: 18px; line-height: 1.5; }
CODE,
                ['Pick a colour theme for your page.', 'Make links turn orange when you hover over them (a:hover).'], ['What does a CSS rule start with?', 'A selector such as h1 or p.']),
            self::l(['Every element is a box: content, then padding (space inside), border and margin (space outside). Understanding the box helps you place things neatly.'],
                <<<'CODE'
.card {
  width: 250px;
  padding: 16px;
  border: 2px solid #4f46e5;
  border-radius: 12px;
  margin: 12px;
}
CODE,
                ['Make three cards with different borders.', 'Increase the padding and see what changes.'], ['What is the difference between padding and margin?', 'Padding is space inside the border, margin is space outside it.']),
            self::l(['Flexbox places items in a row or column. Set display: flex on the parent. justify-content spaces items and gap adds space between them.'],
                <<<'CODE'
nav { display: flex; gap: 16px; background: #4f46e5; padding: 12px; }
nav a { color: white; text-decoration: none; }
.gallery { display: flex; gap: 10px; flex-wrap: wrap; }
CODE,
                ['Build a navigation bar with 4 links.', 'Make a gallery of 6 coloured boxes.'], ['Which property turns on flexbox?', 'display: flex']),
            self::l(['Forms collect information. Use label with input, select and button. Every input needs a name. A form needs a server to receive it, so today we only build the form.'],
                <<<'CODE'
<form>
  <label for="n">Your name</label>
  <input id="n" name="name" required>
  <label for="age">Age group</label>
  <select id="age" name="age"><option>5-7</option><option>8-10</option></select>
  <button type="submit">Join the club</button>
</form>
CODE,
                ['Add an email field with type="email".', 'Style the form with CSS.'], ['Which attribute stops an empty field from being sent?', 'required']),
            self::l(['Bring everything together: three linked pages (Home, About, Contact), one shared style.css and a navigation bar on each page.', 'Check your work: links work, images have alt text, it looks good on a phone, and the text is easy to read. Then share it with family.'],
                null, ['Create index.html, about.html and contact.html.', 'Link the same style.css in each.', 'Test on your phone or by making the window narrow.'], ['Why add alt text to images?', 'It describes the picture for people who cannot see it.']),
        ],

        'scratch' => [
            self::l(['Scratch is a coding language made of coloured blocks that snap together. The stage is where things happen and a sprite is a character. Click the green flag to run your program.'],
                "when green flag clicked\nsay [Hello!] for (2) seconds\nrepeat (10)\n  move (10) steps\nend",
                ['Change the sprite to a dog.', 'Make it say your name.'], ['What do you click to start a Scratch program?', 'The green flag.']),
            self::l(['Motion blocks move and turn a sprite. Looks blocks change costumes, size and what it says. Use two costumes in turn to make a walking animation.'],
                "when green flag clicked\nforever\n  next costume\n  move (5) steps\n  wait (0.2) seconds\n  if on edge, bounce\nend",
                ['Make the character walk and bounce.', 'Make it grow bigger each step.'], ['Which block makes a sprite change its picture?', 'next costume']),
            self::l(['Sound blocks play sounds and notes. Play notes one after the other to make a tune. Use "start sound" to play while the program keeps running.'],
                "when [space] key pressed\nplay note (60) for (0.5) beats\nplay note (64) for (0.5) beats\nplay note (67) for (1) beats",
                ['Play the notes of a song you know.', 'Give each piano key a different note.'], ['What is the difference between start sound and play sound until done?', 'Start sound keeps going with the program, play until done waits.']),
            self::l(['Events start your code: green flag, key press, sprite clicked. Many scripts can run at the same time, so a game can react to many things.'],
                "when this sprite clicked\nchange [score] by (1)\nhide\ngo to x: (pick random -200 to 200) y: (150)\nshow",
                ['Make the balloon move to a random place when clicked.', 'Add a pop sound.'], ['Name two events in Scratch.', 'For example: green flag clicked and key pressed.']),
            self::l(['A loop repeats blocks so you do not have to copy them. repeat runs a fixed number of times and forever runs until you stop it. Loops draw shapes with the pen.'],
                "when green flag clicked\npen down\nrepeat (4)\n  move (100) steps\n  turn right (90) degrees\nend",
                ['Draw a triangle (repeat 3, turn 120).', 'Draw a star.'], ['How many times do we repeat to draw a square?', '4']),
            self::l(['Decisions use if-then blocks. The program checks a condition, such as touching a colour, and chooses what to do.'],
                "forever\n  if <touching [edge]?> then\n    turn right (180) degrees\n  end\n  move (5) steps\nend",
                ['Make a sprite stop when it touches another sprite.', 'Change colour when it touches the wall.'], ['What does an if block do?', 'It runs blocks only when a condition is true.']),
            self::l(['A variable stores a number, like a score, that can change. Make a variable, set it to 0 at the start and change it when something happens.'],
                "when green flag clicked\nset [score] to (0)\nforever\n  if <touching [Apple]?> then\n    change [score] by (1)\n  end\nend",
                ['Show the score on the stage.', 'End the game when the score reaches 10.'], ['Why set score to 0 at the start?', 'So every game starts fresh.']),
            self::l(['Plan your own game: who is the player, what is the goal and how do you win or lose? Build it, test it with a friend and present it.'],
                null, ['Draw your game idea on paper first.', 'Build it using events, loops, decisions and a score.', 'Present it to the class.'], ['Name three parts every game needs.', 'A player, a goal and a way to win or lose.']),
        ],

        'robot' => [
            self::l(['The micro:bit is a small computer with 25 LEDs, two buttons and sensors. You write code in the MakeCode editor and send it to the board by USB.'],
                'basic.showString("Hello")',
                ['Show your own name.', 'Show a happy face icon.'], ['What do you use to load code onto the micro:bit?', 'A USB cable.']),
            self::l(['Buttons are inputs. Code inside an event block runs when you press the button. A variable can count the presses.'],
                "let count = 0\ninput.onButtonPressed(Button.A, function () {\n    count += 1\n    basic.showNumber(count)\n})",
                ['Make button B reset the count to 0.', 'Show a heart when count is 10.'], ['What is an input?', 'Something the board reads, such as a button press.']),
            self::l(['Sensors measure the world. The micro:bit can measure temperature and light level. Use forever to keep reading.'],
                "basic.forever(function () {\n    basic.showNumber(input.temperature())\n    basic.pause(1000)\n})",
                ['Show a snowflake when it is cold.', 'Use input.lightLevel() to make a night light.'], ['Which block reads the temperature?', 'input.temperature()']),
            self::l(['The accelerometer feels movement. Gestures such as shake and tilt can start code. A shake can roll a dice.'],
                "input.onGesture(Gesture.Shake, function () {\n    basic.showNumber(randint(1, 6))\n})",
                ['Show an arrow when the board tilts left.', 'Make a magic 8-ball that shows Yes or No.'], ['Which gesture rolls the dice in our code?', 'Shake']),
            self::l(['The radio lets micro:bits talk to each other. Boards in the same group can send and receive messages.'],
                "radio.setGroup(1)\ninput.onButtonPressed(Button.A, function () {\n    radio.sendString(\"hi\")\n})\nradio.onReceivedString(function (receivedString) {\n    basic.showString(receivedString)\n})",
                ['Send a different message with button B.', 'Work with a friend on the same group number.'], ['What must two boards share to talk?', 'The same radio group number.']),
            self::l(['A motor needs a driver board or safe connection. Never connect a motor straight to a pin. Always ask your teacher before connecting parts.', 'Turn a pin on to start the motor and off to stop it.'],
                "input.onButtonPressed(Button.A, function () {\n    pins.digitalWritePin(DigitalPin.P0, 1)\n})\ninput.onButtonPressed(Button.B, function () {\n    pins.digitalWritePin(DigitalPin.P0, 0)\n})",
                ['Make the robot go forward for 2 seconds then stop.', 'Draw the wiring on paper first.'], ['Why should you not connect a motor straight to a pin?', 'It can damage the board, use a motor driver.']),
            self::l(['Robots decide with sensors. Combine an if block with a sensor reading to avoid a wall or follow a line.'],
                "basic.forever(function () {\n    if (input.lightLevel() < 50) {\n        basic.showIcon(IconNames.Sad)\n    } else {\n        basic.showIcon(IconNames.Happy)\n    }\n})",
                ['Change the light value at which it gets sad.', 'Stop the motor when the sensor sees an obstacle.'], ['What do we combine to make a robot decide?', 'A sensor reading and an if block.']),
            self::l(['Team challenge: plan, build and test a robot that completes an obstacle course. Share jobs: builder, programmer and tester.'],
                null, ['Sketch the course and the robot.', 'Program it step by step and test after each step.', 'Show the class and explain one problem you solved.'], ['Why test after every step?', 'To find mistakes early and fix them easily.']),
        ],
        ];
    }
}