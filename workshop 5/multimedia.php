<?php
require 'session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$pageTitle = "Multimedia - SoloLearn";
include 'header.php';
?>

    <div class="platform-layout platform-layout-full">

        <main class="main-content">

            <section class="content-section" id="multimedia">
                <div class="section-header">
                    <h2>Multimedia Learning Resources</h2>
                    <p>Engage with video lectures, audio lectures, and architectural diagrams</p>
                </div>

                <div class="media-container">

                    <div class="media-box">
                        <h3>Video Lecture: HTML Full Course for Beginners</h3>
                        <p class="media-desc">Watch this full HTML tutorial covering semantic tags, page structure,
                            and building a website step by step.</p>
                        <div class="video-wrapper">
                            <iframe width="100%" height="315" src="https://www.youtube.com/embed/UB1O30fR-EE"
                                title="HTML Crash Course For Absolute Beginners"
                                style="border: 0; border-radius: 6px; display: block;"
                                referrerpolicy="strict-origin-when-cross-origin"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen></iframe>
                        </div>
                        <p class="media-desc" style="margin-top: 0.6rem; margin-bottom: 0;">
                            <a href="https://www.youtube.com/watch?v=UB1O30fR-EE" target="_blank" rel="noopener">Watch on YouTube</a>
                        </p>
                    </div>

                    <div class="media-box">
                        <h3>Audio Lecture: CS50 Introduction to Computer Science (Excerpt)</h3>
                        <p class="media-desc">Listen to a short excerpt from Professor David J. Malan's
                            introductory computer science lecture on problem solving and fundamentals.</p>
                        <div class="audio-wrapper">
                            <audio controls class="audio-player">
                                <source src="media/cs50-lecture-10min.mp3" type="audio/mpeg">
                                Your browser does not support the HTML5 audio element.
                            </audio>
                        </div>
                    </div>

                    <div class="media-box">
                        <h3>Visual Study Aid &amp; Diagram</h3>
                        <figure class="study-figure">
                            <img src="images/layout-diagram.svg" alt="Semantic HTML5 and CSS Grid/Flexbox layout diagram"
                                class="figure-image" style="max-height: 320px; object-fit: contain;">
                            <figcaption>
                                <strong>Figure 1.1:</strong> Semantic HTML5 structure and CSS Grid/Flexbox layout
                                architecture used in this platform.
                            </figcaption>
                        </figure>
                    </div>

                </div>
            </section>

        </main>

    </div>

<?php include 'footer.php'; ?>
