<?php
require_once "includes/db.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$userCount = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
$courseCount = $conn->query("SELECT COUNT(*) FROM courses")->fetchColumn();
$certificateCount = $conn->query("SELECT COUNT(*) FROM certificates")->fetchColumn();
$teamCount = $conn->query("SELECT COUNT(*) FROM dawah_teams")->fetchColumn();

$featuredStmt = $conn->query("SELECT * FROM courses ORDER BY id DESC LIMIT 3");
$featuredCourses = $featuredStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include "includes/header.php"; ?>
<?php include "includes/navbar.php"; ?>

<section class="home-hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="hero-badge">Islamic Learning & Dawah Portal</span>

                <h1 class="display-4 fw-bold mt-3">
                    Learn Islam. Practice Dawah. Inspire Communities.
                </h1>

                <p class="lead mt-3">
                    A modern web-based Islamic learning platform where users can study Qur’an,
                    enroll in courses, attempt quizzes, earn certificates, join Dawah teams,
                    and participate in meaningful discussions.
                </p>

                <div class="mt-4 d-flex flex-wrap gap-3">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <a href="user/dashboard.php" class="btn btn-main px-4">
                            Go to Dashboard
                        </a>
                    <?php else: ?>
                        <a href="user/register.php" class="btn btn-main px-4">
                            Get Started
                        </a>
                    <?php endif; ?>

                    <a href="about.php" class="btn btn-outline-dark rounded-pill px-4">
                        Learn More
                    </a>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="hero-image-wrap">
                    <img src="assets/images/auth-hero.png" class="img-fluid hero-image" alt="Islamic Learning">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 stats-section">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-3">
                <div class="stat-card">
                    <h2><?php echo $userCount; ?>+</h2>
                    <p>Registered Users</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stat-card">
                    <h2><?php echo $courseCount; ?>+</h2>
                    <p>Islamic Courses</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stat-card">
                    <h2><?php echo $certificateCount; ?>+</h2>
                    <p>Certificates</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stat-card">
                    <h2><?php echo $teamCount; ?>+</h2>
                    <p>Dawah Teams</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-badge">Featured Courses</span>
            <h2 class="fw-bold mt-2">Start Learning Today</h2>
            <p class="text-muted">Explore structured Islamic courses designed for modern learners.</p>
        </div>

        <div class="row g-4">
            <?php if(count($featuredCourses) > 0): ?>
                <?php foreach($featuredCourses as $course): ?>
                    <div class="col-md-4">
                        <div class="dashboard-card h-100 course-home-card">
                            <span class="badge bg-success mb-3">
                                <?php echo htmlspecialchars($course['category']); ?>
                            </span>

                            <h4 class="fw-bold">
                                <?php echo htmlspecialchars($course['title']); ?>
                            </h4>

                            <p class="text-muted">
                                <?php echo substr(htmlspecialchars($course['description']), 0, 130); ?>...
                            </p>

                            <?php if(isset($_SESSION['user_id'])): ?>
                                <a href="courses/course_detail.php?id=<?php echo $course['id']; ?>" class="btn btn-main">
                                    View Course
                                </a>
                            <?php else: ?>
                                <a href="user/register.php" class="btn btn-main">
                                    Register to Learn
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="dashboard-card text-center">
                        <h4>No courses available yet.</h4>
                        <p class="text-muted mb-0">Admin will add courses soon.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="py-5 features-section">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-badge">Platform Features</span>
            <h2 class="fw-bold mt-2">Everything in One Islamic Learning Portal</h2>
            <p class="text-muted">A complete ecosystem for learning, practice, community and motivation.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4"><div class="dashboard-card feature-card h-100"><h4>📖 Qur’an Learning</h4><p class="text-muted">Read Qur’an with translation, tafseer, and recitation support.</p></div></div>
            <div class="col-md-4"><div class="dashboard-card feature-card h-100"><h4>🎓 Islamic Courses</h4><p class="text-muted">Structured learning on Qur’an, Hadith, Seerah and Dawah skills.</p></div></div>
            <div class="col-md-4"><div class="dashboard-card feature-card h-100"><h4>📝 Quizzes</h4><p class="text-muted">Attempt quizzes and track your understanding through results.</p></div></div>
            <div class="col-md-4"><div class="dashboard-card feature-card h-100"><h4>📜 Certificates</h4><p class="text-muted">Receive certificates after successful course and quiz completion.</p></div></div>
            <div class="col-md-4"><div class="dashboard-card feature-card h-100"><h4>🤝 Dawah Teams</h4><p class="text-muted">Create or join local Dawah teams and submit activity reports.</p></div></div>
            <div class="col-md-4"><div class="dashboard-card feature-card h-100"><h4>🏆 Rewards</h4><p class="text-muted">Earn points and badges for learning and Dawah participation.</p></div></div>
        </div>
    </div>
</section>

<section class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-badge">Community Feedback</span>
            <h2 class="fw-bold mt-2">What Learners Say</h2>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="dashboard-card h-100">
                    <p class="text-muted">“This portal makes Islamic learning easy and organized for students.”</p>
                    <h6 class="fw-bold mb-0">University Student</h6>
                </div>
            </div>

            <div class="col-md-4">
                <div class="dashboard-card h-100">
                    <p class="text-muted">“The Dawah team feature connects learning with real community work.”</p>
                    <h6 class="fw-bold mb-0">Dawah Volunteer</h6>
                </div>
            </div>

            <div class="col-md-4">
                <div class="dashboard-card h-100">
                    <p class="text-muted">“Certificates, quizzes and rewards keep learners motivated.”</p>
                    <h6 class="fw-bold mb-0">Online Learner</h6>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 cta-section">
    <div class="container text-center">
        <h2 class="fw-bold text-white">Start Your Islamic Learning Journey Today</h2>
        <p class="text-white-50 mb-4">Join the platform and become part of a growing Islamic learning and Dawah community.</p>

        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="user/dashboard.php" class="btn btn-light text-success fw-bold rounded-pill px-4">
                Open Dashboard
            </a>
        <?php else: ?>
            <a href="user/register.php" class="btn btn-light text-success fw-bold rounded-pill px-4">
                Register Now
            </a>
        <?php endif; ?>
    </div>
</section>

<?php include "includes/footer.php"; ?>