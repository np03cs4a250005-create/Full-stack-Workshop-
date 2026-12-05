<?php
require_once 'functions.php';
require_once 'data.php';

$pageTitle = "Resources - SoloLearn";
include 'header.php';
?>

    <div class="platform-layout">

        <main class="main-content">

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
                            <li><a href="https://www.php.net/manual/en/ref.array.php" target="_blank"
                                    rel="noopener">PHP Manual - Array Functions</a></li>
                        </ul>
                    </div>

                    <div class="resource-card">
                        <h3>Recommended Study Steps</h3>
                        <ol class="study-steps">
                            <li>Review lecture slides on semantic tags and accessibility.</li>
                            <li>Implement Flexbox navigation and responsive card layouts.</li>
                            <li>Apply CSS Grid for multi-column page arrangements.</li>
                            <li>Organize repeated content in PHP arrays and reusable functions.</li>
                        </ol>
                    </div>

                </div>
            </section>

        </main>

        <?php include 'sidebar.php'; ?>

    </div>

<?php include 'footer.php'; ?>
