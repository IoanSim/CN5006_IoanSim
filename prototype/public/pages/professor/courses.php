<?php
session_start();
require_once '../../../includes/functions/auth.php';
require_once '../../../includes/functions/validation.php';
require_once '../../../config/database.php';

requireProfessor();

$user = getCurrentUser();
$professor_id = $user['id'];

$success = getFlash('course_success') ?? '';

$sql = "SELECT c.*, 
        (SELECT COUNT(*) FROM enrollments e WHERE e.course_id = c.id) as student_count,
        (SELECT COUNT(*) FROM assignments a WHERE a.course_id = c.id) as assignment_count
        FROM courses c 
        WHERE c.professor_id = ? 
        ORDER BY c.created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $professor_id);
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
        <p>Διαχείριση και παρακολούθηση των μαθημάτων σας</p>
    </section>

    <?php if ($success): ?>
        <div class="success-message">
            <p><?php echo htmlspecialchars($success); ?></p>
        </div>
    <?php endif; ?>

    <div class="actions-bar">
        <a href="create-course.php" class="btn btn-primary">+ Δημιουργία Νέου Μαθήματος</a>
    </div>

    <section class="courses-section">
        <?php if ($result->num_rows > 0): ?>
            <div class="courses-grid">
                <?php while ($course = $result->fetch_assoc()): ?>
                    <div class="course-card professor-view">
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
                                    <span class="stat-number"><?php echo $course['student_count']; ?></span>
                                    <span class="stat-label">Φοιτητές</span>
                                </div>
                                <div class="stat">
                                    <span class="stat-number"><?php echo $course['assignment_count']; ?></span>
                                    <span class="stat-label">Εργασίες</span>
                                </div>
                            </div>
                            
                            <p class="course-info">
                                <strong>Εξάμηνο:</strong> <?php echo htmlspecialchars($course['semester']); ?>
                            </p>
                        </div>
                        
                        <div class="course-footer">
                            <a href="course-details.php?id=<?php echo $course['id']; ?>" class="btn btn-secondary">Διαχείριση</a>
                            <a href="assignments.php?course_id=<?php echo $course['id']; ?>" class="btn btn-outline">Εργασίες</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <h3>Δεν έχετε δημιουργήσει μαθήματα ακόμα</h3>
                <a href="create-course.php" class="btn btn-primary">Δημιουργία Μαθήματος</a>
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
