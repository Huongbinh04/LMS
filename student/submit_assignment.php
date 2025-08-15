<?php
include('../include/connect.inc.php');
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: login.php');
    exit;
}
$user_id = $_SESSION['user_id'];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['assignment_id']) && isset($_FILES['file'])) {
    $assignment_id = intval($_POST['assignment_id']);
    $file = $_FILES['file'];
    if ($file['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'submission_' . $user_id . '_' . $assignment_id . '_' . time() . '.' . $ext;
        $target = '../uploads/submissions/' . $filename;
        if (!is_dir('../uploads/submissions')) {
            mkdir('../uploads/submissions', 0777, true);
        }
        if (move_uploaded_file($file['tmp_name'], $target)) {
            $stmt = $conn->prepare('INSERT INTO submissions (assignment_id, student_id, file, submitted_at) VALUES (?, ?, ?, NOW()) ON DUPLICATE KEY UPDATE file=?, submitted_at=NOW()');
            $stmt->bind_param('iiss', $assignment_id, $user_id, $filename, $filename);
            $stmt->execute();
            $stmt->close();
            header('Location: student_assignments.php');
            exit;
        } else {
            echo 'Error saving file.';
        }
    } else {
        echo 'Error uploading file.';
    }
} else {
    echo 'Invalid data.';
}
?>
