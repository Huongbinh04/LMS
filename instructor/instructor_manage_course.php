
<?php
session_start();
include('../include/connect.inc.php');
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'instructor') {
    header('Location: login.php');
    exit;
}
$instructor_id = $_SESSION['user_id'];
// Xử lý xóa khóa học
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $delete_id = intval($_POST['delete_id']);
    $stmt = $conn->prepare('DELETE FROM courses WHERE course_id=? AND instructor_id=?');
    $stmt->bind_param('ii', $delete_id, $instructor_id);
    $stmt->execute();
    $stmt->close();
    echo "<script>location.href='instructor_manage_course.php';</script>";
    exit;
}
// Lấy danh sách các khóa học của giảng viên
$stmt = $conn->prepare('SELECT * FROM courses WHERE instructor_id=? ORDER BY course_id DESC');
$stmt->bind_param('i', $instructor_id);
$stmt->execute();
$courses = $stmt->get_result();
$stmt->close();
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>My Course Management</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container py-4">
    <h2 class="mb-4">My Course Management</h2>
    <a href="instructor_dashboard.php" class="btn btn-secondary mb-3">Back to Dashboard</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Course Name</th>
                <th>Price</th>
                <th>Duration</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $courses->fetch_assoc()): ?>
            <tr>
                <td><?= htmlentities($row['title']) ?></td>
                <td><?= number_format($row['price'],0,',','.') ?> đ</td>
                <td><?= htmlentities($row['duration']) ?></td>
                <td>
                    <a href="instructor_manage_course_edit.php?course_id=<?= $row['course_id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                    <form method="post" action="instructor_manage_course.php" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this course?');">
                        <input type="hidden" name="delete_id" value="<?= $row['course_id'] ?>">
                        <button type="submit" class="btn btn-sm btn-danger ms-1">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
