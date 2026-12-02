<?php
// Logout (Sprint 1, Harshith Kusumanchi): clear the whole session and its cookie (Lecture 23)
session_set_cookie_params([
    'secure'   => true,
    'httponly' => true,
    'samesite' => 'Strict',
]);
session_start();

$_SESSION = [];
$params = session_get_cookie_params();
setcookie(session_name(), '', [
    'expires'  => time() - 3600,
    'path'     => $params['path'],
    'domain'   => $params['domain'],
    'secure'   => $params['secure'],
    'httponly' => $params['httponly'],
    'samesite' => 'Strict',
]);
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Logged out - SecAD-miniFacebook</title>
</head>
<body>
    <p>You have been logged out.</p>
    <a href="form.php">Login again</a>
</body>
</html>
