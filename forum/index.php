<?php
include('../include/connect.inc.php');

$search = trim($_GET['search'] ?? '');
if ($search) {
    $stmt = $conn->prepare('SELECT * FROM courses WHERE title LIKE ? OR description LIKE ? ORDER BY course_id DESC');
    $like = "%$search%";
    $stmt->bind_param('ss', $like, $like);
    $stmt->execute();
    $courses = $stmt->get_result();
} else {
    $courses = $conn->query('SELECT * FROM courses ORDER BY course_id DESC');
}


?>
<?php
session_start();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>HB - Learning Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<?php include('../include/header.php'); ?>
    <?php if (isset($_SESSION['login_success'])): ?>
        <div class="alert alert-success text-center" style="margin-bottom:0;">Login successful!</div>
        <?php unset($_SESSION['login_success']); ?>
    <?php endif; ?>
    <?php if (isset($_SESSION['logout_success'])): ?>
        <div class="alert alert-info text-center" style="margin-bottom:0;">Logout successful!</div>
        <?php unset($_SESSION['logout_success']); ?>
    <?php endif; ?>
<div class="container">
  <div class="banner">
    <h1>Welcome to Our Learning Management System</h1>
    <p>Explore our wide range of courses and start your learning journey today!</p>
    <a href="#courses" class="btn btn-light text-primary fw-bold">Browse Courses</a>
  </div>
  <div class="mb-4 text-center">
    <h2 class="fw-bold">Featured Courses</h2>
    <p class="text-muted">Discover quality courses for every learner.</p>
  </div>
  <form class="mb-4 d-flex justify-content-center" method="get" action="">
    <input type="text" name="search" class="form-control w-25 me-2" placeholder="Search courses..." value="<?= htmlentities($search) ?>">
    <button type="submit" class="btn btn-primary">Search</button>
  </form>
  <div class="course-cards" id="courses">
    <?php while ($row = $courses->fetch_assoc()): ?>
    <div class="course-card">
      <div style="cursor:pointer" data-bs-toggle="modal" data-bs-target="#courseModal<?= $row['course_id'] ?>">
        <img src="<?= isset($row['image']) && $row['image'] ? '../assets/images/' . htmlentities(basename($row['image'])) : 'https://via.placeholder.com/280x160?text=Course' ?>" alt="Course Image" class="img-fluid rounded mb-2" style="width:100%;height:160px;object-fit:cover;">
        <div class="course-title"><?= isset($row['title']) ? htmlentities($row['title']) : '' ?></div>
        <div class="course-desc">Price: <?= isset($row['price']) ? number_format($row['price'],0,',','.') : '' ?> $</div>
        <div class="course-id">Course ID: <?= isset($row['course_id']) ? $row['course_id'] : '' ?></div>
        <div class="course-time text-muted" style="font-size:0.95rem;"><i class="fa-solid fa-clock me-1"></i><?= isset($row['duration']) ? htmlentities($row['duration']) : '' ?></div>
      </div>
      <div class="mt-2">
        <?php if (isset($_SESSION['user_id']) && isset($_SESSION['role']) && $_SESSION['role'] === 'student'): ?>
          <button type="button" class="btn btn-success w-100" data-bs-toggle="modal" data-bs-target="#courseModal<?= $row['course_id'] ?>">Register for Course</button>
        <?php else: ?>
          <a href="../auth/login.php" class="btn btn-success w-100">Register for Course</a>
        <?php endif; ?>
      </div>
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
            <p><strong>Price:</strong> <?= isset($row['price']) ? number_format($row['price'],0,',','.') : '' ?> $</p>
            <p><strong>Description:</strong><br><?= isset($row['description']) ? nl2br(htmlentities($row['description'])) : '' ?></p>
            <p><strong>Instructor ID:</strong> <?= isset($row['instructor_id']) ? $row['instructor_id'] : '' ?></p>
            <p><strong>Created At:</strong> <?= isset($row['created_at']) ? $row['created_at'] : '' ?></p>
            <p><strong>Course Link:</strong> <a href="#" class="text-primary">https://lms.local/course/<?= $row['course_id'] ?></a></p>
          </div>
          <div class="modal-footer">
            <?php if (isset($_SESSION['user_id']) && isset($_SESSION['role']) && $_SESSION['role'] === 'student'): ?>
              <button type="button" class="btn btn-success">Register for Course</button>
            <?php endif; ?>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>
    <?php endwhile; ?>
  </div>
</div>
<?php include('../include/footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>