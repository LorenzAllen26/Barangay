<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) header('Location: index.php');

$user_id = $_SESSION['user_id'];

// Fetch requests
$stmt = $pdo->prepare("SELECT * FROM requests WHERE user_id = ?");
$stmt->execute([$user_id]);
$requests = $stmt->fetchAll();

// Fetch notifications
$notif_stmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id = ?");
$notif_stmt->execute([$user_id]);
$notifications = $notif_stmt->fetchAll();

// Mark as read
$update_stmt = $pdo->prepare("UPDATE notifications SET read_status = TRUE WHERE user_id = ?");
$update_stmt->execute([$user_id]);
?>
<h2>Your Requests</h2>
<table>
    <tr><th>ID</th><th>Purpose</th><th>Status</th></tr>
    <?php foreach ($requests as $req): ?>
        <tr><td><?php echo $req['id']; ?></td><td><?php echo $req['purpose']; ?></td><td><?php echo $req['status']; ?></td></tr>
    <?php endforeach; ?>
</table>

<h2>Notifications</h2>
<ul>
    <?php foreach ($notifications as $notif): ?>
        <li><?php echo $notif['message']; ?> (<?php echo $notif['created_at']; ?>)</li>
    <?php endforeach; ?>
</ul>