<?php
session_start();
if (!isset($_SESSION['username']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}
include('../include/connect.inc.php');
// Xử lý xóa giảng viên
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM users WHERE user_id = $id AND role = 'instructor'");
    header('Location: admin_teachers.php');
    exit;
}
// Lấy danh sách giảng viên
$teachers = $conn->query("SELECT * FROM users WHERE role = 'instructor' ORDER BY user_id DESC");
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Instructor Management - LMS Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body>
<div class="container py-4">
    <h2 class="mb-4">Instructor Management</h2>
    <a href="admin_dashboard.php" class="btn btn-secondary mb-3"><i class="bi bi-arrow-left"></i> Back to Dashboard</a>
    <a href="admin_add_instructor.php" class="btn btn-primary mb-3 float-end"><i class="bi bi-person-plus"></i> Add Instructor</a>
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Username</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $teachers->fetch_assoc()): ?>
            <tr>
                <td><?= $row['user_id'] ?></td>
                <td><?= isset($row['full_name']) ? htmlentities($row['full_name']) : '' ?></td>
                <td><?= htmlentities($row['email']) ?></td>
                <td><?= htmlentities($row['username']) ?></td>
                <td><?= htmlentities($row['created_at']) ?></td>
                <td>
                    <a href="admin_edit_instructor.php?id=<?= $row['user_id'] ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i> Edit</a>
                    <a href="admin_teachers.php?delete=<?= $row['user_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this instructor?');"><i class="bi bi-trash"></i> Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
