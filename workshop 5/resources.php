<?php
require 'session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$search = trim($_GET['q'] ?? '');
$courseId = filter_var(
    $_GET['course'] ?? '',
    FILTER_VALIDATE_INT
);
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];
if ($search !== '') {
    $where[] = 'r.Title LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($courseId !== false && $courseId > 0) {
    $where[] = 'r.CourseID = :course';
    $params['course'] = $courseId;
}

// $where holds only fixed SQL text; every user value is bound below.
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM wp2_Resource r
    INNER JOIN wp2_Course c ON r.CourseID = c.CourseID';

// Count with the SAME FROM, JOIN and WHERE.
$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));

// Fix an out-of-range page before working out the offset.
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT r.ResourceID, r.Title, r.ResourceType, r.ResourceURL,
    c.Title AS CourseName, r.ThumbnailFile'
    . $fromSql . $whereSql
    . ' ORDER BY r.ResourceID DESC'
    . ' LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$resources = $stmt->fetchAll();

// The courses for the filter dropdown
$courses = $pdo->query(
    'SELECT CourseID, Title AS CourseName FROM wp2_Course
     ORDER BY Title'
)->fetchAll();

$pageTitle = 'Resources - SoloLearn';
include 'header.php';
?>

    <div class="platform-layout platform-layout-full">

        <main class="main-content">

            <section class="content-section" id="resources">
                <div class="section-header">
                    <h2>Study Materials &amp; External Documentation</h2>
                    <p>Curated learning materials, cheatsheets, and official documentation links</p>
                </div>

                <form method="get" action="resources.php" class="search-form">
                    <input type="search" name="q" placeholder="Search resources"
                        value="<?= htmlspecialchars($search) ?>">

                    <select name="course">
                        <option value="">All courses</option>
                        <?php foreach ($courses as $c): ?>
                            <option value="<?= (int) $c['CourseID'] ?>"
                                <?= (int) $c['CourseID'] === $courseId ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['CourseName']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <button type="submit" class="btn btn-primary">Search</button>
                    <a href="resources.php" class="btn btn-outline-dark">Reset</a>
                    <a href="add.php" class="btn btn-primary">Add resource</a>
                </form>

                <section class="resource-grid">
                    <?php if (!$resources): ?>
                        <p>No records found.</p>
                    <?php endif; ?>
                    <?php foreach ($resources as $row): ?>
                        <article class="card">
                            <?php if (!empty($row['ThumbnailFile'])): ?>
                                <img
                                    src="uploads/<?= rawurlencode($row['ThumbnailFile']) ?>"
                                    alt="<?= htmlspecialchars($row['Title']) ?>"
                                    class="resource-image"
                                >
                            <?php else: ?>
                                <img src="images/fullstack.svg" alt="" class="resource-image">
                            <?php endif; ?>
                            <h3><?= htmlspecialchars($row['Title']) ?></h3>
                            <p class="subtext">
                                <?= htmlspecialchars($row['ResourceType'] ?? '') ?> &bull;
                                <?= htmlspecialchars($row['CourseName']) ?>
                            </p>
                            <p>
                                <a href="<?= htmlspecialchars($row['ResourceURL']) ?>" target="_blank" rel="noopener">
                                    Open resource
                                </a>
                            </p>
                            <p class="card-actions">
                                <a href="edit.php?id=<?= (int) $row['ResourceID'] ?>">Edit</a>
                                <a href="delete.php?id=<?= (int) $row['ResourceID'] ?>">Delete</a>
                            </p>
                        </article>
                    <?php endforeach; ?>
                </section>

                <nav class="pagination" aria-label="Resource pages">
                    <?php
                    // Keep the search and filter values in every page link.
                    for ($i = 1; $i <= $totalPages; $i++) {
                        $linkParams = ['page' => $i];
                        if ($search !== '') {
                            $linkParams['q'] = $search;
                        }
                        if ($courseId !== false && $courseId > 0) {
                            $linkParams['course'] = $courseId;
                        }
                        $url = 'resources.php?' . http_build_query($linkParams);
                        $activeClass = $i === $page ? ' class="active"' : '';
                        echo '<a href="' . htmlspecialchars($url) . '"' . $activeClass . '>' . $i . '</a> ';
                    }
                    ?>
                </nav>
            </section>

            <section class="content-section">
                <div class="section-header">
                    <h2>Recommended Study Steps</h2>
                    <p>Checklist for building and deploying your Full Stack workshop project</p>
                </div>
                <div class="resource-card">
                    <ol class="study-steps">
                        <li>Review lecture slides on semantic tags and accessibility.</li>
                        <li>Implement Flexbox navigation and responsive card layouts.</li>
                        <li>Apply CSS Grid for multi-column page arrangements.</li>
                        <li>Fetch course materials and announcements from the database using PDO.</li>
                    </ol>
                </div>
            </section>

        </main>

    </div>

<?php include 'footer.php'; ?>
