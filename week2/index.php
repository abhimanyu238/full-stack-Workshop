<?php
require_once 'functions.php';

// if there is an images folder use it, if not the pictures are next to this file
$imageFolder = is_dir("images") ? "images/" : "";
$cssFile = file_exists("css/site.css") ? "css/site.css" : "site.css";

// all the courses are stored here
$featuredCourses = [
    [
        "title" => "HTML Basics",
        "description" => "Learn headings, paragraphs, links, lists and images.",
        "image" => "html.png",
        "alt" => "A hand holding a glowing HTML sign",
        "category" => ["Level" => "Beginner", "Length" => 2],
        "link" => "https://developer.mozilla.org/en-US/docs/Learn/HTML"
    ],
    [
        "title" => "CSS Styling",
        "description" => "Add colors, fonts and spacing to make a page look good.",
        "image" => "css.png",
        "alt" => "The letters CSS on a blue background",
        "category" => ["Level" => "Beginner", "Length" => 3],
        "link" => "https://developer.mozilla.org/en-US/docs/Learn/CSS"
    ],
    [
        "title" => "Page Layout",
        "description" => "Flexbox and Grid, explained step by step.",
        "image" => "layout.png",
        "alt" => "Sketches of different page layouts",
        "category" => ["Level" => "Intermediate", "Length" => 2],
        "link" => "https://developer.mozilla.org/en-US/docs/Learn/CSS/CSS_layout"
    ],
    [
        "title" => "JavaScript Basics",
        "description" => "Make your pages react to clicks with variables and functions.",
        "image" => "js.png",
        "alt" => "The yellow JavaScript logo",
        "category" => ["Level" => "Beginner", "Length" => 5],
        "link" => "https://developer.mozilla.org/en-US/docs/Learn/JavaScript"
    ],
    [
        "title" => "PHP Basics",
        "description" => "Arrays, loops and functions on the server side.",
        "image" => "php.png",
        "alt" => "The word PHP next to a code example",
        "category" => ["Level" => "Intermediate", "Length" => 4],
        "link" => "https://www.php.net/manual/en/getting-started.php"
    ],
    [
        "title" => "Databases with MySQL",
        "description" => "Store and search your data using tables and queries.",
        "image" => "database.png",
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
    <link rel="stylesheet" href="<?= $cssFile ?>?v=<?= filemtime($cssFile) ?>">
</head>
<body>

    <header class="top">
        <div class="container top-inner">
            <h1 class="brand">
                <img src="<?= $imageFolder ?>logo.png" alt="A small bird nest holding a stack of books">
                Learn<span>Nest</span>
            </h1>
            <nav>
                <ul>
                    <li><a href="#welcome">Home</a></li>
                    <li><a href="#courses">Courses</a></li>
                    <li><a href="#materials">Study Materials</a></li>
                    <li><a href="#watch-listen">Watch &amp; Listen</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="hero" id="welcome">
        <div class="container hero-inner">
            <div class="hero-text">
                <h2>Learn web development, one step at a time</h2>
                <p>Courses, notes, videos and some music to study to. Made for students who are just starting out.</p>
                <a class="button" href="#courses">See the courses</a>
            </div>
            <figure>
                <img src="<?= $imageFolder ?>banner.png" alt="Green hills and a sun with a stack of colorful books in front">
            </figure>
        </div>
    </section>

    <section class="band" id="courses">
        <div class="container">
            <h2>All Courses</h2>
            <p class="intro">Pick any course to start. Every course is made for beginners.</p>

            <div class="course-list">
                <?php foreach ($featuredCourses as $course): ?>
                    <article class="course">
                        <h3><?= $course["title"] ?></h3>
                        <p><?= $course["description"] ?></p>
                        <div class="pic"><img src="<?= $imageFolder . $course["image"] ?>" alt="<?= $course["alt"] ?>"></div>
                        <span class="tag"><?= $course["category"]["Level"] ?> &middot; <?= formatDuration($course["category"]["Length"]) ?></span>
                        <a class="open" href="<?= $course["link"] ?>" target="_blank">Open course</a>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="band grey" id="beginner">
        <div class="container">
            <h2>Beginner Courses</h2>
            <p class="intro">Never written any code before? Start with these.</p>

            <div class="course-list">
                <?php foreach ($beginnerCourses as $course): ?>
                    <article class="course">
                        <h3><?= $course["title"] ?></h3>
                        <p><?= $course["description"] ?></p>
                        <div class="pic"><img src="<?= $imageFolder . $course["image"] ?>" alt="<?= $course["alt"] ?>"></div>
                        <span class="tag"><?= $course["category"]["Level"] ?> &middot; <?= formatDuration($course["category"]["Length"]) ?></span>
                        <a class="open" href="<?= $course["link"] ?>" target="_blank">Open course</a>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="band" id="glance">
        <div class="container">
            <h2>Course at a glance</h2>
            <div class="glance-box">
                <ul>
                    <?php foreach ($courseSummaries as $summary): ?>
                        <li><?= $summary ?></li>
                    <?php endforeach; ?>
                </ul>
                <p class="total">Total study time: <?= $totalWeeks ?> weeks</p>
            </div>
        </div>
    </section>

    <section class="band grey" id="news">
        <div class="container">
            <h2>Around LearnNest</h2>

            <div class="three-boxes">
                <article class="box">
                    <h3>News</h3>
                    <ul>
                        <li><strong>Mon:</strong> New HTML lesson added</li>
                        <li><strong>Wed:</strong> Study group meets at 2 PM</li>
                        <li><strong>Fri:</strong> Workshop deadline</li>
                    </ul>
                </article>

                <article class="box">
                    <h3>Helpful Links</h3>
                    <ul>
                        <li><a href="https://developer.mozilla.org/" target="_blank">MDN Web Docs</a></li>
                        <li><a href="https://www.w3schools.com/" target="_blank">W3Schools</a></li>
                        <li><a href="https://www.php.net/manual/en/" target="_blank">PHP Manual</a></li>
                        <li><a href="https://github.com/" target="_blank">GitHub</a></li>
                    </ul>
                </article>

                <article class="box">
                    <h3>Tip of the Day</h3>
                    <p>Type the code yourself instead of copying it. You will remember more.</p>
                    <div class="pic small"><img src="<?= $imageFolder ?>tips.png" alt="A sign that says Tip of the Day"></div>
                </article>
            </div>
        </div>
    </section>

    <section class="band" id="materials">
        <div class="container">
            <h2>Study Materials</h2>

            <div class="two-boxes">
                <article class="box">
                    <h3>Notes and Cheat Sheets</h3>
                    <p>Short notes you can read quickly before class or a test.</p>
                    <ul>
                        <li>List of common HTML tags</li>
                        <li>CSS properties cheat sheet</li>
                        <li>Flexbox and Grid quick guide</li>
                    </ul>
                    <div class="pic small"><img src="<?= $imageFolder ?>notes.jpg" alt="A notebook with handwritten study notes next to a pencil case"></div>
                </article>

                <article class="box">
                    <h3>Join a Study Group</h3>
                    <p>Learning with others makes hard topics easier. To join:</p>
                    <ol>
                        <li>Pick a topic you want to learn</li>
                        <li>Come to the weekly meeting</li>
                        <li>Share what you built</li>
                    </ol>
                    <div class="pic small"><img src="<?= $imageFolder ?>group.jpg" alt="Study Group logo with three people wearing graduation caps"></div>
                </article>
            </div>
        </div>
    </section>

    <section class="band grey" id="watch-listen">
        <div class="container">
            <h2>Watch &amp; Listen</h2>

            <div class="two-boxes">
                <article class="box">
                    <h3>Video</h3>
                    <div class="video-box">
                        <iframe src="https://www.youtube.com/embed/c9Wg6Cb_YlU" title="YouTube video player" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    </div>
                </article>

                <article class="box">
                    <h3>Audio: Circe</h3>
                    <p>Put this on while you read or code.</p>
                    <iframe class="audio-box" src="https://audiomack.com/embed/song/tjafari507/circe" title="Circe on Audiomack" scrolling="no"></iframe>
                </article>
            </div>
        </div>
    </section>

    <footer id="contact">
        <div class="container footer-grid">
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
