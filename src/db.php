<?php
    // SecAD-miniFacebook: database connection and database functions

    // Defense in depth: credentials in a separate file outside the web root
    // Ensure you have setup this file or adjust the path accordingly
    require_once '/var/www/db_config.php';

    // Robust: make every mysqli failure throw an exception
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    // Global database connection, opened once
    try {
        $mysqli = new mysqli(DB_HOST, DB_TEAM_USER, DB_TEAM_PASS, TEAM_DB_NAME);
    } catch (mysqli_sql_exception $e) {
        error_log("Database connection failed: " . $e->getMessage());  // details to server log only
        http_response_code(500);
        exit("Service unavailable"); // nothing sensitive to the user
    }

    function securechecklogin($username, $password) {
        global $mysqli;
        // Defensive: validate type, format, and length before use
        if (!is_string($username) ||
            !preg_match('/^[A-Za-z0-9_.-@]{6,50}$/', $username)) { // min 6, max 50 chars, only accept A-Za-z0-9_.-@
            error_log("Login rejected: invalid username format");  // never log the raw input
            return FALSE;
        }
        if (!is_string($password) || $password === '' || strlen($password) > 100) {
            error_log("Login rejected: invalid password input");   // never log passwords
            return FALSE;
        }

        // Robust: handle failures and fail closed
        try {
            // Note: password is no longer part of the WHERE clause -- password_hash() salts
            // each row differently, so the comparison must happen in PHP via password_verify().
            $prepared_sql = "SELECT username, password, is_superuser FROM users WHERE username=?";
            $stmt = $mysqli->prepare($prepared_sql);
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows != 1) {
                $stmt->close();
                error_log("Login failed: wrong credentials for '$username'");  // safe: already validated
                return FALSE;
            }
            $stmt->bind_result($db_username, $db_password_hash, $db_is_superuser);
            $stmt->fetch();
            $stmt->close();
        } catch (mysqli_sql_exception $e) {
            error_log("securechecklogin failed: " . $e->getMessage());
            return FALSE;
        }

        // Defense in depth: verify the returned row matches, then verify the password.
        // password_verify() is timing-safe internally, so no extra hash_equals() is needed.
        if ($db_username !== $username || !password_verify($password, $db_password_hash)) {
            error_log("SECURITY ALERT: login failed for '$username'");
            return FALSE;
        }

        // Defense in depth: fresh session ID on every login (prevents session fixation)
        session_regenerate_id(true);
        $_SESSION['logged']       = TRUE;
        $_SESSION['username']     = $db_username;
        $_SESSION['is_superuser'] = (bool) $db_is_superuser;
        $_SESSION['user_agent']   = $_SERVER['HTTP_USER_AGENT'] ?? '';

        return TRUE;
    }

    function changepassword($username, $newpassword) {
        global $mysqli;

        if (!is_string($newpassword) || strlen($newpassword) < 6 || strlen($newpassword) > 100) {
            error_log("Password change rejected: invalid new password length for '$username'");
            return FALSE;
        }

        // Use PHP's password_hash() (bcrypt by default) instead of md5()
        $hashed = password_hash($newpassword, PASSWORD_DEFAULT);

        try {
            $prepared_sql = "UPDATE users SET password = ? WHERE username = ?";
            $stmt = $mysqli->prepare($prepared_sql);
            $stmt->bind_param("ss", $hashed, $username);
            $stmt->execute();
            $stmt->close();
        } catch (mysqli_sql_exception $e) {
            error_log("changepassword failed: " . $e->getMessage());
            return FALSE;
        }

        return TRUE;
    }

    // Re-authentication before a password change (Sprint 1, Harshith Kusumanchi).
    // Unlike securechecklogin(), this does NOT touch the session.
    function verifycurrentpassword($username, $password) {
        global $mysqli;
        if (!is_string($username) || !is_string($password) || $password === '' || strlen($password) > 100) {
            return FALSE;
        }
        try {
            $prepared_sql = "SELECT password FROM users WHERE username = ?";
            $stmt = $mysqli->prepare($prepared_sql);
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows != 1) {
                $stmt->close();
                return FALSE;
            }
            $stmt->bind_result($db_password_hash);
            $stmt->fetch();
            $stmt->close();
        } catch (mysqli_sql_exception $e) {
            error_log("verifycurrentpassword failed: " . $e->getMessage());
            return FALSE;
        }
        return password_verify($password, $db_password_hash);
    }
