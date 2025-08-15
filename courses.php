<?php
include('include/connect.inc.php');
// Removed incorrect include, use below
session_start();
$courses = $conn->query('SELECT * FROM courses ORDER BY course_id DESC');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>All Courses - Coursaty LMS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include('include/header.php'); ?>
<div class="container mt-5">
    <h2 class="mb-4 fw-bold text-center"><i class="fa fa-book"></i> All Courses</h2>
    <div class="course-cards">
        <?php while ($row = $courses->fetch_assoc()): ?>
        <div class="course-card" style="cursor:pointer" data-bs-toggle="modal" data-bs-target="#courseModal<?= $row['course_id'] ?>">
            <img src="<?= isset($row['image']) && $row['image'] ? htmlentities($row['image']) : 'https://via.placeholder.com/280x160?text=Course' ?>" alt="Course Image" class="img-fluid rounded mb-2" style="width:100%;height:160px;object-fit:cover;">
            <div class="course-title"><?= isset($row['title']) ? htmlentities($row['title']) : '' ?></div>
            <div class="course-desc">Price: <?= isset($row['price']) ? number_format($row['price'],0,',','.') : '' ?> đ</div>
            <div class="course-id">Course ID: <?= isset($row['course_id']) ? $row['course_id'] : '' ?></div>
            <div class="course-time text-muted" style="font-size:0.95rem;"><i class="fa-solid fa-clock me-1"></i><?= isset($row['duration']) ? htmlentities($row['duration']) : '' ?></div>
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
                <img src="<?= isset($row['image']) && $row['image'] ? htmlentities($row['image']) : 'https://via.placeholder.com/400x200?text=Course' ?>" alt="Course Image" class="img-fluid rounded mb-3" style="width:100%;height:200px;object-fit:cover;">
                <p><i class="fa-solid fa-clock me-1"></i><strong>Duration:</strong> <?= isset($row['duration']) ? htmlentities($row['duration']) : '' ?></p>
                <p><strong>Course ID:</strong> <?= isset($row['course_id']) ? $row['course_id'] : '' ?></p>
                <p><strong>Price:</strong> <?= isset($row['price']) ? number_format($row['price'],0,',','.') : '' ?> đ</p>
                <p><strong>Description:</strong><br><?= isset($row['description']) ? nl2br(htmlentities($row['description'])) : '' ?></p>
                <p><strong>Instructor ID:</strong> <?= isset($row['instructor_id']) ? $row['instructor_id'] : '' ?></p>
                <p><strong>Created At:</strong> <?= isset($row['created_at']) ? $row['created_at'] : '' ?></p>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              </div>
            </div>
          </div>
        </div>
        <?php endwhile; ?>
    </div>
    <a href="index.php" class="btn btn-link mt-4"><i class="fa fa-arrow-left"></i> Back to Home</a>
</div>
<?php include('include/footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
// Removed incorrect include, use above