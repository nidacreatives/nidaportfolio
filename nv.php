<<<<<<< HEAD
<?php
// contact.php
header('Content-Type: text/plain; charset=utf-8');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'failed';
    exit;
}

require_once 'db.php';

// Simple validation and sanitization
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');

if (empty($name) || empty($email) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo 'failed';
    exit;
}

$stmt = $mysqli->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
if (!$stmt) {
    http_response_code(500);
    echo 'failed';
    exit;
}
$stmt->bind_param('sss', $name, $email, $message);
$ok = $stmt->execute();
$stmt->close();

if ($ok) {
    // Send email notification (optional)
    $to = 'nida93115@gmail.com'; // <<-- CHANGE to your email
    $subject = 'New message from your portfolio website';
    $body = "Name: {$name}\nEmail: {$email}\n\nMessage:\n{$message}";
    $headers = "From: noreply@" . ($_SERVER['SERVER_NAME'] ?? 'localhost') . "\r\n";
    // Use mail() if PHP is configured to send mail. On localhost you might need SMTP setup.
    @mail($to, $subject, $body, $headers);

    echo 'success';
} else {
    http_response_code(500);
    echo 'failed';
}
=======
<?php
// contact.php
header('Content-Type: text/plain; charset=utf-8');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'failed';
    exit;
}

require_once 'db.php';

// Simple validation and sanitization
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');

if (empty($name) || empty($email) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo 'failed';
    exit;
}

$stmt = $mysqli->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
if (!$stmt) {
    http_response_code(500);
    echo 'failed';
    exit;
}
$stmt->bind_param('sss', $name, $email, $message);
$ok = $stmt->execute();
$stmt->close();

if ($ok) {
    // Send email notification (optional)
    $to = 'nida93115@gmail.com'; // <<-- CHANGE to your email
    $subject = 'New message from your portfolio website';
    $body = "Name: {$name}\nEmail: {$email}\n\nMessage:\n{$message}";
    $headers = "From: noreply@" . ($_SERVER['SERVER_NAME'] ?? 'localhost') . "\r\n";
    // Use mail() if PHP is configured to send mail. On localhost you might need SMTP setup.
    @mail($to, $subject, $body, $headers);

    echo 'success';
} else {
    http_response_code(500);
    echo 'failed';
}
>>>>>>> b25e00981528cd0a5ca1bd0848be244287374f89
