<?php
// Task 1: 

// Task 5: 
require_once 'functions.php';

// Task 2: 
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
        "linkHref" => "#resources"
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
        "linkHref" => "#modules"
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
        "linkHref" => "#modules"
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
        "linkHref" => "#modules"
    ]
];

// Task 3 & Task 4: Process courses using helper functions
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner"); // Task 3.1: array_filter
$courseSummaries = getCourseSummaries($featuredCourses);          // Task 3.2: array_map
$totalWeeks = getTotalWeeks($featuredCourses);                    // Task 3.3: array_reduce
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SoloLearn - Student Learning Resource Platform</title>
    
    <link rel="icon" href="favicon.ico">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <header class="navbar">
        <div class="branding">
            <h1 class="logo">Solo<span>Learn</span></h1>
            <p class="tagline">Student Learning Resource Platform</p>
        </div>

        <nav class="nav-menu">
            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#modules">Modules</a></li>
                <li><a href="#multimedia">Multimedia</a></li>
                <li><a href="#quiz">Daily Quiz</a></li>
                <li><a href="#resources">Resources</a></li>
                <li><a href="#announcements">Announcements</a></li>
            </ul>
        </nav>

        <div class="user-stats">
            <img src="images/profile.jpg" alt="Student Profile Avatar" class="profile-thumb">
        </div>
    </header>

    <section class="hero-section" id="home">
        <div class="hero-content">
            <h2>Welcome to Your Learning Hub!</h2>
            <p>Access lecture materials, interactive coding exercises, video tutorials, and academic announcements — all
                designed to support your Full Stack Web Development journey.</p>
            <div class="hero-buttons">
                <a href="#modules" class="btn btn-primary">Browse Modules</a>
                <a href="#multimedia" class="btn btn-outline">Watch Video Lesson</a>
            </div>
        </div>
    </section>

    <div class="platform-layout">

        <main class="main-content">

            <section class="content-section" id="modules">
                <div class="section-header">
                    <h2>Academic Modules &amp; Courses</h2>
                    <p>Core curriculum tracks structured with hands-on practice</p>
                </div>

                <!-- Task 2: Print repeated course cards using foreach -->
                <div class="modules-grid">
                    <?php foreach ($featuredCourses as $course): ?>
                        <article class="module-card<?= $course["featured"] ? " featured-card" : "" ?>">
                            <div class="module-details" style="width: 100%;">
                                <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>" style="width: 100%; height: 140px; object-fit: cover; border-radius: 6px; margin-bottom: 0.75rem; display: block;">
                                <span class="tag"><?= $course["tag"] ?></span>
                                <h3><?= $course["title"] ?></h3>
                                <p><?= $course["description"] ?></p>
                                <?php if (!empty($course["topics"])): ?>
                                    <ul class="module-topics">
                                        <?php foreach ($course["topics"] as $topic): ?>
                                            <li><?= $topic ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                                <a href="<?= $course["linkHref"] ?>" class="module-link"><?= $course["linkText"] ?></a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- Task 3.1: Beginner Courses (array_filter) -->
            <section class="content-section" id="beginner-courses">
                <div class="section-header">
                    <h2>Beginner Courses</h2>
                    <p>Starting tracks for students new to these topics</p>
                </div>

                <div class="modules-grid">
                    <?php foreach ($beginnerCourses as $course): ?>
                        <article class="module-card">
                            <div class="module-details" style="width: 100%;">
                                <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>" style="width: 100%; height: 140px; object-fit: cover; border-radius: 6px; margin-bottom: 0.75rem; display: block;">
                                <span class="tag"><?= $course["category"]["Level"] ?> &bull; <?= $course["category"]["Length"] ?></span>
                                <h3><?= $course["title"] ?></h3>
                                <p><?= $course["description"] ?></p>
                                <a href="<?= $course["linkHref"] ?>" class="module-link"><?= $course["linkText"] ?></a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- Task 3.2 & Task 3.3: Courses at a Glance (array_map) & Total Study Time (array_reduce) -->
            <section class="content-section" id="course-overview">
                <div class="section-header">
                    <h2>Courses at a Glance</h2>
                    <p>Duration summary across all listed modules</p>
                </div>

                <div class="resource-card">
                    <ul class="study-steps">
                        <?php foreach ($courseSummaries as $summary): ?>
                            <li><?= $summary ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <p class="subtext" style="margin-top: 0.8rem; margin-bottom: 0;">
                        <strong>Total study time:</strong> <?= formatDuration($totalWeeks) ?>
                    </p>
                </div>
            </section>

            
            <section class="content-section" id="multimedia">
                <div class="section-header">
                    <h2>Multimedia Learning Resources</h2>
                    <p>Engage with video lectures, audio podcasts, and architectural diagrams</p>
                </div>

                <div class="media-container">

                    
                    <div class="media-box">
                        <h3>Video Lecture: HTML Full Course for Beginners</h3>
                        <p class="media-desc">Watch this full HTML tutorial covering semantic tags, page structure,
                            and building a website step by step.</p>
                        <div class="video-wrapper">
                            <iframe width="100%" height="315" src="https://www.youtube.com/embed/UB1O30fR-EE"
                                title="HTML Crash Course For Absolute Beginners"
                                style="border: 0; border-radius: 6px; display: block;"
                                referrerpolicy="strict-origin-when-cross-origin"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen></iframe>
                        </div>
                        <p class="media-desc" style="margin-top: 0.6rem; margin-bottom: 0;">
                            <a href="https://www.youtube.com/watch?v=UB1O30fR-EE" target="_blank" rel="noopener">Watch on YouTube</a>
                        </p>
                    </div>

                    <div class="media-box">
                        <h3>Audio Lecture: CS50 Introduction to Computer Science (Excerpt)</h3>
                        <p class="media-desc">Listen to a short 4-minute excerpt from Professor David J. Malan's
                            introductory computer science lecture on problem solving and fundamentals.</p>
                        <div class="audio-wrapper">
                            <audio controls class="audio-player">
                                <source src="media/cs50-lecture-10min.mp3" type="audio/mpeg">
                                Your browser does not support the HTML5 audio element.
                            </audio>
                        </div>
                    </div>

                    <div class="media-box">
                        <h3>Visual Study Aid &amp; Diagram</h3>
                        <figure class="study-figure">
                            <img src="images/layout-diagram.svg" alt="Semantic HTML5 and CSS Grid/Flexbox layout diagram"
                                class="figure-image" style="max-height: 320px; object-fit: contain;">
                            <figcaption>
                                <strong>Figure 1.1:</strong> Semantic HTML5 structure and CSS Grid/Flexbox layout
                                architecture used in this platform.
                            </figcaption>
                        </figure>
                    </div>

                </div>
            </section>

            <section class="content-section" id="quiz">
                <div class="section-header">
                    <h2>Daily Interactive Quiz</h2>
                    <p>Test your knowledge with instant feedback powered purely by CSS</p>
                </div>

                <div class="quiz-card">
                    <p class="quiz-question">
                        <strong>Question:</strong> Which HTML5 semantic element represents a thematic, self-contained
                        grouping of content such as a blog post or course module?
                    </p>

                    <form class="quiz-form" onsubmit="return false;">
                        
                        <input type="radio" id="q_a" name="quiz_opt" class="quiz-radio">
                        <label for="q_a" class="quiz-label wrong">A) &lt;div&gt;</label>

                        
                        <input type="radio" id="q_b" name="quiz_opt" class="quiz-radio">
                        <label for="q_b" class="quiz-label correct">B) &lt;article&gt;</label>

                        
                        <input type="radio" id="q_c" name="quiz_opt" class="quiz-radio">
                        <label for="q_c" class="quiz-label wrong">C) &lt;aside&gt;</label>

                        
                        <input type="radio" id="q_d" name="quiz_opt" class="quiz-radio">
                        <label for="q_d" class="quiz-label wrong">D) &lt;footer&gt;</label>

                        
                        <div class="feedback correct-alert">
                            <strong>Correct!</strong> The <code>&lt;article&gt;</code> element specifies
                            independent, self-contained content that can be distributed separately.
                        </div>
                        <div class="feedback wrong-alert">
                            <strong>Incorrect.</strong> Hint: Look for the tag meant for self-contained,
                            syndicate-ready posts or cards.
                        </div>
                    </form>
                    <p class="quiz-hint"><em>Click Option B to test the instant CSS pseudo-class
                            selection!</em></p>
                </div>
            </section>

            <section class="content-section" id="resources">
                <div class="section-header">
                    <h2>Study Materials &amp; External Documentation</h2>
                    <p>Curated learning materials, cheatsheets, and official documentation links</p>
                </div>

                <div class="resources-grid">

                    <div class="resource-card">
                        <h3>Essential Documentation Links</h3>
                        <ul class="resource-list">
                            <li><a href="https://developer.mozilla.org/en-US/docs/Web/HTML" target="_blank"
                                    rel="noopener">MDN Web Docs - HTML5 Guide</a></li>
                            <li><a href="https://developer.mozilla.org/en-US/docs/Web/CSS" target="_blank"
                                    rel="noopener">MDN Web Docs - Modern CSS Reference</a></li>
                            <li><a href="https://css-tricks.com/snippets/css/a-guide-to-flexbox/" target="_blank"
                                    rel="noopener">CSS-Tricks - Complete Guide to Flexbox</a></li>
                            <li><a href="https://css-tricks.com/snippets/css/complete-guide-grid/" target="_blank"
                                    rel="noopener">CSS-Tricks - Complete Guide to CSS Grid</a></li>
                        </ul>
                    </div>

                    <div class="resource-card">
                        <h3>Recommended Study Steps</h3>
                        <ol class="study-steps">
                            <li>Review lecture slides on semantic tags and accessibility.</li>
                            <li>Implement Flexbox navigation and responsive card layouts.</li>
                            <li>Apply CSS Grid for multi-column page arrangements.</li>
                            <li>Add HTML5 media controls and test across mobile screen sizes.</li>
                        </ol>
                    </div>
                </div>
            </section>

        </main>

        <aside class="sidebar">

            <div class="side-card profile-card">
                <img src="images/profile.jpg" alt="Photo of Student Shuranjan Neupane" class="profile-img-lg">
                <h3>Shuranjan Neupane</h3>
                <p class="student-id">Student ID: HCK-2026-045</p>
                <p class="student-course">BSc (Hons) Computer Science</p>

                <div class="profile-stats">
                    <div class="stat-cell">
                        <strong><?= count($featuredCourses) ?></strong>
                        <span>Modules</span>
                    </div>
                    <div class="stat-cell">
                        <strong>Week 2</strong>
                        <span>Current Lab</span>
                    </div>
                </div>
            </div>

            <div class="side-card" id="announcements">
                <h3>Announcements</h3>
                <ul class="announcement-list">
                    <li>
                        <span class="announcement-date">Nov 25, 2026</span>
                        <p><strong>Workshop 1 Submission:</strong> Deploy your platform to Herald College server using
                            SCP.</p>
                    </li>
                    <li>
                        <span class="announcement-date">Nov 28, 2026</span>
                        <p><strong>Lab Viva:</strong> Prepare to explain your semantic tags, Flexbox, and Grid choices.
                        </p>
                    </li>
                </ul>
            </div>

            <div class="side-card">
                <span class="badge">In Progress</span>
                <h3 style="margin-top: 0.4rem; margin-bottom: 0.2rem;">Full Stack Web Development</h3>
                <p class="subtext">Week 2 &bull; PHP Arrays &amp; Functions</p>

                <div class="progress-container">
                    <div class="progress-info">
                        <span>Course Progress</span>
                        <span class="progress-num">75%</span>
                    </div>
                    <div class="progress-track">
                        <div class="progress-bar" style="width: 75%;"></div>
                    </div>
                </div>
                <a href="#quiz" class="btn btn-card">Resume Daily Quiz</a>
            </div>

        </aside>

    </div>

    <footer class="app-footer">
        <div class="footer-container">
            <div class="footer-info">
                <h3>Solo<span>Learn</span> Platform</h3>
                <p>5CS045 Full Stack Web Development &bull; Week 1 Workshop Project</p>
                <p class="sub-credit">Designed and developed with pure semantic HTML5 &amp; modern responsive CSS3.</p>
            </div>
            <div class="footer-links">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#modules">Course Modules</a></li>
                    <li><a href="#multimedia">Multimedia Materials</a></li>
                    <li><a href="#resources">External Resources</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 Herald College Kathmandu &bull; Student Learning Resource Platform &bull; All Rights
                Reserved.</p>
        </div>
    </footer>

</body>

</html>
