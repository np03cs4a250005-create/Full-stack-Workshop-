<?php
require_once 'functions.php';
require_once 'data.php';

$pageTitle = "Announcements - SoloLearn";
include 'header.php';
?>

    <div class="platform-layout">

        <main class="main-content">

            <section class="content-section" id="announcements-list">
                <div class="section-header">
                    <h2>Academic Announcements</h2>
                    <p>Latest updates, submission deadlines, and lab notices</p>
                </div>

                <div class="resource-card">
                    <ul class="announcement-list">
                        <?php foreach ($announcements as $item): ?>
                            <li>
                                <span class="announcement-date"><?= $item["date"] ?></span>
                                <p><strong><?= $item["title"] ?>:</strong> <?= $item["text"] ?></p>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </section>

        </main>

        <?php include 'sidebar.php'; ?>

    </div>

<?php include 'footer.php'; ?>
