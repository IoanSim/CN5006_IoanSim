<?php
session_start();
require_once '../../includes/functions/auth.php';
require_once '../../includes/functions/validation.php';

requireGuest();

$errors  = getFlash('register_errors') ?? [];
$old     = getFlash('register_old') ?? [];
$success = getFlash('register_success') ?? '';

$username  = $old['username'] ?? '';
$email     = $old['email'] ?? '';
$role_name = $old['role'] ?? '';
$reg_code  = $old['reg_code'] ?? '';
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <?php include '../../includes/components/head.php'; ?>
    <link rel="stylesheet" href="../assets/css/login_register.css">
    <title>Εγγραφή Χρήστη</title>
</head>
<body>

<a href="index.php" class="back-to-home">← Επιστροφή στην αρχική σελίδα</a>

<div class="register-container">
    <h2>Εγγραφή</h2>

    <?php if (!empty($errors)): ?>
        <div class="error-messages">
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?php echo htmlspecialchars($err); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="success-messages">
            <ul>
                <li><?php echo htmlspecialchars($success); ?></li>
            </ul>
        </div>
    <?php endif; ?>

    <form action="../handlers/register_process.php" method="post">
        <div>
            <label for="username">Username:</label>
            <input
                type="text"
                id="username"
                name="username"
                value="<?php echo htmlspecialchars($username); ?>"
                required
            >
        </div>

        <div>
            <label for="email">Email:</label>
            <input
                type="email"
                id="email"
                name="email"
                value="<?php echo htmlspecialchars($email); ?>"
                required
            >
        </div>

        <div>
            <label for="password">Κωδικός:</label>
            <input
                type="password"
                id="password"
                name="password"
                required
            >
        </div>

        <div>
            <label for="confirm_password">Επιβεβαίωση Κωδικού:</label>
            <input
                type="password"
                id="confirm_password"
                name="confirm_password"
                required
            >
        </div>

        <div>
            <label for="role">Ρόλος:</label>
            <select id="role" name="role" required>
                <option value="">-- Επιλέξτε ρόλο --</option>
                <option value="student" <?php echo ($role_name === 'student') ? 'selected' : ''; ?>>Φοιτητής</option>
                <option value="professor" <?php echo ($role_name === 'professor') ? 'selected' : ''; ?>>Καθηγητής</option>
            </select>
        </div>

        <div>
            <label for="reg_code">Κωδικός Εγγραφής:</label>
            <input
                type="text"
                id="reg_code"
                name="reg_code"
                value="<?php echo htmlspecialchars($reg_code); ?>"
                required
            >
        </div>

        <div>
            <button type="submit">Εγγραφή</button>
        </div>
    </form>

    <p>
        Έχετε ήδη λογαριασμό;
        <a href="login.php">Σύνδεση</a>
    </p>
</div>

</body>
</html>
