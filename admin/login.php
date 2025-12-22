<?php
// admin/login.php
session_start();
require_once '../db.php';

if (isset($_SESSION['admin_logged']) && $_SESSION['admin_logged'] === true) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username && $password) {
        $stmt = $mysqli->prepare("SELECT id, password FROM admins WHERE username = ?");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $stmt->bind_result($id, $hash);
        if ($stmt->fetch()) {
            if (password_verify($password, $hash)) {
                $_SESSION['admin_logged'] = true;
                $_SESSION['admin_id'] = $id;
                $_SESSION['admin_user'] = $username;
                $stmt->close();
                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'Invalid credentials';
            }
        } else {
            $error = 'Invalid credentials';
        }
        $stmt->close();
    } else {
        $error = 'Enter username and password';
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Admin Login - NexVibe</title>
<style>
body{font-family:Arial,Helvetica,sans-serif;background:#0a0a0a;color:#fff;display:flex;align-items:center;justify-content:center;height:100vh}
.login {background:#111;padding:30px;border-radius:10px;width:320px}
.login h2{color:#ff007f;margin-bottom:15px}
.login input{width:100%;padding:10px;margin:8px 0;border-radius:6px;border:1px solid #333;background:#0f0f0f;color:#fff}
.login button{width:100%;padding:10px;background:#ff007f;border:none;color:#fff;border-radius:6px;cursor:pointer}
.error{color:#ff6b6b;margin-top:10px}
</style>
</head>
<body>
<div class="login">
    <h2>Admin Login</h2>
    <form method="POST" action="">
        <input type="text" name="username" placeholder="Username" required autofocus>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
    <?php if($error): ?><div class="error"><?=htmlspecialchars($error)?></div><?php endif; ?>
</div>
</body>
</html>
