<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}
include('../include/connect.inc.php');
$id = intval($_GET['id'] ?? 0);
$err = '';
if ($id <= 0) {
    header('Location: admin_teachers.php');
    exit;
}
// Lấy thông tin giảng viên
$stmt = $conn->prepare('SELECT full_name, email, username FROM users WHERE user_id = ? AND role = "instructor"');
$stmt->bind_param('i', $id);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows === 0) {
    $stmt->close();
    header('Location: admin_teachers.php');
    exit;
}
// Đổi tên biến cho nhất quán với form
$stmt->bind_result($full_name, $email, $username);
$stmt->fetch();
$stmt->close();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_full_name = trim($_POST['full_name'] ?? '');
    $new_email = trim($_POST['email'] ?? '');
    $new_username = trim($_POST['username'] ?? '');
    if (!$new_full_name || !$new_email || !$new_username) {
        $err = 'Please enter all information!';
    } else {
        $stmt = $conn->prepare('UPDATE users SET full_name = ?, email = ?, username = ? WHERE user_id = ? AND role = "instructor"');
        $stmt->bind_param('sssi', $new_full_name, $new_email, $new_username, $id);
        if ($stmt->execute()) {
            header('Location: admin_teachers.php');
            exit;
        } else {
            $err = 'System error!';
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Edit Instructor - LMS Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container py-4">
    <h2 class="mb-4">Edit Instructor</h2>
    <a href="admin_teachers.php" class="btn btn-secondary mb-3"><i class="bi bi-arrow-left"></i> Back</a>
    <?php if ($err): ?><div class="alert alert-danger"><?= $err ?></div><?php endif; ?>
    <form method="post" class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Full Name</label>
            <input type="text" name="full_name" class="form-control" required value="<?= htmlentities($_POST['full_name'] ?? $full_name) ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required value="<?= htmlentities($_POST['email'] ?? $email) ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label">User name</label>
            <input type="text" name="username" class="form-control" required value="<?= htmlentities($_POST['username'] ?? $username) ?>">
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-primary">Update</button>
        </div>
    </form>
</div>
</body>
</html>
