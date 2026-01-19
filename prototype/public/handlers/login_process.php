<?php
session_start();
require_once '../../config/database.php';
require_once '../../includes/functions/auth.php';
require_once '../../includes/functions/validation.php';

requireGuest();

$errors = [];

$email    = sanitizeInput($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

$old = ['email' => $email];

if (!isRequired($email) || !validateEmail($email)) {
    $errors[] = "Το email δεν είναι έγκυρο.";
}

if (!isRequired($password)) {
    $errors[] = "Ο κωδικός είναι υποχρεωτικός.";
}

if (!empty($errors)) {
    setFlash('login_errors', $errors);
    setFlash('login_old', $old);
    redirect('../pages/login.php');
}

$stmt = $conn->prepare("
    SELECT u.id, u.username, u.email, u.user_password, u.role_id, r.name AS role_name
    FROM users u
    JOIN roles r ON u.role_id = r.id
    WHERE u.email = ?
    LIMIT 1
");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    $errors[] = "Λάθος email ή κωδικός.";
} else {
    $user = $result->fetch_assoc();

    if (!password_verify($password, $user['user_password'])) {
        $errors[] = "Λάθος email ή κωδικός.";
    } else {
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['username']  = $user['username'];
        $_SESSION['role_id']   = $user['role_id'];
        $_SESSION['role_name'] = $user['role_name'];

        redirect('../pages/dashboard.php');
    }
}

$stmt->close();

if (!empty($errors)) {
    setFlash('login_errors', $errors);
    setFlash('login_old', $old);
    redirect('../pages/login.php');
}
?>
