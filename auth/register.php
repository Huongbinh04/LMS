<?php
// Xử lý đăng ký tài khoản mới
include('../include/connect.inc.php');

$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role = trim($_POST['role'] ?? 'student');

    // Kiểm tra bỏ trống
    if ($username === '' || $password === '' || $email === '') {
        $error = 'Please enter all information!';
    } else {
        // Kiểm tra trùng username
        $stmt = $conn->prepare('SELECT username FROM users WHERE username = ? LIMIT 1');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->fetch_assoc()) {
            $error = 'Username already exists!';
        } else {
            // Thêm tài khoản mới
            $stmt = $conn->prepare('INSERT INTO users (username, password, email, role) VALUES (?, ?, ?, ?)');
            $stmt->bind_param('ssss', $username, $password, $email, $role);
            if ($stmt->execute()) {
                header('Location: login.php');
                exit;
            } else {
                $error = 'Registration failed!';
            }
        }
    }
}
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Register for LMS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/login.css">
</head>
<body>
    <div class="card shadow mx-auto" style="max-width: 400px; margin-top: 40px;">
        <div class="card-body">
            <div class="text-center mb-3">
                <i class="fa-solid fa-graduation-cap fa-2x"></i>
            </div>
            <h2 class="text-center mb-4">Register for LMS</h2>
            <?php if ($error): ?>
                <div class="alert alert-danger text-center py-1 mb-3"><?= htmlentities($error) ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success text-center py-1 mb-3"><?= htmlentities($success) ?></div>
            <?php endif; ?>
            <form method="post" autocomplete="off">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" id="username" name="username" class="form-control" placeholder="Username" value="<?= htmlentities($_POST['username'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Password">
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="Email" value="<?= htmlentities($_POST['email'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label for="role" class="form-label">Role</label>
                    <select name="role" id="role" class="form-select">
                        <option value="student" <?= (($_POST['role'] ?? '') === 'student') ? 'selected' : '' ?>>Student</option>
                        <option value="instructor" <?= (($_POST['role'] ?? '') === 'instructor') ? 'selected' : '' ?>>Instructor</option>
                    </select>
                </div>
                <div class="d-grid mb-2">
                    <button type="submit" class="btn btn-primary">Register</button>
                </div>
            </form>
            <div class="mt-3 text-center">
                <a href="login.php"><i class="fa fa-sign-in-alt me-1"></i>Back to login</a>
            </div>
        </div>
    </div>
</body>
</html>
