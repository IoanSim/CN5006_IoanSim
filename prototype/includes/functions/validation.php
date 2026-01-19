<?php

// Έλεγχος εγκυρότητας του email 
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Ελέγχει αν ο κωδικός έχει το ελάχιστο μήκος
function validatePassword($password, $min_length = 6) {
    return strlen($password) >= $min_length;
}

// Καθαρίζει το input από HTML tags και κενά
function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// Ελέγχει αν το username είναι έγκυρο (δέχεται μόνο 3-20 χαρακτήρες, γράμματα/αριθμοί/_)
function validateUsername($username) {
    return preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username);
}

// Ελέγχει αν οι δύο κωδικοί ταιριάζουν
function passwordsMatch($password, $confirm_password) {
    return $password === $confirm_password;
}

// Ελέγχει αν ένα πεδίο έχει τιμή και δεν είναι κενό	)
function isRequired($value) {
    return !empty(trim($value));
}

// Κάνει escape ένα string για ασφαλή εμφάνιση στο HTML για αποφυγή επιθέσεων XSS
function escape($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

// Κάνει redirect σε άλλη σελίδα
function redirect($page) {
    header("Location: $page");
    exit;
}

// Αποθηκεύει ένα flash message (error/success ή inputs μίας φόρμας σε περίπτωση λάθους στο submit) στο session
function setFlash($key, $message) {
    $_SESSION[$key] = $message;
}

// Παίρνει και διαγράφει ένα flash message από το session
function getFlash($key) {
    if (isset($_SESSION[$key])) {
        $message = $_SESSION[$key];
        unset($_SESSION[$key]);
        return $message;
    }
    return null;
}
?>
