        <aside class="sidebar">

            <div class="side-card profile-card">
                <img src="images/profile.jpg" alt="Photo of Student Shuranjan Neupane" class="profile-img-lg">
                <h3>Shuranjan Neupane</h3>
                <p class="student-id">Student ID: HCK-2026-045</p>
                <p class="student-course">BSc (Hons) Computer Science</p>

                <div class="profile-stats">
                    <div class="stat-cell">
                        <strong><?= count($featuredCourses) ?></strong>
                        <span>Modules</span>
                    </div>
                    <div class="stat-cell">
                        <strong>Week 2</strong>
                        <span>Current Lab</span>
                    </div>
                </div>
            </div>

            <div class="side-card" id="announcements">
                <h3>Announcements</h3>
                <ul class="announcement-list">
                    <?php foreach (array_slice($announcements, 0, 2) as $item): ?>
                        <li>
                            <span class="announcement-date"><?= $item["date"] ?></span>
                            <p><strong><?= $item["title"] ?>:</strong> <?= $item["text"] ?></p>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="side-card">
                <span class="badge">In Progress</span>
                <h3 style="margin-top: 0.4rem; margin-bottom: 0.2rem;">Full Stack Web Development</h3>
                <p class="subtext">Week 2 &bull; PHP Arrays &amp; Functions</p>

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
