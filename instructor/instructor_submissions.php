<?php
session_start();
include('../include/connect.inc.php');
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'instructor') {
    header('Location: login.php');
    exit;
}
$instructor_id = $_SESSION['user_id'];
$assignment_id = intval($_GET['assignment_id'] ?? 0);
// Lấy thông tin bài tập
$stmt = $conn->prepare('SELECT a.*, c.title as course_title FROM assignments a JOIN courses c ON a.course_id = c.course_id WHERE a.assignment_id=? AND c.instructor_id=?');
$stmt->bind_param('ii', $assignment_id, $instructor_id);
$stmt->execute();
$assignment = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$assignment) {
    echo 'Assignment does not exist or you do not have permission.';
    exit;
}
// Xử lý chấm điểm
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submission_id'], $_POST['grade'])) {
    $submission_id = intval($_POST['submission_id']);
    $grade = floatval($_POST['grade']);
    // Kiểm tra submission có tồn tại không
    $stmt_check = $conn->prepare('SELECT submission_id FROM submissions WHERE submission_id=?');
    $stmt_check->bind_param('i', $submission_id);
    $stmt_check->execute();
    $stmt_check->store_result();
    if ($stmt_check->num_rows === 0) {
        $stmt_check->close();
        echo "<script>alert('Submission does not exist!');location.href='instructor_submissions.php?assignment_id=$assignment_id';</script>";
        exit;
    }
    $stmt_check->close();
    // Check if grade exists
    $stmt = $conn->prepare('SELECT grade_id FROM grades WHERE submission_id=?');
    $stmt->bind_param('i', $submission_id);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        // Update
        $stmt->close();
        $stmt2 = $conn->prepare('UPDATE grades SET score=?, graded_at=NOW() WHERE submission_id=?');
        $stmt2->bind_param('di', $grade, $submission_id);
        $stmt2->execute();
        $stmt2->close();
    } else {
        // Insert
        $stmt->close();
        $stmt2 = $conn->prepare('INSERT INTO grades (submission_id, score, graded_at) VALUES (?, ?, NOW())');
        $stmt2->bind_param('id', $submission_id, $grade);
        $stmt2->execute();
        $stmt2->close();
    }
    echo "<script>location.href='instructor_submissions.php?assignment_id=$assignment_id';</script>";
    exit;
}
// Lấy danh sách bài nộp
$stmt = $conn->prepare('SELECT s.*, u.full_name FROM submissions s JOIN users u ON s.student_id = u.user_id WHERE s.assignment_id=?');
$stmt->bind_param('i', $assignment_id);
$stmt->execute();
$submissions = $stmt->get_result();
$stmt->close();
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Student Submissions</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container py-4">
    <h2 class="mb-4">Submissions for: <?= htmlentities($assignment['title']) ?> (<?= htmlentities($assignment['course_title']) ?>)</h2>
    <a href="instructor_assignments.php" class="btn btn-secondary mb-3">Back to Assignment List</a>
    <table class="table table-bordered">
        <thead><tr><th>Student</th><th>File</th><th>Submission Time</th><th>Grade</th><th>Grade Submission</th></tr></thead>
        <tbody>
        <?php while ($row = $submissions->fetch_assoc()): ?>
        <tr>
            <td><?= htmlentities($row['full_name']) ?></td>
            <td><a href="../uploads/submissions/<?= htmlentities($row['file']) ?>" target="_blank">View Submission</a></td>
            <td><?= htmlentities($row['submitted_at']) ?></td>
            <?php
            // Lấy điểm từ bảng grades
            $grade_val = '';
            $stmt_grade = $conn->prepare('SELECT score FROM grades WHERE submission_id=? LIMIT 1');
            $stmt_grade->bind_param('i', $row['submission_id']);
            $stmt_grade->execute();
            $stmt_grade->bind_result($score);
            if ($stmt_grade->fetch()) {
                $grade_val = $score;
            }
            $stmt_grade->close();
            ?>
            <td><?= ($grade_val !== '' && $grade_val !== null) ? htmlentities($grade_val) : '<span class="text-danger">Chưa chấm</span>' ?></td>
            <td>
                <form method="post" style="display:inline-block;min-width:120px;">
                    <input type="hidden" name="submission_id" value="<?= $row['submission_id'] ?>">
                    <input type="number" name="grade" step="0.1" min="0" max="10" value="<?= ($grade_val !== '' && $grade_val !== null) ? htmlentities($grade_val) : '' ?>" class="form-control form-control-sm mb-1" placeholder="Enter grade">
                    <button type="submit" class="btn btn-sm btn-success">Save Grade</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
