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
