<?php
session_start();
require_once '../../../includes/functions/auth.php';
require_once '../../../includes/functions/validation.php';
require_once '../../../config/database.php';

requireProfessor();

$user = getCurrentUser();
$professor_id = $user['id'];
$course_id = intval($_GET['id'] ?? 0);

$success = getFlash('course_success') ?? '';
$error = getFlash('course_error') ?? '';

$sql = "SELECT c.* FROM courses c WHERE c.id = ? AND c.professor_id = ? LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $course_id, $professor_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    setFlash('course_error', 'Το μάθημα δεν βρέθηκε ή δεν έχετε πρόσβαση σε αυτό.');
    redirect('courses.php');
}

$course = $result->fetch_assoc();
$stmt->close();

$sql = "SELECT u.id, u.username, u.email, e.enrolled_at 
        FROM enrollments e 
        JOIN users u ON e.student_id = u.id 
        WHERE e.course_id = ? 
        ORDER BY e.enrolled_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $course_id);
$stmt->execute();
$students_result = $stmt->get_result();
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
        <a href="courses.php" class="btn btn-outline">Πίσω στα Μαθήματα</a>
        <div class="action-buttons">
            <a href="edit-course.php?id=<?php echo $course['id']; ?>" class="btn btn-secondary">Επεξεργασία</a>
            <form action="../../handlers/professor/delete-course.php" method="POST" style="display: inline;" onsubmit="return confirm('ΠΡΟΣΟΧΗ: Θα διαγραφούν όλες οι εγγραφές φοιτητών και τα δεδομένα του μαθήματος!\n\nΕίστε σίγουρος ότι θέλετε να διαγράψετε το μάθημα;');">
                <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                <button type="submit" class="btn btn-danger">Διαγραφή Μαθήματος</button>
            </form>
        </div>
    </div>

    <section class="course-details-section">
        <div class="detail-card">
            <h3>Περιγραφή Μαθήματος</h3>
            <p><?php echo nl2br(htmlspecialchars($course['description'])); ?></p>
        </div>

        <div class="detail-card">
            <h3>Στατιστικά</h3>
            <div class="stats-grid">
                <div class="stat-item">
                    <span class="stat-value"><?php echo $students_result->num_rows; ?></span>
                    <span class="stat-label">Εγγεγραμμένοι Φοιτητές</span>
                </div>
                <div class="stat-item">
                    <span class="stat-value">0</span>
                    <span class="stat-label">Εργασίες</span>
                </div>
            </div>
        </div>

        <div class="detail-card">
            <h3>Εγγεγραμμένοι Φοιτητές (<?php echo $students_result->num_rows; ?>)</h3>
            
            <?php if ($students_result->num_rows > 0): ?>
                <div class="students-table-container">
                    <table class="students-table">
                        <thead>
                            <tr>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Ημερομηνία Εγγραφής</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($student = $students_result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($student['username']); ?></td>
                                    <td><?php echo htmlspecialchars($student['email']); ?></td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($student['enrolled_at'])); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state-small">
                    <p>Δεν υπάρχουν εγγεγραμμένοι φοιτητές ακόμα.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php include '../../../includes/components/footer.php'; ?>

</body>
</html>
<?php
$stmt->close();
?>
