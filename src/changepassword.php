<?php
// Change password processor (Sprint 1, Harshith Kusumanchi)
session_set_cookie_params([
    'secure'   => true,
    'httponly' => true,
    'samesite' => 'Strict',
]);
session_start();
require_once 'session_auth.php';   // layer 1: authenticated, non-hijacked session
require_once 'db.php';

function finish($message) {
    echo "<p>" . htmlentities($message, ENT_QUOTES, 'UTF-8') . "</p>";
    echo '<a href="index.php">Back to home</a> | <a href="changepasswordform.php">Change password</a> | <a href="logout.php">Logout</a>';
    die();
}

// Layer 2: POST only - passwords never travel in the URL (Lecture 24)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    finish("Invalid request.");
}

// Layer 3: CSRF secret token check (Lecture 24/25)
if (!isset($_POST['csrf_token']) || !is_string($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    echo "<script>alert('CSRF check failed. Request blocked.');</script>";
    die();
}
unset($_SESSION['csrf_token']);   // one-time token: replayed requests are rejected

// Layer 4: access control - only the logged-in user's own password can change
$username = $_SESSION['username'];

// Layer 5: input validation ("never trust the user inputs")
$currentpassword = $_POST['currentpassword'] ?? null;
$newpassword     = $_POST['newpassword'] ?? null;
$confirmpassword = $_POST['confirmpassword'] ?? null;

if (!is_string($currentpassword) || !is_string($newpassword) || !is_string($confirmpassword)
    || $currentpassword === '' || $newpassword === '' || $confirmpassword === '') {
    finish("All fields are required.");
}
if ($newpassword !== $confirmpassword) {
    finish("The new password and the confirmation do not match.");
}
if (strlen($newpassword) < 8 || strlen($newpassword) > 100) {
    finish("The new password must be 8-100 characters.");
}
if ($newpassword === $currentpassword) {
    finish("The new password must be different from the current password.");
}

// Layer 6: re-authentication - a forged request or stolen session cannot change the
// password without knowing the current one (Lecture 24, root cause of CSRF)
if (!verifycurrentpassword($username, $currentpassword)) {
    finish("The current password is incorrect.");
}

if (changepassword($username, $newpassword)) {
    finish("Password changed successfully for " . $username . ".");
} else {
    finish("Failed to change password. Please try again.");
}
