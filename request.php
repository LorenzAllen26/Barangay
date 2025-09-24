<?php
session_start();
include 'db.php';
include 'ai_functions.php';
if (!isset($_SESSION['user_id'])) header('Location: index.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $purpose = $_POST['purpose'];
    $user_id = $_SESSION['user_id'];
    
    // Fetch user data for validation
    $stmt = $pdo->prepare("SELECT full_name, address, email FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
    
    $errors = validate_data($user);
    if (detect_duplicate($pdo, $user['full_name'], $user['address'])) {
        $errors[] = "Duplicate profile detected.";
    }
    
    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO requests (user_id, purpose) VALUES (?, ?)");
        $stmt->execute([$user_id, $purpose]);
        
        // Notification
        $notif_stmt = $pdo->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
        $notif_stmt->execute([$user_id, "Your request has been submitted."]);
        
        header('Location: track.php');
    } else {
        echo implode("<br>", $errors);
    }
}
?>
<form method="POST">
    Purpose: <textarea name="purpose"></textarea><br>
    <button type="submit">Submit Request</button>
</form>