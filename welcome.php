<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user']) && !isset($_COOKIE['user'])) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'] ?? $_COOKIE['user'];
?>
<!DOCTYPE html>
<html>
<head><title>Welcome</title></head>
<body>
    <h2>Welcome, <?php echo htmlspecialchars($user); ?></h2>
    <a href="logout.php">Logout</a>
</body>
</html>
