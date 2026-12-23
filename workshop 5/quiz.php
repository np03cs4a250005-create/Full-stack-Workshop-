<?php
require 'session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$pageTitle = "Daily Quiz - SoloLearn";
include 'header.php';
?>

    <div class="platform-layout platform-layout-full">

        <main class="main-content">

            <section class="content-section" id="quiz">
                <div class="section-header">
                    <h2>Daily Interactive Quiz</h2>
                    <p>Test your knowledge with instant feedback powered purely by CSS</p>
                </div>

                <div class="quiz-card">
                    <p class="quiz-question">
                        <strong>Question:</strong> Which HTML5 semantic element represents a thematic, self-contained
                        grouping of content such as a blog post or course module?
                    </p>

                    <form class="quiz-form" onsubmit="return false;">
                        <input type="radio" id="q_a" name="quiz_opt" class="quiz-radio">
                        <label for="q_a" class="quiz-label wrong">A) &lt;div&gt;</label>

                        <input type="radio" id="q_b" name="quiz_opt" class="quiz-radio">
                        <label for="q_b" class="quiz-label correct">B) &lt;article&gt;</label>

                        <input type="radio" id="q_c" name="quiz_opt" class="quiz-radio">
                        <label for="q_c" class="quiz-label wrong">C) &lt;aside&gt;</label>

                        <input type="radio" id="q_d" name="quiz_opt" class="quiz-radio">
                        <label for="q_d" class="quiz-label wrong">D) &lt;footer&gt;</label>

                        <div class="feedback correct-alert">
                            <strong>Correct!</strong> The <code>&lt;article&gt;</code> element specifies
                            independent, self-contained content that can be distributed separately.
                        </div>
                        <div class="feedback wrong-alert">
                            <strong>Incorrect.</strong> Hint: Look for the tag meant for self-contained,
                            syndicate-ready posts or cards.
                        </div>
                    </form>
                    <p class="quiz-hint"><em>Click Option B to test the instant CSS pseudo-class selection!</em></p>
                </div>
            </section>

        </main>

    </div>

<?php include 'footer.php'; ?>
