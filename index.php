<?php session_start(); include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Barangay System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h1>Welcome to Barangay Clearance System</h1>
    <?php if (!isset($_SESSION['user_id'])): ?>
        <a href="register.php">Register</a> | <a href="login.php">Login</a> | <a href="chatbot.php">Chatbot Help</a>
    <?php else: ?>
        <a href="request.php">Submit Request</a> | <a href="track.php">Track Status</a> | <a href="logout.php">Logout</a>
    <?php endif; ?>
</body>
</html>