<?php

// Ελέγχει αν ο χρήστης είναι συνδεδεμένος
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Απαιτεί authentication - redirect στο login αν δεν είναι συνδεδεμένος
function requireAuth() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

// Απαιτεί guest  - redirect στο dashboard αν είναι συνδεδεμένος
function requireGuest() {
    if (isLoggedIn()) {
        header('Location: dashboard.php');
        exit;
    }
}

// Επιστρέφει τα δεδομένα του τρέχοντος συνδεδεμένου χρήστη
function getCurrentUser() {
    return [
        'id' => $_SESSION['user_id'] ?? null,
        'username' => $_SESSION['username'] ?? null,
        'role' => $_SESSION['role_name'] ?? null,
        'email' => $_SESSION['email'] ?? null
    ];
}

// Ελέγχει αν ο χρήστης έχει συγκεκριμένο ρόλο
function hasRole($role) {
    return isset($_SESSION['role_name']) && $_SESSION['role_name'] === $role;
}

// Ελέγχει αν ο χρήστης είναι φοιτητής
function isStudent() {
    return hasRole('student');
}

// Ελέγχει αν ο χρήστης είναι καθηγητής
function isProfessor() {
    return hasRole('professor');
}

// Απαιτεί ρόλο φοιτητή - redirect στο dashboard αν δεν είναι φοιτητής
function requireStudent() {
    requireAuth(); // Πρώτα ελέγχει αν είναι logged in
    if (!isStudent()) {
        header('Location: ../pages/dashboard.php');
        exit;
    }
}

// Απαιτεί ρόλο καθηγητή - redirect στο dashboard αν δεν είναι καθηγητής
function requireProfessor() {
    requireAuth(); // Πρώτα ελέγχει αν είναι logged in
    if (!isProfessor()) {
        header('Location: ../pages/dashboard.php');
        exit;
    }
}

// Κάνει logout τον χρήστη και τον στέλνει στο login
function logout() {
    session_destroy();
    header('Location: login.php');
    exit;
}
?>
