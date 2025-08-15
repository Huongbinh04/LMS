<?php
session_start();
if (!isset($_SESSION['username']) || ($_POST['role'] ?? $_SESSION['role'] ?? '') !== 'admin') {
    header('Location: login.php');
    exit;
}
include('../include/connect.inc.php');
// Xử lý thêm/sửa/xóa
$message = '';
if (isset($_POST['add_course'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $price = intval($_POST['price']);
    $duration = $conn->real_escape_string($_POST['duration']);
    $instructor_id = $_POST['instructor_id'] !== '' ? intval($_POST['instructor_id']) : null;
    // Kiểm tra instructor_id có tồn tại không
    if (is_null($instructor_id)) {
        $message = 'You must choose a valid instructor!';
    } else {
        $check = $conn->query("SELECT user_id FROM users WHERE user_id = $instructor_id AND role = 'instructor'");
        if ($check->num_rows == 0) {
            $message = 'Invalid instructor!';
        } else {
            // Xử lý upload file ảnh vào assets/images/
            $image = '';
            if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == UPLOAD_ERR_OK) {
                $ext = pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION);
                $filename = 'courses_' . time() . '_' . rand(1000,9999) . '.' . $ext;
                $target = '../assets/images/' . $filename;
                if (!is_dir('../assets/images')) {
                    mkdir('../assets/images', 0777, true);
                }
                if (move_uploaded_file($_FILES['image_file']['tmp_name'], $target)) {
                    $image = $conn->real_escape_string('images/' . $filename);
                }
            } elseif (!empty($_POST['image'])) {
                $image = $conn->real_escape_string($_POST['image']);
            }
            $sql = "INSERT INTO courses (title, description, price, duration, instructor_id, image) VALUES ('$title', '$description', $price, '$duration', $instructor_id, '$image')";
            $conn->query($sql);
            $message = 'Course added successfully!';
        }
    }
}
if (isset($_POST['edit_course'])) {
    $course_id = intval($_POST['course_id']);
    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $price = intval($_POST['price']);
    $duration = $conn->real_escape_string($_POST['duration']);
    $instructor_id = $_POST['instructor_id'] !== '' ? intval($_POST['instructor_id']) : null;
    // Kiểm tra instructor_id có tồn tại không (chỉ role instructor)
    if (!is_null($instructor_id)) {
        $check = $conn->query("SELECT user_id FROM users WHERE user_id = $instructor_id AND role = 'instructor'");
        if ($check->num_rows == 0) {
            $instructor_id = null;
        }
    }
    // Xử lý upload file ảnh vào assets/images/ khi sửa
    $image = '';
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION);
        $filename = 'courses_' . time() . '_' . rand(1000,9999) . '.' . $ext;
        $target = '../assets/images/' . $filename;
        if (!is_dir('../assets/images')) {
            mkdir('../assets/images', 0777, true);
        }
        if (move_uploaded_file($_FILES['image_file']['tmp_name'], $target)) {
            $image = $conn->real_escape_string('images/' . $filename);
        }
    } elseif (!empty($_POST['image'])) {
        $image = $conn->real_escape_string($_POST['image']);
    }
    if (empty($image)) {
        // Nếu không upload file và không nhập URL, giữ ảnh cũ
        $old = $conn->query("SELECT image FROM courses WHERE course_id=$course_id");
        if ($old && $old->num_rows > 0) {
            $image = $conn->real_escape_string($old->fetch_assoc()['image']);
        }
    }
    // instructor_id phải hợp lệ, nếu không thì không update
    if (is_null($instructor_id)) {
        $message = 'Please choose a valid teacher!';
    } else {
        $sql = "UPDATE courses SET title='$title', description='$description', price=$price, duration='$duration', instructor_id=$instructor_id, image='$image' WHERE course_id=$course_id";
        $conn->query($sql);
        $message = 'Update course successfully!';
    }
}
if (isset($_POST['delete_course'])) {
    $course_id = intval($_POST['course_id']);
    $conn->query("DELETE FROM courses WHERE course_id=$course_id");
    $message = 'Course deleted successfully!';
}
// Lấy danh sách khóa học
$courses = $conn->query("SELECT c.*, u.username AS instructor_name FROM courses c LEFT JOIN users u ON c.instructor_id = u.user_id ORDER BY c.course_id DESC");
// Lấy danh sách giảng viên
$teachers_list = [];
$teachers_query = $conn->query("SELECT user_id, username FROM users WHERE role='instructor'");
while ($row = $teachers_query->fetch_assoc()) {
    $teachers_list[] = $row;
}
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Manage Coursesc - LMS Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body>
<div class="container py-5">
    <h2 class="mb-4">Manage Courses</h2>
    <?php if ($message): ?>
        <div class="alert alert-success text-center"> <?= htmlentities($message) ?> </div>
    <?php endif; ?>
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addModal"><i class="bi bi-plus-circle"></i> Add course</button>
    <table class="table table-bordered table-hover">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Instructor</th>
                <th>Price</th>
                <th>Duration</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $courses->fetch_assoc()): ?>
            <tr>
                <td><?= $row['course_id'] ?></td>
                <td><?= htmlentities($row['title']) ?></td>
                <td><?= htmlentities($row['instructor_name'] ?? 'Not available yet') ?></td>
                <td><?= number_format($row['price'] ?? 0, 0, ',', '.') ?> $</td>
                <td><?= htmlentities($row['duration']) ?></td>
                <td><?php if (!empty($row['image'])): ?><img src="<?= htmlentities($row['image']) ?>" style="height:40px;object-fit:cover;"/><?php endif; ?></td>
                <td>
                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['course_id'] ?>">Edit</button>
                    <form method="post" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this course?');">
                        <input type="hidden" name="course_id" value="<?= $row['course_id'] ?>">
                        <button type="submit" name="delete_course" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            <!-- Modal Sửa -->
            <div class="modal fade" id="editModal<?= $row['course_id'] ?>" tabindex="-1">
              <div class="modal-dialog">
                <div class="modal-content">
                  <form method="post" enctype="multipart/form-data">
                    <div class="modal-header"><h5 class="modal-title">Edit Course</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                    <div class="modal-body">
                      <input type="hidden" name="course_id" value="<?= $row['course_id'] ?>">
                      <div class="mb-2"><label class="form-label">Title</label><input type="text" name="title" class="form-control" value="<?= htmlentities($row['title']) ?>" required></div>
                      <div class="mb-2"><label class="form-label">Description</label><textarea name="description" class="form-control" required><?= htmlentities($row['description']) ?></textarea></div>
                      <div class="mb-2"><label class="form-label">Price</label><input type="number" name="price" class="form-control" value="<?= $row['price'] ?>" required></div>
                      <div class="mb-2"><label class="form-label">Duration</label><input type="text" name="duration" class="form-control" value="<?= htmlentities($row['duration']) ?>" required></div>
                      <div class="mb-2"><label class="form-label">Instructor</label><select name="instructor_id" class="form-select">
                        <option value="">Select Instructor</option>
                        <?php foreach ($teachers_list as $t): ?>
                          <option value="<?= $t['user_id'] ?>" <?= $row['instructor_id']==$t['user_id']?'selected':'' ?>><?= htmlentities($t['username']) ?></option>
                        <?php endforeach; ?>
                      </select></div>
                      <div class="mb-2"><label class="form-label">Course Image</label><input type="file" name="image_file" class="form-control"></div>
                    </div>
                    <div class="modal-footer"><button type="submit" name="edit_course" class="btn btn-primary">Save</button></div>
                  </form>
                </div>
              </div>
            </div>
            <?php endwhile; ?>
        </tbody>
    </table>
    <!-- Modal Thêm -->
    <div class="modal fade" id="addModal" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content">
          <form method="post" enctype="multipart/form-data">
            <div class="modal-header"><h5 class="modal-title">Add a new course</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
              <div class="mb-2"><label class="form-label">Title</label><input type="text" name="title" class="form-control" required></div>
              <div class="mb-2"><label class="form-label">Description</label><textarea name="description" class="form-control" required></textarea></div>
              <div class="mb-2"><label class="form-label">Price</label><input type="number" name="price" class="form-control" required></div>
              <div class="mb-2"><label class="form-label">Duration</label><input type="text" name="duration" class="form-control" required></div>
              <div class="mb-2"><label class="form-label">Instructor</label><select name="instructor_id" class="form-select" required>
                <option value="">Select Instructor</option>
                <?php foreach ($teachers_list as $t): ?>
                  <option value="<?= $t['user_id'] ?>"><?= htmlentities($t['username']) ?></option>
                <?php endforeach; ?>
              </select></div>
              <div class="mb-2"><label class="form-label">Course Image</label><input type="file" name="image_file" class="form-control"></div>
            </div>
            <div class="modal-footer"><button type="submit" name="add_course" class="btn btn-primary">Add</button></div>
          </form>
        </div>
      </div>
    </div>
    <a href="admin_dashboard.php" class="btn btn-secondary mt-4">Back to Dashboard</a>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
