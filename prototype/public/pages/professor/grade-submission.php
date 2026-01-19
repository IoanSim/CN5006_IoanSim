<?php
session_start();
require_once '../../../includes/functions/auth.php';
require_once '../../../includes/functions/validation.php';
require_once '../../../config/database.php';

requireProfessor();

$user = getCurrentUser();
$professor_id = $user['id'];
$submission_id = intval($_GET['id'] ?? 0);

$errors = getFlash('grading_errors') ?? [];
$old = getFlash('grading_old') ?? [];
$success = getFlash('grading_success') ?? '';

$sql = "SELECT s.*, a.title as assignment_title, a.description as assignment_description,
        a.max_points, a.due_date, a.id as assignment_id,
        c.title as course_title, c.course_code,
        u.username as student_name, u.email as student_email
        FROM submissions s
        JOIN assignments a ON s.assignment_id = a.id
        JOIN courses c ON a.course_id = c.id
        JOIN users u ON s.student_id = u.id
        WHERE s.id = ? AND c.professor_id = ?
        LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $submission_id, $professor_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    setFlash('grading_error', 'Η υποβολή δεν βρέθηκε.');
    redirect('assignments.php');
}

$submission = $result->fetch_assoc();
$stmt->close();

$submitted_at_formatted = date('d/m/Y H:i', strtotime($submission['submitted_at']));

$grade = $old['grade'] ?? $submission['grade'] ?? '';
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <?php include '../../../includes/components/head.php'; ?>
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
    <link rel="stylesheet" href="../../assets/css/courses.css">
    <link rel="stylesheet" href="../../assets/css/course-details.css">
    <link rel="stylesheet" href="../../assets/css/forms.css">
    <title>Βαθμολόγηση - University</title>
</head>
<body>

<?php include '../../../includes/components/navbar.php'; ?>

<main class="dashboard-container">
    <section class="dashboard-welcome">
        <h2>Βαθμολόγηση Υποβολής</h2>
        <p><?php echo htmlspecialchars($submission['assignment_title']); ?></p>
    </section>

    <div class="actions-bar">
        <a href="assignment-details.php?id=<?php echo $submission['assignment_id']; ?>" class="btn btn-outline">Πίσω στην Εργασία</a>
    </div>

    <section class="course-details-section">
        <div class="detail-card">
            <h3>Πληροφορίες Φοιτητή</h3>
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">Όνομα:</span>
                    <span class="info-value"><?php echo htmlspecialchars($submission['student_name']); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Email:</span>
                    <span class="info-value"><?php echo htmlspecialchars($submission['student_email']); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Υποβλήθηκε:</span>
                    <span class="info-value"><?php echo $submitted_at_formatted; ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Μάθημα:</span>
                    <span class="info-value"><?php echo htmlspecialchars($submission['course_code'] . ' - ' . $submission['course_title']); ?></span>
                </div>
            </div>
        </div>

        <div class="detail-card">
            <h3>Κείμενο Υποβολής</h3>
            <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; line-height: 1.6; white-space: pre-wrap;">
                <?php echo htmlspecialchars($submission['submission_text']); ?>
            </div>
        </div>

        <?php if ($submission['file_path']): ?>
            <div class="detail-card">
                <h3>Αρχείο Υποβολής</h3>
                <p>
                    <a href="../../../<?php echo htmlspecialchars($submission['file_path']); ?>" 
                       download 
                       class="btn btn-secondary"
                       style="display: inline-block;">
                        Λήψη Αρχείου
                    </a>
                </p>
            </div>
        <?php endif; ?>

        <div class="detail-card" style="border: 2px solid #003366;">
            <h3 style="color: #003366;">Βαθμολόγηση</h3>
            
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
                    <a href="assignment-details.php?id=<?php echo $submission['assignment_id']; ?>" class="btn btn-secondary">Επιστροφή στην Εργασία</a>
                </div>
            <?php endif; ?>

            <form action="../../handlers/professor/grade-submission.php" method="POST" class="course-form">
                <input type="hidden" name="submission_id" value="<?php echo $submission_id; ?>">
                <input type="hidden" name="assignment_id" value="<?php echo $submission['assignment_id']; ?>">

                <div class="form-group">
                    <label for="grade">Βαθμός *</label>
                    <input 
                        type="number" 
                        id="grade" 
                        name="grade" 
                        value="<?php echo htmlspecialchars($grade); ?>"
                        min="0"
                        max="<?php echo $submission['max_points']; ?>"
                        step="0.5"
                        required
                    >
                    <small>Εισάγετε βαθμό από 0 έως <?php echo $submission['max_points']; ?> μονάδες</small>
                </div>

                <div class="form-actions">
                    <a href="assignment-details.php?id=<?php echo $submission['assignment_id']; ?>" class="btn btn-outline">Ακύρωση</a>
                    <button type="submit" class="btn btn-primary">Αποθήκευση Βαθμολογίας</button>
                </div>
            </form>
        </div>
    </section>
</main>

<?php include '../../../includes/components/footer.php'; ?>

</body>
</html>
