<?php
session_start();
include('../include/connect.inc.php');
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'instructor') {
    header('Location: login.php');
    exit;
}
$instructor_id = $_SESSION['user_id'];
// Lấy danh sách bài tập của giảng viên
$stmt = $conn->prepare('SELECT a.* FROM assignments a JOIN courses c ON a.course_id = c.course_id WHERE c.instructor_id=? ORDER BY a.assignment_id DESC');
$stmt->bind_param('i', $instructor_id);
$stmt->execute();
$assignments = $stmt->get_result();
$stmt->close();
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Manage Assignments</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container py-4">
    <h2 class="mb-4">Manage Assignments</h2>
    <a href="instructor_dashboard.php" class="btn btn-secondary mb-3">Back to Dashboard</a>
    <a href="instructor_add_assignment.php" class="btn btn-primary mb-3">Assign New Homework</a>
    <table class="table table-bordered">
        <thead><tr><th>Title</th><th>Course</th><th>Deadline</th><th>Action</th></tr></thead>
        <tbody>
        <?php while ($row = $assignments->fetch_assoc()): ?>
        <tr>
            <td><?= htmlentities($row['title']) ?></td>
            <td><?= htmlentities($row['course_id']) ?></td>
            <td><?= htmlentities($row['due_date']) ?></td>
            <td>
                <a href="instructor_submissions.php?assignment_id=<?= $row['assignment_id'] ?>" class="btn btn-sm btn-info">View Submissions</a>
                <a href="instructor_edit_assignment.php?assignment_id=<?= $row['assignment_id'] ?>" class="btn btn-sm btn-warning ms-1">Edit</a>
                <form method="post" action="instructor_assignments.php" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this assignment?');">
                    <input type="hidden" name="delete_id" value="<?= $row['assignment_id'] ?>">
                    <button type="submit" class="btn btn-sm btn-danger ms-1">Delete</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php
// Xử lý xóa bài tập
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $delete_id = intval($_POST['delete_id']);
    $stmt = $conn->prepare('DELETE FROM assignments WHERE assignment_id=?');
    $stmt->bind_param('i', $delete_id);
    $stmt->execute();
    $stmt->close();
    // Sau khi xóa, reload lại trang để cập nhật danh sách
    echo "<script>location.href='instructor_assignments.php';</script>";
    exit;
}
?>
</body>
</html>
