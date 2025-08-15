<?php
header('Content-Type: application/json');
session_start();
include('include/connect.inc.php');
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    echo json_encode(['success' => false, 'message' => 'You are not logged in']);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}
$student_id = $_SESSION['user_id'];
$course_id = intval($_POST['course_id'] ?? 0);
if (!$course_id) {
    echo json_encode(['success' => false, 'message' => 'Missing course ID']);
    exit;
}
// Kiểm tra đã đăng ký chưa
$stmt = $conn->prepare('SELECT * FROM enrollments WHERE student_id = ? AND course_id = ?');
$stmt->bind_param('ii', $student_id, $course_id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows == 0) {
    echo json_encode(['success' => false, 'message' => 'You are not enrolled in this course']);
    exit;
}
// Hủy đăng ký khóa học
$stmt = $conn->prepare('DELETE FROM enrollments WHERE student_id = ? AND course_id = ?');
$stmt->bind_param('ii', $student_id, $course_id);
if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Unenrollment successful']);
} else {
    echo json_encode(['success' => false, 'message' => 'System error']);
}
exit;
