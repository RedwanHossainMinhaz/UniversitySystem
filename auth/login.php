<?php
/**
 * =====================================================
 * Login Page
 * Handles both Teacher and Student login via radio selection
 * =====================================================
 */
require_once __DIR__ . '/../config/database.php';

// If already logged in, redirect to correct dashboard
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'teacher') {
        header('Location: ../teacher/dashboard.php');
        exit;
    } elseif ($_SESSION['role'] === 'student') {
        header('Location: ../student/dashboard.php');
        exit;
    }
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $role     = $_POST['role'] ?? '';
    $id       = trim($_POST['id'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($role === '' || $id === '' || $password === '') {
        $error = 'Please select a role and fill in all fields.';
    } elseif (!in_array($role, ['teacher', 'student'], true)) {
        $error = 'Invalid role selected.';
    } else {

        if ($role === 'teacher') {
            $stmt = $pdo->prepare("SELECT * FROM teachers WHERE teacher_id = :id LIMIT 1");
            $stmt->execute(['id' => $id]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['role']        = 'teacher';
                $_SESSION['teacher_id']  = $user['teacher_id'];
                $_SESSION['full_name']   = $user['full_name'];
                header('Location: ../teacher/dashboard.php');
                exit;
            } else {
                $error = 'Invalid Teacher ID or Password.';
            }

        } else { // student
            $stmt = $pdo->prepare("SELECT * FROM students WHERE student_id = :id LIMIT 1");
            $stmt->execute(['id' => $id]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['role']        = 'student';
                $_SESSION['student_id']  = $user['student_id'];
                $_SESSION['full_name']   = $user['full_name'];
                header('Location: ../student/dashboard.php');
                exit;
            } else {
                $error = 'Invalid Student ID or Password.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - University System</title>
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
    <div class="card auth-card shadow">
        <div class="card-header">Login</div>
        <div class="card-body">

            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <?php if (isset($_GET['registered'])): ?>
                <div class="alert alert-success">Registration successful! Please login.</div>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <div class="mb-3 role-select">
                    <label class="form-label d-block">Login as:</label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="role" id="roleTeacher" value="teacher" required <?php echo (($_POST['role'] ?? '') === 'teacher') ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="roleTeacher">Teacher</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="role" id="roleStudent" value="student" <?php echo (($_POST['role'] ?? '') === 'student') ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="roleStudent">Student</label>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="id" class="form-label" id="id_label">ID</label>
                    <input type="text" class="form-control" id="id" name="id" required
                           value="<?php echo htmlspecialchars($_POST['id'] ?? ''); ?>">
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>

            <hr>
            <p class="text-center mb-1">New Teacher? <a href="../register/teacher_register.php">Register here</a></p>
            <p class="text-center">New Student? <a href="../register/student_register.php">Register here</a></p>
        </div>
    </div>
</div>

<div class="footer">&copy; <?php echo date('Y'); ?> University Teacher-Student Management System</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/script.js"></script>
</body>
</html>
