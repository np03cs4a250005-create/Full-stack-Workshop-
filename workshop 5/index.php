<?php
require 'session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$stmt = $pdo->prepare(
    'SELECT c.CourseID, c.Title, c.Description, c.ImagePath, c.ImageAlt, c.DurationWeeks,
            c.Tag, c.IsFeatured, c.LinkText, c.LinkHref, l.LevelName
     FROM wp2_Course c
     INNER JOIN wp2_Level l ON l.LevelID = c.LevelID
     ORDER BY c.IsFeatured DESC, c.CourseID'
);
$stmt->execute();
$courses = $stmt->fetchAll();

$beginnerStmt = $pdo->prepare(
    "SELECT c.Title, c.Description, c.ImagePath, c.ImageAlt, c.DurationWeeks, c.Tag, l.LevelName
     FROM wp2_Course c
     INNER JOIN wp2_Level l ON l.LevelID = c.LevelID
     WHERE l.LevelName = 'Beginner'
     ORDER BY c.CourseID"
);
$beginnerStmt->execute();
$beginnerCourses = $beginnerStmt->fetchAll();

$summaryStmt = $pdo->prepare('SELECT Title, DurationWeeks FROM wp2_Course ORDER BY CourseID');
$summaryStmt->execute();
$courseSummaries = $summaryStmt->fetchAll();

$totalWeeks = (int) $pdo->query('SELECT COALESCE(SUM(DurationWeeks), 0) FROM wp2_Course')->fetchColumn();
$topicQuery = $pdo->prepare('SELECT TopicText FROM wp2_Topic WHERE CourseID = :course_id ORDER BY TopicID');

$pageTitle = 'SoloLearn - Student Learning Resource Platform';
$bodyClass = 'home-page';
include 'header.php';
?>

    <section class="hero-section" id="home">
        <div class="hero-content">
            <h2>Welcome to Your Learning Hub!</h2>
            <p>Access lecture materials, interactive coding exercises, video tutorials, and academic announcements — all
                designed to support your Full Stack Web Development journey.</p>
            <div class="hero-buttons">
                <a href="modules.php" class="btn btn-primary">Browse Modules</a>
                <a href="multimedia.php" class="btn btn-outline">Watch Video Lesson</a>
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
                <div class="modules-grid">
                    <?php if (!$courses): ?>
                        <p>No records found.</p>
                    <?php endif; ?>
                    <?php foreach ($courses as $course): ?>
                        <?php $topicQuery->execute(['course_id' => $course['CourseID']]); ?>
                        <article class="module-card<?= !empty($course['IsFeatured']) ? ' featured-card' : '' ?>">
                            <div class="module-details" style="width: 100%;">
                                <img src="<?= htmlspecialchars($course['ImagePath'] ?: 'images/fullstack.svg') ?>"
                                    alt="<?= htmlspecialchars($course['ImageAlt'] ?: 'Course banner') ?>"
                                    style="width: 100%; height: 140px; object-fit: cover; border-radius: 6px; margin-bottom: 0.75rem; display: block;">
                                <span class="tag"><?= htmlspecialchars($course['Tag'] ?: $course['LevelName']) ?>
                                    &bull; <?= (int) $course['DurationWeeks'] ?> weeks</span>
                                <h3><?= htmlspecialchars($course['Title']) ?></h3>
                                <p><?= htmlspecialchars($course['Description'] ?? '') ?></p>
                                <?php $courseTopics = $topicQuery->fetchAll(); ?>
                                <?php if ($courseTopics): ?>
                                    <ul class="module-topics">
                                        <?php foreach ($courseTopics as $topic): ?>
                                            <li><?= htmlspecialchars($topic['TopicText']) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                                <a href="<?= htmlspecialchars($course['LinkHref'] ?: 'resources.php') ?>"
                                    class="module-link"><?= htmlspecialchars($course['LinkText'] ?: 'View Learning Materials') ?></a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="content-section" id="beginner-courses">
                <div class="section-header">
                    <h2>Beginner Courses</h2>
                    <p>Starting tracks for students new to these topics</p>
                </div>
                <div class="modules-grid">
                    <?php if (!$beginnerCourses): ?>
                        <p>No records found.</p>
                    <?php endif; ?>
                    <?php foreach ($beginnerCourses as $course): ?>
                        <article class="module-card">
                            <div class="module-details" style="width: 100%;">
                                <img src="<?= htmlspecialchars($course['ImagePath'] ?: 'images/fullstack.svg') ?>"
                                    alt="<?= htmlspecialchars($course['ImageAlt'] ?: 'Course banner') ?>"
                                    style="width: 100%; height: 140px; object-fit: cover; border-radius: 6px; margin-bottom: 0.75rem; display: block;">
                                <span class="tag"><?= htmlspecialchars($course['Tag'] ?: $course['LevelName']) ?>
                                    &bull; <?= (int) $course['DurationWeeks'] ?> weeks</span>
                                <h3><?= htmlspecialchars($course['Title']) ?></h3>
                                <p><?= htmlspecialchars($course['Description'] ?? '') ?></p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="content-section" id="course-overview">
                <div class="section-header">
                    <h2>Courses at a Glance</h2>
                    <p>Duration summary across all listed modules</p>
                </div>
                <div class="resource-card">
                    <?php if (!$courseSummaries): ?>
                        <p>No records found.</p>
                    <?php else: ?>
                        <ul class="study-steps">
                            <?php foreach ($courseSummaries as $course): ?>
                                <li><?= htmlspecialchars($course['Title']) ?>
                                    (<?= (int) $course['DurationWeeks'] ?> weeks)</li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                    <p class="subtext" style="margin-top: 0.8rem; margin-bottom: 0;">
                        <strong>Total study time:</strong> <?= $totalWeeks ?> weeks
                    </p>
                </div>
            </section>
        </main>
        <?php include 'sidebar.php'; ?>
    </div>

<?php include 'footer.php'; ?>
