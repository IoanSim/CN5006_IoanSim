<?php
session_start();
require_once '../../../includes/functions/auth.php';
require_once '../../../includes/functions/validation.php';
require_once '../../../config/database.php';

requireStudent();

$user = getCurrentUser();

$success = getFlash('enrollment_success') ?? '';
$error = getFlash('enrollment_error') ?? '';

$sql = "SELECT c.*, u.username as professor_name 
        FROM courses c 
        JOIN users u ON c.professor_id = u.id 
        ORDER BY c.created_at DESC";
$result = $conn->query($sql);

$student_id = $user['id'];
$enrolled_sql = "SELECT course_id FROM enrollments WHERE student_id = ?";
$stmt = $conn->prepare($enrolled_sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$enrolled_result = $stmt->get_result();

$enrolled_courses = [];
while ($row = $enrolled_result->fetch_assoc()) {
    $enrolled_courses[] = $row['course_id'];
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <?php include '../../../includes/components/head.php'; ?>
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
    <link rel="stylesheet" href="../../assets/css/courses.css">
    <title>Διαθέσιμα Μαθήματα - University</title>
</head>
<body>

<?php include '../../../includes/components/navbar.php'; ?>

<main class="dashboard-container">
    <section class="dashboard-welcome">
        <h2>Διαθέσιμα Μαθήματα</h2>
        <p>Εγγραφείτε στα μαθήματα που σας ενδιαφέρουν</p>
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

    <section class="courses-section">
        <?php if ($result->num_rows > 0): ?>
            <div class="courses-grid">
                <?php while ($course = $result->fetch_assoc()): ?>
                    <?php $is_enrolled = in_array($course['id'], $enrolled_courses); ?>
                    
                    <div class="course-card <?php echo $is_enrolled ? 'enrolled' : ''; ?>">
                        <div class="course-header">
                            <h3><?php echo htmlspecialchars($course['title']); ?></h3>
                            <span class="course-code"><?php echo htmlspecialchars($course['course_code']); ?></span>
                        </div>
                        
                        <div class="course-body">
                            <p class="course-description">
                                <?php echo htmlspecialchars($course['description']); ?>
                            </p>
                            
                            <p class="course-info">
                                <strong>Καθηγητής:</strong> <?php echo htmlspecialchars($course['professor_name']); ?><br>
                                <strong>Εξάμηνο:</strong> <?php echo htmlspecialchars($course['semester']); ?>
                            </p>
                        </div>
                        
                        <div class="course-footer">
                            <?php if ($is_enrolled): ?>
                                <span class="enrolled-badge">Εγγεγραμμένος</span>
                                <a href="my-courses.php" class="btn btn-secondary">Προβολή</a>
                            <?php else: ?>
                                <form action="../../handlers/student/enroll.php" method="POST" style="display: inline;">
                                    <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                                    <button type="submit" class="btn btn-primary">Εγγραφή</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <p>Δεν υπάρχουν διαθέσιμα μαθήματα αυτή τη στιγμή.</p>
            </div>
        <?php endif; ?>
    </section>
</main>

<?php include '../../../includes/components/footer.php'; ?>

</body>
</html>
