<?php
session_set_cookie_params([
    'secure'   => true,
    'httponly' => true,
    'samesite' => 'Strict',
]);
session_start();
require_once 'session_auth.php';
require_once 'db.php';

if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    echo "<script>alert('CSRF check failed. Request blocked.');</script>";
    die();
}

$username    = $_SESSION['username'];
$newpassword = $_POST['newpassword'] ?? null;

if (changepassword($username, $newpassword)) {
    echo "<p>Password changed successfully for " . htmlentities($username) . ".</p>";
} else {
    echo "<p>Failed to change password. Must be 6-100 characters.</p>";
}
?>
<a href="index.php">Back to home</a>