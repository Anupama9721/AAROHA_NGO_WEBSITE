<?php
header('Content-Type: text/plain');

include 'connect.php';

$name     = trim($_POST['name'] ?? '');
$email    = trim($_POST['email'] ?? '');
$phone    = trim($_POST['phone'] ?? '');
$area     = trim($_POST['area'] ?? '');
$interest = trim($_POST['interest'] ?? '');

if ($name === '' || $email === '' || $phone === '' || $area === '') {
    echo "All fields are required.";
    exit;
}

$stmt = $conn->prepare(
    "INSERT INTO volunteers (name, email, phone, area, interest)
     VALUES (?, ?, ?, ?, ?)"
);
$stmt->bind_param("sssss", $name, $email, $phone, $area, $interest);

if ($stmt->execute()) {
    echo "Thank you! Your details have been saved.";
} else {
    echo "Database error. Please try again later.";
}

$stmt->close();
$conn->close();
?>
