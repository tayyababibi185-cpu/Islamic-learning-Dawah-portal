
<?php
require_once "includes/db.php";
session_start();

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $subject = trim($_POST['subject']);
    $msg = trim($_POST['message']);

    try {
        $stmt = $conn->prepare("
            INSERT INTO contact_messages (name, email, subject, message)
            VALUES (:name, :email, :subject, :message)
        ");

        $stmt->execute([
            'name' => $name,
            'email' => $email,
            'subject' => $subject,
            'message' => $msg
        ]);

        $message = "Your message has been sent successfully.";
        $message_type = "success";
    } catch (PDOException $e) {
        $message = "Something went wrong.";
        $message_type = "danger";
    }
}
?>

<?php include "includes/header.php"; ?>
<?php include "includes/navbar.php"; ?>

<section class="py-5" style="background:linear-gradient(135deg,#f8fafc,#ecfeff); min-height:100vh;">
    <div class="container">

        <div class="text-center mb-5">
            <h1 class="fw-bold">Contact Us</h1>
            <p class="text-muted">Have questions about Islamic courses, Dawah teams, or certificates? Send us a message.</p>
        </div>

        <div class="row g-4 align-items-stretch">

            <div class="col-lg-5">
                <div class="dashboard-card h-100">
                    <h3 class="fw-bold mb-3">Get in Touch</h3>

                    <p class="text-muted">
                        Islamic Learning & Dawah Portal helps learners connect with Islamic knowledge and practical Dawah activities.
                    </p>

                    <div class="mt-4">
                        <h5>📍 Location</h5>
                        <p class="text-muted">Kohsar University Murree</p>

                        <h5>📧 Email</h5>
                        <p class="text-muted">support@islamicportal.com</p>

                        <h5>🕌 Purpose</h5>
                        <p class="text-muted">Promoting Islamic learning and community-based Dawah through technology.</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="dashboard-card h-100">
                    <h3 class="fw-bold mb-3">Send Message</h3>

                    <?php if($message): ?>
                        <div class="alert alert-<?php echo $message_type; ?>">
                            <?php echo $message; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Your Name</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>

                            <div class="col-12 mb-3">
                                <label class="form-label">Subject</label>
                                <input type="text" name="subject" class="form-control" required>
                            </div>

                            <div class="col-12 mb-4">
                                <label class="form-label">Message</label>
                                <textarea name="message" rows="6" class="form-control" required></textarea>
                            </div>
                        </div>

                        <button class="btn btn-main w-100">
                            Send Message
                        </button>
                    </form>
                </div>
            </div>

        </div>

    </div>
</section>

<?php include "includes/footer.php"; ?>