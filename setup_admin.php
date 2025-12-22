<<<<<<< HEAD
<?php
// setup_admin.php  (RUN ONCE then DELETE)
require_once 'db.php';

// Change these to your desired admin username & password:
$admin_username = 'nida';            // change if you want
$admin_password = 'StrongPassword1'; // change to a secure password

$hash = password_hash($admin_password, PASSWORD_DEFAULT);

$stmt = $mysqli->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
$stmt->bind_param('ss', $admin_username, $hash);
if ($stmt->execute()) {
    echo "Admin user created. Username: {$admin_username} <br> Now DELETE setup_admin.php for security.";
} else {
    echo "Failed to create admin: " . $stmt->error;
}
$stmt->close();
=======
<?php
// setup_admin.php  (RUN ONCE then DELETE)
require_once 'db.php';

// Change these to your desired admin username & password:
$admin_username = 'nida';            // change if you want
$admin_password = 'StrongPassword1'; // change to a secure password

$hash = password_hash($admin_password, PASSWORD_DEFAULT);

$stmt = $mysqli->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
$stmt->bind_param('ss', $admin_username, $hash);
if ($stmt->execute()) {
    echo "Admin user created. Username: {$admin_username} <br> Now DELETE setup_admin.php for security.";
} else {
    echo "Failed to create admin: " . $stmt->error;
}
$stmt->close();
>>>>>>> b25e00981528cd0a5ca1bd0848be244287374f89
