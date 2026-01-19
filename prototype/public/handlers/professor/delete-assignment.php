<?php
session_start();
require_once '../../../config/database.php';
require_once '../../../includes/functions/auth.php';
require_once '../../../includes/functions/validation.php';

requireProfessor();

$professor_id = $_SESSION['user_id'];
$assignment_id = intval($_POST['assignment_id'] ?? 0);

if ($assignment_id <= 0) {
    setFlash('assignment_error', 'Μη έγκυρη εργασία.');
    redirect('../../pages/professor/assignments.php');
}

$stmt = $conn->prepare("
    SELECT a.id, a.title, c.professor_id
    FROM assignments a
    JOIN courses c ON a.course_id = c.id
    WHERE a.id = ? AND c.professor_id = ?
    LIMIT 1
");
$stmt->bind_param("ii", $assignment_id, $professor_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    setFlash('assignment_error', 'Η εργασία δεν βρέθηκε ή δεν έχετε πρόσβαση σε αυτή.');
    redirect('../../pages/professor/assignments.php');
}

$assignment = $result->fetch_assoc();
$assignment_title = $assignment['title'];
$stmt->close();

$files_stmt = $conn->prepare("SELECT file_path FROM submissions WHERE assignment_id = ? AND file_path IS NOT NULL");
$files_stmt->bind_param("i", $assignment_id);
$files_stmt->execute();
$files_result = $files_stmt->get_result();

while ($file_row = $files_result->fetch_assoc()) {
    $file_path = '../../../' . $file_row['file_path'];
    if (file_exists($file_path)) {
        unlink($file_path);
    }
}
$files_stmt->close();

$stmt = $conn->prepare("DELETE FROM submissions WHERE assignment_id = ?");
$stmt->bind_param("i", $assignment_id);
$stmt->execute();
$stmt->close();

$stmt = $conn->prepare("DELETE FROM assignments WHERE id = ?");
$stmt->bind_param("i", $assignment_id);

if ($stmt->execute()) {
    setFlash('assignment_success', "Η εργασία '$assignment_title' διαγράφηκε επιτυχώς.");
} else {
    setFlash('assignment_error', 'Σφάλμα κατά τη διαγραφή της εργασίας. Παρακαλώ δοκιμάστε ξανά.');
}

$stmt->close();
$conn->close();

redirect('../../pages/professor/assignments.php');
?>
