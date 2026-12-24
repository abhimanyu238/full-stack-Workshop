<?php
// Top of every page (the Week 2 LearnNest header). Set $pageTitle before requiring this file.
// If there is an images folder use it, if not the pictures are next to this file
$imageFolder = is_dir(__DIR__ . '/images') ? 'images/' : '';
$cssFile  = file_exists(__DIR__ . '/css/site.css') ? 'css/site.css' : 'site.css';
$cssStamp = file_exists(__DIR__ . '/' . $cssFile) ? filemtime(__DIR__ . '/' . $cssFile) : 0;
$crudStamp = file_exists(__DIR__ . '/crud.css') ? filemtime(__DIR__ . '/crud.css') : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'LearnNest - Student Learning Resources') ?></title>
    <link rel="stylesheet" href="<?= $cssFile ?>?v=<?= $cssStamp ?>">
    <link rel="stylesheet" href="crud.css?v=<?= $crudStamp ?>">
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
                    <li><a href="index.php#welcome">Home</a></li>
                    <li><a href="index.php#courses">Courses</a></li>
                    <li><a href="index.php#materials">Study Materials</a></li>
                    <li><a href="index.php#resources">Resources</a></li>
                    <li><a href="index.php#watch-listen">Watch &amp; Listen</a></li>
                    <li><a href="add.php">Add Resource</a></li>
                    <li><a href="index.php#contact">Contact</a></li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li><a href="logout.php">Logout</a></li>
                    <?php else: ?>
                        <li><a href="login.php">Login</a></li>
                        <li><a href="register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
