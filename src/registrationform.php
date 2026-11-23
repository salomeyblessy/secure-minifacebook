<?php
session_start();

if (empty($_SESSION['registration_token'])) {
    $_SESSION['registration_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Team 6 miniFacebook</title>
</head>
<body>
    <h1>Register for SecAD-miniFacebook</h1>
    <h2>By TEAM 6</h2>

    <form action="addnewuser.php" method="POST">
        <input type="hidden" name="csrf_token"
               value="<?php echo htmlentities(
                   $_SESSION['registration_token'],
                   ENT_QUOTES,
                   'UTF-8'
               ); ?>">

        <p>
            <label for="username">Username:</label>
            <input id="username" name="username" type="text"
                   minlength="6" maxlength="50"
                   pattern="[A-Za-z0-9_.@\-]{6,50}"
                   autocomplete="username" required>
        </p>
        <p>Use 6–50 letters, numbers, dots, underscores, @ or hyphens.</p>

        <p>
            <label for="display_name">Full name:</label>
            <input id="display_name" name="display_name"
                   type="text" maxlength="100"
                   autocomplete="name" required>
        </p>

        <p>
            <label for="email">Email:</label>
            <input id="email" name="email" type="email"
                   maxlength="255" autocomplete="email" required>
        </p>

        <p>
            <label for="password">Password:</label>
            <input id="password" name="password" type="password"
                   minlength="8" maxlength="100"
                   autocomplete="new-password" required>
        </p>

        <p>
            <label for="repassword">Confirm password:</label>
            <input id="repassword" name="repassword" type="password"
                   minlength="8" maxlength="100"
                   autocomplete="new-password" required>
        </p>

        <button type="submit">Sign Up</button>
    </form>

    <p><a href="form.php">Back to login</a></p>
</body>
</html>