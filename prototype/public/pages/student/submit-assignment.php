<?php
session_start();
require_once '../../../includes/functions/auth.php';
require_once '../../../includes/functions/validation.php';
require_once '../../../config/database.php';

requireStudent();

$user = getCurrentUser();
$student_id = $user['id'];
$assignment_id = intval($_GET['id'] ?? 0);

$errors = getFlash('submission_errors') ?? [];
$old = getFlash('submission_old') ?? [];
$success = getFlash('submission_success') ?? '';

$sql = "SELECT a.*, c.title as course_title, c.course_code, u.username as professor_name,
        EXISTS(SELECT 1 FROM enrollments e WHERE e.course_id = c.id AND e.student_id = ?) as is_enrolled,
        EXISTS(SELECT 1 FROM submissions s WHERE s.assignment_id = a.id AND s.student_id = ?) as has_submitted
        FROM assignments a
        JOIN courses c ON a.course_id = c.id
        JOIN users u ON c.professor_id = u.id
        WHERE a.id = ?
        LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iii", $student_id, $student_id, $assignment_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    setFlash('assignment_error', 'Η εργασία δεν βρέθηκε.');
    redirect('assignments.php');
}

$assignment = $result->fetch_assoc();
$stmt->close();

if (!$assignment['is_enrolled']) {
    setFlash('assignment_error', 'Δεν είστε εγγεγραμμένος σε αυτό το μάθημα.');
    redirect('assignments.php');
}

if ($assignment['has_submitted']) {
    setFlash('assignment_error', 'Έχετε ήδη υποβάλει αυτή την εργασία.');
    redirect('assignments.php');
}

$due_timestamp = strtotime($assignment['due_date']);
$is_overdue = $due_timestamp < time();

if ($is_overdue) {
    setFlash('assignment_error', 'Η προθεσμία για αυτή την εργασία έχει λήξει.');
    redirect('assignments.php');
}

$due_date_formatted = date('d/m/Y H:i', $due_timestamp);

$submission_text = $old['submission_text'] ?? '';
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <?php include '../../../includes/components/head.php'; ?>
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
    <link rel="stylesheet" href="../../assets/css/courses.css">
    <link rel="stylesheet" href="../../assets/css/forms.css">
    <title>Υποβολή Εργασίας - University</title>
</head>
<body>

<?php include '../../../includes/components/navbar.php'; ?>

<main class="dashboard-container">
    <section class="dashboard-welcome">
        <h2>Υποβολή Εργασίας</h2>
        <p><?php echo htmlspecialchars($assignment['title']); ?></p>
    </section>

    <div class="form-container">
        <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 30px;">
            <h3 style="margin-top: 0; color: #003366;">Πληροφορίες Εργασίας</h3>
            <p><strong>Μάθημα:</strong> <?php echo htmlspecialchars($assignment['course_code'] . ' - ' . $assignment['course_title']); ?></p>
            <p><strong>Καθηγητής:</strong> <?php echo htmlspecialchars($assignment['professor_name']); ?></p>
            <p><strong>Deadline:</strong> <span class="text-success"><?php echo $due_date_formatted; ?></span></p>
            <p><strong>Βαθμολογία:</strong> <?php echo $assignment['max_points']; ?> μονάδες</p>
            <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #ddd;">
                <strong>Περιγραφή:</strong>
                <p style="margin-top: 10px; line-height: 1.6;"><?php echo nl2br(htmlspecialchars($assignment['description'])); ?></p>
            </div>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="error-messages">
                <ul>
                    <?php foreach ($errors as $err): ?>
                        <li><?php echo htmlspecialchars($err); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="success-messages">
                <p><?php echo htmlspecialchars($success); ?></p>
                <a href="assignments.php" class="btn btn-secondary">Προβολή Εργασιών</a>
            </div>
        <?php endif; ?>

        <form action="../../handlers/student/submit-assignment.php" method="POST" enctype="multipart/form-data" class="course-form">
            <input type="hidden" name="assignment_id" value="<?php echo $assignment_id; ?>">

            <div class="form-group">
                <label for="submission_text">Κείμενο Υποβολής *</label>
                <textarea 
                    id="submission_text" 
                    name="submission_text" 
                    rows="10"
                    placeholder="Γράψτε την απάντησή σας εδώ..."
                    required
                ><?php echo htmlspecialchars($submission_text); ?></textarea>
            </div>

            <div class="form-group">
                <label for="file">Αρχείο (Προαιρετικό)</label>
                <input 
                    type="file" 
                    id="file" 
                    name="file"
                    accept=".pdf,.doc,.docx,.txt,.zip,.rar"
                >
                <small>Επιτρέπονται: PDF, DOC, DOCX, TXT, ZIP, RAR (Max 10MB)</small>
            </div>

            <div class="form-actions">
                <a href="assignments.php" class="btn btn-outline">Ακύρωση</a>
                <button type="submit" class="btn btn-primary">Υποβολή Εργασίας</button>
            </div>
        </form>
    </div>
</main>

<?php include '../../../includes/components/footer.php'; ?>

</body>
</html>
