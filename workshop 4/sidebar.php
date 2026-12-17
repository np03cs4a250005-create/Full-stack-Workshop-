<?php
require_once __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$courseCount = (int) $pdo->query('SELECT COUNT(*) FROM wp2_Course')->fetchColumn();
$sidebarStmt = $pdo->prepare(
    'SELECT a.AnnouncementDate, a.Title, a.Message
     FROM wp2_Announcement a
     ORDER BY a.AnnouncementDate DESC, a.AnnouncementID DESC
     LIMIT 2'
);
$sidebarStmt->execute();
$sidebarAnnouncements = $sidebarStmt->fetchAll();
?>

        <aside class="sidebar">

            <div class="side-card profile-card">
                <img src="images/profile.jpg" alt="Photo of Student Shuranjan Neupane" class="profile-img-lg">
                <h3>Shuranjan Neupane</h3>
                <p class="student-id">Student ID: HCK-2026-045</p>
                <p class="student-course">BSc (Hons) Computer Science</p>

                <div class="profile-stats">
                    <div class="stat-cell">
                        <strong><?= $courseCount ?></strong>
                        <span>Modules</span>
                    </div>
                    <div class="stat-cell">
                        <strong>Week 4</strong>
                        <span>Current Lab</span>
                    </div>
                </div>
            </div>

            <div class="side-card" id="announcements">
                <h3>Announcements</h3>
                <?php if (!$sidebarAnnouncements): ?>
                    <p class="subtext">No records found.</p>
                <?php else: ?>
                    <ul class="announcement-list">
                        <?php foreach ($sidebarAnnouncements as $item): ?>
                            <li>
                                <span class="announcement-date">
                                    <?= htmlspecialchars(date('M d, Y', strtotime($item['AnnouncementDate']))) ?>
                                </span>
                                <p><strong><?= htmlspecialchars($item['Title']) ?>:</strong>
                                    <?= htmlspecialchars($item['Message']) ?></p>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>

            <div class="side-card">
                <span class="badge">In Progress</span>
                <h3 style="margin-top: 0.4rem; margin-bottom: 0.2rem;">Full Stack Web Development</h3>
                <p class="subtext">Week 4 &bull; PHP PDO &amp; MySQL</p>

                <div class="progress-container">
                    <div class="progress-info">
                        <span>Course Progress</span>
                        <span class="progress-num">75%</span>
                    </div>
                    <div class="progress-track">
                        <div class="progress-bar" style="width: 75%;"></div>
                    </div>
                </div>
                <a href="quiz.php" class="btn btn-card">Resume Daily Quiz</a>
            </div>

        </aside>
