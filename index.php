<?php
/**
 * =====================================================
 * Entry Point
 * Redirects to the correct dashboard if logged in,
 * otherwise redirects to the login page.
 * =====================================================
 */
require_once __DIR__ . '/config/database.php';

if (isset($_SESSION['role']) && $_SESSION['role'] === 'teacher') {
    header('Location: teacher/dashboard.php');
    exit;
} elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'student') {
    header('Location: student/dashboard.php');
    exit;
} else {
    header('Location: auth/login.php');
    exit;
}
