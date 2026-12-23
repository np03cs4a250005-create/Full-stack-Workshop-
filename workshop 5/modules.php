<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$errors = [];
$formTitle = '';
$formDescription = '';
$formLevelId = '';
$formDuration = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formTitle = trim($_POST['title'] ?? '');
    $formDescription = trim($_POST['description'] ?? '');
    $formLevelId = $_POST['level_id'] ?? '';
    $formDuration = $_POST['duration_weeks'] ?? '';

    if (mb_strlen($formTitle) < 3 || mb_strlen($formTitle) > 100) {
        $errors[] = 'Course title must be between 3 and 100 characters.';
    }

    if (mb_strlen($formDescription) < 5 || mb_strlen($formDescription) > 5000) {
        $errors[] = 'Description must be between 5 and 5000 characters.';
    }

    $levelId = filter_var($formLevelId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($levelId === false) {
        $errors[] = 'Choose a valid course level.';
        $levelName = '';
    } else {
        $levelLookup = $pdo->prepare('SELECT LevelName FROM wp2_Level WHERE LevelID = :level_id');
        $levelLookup->execute(['level_id' => $levelId]);
        $levelName = $levelLookup->fetchColumn();
        if ($levelName === false) {
            $errors[] = 'Choose a valid course level.';
        }
    }

    $durationWeeks = filter_var(
        $formDuration,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1, 'max_range' => 52]]
    );
    if ($durationWeeks === false) {
        $errors[] = 'Duration must be a whole number from 1 to 52 weeks.';
    }

    if (!$errors) {
        try {
            $insertCourse = $pdo->prepare(
                "INSERT INTO wp2_Course
                    (Title, Description, ImagePath, ImageAlt, DurationWeeks, Tag, IconText, IconClass,
                     IsFeatured, LinkText, LinkHref, LevelID)
                 VALUES
                    (:title, :description, 'images/fullstack.svg', 'Course banner', :duration_weeks,
                     :tag, '', '', 0, 'View Learning Materials', 'resources.php', :level_id)"
            );
            $insertCourse->execute([
                'title' => $formTitle,
                'description' => $formDescription,
                'duration_weeks' => $durationWeeks,
                'tag' => $levelName,
                'level_id' => $levelId,
            ]);

            header('Location: modules.php?saved=1');
            exit;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$levels = $pdo->query('SELECT LevelID, LevelName FROM wp2_Level ORDER BY LevelID')->fetchAll();

$courseStmt = $pdo->prepare(
    'SELECT c.CourseID, c.Title, c.Description, c.ImagePath, c.ImageAlt, c.DurationWeeks,
            c.Tag, c.IsFeatured, c.LinkText, c.LinkHref, l.LevelName
     FROM wp2_Course c
     INNER JOIN wp2_Level l ON l.LevelID = c.LevelID
     ORDER BY c.IsFeatured DESC, c.CourseID'
);
$courseStmt->execute();
$courses = $courseStmt->fetchAll();

$beginnerStmt = $pdo->prepare(
    "SELECT c.CourseID, c.Title, c.Description, c.ImagePath, c.ImageAlt, c.DurationWeeks,
            c.Tag, l.LevelName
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

$pageTitle = 'Modules - SoloLearn';
include 'header.php';
?>

    <div class="platform-layout platform-layout-full">
        <main class="main-content">
            <section class="content-section" id="add-course">
                <div class="section-header">
                    <h2>Add a Course</h2>
                    <p>Required fields are validated before the course is saved.</p>
                </div>

                <?php if (isset($_GET['saved'])): ?>
                    <p role="status">Course added successfully.</p>
                <?php endif; ?>

                <?php if ($errors): ?>
                    <ul class="errors">
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <form method="post" action="modules.php" class="resource-card">
                    <p>
                        <label for="course-title">Course title</label><br>
                        <input id="course-title" name="title" type="text" required minlength="3" maxlength="100"
                            value="<?= htmlspecialchars($formTitle) ?>">
                    </p>
                    <p>
                        <label for="course-description">Description</label><br>
                        <textarea id="course-description" name="description" required minlength="5" maxlength="5000"
                            rows="4"><?= htmlspecialchars($formDescription) ?></textarea>
                    </p>
                    <p>
                        <label for="course-level">Level</label><br>
                        <select id="course-level" name="level_id" required>
                            <option value="">Choose a level</option>
                            <?php foreach ($levels as $level): ?>
                                <option value="<?= (int) $level['LevelID'] ?>"<?= (string) $formLevelId === (string) $level['LevelID'] ? ' selected' : '' ?>>
                                    <?= htmlspecialchars($level['LevelName']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </p>
                    <p>
                        <label for="course-duration">Duration in weeks</label><br>
                        <input id="course-duration" name="duration_weeks" type="number" required min="1" max="52"
                            step="1" value="<?= htmlspecialchars($formDuration) ?>">
                    </p>
                    <button class="btn btn-primary" type="submit">Save Course</button>
                </form>
            </section>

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
    </div>

<?php include 'footer.php'; ?>
