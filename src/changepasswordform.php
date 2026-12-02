<?php
// Change password form (Sprint 1, Harshith Kusumanchi)
session_set_cookie_params([
    'secure'   => true,
    'httponly' => true,
    'samesite' => 'Strict',
]);
session_start();
require_once 'session_auth.php';   // only logged-in, non-hijacked sessions

// CSRF protection: new random secret token on every form load (Lecture 24/25)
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
    <!-- Access control: username comes from the session, not from user input -->
    <p>Logged in as: <?php echo htmlentities($_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?></p>
    <form action="changepassword.php" method="POST" autocomplete="off">
        <input type="hidden" name="csrf_token" value="<?php echo htmlentities($csrf_token); ?>">
        Current password: <input type="password" name="currentpassword" maxlength="100" required /><br>
        New password: <input type="password" name="newpassword" minlength="8" maxlength="100" required /><br>
        Confirm new password: <input type="password" name="confirmpassword" minlength="8" maxlength="100" required /><br>
        <button type="submit">Change Password</button>
    </form>
    <p><a href="index.php">Back to home</a> | <a href="logout.php">Logout</a></p>
</body>
</html>
