<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: resources.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT ResourceID, Title, ResourceType, ResourceURL, CourseID, ThumbnailFile
     FROM wp2_Resource WHERE ResourceID = :id'
);
$stmt->execute(['id' => $id]);
$resource = $stmt->fetch();
if (!$resource) {
    exit('Record not found.');
}

$errors = [];
$title = $resource['Title'];
$resourceType = $resource['ResourceType'];
$resourceUrl = $resource['ResourceURL'];
$courseId = (int) $resource['CourseID'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $resourceType = trim($_POST['resource_type'] ?? '');
    $resourceUrl = trim($_POST['resource_url'] ?? '');
    $courseId = filter_var(
        $_POST['course_id'] ?? '',
        FILTER_VALIDATE_INT
    );

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required and must fit the title column.';
    }

    if ($resourceType === '' || mb_strlen($resourceType) > 30) {
        $errors[] = 'Resource type is required and must fit the resource type column.';
    }

    if ($resourceUrl === '' || mb_strlen($resourceUrl) > 255 || filter_var($resourceUrl, FILTER_VALIDATE_URL) === false) {
        $errors[] = 'Please enter a valid resource URL (starting with http:// or https://).';
    }

    if ($courseId === false || $courseId < 1) {
        $errors[] = 'Please choose a valid course.';
    } else {
        $check = $pdo->prepare(
            'SELECT COUNT(*) FROM wp2_Course WHERE CourseID = :id'
        );
        $check->execute(['id' => $courseId]);
        if (!$check->fetchColumn()) {
            $errors[] = 'Please choose an existing course.';
        }
    }

    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $thumbnailFile = null;
    $uploadedPath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    // 1. Validate only. Nothing is saved yet.
    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            if (class_exists('finfo')) {
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file($file['tmp_name']); // the real type
            } else {
                $imageInfo = @getimagesize($file['tmp_name']);
                $mime = $imageInfo['mime'] ?? null; // fallback when fileinfo is disabled locally
            }
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    // 2. Move the file only when every check has passed.
    if (!$errors && $mime !== null) {
        $thumbnailFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $uploadedPath = __DIR__ . '/uploads/' . $thumbnailFile;
        if (!move_uploaded_file($file['tmp_name'], $uploadedPath)) {
            $errors[] = 'The image could not be saved.';
            $thumbnailFile = null;
            $uploadedPath = null;
        }
    }

    // 3. Save to the database.
    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE wp2_Resource
                 SET Title = :title,
                     ResourceType = :resource_type,
                     ResourceURL = :resource_url,
                     CourseID = :course,
                     ThumbnailFile = COALESCE(:thumbnail, ThumbnailFile)
                 WHERE ResourceID = :id'
            );
            $stmt->execute([
                'title' => $title,
                'resource_type' => $resourceType,
                'resource_url' => $resourceUrl,
                'course' => $courseId,
                'thumbnail' => $thumbnailFile, // NULL = keep the current image
                'id' => $id,
            ]);

            // The update worked: now remove the old image, if a new one was saved.
            if ($thumbnailFile !== null && !empty($resource['ThumbnailFile'])) {
                $oldPath = __DIR__ . '/uploads/'
                    . basename($resource['ThumbnailFile']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: resources.php');
            exit;
        } catch (PDOException $e) {
            if ($uploadedPath !== null && is_file($uploadedPath)) {
                unlink($uploadedPath); // remove the unused new upload
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

// The courses for the dropdown
$courses = $pdo->query(
    'SELECT CourseID, Title AS CourseName FROM wp2_Course
     ORDER BY Title'
)->fetchAll();

$pageTitle = 'Edit Resource - SoloLearn';
include 'header.php';
?>

<div class="platform-layout platform-layout-full">
    <main class="main-content">
        <section class="content-section">
            <div class="section-header">
                <h2>Edit Resource</h2>
            </div>

            <?php if ($errors): ?>
                <ul class="errors">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <form method="post" action="edit.php?id=<?= (int) $id ?>" enctype="multipart/form-data" class="resource-form">
                <p>
                    <label for="title">Title</label>
                    <input type="text" id="title" name="title"
                        value="<?= htmlspecialchars($title) ?>">
                </p>

                <p>
                    <label for="resource_type">Resource type</label>
                    <input type="text" id="resource_type" name="resource_type"
                        value="<?= htmlspecialchars($resourceType) ?>">
                </p>

                <p>
                    <label for="resource_url">Resource URL</label>
                    <input type="text" id="resource_url" name="resource_url"
                        placeholder="https://example.com"
                        value="<?= htmlspecialchars($resourceUrl) ?>">
                </p>

                <p>
                    <label for="course_id">Course</label>
                    <select id="course_id" name="course_id">
                        <option value="">-- Choose a course --</option>
                        <?php foreach ($courses as $c): ?>
                            <option value="<?= (int) $c['CourseID'] ?>"
                                <?= (int) $c['CourseID'] === $courseId ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['CourseName']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </p>

                <p>
                    <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
                    <input type="file" id="file" name="file"
                        accept="image/jpeg,image/png,image/webp">
                </p>

                <?php if (!empty($resource['ThumbnailFile'])): ?>
                    <p>
                        Current image:
                        <img src="uploads/<?= rawurlencode($resource['ThumbnailFile']) ?>"
                            alt="<?= htmlspecialchars($resource['Title']) ?>" class="resource-preview">
                    </p>
                <?php endif; ?>

                <button type="submit" class="btn btn-primary">Save changes</button>
                <a href="resources.php" class="btn btn-outline-dark">Cancel</a>
            </form>
        </section>
    </main>
</div>

<?php include 'footer.php'; ?>
