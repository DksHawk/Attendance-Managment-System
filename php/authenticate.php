<?php
session_start();  // Start the session
include 'db_connection.php';

// Capture username and password from POST request
$username = $_POST['username'];
$password = $_POST['password'];

// Prevent SQL Injection by using prepared statements
$query = "SELECT * FROM login WHERE username = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $username);
$stmt->execute();

// Get the result of the query
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user && $password == $user['password']) {
    // Set session variables
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];
    
    // Redirect based on role
    if ($user['role'] == 'teacher') {
        header("Location: ../teacher_dashboard.php");
        exit();
    } elseif ($user['role'] == 'hod') {
        header("Location: ../hod_dashboard.php");
        exit();
    }
} else {
    // Redirect back to the login page with an error message
    header("Location: ../login.php?error=invalid_credentials");
    exit();
}

// Close the statement and connection
$stmt->close();
$conn->close();
?>
