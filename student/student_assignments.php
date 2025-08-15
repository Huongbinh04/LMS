<?php
include('../include/connect.inc.php');
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: login.php');
    exit;
}
$user_id = $_SESSION['user_id'];
$enrolled_courses = [];
$enroll_res = $conn->query("SELECT course_id FROM enrollments WHERE student_id = $user_id");
if ($enroll_res) {
    while ($row_enroll = $enroll_res->fetch_assoc()) {
        $enrolled_courses[] = $row_enroll['course_id'];
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>My Assignments - LMS Student</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background: #f8f9fa; }
        .assignment-card { background: #fff; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.07); padding: 22px 18px 18px 18px; margin-bottom: 24px; }
        .assignment-title { font-size: 1.15rem; font-weight: 600; color: #2563eb; }
        .assignment-status { font-size: 0.98rem; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark" style="background:linear-gradient(90deg,#2563eb 0%,#60a5fa 100%);box-shadow:0 2px 8px rgba(0,0,0,0.07);">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center" href="student_dashboard.php" style="font-weight:bold;font-size:1.7rem;color:#fff;">
      <i class="fa-solid fa-graduation-cap me-2"></i> LMS Student
    </a>
    <div class="d-flex align-items-center ms-auto">
      <span class="me-3 text-white fw-bold"><i class="fa fa-user-circle me-1"></i><?= htmlentities($_SESSION['fullname'] ?? '') ?></span>
      <a href="profile.php" class="btn btn-outline-light btn-sm me-2">Profile</a>
      <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
  </div>
</nav>
<div class="container py-4">
  <div class="mb-3">
    <a href="student_dashboard.php" class="btn btn-outline-primary"><i class="fa fa-arrow-left me-1"></i> Back to Dashboard</a>
  </div>
  <h2 class="fw-bold mb-4"><i class="fa-solid fa-tasks me-2"></i>My Assignment</h2>
  <?php
  if (!empty($enrolled_courses)) {
    $in = implode(',', array_map('intval', $enrolled_courses));
    $assignments = $conn->query("SELECT a.*, c.title as course_title FROM assignments a JOIN courses c ON a.course_id = c.course_id WHERE a.course_id IN ($in) ORDER BY a.due_date DESC");
    if ($assignments && $assignments->num_rows > 0) {
      while ($a = $assignments->fetch_assoc()) {
        // Kiểm tra trạng thái đã nộp bài tập
        $submitted = false;
        $submission_file = '';
        $stmt_sub = $conn->prepare("SELECT file FROM submissions WHERE assignment_id = ? AND student_id = ? LIMIT 1");
        $stmt_sub->bind_param('ii', $a['assignment_id'], $user_id);
        $stmt_sub->execute();
        $res_sub = $stmt_sub->get_result();
        if ($row_sub = $res_sub->fetch_assoc()) {
          $submitted = true;
          $submission_file = $row_sub['file'];
        }
  ?>
  <div class="assignment-card">
    <div class="assignment-title">Assignment: <?= htmlentities($a['title']) ?>
      <?php if ($submitted): ?>
        <span class="badge bg-success ms-2">Submitted</span>
      <?php else: ?>
        <span class="badge bg-warning ms-2">Not Submitted</span>
      <?php endif; ?>
    </div>
    <div class="assignment-status">Course: <?= htmlentities($a['course_title']) ?></div>
    <div class="assignment-status">Assignment ID: <?= $a['assignment_id'] ?></div>
    <div class="assignment-status"><i class="fa-solid fa-clock me-1"></i>Due Date: <?= htmlentities($a['due_date']) ?></div>
    <div class="assignment-status">Description: <?= nl2br(htmlentities($a['description'])) ?></div>
    <?php if ($submitted): ?>
      <div class="mt-2">Submitted File: <a href="../uploads/submissions/<?= htmlentities(basename($submission_file)) ?>" target="_blank">View Submission</a></div>
      <?php
      // Lấy submission_id
      $stmt_sub_id = $conn->prepare("SELECT submission_id FROM submissions WHERE assignment_id = ? AND student_id = ? LIMIT 1");
      $stmt_sub_id->bind_param('ii', $a['assignment_id'], $user_id);
      $stmt_sub_id->execute();
      $res_sub_id = $stmt_sub_id->get_result();
      $submission_id = null;
      if ($row_sub_id = $res_sub_id->fetch_assoc()) {
        $submission_id = $row_sub_id['submission_id'];
      }
      $stmt_sub_id->close();
      // Lấy điểm từ bảng grades
      $grade_val = null;
      if ($submission_id) {
        $stmt_grade = $conn->prepare("SELECT score FROM grades WHERE submission_id = ? LIMIT 1");
        $stmt_grade->bind_param('i', $submission_id);
        $stmt_grade->execute();
        $stmt_grade->bind_result($score);
        if ($stmt_grade->fetch()) {
          $grade_val = $score;
        }
        $stmt_grade->close();
      }
      ?>
      <div class="mt-2"><strong>Grade: </strong><?= ($grade_val !== null ? htmlentities($grade_val) : '<span class="text-danger">Not graded yet</span>') ?></div>
    <?php else: ?>
      <form class="mt-3" enctype="multipart/form-data" method="post" action="submit_assignment.php">
        <input type="hidden" name="assignment_id" value="<?= $a['assignment_id'] ?>">
        <div class="mb-2">
          <input type="file" name="file" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Submit Assignment</button>
      </form>
    <?php endif; ?>
  </div>
  <?php
      }
    } else {
      echo '<div class="alert alert-info">No assignments found.</div>';
    }
  } else {
    echo '<div class="alert alert-info">You are not enrolled in any courses.</div>';
  }
  ?>
</div>
<footer class="footer mt-5">
  <div class="container">
    <div class="text-center text-muted mt-3">© 2025 HB LMS. All rights reserved.</div>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
