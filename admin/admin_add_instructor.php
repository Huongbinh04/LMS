<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}
// testttttttttttttttt
include('../include/connect.inc.php');
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if (!$full_name || !$email || !$username || !$password) {
        $err = 'Please fill in all the information.!';
    } else {
        $check = $conn->prepare('SELECT user_id FROM users WHERE username = ? OR email = ?');
        $check->bind_param('ss', $username, $email);
        $check->execute();
        $check->store_result();
        if ($check->num_rows > 0) {
            $err = 'Username or email already exists.!';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare('INSERT INTO users (full_name, email, username, password, role, created_at) VALUES (?, ?, ?, ?, "instructor", NOW())');
            $stmt->bind_param('ssss', $full_name, $email, $username, $hash);
            if ($stmt->execute()) {
                header('Location: admin_teachers.php');
                exit;
            } else {
                $err = 'System error!';
            }
            $stmt->close();
        }
        $check->close();
    }
}
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Add Instructor - LMS Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container py-4">
    <h2 class="mb-4">Add Instructor</h2>
    <a href="admin_teachers.php" class="btn btn-secondary mb-3"><i class="bi bi-arrow-left"></i> Back</a>
    <?php if ($err): ?><div class="alert alert-danger"><?= $err ?></div><?php endif; ?>
    <form method="post" class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Full Name</label>
            <input type="text" name="full_name" class="form-control" required value="<?= htmlentities($_POST['full_name'] ?? '') ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required value="<?= htmlentities($_POST['email'] ?? '') ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required value="<?= htmlentities($_POST['username'] ?? '') ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-primary">Add Instructor</button>
        </div>
    </form>
</div>
</body>
</html>
