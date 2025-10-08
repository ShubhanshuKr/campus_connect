<?php
session_start();
include("includes/db_connect.php");

$current_user = $_SESSION['user_id'];
$receiver_id = intval($_POST['receiver_id'] ?? 0);
$message = trim($_POST['message'] ?? '');

if(!$receiver_id || !$message) exit();

$stmt = $conn->prepare("INSERT INTO messages(sender_id, receiver_id, message, created_at) VALUES(?,?,?,NOW())");
$stmt->bind_param("iis", $current_user, $receiver_id, $message);
$stmt->execute();
$stmt->close();
?>