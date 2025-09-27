<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'hod') {
    header("Location: login.php");  // Redirect to login if not authenticated
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Faculty Dashboard</title>
</head>
<body>
    <h1>Welcome, <?php echo $_SESSION['username']; ?>!</h1>
    <p>This page is under development</p>
    <a href="php/logout.php">Logout</a>
</body>
</html>
