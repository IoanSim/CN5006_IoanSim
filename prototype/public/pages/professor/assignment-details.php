<?php
session_start();
require_once '../../../includes/functions/auth.php';
require_once '../../../includes/functions/validation.php';
require_once '../../../config/database.php';

requireProfessor();

$user = getCurrentUser();
$professor_id = $user['id'];
$assignment_id = intval($_GET['id'] ?? 0);

$success = getFlash('grading_success') ?? '';
$error = getFlash('grading_error') ?? '';

$sql = "SELECT a.*, c.title as course_title, c.course_code,
        (SELECT COUNT(*) FROM enrollments e WHERE e.course_id = c.id) as enrolled_count
        FROM assignments a
        JOIN courses c ON a.course_id = c.id
        WHERE a.id = ? AND c.professor_id = ?
        LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $assignment_id, $professor_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    setFlash('assignment_error', 'Η εργασία δεν βρέθηκε.');
    redirect('assignments.php');
}

$assignment = $result->fetch_assoc();
$stmt->close();

$submissions_sql = "SELECT s.*, u.username as student_name, u.email as student_email
                    FROM submissions s
                    JOIN users u ON s.student_id = u.id
                    WHERE s.assignment_id = ?
                    ORDER BY s.submitted_at DESC";
$submissions_stmt = $conn->prepare($submissions_sql);
$submissions_stmt->bind_param("i", $assignment_id);
$submissions_stmt->execute();
$submissions_result = $submissions_stmt->get_result();
$submissions = $submissions_result->fetch_all(MYSQLI_ASSOC);
$submissions_stmt->close();

$due_timestamp = strtotime($assignment['due_date']);
$is_overdue = $due_timestamp < time();
$due_date_formatted = date('d/m/Y H:i', $due_timestamp);

$total_submissions = count($submissions);
$graded_count = 0;
$total_grade_sum = 0;

foreach ($submissions as $sub) {
    if ($sub['grade'] !== null) {
        $graded_count++;
        $total_grade_sum += $sub['grade'];
    }
}

$average_grade = $graded_count > 0 ? round($total_grade_sum / $graded_count, 2) : 0;
$grading_percentage = $total_submissions > 0 ? round(($graded_count / $total_submissions) * 100) : 0;
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <?php include '../../../includes/components/head.php'; ?>
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
    <link rel="stylesheet" href="../../assets/css/courses.css">
    <link rel="stylesheet" href="../../assets/css/course-details.css">
    <link rel="stylesheet" href="../../assets/css/forms.css">
    <title><?php echo htmlspecialchars($assignment['title']); ?> - University</title>
</head>
<body>

<?php include '../../../includes/components/navbar.php'; ?>

<main class="dashboard-container">
    <section class="dashboard-welcome">
        <h2><?php echo htmlspecialchars($assignment['title']); ?></h2>
        <p><?php echo htmlspecialchars($assignment['course_code'] . ' - ' . $assignment['course_title']); ?></p>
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

    <div class="actions-bar">
        <a href="assignments.php" class="btn btn-outline">Πίσω στις Εργασίες</a>
        <div class="action-buttons">
            <form action="../../handlers/professor/delete-assignment.php" method="POST" style="display: inline;" onsubmit="return confirm('Είστε σίγουρος ότι θέλετε να διαγράψετε αυτή την εργασία;\n\nΘα διαγραφούν και όλες οι υποβολές των φοιτητών!');">
                <input type="hidden" name="assignment_id" value="<?php echo $assignment_id; ?>">
                <button type="submit" class="btn btn-danger">Διαγραφή Εργασίας</button>
            </form>
        </div>
    </div>

    <section class="course-details-section">
        <div class="detail-card">
            <h3>Πληροφορίες Εργασίας</h3>
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">Deadline:</span>
                    <span class="info-value <?php echo $is_overdue ? 'text-danger' : 'text-success'; ?>">
                        <?php echo $due_date_formatted; ?>
                        <?php if ($is_overdue): ?>
                            <span style="color: #dc3545;">Έληξε</span>
                        <?php endif; ?>
                    </span>
                </div>
                <div class="info-item">
                    <span class="info-label">Μέγιστη Βαθμολογία:</span>
                    <span class="info-value"><?php echo $assignment['max_points']; ?> μονάδες</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Εγγεγραμμένοι Φοιτητές:</span>
                    <span class="info-value"><?php echo $assignment['enrolled_count']; ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Υποβολές:</span>
                    <span class="info-value"><?php echo $total_submissions; ?> / <?php echo $assignment['enrolled_count']; ?></span>
                </div>
            </div>
        </div>

        <?php if ($total_submissions > 0): ?>
            <div class="detail-card">
                <h3>Στατιστικά Βαθμολόγησης</h3>
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">Βαθμολογημένες:</span>
                        <span class="info-value" style="color: <?php echo $grading_percentage == 100 ? '#28a745' : '#ff9800'; ?>">
                            <?php echo $graded_count; ?> / <?php echo $total_submissions; ?> (<?php echo $grading_percentage; ?>%)
                        </span>
                    </div>
                    <?php if ($graded_count > 0): ?>
                        <div class="info-item">
                            <span class="info-label">Μέσος Όρος:</span>
                            <span class="info-value" style="color: #003366; font-weight: 700;">
                                <?php echo $average_grade; ?> / <?php echo $assignment['max_points']; ?>
                            </span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="detail-card">
            <h3>Περιγραφή Εργασίας</h3>
            <p style="line-height: 1.6; white-space: pre-wrap;"><?php echo htmlspecialchars($assignment['description']); ?></p>
        </div>

        <div class="detail-card">
            <h3>Υποβολές Φοιτητών (<?php echo $total_submissions; ?>)</h3>
            
            <?php if (empty($submissions)): ?>
                <div class="empty-state-small">
                    <p>Δεν υπάρχουν υποβολές ακόμα.</p>
                </div>
            <?php else: ?>
                <div class="students-list">
                    <?php foreach ($submissions as $submission): 
                        $has_grade = $submission['grade'] !== null;
                        $submitted_at = date('d/m/Y H:i', strtotime($submission['submitted_at']));
                    ?>
                        <div class="student-item" style="border: 2px solid <?php echo $has_grade ? '#28a745' : '#ff9800'; ?>;">
                            <div class="student-info">
                                <strong style="font-size: 1.1rem;"><?php echo htmlspecialchars($submission['student_name']); ?></strong>
                                <p style="color: #666; margin: 5px 0 0 0;"><?php echo htmlspecialchars($submission['student_email']); ?></p>
                                <p style="color: #666; margin: 5px 0 0 0;"><small>Υποβλήθηκε: <?php echo $submitted_at; ?></small></p>
                            </div>
                            <div class="student-actions">
                                <?php if ($has_grade): ?>
                                    <div style="text-align: center; margin-bottom: 10px;">
                                        <strong style="color: #28a745; font-size: 1.3rem;">
                                            <?php echo $submission['grade']; ?> / <?php echo $assignment['max_points']; ?>
                                        </strong>
                                    </div>
                                <?php else: ?>
                                    <div style="text-align: center; margin-bottom: 10px;">
                                        <strong style="color: #ff9800;">Μη Βαθμολογημένη</strong>
                                    </div>
                                <?php endif; ?>
                                <a href="grade-submission.php?id=<?php echo $submission['id']; ?>" 
                                   class="btn <?php echo $has_grade ? 'btn-secondary' : 'btn-primary'; ?>"
                                   style="width: 100%;">
                                    <?php echo $has_grade ? 'Επεξεργασία Βαθμού' : 'Βαθμολόγηση'; ?>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php include '../../../includes/components/footer.php'; ?>

</body>
</html>
