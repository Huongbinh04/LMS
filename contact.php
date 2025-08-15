<?php
session_start();
$name = $email = $message = '';
$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');
    // Xử lý gửi liên hệ (ở đây chỉ hiển thị thông báo thành công)
    $success = true;
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Contact Us - Coursaty LMS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background: #f8f9fa; }
        .contact-card { max-width: 500px; margin: 48px auto; background: #fff; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.07); padding: 32px; }
        .contact-title { font-size: 1.6rem; font-weight: bold; color: #2563eb; margin-bottom: 18px; }
    </style>
</head>
<body>
<div class="container">
    <div class="contact-card">
        <div class="contact-title"><i class="fa fa-envelope"></i> Contact Us</div>
        <?php if ($success): ?>
            <div class="alert alert-success">Thanks for contacting us! We will reply soon.</div>
        <?php endif; ?>
        <form method="post">
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" value="<?= htmlentities($name) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlentities($email) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Message</label>
                <textarea name="message" class="form-control" rows="4" required><?= htmlentities($message) ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary fw-bold"><i class="fa fa-paper-plane"></i> Send Message</button>
            <?php
            $back_url = 'index.php';
            if (isset($_SESSION['role']) && $_SESSION['role'] === 'student') {
                $back_url = 'student_dashboard.php';
            } elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'instructor') {
                $back_url = 'instructor_dashboard.php';
            } elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
                $back_url = 'admin/admin_dashboard.php';
            }
            ?>
            <a href="<?= $back_url ?>" class="btn btn-link">Go back to homepage</a>
        </form>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
