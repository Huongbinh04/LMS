<?php
session_start();
include('../include/connect.inc.php');
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'instructor') {
    header('Location: login.php');
    exit;
}
$instructor_id = $_SESSION['user_id'];
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $course_id = intval($_POST['course_id'] ?? 0);
    $deadline = $_POST['deadline'] ?? '';
    if (!$title || !$course_id || !$deadline) {
        $err = 'Please enter all information!';
    } else {
        $stmt = $conn->prepare('INSERT INTO assignments (title, course_id, due_date) VALUES (?, ?, ?)');
        $stmt->bind_param('sis', $title, $course_id, $deadline);
        if ($stmt->execute()) {
            header('Location: instructor_assignments.php');
            exit;
        } else {
            $err = 'System error!';
        }
        $stmt->close();
    }
}
// Lấy danh sách khóa học của giảng viên
$stmt = $conn->prepare('SELECT course_id, title FROM courses WHERE instructor_id=?');
$stmt->bind_param('i', $instructor_id);
$stmt->execute();
$courses = $stmt->get_result();
$stmt->close();
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Assign New Homework</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container py-4">
    <h2 class="mb-4">Assign New Homework</h2>
    <a href="instructor_assignments.php" class="btn btn-secondary mb-3">Back</a>
    <?php if ($err): ?><div class="alert alert-danger"><?= $err ?></div><?php endif; ?>
    <form method="post" class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Assignment Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Course</label>
            <select name="course_id" class="form-select" required>
                <option value="">-- Select Course --</option>
                <?php while ($row = $courses->fetch_assoc()): ?>
                <option value="<?= $row['course_id'] ?>"><?= htmlentities($row['title']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Deadline</label>
            <input type="date" name="deadline" class="form-control" required>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-primary">Assign Homework</button>
        </div>
    </form>
</div>
</body>
</html>
