<?php
session_start();
require_once '../../../includes/functions/auth.php';
require_once '../../../includes/functions/validation.php';
require_once '../../../config/database.php';

requireStudent();

$user = getCurrentUser();
$student_id = $user['id'];

$sql = "SELECT s.grade, s.submitted_at, s.graded_at,
        a.title as assignment_title, a.max_points,
        c.title as course_title, c.course_code
        FROM submissions s
        JOIN assignments a ON s.assignment_id = a.id
        JOIN courses c ON a.course_id = c.id
        WHERE s.student_id = ? AND s.grade IS NOT NULL
        ORDER BY s.graded_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
$grades = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <?php include '../../../includes/components/head.php'; ?>
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
    <link rel="stylesheet" href="../../assets/css/courses.css">
    <link rel="stylesheet" href="../../assets/css/course-details.css">
    <title>Βαθμολογίες - University</title>
</head>
<body>

<?php include '../../../includes/components/navbar.php'; ?>

<main class="dashboard-container">
    <section class="dashboard-welcome">
        <h2>Οι Βαθμολογίες μου</h2>
        <p>Προβολή βαθμών από τις εργασίες σας</p>
    </section>

    <div class="actions-bar">
        <a href="../dashboard.php" class="btn btn-outline">Πίσω στο Dashboard</a>
    </div>

    <?php if (empty($grades)): ?>
        <div class="empty-state">
            <i class="fas fa-graduation-cap" style="font-size: 4rem; color: #ccc; margin-bottom: 20px;"></i>
            <h3>Δεν υπάρχουν βαθμολογίες ακόμα</h3>
            <p>Δεν έχετε βαθμολογημένες εργασίες ακόμα.</p>
            <a href="assignments.php" class="btn btn-primary">Προβολή Εργασιών</a>
        </div>
    <?php else: ?>
        <section class="course-details-section">
            <div class="detail-card">
                <h3>Ιστορικό Βαθμολογιών</h3>
                <div class="students-list">
                    <?php foreach ($grades as $grade): 
                        $graded_at = date('d/m/Y H:i', strtotime($grade['graded_at']));
                        $percentage = round(($grade['grade'] / $grade['max_points']) * 100, 2);
                        $color = $percentage >= 50 ? '#28a745' : '#dc3545';
                    ?>
                        <div class="student-item" style="border: 2px solid <?php echo $color; ?>;">
                            <div class="student-info">
                                <strong style="font-size: 1.1rem; color: #003366;"><?php echo htmlspecialchars($grade['assignment_title']); ?></strong>
                                <p style="color: #666; margin: 5px 0;">
                                    <strong><?php echo htmlspecialchars($grade['course_code']); ?></strong> - <?php echo htmlspecialchars($grade['course_title']); ?>
                                </p>
                                <p style="color: #666; margin: 5px 0 0 0;"><small>Βαθμολογήθηκε: <?php echo $graded_at; ?></small></p>
                            </div>
                            <div class="student-actions" style="text-align: center;">
                                <div style="padding: 20px; background: white; border-radius: 8px; border: 2px solid <?php echo $color; ?>;">
                                    <div style="font-size: 2rem; font-weight: 700; color: <?php echo $color; ?>;">
                                        <?php echo $grade['grade']; ?> / <?php echo $grade['max_points']; ?>
                                    </div>
                                    <div style="margin-top: 5px; color: <?php echo $color; ?>; font-weight: 600;">
                                        <?php echo $percentage; ?>%
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>
</main>

<?php include '../../../includes/components/footer.php'; ?>

</body>
</html>
