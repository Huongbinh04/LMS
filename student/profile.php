<?php
include('../include/connect.inc.php');
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: login.php');
    exit;
}
$user_id = $_SESSION['user_id'];
$error = '';
$success = '';
// Lấy thông tin hồ sơ hiện tại
$stmt = $conn->prepare('SELECT full_name, email FROM users WHERE user_id=?');
$stmt->bind_param('i', $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    if ($full_name === '' || $email === '') {
        $error = 'Please enter all required information.';
    } else {
        $stmt = $conn->prepare('UPDATE users SET full_name=?, email=? WHERE user_id=?');
        $stmt->bind_param('ssi', $full_name, $email, $user_id);
        if ($stmt->execute()) {
            $success = 'Profile updated successfully!';
            $_SESSION['fullname'] = $full_name;
        } else {
            $error = 'Error updating profile.';
        }
        $stmt->close();
        // Refresh user info
        $stmt = $conn->prepare('SELECT full_name, email FROM users WHERE user_id=?');
        $stmt->bind_param('i', $user_id);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Edit Profile - LMS Student</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container py-4">
    <h2 class="fw-bold mb-4">Edit Profile</h2>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlentities($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlentities($success) ?></div>
    <?php endif; ?>
    <form method="post">
        <div class="mb-3">
            <label for="full_name" class="form-label">Full Name</label>
            <input type="text" id="full_name" name="full_name" class="form-control" value="<?= htmlentities($user['full_name'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" class="form-control" value="<?= htmlentities($user['email'] ?? '') ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Save Changes</button>
        <a href="student_dashboard.php" class="btn btn-secondary ms-2">Back to Dashboard</a>
    </form>
</div>
</body>
</html>
