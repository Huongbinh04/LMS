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
    <title>Statistical Report - LMS Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        body { background: #eef2f7; }
        .header {
            background: #1976d2;
            color: #fff;
            padding: 1rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .header .logo {
            font-size: 1.5rem;
            font-weight: 700;
        }
        .content { padding: 2rem; }
    </style>
</head>
<body>
<div class="header">
    <span class="logo"><i class="bi bi-graph-up-arrow"></i> Statistical Report</span>
    <a href="admin_dashboard.php" class="btn btn-light"><i class="bi bi-arrow-left"></i> Back to Dashboard</a>
</div>
<div class="content">
    <h3 class="mb-4">Statistical Report</h3>
    <div class="row g-4">
        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-3">Chart of Course Registrations by Month</h5>
                    <canvas id="chartDemo" height="120"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-3">Summary Table</h5>
                    <table class="table table-bordered mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Month</th>
                                <th>Registrations</th>
                                <th>New Instructors</th>
                                <th>New Students</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>01/2025</td><td>12</td><td>2</td><td>8</td></tr>
                            <tr><td>02/2025</td><td>18</td><td>1</td><td>10</td></tr>
                            <tr><td>03/2025</td><td>15</td><td>3</td><td>7</td></tr>
                            <tr><td>04/2025</td><td>22</td><td>2</td><td>12</td></tr>
                            <tr><td>05/2025</td><td>19</td><td>1</td><td>9</td></tr>
                            <tr><td>06/2025</td><td>25</td><td>2</td><td>14</td></tr>
                            <tr><td>07/2025</td><td>21</td><td>2</td><td>11</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('chartDemo').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['01/2025', '02/2025', '03/2025', '04/2025', '05/2025', '06/2025', '07/2025'],
        datasets: [{
            label: 'Course Registrations',
            data: [12, 18, 15, 22, 19, 25, 21],
            backgroundColor: '#1976d2',
            borderRadius: 6,
        }]
    },
    options: {
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
    }
});
</script>
</body>
</html>
