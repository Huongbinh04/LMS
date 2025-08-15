<?php
session_start();
include('../include/connect.inc.php');
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'instructor') {
    header('Location: login.php');
    exit;
}
$submission_id = intval($_POST['submission_id'] ?? 0);
$grade = floatval($_POST['grade'] ?? 0);
if ($submission_id > 0) {
    $stmt = $conn->prepare('UPDATE submissions SET grade=? WHERE submission_id=?');
    $stmt->bind_param('di', $grade, $submission_id);
    $stmt->execute();
    $stmt->close();
}
header('Location: ' . $_SERVER['HTTP_REFERER']);
exit;
