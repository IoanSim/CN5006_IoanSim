<?php
session_start();
require_once '../../../includes/functions/auth.php';
require_once '../../../includes/functions/validation.php';
require_once '../../../config/database.php';

requireProfessor();

$user = getCurrentUser();
$professor_id = $user['id'];

$success = getFlash('assignment_success') ?? '';
$error = getFlash('assignment_error') ?? '';

$sql = "SELECT a.*, c.title as course_title, c.course_code,
        (SELECT COUNT(*) FROM submissions s WHERE s.assignment_id = a.id) as submission_count,
        (SELECT COUNT(*) FROM enrollments e WHERE e.course_id = c.id) as enrolled_count,
        (SELECT COUNT(*) FROM submissions s WHERE s.assignment_id = a.id AND s.grade IS NOT NULL) as graded_count
        FROM assignments a
        JOIN courses c ON a.course_id = c.id
        WHERE c.professor_id = ?
        ORDER BY a.due_date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $professor_id);
$stmt->execute();
$result = $stmt->get_result();
$assignments = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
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
        <p>Διαχείριση και παρακολούθηση εργασιών</p>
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
        <a href="create-assignment.php" class="btn btn-primary">+ Δημιουργία Εργασίας</a>
    </div>

    <?php if (empty($assignments)): ?>
        <div class="empty-state">
            <i class="fas fa-file-alt" style="font-size: 4rem; color: #ccc; margin-bottom: 20px;"></i>
            <h3>Δεν έχετε δημιουργήσει εργασίες ακόμα</h3>
            <a href="create-assignment.php" class="btn btn-primary">Δημιουργία Εργασίας</a>
        </div>
    <?php else: ?>
        <div class="courses-grid">
            <?php foreach ($assignments as $assignment): 
                $due_timestamp = strtotime($assignment['due_date']);
                $is_overdue = $due_timestamp < time();
                $due_date_formatted = date('d/m/Y H:i', $due_timestamp);
                
                $grading_percentage = $assignment['submission_count'] > 0 
                    ? round(($assignment['graded_count'] / $assignment['submission_count']) * 100) 
                    : 0;
            ?>
                <div class="course-card">
                    <div class="course-header">
                        <h3><?php echo htmlspecialchars($assignment['title']); ?></h3>
                        <span class="course-code"><?php echo htmlspecialchars($assignment['course_code']); ?></span>
                    </div>
                    <div class="course-info">
                        <p><strong>Μάθημα:</strong> <?php echo htmlspecialchars($assignment['course_title']); ?></p>
                        <p><strong>Deadline:</strong> 
                            <span class="<?php echo $is_overdue ? 'text-danger' : 'text-success'; ?>">
                                <?php echo $due_date_formatted; ?>
                                <?php if ($is_overdue): ?>
                                    <span style="color: #dc3545;">Έληξε</span>
                                <?php endif; ?>
                            </span>
                        </p>
                        <p><strong>Μέγιστη Βαθμολογία:</strong> <?php echo $assignment['max_points']; ?> μονάδες</p>
                    </div>
                    
                    <div class="assignment-stats">
                        <div class="stat-item">
                            <span class="stat-value"><?php echo $assignment['submission_count']; ?></span>
                            <span class="stat-label">Υποβολές</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-value"><?php echo $assignment['enrolled_count']; ?></span>
                            <span class="stat-label">Φοιτητές</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-value" style="color: <?php echo $grading_percentage == 100 ? '#28a745' : '#ffc107'; ?>">
                                <?php echo $grading_percentage; ?>%
                            </span>
                            <span class="stat-label">Βαθμολογημένες</span>
                        </div>
                    </div>

                    <div class="course-footer">
                        <a href="assignment-details.php?id=<?php echo $assignment['id']; ?>" class="btn btn-secondary">Προβολή & Βαθμολόγηση</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<?php include '../../../includes/components/footer.php'; ?>

</body>
</html>
