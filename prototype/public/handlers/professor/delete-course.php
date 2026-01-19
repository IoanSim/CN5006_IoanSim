<?php
session_start();
require_once '../../../config/database.php';
require_once '../../../includes/functions/auth.php';
require_once '../../../includes/functions/validation.php';

requireProfessor();

$professor_id = $_SESSION['user_id'];
$course_id = intval($_POST['course_id'] ?? 0);

if ($course_id <= 0) {
    setFlash('course_error', 'Μη έγκυρο μάθημα.');
    redirect('../../pages/professor/courses.php');
}

$stmt = $conn->prepare("SELECT id, title FROM courses WHERE id = ? AND professor_id = ? LIMIT 1");
$stmt->bind_param("ii", $course_id, $professor_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    setFlash('course_error', 'Το μάθημα δεν βρέθηκε ή δεν έχετε πρόσβαση σε αυτό.');
    redirect('../../pages/professor/courses.php');
}

$course = $result->fetch_assoc();
$course_title = $course['title'];
$stmt->close();

$stmt = $conn->prepare("DELETE FROM enrollments WHERE course_id = ?");
$stmt->bind_param("i", $course_id);
$stmt->execute();
$stmt->close();

$stmt = $conn->prepare("DELETE FROM assignments WHERE course_id = ?");
$stmt->bind_param("i", $course_id);
$stmt->execute();
$stmt->close();

$stmt = $conn->prepare("DELETE FROM courses WHERE id = ? AND professor_id = ?");
$stmt->bind_param("ii", $course_id, $professor_id);

if ($stmt->execute()) {
    setFlash('course_success', "Το μάθημα '$course_title' διαγράφηκε επιτυχώς.");
} else {
    setFlash('course_error', 'Σφάλμα κατά τη διαγραφή του μαθήματος. Παρακαλώ δοκιμάστε ξανά.');
}

$stmt->close();
$conn->close();

redirect('../../pages/professor/courses.php');
?>
