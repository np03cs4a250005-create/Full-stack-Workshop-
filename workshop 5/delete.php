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
    'SELECT ResourceID, Title, ThumbnailFile FROM wp2_Resource
     WHERE ResourceID = :id'
);
$stmt->execute(['id' => $id]);
$resource = $stmt->fetch();
if (!$resource) {
    exit('Record not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare(
            'DELETE FROM wp2_Resource WHERE ResourceID = :id'
        );
        $del->execute(['id' => $id]);

        if (!empty($resource['ThumbnailFile'])) {
            $path = __DIR__ . '/uploads/'
                . basename($resource['ThumbnailFile']);
            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: resources.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted. It may still be in use.';
    }
}

$pageTitle = 'Delete Resource - SoloLearn';
include 'header.php';
?>

<div class="platform-layout platform-layout-full">
    <main class="main-content">
        <section class="content-section">
            <div class="section-header">
                <h2>Delete Resource</h2>
            </div>

            <?php if ($error): ?>
                <p class="error"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <p>Are you sure you want to delete
                <strong><?= htmlspecialchars($resource['Title']) ?></strong>?</p>

            <form method="post" action="delete.php?id=<?= (int) $id ?>">
                <button type="submit" class="btn btn-primary">Yes, delete</button>
                <a href="resources.php" class="btn btn-outline-dark">Cancel</a>
            </form>
        </section>
    </main>
</div>

<?php include 'footer.php'; ?>
