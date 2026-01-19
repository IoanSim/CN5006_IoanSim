<?php
session_start();
require_once '../../../config/database.php';
require_once '../../../includes/functions/auth.php';
require_once '../../../includes/functions/validation.php';

requireStudent();

$student_id = $_SESSION['user_id'];
$course_id = intval($_POST['course_id'] ?? 0);

if ($course_id <= 0) {
    setFlash('enrollment_error', 'Μη έγκυρο μάθημα.');
    redirect('../../pages/student/courses.php');
}

$stmt = $conn->prepare("SELECT id, title FROM courses WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $course_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    setFlash('enrollment_error', 'Το μάθημα δεν υπάρχει.');
    redirect('../../pages/student/courses.php');
}

$course = $result->fetch_assoc();
$stmt->close();

$stmt = $conn->prepare("SELECT id FROM enrollments WHERE student_id = ? AND course_id = ? LIMIT 1");
$stmt->bind_param("ii", $student_id, $course_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $stmt->close();
    setFlash('enrollment_error', 'Είστε ήδη εγγεγραμμένος σε αυτό το μάθημα.');
    redirect('../../pages/student/courses.php');
}
$stmt->close();

$stmt = $conn->prepare("INSERT INTO enrollments (student_id, course_id, enrolled_at) VALUES (?, ?, NOW())");
$stmt->bind_param("ii", $student_id, $course_id);

if ($stmt->execute()) {
    setFlash('enrollment_success', "Εγγραφήκατε επιτυχώς στο μάθημα: " . htmlspecialchars($course['title']));
} else {
    setFlash('enrollment_error', 'Σφάλμα κατά την εγγραφή. Παρακαλώ δοκιμάστε ξανά.');
}

$stmt->close();
$conn->close();

redirect('../../pages/student/courses.php');
?>
