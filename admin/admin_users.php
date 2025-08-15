<?php
session_start();
if (!isset($_SESSION['username']) || ($_POST['role'] ?? $_SESSION['role'] ?? '') !== 'admin') {
    header('Location: login.php');
    exit;
}
include('../include/connect.inc.php');
$message = '';
// Thêm người dùng
if (isset($_POST['add_user'])) {
    $username = $conn->real_escape_string($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $conn->real_escape_string($_POST['role']);
    $sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";
    $conn->query($sql);
    $message = 'User added successfully!';
}
// Sửa người dùng
if (isset($_POST['edit_user'])) {
    $user_id = intval($_POST['user_id']);
    $username = $conn->real_escape_string($_POST['username']);
    $role = $conn->real_escape_string($_POST['role']);
    $sql = "UPDATE users SET username='$username', role='$role' WHERE user_id=$user_id";
    $conn->query($sql);
    $message = 'User updated successfully!';
}
// Xóa người dùng
if (isset($_POST['delete_user'])) {
    $user_id = intval($_POST['user_id']);
    $conn->query("DELETE FROM users WHERE user_id=$user_id");
    $message = 'User deleted successfully!';
}
// Lấy danh sách người dùng
$users = $conn->query("SELECT * FROM users ORDER BY user_id DESC");
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>User Management - LMS Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body>
<div class="container py-5">
    <h2 class="mb-4">User Management</h2>
    <?php if ($message): ?>
        <div class="alert alert-success text-center"> <?= htmlentities($message) ?> </div>
    <?php endif; ?>
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addModal"><i class="bi bi-plus-circle"></i> Add users</button>
    <table class="table table-bordered table-hover">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $users->fetch_assoc()): ?>
            <tr>
                <td><?= $row['user_id'] ?></td>
                <td><?= htmlentities($row['username']) ?></td>
                <td><?= htmlentities($row['role']) ?></td>
                <td>
                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['user_id'] ?>">Edit</button>
                    <form method="post" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this user?');">
                        <input type="hidden" name="user_id" value="<?= $row['user_id'] ?>">
                        <button type="submit" name="delete_user" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            <!-- Modal Edit -->
            <div class="modal fade" id="editModal<?= $row['user_id'] ?>" tabindex="-1">
              <div class="modal-dialog">
                <div class="modal-content">
                  <form method="post">
                    <div class="modal-header"><h5 class="modal-title">Edit User</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                    <div class="modal-body">
                      <input type="hidden" name="user_id" value="<?= $row['user_id'] ?>">
                      <div class="mb-2"><label class="form-label">Username</label><input type="text" name="username" class="form-control" value="<?= htmlentities($row['username']) ?>" required></div>
                      <div class="mb-2"><label class="form-label">Role</label><select name="role" class="form-select">
                        <option value="admin" <?= $row['role']=='admin'?'selected':'' ?>>Admin</option>
                        <option value="instructor" <?= $row['role']=='instructor'?'selected':'' ?>>Instructor</option>
                        <option value="student" <?= $row['role']=='student'?'selected':'' ?>>Student</option>
                      </select></div>
                    </div>
                    <div class="modal-footer"><button type="submit" name="edit_user" class="btn btn-primary">Save</button></div>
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
          <form method="post">
            <div class="modal-header"><h5 class="modal-title">Add User</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
              <div class="mb-2"><label class="form-label">Username</label><input type="text" name="username" class="form-control" required></div>
              <div class="mb-2"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
              <div class="mb-2"><label class="form-label">Role</label><select name="role" class="form-select">
                <option value="admin">Admin</option>
                <option value="instructor">Instructor</option>
                <option value="student">Student</option>
              </select></div>
            </div>
            <div class="modal-footer"><button type="submit" name="add_user" class="btn btn-primary">Add</button></div>
          </form>
        </div>
      </div>
    </div>
    <a href="admin_dashboard.php" class="btn btn-secondary mt-4">Back to Dashboard</a>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
