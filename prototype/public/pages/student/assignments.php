<?php
session_start();
require_once '../../../includes/functions/auth.php';
require_once '../../../includes/functions/validation.php';
require_once '../../../config/database.php';

requireStudent();

$user = getCurrentUser();
$student_id = $user['id'];

$success = getFlash('assignment_success') ?? '';
$error = getFlash('assignment_error') ?? '';

$sql = "SELECT a.*, c.title as course_title, c.course_code,
        s.id as submission_id, s.submitted_at, s.grade,
        u.username as professor_name
        FROM assignments a
        JOIN courses c ON a.course_id = c.id
        JOIN enrollments e ON e.course_id = c.id AND e.student_id = ?
        JOIN users u ON c.professor_id = u.id
        LEFT JOIN submissions s ON s.assignment_id = a.id AND s.student_id = ?
        ORDER BY a.due_date ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $student_id, $student_id);
$stmt->execute();
$result = $stmt->get_result();
$assignments = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$pending_assignments = [];
$completed_assignments = [];

foreach ($assignments as $assignment) {
    if ($assignment['submission_id']) {
        $completed_assignments[] = $assignment;
    } else {
        $pending_assignments[] = $assignment;
    }
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <?php include '../../../includes/components/head.php'; ?>
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
    <link rel="stylesheet" href="../../assets/css/courses.css">
    <link rel="stylesheet" href="../../assets/css/forms.css">
    <title>Οι Εργασίες μου - University</title>
</head>
<body>

<?php include '../../../includes/components/navbar.php'; ?>

<main class="dashboard-container">
    <section class="dashboard-welcome">
        <h2>Οι Εργασίες μου</h2>
        <p>Προβολή και υποβολή εργασιών από τα μαθήματά σας</p>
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
        <a href="../dashboard.php" class="btn btn-outline">Πίσω στο Dashboard</a>
    </div>

    <?php if (empty($assignments)): ?>
        <div class="empty-state">
            <i class="fas fa-tasks" style="font-size: 4rem; color: #ccc; margin-bottom: 20px;"></i>
            <h3>Δεν υπάρχουν εργασίες ακόμα</h3>
            <p>Δεν έχετε εγγραφεί σε μαθήματα ή δεν έχουν ανατεθεί εργασίες.</p>
            <a href="courses.php" class="btn btn-primary">Εγγραφή σε Μάθημα</a>
        </div>
    <?php else: ?>
        <?php if (!empty($pending_assignments)): ?>
            <section class="courses-section">
                <h3 style="color: #003366; margin-bottom: 20px;">📝 Εκκρεμείς Εργασίες</h3>
                <div class="courses-grid">
                    <?php foreach ($pending_assignments as $assignment): 
                        $due_timestamp = strtotime($assignment['due_date']);
                        $is_overdue = $due_timestamp < time();
                        $due_date_formatted = date('d/m/Y H:i', $due_timestamp);
                        $time_left = $due_timestamp - time();
                        $days_left = floor($time_left / (60 * 60 * 24));
                        $hours_left = floor(($time_left % (60 * 60 * 24)) / (60 * 60));
                    ?>
                        <div class="course-card <?php echo $is_overdue ? '' : 'pending-assignment'; ?>">
                            <div class="course-header">
                                <h3><?php echo htmlspecialchars($assignment['title']); ?></h3>
                                <span class="course-code"><?php echo htmlspecialchars($assignment['course_code']); ?></span>
                            </div>
                            <div class="course-info">
                                <p><strong>Μάθημα:</strong> <?php echo htmlspecialchars($assignment['course_title']); ?></p>
                                <p><strong>Καθηγητής:</strong> <?php echo htmlspecialchars($assignment['professor_name']); ?></p>
                                <p><strong>Deadline:</strong> 
                                    <span class="<?php echo $is_overdue ? 'text-danger' : 'text-success'; ?>">
                                        <?php echo $due_date_formatted; ?>
                                        <?php if ($is_overdue): ?>
                                            <br><span style="color: #dc3545;">Έληξε</span>
                                        <?php elseif ($days_left < 2): ?>
                                            <br><span style="color: #ff9800;"><?php echo $days_left > 0 ? "$days_left ημέρες" : "$hours_left ώρες"; ?> απομένουν</span>
                                        <?php endif; ?>
                                    </span>
                                </p>
                                <p><strong>Βαθμολογία:</strong> <?php echo $assignment['max_points']; ?> μονάδες</p>
                            </div>

                            <div class="course-footer">
                                <?php if ($is_overdue): ?>
                                    <span class="enrolled-badge" style="background: #999;">Έληξε</span>
                                <?php else: ?>
                                    <a href="submit-assignment.php?id=<?php echo $assignment['id']; ?>" class="btn btn-primary" style="flex: 1;">Υποβολή Εργασίας</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <?php if (!empty($completed_assignments)): ?>
            <section class="courses-section" style="margin-top: 50px;">
                <h3 style="color: #003366; margin-bottom: 20px;">Υποβληθείσες Εργασίες</h3>
                <div class="courses-grid">
                    <?php foreach ($completed_assignments as $assignment): 
                        $due_timestamp = strtotime($assignment['due_date']);
                        $due_date_formatted = date('d/m/Y H:i', $due_timestamp);
                        $submitted_at_formatted = date('d/m/Y H:i', strtotime($assignment['submitted_at']));
                        $has_grade = $assignment['grade'] !== null;
                    ?>
                        <div class="course-card enrolled">
                            <div class="course-header">
                                <h3><?php echo htmlspecialchars($assignment['title']); ?></h3>
                                <span class="course-code"><?php echo htmlspecialchars($assignment['course_code']); ?></span>
                            </div>
                            <div class="course-info">
                                <p><strong>Μάθημα:</strong> <?php echo htmlspecialchars($assignment['course_title']); ?></p>
                                <p><strong>Καθηγητής:</strong> <?php echo htmlspecialchars($assignment['professor_name']); ?></p>
                                <p><strong>Υποβλήθηκε:</strong> <?php echo $submitted_at_formatted; ?></p>
                                <?php if ($has_grade): ?>
                                    <p><strong>Βαθμός:</strong> 
                                        <span style="color: #28a745; font-size: 1.2rem; font-weight: 700;">
                                            <?php echo $assignment['grade']; ?> / <?php echo $assignment['max_points']; ?>
                                        </span>
                                    </p>
                                <?php else: ?>
                                    <p><strong>Κατάσταση:</strong> <span style="color: #ff9800;">Σε αναμονή βαθμολόγησης</span></p>
                                <?php endif; ?>
                            </div>

                            <div class="course-footer">
                                <a href="view-submission.php?id=<?php echo $assignment['submission_id']; ?>" class="btn btn-secondary">Προβολή Υποβολής</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>
    <?php endif; ?>
</main>

<?php include '../../../includes/components/footer.php'; ?>

</body>
</html>
