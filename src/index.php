<?php
	// All PHP logic runs BEFORE any HTML output, so session_start() can send its cookie
	session_set_cookie_params([
    'secure'   => true,
    'httponly' => true,
    'samesite' => 'Strict',
]);
	session_start();
	require_once 'db.php';   // database connection and securechecklogin()

	// Defensive: the request may be a GET, or the fields may be missing
	$username = $_POST['username'] ?? null;
	$password = $_POST['password'] ?? null;
	// Input validation layer: reject empty or malformed input before hitting the database (defense-in-depth)
if (empty($username) || empty($password) || strlen($username) > 50 || strlen($password) > 100) {
    $login_ok = false;
} else {
    $login_ok = securechecklogin($username, $password);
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
	
<?php 
	if ($login_ok) { ?>
	<!-- Defense in depth: encode output even though the username was validated -->
	<h2>Welcome "<?php echo htmlentities($username); ?>"!</h2>
<?php 
	} else { 
	  echo "<script>alert('Invalid username/password');</script>";
		die();
	} 
?>
</body>
</html>