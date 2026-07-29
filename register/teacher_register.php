<?php
/**
 * =====================================================
 * Teacher Registration
 * =====================================================
 */
require_once __DIR__ . '/../config/database.php';

$errors  = [];
$success = false;

// Keep submitted values to re-populate the form on error
$old = [
    'teacher_id'  => '',
    'full_name'   => '',
    'email'       => '',
    'department'  => '',
    'designation' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $teacher_id       = trim($_POST['teacher_id'] ?? '');
    $full_name        = trim($_POST['full_name'] ?? '');
    $email            = trim($_POST['email'] ?? '');
    $department       = trim($_POST['department'] ?? '');
    $designation      = trim($_POST['designation'] ?? '');
    $password         = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    $old = compact('teacher_id', 'full_name', 'email', 'department', 'designation');

    // ---- Validation ----
    if ($teacher_id === '' || $full_name === '' || $email === '' || $department === '' ||
        $designation === '' || $password === '' || $confirm_password === '') {
        $errors[] = 'All fields are required.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters long.';
    }

    if ($password !== $confirm_password) {
        $errors[] = 'Password and Confirm Password do not match.';
    }

    // ---- Check duplicates ----
    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT teacher_id FROM teachers WHERE teacher_id = :tid OR email = :email");
        $stmt->execute(['tid' => $teacher_id, 'email' => $email]);
        if ($stmt->fetch()) {
            $errors[] = 'A teacher with this Teacher ID or Email already exists.';
        }
    }

    // ---- Insert ----
    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare(
            "INSERT INTO teachers (teacher_id, full_name, email, department, designation, password)
             VALUES (:teacher_id, :full_name, :email, :department, :designation, :password)"
        );

        try {
            $stmt->execute([
                'teacher_id'  => $teacher_id,
                'full_name'   => $full_name,
                'email'       => $email,
                'department'  => $department,
                'designation' => $designation,
                'password'    => $hashedPassword,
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
    <title>Teacher Registration - University System</title>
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
        <div class="card-header">Teacher Registration</div>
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

                <form method="POST" action="teacher_register.php" data-password-check="true">
                    <div class="mb-3">
                        <label for="teacher_id" class="form-label">Teacher ID</label>
                        <input type="text" class="form-control" id="teacher_id" name="teacher_id" required
                               value="<?php echo htmlspecialchars($old['teacher_id']); ?>">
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
                        <label for="department" class="form-label">Department</label>
                        <input type="text" class="form-control" id="department" name="department" required
                               value="<?php echo htmlspecialchars($old['department']); ?>">
                    </div>

                    <div class="mb-3">
                        <label for="designation" class="form-label">Designation</label>
                        <input type="text" class="form-control" id="designation" name="designation" required
                               value="<?php echo htmlspecialchars($old['designation']); ?>">
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required minlength="6">
                    </div>

                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required minlength="6">
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Register</button>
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
