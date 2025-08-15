<?php
session_start();
include('include/connect.inc.php');

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'student') {
    header('Location: index.php');
    exit;
}

$username = $_SESSION['username'];
$user_id = $_SESSION['user_id'];

// Lấy danh sách khóa học đã đăng ký
// Xử lý đăng ký/hủy đăng ký
$message = '';
if (isset($_POST['register_course'])) {
    $course_id = intval($_POST['course_id']);
    $check = $conn->query("SELECT * FROM enrollments WHERE student_id = $user_id AND course_id = $course_id");
    if ($check->num_rows == 0) {
        $conn->query("INSERT INTO enrollments (student_id, course_id) VALUES ($user_id, $course_id)");
        $message = 'You have successfully registered for the course!';
    }
}
if (isset($_POST['unregister_course'])) {
    $course_id = intval($_POST['course_id']);
    $conn->query("DELETE FROM enrollments WHERE student_id = $user_id AND course_id = $course_id");
    $message = 'You have successfully canceled your course registration!';
}
$enrolled = [];
$res = $conn->query("SELECT course_id FROM enrollments WHERE student_id = $user_id");
while ($row = $res->fetch_assoc()) {
    $enrolled[] = $row['course_id'];
}
// Lấy danh sách tất cả khóa học kèm tên giảng viên
$courses = $conn->query("SELECT c.*, u.username AS instructor_name FROM courses c LEFT JOIN users u ON c.instructor_id = u.user_id ORDER BY c.course_id DESC");

// Lấy chi tiết khóa học nếu có id
$course_detail = null;
if (isset($_GET['course_id'])) {
    $cid = intval($_GET['course_id']);
    $detail = $conn->query("SELECT c.*, u.username AS instructor_name FROM courses c LEFT JOIN users u ON c.instructor_id = u.user_id WHERE c.course_id = $cid");
    if ($detail->num_rows > 0) {
        $course_detail = $detail->fetch_assoc();
    }
}
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Student Home | LMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background:#f8f9fa; }
    .content-wrapper { padding:2rem; }
    .course-card { cursor:pointer; transition:box-shadow .2s; }
    .course-card:hover { box-shadow:0 0 0.5rem #007bff33; }
  </style>
</head>
<body>
  <nav class="navbar navbar-light bg-white border-bottom fixed-top shadow-sm">
    <div class="container-fluid">
      <a class="navbar-brand fw-semibold ms-2" href="student_home.php">LMS Student</a>
      <div class="ms-auto d-flex align-items-center">
        <span class="me-3"><i class="bi bi-person-circle"></i> <?php echo htmlentities($username); ?></span>
        <a href="student_dashboard.php" class="btn btn-outline-primary btn-sm me-2">Enroll/Unenroll Course</a>
        <a href="logout.php" class="btn btn-sm btn-outline-danger">Logout</a>
      </div>
    </div>
  </nav>
  <div class="content-wrapper" style="margin-top:56px;">
    <h1 class="display-6">Welcome, <?php echo htmlentities($username); ?>!</h1>
    <p class="lead">Select a course to view details or go to the enroll/unenroll course page.</p>
    <?php if ($message): ?>
      <div id="popup-message-overlay" style="position:fixed;top:0;left:0;width:100vw;height:100vh;z-index:3001;display:flex;align-items:center;justify-content:center;background:rgba(0,0,0,0.18);animation:fadeIn .3s;">
        <div class="shadow-lg bg-white rounded-4 px-4 py-4 text-center animate__animated animate__fadeInDown" style="min-width:340px;max-width:90vw;box-shadow:0 8px 32px #0002;position:relative;">
          <div style="font-size:2.5rem;color:#28a745;"><i class="bi bi-check-circle-fill"></i></div>
          <div style="font-size:1.25rem;font-weight:500;line-height:1.5;"> <?= htmlentities($message) ?> </div>
          <button class="btn btn-outline-success rounded-pill px-4 mt-3" style="font-size:1.1rem;" onclick="document.getElementById('popup-message-overlay').style.display='none';">Close</button>
        </div>
      </div>
      <style>@keyframes fadeIn{from{opacity:0}to{opacity:1}}</style>
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/animate.css@4.1.1/animate.min.css">
      <script>setTimeout(()=>{let o=document.getElementById('popup-message-overlay');if(o)o.style.display='none';},2000);</script>
    <?php endif; ?>
    <div class="row g-4">
      <?php while ($row = $courses->fetch_assoc()): ?>
        <div class="col-md-4">
          <div class="card course-card border-0 shadow-sm mb-3">
            <?php if (!empty($row['image'])): ?>
              <img src="<?= htmlentities($row['image']) ?>" class="card-img-top" style="height:160px;object-fit:cover;">
            <?php endif; ?>
            <div class="card-body">
              <h5 class="card-title mb-1"><?= htmlentities($row['title']) ?></h5>
              <div class="mb-2 text-muted" style="font-size:0.95em;">Mã: <?= $row['course_id'] ?></div>
              <div class="mb-2" style="font-size:0.95em;">Price: <?= number_format($row['price'] ?? 0, 0, ',', '.') ?> đ</div>
              <div class="mb-2" style="font-size:0.95em;">Duration: <?= htmlentities($row['duration'] ?? '') ?></div>
              <div class="mb-2" style="font-size:0.95em;">Instructor: <?= htmlentities($row['instructor_name'] ?? 'Chưa có') ?></div>
              <div class="mb-2">
                <?php if (in_array($row['course_id'], $enrolled)): ?>
                  <form method="post" style="display:inline;" onsubmit="return confirm('Are you sure you want to unenroll from this course?');">
                    <input type="hidden" name="course_id" value="<?= $row['course_id'] ?>">
                    <button type="submit" name="unregister_course" class="btn btn-danger btn-sm">Unenroll</button>
                  </form>
                <?php else: ?>
                  <form method="post" style="display:inline;" onsubmit="return confirm('Are you sure you want to enroll in this course?');">
                    <input type="hidden" name="course_id" value="<?= $row['course_id'] ?>">
                    <button type="submit" name="register_course" class="btn btn-primary btn-sm">Enroll</button>
                  </form>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
    <?php if ($course_detail): ?>
      <div class="modal fade show" id="courseDetailModal" tabindex="-1" style="display:block;background:#0008;z-index:3000;" aria-modal="true" role="dialog">
        <div class="modal-dialog modal-lg modal-dialog-centered">
          <div class="modal-content border-0 rounded-4 shadow-lg p-0" style="overflow:hidden;">
            <div class="row g-0">
              <div class="col-md-5 bg-light d-flex align-items-center justify-content-center" style="min-height:320px;">
                <?php if (!empty($course_detail['image'])): ?>
                  <img src="<?= htmlentities($course_detail['image']) ?>" class="img-fluid rounded-3 shadow-sm" style="max-height:260px;object-fit:cover;">
                <?php else: ?>
                  <div class="text-muted text-center w-100">No image available</div>
                <?php endif; ?>
              </div>
              <div class="col-md-7 p-4">
                <div class="d-flex justify-content-between align-items-start mb-2">
                  <h4 class="mb-0 fw-bold" style="line-height:1.2;word-break:break-word;max-width:80%"> <?= htmlentities($course_detail['title']) ?> </h4>
                  <a href="student_home.php" class="btn-close"></a>
                </div>
                <div class="mb-2 text-muted" style="font-size:1.05em;">Course ID: <?= $course_detail['course_id'] ?></div>
                <div class="mb-2" style="font-size:1.05em;">Price: <span class="fw-semibold text-danger"> <?= number_format($course_detail['price'] ?? 0, 0, ',', '.') ?> đ</span></div>
                <div class="mb-2" style="font-size:1.05em;">Duration: <span class="fw-semibold"> <?= htmlentities($course_detail['duration'] ?? '') ?> </span></div>
                <div class="mb-2" style="font-size:1.05em;">Instructor: <span class="fw-semibold"> <?= htmlentities($course_detail['instructor_name'] ?? 'Chưa có') ?> </span></div>
                <div class="mb-3" style="font-size:1.05em;"><strong>Description:</strong><br><?= nl2br(htmlentities($course_detail['description'])) ?></div>
                <div class="mb-3">
                  <?php if (in_array($course_detail['course_id'], $enrolled)): ?>
                    <span class="badge bg-success px-3 py-2 fs-6">You are enrolled in this course</span>
                  <?php else: ?>
                    <span class="badge bg-secondary px-3 py-2 fs-6">You are not enrolled in this course</span>
                  <?php endif; ?>
                </div>
                <div class="d-flex gap-2">
                  <a href="student_home.php" class="btn btn-secondary">Close</a>
                  <?php if (in_array($course_detail['course_id'], $enrolled)): ?>
                    <form method="post" style="display:inline;" onsubmit="return confirm('Are you sure you want to unenroll from this course?');">
                      <input type="hidden" name="course_id" value="<?= $course_detail['course_id'] ?>">
                      <button type="submit" name="unregister_course" class="btn btn-danger">Unenroll</button>
                    </form>
                  <?php else: ?>
                    <form method="post" style="display:inline;" onsubmit="return confirm('Are you sure you want to enroll in this course?');">
                      <input type="hidden" name="course_id" value="<?= $course_detail['course_id'] ?>">
                      <button type="submit" name="register_course" class="btn btn-primary">Enroll</button>
                    </form>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <script>document.body.classList.add('modal-open');</script>
    <?php endif; ?>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
