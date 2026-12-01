<?php
// Shared guard: require a logged-in session before continuing.
if (!isset($_SESSION['logged']) || $_SESSION['logged'] !== TRUE) {
    echo "<script>alert('Please log in first.');</script>";
    header("Refresh:0; url=form.php");
    die();
}