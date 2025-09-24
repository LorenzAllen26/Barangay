<?php
session_start();
include '../db.php';
if (!isset($_SESSION['admin_id'])) header('Location: login.php');

$id = $_GET['id'];
$action = $_GET['action'];

if ($action == 'approve') {
    $stmt = $pdo->prepare("UPDATE requests SET status = 'approved', approved_at = NOW() WHERE id = ?");
    $stmt->execute([$id]);
    
    // Get user_id
    $user_stmt = $pdo->prepare("SELECT user_id FROM requests WHERE id = ?");
    $user_stmt->execute([$id]);
    $user_id = $user_stmt->fetchColumn();
    
    // Notification
    $notif_stmt = $pdo->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
    $notif_stmt->execute([$user_id, "Your request #$id has been approved."]);
    
    // Generate clearance link
    header('Location: generate_clearance.php?id=' . $id);
} elseif ($action == 'reject') {
    $stmt = $pdo->prepare("UPDATE requests SET status = 'rejected' WHERE id = ?");
    $stmt->execute([$id]);
    
    $user_stmt = $pdo->prepare("SELECT user_id FROM requests WHERE id = ?");
    $user_stmt->execute([$id]);
    $user_id = $user_stmt->fetchColumn();
    
    $notif_stmt = $pdo->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
    $notif_stmt->execute([$user_id, "Your request #$id has been rejected."]);
    
    header('Location: dashboard.php');
}
?>