<?php
// Task 2: Store repeated course items in an array
$featuredCourses = [
    [
        "title" => "5CS045: Full Stack Web Development",
        "description" => "Master semantic HTML5 markup, responsive layouts using modern Flexbox and CSS Grid, and deploy websites to the student server.",
        "image" => "images/fullstack.svg",
        "alt" => "Full Stack Web Development course banner",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ],
        "tag" => "Featured Core Module",
        "icon" => "&lt;/&gt;",
        "iconClass" => "html-color",
        "featured" => true,
        "topics" => [
            "Semantic Elements (`header`, `nav`, `main`, `aside`, `footer`)",
            "Flexbox and CSS Grid Layout Architecture",
            "HTML5 Audio and Video Integration"
        ],
        "linkText" => "View Learning Materials",
        "linkHref" => "resources.php"
    ],
    [
        "title" => "Python Programming Fundamentals",
        "description" => "Understand variables, conditional branching, loops, data structures, and foundational algorithms.",
        "image" => "images/python.svg",
        "alt" => "Python Programming Fundamentals course banner",
        "category" => [
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ],
        "tag" => "Beginner",
        "icon" => "PY",
        "iconClass" => "python-color",
        "featured" => false,
        "topics" => [],
        "linkText" => "Enroll Track",
        "linkHref" => "modules.php"
    ],
    [
        "title" => "Interactive JavaScript Basics",
        "description" => "Learn DOM manipulation, event handling, responsive UI interactions, and modern ES6 syntax.",
        "image" => "images/javascript.svg",
        "alt" => "Interactive JavaScript Basics course banner",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "4 weeks"
        ],
        "tag" => "Intermediate",
        "icon" => "JS",
        "iconClass" => "js-color",
        "featured" => false,
        "topics" => [],
        "linkText" => "Enroll Track",
        "linkHref" => "modules.php"
    ],
    [
        "title" => "C++ Object-Oriented Design",
        "description" => "Explore pointers, memory management, classes, inheritance, and foundational data structures.",
        "image" => "images/cpp.svg",
        "alt" => "C++ Object-Oriented Design course banner",
        "category" => [
            "Level" => "Systems",
            "Length" => "4 weeks"
        ],
        "tag" => "Systems",
        "icon" => "C++",
        "iconClass" => "cpp-color",
        "featured" => false,
        "topics" => [],
        "linkText" => "Enroll Track",
        "linkHref" => "modules.php"
    ]
];

$announcements = [
    [
        "date" => "Nov 25, 2026",
        "title" => "Workshop 1 Submission",
        "text" => "Deploy your platform to Herald College server using SCP."
    ],
    [
        "date" => "Nov 28, 2026",
        "title" => "Lab Viva",
        "text" => "Prepare to explain your semantic tags, Flexbox, and Grid choices."
    ],
    [
        "date" => "Dec 02, 2026",
        "title" => "Week 2 Workshop",
        "text" => "Complete PHP arrays, built-in array functions, and reusable functions in functions.php."
    ]
];
