<?php
session_start();
require_once '../../../includes/functions/auth.php';
require_once '../../../includes/functions/validation.php';
require_once '../../../config/database.php';

requireStudent();

$user = getCurrentUser();
$student_id = $user['id'];
$course_id = intval($_GET['id'] ?? 0);

$success = getFlash('course_success') ?? '';
$error = getFlash('course_error') ?? '';

$sql = "SELECT c.*, u.username as professor_name, u.email as professor_email,
        EXISTS(SELECT 1 FROM enrollments WHERE course_id = c.id AND student_id = ?) as is_enrolled
        FROM courses c 
        JOIN users u ON c.professor_id = u.id 
        WHERE c.id = ? 
        LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $student_id, $course_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    setFlash('enrollment_error', 'Το μάθημα δεν βρέθηκε.');
    redirect('courses.php');
}

$course = $result->fetch_assoc();
$is_enrolled = $course['is_enrolled'];
$stmt->close();

$assignments = [];
if ($is_enrolled) {
    $assignments_sql = "SELECT a.*, 
                        s.id as submission_id, s.grade, s.submitted_at
                        FROM assignments a
                        LEFT JOIN submissions s ON s.assignment_id = a.id AND s.student_id = ?
                        WHERE a.course_id = ?
                        ORDER BY a.due_date ASC";
    $assignments_stmt = $conn->prepare($assignments_sql);
    $assignments_stmt->bind_param("ii", $student_id, $course_id);
    $assignments_stmt->execute();
    $assignments_result = $assignments_stmt->get_result();
    $assignments = $assignments_result->fetch_all(MYSQLI_ASSOC);
    $assignments_stmt->close();
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <?php include '../../../includes/components/head.php'; ?>
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
    <link rel="stylesheet" href="../../assets/css/courses.css">
    <link rel="stylesheet" href="../../assets/css/course-details.css">
    <title><?php echo htmlspecialchars($course['title']); ?> - University</title>
</head>
<body>

<?php include '../../../includes/components/navbar.php'; ?>

<main class="dashboard-container">
    <section class="dashboard-welcome">
        <h2><?php echo htmlspecialchars($course['title']); ?></h2>
        <p>Κωδικός: <strong><?php echo htmlspecialchars($course['course_code']); ?></strong> | Εξάμηνο: <strong><?php echo htmlspecialchars($course['semester']); ?></strong></p>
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
        <a href="<?php echo $is_enrolled ? 'my-courses.php' : 'courses.php'; ?>" class="btn btn-outline">Πίσω</a>
        <?php if (!$is_enrolled): ?>
            <form action="../../handlers/student/enroll.php" method="POST" style="display: inline;">
                <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                <button type="submit" class="btn btn-primary">Εγγραφή στο Μάθημα</button>
            </form>
        <?php else: ?>
            <span class="enrolled-badge-large">Εγγεγραμμένος</span>
        <?php endif; ?>
    </div>

    <section class="course-details-section">
        <div class="detail-card">
            <h3>Περιγραφή Μαθήματος</h3>
            <p><?php echo nl2br(htmlspecialchars($course['description'])); ?></p>
        </div>

        <div class="detail-card">
            <h3>Πληροφορίες Μαθήματος</h3>
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">Καθηγητής:</span>
                    <span class="info-value"><?php echo htmlspecialchars($course['professor_name']); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Email Καθηγητή:</span>
                    <span class="info-value"><?php echo htmlspecialchars($course['professor_email']); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Εξάμηνο:</span>
                    <span class="info-value"><?php echo htmlspecialchars($course['semester']); ?></span>
                </div>
                
            </div>
        </div>

        <?php if ($is_enrolled): ?>
            <div class="detail-card">
                <h3>Εργασίες του Μαθήματος (<?php echo count($assignments); ?>)</h3>
                
                <?php if (empty($assignments)): ?>
                    <div class="empty-state-small">
                        <p>Δεν υπάρχουν εργασίες ακόμα.</p>
                    </div>
                <?php else: ?>
                    <div class="students-list">
                        <?php foreach ($assignments as $assignment): 
                            $due_timestamp = strtotime($assignment['due_date']);
                            $is_overdue = $due_timestamp < time();
                            $due_date_formatted = date('d/m/Y H:i', $due_timestamp);
                            $has_submitted = $assignment['submission_id'] !== null;
                            $has_grade = $assignment['grade'] !== null;
                            
                            // Status
                            if ($has_grade) {
                                $status_text = 'Βαθμολογημένη';
                                $status_color = '#28a745';
                            } elseif ($has_submitted) {
                                $status_text = 'Υποβλήθηκε';
                                $status_color = '#ff9800';
                            } elseif ($is_overdue) {
                                $status_text = 'Έληξε';
                                $status_color = '#dc3545';
                            } else {
                                $status_text = 'Εκκρεμής';
                                $status_color = '#007bff';
                            }
                        ?>
                            <div class="student-item" style="border: 2px solid <?php echo $status_color; ?>;">
                                <div class="student-info">
                                    <strong style="font-size: 1.1rem; color: #003366;"><?php echo htmlspecialchars($assignment['title']); ?></strong>
                                    <p style="color: #666; margin: 5px 0;">
                                        <strong>Deadline:</strong> 
                                        <span class="<?php echo $is_overdue ? 'text-danger' : 'text-success'; ?>">
                                            <?php echo $due_date_formatted; ?>
                                        </span>
                                    </p>
                                    <p style="color: #666; margin: 5px 0;">
                                        <strong>Βαθμολογία:</strong> <?php echo $assignment['max_points']; ?> μονάδες
                                    </p>
                                    <p style="margin: 5px 0;">
                                        <strong>Κατάσταση:</strong> 
                                        <span style="color: <?php echo $status_color; ?>; font-weight: 600;">
                                            <?php echo $status_text; ?>
                                        </span>
                                    </p>
                                    <?php if ($has_grade): ?>
                                        <p style="margin: 5px 0;">
                                            <strong>Βαθμός:</strong> 
                                            <span style="color: #28a745; font-size: 1.1rem; font-weight: 700;">
                                                <?php echo $assignment['grade']; ?> / <?php echo $assignment['max_points']; ?>
                                            </span>
                                        </p>
                                    <?php endif; ?>
                                </div>
                                <div class="student-actions">
                                    <?php if ($has_submitted): ?>
                                        <a href="view-submission.php?id=<?php echo $assignment['submission_id']; ?>" 
                                           class="btn btn-secondary" 
                                           style="width: 100%;">
                                            Προβολή Υποβολής
                                        </a>
                                    <?php elseif (!$is_overdue): ?>
                                        <a href="submit-assignment.php?id=<?php echo $assignment['id']; ?>" 
                                           class="btn btn-primary" 
                                           style="width: 100%;">
                                            Υποβολή Εργασίας
                                        </a>
                                    <?php else: ?>
                                        <span class="enrolled-badge" style="background: #999; width: 100%; text-align: center;">
                                            Έληξε
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </section>
</main>

<?php include '../../../includes/components/footer.php'; ?>

</body>
</html>
