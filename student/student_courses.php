<?php
session_start();
include('../include/connect.inc.php');
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: login.php');
    exit;
}
$student_id = $_SESSION['user_id'];
// Lấy danh sách khóa học mà sinh viên đã đăng ký
$stmt = $conn->prepare('SELECT c.course_id, c.title, c.image, c.instructor_id, c.price, c.duration FROM enrollments e JOIN courses c ON e.course_id = c.course_id WHERE e.student_id = ? ORDER BY c.course_id DESC');
$stmt->bind_param('i', $student_id);
$stmt->execute();
$courses = $stmt->get_result();
$stmt->close();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>My Courses</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container py-5" style="background:#f6f8fb;min-height:100vh;">
        <div class="mb-4 text-center">
            <a href="student_dashboard.php" class="btn btn-outline-primary mb-3" style="font-size:1rem;border-radius:8px;"><i class="fa fa-arrow-left me-2"></i>Back to Dashboard</a>
            <h2 style="font-size:2rem;color:#2563eb;font-weight:700;">My Registered Courses</h2>
            <p style="color:#4fc3f7;font-size:1.08rem;">Your enrolled courses are listed below.</p>
        </div>
        <div class="course-cards justify-content-center" style="gap:28px;">
            <?php if ($courses->num_rows > 0): ?>
                <?php while ($course = $courses->fetch_assoc()): ?>
                    <div class="course-card" style="border-radius:16px;box-shadow:0 2px 12px rgba(80,140,255,0.10);padding:20px 16px;max-width:320px;">
                        <img src="<?= isset($course['image']) && $course['image'] ? '../assets/images/' . htmlentities(basename($course['image'])) : 'https://via.placeholder.com/280x160?text=Course' ?>" alt="Course Image" class="img-fluid rounded mb-2" style="width:100%;height:160px;object-fit:cover;">
                        <div class="course-title mb-2" style="font-size:1.18rem;font-weight:600;color:#2176ff;"><?= htmlentities($course['title']) ?></div>
                        <div class="d-flex justify-content-between align-items-center mb-2" style="font-size:0.98rem;color:#888;">
                            <span>ID: <?= $course['course_id'] ?></span>
                            <span>Instructor: <?= $course['instructor_id'] ?></span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2" style="font-size:0.98rem;color:#2176ff;">
                            <span>Price: $<?= $course['price'] ?></span>
                            <span>Duration: <?= htmlentities($course['duration']) ?></span>
                        </div>
                        <a href="student_assignments.php?course_id=<?= $course['course_id'] ?>" class="btn btn-success w-100 mt-2" style="font-size:1rem;border-radius:8px;">View Assignments</a>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="alert alert-info w-100" style="font-size:1.08rem;">You have not registered for any courses yet.</div>
            <?php endif; ?>
        </div>
    </div>
    <footer class="footer text-center mt-5">
        <div class="container">
            <span style="color:#2563eb;font-weight:500;">&copy; <?= date('Y') ?> LMS Student Portal</span>
        </div>
    </footer>
</body>
</html>
