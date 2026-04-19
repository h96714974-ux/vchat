<?php
session_start();
include "db.php";

$my_id = $_SESSION['user_id'];
$other_id = $_GET['user_id'];

$messages = mysqli_query($conn, "
SELECT * FROM messages 
WHERE (sender_id=$my_id AND receiver_id=$other_id)
OR (sender_id=$other_id AND receiver_id=$my_id)
ORDER BY id ASC
");

while($msg = mysqli_fetch_assoc($messages)){
    if($msg['sender_id'] == $my_id){
        echo "<p class='msg-right'>".$msg['message']."</p>";
    } else {
        echo "<p class='msg-left'>".$msg['message']."</p>";
    }
}
?>