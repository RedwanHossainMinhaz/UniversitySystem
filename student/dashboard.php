<?php
/**
 * =====================================================
 * Student Dashboard
 * Shows student profile + assigned teacher details (JOIN)
 * =====================================================
 */
require_once __DIR__ . '/../config/database.php';

// ---- Access control ----
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header('Location: ../auth/login.php');
    exit;
}

$student_id = $_SESSION['student_id'];

// ---- Fetch student profile + assigned teacher using JOIN ----
$stmt = $pdo->prepare(
    "SELECT s.student_id, s.full_name AS student_name, s.email AS student_email,
            s.phone, s.department AS student_department, s.semester,
            t.teacher_id, t.full_name AS teacher_name, t.email AS teacher_email,
            t.department AS teacher_department, t.designation
     FROM students s
     JOIN teachers t ON s.teacher_id = t.teacher_id
     WHERE s.student_id = :sid
     LIMIT 1"
);
$stmt->execute(['sid' => $student_id]);
$data = $stmt->fetch();

if (!$data) {
    header('Location: ../auth/logout.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard - University System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">University Management System</a>
        <div class="d-flex">
            <span class="navbar-text text-white me-3">
                Welcome, <?php echo htmlspecialchars($data['student_name']); ?> (Student)
            </span>
            <a href="../auth/logout.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container dashboard-card">

    <div class="profile-box">
        <h4>Student Profile</h4>
        <hr>
        <div class="row">
            <div class="col-md-6"><strong>Student ID:</strong> <?php echo htmlspecialchars($data['student_id']); ?></div>
            <div class="col-md-6"><strong>Full Name:</strong> <?php echo htmlspecialchars($data['student_name']); ?></div>
            <div class="col-md-6 mt-2"><strong>Email:</strong> <?php echo htmlspecialchars($data['student_email']); ?></div>
            <div class="col-md-6 mt-2"><strong>Phone:</strong> <?php echo htmlspecialchars($data['phone']); ?></div>
            <div class="col-md-6 mt-2"><strong>Department:</strong> <?php echo htmlspecialchars($data['student_department']); ?></div>
            <div class="col-md-6 mt-2"><strong>Semester:</strong> <?php echo htmlspecialchars($data['semester']); ?></div>
        </div>
    </div>

    <div class="profile-box">
        <h4>Assigned Teacher</h4>
        <hr>
        <div class="row">
            <div class="col-md-6"><strong>Teacher ID:</strong> <?php echo htmlspecialchars($data['teacher_id']); ?></div>
            <div class="col-md-6"><strong>Full Name:</strong> <?php echo htmlspecialchars($data['teacher_name']); ?></div>
            <div class="col-md-6 mt-2"><strong>Email:</strong> <?php echo htmlspecialchars($data['teacher_email']); ?></div>
            <div class="col-md-6 mt-2"><strong>Department:</strong> <?php echo htmlspecialchars($data['teacher_department']); ?></div>
            <div class="col-md-6 mt-2"><strong>Designation:</strong> <?php echo htmlspecialchars($data['designation']); ?></div>
        </div>
    </div>

</div>

<div class="footer">&copy; <?php echo date('Y'); ?> University Teacher-Student Management System</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
