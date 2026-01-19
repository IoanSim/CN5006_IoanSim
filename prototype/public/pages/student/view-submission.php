<?php
session_start();
require_once '../../../includes/functions/auth.php';
require_once '../../../includes/functions/validation.php';
require_once '../../../config/database.php';

requireStudent();

$user = getCurrentUser();
$student_id = $user['id'];
$submission_id = intval($_GET['id'] ?? 0);

$sql = "SELECT s.*, a.title as assignment_title, a.description as assignment_description,
        a.max_points, a.due_date, c.title as course_title, c.course_code,
        u.username as professor_name
        FROM submissions s
        JOIN assignments a ON s.assignment_id = a.id
        JOIN courses c ON a.course_id = c.id
        JOIN users u ON c.professor_id = u.id
        WHERE s.id = ? AND s.student_id = ?
        LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $submission_id, $student_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    setFlash('assignment_error', 'Η υποβολή δεν βρέθηκε.');
    redirect('assignments.php');
}

$submission = $result->fetch_assoc();
$stmt->close();

$submitted_at_formatted = date('d/m/Y H:i', strtotime($submission['submitted_at']));
$has_grade = $submission['grade'] !== null;
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <?php include '../../../includes/components/head.php'; ?>
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
    <link rel="stylesheet" href="../../assets/css/courses.css">
    <link rel="stylesheet" href="../../assets/css/course-details.css">
    <title>Προβολή Υποβολής - University</title>
</head>
<body>

<?php include '../../../includes/components/navbar.php'; ?>

<main class="dashboard-container">
    <section class="dashboard-welcome">
        <h2><?php echo htmlspecialchars($submission['assignment_title']); ?></h2>
        <p>Προβολή της υποβολής σας</p>
    </section>

    <div class="actions-bar">
        <a href="assignments.php" class="btn btn-outline">Πίσω στις Εργασίες</a>
    </div>

    <section class="course-details-section">
        <div class="detail-card">
            <h3>Πληροφορίες Εργασίας</h3>
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">Μάθημα:</span>
                    <span class="info-value"><?php echo htmlspecialchars($submission['course_code'] . ' - ' . $submission['course_title']); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Καθηγητής:</span>
                    <span class="info-value"><?php echo htmlspecialchars($submission['professor_name']); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Υποβλήθηκε:</span>
                    <span class="info-value"><?php echo $submitted_at_formatted; ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Μέγιστη Βαθμολογία:</span>
                    <span class="info-value"><?php echo $submission['max_points']; ?> μονάδες</span>
                </div>
            </div>
        </div>

        <div class="detail-card">
            <h3>Κείμενο Υποβολής</h3>
            <p style="line-height: 1.6; white-space: pre-wrap;"><?php echo htmlspecialchars($submission['submission_text']); ?></p>
        </div>

        <?php if ($submission['file_path']): ?>
            <div class="detail-card">
                <h3>Αρχείο</h3>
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

        <?php if ($has_grade): ?>
            <div class="detail-card" style="border: 2px solid #28a745; background: #f1f8f4;">
                <h3 style="color: #28a745;">Βαθμολογία</h3>
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">Βαθμός:</span>
                        <span class="info-value" style="font-size: 1.5rem; color: #28a745; font-weight: 700;">
                            <?php echo $submission['grade']; ?> / <?php echo $submission['max_points']; ?>
                        </span>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="detail-card" style="border: 2px solid #ff9800; background: #fff8f1;">
                <h3 style="color: #ff9800;">Σε Αναμονή Βαθμολόγησης</h3>
                <p style="color: #e65100;">Η υποβολή σας εκκρεμεί προς βαθμολόγηση από τον καθηγητή.</p>
            </div>
        <?php endif; ?>
    </section>
</main>

<?php include '../../../includes/components/footer.php'; ?>

</body>
</html>
