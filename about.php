<?php
session_start();
include "includes/header.php";
include "includes/navbar.php";
?>

<section class="py-5" style="background:linear-gradient(135deg,#f8fafc,#ecfeff); min-height:100vh;">
    <div class="container">

        <div class="text-center mb-5">
            <h1 class="fw-bold">About Islamic Learning & Dawah Portal</h1>
            <p class="text-muted">
                A modern web-based platform for Islamic education, Qur’an learning, Dawah teamwork, rewards and certificates.
            </p>
        </div>

        <div class="row g-4 align-items-center mb-5">
            <div class="col-lg-6">
                <div class="dashboard-card h-100">
                    <h3 class="fw-bold">Our Mission</h3>
                    <p class="text-muted">
                        Our mission is to provide authentic Islamic learning through a digital platform that connects students,
                        professionals and communities with Qur’an, Islamic courses and practical Dawah activities.
                    </p>

                    <h3 class="fw-bold mt-4">Our Vision</h3>
                    <p class="text-muted">
                        To build a digital Islamic learning ecosystem where users can learn, practice, discuss, earn rewards,
                        receive certificates and actively participate in Dawah activities.
                    </p>
                </div>
            </div>

            <div class="col-lg-6">
                <img src="assets/images/auth-hero.png" class="img-fluid rounded-4 shadow" alt="Islamic Learning">
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="dashboard-card h-100">
                    <h4>📖 Qur’an Learning</h4>
                    <p class="text-muted">Read Qur’an with translation, tafseer and recitation support.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="dashboard-card h-100">
                    <h4>🎓 Islamic Courses</h4>
                    <p class="text-muted">Structured courses on Qur’an, Hadith, Seerah and Dawah skills.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="dashboard-card h-100">
                    <h4>🤝 Dawah Network</h4>
                    <p class="text-muted">Create or join local Dawah teams and submit activity reports.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="dashboard-card h-100">
                    <h4>📝 Quizzes</h4>
                    <p class="text-muted">Attempt quizzes and track learning performance.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="dashboard-card h-100">
                    <h4>🏆 Rewards</h4>
                    <p class="text-muted">Earn points and badges for course completion and Dawah activities.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="dashboard-card h-100">
                    <h4>📜 Certificates</h4>
                    <p class="text-muted">Receive certificates after successfully completing quizzes and courses.</p>
                </div>
            </div>
        </div>

        <div class="dashboard-card text-center">
    <h3 class="fw-bold mb-3">Why Choose Our Platform?</h3>

    <p class="text-muted">
        Islamic Learning & Dawah Portal combines Islamic education, community engagement,
        quizzes, certificates, rewards, and Dawah networking into a single modern platform.
        Users can learn authentic Islamic knowledge, participate in discussions, join local
        Dawah teams, track progress, and receive recognition for their achievements.
    </p>

    <div class="row mt-4">
        <div class="col-md-3">
            <h2 class="fw-bold text-success">100%</h2>
            <p class="text-muted">Islamic Learning</p>
        </div>

        <div class="col-md-3">
            <h2 class="fw-bold text-success">24/7</h2>
            <p class="text-muted">Online Access</p>
        </div>

        <div class="col-md-3">
            <h2 class="fw-bold text-success">∞</h2>
            <p class="text-muted">Learning Opportunities</p>
        </div>

        <div class="col-md-3">
            <h2 class="fw-bold text-success">🏆</h2>
            <p class="text-muted">Rewards & Certificates</p>
        </div>
    </div>
</div>

    </div>
</section>

<?php include "includes/footer.php"; ?>