<?php
// admin/dashboard.php
session_start();
require_once '../db.php';

if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header('Location: login.php');
    exit;
}

// fetch messages
$result = $mysqli->query("SELECT id, name, email, message, created_at FROM messages ORDER BY created_at DESC");
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Admin Dashboard - NexVibe</title>
<style>
body{font-family:Arial,Helvetica,sans-serif;background:#f4f4f4;margin:0;padding:0}
.header{background:#111;color:#fff;padding:15px;display:flex;justify-content:space-between;align-items:center}
.container{padding:20px}
.table{width:100%;border-collapse:collapse}
.table th,.table td{padding:12px;border-bottom:1px solid #ddd;text-align:left}
.table th{background:#eee}
.msg{background:#fff;border-radius:8px;padding:10px}
.actions a{color:#ff007f;text-decoration:none;margin-right:10px}
.logout{color:#fff;text-decoration:none;background:#ff007f;padding:8px 12px;border-radius:6px}
</style>
</head>
<body>
<div class="header">
    <div>
        <strong>Admin Dashboard</strong>
        <div style="font-size:13px;color:#ccc">Logged in as <?=htmlspecialchars($_SESSION['admin_user'])?></div>
    </div>
    <div>
        <a class="logout" href="logout.php">Logout</a>
    </div>
</div>
<div class="container">
    <h2>Messages</h2>
    <?php if ($result && $result->num_rows > 0): ?>
    <table class="table">
        <thead>
            <tr><th>#</th><th>Name</th><th>Email</th><th>Message</th><th>Received</th><th>Action</th></tr>
        </thead>
        <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= (int)$row['id'] ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><div class="msg"><?= nl2br(htmlspecialchars($row['message'])) ?></div></td>
                <td><?= htmlspecialchars($row['created_at']) ?></td>
                <td class="actions">
                    <a href="delete.php?id=<?= (int)$row['id'] ?>" onclick="return confirm('Delete this message?')">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p>No messages yet.</p>
    <?php endif; ?>
</div>
</body>
</html>
