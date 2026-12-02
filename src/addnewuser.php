<?php
session_start();

function showmessage($message, $status = 400) {
    http_response_code($status);
    echo '<!DOCTYPE html><html lang="en"><head>';
    echo '<meta charset="UTF-8"><title>Registration</title>';
    echo '</head><body><h1>Team 6 Registration</h1>';
    echo '<p>' . htmlentities(
        $message,
        ENT_QUOTES,
        'UTF-8'
    ) . '</p>';
    echo '<p><a href="registrationform.php">Registration form</a></p>';
    echo '<p><a href="form.php">Go to login</a></p>';
    echo '</body></html>';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    showmessage('Please submit the registration form.', 405);
}

$token = $_POST['csrf_token'] ?? null;
$saved_token = $_SESSION['registration_token'] ?? null;

if (!is_string($token) || !is_string($saved_token)
    || !hash_equals($saved_token, $token)) {
    showmessage('Invalid form token. Open the form and try again.', 403);
}

$username = $_POST['username'] ?? null;
$password = $_POST['password'] ?? null;
$repassword = $_POST['repassword'] ?? null;
$display_name = $_POST['display_name'] ?? null;
$email = $_POST['email'] ?? null;

foreach ([$username, $password, $repassword, $display_name, $email]
         as $value) {
    if (!is_string($value)) {
        showmessage('Please complete all fields correctly.');
    }
}

$username = trim($username);
$display_name = trim($display_name);
$email = trim($email);

if (!preg_match('/^[A-Za-z0-9_.@-]{6,50}$/D', $username)) {
    showmessage('The username format is invalid.');
}

if (strlen($password) < 8 || strlen($password) > 72) {
    showmessage('Use a password between 8 and 72 bytes.');
}

if ($password !== $repassword) {
    showmessage('The passwords do not match.');
}

if ($display_name === '' || strlen($display_name) > 100) {
    showmessage('Enter a full name of at most 100 bytes.');
}

if (strlen($email) > 255
    || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    showmessage('Enter a valid email address.');
}

$password_hash = password_hash($password, PASSWORD_BCRYPT);
require_once __DIR__ . '/db.php';

try {
    $mysqli->set_charset('utf8mb4');

    $sql = 'INSERT INTO users '
         . '(username, password, display_name, email) '
         . 'VALUES (?, ?, ?, ?)';

    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param(
        'ssss',
        $username,
        $password_hash,
        $display_name,
        $email
    );
    $stmt->execute();
    $stmt->close();

    unset($_SESSION['registration_token']);

    showmessage('Account created successfully. You can now log in.', 201);
} catch (mysqli_sql_exception $e) {
    if ((int) $e->getCode() === 1062) {
        showmessage('That username is already registered.', 409);
    }

    error_log('Registration database failure. Code: ' . $e->getCode());
    showmessage('Registration is temporarily unavailable.', 503);
}
?>