
<?php
$host = "sql102.infinityfree.com";
$user = "if0_40554832";
$pass = "3tgbdfaw";
$db   = "if0_40554832_AROHA";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database connection failed");
}
?>

