<?php
session_start();
require_once '../../../config/database.php';
require_once '../../../includes/functions/auth.php';
require_once '../../../includes/functions/validation.php';

requireProfessor();

$errors = [];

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
    $stmt = $conn->prepare("SELECT id FROM courses WHERE course_code = ? LIMIT 1");
    $stmt->bind_param("s", $course_code);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $errors[] = "Υπάρχει ήδη μάθημα με τον κωδικό: $course_code";
    }
    $stmt->close();
}

if (!empty($errors)) {
    setFlash('course_errors', $errors);
    setFlash('course_old', $old);
    redirect('../../pages/professor/create-course.php');
}

$professor_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
    INSERT INTO courses (title, course_code, description, semester, professor_id, created_at) 
    VALUES (?, ?, ?, ?, ?, NOW())
");
$stmt->bind_param("ssssi", $title, $course_code, $description, $semester, $professor_id);

if ($stmt->execute()) {
    setFlash('course_success', "Το μάθημα δημιουργήθηκε επιτυχώς!");
    redirect('../../pages/professor/courses.php');
} else {
    $errors[] = "Σφάλμα κατά τη δημιουργία του μαθήματος. Παρακαλώ δοκιμάστε ξανά.";
    setFlash('course_errors', $errors);
    setFlash('course_old', $old);
    redirect('../../pages/professor/create-course.php');
}

$stmt->close();
$conn->close();
?>
