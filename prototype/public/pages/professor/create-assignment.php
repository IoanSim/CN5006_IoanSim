<?php
session_start();
require_once '../../../includes/functions/auth.php';
require_once '../../../includes/functions/validation.php';
require_once '../../../config/database.php';

requireProfessor();

$user = getCurrentUser();
$professor_id = $user['id'];

$errors = getFlash('assignment_errors') ?? [];
$old = getFlash('assignment_old') ?? [];
$success = getFlash('assignment_success') ?? '';

$sql = "SELECT id, title, course_code FROM courses WHERE professor_id = ? ORDER BY title ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $professor_id);
$stmt->execute();
$courses_result = $stmt->get_result();
$courses = $courses_result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$title = $old['title'] ?? '';
$description = $old['description'] ?? '';
$course_id = $old['course_id'] ?? '';
$due_date = $old['due_date'] ?? '';
$max_points = $old['max_points'] ?? '100';
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <?php include '../../../includes/components/head.php'; ?>
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
    <link rel="stylesheet" href="../../assets/css/courses.css">
    <link rel="stylesheet" href="../../assets/css/forms.css">
    <title>Δημιουργία Εργασίας - University</title>
</head>
<body>

<?php include '../../../includes/components/navbar.php'; ?>

<main class="dashboard-container">
    <section class="dashboard-welcome">
        <h2>Δημιουργία Νέας Εργασίας</h2>
        <p>Συμπληρώστε τα στοιχεία της εργασίας</p>
    </section>

    <div class="form-container">
        <?php if (empty($courses)): ?>
            <div class="empty-state">
                <h3>Δεν έχετε δημιουργήσει μαθήματα ακόμα</h3>
                <p>Πρέπει πρώτα να δημιουργήσετε ένα μάθημα για να αναθέσετε εργασίες.</p>
                <a href="create-course.php" class="btn btn-primary">Δημιουργία Μαθήματος</a>
            </div>
        <?php else: ?>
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
                    <a href="assignments.php" class="btn btn-secondary">Προβολή Εργασιών</a>
                </div>
            <?php endif; ?>

            <form action="../../handlers/professor/create-assignment.php" method="POST" class="course-form">
                <div class="form-group">
                    <label for="course_id">Μάθημα *</label>
                    <select id="course_id" name="course_id" required>
                        <option value="">-- Επιλέξτε Μάθημα --</option>
                        <?php foreach ($courses as $course): ?>
                            <option value="<?php echo $course['id']; ?>" <?php echo ($course_id == $course['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($course['course_code'] . ' - ' . $course['title']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="title">Τίτλος Εργασίας *</label>
                    <input 
                        type="text" 
                        id="title" 
                        name="title" 
                        value="<?php echo htmlspecialchars($title); ?>"
                        placeholder="π.χ. Εργασία 1 - Σχεδίαση Βάσης Δεδομένων"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="description">Περιγραφή Εργασίας *</label>
                    <textarea 
                        id="description" 
                        name="description" 
                        rows="8"
                        placeholder="Περιγράψτε την εργασία"
                        required
                    ><?php echo htmlspecialchars($description); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="due_date">Ημερομηνία Παράδοσης *</label>
                    <input 
                        type="datetime-local" 
                        id="due_date" 
                        name="due_date" 
                        value="<?php echo htmlspecialchars($due_date); ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="max_points">Μέγιστη Βαθμολογία *</label>
                    <input 
                        type="number" 
                        id="max_points" 
                        name="max_points" 
                        value="<?php echo htmlspecialchars($max_points); ?>"
                        min="1"
                        max="1000"
                        required
                    >
                </div>

                <div class="form-actions">
                    <a href="../dashboard.php" class="btn btn-outline">Ακύρωση</a>
                    <button type="submit" class="btn btn-primary">Δημιουργία Εργασίας</button>
                </div>
            </form>
        <?php endif; ?>
    </div>
</main>

<?php include '../../../includes/components/footer.php'; ?>

</body>
</html>
