<?php
session_start();
require_once '../../../includes/functions/auth.php';
require_once '../../../includes/functions/validation.php';
require_once '../../../config/database.php';

requireStudent();

$user = getCurrentUser();
$student_id = $user['id'];

$success = getFlash('enrollment_success') ?? '';
$error = getFlash('enrollment_error') ?? '';

$sql = "SELECT c.*, u.username as professor_name,
        (SELECT COUNT(*) FROM assignments WHERE course_id = c.id) as assignment_count
        FROM enrollments e
        JOIN courses c ON e.course_id = c.id
        JOIN users u ON c.professor_id = u.id
        WHERE e.student_id = ?
        ORDER BY e.enrolled_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <?php include '../../../includes/components/head.php'; ?>
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
    <link rel="stylesheet" href="../../assets/css/courses.css">
    <title>Τα Μαθήματά μου - University</title>
</head>
<body>

<?php include '../../../includes/components/navbar.php'; ?>

<main class="dashboard-container">
    <section class="dashboard-welcome">
        <h2>Τα Μαθήματά μου</h2>
        <p>Μαθήματα στα οποία είστε εγγεγραμμένος</p>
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
        <a href="courses.php" class="btn btn-outline">Επιστροφή στα Μαθήματά μου</a>
    </div>

    <section class="courses-section">
        <?php if ($result->num_rows > 0): ?>
            <div class="courses-grid">
                <?php while ($course = $result->fetch_assoc()): ?>
                    <div class="course-card enrolled">
                        <div class="course-header">
                            <h3><?php echo htmlspecialchars($course['title']); ?></h3>
                            <span class="course-code"><?php echo htmlspecialchars($course['course_code']); ?></span>
                        </div>
                        
                        <div class="course-body">
                            <p class="course-description">
                                <?php echo htmlspecialchars($course['description']); ?>
                            </p>
                            
                            <div class="course-stats">
                                <div class="stat">
                                    <span class="stat-number"><?php echo $course['assignment_count']; ?></span>
                                    <span class="stat-label">Εργασίες</span>
                                </div>
                            </div>
                            
                            <p class="course-info">
                                <strong>Καθηγητής:</strong> <?php echo htmlspecialchars($course['professor_name']); ?><br>
                                <strong>Εξάμηνο:</strong> <?php echo htmlspecialchars($course['semester']); ?>
                            </p>
                        </div>
                        
                        <div class="course-footer">
                            <a href="course-details.php?id=<?php echo $course['id']; ?>" class="btn btn-secondary">Προβολή Μαθήματος</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <h3>Δεν έχετε εγγραφεί σε μαθήματα ακόμα</h3>
                <p>Δείτε τα διαθέσιμα μαθήματα και εγγραφείτε!</p>
                <a href="courses.php" class="btn btn-primary">Προβολή Διαθέσιμων Μαθημάτων</a>
            </div>
        <?php endif; ?>
    </section>
</main>

<?php include '../../../includes/components/footer.php'; ?>

</body>
</html>
<?php
$stmt->close();
?>
