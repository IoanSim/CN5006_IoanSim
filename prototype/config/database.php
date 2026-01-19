<?php
$db_host = "localhost";
$db_user = "root";
$db_password = "";
$db_name = "university_db";

try {
    $conn = new mysqli($db_host, $db_user, $db_password, $db_name);
    $conn->set_charset("utf8mb4");
    
    if ($conn->connect_error) {
        throw new Exception("Σφάλμα Σύνδεσης: " . $conn->connect_error);
    }
} catch (Exception $e) {
    error_log($e->getMessage());
    die("Δεν είναι δυνατή η σύνδεση με τη βάση δεδομένων");
}
?>
