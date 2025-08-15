<?php
session_start();
include('../include/connect.inc.php');
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'instructor') {
    header('Location: login.php');
    exit;
}
$instructor_id = $_SESSION['user_id'];
$course_id = intval($_GET['course_id'] ?? 0);
$err = '';
// Lấy thông tin khóa học
$stmt = $conn->prepare('SELECT * FROM courses WHERE course_id=? AND instructor_id=?');
$stmt->bind_param('ii', $course_id, $instructor_id);
$stmt->execute();
$course = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$course) {
    die('Cannot find the course or you don’t have permission to manage it!');
}
// Xử lý cập nhật thông tin khóa học
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $duration = trim($_POST['duration'] ?? '');
    $image = trim($_POST['image'] ?? '');
    if (!$title || !$desc || !$price || !$duration) {
        $err = 'Please enter all information!';
    } else {
        $stmt = $conn->prepare('UPDATE courses SET title=?, description=?, price=?, duration=?, image=? WHERE course_id=? AND instructor_id=?');
        $stmt->bind_param('ssdssii', $title, $desc, $price, $duration, $image, $course_id, $instructor_id);
        if ($stmt->execute()) {
            $course['title'] = $title;
            $course['description'] = $desc;
            $course['price'] = $price;
            $course['duration'] = $duration;
            $course['image'] = $image;
            $err = 'Update successful!';
        } else {
            $err = 'System error!';
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Edit Course</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container py-4">
    <h2 class="mb-4">Edit Course: <?= htmlentities($course['title']) ?></h2>
    <a href="instructor_manage_course.php" class="btn btn-secondary mb-3">Back to Course List</a>
    <?php if ($err): ?><div class="alert alert-info"><?= $err ?></div><?php endif; ?>
    <form method="post" class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Course Name</label>
            <input type="text" name="title" class="form-control" value="<?= htmlentities($course['title']) ?>" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Price</label>
            <input type="number" name="price" class="form-control" value="<?= $course['price'] ?>" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Duration</label>
            <input type="text" name="duration" class="form-control" value="<?= htmlentities($course['duration']) ?>" required>
        </div>
        <div class="col-md-12">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" required><?= htmlentities($course['description']) ?></textarea>
        </div>
        <div class="col-md-12">
            <label class="form-label">Course Image (URL)</label>
            <input type="text" name="image" class="form-control" value="<?= htmlentities($course['image']) ?>">
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-primary">Update</button>
        </div>
    </form>
</div>
</body>
</html>
