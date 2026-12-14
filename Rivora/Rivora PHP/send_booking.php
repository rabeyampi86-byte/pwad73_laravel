<?php
session_start();

// Only allow POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Invalid request');
}

// CSRF check
if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])) {
    die('CSRF validation failed');
}

// Helper function
function clean($data) {
    return htmlspecialchars(trim($data ?? ''), ENT_QUOTES, 'UTF-8');
}

// Sanitize inputs
$name  = clean($_POST['name']);
$email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
$phone = clean($_POST['phone']);
$msg   = clean($_POST['message']);
$date  = clean($_POST['date']);
$adult = clean($_POST['adult']);
$children = clean($_POST['children']);
$room_count = clean($_POST['room_count']);

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die('Invalid email');
}

// Room types (clean + dynamic)
$room_types = [];
for ($i = 1; $i <= 10; $i++) {
    $key = 'room_type' . ($i == 1 ? '' : $i);
    if (!empty($_POST[$key])) {
        $room_types[] = clean($_POST[$key]);
    }
}

// Email config
$to = 'contact@designesia.com';
$subject = 'New Reservation';

// Build message
$message = "New Reservation Details:\n\n";
$message .= "Name: $name\n";
$message .= "Email: $email\n";
$message .= "Phone: $phone\n";
$message .= "Date: $date\n";
$message .= "Room Count: $room_count\n";
$message .= "Adults: $adult\n";
$message .= "Children: $children\n";

if (!empty($room_types)) {
    foreach ($room_types as $index => $room) {
        $message .= "Room Type " . ($index + 1) . ": $room\n";
    }
}

$message .= "Message: $msg\n";

// Headers (FIXED)
$headers = "From: $name <$email>\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

// Send email
if (mail($to, $subject, $message, $headers)) {
    echo 'sent';
} else {
    echo 'failed';
}
?>