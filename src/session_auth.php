<?php
// Shared guard: require a logged-in session before continuing.
if (!isset($_SESSION['logged']) || $_SESSION['logged'] !== TRUE) {
    echo "<script>alert('Please log in first.');</script>";
    header("Refresh:0; url=form.php");
    die();
}

// Defense in depth: session hijacking prevention.
// If the User-Agent changes mid-session, the session cookie may have been
// stolen and replayed from a different browser/device -- force re-login.
if (!isset($_SESSION['user_agent']) ||
    $_SESSION['user_agent'] !== ($_SERVER['HTTP_USER_AGENT'] ?? '')) {
    session_unset();
    session_destroy();
    echo "<script>alert('Session invalid. Please log in again.');</script>";
    header("Refresh:0; url=form.php");
    die();
}