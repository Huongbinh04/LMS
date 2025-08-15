<?php
session_start();
if (!isset($_SESSION['username']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}
include('../include/connect.inc.php');
?>

<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Admin Dashboard - LMS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        body { background: #eef2f7; }
        .admin-header {
            background: #1976d2;
            color: #fff;
            padding: 1rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 8px rgba(25,118,210,0.08);
        }
        .admin-header .logo {
            font-size: 1.7rem;
            font-weight: 700;
            letter-spacing: 2px;
        }
        .admin-header .admin-info {
            font-size: 1rem;
            font-weight: 500;
        }
        .sidebar {
            min-width: 220px;
            background: #fff;
            border-right: 1px solid #dee2e6;
            padding: 2rem 1rem;
        }
        .sidebar .nav-link {
            color: #212529;
            font-weight: 500;
            border-radius: 8px;
            margin-bottom: 8px;
        }
        .sidebar .nav-link.active, .sidebar .nav-link:hover {
            background: #e3e7ed;
            color: #0d6efd;
        }
        .content {
            padding: 2rem;
        }
        .stat-card {
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            background: #fff;
            transition: box-shadow .2s;
        }
        .stat-card:hover {
            box-shadow: 0 4px 16px rgba(0,0,0,0.08);
        }
        .stat-icon {
            font-size: 2.5rem;
            margin-right: 1rem;
        }
        .stat-title {
            font-size: 1.1rem;
            color: #6c757d;
        }
        .stat-value {
            font-size: 2.2rem;
            font-weight: 700;
        }
    </style>
</head>
<body>
<div class="admin-header">
    <span class="logo"><i class="bi bi-mortarboard"></i> LMS Admin</span>
    <span class="admin-info"><i class="bi bi-person-circle me-2"></i>Welcome, Administrator</span>
</div>
<div class="d-flex">
    <nav class="sidebar d-flex flex-column">
        <ul class="nav flex-column mb-auto">
            <li class="nav-item mb-2"><a class="nav-link active" href="#"><i class="bi bi-bar-chart me-2"></i>Dashboard</a></li>
            <li class="nav-item mb-2"><a class="nav-link" href="admin_courses.php"><i class="bi bi-book me-2"></i>Courses</a></li>
            <li class="nav-item mb-2"><a class="nav-link" href="admin_teachers.php"><i class="bi bi-person-video3 me-2"></i>Instructors</a></li>
            <li class="nav-item mb-2"><a class="nav-link" href="admin_users.php"><i class="bi bi-people me-2"></i>Users</a></li>
            <li class="nav-item mb-2"><a class="nav-link" href="admin_report.php"><i class="bi bi-graph-up-arrow me-2"></i>Statistics Report</a></li>
        </ul>
        <div class="mt-auto">
            <a href="logout.php" class="btn btn-outline-primary btn-sm w-100"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
        </div>
    </nav>
    <main class="content flex-fill">
        <?php
        // Lấy số lượng khóa học
        $course_count = $conn->query("SELECT COUNT(*) AS total FROM courses")->fetch_assoc()['total'];
        // Lấy số lượng giảng viên (instructor)
        $instructor_count = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role = 'instructor'")->fetch_assoc()['total'];
        // Lấy số lượng học viên
        $student_count = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role = 'student'")->fetch_assoc()['total'];
        ?>
        <div class="row g-4 mt-2">
            <div class="col-md-4">
                <div class="stat-card p-4 d-flex align-items-center">
                    <i class="bi bi-book stat-icon text-primary"></i>
                    <div>
                        <div class="stat-title">Courses</div>
                        <div class="stat-value"><?= $course_count ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card p-4 d-flex align-items-center">
                    <i class="bi bi-person-video3 stat-icon text-success"></i>
                    <div>
                        <div class="stat-title">Instructors</div>
                        <div class="stat-value"><?= $instructor_count ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card p-4 d-flex align-items-center">
                    <i class="bi bi-people stat-icon text-danger"></i>
                    <div>
                        <div class="stat-title">Students</div>
                        <div class="stat-value"><?= $student_count ?></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="mt-5">
            <h4 class="mb-3">System Overview</h4>
            <div class="alert alert-info">Select a function from the left menu to start managing the LMS system.</div>
        </div>
    </main>
</div>
</body>
</html>
