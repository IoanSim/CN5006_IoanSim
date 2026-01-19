<?php
session_start();
require_once '../../includes/functions/auth.php';
require_once '../../includes/functions/validation.php';

session_unset();
session_destroy();

if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

redirect('../pages/index.php');
