<?php
session_start();
include('../include/connect.inc.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username_or_email = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    if ($username_or_email === '' || $password === '') {
        $error = 'Please enter all information!';
    } else {
        $stmt = $conn->prepare('SELECT user_id, username, email, password, role, full_name FROM users WHERE username = ? OR email = ? LIMIT 1');
        $stmt->bind_param('ss', $username_or_email, $username_or_email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            if ($password === $row['password']) {
                $_SESSION['username'] = $row['username'];
                $_SESSION['role'] = $row['role'];
                $_SESSION['user_id'] = $row['user_id'];
                // Redirect by role
                if ($row['role'] === 'admin') {
                    header('Location: ../admin/admin_dashboard.php');
                    exit;
                } elseif ($row['role'] === 'instructor') {
                    header('Location: ../instructor/instructor_dashboard.php');
                    exit;
                } elseif ($row['role'] === 'user') {
                    header('Location: ../index.php');
                    exit;
                } else {
                    header('Location: ../student/student_dashboard.php');
                    exit;
                }
            } else {
                $error = 'Incorrect password!';
            }
        } else {
            $error = 'Account does not exist!';
        }
    }
}
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Login to LMS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/login.css">
</head>
<body>
    <div class="login-card shadow">
        <div class="text-center">
            <i class="fa-solid fa-graduation-cap"></i>
        </div>
        <div class="card-body p-0">
            <h2 class="text-center mb-4">Login to LMS</h2>
            <?php if ($error): ?>
                <div class="alert alert-danger text-center py-1 mb-3"><?= htmlentities($error) ?></div>
            <?php endif; ?>
            <form method="post" autocomplete="off">
                <div class="mb-3">
                    <label for="username" class="form-label">Username or Email</label>
                    <input type="text" id="username" name="username" class="form-control" placeholder="Enter username or email" value="<?= htmlentities($_POST['username'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Enter password">
                </div>
                <div class="d-grid mb-2">
                    <button type="submit" class="btn btn-primary">Login to LMS</button>
                </div>
            </form>
            <div class="mt-3 text-center">
                <a href="register.php"><i class="fa fa-user-plus me-1"></i>Register a new account</a>
            </div>
        </div>
    </div>
</body>
</html>
