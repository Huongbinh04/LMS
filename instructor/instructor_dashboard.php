<?php
session_start();
include('../include/connect.inc.php');
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'instructor') {
    header('Location: auth/login.php');
    exit;
}
$instructor_id = $_SESSION['user_id'];
// Lấy các khóa học do giảng viên này tạo
$stmt = $conn->prepare('SELECT * FROM courses WHERE instructor_id=? ORDER BY course_id DESC');
$stmt->bind_param('i', $instructor_id);
$stmt->execute();
$courses = $stmt->get_result();
$stmt->close();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Instructor Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background: #eef2ff; }
        .sidebar {
            background: #2563eb;
            color: #fff;
            min-height: 100vh;
            padding: 32px 18px 18px 18px;
        }
        .sidebar .nav-link {
            color: #fff;
            font-weight: 500;
            margin-bottom: 18px;
            border-radius: 8px;
        }
        .sidebar .nav-link.active, .sidebar .nav-link:hover {
            background: #1e40af;
            color: #fff;
        }
        .sidebar .profile {
            text-align: center;
            margin-bottom: 32px;
        }
        .sidebar .profile .avatar {
            width: 70px; height: 70px; object-fit: cover; border-radius: 50%; margin-bottom: 10px;
        }
        .main-content {
            padding: 32px 24px;
        }
        .course-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
            width: 280px;
            padding: 22px 18px 18px 18px;
            margin-bottom: 24px;
            transition: box-shadow .2s;
        }
        .course-card:hover {
            box-shadow: 0 4px 16px rgba(37,99,235,0.13);
        }
        .course-title { font-size: 1.2rem; font-weight: 600; color: #2563eb; }
        .course-desc { color: #666; font-size: 1rem; margin-bottom: 10px; }
        .course-id { font-size: .9rem; color: #aaa; }
    </style>
</head>
<body>
<div class="d-flex">
  <div class="sidebar">
    <div class="profile">
      <img src="https://via.placeholder.com/70x70?text=GV" class="avatar">
      <div class="fw-bold" style="font-size:1.1rem;">Instructor: <?= htmlentities($_SESSION['fullname'] ?? '') ?></div>
      <div class="text-light" style="font-size:0.95rem;">ID: <?= $instructor_id ?></div>
    </div>
    <nav class="nav flex-column">
      <a class="nav-link active" href="#"><i class="fa fa-home me-2"></i> Dashboard</a>
      <a class="nav-link" href="instructor_manage_course.php"><i class="fa fa-book me-2"></i> Manage Courses</a>
      <a class="nav-link" href="instructor_add_assignment.php"><i class="fa fa-plus me-2"></i> Assign homework</a>
      <a class="nav-link" href="instructor_assignments.php"><i class="fa fa-tasks me-2"></i> View submissions</a>
      <a class="nav-link" href="instructor_grade.php"><i class="fa fa-check-circle me-2"></i> Grade assignments</a>
      <a class="nav-link" href="instructor_approve_enrollment.php"><i class="fa fa-user-check me-2"></i> Approve course enrollment</a>
      <a class="nav-link" href="#students"><i class="fa fa-users me-2"></i> Student</a>
      <a class="nav-link" href="instructor_profile.php"><i class="fa fa-user"></i> Personal information</a>
      <a class="nav-link" href="logout.php"><i class="fa fa-sign-out-alt"></i> Log out</a>
    </nav>
  </div>
  <div class="main-content flex-grow-1">
    <div class="mb-4">
      <h2 class="fw-bold">Welcome instructor <?= htmlentities($_SESSION['fullname'] ?? '') ?>!</h2>
      <p class="text-muted">Manage the courses you have created and view the list of enrolled students.</p>
    </div>
    <div class="mb-4">
      <h4 class="fw-bold">Your Courses</h4>
      <div class="d-flex flex-wrap gap-3">
        <?php while ($row = $courses->fetch_assoc()): ?>
        <div class="course-card">
          <img src="<?= isset($row['image']) && $row['image'] ? '../assets/images/' . htmlentities(basename($row['image'])) : 'https://via.placeholder.com/280x160?text=Course' ?>" alt="Course Image" class="img-fluid rounded mb-2" style="width:100%;height:160px;object-fit:cover;">
          <div class="course-title"><?= isset($row['title']) ? htmlentities($row['title']) : '' ?></div>
          <div class="course-desc">Price: <?= isset($row['price']) ? number_format($row['price'],0,',','.') : '' ?> đ</div>
          <div class="course-id">Course ID: <?= isset($row['course_id']) ? $row['course_id'] : '' ?></div>
          <div class="course-time text-muted" style="font-size:0.95rem;"><i class="fa-solid fa-clock me-1"></i><?= isset($row['duration']) ? htmlentities($row['duration']) : '' ?></div>
          <a href="instructor_assignments.php?course_id=<?= $row['course_id'] ?>" class="btn btn-sm btn-outline-primary mt-2">View assignments</a>
          <a href="instructor_manage_course.php?course_id=<?= $row['course_id'] ?>" class="btn btn-sm btn-primary mt-2 ms-1">Manage course</a>
        </div>
        <?php endwhile; ?>
      </div>
    </div>
    <div class="mb-4" id="students">
      <h4 class="fw-bold">Students enrolled in your courses</h4>
      <div class="alert alert-info">Student management features will be added later.</div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
