<?php
include('../include/connect.inc.php');
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: ../login.php');
    exit;
}
$search = trim($_GET['search'] ?? '');
$sort = $_GET['sort'] ?? '';

$orderBy = 'ORDER BY course_id DESC';
if ($sort === 'newest') $orderBy = 'ORDER BY course_id DESC';
elseif ($sort === 'low') $orderBy = 'ORDER BY price ASC';
elseif ($sort === 'high') $orderBy = 'ORDER BY price DESC';

if ($search) {
    $stmt = $conn->prepare("SELECT * FROM courses WHERE title LIKE ? OR description LIKE ? $orderBy");
    $like = "%$search%";
    $stmt->bind_param('ss', $like, $like);
    $stmt->execute();
    $courses = $stmt->get_result();
} else {
    $courses = $conn->query("SELECT * FROM courses $orderBy");
}

// Lấy danh sách khóa học đã đăng ký
$user_id = $_SESSION['user_id'];
$enrolled_courses = [];
$enrolled_count = 0;
$enroll_res = $conn->query("SELECT course_id FROM enrollments WHERE student_id = $user_id");
if ($enroll_res) {
    while ($row_enroll = $enroll_res->fetch_assoc()) {
        $enrolled_courses[] = $row_enroll['course_id'];
        $enrolled_count++;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Coursaty - Student Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background: #f8f9fa; }
        .navbar-brand { font-weight: bold; color: #2563eb; font-size: 1.5rem; letter-spacing: 1px; }
        .navbar-nav .nav-link { font-weight: 500; color: #333; }
        .navbar-nav .nav-link.active, .navbar-nav .nav-link:hover { color: #2563eb; }
        .banner {
            background: linear-gradient(90deg, #2563eb 0%, #60a5fa 100%);
            color: #fff;
            border-radius: 18px;
            padding: 48px 32px;
            margin: 32px 0 24px 0;
            text-align: center;
        }
        .banner h1 { font-size: 2.2rem; font-weight: bold; margin-bottom: 18px; }
        .banner p { font-size: 1.15rem; margin-bottom: 18px; }
        .banner .btn { font-size: 1.1rem; padding: 10px 32px; }
        .footer {
            background: #f1f5f9;
            padding: 32px 0 16px 0;
            margin-top: 48px;
            font-size: 0.98rem;
        }
        .footer h6 { font-weight: bold; margin-bottom: 12px; }
        .footer a { color: #2563eb; text-decoration: none; }
        .footer a:hover { text-decoration: underline; }
        .course-cards {
            display: flex;
            flex-wrap: wrap;
            gap: 24px;
            justify-content: center;
        }
        .course-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
            width: 280px;
            padding: 22px 18px 18px 18px;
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
<nav class="navbar navbar-expand-lg navbar-dark" style="background:linear-gradient(90deg,#2563eb 0%,#60a5fa 100%);box-shadow:0 2px 8px rgba(0,0,0,0.07);">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center" href="#" style="font-weight:bold;font-size:1.7rem;color:#fff;">
      <i class="fa-solid fa-graduation-cap me-2"></i> LMS Student
    </a>
    <div class="d-flex align-items-center ms-auto">
      <span class="me-3 text-white fw-bold"><i class="fa fa-user-circle me-1"></i><?= htmlentities($_SESSION['fullname'] ?? '') ?></span>
      <a href="profile.php" class="btn btn-outline-light btn-sm me-2">Profile</a>
      <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
  </div>
</nav>
<div class="container-fluid" style="background:#e9f2fb;">
  <div class="row">
    <div class="col-lg-3 d-none d-lg-block" style="background:#f1f5f9;border-radius:18px 0 0 18px;min-height:100vh;padding:32px 0 0 0;box-shadow:0 2px 8px rgba(0,0,0,0.07);">
      <ul class="nav flex-column nav-pills">
        <li class="nav-item mb-2"><a class="nav-link active" href="#" style="background:#2563eb;color:#fff;"><i class="fa-solid fa-gauge me-2"></i>Dashboard</a></li>
        <li class="nav-item mb-2"><a class="nav-link" href="student_courses.php"><i class="fa-solid fa-book-open me-2"></i>My Courses</a></li>
        <li class="nav-item mb-2"><a class="nav-link" href="student_assignments.php" id="assignments-link"><i class="fa-solid fa-tasks me-2"></i>Assignments</a></li>
        <li class="nav-item mb-2"><a class="nav-link" href="#"><i class="fa-solid fa-question me-2"></i>Quiz</a></li>
        <li class="nav-item mb-2"><a class="nav-link" href="#grades" id="grades-link"><i class="fa-solid fa-chart-bar me-2"></i>Grades</a></li>
        <li class="nav-item mb-2"><a class="nav-link" href="#"><i class="fa-solid fa-comments me-2"></i>Forum</a></li>
        <li class="nav-item mb-2"><a class="nav-link" href="#"><i class="fa-solid fa-envelope me-2"></i>Messages</a></li>
        <li class="nav-item mb-2"><a class="nav-link" href="profile.php"><i class="fa-solid fa-user-circle me-2"></i>Profile</a></li>
        <li class="nav-item mb-2"><a class="nav-link" href="#"><i class="fa-solid fa-cog me-2"></i>Settings</a></li>
      </ul>
    </div>
    <div class="col-lg-9 px-4">
      <div class="banner mt-4 mb-3" style="background:linear-gradient(90deg,#2563eb 0%,#60a5fa 100%);color:#fff;border-radius:18px;padding:36px 32px;text-align:left;display:flex;align-items:center;">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Avatar" style="width:72px;height:72px;border-radius:50%;margin-right:32px;box-shadow:0 2px 8px rgba(0,0,0,0.07);">
        <div>
          <h1 style="font-size:2.1rem;font-weight:bold;">Welcome, <?= htmlentities($_SESSION['fullname'] ?? '') ?>!</h1>
          <p style="font-size:1.1rem;">Welcome to the LMS student system. Explore courses and start your learning journey!</p>
          <a href="#courses" class="btn btn-light text-primary fw-bold">Explore Courses</a>
        </div>
      </div>
      <div class="row g-4 mb-4">
        <div class="col-md-3">
          <div class="card shadow text-center border-0" style="border-radius:16px;background:#e9f2fb;">
            <div class="card-body">
              <i class="fa-solid fa-book-open fa-2x text-primary mb-2"></i>
              <h6 class="fw-bold mb-1">My Enrolled Courses</h6>
              <div class="fs-4" id="enrolled-count"><?= $enrolled_count ?></div>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card shadow text-center border-0" style="border-radius:16px;background:#f0fdf4;">
            <div class="card-body">
              <i class="fa-solid fa-check fa-2x text-success mb-2"></i>
              <h6 class="fw-bold mb-1">Completed Assignments</h6>
              <div class="fs-4">0</div>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card shadow text-center border-0" style="border-radius:16px;background:#fef9c3;">
            <div class="card-body">
              <i class="fa-solid fa-question fa-2x text-warning mb-2"></i>
              <h6 class="fw-bold mb-1">Quizzes Taken</h6>
              <div class="fs-4">0</div>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card shadow text-center border-0" style="border-radius:16px;background:#f1f5f9;">
            <div class="card-body">
              <i class="fa-solid fa-tasks fa-2x text-danger mb-2"></i>
              <h6 class="fw-bold mb-1">Pending Tasks</h6>
              <div class="fs-4">0</div>
            </div>
          </div>
        </div>
      </div>
      <div class="mb-4 text-center">
        <h2 class="fw-bold">Featured Courses</h2>
        <p class="text-muted">Explore high-quality courses for learners of all levels.</p>
      </div>
      <form class="mb-4 d-flex justify-content-center" method="get" action="">
        <input type="text" name="search" class="form-control w-25 me-2" placeholder="Search courses..." value="<?= htmlentities($search) ?>">
        <select name="sort" class="form-select form-select-sm me-2" style="width:auto;">
          <option value="popular" <?= $sort=='popular'?'selected':'' ?>>Most Popular</option>
          <option value="newest" <?= $sort=='newest'?'selected':'' ?>>Newest</option>
          <option value="low" <?= $sort=='low'?'selected':'' ?>>Price: Low to High</option>
          <option value="high" <?= $sort=='high'?'selected':'' ?>>Price: High to Low</option>
        </select>
        <button type="submit" class="btn btn-primary">Search</button>
      </form>
      <div class="course-cards" id="courses">
        <?php while ($row = $courses->fetch_assoc()): ?>
        <?php $enrolled = in_array((int)$row['course_id'], array_map('intval', $enrolled_courses ?? [])); ?>
        <div class="course-card all-courses-card" style="cursor:pointer" data-bs-toggle="modal" data-bs-target="#courseModal<?= $row['course_id'] ?>" id="course-card-<?= $row['course_id'] ?>" data-enrolled="<?= $enrolled ? '1' : '0' ?>">
          <img src="<?= isset($row['image']) && $row['image'] ? '../assets/images/' . htmlentities(basename($row['image'])) : 'https://via.placeholder.com/280x160?text=Course' ?>" alt="Course Image" class="img-fluid rounded mb-2" style="width:100%;height:160px;object-fit:cover;">
          <div class="course-title"><?= isset($row['title']) ? htmlentities($row['title']) : '' ?></div>
          <div class="course-desc">Price: <?= isset($row['price']) ? number_format($row['price'],0,',','.') : '' ?> đ</div>
          <div class="course-id">Course ID: <?= isset($row['course_id']) ? $row['course_id'] : '' ?></div>
          <div class="course-time text-muted" style="font-size:0.95rem;"><i class="fa-solid fa-clock me-1"></i><?= isset($row['duration']) ? htmlentities($row['duration']) : '' ?></div>
          <?php if ($enrolled): ?>
            <button type="button" class="btn btn-secondary w-100 mt-2" disabled>Enrolled</button>
            <button type="button" class="btn btn-outline-danger w-100 mt-2 unenroll-btn" data-course-id="<?= $row['course_id'] ?>">Unenroll</button>
          <?php else: ?>
            <button type="button" class="btn btn-success w-100 mt-2 enroll-btn" data-course-id="<?= $row['course_id'] ?>">Enroll</button>
          <?php endif; ?>
        </div>
        <!-- Modal chi tiết khóa học -->
        <div class="modal fade" id="courseModal<?= $row['course_id'] ?>" tabindex="-1" aria-labelledby="courseModalLabel<?= $row['course_id'] ?>" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="courseModalLabel<?= $row['course_id'] ?>"><?= isset($row['title']) ? htmlentities($row['title']) : '' ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <img src="<?= isset($row['image']) && $row['image'] ? '../assets/images/' . htmlentities(basename($row['image'])) : 'https://via.placeholder.com/400x200?text=Course' ?>" alt="Course Image" class="img-fluid rounded mb-3" style="width:100%;height:200px;object-fit:cover;">
                <p><i class="fa-solid fa-clock me-1"></i><strong>Duration:</strong> <?= isset($row['duration']) ? htmlentities($row['duration']) : '' ?></p>
                <p><strong>Course ID:</strong> <?= isset($row['course_id']) ? $row['course_id'] : '' ?></p>
                <p><strong>Price:</strong> <?= isset($row['price']) ? number_format($row['price'],0,',','.') : '' ?> đ</p>
                <p><strong>Description:</strong><br><?= isset($row['description']) ? nl2br(htmlentities($row['description'])) : '' ?></p>
                <p><strong>Instructor ID:</strong> <?= isset($row['instructor_id']) ? $row['instructor_id'] : '' ?></p>
                <p><strong>Created At:</strong> <?= isset($row['created_at']) ? $row['created_at'] : '' ?></p>
                <p><strong>Course Link:</strong> <a href="#" class="text-primary">https://lms.local/course/<?= $row['course_id'] ?></a></p>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-success enroll-modal-btn" data-course-id="<?= $row['course_id'] ?>">Enroll</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              </div>
            </div>
          </div>
        </div>
        <?php endwhile; ?>
      </div>

      <!-- Danh sách khóa học đã đăng ký -->
      <div class="course-cards d-none" id="my-courses">
        <?php foreach ($enrolled_courses as $cid): ?>
        <?php
        $stmt = $conn->prepare("SELECT * FROM courses WHERE course_id = ?");
        $stmt->bind_param('i', $cid);
        $stmt->execute();
        $c = $stmt->get_result()->fetch_assoc();
        if ($c): ?>
        <div class="course-card">
          <img src="<?= isset($c['image']) && $c['image'] ? '../assets/images/' . htmlentities(basename($c['image'])) : 'https://via.placeholder.com/280x160?text=Course' ?>" alt="Course Image" class="img-fluid rounded mb-2" style="width:100%;height:160px;object-fit:cover;">
          <div class="course-title"><?= isset($c['title']) ? htmlentities($c['title']) : '' ?></div>
          <div class="course-desc">Price: <?= isset($c['price']) ? number_format($c['price'],0,',','.') : '' ?> đ</div>
          <div class="course-id">Course ID: <?= isset($c['course_id']) ? $c['course_id'] : '' ?></div>
          <div class="course-time text-muted" style="font-size:0.95rem;"><i class="fa-solid fa-clock me-1"></i><?= isset($c['duration']) ? htmlentities($c['duration']) : '' ?></div>
        </div>
        <?php endif; ?>
        <?php endforeach; ?>
      </div>

      <!-- Danh sách bài tập đã giao cho sinh viên -->
      <div class="course-cards d-none" id="assignments">
        <?php
        if (!empty($enrolled_courses)) {
          $in = implode(',', array_map('intval', $enrolled_courses));
          $assignments = $conn->query("SELECT a.*, c.title as course_title FROM assignments a JOIN courses c ON a.course_id = c.course_id WHERE a.course_id IN ($in) ORDER BY a.due_date DESC");
          if ($assignments && $assignments->num_rows > 0) {
            while ($a = $assignments->fetch_assoc()) {
        ?>
        <?php
        // Kiểm tra trạng thái đã nộp bài tập và lấy điểm
        $submitted = false;
        $submission_file = '';
        $grade_val = null;
        $submission_id = null;
        $stmt_sub = $conn->prepare("SELECT submission_id, file FROM submissions WHERE assignment_id = ? AND student_id = ? LIMIT 1");
        $stmt_sub->bind_param('ii', $a['assignment_id'], $user_id);
        $stmt_sub->execute();
        $res_sub = $stmt_sub->get_result();
        if ($row_sub = $res_sub->fetch_assoc()) {
          $submitted = true;
          $submission_file = $row_sub['file'];
          $submission_id = $row_sub['submission_id'];
          // Lấy điểm từ bảng grades
          $stmt_grade = $conn->prepare('SELECT score FROM grades WHERE submission_id=? LIMIT 1');
          $stmt_grade->bind_param('i', $submission_id);
          $stmt_grade->execute();
          $stmt_grade->bind_result($score);
          if ($stmt_grade->fetch()) {
            $grade_val = $score;
          }
          $stmt_grade->close();
        }
        ?>
        <div class="course-card assignment-card" style="cursor:pointer" data-bs-toggle="modal" data-bs-target="#assignmentModal<?= $a['assignment_id'] ?>">
          <div class="course-title">Assignment: <?= htmlentities($a['title']) ?>
            <?php if ($submitted): ?>
              <span class="badge bg-success ms-2">Submitted</span>
            <?php endif; ?>
          </div>
          <div class="course-desc">Course: <?= htmlentities($a['course_title']) ?></div>
          <div class="course-id">Assignment ID: <?= $a['assignment_id'] ?></div>
          <div class="course-time text-muted"><i class="fa-solid fa-clock me-1"></i>Due Date: <?= htmlentities($a['due_date']) ?></div>
          <div class="course-desc">Description: <?= nl2br(htmlentities($a['description'])) ?></div>
          <?php if ($submitted): ?>
            <div class="course-desc">
              <strong>Grade:</strong> <?= ($grade_val !== null && $grade_val !== '') ? htmlentities($grade_val) : '<span class="text-danger">Not Graded</span>' ?>
            </div>
          <?php endif; ?>
        </div>
        <!-- Modal chi tiết và nộp bài tập -->
        <div class="modal fade" id="assignmentModal<?= $a['assignment_id'] ?>" tabindex="-1" aria-labelledby="assignmentModalLabel<?= $a['assignment_id'] ?>" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="assignmentModalLabel<?= $a['assignment_id'] ?>">Assignment: <?= htmlentities($a['title']) ?>
                  <?php if ($submitted): ?>
                    <span class="badge bg-success ms-2">Submitted</span>
                  <?php endif; ?>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <p><strong>Course:</strong> <?= htmlentities($a['course_title']) ?></p>
                <p><strong>Assignment ID:</strong> <?= $a['assignment_id'] ?></p>
                <p><strong>Due Date:</strong> <?= htmlentities($a['due_date']) ?></p>
                <p><strong>Description:</strong><br><?= nl2br(htmlentities($a['description'])) ?></p>
                <?php if ($submitted): ?>
                  <div class="alert alert-success">You have submitted this assignment.<br>
                    <?php if ($submission_file): ?>
                      <a href="uploads/submissions/<?= htmlentities($submission_file) ?>" target="_blank" class="text-primary">View submitted file</a>
                    <?php endif; ?>
                    <br>
                    <strong>Grade:</strong> <?= ($grade_val !== null && $grade_val !== '') ? htmlentities($grade_val) : '<span class="text-danger">Not Graded</span>' ?>
                  </div>
                <?php else: ?>
                <!-- Form nộp bài tập -->
                <form id="submitForm<?= $a['assignment_id'] ?>" enctype="multipart/form-data" method="post" action="submit_assignment.php">
                  <input type="hidden" name="assignment_id" value="<?= $a['assignment_id'] ?>">
                  <div class="mb-3">
                    <label for="file<?= $a['assignment_id'] ?>" class="form-label">Choose submission file (PDF, DOCX, ZIP...)</label>
                    <input type="file" class="form-control" id="file<?= $a['assignment_id'] ?>" name="file" required>
                  </div>
                  <button type="submit" class="btn btn-primary">Submit Assignment</button>
                </form>
                <?php endif; ?>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              </div>
            </div>
          </div>
        </div>
        <?php
            }
          } else {
            echo '<div class="alert alert-info w-100">No assignments found.</div>';
          }
        } else {
          echo '<div class="alert alert-info w-100">You are not enrolled in any courses.</div>';
        }
        ?>
      </div>
      <!-- Danh sách điểm số của sinh viên -->
      <div class="course-cards d-none" id="grades">
        <div class="w-100 mb-3">
          <h3 class="fw-bold">Your Grades</h3>
          <p class="text-muted">View the grades for assignments that have been graded by the instructor.</p>
        </div>
        <?php
        $grades_query = $conn->query("SELECT a.title AS assignment_title, c.title AS course_title, g.score, g.submission_id, a.assignment_id
          FROM grades g
          JOIN submissions s ON g.submission_id = s.submission_id
          JOIN assignments a ON s.assignment_id = a.assignment_id
          JOIN courses c ON a.course_id = c.course_id
          WHERE s.student_id = $user_id
          ORDER BY a.due_date DESC");
        if ($grades_query && $grades_query->num_rows > 0) {
          while ($gr = $grades_query->fetch_assoc()) {
        ?>
        <div class="course-card">
          <div class="course-title">Assignment: <?= htmlentities($gr['assignment_title']) ?></div>
          <div class="course-desc">Course: <?= htmlentities($gr['course_title']) ?></div>
          <div class="course-id">Assignment ID: <?= $gr['assignment_id'] ?></div>
          <div class="course-desc"><strong>Grade:</strong> <?= htmlentities($gr['score']) ?></div>
        </div>
        <?php
          }
        } else {
          echo '<div class="alert alert-info w-100">No grades available.</div>';
        }
        ?>
      </div>

      <!-- Toast thông báo đăng ký thành công -->
      <div class="position-fixed top-50 start-50 translate-middle" style="z-index:9999;">
        <div id="enroll-toast" class="toast align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true" style="min-width:320px;display:none;">
          <div class="d-flex">
            <div class="toast-body text-center">
              <i class="fa-solid fa-circle-check me-2"></i>Enrollment successful!
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
          </div>
        </div>
        <div id="unenroll-toast" class="toast align-items-center text-bg-danger border-0" role="alert" aria-live="assertive" aria-atomic="true" style="min-width:320px;display:none;">
          <div class="d-flex">
            <div class="toast-body text-center">
              <i class="fa-solid fa-circle-check me-2"></i>Unenrollment successful!
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<footer class="footer mt-5">
  <div class="container">
    <div class="row">
      <div class="col-md-3 mb-3">
        <h6>About Us</h6>
        <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour.</p>
      </div>
      <div class="col-md-3 mb-3">
         <h6>Explore</h6>
        <a href="#">CSS</a><br>
        <a href="#">Java</a><br>
        <a href="#">Python</a><br>
        <a href="#">SQL</a>
      </div>
      <div class="col-md-3 mb-3">
        <h6>Company</h6>
        <a href="#">About Us</a><br>
        <a href="contact.php">Contact Us</a><br>
        <a href="#">FAQ</a><br>
        <a href="#">Privacy</a>
      </div>
      <div class="col-md-3 mb-3">
        <h6>Follow Us</h6>
        <p>Support<br><a href="mailto:support@example.com">support@example.com</a></p>
      </div>
    </div>
    <div class="text-center text-muted mt-3">© 2025 Coursaty LMS. All rights reserved.</div>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// ...existing code...

document.querySelectorAll('.enroll-btn').forEach(btn => {
  btn.addEventListener('click', function(e) {
    const courseId = this.getAttribute('data-course-id');
    this.disabled = true;
    this.textContent = 'Processing...';
    fetch('../enroll.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: 'course_id=' + encodeURIComponent(courseId)
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        const toast = document.getElementById('enroll-toast');
        toast.style.display = 'block';
        setTimeout(() => { toast.style.display = 'none'; }, 1800);
        const enrolledCount = document.getElementById('enrolled-count');
        enrolledCount.textContent = parseInt(enrolledCount.textContent) + 1;
        const card = document.getElementById('course-card-' + courseId);
        if (card) {
          const modal = document.getElementById('courseModal' + courseId);
          if (modal) {
            const modalInstance = bootstrap.Modal.getInstance(modal);
            if (modalInstance) modalInstance.hide();
          }
          const enrollBtn = card.querySelector('.enroll-btn');
          if (enrollBtn) {
            enrollBtn.disabled = true;
            enrollBtn.textContent = 'Enrolled';
            enrollBtn.classList.remove('btn-success');
            enrollBtn.classList.add('btn-secondary');
          }
          let unenrollBtn = card.querySelector('.unenroll-btn');
          if (!unenrollBtn) {
            unenrollBtn = document.createElement('button');
            unenrollBtn.type = 'button';
            unenrollBtn.className = 'btn btn-outline-danger w-100 mt-2 unenroll-btn';
            unenrollBtn.setAttribute('data-course-id', courseId);
            unenrollBtn.textContent = 'Unenroll';
            card.appendChild(unenrollBtn);
            unenrollBtn.addEventListener('click', unenrollHandler);
          }
        }
      } else {
        this.disabled = false;
        this.textContent = 'Enroll in Course';
        alert(data.message || 'System Error');
      }
    })
    .catch(() => {
      this.disabled = false;
      this.textContent = 'Enroll in Course';
      alert('Connection Error');
    });
  });
});
document.querySelectorAll('.enroll-modal-btn').forEach(btn => {
  btn.addEventListener('click', function(e) {
    const courseId = this.getAttribute('data-course-id');
    this.disabled = true;
    this.textContent = 'Processing...';
    fetch('../enroll.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: 'course_id=' + encodeURIComponent(courseId)
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        const toast = document.getElementById('enroll-toast');
        toast.style.display = 'block';
        setTimeout(() => { toast.style.display = 'none'; }, 1800);
        const card = document.getElementById('course-card-' + courseId);
        if (card) {
          const enrollBtn = card.querySelector('.enroll-btn');
          if (enrollBtn) {
            enrollBtn.disabled = true;
            enrollBtn.textContent = 'Enrolled';
            enrollBtn.classList.remove('btn-success');
            enrollBtn.classList.add('btn-secondary');
          }
          let unenrollBtn = card.querySelector('.unenroll-btn');
          if (!unenrollBtn) {
            unenrollBtn = document.createElement('button');
            unenrollBtn.type = 'button';
            unenrollBtn.className = 'btn btn-outline-danger w-100 mt-2 unenroll-btn';
            unenrollBtn.setAttribute('data-course-id', courseId);
            unenrollBtn.textContent = 'Unenroll';
            card.appendChild(unenrollBtn);
            unenrollBtn.addEventListener('click', unenrollHandler);
          }
        }
        const modal = document.getElementById('courseModal' + courseId);
        if (modal) {
          const modalInstance = bootstrap.Modal.getInstance(modal);
          if (modalInstance) modalInstance.hide();
        }
      } else {
        this.disabled = false;
        this.textContent = 'Enroll in Course';
        alert(data.message || 'System Error');
      }
    })
    .catch(() => {
      this.disabled = false;
      this.textContent = 'Enroll in Course';
      alert('Connection Error');
    });
  });
});

function unenrollHandler(e) {
  const btn = e.target;
  const courseId = btn.getAttribute('data-course-id');
  btn.disabled = true;
  btn.textContent = 'Processing...';
  fetch('../unenroll.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: 'course_id=' + encodeURIComponent(courseId)
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      const toast = document.getElementById('unenroll-toast');
      toast.style.display = 'block';
      setTimeout(() => { toast.style.display = 'none'; }, 1800);
      const enrolledCount = document.getElementById('enrolled-count');
      enrolledCount.textContent = Math.max(0, parseInt(enrolledCount.textContent) - 1);
      const card = document.getElementById('course-card-' + courseId);
      if (card) {
        btn.remove();
        const enrollBtn = card.querySelector('.enroll-btn');
        if (enrollBtn) {
          enrollBtn.disabled = false;
          enrollBtn.textContent = 'Enroll in Course';
          enrollBtn.classList.remove('btn-secondary');
          enrollBtn.classList.add('btn-success');
        }
      }
    } else {
      btn.disabled = false;
      btn.textContent = 'Unenroll';
      alert(data.message || 'System Error');
    }
  })
  .catch(() => {
    btn.disabled = false;
    btn.textContent = 'Unenroll';
    alert('Connection Error');
  });
}
document.querySelectorAll('.unenroll-btn').forEach(btn => {
  btn.addEventListener('click', unenrollHandler);
});

// Hiển thị danh sách khóa học đã đăng ký khi bấm sidebar
  document.getElementById('my-courses-link').addEventListener('click', function(e) {
    e.preventDefault();
    document.getElementById('courses').classList.add('d-none');
    document.getElementById('assignments').classList.add('d-none');
    document.getElementById('grades').classList.add('d-none');
    document.getElementById('my-courses').classList.remove('d-none');
  });
// Hiển thị danh sách điểm số khi bấm sidebar
  document.getElementById('grades-link').addEventListener('click', function(e) {
    e.preventDefault();
    document.getElementById('courses').classList.add('d-none');
    document.getElementById('assignments').classList.add('d-none');
    document.getElementById('my-courses').classList.add('d-none');
    document.getElementById('grades').classList.remove('d-none');
  });
// Khi bấm Dashboard thì hiện lại tất cả khóa học
  document.querySelector('.nav-link.active').addEventListener('click', function(e) {
    e.preventDefault();
    document.getElementById('my-courses').classList.add('d-none');
    document.getElementById('assignments').classList.add('d-none');
    document.getElementById('grades').classList.add('d-none');
    document.getElementById('courses').classList.remove('d-none');
  });
</script>
</body>
</html>
<?php

?>
