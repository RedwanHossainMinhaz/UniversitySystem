<?php
/**
 * =====================================================
 * Teacher Dashboard
 * Shows teacher profile + list of assigned students (JOIN)
 * =====================================================
 */
require_once __DIR__ . '/../config/database.php';

// ---- Access control ----
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'teacher') {
    header('Location: ../auth/login.php');
    exit;
}

$teacher_id = $_SESSION['teacher_id'];

// ---- Fetch teacher profile ----
$stmt = $pdo->prepare("SELECT * FROM teachers WHERE teacher_id = :tid LIMIT 1");
$stmt->execute(['tid' => $teacher_id]);
$teacher = $stmt->fetch();

if (!$teacher) {
    // Session refers to a teacher that no longer exists
    header('Location: ../auth/logout.php');
    exit;
}

// ---- Fetch assigned students using JOIN ----
$stmt = $pdo->prepare(
    "SELECT s.student_id, s.full_name, s.email, s.phone, s.department, s.semester
     FROM students s
     JOIN teachers t ON s.teacher_id = t.teacher_id
     WHERE t.teacher_id = :tid
     ORDER BY s.full_name ASC"
);
$stmt->execute(['tid' => $teacher_id]);
$students = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Teacher Dashboard - University System</title>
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
                Welcome, <?php echo htmlspecialchars($teacher['full_name']); ?> (Teacher)
            </span>
            <a href="../auth/logout.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container dashboard-card">

    <div class="profile-box">
        <h4>Teacher Profile</h4>
        <hr>
        <div class="row">
            <div class="col-md-6"><strong>Teacher ID:</strong> <?php echo htmlspecialchars($teacher['teacher_id']); ?></div>
            <div class="col-md-6"><strong>Full Name:</strong> <?php echo htmlspecialchars($teacher['full_name']); ?></div>
            <div class="col-md-6 mt-2"><strong>Email:</strong> <?php echo htmlspecialchars($teacher['email']); ?></div>
            <div class="col-md-6 mt-2"><strong>Department:</strong> <?php echo htmlspecialchars($teacher['department']); ?></div>
            <div class="col-md-6 mt-2"><strong>Designation:</strong> <?php echo htmlspecialchars($teacher['designation']); ?></div>
        </div>
    </div>

    <div class="profile-box">
        <h4>Assigned Students (<?php echo count($students); ?>)</h4>
        <hr>
        <?php if (empty($students)): ?>
            <p class="text-muted">No students are currently assigned to you.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Department</th>
                            <th>Semester</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $s): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($s['student_id']); ?></td>
                                <td><?php echo htmlspecialchars($s['full_name']); ?></td>
                                <td><?php echo htmlspecialchars($s['email']); ?></td>
                                <td><?php echo htmlspecialchars($s['phone']); ?></td>
                                <td><?php echo htmlspecialchars($s['department']); ?></td>
                                <td><?php echo htmlspecialchars($s['semester']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

</div>

<div class="footer">&copy; <?php echo date('Y'); ?> University Teacher-Student Management System</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
