<?php
session_set_cookie_params([
    'secure'   => true,
    'httponly' => true,
    'samesite' => 'Strict',
]);
session_start();
require_once 'session_auth.php';

$csrf_token = bin2hex(random_bytes(32));
$_SESSION['csrf_token'] = $csrf_token;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Change Password - SecAD-miniFacebook</title>
</head>
<body>
    <h1>Change Password</h1>
    <p>Logged in as: <?php echo htmlentities($_SESSION['username']); ?></p>
    <form action="changepassword.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo htmlentities($csrf_token); ?>">
        New password: <input type="password" name="newpassword" minlength="6" maxlength="100" required /><br>
        <button type="submit">Change Password</button>
    </form>
</body>
</html>