<?php
session_start();
include('../include/connect.inc.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    if ($username && $password) {
        $stmt = $conn->prepare('SELECT user_id, password FROM users WHERE username = ? AND role = "student" LIMIT 1');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            if (password_verify($password, $row['password'])) {
                $_SESSION['user_id'] = $row['user_id'];
                $_SESSION['role'] = 'student';
                header('Location: student_dashboard.php');
                exit;
            } else {
                $error = 'Incorrect password.';
            }
        } else {
            $error = 'Account does not exist.';
        }
        $stmt->close();
    } else {
        $error = 'Please enter all required information.';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Student Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body { background: #eef2ff; }
        .course-card { border-radius: 12px; overflow: hidden; }
        .course-title { font-size: 1.5rem; font-weight: 600; color: #2563eb; }
        .footer { background: #f8f9fa; padding: 10px 0; }
    </style>
</head>
<body>
    <div class="container py-5 d-flex align-items-center justify-content-center" style="min-height: 100vh;">
        <div class="row w-100 justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow course-card" style="border-radius: 18px;">
                    <div class="card-body p-4">
                        <h2 class="course-title mb-4 text-center" style="font-size:2rem;">Login</h2>
                        <?php if ($error): ?>
                            <div class="alert alert-danger text-center mb-3"><?= htmlentities($error) ?></div>
                        <?php endif; ?>
                        <form method="post">
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control form-control-lg" id="username" name="username" required autofocus>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control form-control-lg" id="password" name="password" required>
                            </div>
                            <button type="submit" class="btn btn-success w-100 py-2" style="font-size:1.15rem;">Login</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <footer class="footer text-center mt-5">
        <div class="container">
            <span>&copy; <?= date('Y') ?> LMS Student Portal</span>
        </div>
    </footer>
</body>
</html>
