<?php
session_start();
include '../db.php';
if (!isset($_SESSION['admin_id'])) header('Location: login.php');

$stmt = $pdo->prepare("SELECT r.*, u.full_name, u.address, u.email FROM requests r JOIN users u ON r.user_id = u.id WHERE r.status = 'pending'");
$stmt->execute();
$requests = $stmt->fetchAll();
?>
<h2>Pending Requests</h2>
<table>
    <tr><th>ID</th><th>User</th><th>Purpose</th><th>Actions</th></tr>
    <?php foreach ($requests as $req): ?>
        <tr>
            <td><?php echo $req['id']; ?></td>
            <td><?php echo $req['full_name']; ?></td>
            <td><?php echo $req['purpose']; ?></td>
            <td><a href="verify.php?id=<?php echo $req['id']; ?>&action=approve">Approve</a> | <a href="verify.php?id=<?php echo $req['id']; ?>&action=reject">Reject</a></td>
        </tr>
    <?php endforeach; ?>
</table>