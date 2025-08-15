<?php
session_start();
include('include/connect.inc.php');

if (!isset($_SESSION['username'])) {
    header('Location: ../forum/index.php');
    exit;
}
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin page | HB Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background:#f8f9fa;
    }
    /* Sidebar */
    #sidebar {
      width:240px;
      min-height:100vh;
      transition: all .3s ease;
    }
    #sidebar.collapsed {
      margin-left:-240px;
    }
    @media (max-width: 991.98px) {
      #sidebar {
        margin-left:-240px; /* ẩn mặc định trên mobile */
        position:fixed;
        z-index:1030;
      }
      #sidebar.show {
        margin-left:0;
      }
    }
    /* Content wrapper when sidebar collapsed */
    .content-wrapper {
      flex:1;
      padding:2rem;
    }
  </style>
</head>
<body>
  <!-- Top Navbar -->
  <nav class="navbar navbar-light bg-white border-bottom fixed-top shadow-sm">
    <div class="container-fluid">
      <button class="btn btn-outline-dark d-lg-none" id="sidebarToggle"><i class="bi bi-list"></i></button>
      <a class="navbar-brand fw-semibold ms-2" href="#">HB Admin</a>
      <div class="ms-auto d-flex align-items-center">
        <span class="me-3"><i class="bi bi-person-circle"></i> <?php echo htmlentities($_SESSION['username']); ?></span>
        <a href="logout.php" class="btn btn-sm btn-outline-danger">Logout</a>
      </div>
    </div>
  </nav>

  <div class="d-flex" style="margin-top:56px;">
    <!-- Sidebar -->
    <aside id="sidebar" class="bg-dark text-white p-3">
      <h5 class="text-uppercase">Menu</h5>
      <hr class="text-secondary">
      <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item mb-1"><a class="nav-link text-white active" href="#"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
        <li class="nav-item mb-1"><a class="nav-link text-white" href="#"><i class="bi bi-journal-bookmark me-2"></i>Courses</a></li>
        <li class="nav-item mb-1"><a class="nav-link text-white" href="#"><i class="bi bi-person-video3 me-2"></i>Instructors</a></li>
        <li class="nav-item mb-1"><a class="nav-link text-white" href="#"><i class="bi bi-people me-2"></i>Students</a></li>
        <li class="nav-item mb-1"><a class="nav-link text-white" href="#"><i class="bi bi-gear me-2"></i>Settings</a></li>
      </ul>
      <hr class="text-secondary">
      <small class="text-muted">© 2025 LMS Shop</small>
    </aside>

    <!-- Main Content -->
    <main class="content-wrapper">
      <h1 class="display-6">Manage Courses</h1>
      <p class="lead">Welcome to the course management area. Please select an option from the left sidebar to begin managing data!</p>

      <!-- Example cards / widgets -->
      <div class="row g-4">
        <div class="col-md-6 col-lg-4">
          <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center">
              <i class="bi bi-journal-bookmark fs-1 text-primary me-3"></i>
              <div>
                <h5 class="mb-0">12</h5>
                <small>Number of courses</small>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center">
              <i class="bi bi-person-video3 fs-1 text-success me-3"></i>
              <div>
                <h5 class="mb-0">5</h5>
                <small>Instructors</small>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-4">
          <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center">
              <i class="bi bi-people fs-1 text-danger me-3"></i>
              <div>
                <h5 class="mb-0">40</h5>
                <small>Students</small>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Quản lý khóa học -->
      <div class="card border-0 shadow-sm mt-4">
        <div class="card-header bg-white fw-semibold">Manage Courses</div>
        <div class="card-body">
          <!-- Form thêm khóa học mới -->
          <?php
          // Lấy danh sách giảng viên mỗi lần render form
          $teachers = $conn->query("SELECT user_id, username FROM users WHERE role='instructor'");
          ?>
          <form method="post" class="row g-2 mb-4" action="" enctype="multipart/form-data">
            <div class="col-md-2">
              <input type="text" name="course_title" class="form-control" placeholder="Course Title" required>
            </div>
            <div class="col-md-2">
              <input type="text" name="course_desc" class="form-control" placeholder="Description" required>
            </div>
            <div class="col-md-2">
              <input type="number" name="course_price" class="form-control" placeholder="Price" min="0" required>
            </div>
            <div class="col-md-2">
              <input type="text" name="course_duration" class="form-control" placeholder="Duration (e.g., 10h, 3 months)" required>
            </div>
            <div class="col-md-2">
              <input type="file" name="course_image" class="form-control" accept="image/*">
            </div>
            <div class="col-md-2">
              <select name="instructor_id" class="form-select" required>
                <option value="">-- Select Instructor --</option>
                <?php while($t = $teachers->fetch_assoc()): ?>
                  <option value="<?= $t['user_id'] ?>"><?= htmlentities($t['username']) ?></option>
                <?php endwhile; ?>
              </select>
            </div>
            <div class="col-md-2">
              <button type="submit" name="add_course" class="btn btn-success w-100">Add New</button>
            </div>
          </form>

          <!-- Handle add/edit/delete -->
          <?php
          // Add course
          if (isset($_POST['add_course'])) {
            $name = trim($_POST['course_title'] ?? '');
            $desc = trim($_POST['course_desc'] ?? '');
            $price = intval($_POST['course_price'] ?? 0);
            $duration = trim($_POST['course_duration'] ?? '');
            $instructor = intval($_POST['instructor_id'] ?? 0);
            $image = '';
            if (isset($_FILES['course_image']) && $_FILES['course_image']['error'] == 0) {
              $ext = pathinfo($_FILES['course_image']['name'], PATHINFO_EXTENSION);
              $image = 'images/course_' . time() . '_' . rand(1000,9999) . '.' . $ext;
              move_uploaded_file($_FILES['course_image']['tmp_name'], $image);
            }
            if ($name && $desc && $instructor && $duration && $price >= 0) {
              $stmt = $conn->prepare('INSERT INTO courses (title, description, price, duration, instructor_id, image) VALUES (?, ?, ?, ?, ?, ?)');
              $stmt->bind_param('ssisis', $name, $desc, $price, $duration, $instructor, $image);
              $stmt->execute();
            }
          }
          // Xóa khóa học
          if (isset($_GET['delete'])) {
            $id = intval($_GET['delete']);
            $conn->query('DELETE FROM courses WHERE course_id=' . $id);
          }
          // Sửa khóa học
          if (isset($_POST['edit_course'])) {
            $id = intval($_POST['edit_id']);
          $new_code = trim($_POST['edit_code'] ?? '');
          $name = trim($_POST['edit_name'] ?? '');
          $desc = trim($_POST['edit_desc'] ?? '');
          $price = intval($_POST['edit_price'] ?? 0);
          $duration = trim($_POST['edit_duration'] ?? '');
          $instructor = intval($_POST['edit_instructor'] ?? 0);
          $image = '';
          if (isset($_FILES['edit_image']) && $_FILES['edit_image']['error'] == 0) {
            $ext = pathinfo($_FILES['edit_image']['name'], PATHINFO_EXTENSION);
            $image = 'images/course_' . time() . '_' . rand(1000,9999) . '.' . $ext;
            move_uploaded_file($_FILES['edit_image']['tmp_name'], $image);
          }
          if ($name && $desc && $instructor && $duration && $price >= 0 && $new_code !== '') {
            // Nếu mã khóa học thay đổi, cập nhật cả khóa chính (course_id)
            if ($image) {
              $stmt = $conn->prepare('UPDATE courses SET course_id=?, title=?, description=?, price=?, duration=?, instructor_id=?, image=? WHERE course_id=?');
              $stmt->bind_param('issisisi', $new_code, $name, $desc, $price, $duration, $instructor, $image, $id);
            } else {
              $stmt = $conn->prepare('UPDATE courses SET course_id=?, title=?, description=?, price=?, duration=?, instructor_id=? WHERE course_id=?');
              $stmt->bind_param('issisii', $new_code, $name, $desc, $price, $duration, $instructor, $id);
            }
            $stmt->execute();
            // Nếu mã thay đổi, chuyển hướng để tránh lỗi hiển thị form cũ
            if ($new_code != $id) {
              echo "<script>window.location='main.php';</script>";
              exit;
            }
            }
          }
          // Lấy danh sách khóa học
          $courses = $conn->query('SELECT * FROM courses ORDER BY course_id DESC');
          ?>

          <!-- Bảng danh sách khóa học -->
          <table class="table table-bordered align-middle">
            <thead class="table-light">
              <tr>
                <th>ID</th>
                <th>Course Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Duration</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php while ($row = $courses->fetch_assoc()): ?>
                <?php if (isset($_GET['edit']) && $_GET['edit'] == $row['course_id']): ?>
                  <tr>
                    <form method="post" action="" enctype="multipart/form-data">
                      <td>
                        <input type="text" name="edit_code" class="form-control" value="<?= htmlentities($row['course_id']) ?>" required style="max-width:80px;display:inline-block;">
                        <input type="hidden" name="edit_id" value="<?= $row['course_id'] ?>">
                      </td>
                      <td><input type="text" name="edit_name" class="form-control" value="<?= htmlentities($row['title']) ?>" required></td>
                      <td><input type="text" name="edit_desc" class="form-control" value="<?= htmlentities($row['description']) ?>" required></td>
                      <td><input type="number" name="edit_price" class="form-control" value="<?= htmlentities($row['price'] ?? 0) ?>" min="0" required></td>
                      <td><input type="text" name="edit_duration" class="form-control" value="<?= htmlentities($row['duration'] ?? '') ?>" required></td>
                      <td>
                        <input type="file" name="edit_image" class="form-control mb-1" accept="image/*">
                        <?php if (!empty($row['image'])): ?>
                          <img src="<?= htmlentities($row['image']) ?>" alt="Course Image" style="max-width:60px;max-height:40px;object-fit:cover;" class="mb-1 d-block">
                        <?php endif; ?>
                        <select name="edit_instructor" class="form-select mt-1" required>
                          <option value="">-- Select Instructor --</option>
                          <?php
                          $teachers2 = $conn->query("SELECT user_id, username FROM users WHERE role='instructor'");
                          while($t2 = $teachers2->fetch_assoc()): ?>
                            <option value="<?= $t2['user_id'] ?>" <?= ($row['instructor_id'] == $t2['user_id']) ? 'selected' : '' ?>><?= htmlentities($t2['username']) ?></option>
                          <?php endwhile; ?>
                        </select>
                        <button type="submit" name="edit_course" class="btn btn-primary btn-sm mt-2">Save</button>
                        <a href="main.php" class="btn btn-secondary btn-sm mt-2">Cancel</a>
                      </td>
                    </form>
                  </tr>
                <?php else: ?>
                  <tr>
                    <td><?= $row['course_id'] ?></td>
                    <td><?= htmlentities($row['title']) ?></td>
                    <td><?= htmlentities($row['description']) ?></td>
                    <td><?= number_format($row['price'] ?? 0, 0, ',', '.') ?> đ</td>
                    <td><?= htmlentities($row['duration'] ?? '') ?></td>
                    <td>
                      <a href="main.php?edit=<?= $row['course_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                      <a href="main.php?delete=<?= $row['course_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete?')">Delete</a>
                    </td>
                  </tr>
                <?php endif; ?>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>

    </main>
  </div>

  <!-- Bootstrap JS Bundle & simple sidebar toggle script -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar       = document.getElementById('sidebar');
    sidebarToggle?.addEventListener('click', () => {
      sidebar.classList.toggle('show');
    });
  </script>
</body>
</html>
