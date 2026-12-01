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
            $prepared_sql = "SELECT username, password, is_superuser FROM users WHERE username=? AND password=md5(?)";
            $stmt = $mysqli->prepare($prepared_sql);
            $stmt->bind_param("ss", $username, $password);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows != 1) {
                $stmt->close();
                error_log("Login failed: wrong credentials for '$username'");  // safe: already validated
                return FALSE;
            }
            $stmt->bind_result($db_username, $db_password, $db_is_superuser); // get the username, password, and role from the database
            $stmt->fetch();
            $stmt->close();
        } catch (mysqli_sql_exception $e) {
            error_log("securechecklogin failed: " . $e->getMessage());
            return FALSE;
        }

        // Defense in depth: verify the returned row exactly matches the input
        if ($db_username !== $username ||
            !hash_equals($db_password, md5($password))) {
            error_log("SECURITY ALERT: query result mismatch for '$username'");
            return FALSE;
        }

        // Defense in depth: fresh session ID on every login (prevents session fixation)
        session_regenerate_id(true);
        $_SESSION['logged']       = TRUE;
        $_SESSION['username']     = $db_username;
        $_SESSION['is_superuser'] = (bool) $db_is_superuser;

        return TRUE;
    }

    function changepassword($username, $newpassword) {
        global $mysqli;

        if (!is_string($newpassword) || strlen($newpassword) < 6 || strlen($newpassword) > 100) {
            error_log("Password change rejected: invalid new password length for '$username'");
            return FALSE;
        }

        try {
            // Same md5() hashing as securechecklogin(), kept consistent on purpose
            $prepared_sql = "UPDATE users SET password = MD5(?) WHERE username = ?";
            $stmt = $mysqli->prepare($prepared_sql);
            $stmt->bind_param("ss", $newpassword, $username);
            $stmt->execute();
            $stmt->close();
        } catch (mysqli_sql_exception $e) {
            error_log("changepassword failed: " . $e->getMessage());
            return FALSE;
        }

        return TRUE;
    }