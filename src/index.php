<?php
// SecAD-miniFacebook home page - login handler (Sprint 1, Harshith Kusumanchi)
// All PHP logic runs BEFORE any HTML output, so session_start() can send its cookie
session_set_cookie_params([
    'secure'   => true,
    'httponly' => true,
    'samesite' => 'Strict',
]);
session_start();
require_once 'db.php';   // database connection and securechecklogin()

if (isset($_SESSION['logged']) && $_SESSION['logged'] === TRUE) {
    // Already logged in: do not ask for username/password again (Lecture 23).
    // session_auth.php re-checks the session and detects hijacking (User-Agent check).
    require_once 'session_auth.php';
    $login_ok = TRUE;
    $username = $_SESSION['username'];
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Defensive: the fields may be missing or not strings
    $username = $_POST['username'] ?? null;
    $password = $_POST['password'] ?? null;
    // Input validation layer: reject empty or malformed input before hitting the database (defense-in-depth)
    if (!is_string($username) || !is_string($password) || $username === '' || $password === ''
        || strlen($username) > 50 || strlen($password) > 100) {
        $login_ok = FALSE;
    } else {
        $login_ok = securechecklogin($username, $password);   // sets the session on success
    }
} else {
    // Not logged in and no login attempt: go to the login form
    header("Location: form.php");
    exit();
}

if (!$login_ok) {
    header("Refresh:0; url=form.php");
    echo "<script>alert('Invalid username/password');</script>";
    die();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>SecAD-miniFacebook</title>
</head>
<body>
        <h1>SecAD-miniFacebook Home</h1>
        <h2>By TEAM 6</h2>
        <h3>Salomey Blessy Singampalli, [singampallis1@udayton.edu]</h3>
        <h3>Asritha Sai Namineni, [naminenia1@udayton.edu]</h3>
        <h3>Harshith Kusumanchi, [kusumanchi1@udayton.edu]</h3>

        <!-- Defense in depth: encode output even though the username was validated -->
        <h2>Welcome "<?php echo htmlentities($_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?>"!</h2>

        <p>
          <a href="posts.php">Posts</a> |
          <a href="changepasswordform.php">Change password</a> |
          <a href="logout.php">Logout</a>
        </p>
</body>
</html>
