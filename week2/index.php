
<?php
require_once 'functions.php';
 
// all the courses are stored here
$featuredCourses = [
    [
        "title" => "HTML Basics",
        "description" => "Learn headings, paragraphs, links, lists and images.",
        "image" => "images/html.png",
        "alt" => "A hand holding a glowing HTML sign",
        "category" => ["Level" => "Beginner", "Length" => 2],
        "link" => "https://developer.mozilla.org/en-US/docs/Learn/HTML"
    ],
    [
        "title" => "CSS Styling",
        "description" => "Add colors, fonts and spacing to make a page look good.",
        "image" => "images/css.png",
        "alt" => "The letters CSS on a blue background",
        "category" => ["Level" => "Beginner", "Length" => 3],
        "link" => "https://developer.mozilla.org/en-US/docs/Learn/CSS"
    ],
    [
        "title" => "Page Layout",
        "description" => "Flexbox and Grid, explained step by step.",
        "image" => "images/layout.png",
        "alt" => "Sketches of different page layouts",
        "category" => ["Level" => "Intermediate", "Length" => 2],
        "link" => "https://developer.mozilla.org/en-US/docs/Learn/CSS/CSS_layout"
    ],
    [
        "title" => "JavaScript Basics",
        "description" => "Make your pages react to clicks with variables and functions.",
        "image" => "images/js.png",
        "alt" => "The yellow JavaScript logo",
        "category" => ["Level" => "Beginner", "Length" => 5],
        "link" => "https://developer.mozilla.org/en-US/docs/Learn/JavaScript"
    ],
    [
        "title" => "PHP Basics",
        "description" => "Arrays, loops and functions on the server side.",
        "image" => "images/php.png",
        "alt" => "The word PHP next to a code example",
        "category" => ["Level" => "Intermediate", "Length" => 4],
        "link" => "https://www.php.net/manual/en/getting-started.php"
    ],
    [
        "title" => "Databases with MySQL",
        "description" => "Store and search your data using tables and queries.",
        "image" => "images/database.png",
        "alt" => "A blue database icon with the MySQL logo",
        "category" => ["Level" => "Advanced", "Length" => 4],
        "link" => "https://dev.mysql.com/doc/"
    ]
];
 
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LearnNest - Student Learning Resources</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
 
    <header class="top">
        <h1 class="brand"><img src="images/logo.png" alt="A small bird nest holding a stack of books"> Learn<span>Nest</span></h1>
        <nav>
            <ul>
                <li><a href="#welcome">Home</a></li>
                <li><a href="#courses">Courses</a></li>
                <li><a href="#materials">Study Materials</a></li>
                <li><a href="#watch-listen">Watch &amp; Listen</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </nav>
    </header>
 
    <section class="hero" id="welcome">
        <div class="hero-text">
            <h2>Learn web development, one step at a time</h2>
            <p>Courses, notes, videos and some music to study to. Made for students who are just starting out.</p>
            <a class="button" href="#courses">See the courses</a>
        </div>
        <figure>
            <img src="images/banner.png" alt="Green hills and a sun with a stack of colorful books in front">
        </figure>
    </section>
 
    <div class="wrapper">
 
        <aside class="sidebar">
            <h2>News</h2>
            <ul>
                <li><strong>Mon:</strong> New HTML lesson added</li>
                <li><strong>Wed:</strong> Study group meets at 2 PM</li>
                <li><strong>Fri:</strong> Workshop deadline</li>
            </ul>
 
            <h2>Helpful Links</h2>
            <ul>
                <li><a href="https://developer.mozilla.org/" target="_blank">MDN Web Docs</a></li>
                <li><a href="https://www.w3schools.com/" target="_blank">W3Schools</a></li>
                <li><a href="https://www.php.net/manual/en/" target="_blank">PHP Manual</a></li>
                <li><a href="https://github.com/" target="_blank">GitHub</a></li>
            </ul>
 
            <h2>Tip of the Day</h2>
            <figure>
                <img src="images/tips.png" alt="A sign that says Tip of the Day">
                <figcaption>Good ideas start small.</figcaption>
            </figure>
            <p>Type the code yourself instead of copying it. You will remember more.</p>
        </aside>
 
        <main>
 
            <section id="courses">
                <h2>All Courses</h2>
                <p>Pick any course to start. Every course is made for beginners.</p>
 
                <div class="course-list">
                    <?php foreach ($featuredCourses as $course): ?>
                        <article class="course">
                            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
                            <h3><?= $course["title"] ?></h3>
                            <p><?= $course["description"] ?></p>
                            <span class="tag"><?= $course["category"]["Level"] ?> &middot; <?= formatDuration($course["category"]["Length"]) ?></span>
                            <a href="<?= $course["link"] ?>" target="_blank">Open course</a>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>
 
            <section id="beginner">
                <h2>Beginner Courses</h2>
                <p>Never written any code before? Start with these.</p>
 
                <div class="course-list">
                    <?php foreach ($beginnerCourses as $course): ?>
                        <article class="course">
                            <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
                            <h3><?= $course["title"] ?></h3>
                            <p><?= $course["description"] ?></p>
                            <span class="tag"><?= $course["category"]["Level"] ?> &middot; <?= formatDuration($course["category"]["Length"]) ?></span>
                            <a href="<?= $course["link"] ?>" target="_blank">Open course</a>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>
 
            <section id="glance">
                <h2>Course at a glance</h2>
                <ul>
                    <?php foreach ($courseSummaries as $summary): ?>
                        <li><?= $summary ?></li>
                    <?php endforeach; ?>
                </ul>
                <p class="total">Total study time: <?= $totalWeeks ?> weeks</p>
            </section>
 
            <section id="materials">
                <h2>Study Materials</h2>
 
                <article class="material">
                    <figure>
                        <img src="images/notes.jpg" alt="Five colorful books standing on a wooden shelf">
                        <figcaption>Revision notes</figcaption>
                    </figure>
                    <div>
                        <h3>Notes and Cheat Sheets</h3>
                        <p>Short notes you can read quickly before class or a test.</p>
                        <ul>
                            <li>List of common HTML tags</li>
                            <li>CSS properties cheat sheet</li>
                            <li>Flexbox and Grid quick guide</li>
                        </ul>
                    </div>
                </article>
 
                <article class="material">
                    <figure>
                        <img src="images/group.jpg" alt="Three students sitting together at a table">
                        <figcaption>Study group time</figcaption>
                    </figure>
                    <div>
                        <h3>Join a Study Group</h3>
                        <p>Learning with others makes hard topics easier. To join:</p>
                        <ol>
                            <li>Pick a topic you want to learn</li>
                            <li>Come to the weekly meeting</li>
                            <li>Share what you built</li>
                        </ol>
                    </div>
                </article>
            </section>
 
            <section id="watch-listen">
                <h2>Watch &amp; Listen</h2>
 
                <div class="media-row">
                    <article>
                        <h3>Video</h3>
                        <div class="video-box">
                            <iframe src="https://www.youtube.com/embed/c9Wg6Cb_YlU" title="YouTube video player" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        </div>
                    </article>
 
                    <article>
                        <h3>Audio: Circe</h3>
                        <p>Put this on while you read or code.</p>
                        <iframe class="audio-box" src="https://audiomack.com/embed/song/tjafari507/circe" title="Circe on Audiomack" scrolling="no"></iframe>
                    </article>
                </div>
            </section>
 
        </main>
    </div>
 
    <footer id="contact">
        <div class="footer-grid">
            <div>
                <h3>LearnNest</h3>
                <p>A student project for Full Stack Web Development.</p>
            </div>
            <div>
                <h3>Go to</h3>
                <ul>
                    <li><a href="#courses">Courses</a></li>
                    <li><a href="#materials">Study Materials</a></li>
                    <li><a href="#watch-listen">Watch &amp; Listen</a></li>
                </ul>
            </div>
            <div>
                <h3>Contact</h3>
                <p>hello@learnnest.example</p>
                <p>Kathmandu, Nepal</p>
            </div>
            <p class="copy">&copy; 2026 LearnNest</p>
        </div>
    </footer>
 
</body>
</html>
