<?php
session_start();
require_once '../../includes/functions/auth.php';
require_once '../../includes/functions/validation.php';

requireAuth();

$user = getCurrentUser();

$success = getFlash('course_success') ?? getFlash('enrollment_success') ?? '';
$error = getFlash('course_error') ?? getFlash('enrollment_error') ?? '';
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <?php include '../../includes/components/head.php'; ?>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
    <title>Dashboard - University</title>
</head>
<body>

<?php include '../../includes/components/navbar.php'; ?>

<main class="dashboard-container">
    <section class="dashboard-welcome">
        <h2>Καλώς ήρθες, <?php echo htmlspecialchars($user['username']); ?>!</h2>
        <p>Ρόλος: <strong><?php echo htmlspecialchars($user['role']); ?></strong></p>
    </section>

    <?php if ($success): ?>
        <div class="success-message">
            <p><?php echo htmlspecialchars($success); ?></p>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="error-message">
            <p><?php echo htmlspecialchars($error); ?></p>
        </div>
    <?php endif; ?>

    <section class="dashboard-menu">
        <?php if (isStudent()): ?>
            <div class="menu-grid">
                <a href="student/my-courses.php" class="menu-card">
                    <h3>Τα Μαθήματά μου</h3>
                    <p>Προβολή των μαθημάτων στα οποία είστε εγγεγραμμένος</p>
                </a>

                <a href="student/courses.php" class="menu-card">
                    <h3>Διαθέσιμα Μαθήματα</h3>
                    <p>Περιηγηθείτε και εγγραφείτε σε νέα μαθήματα</p>
                </a>

                <a href="student/assignments.php" class="menu-card">
                    <h3>Οι Εργασίες μου</h3>
                    <p>Προβολή και υποβολή εργασιών</p>
                </a>

                <a href="student/grades.php" class="menu-card">
                    <h3>Βαθμολογίες</h3>
                    <p>Δείτε τις βαθμολογίες σας</p>
                </a>
            </div>

        <?php elseif (isProfessor()): ?>
            <div class="menu-grid">
                <a href="professor/courses.php" class="menu-card">
                    <h3>Τα Μαθήματά μου</h3>
                    <p>Διαχείριση των μαθημάτων που διδάσκετε</p>
                </a>

                <a href="professor/create-course.php" class="menu-card highlight">
                    <h3>Δημιουργία Μαθήματος</h3>
                    <p>Δημιουργήστε ένα νέο μάθημα</p>
                </a>

                <a href="professor/assignments.php" class="menu-card">
                    <h3>Εργασίες</h3>
                    <p>Δημιουργία, διαχείριση και βαθμολόγηση εργασιών</p>
                </a>
            </div>

        <?php else: ?>
            <div class="error-message">
                <p>Δεν επιτρέπεται η πρόσβαση.</p>
            </div>
        <?php endif; ?>
    </section>
</main>

<?php include '../../includes/components/footer.php'; ?>

</body>
</html>
