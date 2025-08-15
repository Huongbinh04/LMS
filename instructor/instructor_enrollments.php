<?php
session_start();
include('../include/connect.inc.php');
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'instructor') {
    header('Location: login.php');
    exit;
}
$instructor_id = $_SESSION['user_id'];
// Lấy danh sách đăng ký chờ duyệt
$stmt = $conn->prepare('SELECT e.*, u.full_name, c.title FROM enrollments e JOIN users u ON e.student_id = u.user_id JOIN courses c ON e.course_id = c.course_id WHERE c.instructor_id=? AND e.status="pending"');
$stmt->bind_param('i', $instructor_id);
$stmt->execute();
$enrollments = $stmt->get_result();
$stmt->close();
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Approve registrations</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container py-4">
    <h2 class="mb-4">Approve Student Registrations</h2>
    <a href="instructor_dashboard.php" class="btn btn-secondary mb-3">Back to Dashboard</a>
    <table class="table table-bordered">
        <thead><tr><th>Student</th><th>Course</th><th>Registration Time</th><th>Action</th></tr></thead>
        <tbody>
        <?php while ($row = $enrollments->fetch_assoc()): ?>
        <tr>
            <td><?= htmlentities($row['full_name']) ?></td>
            <td><?= htmlentities($row['title']) ?></td>
            <td><?= htmlentities($row['created_at'] ?? $row['reg_time'] ?? '') ?></td>
            <td>
                <form method="post" action="instructor_approve_enrollment.php" class="d-inline">
                    <input type="hidden" name="enrollment_id" value="<?= $row['enrollment_id'] ?>">
                    <button type="submit" name="action" value="approve" class="btn btn-sm btn-success">Approve</button>
                    <button type="submit" name="action" value="reject" class="btn btn-sm btn-danger">Reject</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
