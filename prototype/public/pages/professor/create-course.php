<?php
session_start();
require_once '../../../includes/functions/auth.php';
require_once '../../../includes/functions/validation.php';

requireProfessor();

$user = getCurrentUser();

$errors = getFlash('course_errors') ?? [];
$old = getFlash('course_old') ?? [];
$success = getFlash('course_success') ?? '';

$title = $old['title'] ?? '';
$description = $old['description'] ?? '';
$course_code = $old['course_code'] ?? '';
$semester = $old['semester'] ?? 'Χειμερινό 2024-2025';
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <?php include '../../../includes/components/head.php'; ?>
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
    <link rel="stylesheet" href="../../assets/css/courses.css">
    <link rel="stylesheet" href="../../assets/css/forms.css">
    <title>Δημιουργία Μαθήματος - University</title>
</head>
<body>

<?php include '../../../includes/components/navbar.php'; ?>

<main class="dashboard-container">
    <section class="dashboard-welcome">
        <h2>Δημιουργία Νέου Μαθήματος</h2>
        <p>Συμπληρώστε τα στοιχεία του μαθήματος</p>
    </section>

    <div class="form-container">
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
                <p><?php echo htmlspecialchars($success); ?></p>
                <a href="courses.php" class="btn btn-secondary">Προβολή Μαθημάτων</a>
            </div>
        <?php endif; ?>

        <form action="../../handlers/professor/create-course.php" method="POST" class="course-form">
            <div class="form-group">
                <label for="title">Τίτλος Μαθήματος *</label>
                <input 
                    type="text" 
                    id="title" 
                    name="title" 
                    value="<?php echo htmlspecialchars($title); ?>"
                    placeholder="π.χ. Βάσεις Δεδομένων"
                    required
                >
            </div>

            <div class="form-group">
                <label for="course_code">Κωδικός Μαθήματος *</label>
                <input 
                    type="text" 
                    id="course_code" 
                    name="course_code" 
                    value="<?php echo htmlspecialchars($course_code); ?>"
                    placeholder="π.χ. CS201"
                    required
                >
                <small>Μοναδικός κωδικός για το μάθημα</small>
            </div>

            <div class="form-group">
                <label for="semester">Εξάμηνο *</label>
                <select id="semester" name="semester" required>
                    <option value="Χειμερινό 2024-2025" <?php echo ($semester === 'Χειμερινό 2024-2025') ? 'selected' : ''; ?>>Χειμερινό 2024-2025</option>
                    <option value="Εαρινό 2024-2025" <?php echo ($semester === 'Εαρινό 2024-2025') ? 'selected' : ''; ?>>Εαρινό 2024-2025</option>
                    <option value="Χειμερινό 2025-2026" <?php echo ($semester === 'Χειμερινό 2025-2026') ? 'selected' : ''; ?>>Χειμερινό 2025-2026</option>
                    <option value="Εαρινό 2025-2026" <?php echo ($semester === 'Εαρινό 2025-2026') ? 'selected' : ''; ?>>Εαρινό 2025-2026</option>
                </select>
            </div>

            <div class="form-group">
                <label for="description">Περιγραφή Μαθήματος</label>
                <textarea 
                    id="description" 
                    name="description" 
                    rows="6"
                    placeholder="Περιγραφή Μαθήματος"
                ><?php echo htmlspecialchars($description); ?></textarea>
            </div>

            <div class="form-actions">
                <a href="courses.php" class="btn btn-outline">Ακύρωση</a>
                <button type="submit" class="btn btn-primary">Δημιουργία Μαθήματος</button>
            </div>
        </form>
    </div>
</main>

<?php include '../../../includes/components/footer.php'; ?>

</body>
</html>
