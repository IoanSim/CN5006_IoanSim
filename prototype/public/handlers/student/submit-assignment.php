<?php
session_start();
require_once '../../../includes/functions/auth.php';
require_once '../../../includes/functions/validation.php';
require_once '../../../config/database.php';

requireStudent();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../../pages/student/assignments.php');
}

$user = getCurrentUser();
$student_id = $user['id'];

$assignment_id = intval($_POST['assignment_id'] ?? 0);
$submission_text = sanitizeInput($_POST['submission_text'] ?? '');

$errors = [];

if (!isRequired($submission_text)) {
    $errors[] = 'Το κείμενο υποβολής είναι υποχρεωτικό.';
}

if ($assignment_id <= 0) {
    $errors[] = 'Μη έγκυρη εργασία.';
}

$check_sql = "SELECT a.id, a.due_date, c.id as course_id
              FROM assignments a
              JOIN courses c ON a.course_id = c.id
              JOIN enrollments e ON e.course_id = c.id AND e.student_id = ?
              WHERE a.id = ?
              LIMIT 1";
$check_stmt = $conn->prepare($check_sql);
$check_stmt->bind_param("ii", $student_id, $assignment_id);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows === 0) {
    $errors[] = 'Δεν έχετε πρόσβαση σε αυτή την εργασία.';
} else {
    $assignment_data = $check_result->fetch_assoc();
    
    if (strtotime($assignment_data['due_date']) < time()) {
        $errors[] = 'Η προθεσμία για αυτή την εργασία έχει λήξει.';
    }
    
    $duplicate_sql = "SELECT id FROM submissions WHERE assignment_id = ? AND student_id = ? LIMIT 1";
    $duplicate_stmt = $conn->prepare($duplicate_sql);
    $duplicate_stmt->bind_param("ii", $assignment_id, $student_id);
    $duplicate_stmt->execute();
    $duplicate_result = $duplicate_stmt->get_result();
    
    if ($duplicate_result->num_rows > 0) {
        $errors[] = 'Έχετε ήδη υποβάλει αυτή την εργασία.';
    }
    $duplicate_stmt->close();
}
$check_stmt->close();

$file_path = null;

if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['file'];
    $file_name = $file['name'];
    $file_tmp = $file['tmp_name'];
    $file_size = $file['size'];
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    
    $allowed_extensions = ['pdf', 'doc', 'docx', 'txt', 'zip', 'rar'];
    
    $max_size = 10 * 1024 * 1024;
    
    if (!in_array($file_ext, $allowed_extensions)) {
        $errors[] = 'Μη επιτρεπόμενος τύπος αρχείου. Επιτρέπονται: ' . implode(', ', $allowed_extensions);
    }
    
    if ($file_size > $max_size) {
        $errors[] = 'Το αρχείο είναι πολύ μεγάλο. Μέγιστο μέγεθος: 10MB.';
    }
    
    if (empty($errors)) {
        $upload_dir = '../../../uploads/submissions/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $safe_filename = preg_replace('/[\/\\\:*?"<>|]/', '_', $file_name);
        
        $unique_prefix = $student_id . '_' . $assignment_id . '_' . uniqid() . '_';
        
        $unique_name = $unique_prefix . $safe_filename;
        $file_path = $upload_dir . $unique_name;
        
        if (!move_uploaded_file($file_tmp, $file_path)) {
            $errors[] = 'Σφάλμα κατά τη μεταφόρτωση του αρχείου.';
            $file_path = null;
        } else {
            $file_path = 'uploads/submissions/' . $unique_name;
        }
    }
} elseif (isset($_FILES['file']) && $_FILES['file']['error'] !== UPLOAD_ERR_NO_FILE) {
    $errors[] = 'Σφάλμα κατά τη μεταφόρτωση του αρχείου.';
}

if (!empty($errors)) {
    setFlash('submission_errors', $errors);
    setFlash('submission_old', $_POST);
    redirect('../../pages/student/submit-assignment.php?id=' . $assignment_id);
}

$sql = "INSERT INTO submissions (assignment_id, student_id, submission_text, file_path, submitted_at) 
        VALUES (?, ?, ?, ?, NOW())";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iiss", $assignment_id, $student_id, $submission_text, $file_path);

if ($stmt->execute()) {
    $stmt->close();
    setFlash('assignment_success', 'Η εργασία υποβλήθηκε επιτυχώς!');
    redirect('../../pages/student/assignments.php');
} else {
    $stmt->close();
    $errors[] = 'Σφάλμα κατά την υποβολή της εργασίας. Παρακαλώ δοκιμάστε ξανά.';
    setFlash('submission_errors', $errors);
    setFlash('submission_old', $_POST);
    redirect('../../pages/student/submit-assignment.php?id=' . $assignment_id);
}
?>
