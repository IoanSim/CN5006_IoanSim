<?php
session_start();
require_once '../../../includes/functions/auth.php';
require_once '../../../includes/functions/validation.php';
require_once '../../../config/database.php';

requireProfessor();

$user = getCurrentUser();
$professor_id = $user['id'];
$course_id = intval($_GET['id'] ?? 0);

$errors = getFlash('course_errors') ?? [];
$old = getFlash('course_old') ?? [];
$success = getFlash('course_success') ?? '';

$sql = "SELECT * FROM courses WHERE id = ? AND professor_id = ? LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $course_id, $professor_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    setFlash('course_error', 'Το μάθημα δεν βρέθηκε ή δεν έχετε πρόσβαση σε αυτό.');
    redirect('courses.php');
}

$course = $result->fetch_assoc();
$stmt->close();

$title = $old['title'] ?? $course['title'];
$description = $old['description'] ?? $course['description'];
$course_code = $old['course_code'] ?? $course['course_code'];
$semester = $old['semester'] ?? $course['semester'];
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <?php include '../../../includes/components/head.php'; ?>
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
    <link rel="stylesheet" href="../../assets/css/courses.css">
    <link rel="stylesheet" href="../../assets/css/forms.css">
    <title>Επεξεργασία Μαθήματος - University</title>
</head>
<body>

<?php include '../../../includes/components/navbar.php'; ?>

<main class="dashboard-container">
    <section class="dashboard-welcome">
        <h2>Επεξεργασία Μαθήματος</h2>
        <p>Ενημερώστε τα στοιχεία του μαθήματος</p>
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
                <a href="course-details.php?id=<?php echo $course_id; ?>" class="btn btn-secondary">Προβολή Μαθήματος</a>
            </div>
        <?php endif; ?>

        <form action="../../handlers/professor/edit-course.php" method="POST" class="course-form">
            <input type="hidden" name="course_id" value="<?php echo $course_id; ?>">
            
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
                <a href="course-details.php?id=<?php echo $course_id; ?>" class="btn btn-outline">Ακύρωση</a>
                <button type="submit" class="btn btn-primary">Αποθήκευση Αλλαγών</button>
            </div>
        </form>
    </div>
</main>

<?php include '../../../includes/components/footer.php'; ?>

</body>
</html>
