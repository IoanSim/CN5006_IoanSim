<?php
session_start();
require_once '../../../config/database.php';
require_once '../../../includes/functions/auth.php';
require_once '../../../includes/functions/validation.php';

requireProfessor();

$professor_id = $_SESSION['user_id'];
$course_id = intval($_POST['course_id'] ?? 0);

$errors = [];

if ($course_id <= 0) {
    setFlash('course_error', 'Μη έγκυρο μάθημα.');
    redirect('../../pages/professor/courses.php');
}

$stmt = $conn->prepare("SELECT id FROM courses WHERE id = ? AND professor_id = ? LIMIT 1");
$stmt->bind_param("ii", $course_id, $professor_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    setFlash('course_error', 'Το μάθημα δεν βρέθηκε ή δεν έχετε πρόσβαση σε αυτό.');
    redirect('../../pages/professor/courses.php');
}
$stmt->close();

$title = sanitizeInput($_POST['title'] ?? '');
$course_code = sanitizeInput($_POST['course_code'] ?? '');
$semester = sanitizeInput($_POST['semester'] ?? '');
$description = sanitizeInput($_POST['description'] ?? '');

$old = [
    'title' => $title,
    'course_code' => $course_code,
    'semester' => $semester,
    'description' => $description
];

if (!isRequired($title)) {
    $errors[] = "Ο τίτλος του μαθήματος είναι υποχρεωτικός.";
} elseif (strlen($title) < 3 || strlen($title) > 255) {
    $errors[] = "Ο τίτλος πρέπει να είναι 3-255 χαρακτήρες.";
}

if (!isRequired($course_code)) {
    $errors[] = "Ο κωδικός μαθήματος είναι υποχρεωτικός.";
} elseif (strlen($course_code) < 2 || strlen($course_code) > 50) {
    $errors[] = "Ο κωδικός πρέπει να είναι 2-50 χαρακτήρες.";
}

if (!isRequired($semester)) {
    $errors[] = "Το εξάμηνο είναι υποχρεωτικό.";
}

if (empty($errors)) {
    $stmt = $conn->prepare("SELECT id FROM courses WHERE course_code = ? AND id != ? LIMIT 1");
    $stmt->bind_param("si", $course_code, $course_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $errors[] = "Υπάρχει ήδη άλλο μάθημα με τον κωδικό: $course_code";
    }
    $stmt->close();
}

if (!empty($errors)) {
    setFlash('course_errors', $errors);
    setFlash('course_old', $old);
    redirect('../../pages/professor/edit-course.php?id=' . $course_id);
}

$stmt = $conn->prepare("
    UPDATE courses 
    SET title = ?, course_code = ?, description = ?, semester = ?
    WHERE id = ? AND professor_id = ?
");
$stmt->bind_param("ssssii", $title, $course_code, $description, $semester, $course_id, $professor_id);

if ($stmt->execute()) {
    setFlash('course_success', "Το μάθημα ενημερώθηκε επιτυχώς!");
    redirect('../../pages/professor/course-details.php?id=' . $course_id);
} else {
    $errors[] = "Σφάλμα κατά την ενημέρωση του μαθήματος. Παρακαλώ δοκιμάστε ξανά.";
    setFlash('course_errors', $errors);
    setFlash('course_old', $old);
    redirect('../../pages/professor/edit-course.php?id=' . $course_id);
}

$stmt->close();
$conn->close();
?>
