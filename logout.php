<?php
/**
 * logout.php  -  C4: logout fully ends the session
 * POST-only with a CSRF token, so another website cannot log a user out
 * by embedding a link or image.
 */
require_once __DIR__ . "/bootstrap.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: " . (isset($_SESSION["user"]["id"]) ? "dashboard.php" : "login.php"));
    exit;
}

csrf_require();

if (isset($_SESSION["user"]["id"])) {
    security_log("LOGOUT", "User signed out", (int) $_SESSION["user"]["id"]);
}

destroy_session();      // clears session data, expires the cookie, destroys the server-side session
header("Location: login.php");
exit;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Confirm Logout</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-box">
        <h2>Confirm Logout</h2>
        <p>Do you really want to logout?</p>
        <form method="POST" action="logout.php">
            <?= csrf_field() ?>
            <button type="submit">Yes, Logout</button>
            <a href="dashboard.php">Cancel</a>
        </form>
    </div>
</body>
</html>
