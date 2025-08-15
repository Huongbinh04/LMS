<?php
session_start();
include('../include/connect.inc.php');
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'instructor') {
    header('Location: login.php');
    exit;
}
$enrollment_id = intval($_POST['enrollment_id'] ?? 0);
$action = $_POST['action'] ?? '';
if ($enrollment_id > 0 && in_array($action, ['approve','reject'])) {
    $status = $action === 'approve' ? 'approved' : 'rejected';
    $stmt = $conn->prepare('UPDATE enrollments SET status=? WHERE enrollment_id=?');
    $stmt->bind_param('si', $status, $enrollment_id);
    $stmt->execute();
    $stmt->close();
}
header('Location: instructor_enrollments.php');
exit;
