<?php

// turns a number into text, like "6 weeks" or "1 week"
function formatDuration($weeks) {
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

// keeps only the courses that have the level we ask for
function getCoursesByLevel($courses, $level) {
    return array_filter(
        $courses,
        fn($course) => $course["category"]["Level"] === $level
    );
}

// makes a list of lines like "HTML Basics (2 weeks)"
function getCourseSummaries($courses) {
    return array_map(
        fn($course) => $course["title"] . " (" . formatDuration($course["category"]["Length"]) . ")",
        $courses
    );
}

// adds up the weeks of all the courses
function getTotalWeeks($courses) {
    return array_reduce(
        $courses,
        fn($total, $course) => $total + (int) $course["category"]["Length"],
        0
    );
}

// Week 4: only these sites may be shown inside an <iframe>. Any other link is shown as a normal link.
function canEmbed($url) {
    $host = strtolower((string) parse_url($url, PHP_URL_HOST));
    $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
    return $scheme === "https" && in_array($host, ["www.youtube.com", "www.youtube-nocookie.com", "audiomack.com"], true);
}
