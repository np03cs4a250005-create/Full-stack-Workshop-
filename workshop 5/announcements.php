<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$errors = [];
$formDate = '';
$formTitle = '';
$formMessage = '';
$formCourseId = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formDate = trim($_POST['announcement_date'] ?? '');
    $formTitle = trim($_POST['title'] ?? '');
    $formMessage = trim($_POST['message'] ?? '');
    $formCourseId = $_POST['course_id'] ?? '';

    // Date in YYYY-MM-DD format
    $date = DateTime::createFromFormat('Y-m-d', $formDate);
    $validDate = $date && $date->format('Y-m-d') === $formDate;
    if (!$validDate) {
        $errors[] = 'Enter a valid announcement date.';
    }

    if (mb_strlen($formTitle) < 3 || mb_strlen($formTitle) > 100) {
        $errors[] = 'Announcement title must be between 3 and 100 characters.';
    }

    if (mb_strlen($formMessage) < 5 || mb_strlen($formMessage) > 255) {
        $errors[] = 'Announcement text must be between 5 and 255 characters.';
    }

    $courseId = filter_var($formCourseId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($courseId === false) {
        $errors[] = 'Choose a valid course.';
    } else {
        $courseLookup = $pdo->prepare('SELECT COUNT(*) FROM wp2_Course WHERE CourseID = :course_id');
        $courseLookup->execute(['course_id' => $courseId]);
        if (!$courseLookup->fetchColumn()) {
            $errors[] = 'Choose a valid course.';
        }
    }

    if (!$errors) {
        $duplicateCheck = $pdo->prepare(
            'SELECT COUNT(*) FROM wp2_Announcement
             WHERE CourseID = :course_id AND AnnouncementDate = :announcement_date AND Title = :title'
        );
        $duplicateCheck->execute([
            'course_id' => $courseId,
            'announcement_date' => $formDate,
            'title' => $formTitle,
        ]);

        if ((int) $duplicateCheck->fetchColumn() > 0) {
            $errors[] = 'An announcement with this title already exists for that course and date.';
        } else {
            try {
                $insertAnnouncement = $pdo->prepare(
                    'INSERT INTO wp2_Announcement (CourseID, AnnouncementDate, Title, Message)
                     VALUES (:course_id, :announcement_date, :title, :message)'
                );
                $insertAnnouncement->execute([
                    'course_id' => $courseId,
                    'announcement_date' => $formDate,
                    'title' => $formTitle,
                    'message' => $formMessage,
                ]);

                header('Location: announcements.php?saved=1');
                exit;
            } catch (PDOException $e) {
                error_log($e->getMessage());
                $errors[] = 'The record could not be saved. Please try again.';
            }
        }
    }
}

$courses = $pdo->query('SELECT CourseID, Title FROM wp2_Course ORDER BY Title')->fetchAll();

$stmt = $pdo->prepare(
    'SELECT a.AnnouncementDate, a.Title, a.Message, c.Title AS CourseTitle
     FROM wp2_Announcement a
     INNER JOIN wp2_Course c ON c.CourseID = a.CourseID
     ORDER BY a.AnnouncementDate DESC, a.AnnouncementID DESC'
);
$stmt->execute();
$announcements = $stmt->fetchAll();

$pageTitle = 'Announcements - SoloLearn';
include 'header.php';
?>

    <div class="platform-layout platform-layout-full">
        <main class="main-content">
            <section class="content-section" id="add-announcement">
                <div class="section-header">
                    <h2>Add an Announcement</h2>
                    <p>Enter a date, course, title, and announcement text.</p>
                </div>

                <?php if (isset($_GET['saved'])): ?>
                    <p role="status">Announcement added successfully.</p>
                <?php endif; ?>

                <?php if ($errors): ?>
                    <ul class="errors">
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <form method="post" action="announcements.php" class="resource-card">
                    <p>
                        <label for="announcement-date">Date</label><br>
                        <input id="announcement-date" name="announcement_date" type="date" required
                            value="<?= htmlspecialchars($formDate) ?>">
                    </p>
                    <p>
                        <label for="announcement-course">Course</label><br>
                        <select id="announcement-course" name="course_id" required>
                            <option value="">Choose a course</option>
                            <?php foreach ($courses as $course): ?>
                                <option value="<?= (int) $course['CourseID'] ?>"<?= (string) $formCourseId === (string) $course['CourseID'] ? ' selected' : '' ?>>
                                    <?= htmlspecialchars($course['Title']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </p>
                    <p>
                        <label for="announcement-title">Title</label><br>
                        <input id="announcement-title" name="title" type="text" required minlength="3" maxlength="100"
                            value="<?= htmlspecialchars($formTitle) ?>">
                    </p>
                    <p>
                        <label for="announcement-message">Announcement text</label><br>
                        <textarea id="announcement-message" name="message" required minlength="5" maxlength="255"
                            rows="4"><?= htmlspecialchars($formMessage) ?></textarea>
                    </p>
                    <button class="btn btn-primary" type="submit">Save Announcement</button>
                </form>
            </section>

            <section class="content-section" id="announcements-list">
                <div class="section-header">
                    <h2>Academic Announcements</h2>
                    <p>Latest updates, submission deadlines, and lab notices</p>
                </div>
                <div class="resource-card">
                    <?php if (!$announcements): ?>
                        <p>No records found.</p>
                    <?php else: ?>
                        <ul class="announcement-list">
                            <?php foreach ($announcements as $item): ?>
                                <li>
                                    <span class="announcement-date">
                                        <?= htmlspecialchars(date('M d, Y', strtotime($item['AnnouncementDate']))) ?>
                                    </span>
                                    <p><strong><?= htmlspecialchars($item['Title']) ?>:</strong>
                                        <?= htmlspecialchars($item['Message']) ?></p>
                                    <p class="subtext"><?= htmlspecialchars($item['CourseTitle']) ?></p>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </section>
        </main>
    </div>

<?php include 'footer.php'; ?>
