<?php
require_once 'functions.php';
require_once 'data.php';

$pageTitle = "Modules - SoloLearn";
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);

include 'header.php';
?>

    <div class="platform-layout">

        <main class="main-content">

            <!-- Task 2: Print repeated course cards using foreach -->
            <section class="content-section" id="modules">
                <div class="section-header">
                    <h2>Academic Modules &amp; Courses</h2>
                    <p>Core curriculum tracks structured with hands-on practice</p>
                </div>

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

        </main>

        <?php include 'sidebar.php'; ?>

    </div>

<?php include 'footer.php'; ?>
