<?php
// Task 4 and Task 5

function formatDuration($weeks)
{
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

// Task 3.1 
function getCoursesByLevel($courses, $level)
{
    return array_filter(
        $courses,
        fn($course) => $course["category"]["Level"] === $level
    );
}

// Task 3.2 
function getCourseSummaries($courses)
{
    return array_map(
        fn($course) => $course["title"] . " (" . $course["category"]["Length"] . ")",
        $courses
    );
}

// Task 3.3 
function getTotalWeeks($courses)
{
    return array_reduce(
        $courses,
        fn($total, $course) => $total + (int) $course["category"]["Length"],
        0
    );
}
