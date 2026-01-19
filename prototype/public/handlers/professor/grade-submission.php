<?php
session_start();
require_once '../../../includes/functions/auth.php';
require_once '../../../includes/functions/validation.php';
require_once '../../../config/database.php';

requireProfessor();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../../pages/professor/assignments.php');
}

$user = getCurrentUser();
$professor_id = $user['id'];

$submission_id = intval($_POST['submission_id'] ?? 0);
$assignment_id = intval($_POST['assignment_id'] ?? 0);
$grade = floatval($_POST['grade'] ?? 0); 

$errors = [];

if ($submission_id <= 0) {
    $errors[] = 'Μη έγκυρη υποβολή.';
}

$check_sql = "SELECT a.max_points
              FROM submissions s
              JOIN assignments a ON s.assignment_id = a.id
              JOIN courses c ON a.course_id = c.id
              WHERE s.id = ? AND c.professor_id = ?
              LIMIT 1";
$check_stmt = $conn->prepare($check_sql);
$check_stmt->bind_param("ii", $submission_id, $professor_id);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows === 0) {
    $errors[] = 'Δεν έχετε δικαίωμα να βαθμολογήσετε αυτή την υποβολή.';
} else {
    $assignment_data = $check_result->fetch_assoc();
    $max_points = $assignment_data['max_points'];
    
    if ($grade < 0 || $grade > $max_points) {
        $errors[] = "Ο βαθμός πρέπει να είναι μεταξύ 0 και {$max_points}.";
    }
}
$check_stmt->close();

if (!empty($errors)) {
    setFlash('grading_errors', $errors);
    setFlash('grading_old', $_POST);
    redirect('../../pages/professor/grade-submission.php?id=' . $submission_id);
}

$sql = "UPDATE submissions SET grade = ?, graded_at = NOW() WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("di", $grade, $submission_id);

if ($stmt->execute()) {
    $stmt->close();
    setFlash('grading_success', 'Η βαθμολόγηση αποθηκεύτηκε επιτυχώς!');
    redirect('../../pages/professor/assignment-details.php?id=' . $assignment_id);
} else {
    $stmt->close();
    $errors[] = 'Σφάλμα κατά την αποθήκευση της βαθμολογίας. Παρακαλώ δοκιμάστε ξανά.';
    setFlash('grading_errors', $errors);
    setFlash('grading_old', $_POST);
    redirect('../../pages/professor/grade-submission.php?id=' . $submission_id);
}
?>
