<?php
session_start();
require_once '../../config/database.php';
require_once '../../includes/functions/auth.php';
require_once '../../includes/functions/validation.php';

requireGuest();

$errors = [];

$username         = sanitizeInput($_POST['username'] ?? '');
$email            = sanitizeInput($_POST['email'] ?? '');
$password         = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';
$role_name        = sanitizeInput($_POST['role'] ?? '');
$reg_code         = sanitizeInput($_POST['reg_code'] ?? '');

$old = [
    'username' => $username,
    'email'    => $email,
    'role'     => $role_name,
    'reg_code' => $reg_code,
];

if (!isRequired($username) || !validateUsername($username)) {
    $errors[] = "Το username πρέπει να έχει 3-20 χαρακτήρες (γράμματα, αριθμοί, _).";
}

if (!validateEmail($email)) {
    $errors[] = "Το email δεν είναι έγκυρο.";
}

if (!validatePassword($password, 6)) {
    $errors[] = "Ο κωδικός πρέπει να έχει τουλάχιστον 6 χαρακτήρες.";
}

if (!passwordsMatch($password, $confirm_password)) {
    $errors[] = "Τα πεδία κωδικού δεν ταιριάζουν.";
}

if (!in_array($role_name, ['student', 'professor'])) {
    $errors[] = "Ο ρόλος δεν είναι έγκυρος.";
}

if (!isRequired($reg_code)) {
    $errors[] = "Ο κωδικός εγγραφής είναι υποχρεωτικός.";
}

if (!empty($errors)) {
    setFlash('register_errors', $errors);
    setFlash('register_old', $old);
    redirect('../pages/register.php');
}

$stmt = $conn->prepare("SELECT id FROM roles WHERE name = ?");
$stmt->bind_param("s", $role_name);
$stmt->execute();
$role_result = $stmt->get_result();

if ($role_result->num_rows !== 1) {
    $errors[] = "Δεν βρέθηκε ο ρόλος στη βάση.";
} else {
    $role_row = $role_result->fetch_assoc();
    $role_id  = (int)$role_row['id'];
}
$stmt->close();

if (!empty($errors)) {
    setFlash('register_errors', $errors);
    setFlash('register_old', $old);
    redirect('../pages/register.php');
}

$stmt = $conn->prepare("SELECT id FROM registration_codes WHERE role_id = ? AND reg_code = ?");
$stmt->bind_param("is", $role_id, $reg_code);
$stmt->execute();
$code_result = $stmt->get_result();

if ($code_result->num_rows !== 1) {
    $errors[] = "Λάθος κωδικός εγγραφής για τον επιλεγμένο ρόλο.";
}
$stmt->close();

if (!empty($errors)) {
    setFlash('register_errors', $errors);
    setFlash('register_old', $old);
    redirect('../pages/register.php');
}

$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$user_result = $stmt->get_result();

if ($user_result->num_rows > 0) {
    $errors[] = "Υπάρχει ήδη λογαριασμός με αυτό το email.";
}
$stmt->close();

if (!empty($errors)) {
    setFlash('register_errors', $errors);
    setFlash('register_old', $old);
    redirect('../pages/register.php');
}

$password_hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("
    INSERT INTO users (username, email, user_password, role_id)
    VALUES (?, ?, ?, ?)
");
$stmt->bind_param("sssi", $username, $email, $password_hash, $role_id);

if ($stmt->execute()) {
    setFlash('register_success', "Η εγγραφή ολοκληρώθηκε με επιτυχία! Μπορείτε να συνδεθείτε.");
    redirect('../pages/register.php');
} else {
    $errors[] = "Κάτι πήγε στραβά κατά την εγγραφή. Προσπαθήστε ξανά.";
    setFlash('register_errors', $errors);
    setFlash('register_old', $old);
    redirect('../pages/register.php');
}

?>
