<?php
session_start();
include "db.php";

// check login
if(!isset($_SESSION['user_id'])){
    exit("Not logged in");
}

$sender = $_SESSION['user_id'];
$receiver = $_POST['receiver_id'] ?? '';
$message = trim($_POST['message'] ?? '');

// validation
if($receiver == '' || $message == ''){
    exit();
}

// prepared statement (SAFE 🔥)
$stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, message) VALUES (?, ?, ?)");
$stmt->bind_param("iis", $sender, $receiver, $message);
$stmt->execute();
?>