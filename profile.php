<?php
session_start();
include('include/connect.inc.php');
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: login.php');
    exit;
}
$user_id = $_SESSION['user_id'];
// Lấy thông tin sinh viên
$stmt = $conn->prepare('SELECT full_name, email FROM users WHERE user_id=?');
$stmt->bind_param('i', $user_id);
$stmt->execute();
$stmt->bind_result($full_name, $email);
$stmt->fetch();
$stmt->close();
// Xử lý cập nhật thông tin
$success = false;
$pw_success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Đổi thông tin cá nhân
    $new_full_name = trim($_POST['full_name']);
    $new_email = trim($_POST['email']);
    $update = $conn->prepare('UPDATE users SET full_name=?, email=? WHERE user_id=?');
    $update->bind_param('ssi', $new_full_name, $new_email, $user_id);
    $update->execute();
    $update->close();
    $_SESSION['fullname'] = $new_full_name;
    $full_name = $new_full_name;
    $email = $new_email;
    $success = true;
    // Đổi mật khẩu
    if (!empty($_POST['new_password'])) {
        $new_password = trim($_POST['new_password']);
        $update_pw = $conn->prepare('UPDATE users SET password=? WHERE user_id=?');
        $update_pw->bind_param('si', $new_password, $user_id);
        $update_pw->execute();
        $update_pw->close();
        $pw_success = true;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Edit profile information</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>
<div class="container mt-5" style="max-width:500px;">
    <h2 class="mb-4"><i class="fa fa-user"></i> Personal Information</h2>
    <?php if ($success): ?>
        <div class="alert alert-success">Information updated successfully!</div>
    <?php endif; ?>
    <form method="post">
        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="full_name" class="form-control" value="<?= htmlentities($full_name) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlentities($email) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">New Password</label>
            <input type="password" name="new_password" class="form-control" placeholder="Enter new password if you want to change">
            <?php if ($pw_success): ?><div class="text-success">Password changed successfully!</div><?php endif; ?>
        </div>
        <button type="submit" class="btn btn-primary fw-bold"><i class="fa fa-save"></i> Save Changes</button>
        <a href="student_dashboard.php" class="btn btn-link">Go Back</a>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
