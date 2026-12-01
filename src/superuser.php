<?php
session_set_cookie_params([
    'secure'   => true,
    'httponly' => true,
    'samesite' => 'Strict',
]);
session_start();
require_once 'session_auth.php';
require_once 'db.php';

if (!isset($_SESSION['is_superuser']) || $_SESSION['is_superuser'] !== TRUE) {
    echo "<script>alert('Access denied: superusers only.');</script>";
    header("Refresh:0; url=index.php");
    die();
}

global $mysqli;
$users = [];
try {
    $result = $mysqli->query("SELECT username, is_superuser FROM users ORDER BY username");
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
} catch (mysqli_sql_exception $e) {
    error_log("superuser.php: failed to list users: " . $e->getMessage());
    die("Service unavailable");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Superuser - SecAD-miniFacebook</title>
</head>
<body>
    <h1>Registered Users</h1>
    <table border="1">
        <tr><th>Username</th><th>Role</th></tr>
        <?php foreach ($users as $u): ?>
        <tr>
            <td><?php echo htmlentities($u['username']); ?></td>
            <td><?php echo $u['is_superuser'] ? 'Superuser' : 'Regular user'; ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>