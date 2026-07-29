<?php
/**
 * =====================================================
 * Student Registration
 * Teacher dropdown is loaded dynamically from the teachers table
 * =====================================================
 */
require_once __DIR__ . '/../config/database.php';

$errors  = [];
$success = false;

$old = [
    'student_id' => '',
    'full_name'  => '',
    'email'      => '',
    'phone'      => '',
    'department' => '',
    'semester'   => '',
    'teacher_id' => '',
];

// ---- Load teachers for dropdown ----
$teachers = $pdo->query("SELECT teacher_id, full_name, department FROM teachers ORDER BY full_name ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $student_id        = trim($_POST['student_id'] ?? '');
    $full_name         = trim($_POST['full_name'] ?? '');
    $email             = trim($_POST['email'] ?? '');
    $phone             = trim($_POST['phone'] ?? '');
    $department        = trim($_POST['department'] ?? '');
    $semester          = trim($_POST['semester'] ?? '');
    $teacher_id        = trim($_POST['teacher_id'] ?? '');
    $password          = $_POST['password'] ?? '';
    $confirm_password  = $_POST['confirm_password'] ?? '';

    $old = compact('student_id', 'full_name', 'email', 'phone', 'department', 'semester', 'teacher_id');

    // ---- Validation ----
    if ($student_id === '' || $full_name === '' || $email === '' || $phone === '' ||
        $department === '' || $semester === '' || $teacher_id === '' ||
        $password === '' || $confirm_password === '') {
        $errors[] = 'All fields are required.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (!preg_match('/^[0-9+\-\s]{6,20}$/', $phone)) {
        $errors[] = 'Please enter a valid phone number.';
    }

    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters long.';
    }

    if ($password !== $confirm_password) {
        $errors[] = 'Password and Confirm Password do not match.';
    }

    // ---- Validate selected teacher exists ----
    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT teacher_id FROM teachers WHERE teacher_id = :tid");
        $stmt->execute(['tid' => $teacher_id]);
        if (!$stmt->fetch()) {
            $errors[] = 'Please select a valid teacher.';
        }
    }

    // ---- Check duplicates ----
    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT student_id FROM students WHERE student_id = :sid OR email = :email");
        $stmt->execute(['sid' => $student_id, 'email' => $email]);
        if ($stmt->fetch()) {
            $errors[] = 'A student with this Student ID or Email already exists.';
        }
    }

    // ---- Insert ----
    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare(
            "INSERT INTO students (student_id, full_name, email, phone, department, semester, teacher_id, password)
             VALUES (:student_id, :full_name, :email, :phone, :department, :semester, :teacher_id, :password)"
        );

        try {
            $stmt->execute([
                'student_id' => $student_id,
                'full_name'  => $full_name,
                'email'      => $email,
                'phone'      => $phone,
                'department' => $department,
                'semester'   => $semester,
                'teacher_id' => $teacher_id,
                'password'   => $hashedPassword,
            ]);
            $success = true;
        } catch (PDOException $e) {
            $errors[] = 'Registration failed. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Registration - University System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="../index.php">University Management System</a>
    </div>
</nav>

<div class="container">
    <div class="card auth-card shadow" style="max-width:600px;">
        <div class="card-header">Student Registration</div>
        <div class="card-body">

            <?php if ($success): ?>
                <div class="alert alert-success">
                    Registration successful! You can now <a href="../auth/login.php">login here</a>.
                </div>
            <?php else: ?>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $err): ?>
                                <li><?php echo htmlspecialchars($err); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if (empty($teachers)): ?>
                    <div class="alert alert-warning">
                        No teachers are registered yet. Please ask a teacher to register first, then come back to register as a student.
                    </div>
                <?php endif; ?>

                <form method="POST" action="student_register.php" data-password-check="true">
                    <div class="mb-3">
                        <label for="student_id" class="form-label">Student ID</label>
                        <input type="text" class="form-control" id="student_id" name="student_id" required
                               value="<?php echo htmlspecialchars($old['student_id']); ?>">
                    </div>

                    <div class="mb-3">
                        <label for="full_name" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="full_name" name="full_name" required
                               value="<?php echo htmlspecialchars($old['full_name']); ?>">
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required
                               value="<?php echo htmlspecialchars($old['email']); ?>">
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="text" class="form-control" id="phone" name="phone" required
                               value="<?php echo htmlspecialchars($old['phone']); ?>">
                    </div>

                    <div class="mb-3">
                        <label for="department" class="form-label">Department</label>
                        <input type="text" class="form-control" id="department" name="department" required
                               value="<?php echo htmlspecialchars($old['department']); ?>">
                    </div>

                    <div class="mb-3">
                        <label for="semester" class="form-label">Semester</label>
                        <input type="text" class="form-control" id="semester" name="semester" required
                               placeholder="e.g. 3rd"
                               value="<?php echo htmlspecialchars($old['semester']); ?>">
                    </div>

                    <div class="mb-3">
                        <label for="teacher_id" class="form-label">Assigned Teacher</label>
                        <select class="form-select" id="teacher_id" name="teacher_id" required>
                            <option value="">-- Select Teacher --</option>
                            <?php foreach ($teachers as $t): ?>
                                <option value="<?php echo htmlspecialchars($t['teacher_id']); ?>"
                                    <?php echo ($old['teacher_id'] === $t['teacher_id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($t['full_name'] . ' (' . $t['department'] . ') - ' . $t['teacher_id']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required minlength="6">
                    </div>

                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required minlength="6">
                    </div>

                    <button type="submit" class="btn btn-primary w-100" <?php echo empty($teachers) ? 'disabled' : ''; ?>>Register</button>
                </form>

                <hr>
                <p class="text-center mb-0">Already have an account? <a href="../auth/login.php">Login here</a></p>
            <?php endif; ?>

        </div>
    </div>
</div>

<div class="footer">&copy; <?php echo date('Y'); ?> University Teacher-Student Management System</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/script.js"></script>
</body>
</html>
