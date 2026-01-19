<?php
session_start();
require_once '../../includes/functions/auth.php';
require_once '../../includes/functions/validation.php';

requireGuest();

$errors = getFlash('login_errors') ?? [];
$old    = getFlash('login_old') ?? [];
$email  = $old['email'] ?? '';
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <?php include '../../includes/components/head.php'; ?>
    <link rel="stylesheet" href="../assets/css/login_register.css">
    <title>Σύνδεση</title>
</head>
<body>

<a href="index.php" class="back-to-home">← Επιστροφή στην αρχική σελίδα</a>

<div class="login-container">
    <h2>Σύνδεση</h2>

    <?php if (!empty($errors)): ?>
        <div class="error-messages">
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?php echo htmlspecialchars($err); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="../handlers/login_process.php" method="post">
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
            <button type="submit">Σύνδεση</button>
        </div>
    </form>

    <p>
        Δεν έχετε λογαριασμό;
        <a href="register.php">Εγγραφή</a>
    </p>
</div>

</body>
</html>
