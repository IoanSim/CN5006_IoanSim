<?php
session_start();
require_once '../../../includes/functions/auth.php';
require_once '../../../includes/functions/validation.php';
require_once '../../../config/database.php';

requireProfessor();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../../pages/professor/create-assignment.php');
}

$user = getCurrentUser();
$professor_id = $user['id'];

$course_id = intval($_POST['course_id'] ?? 0);
$title = sanitizeInput($_POST['title'] ?? '');
$description = sanitizeInput($_POST['description'] ?? '');
$due_date = sanitizeInput($_POST['due_date'] ?? '');
$max_points = intval($_POST['max_points'] ?? 0);

$errors = [];

if (!isRequired($title)) {
    $errors[] = 'Ο τίτλος είναι υποχρεωτικός.';
}

if (!isRequired($description)) {
    $errors[] = 'Η περιγραφή είναι υποχρεωτική.';
}

if ($course_id <= 0) {
    $errors[] = 'Παρακαλώ επιλέξτε ένα μάθημα.';
} else {
    $check_sql = "SELECT id FROM courses WHERE id = ? AND professor_id = ? LIMIT 1";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("ii", $course_id, $professor_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows === 0) {
        $errors[] = 'Δεν έχετε δικαίωμα να δημιουργήσετε εργασία για αυτό το μάθημα.';
    }
    $check_stmt->close();
}

if (!isRequired($due_date)) {
    $errors[] = 'Η ημερομηνία παράδοσης είναι υποχρεωτική.';
} else {
    $due_timestamp = strtotime($due_date);
    if ($due_timestamp === false || $due_timestamp < time()) {
        $errors[] = 'Η ημερομηνία παράδοσης πρέπει να είναι στο μέλλον.';
    }
}

if ($max_points <= 0 || $max_points > 1000) {
    $errors[] = 'Η μέγιστη βαθμολογία πρέπει να είναι μεταξύ 1 και 1000.';
}

if (!empty($errors)) {
    setFlash('assignment_errors', $errors);
    setFlash('assignment_old', $_POST);
    redirect('../../pages/professor/create-assignment.php');
}

$due_date_mysql = date('Y-m-d H:i:s', strtotime($due_date));

$sql = "INSERT INTO assignments (course_id, title, description, due_date, max_points, created_at) 
        VALUES (?, ?, ?, ?, ?, NOW())";
$stmt = $conn->prepare($sql);
$stmt->bind_param("isssi", $course_id, $title, $description, $due_date_mysql, $max_points);

if ($stmt->execute()) {
    $stmt->close();
    setFlash('assignment_success', 'Η εργασία δημιουργήθηκε επιτυχώς!');
    redirect('../../pages/professor/assignments.php');
} else {
    $stmt->close();
    $errors[] = 'Σφάλμα κατά τη δημιουργία της εργασίας. Παρακαλώ δοκιμάστε ξανά.';
    setFlash('assignment_errors', $errors);
    setFlash('assignment_old', $_POST);
    redirect('../../pages/professor/create-assignment.php');
}
?>
