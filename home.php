<?php
session_start();
include "db.php";

$my_id = $_SESSION['user_id'];

$query = "
SELECT DISTINCT 
    CASE 
        WHEN sender_id = $my_id THEN receiver_id
        ELSE sender_id
    END AS user_id
FROM messages
WHERE sender_id = $my_id OR receiver_id = $my_id
";

$result = mysqli_query($conn, $query);

while($row = mysqli_fetch_assoc($result)){
    $uid = $row['user_id'];

    $user = mysqli_fetch_assoc(
        mysqli_query($conn, "SELECT username FROM users WHERE id=$uid")
    );

    echo "<a href='chat.php?user_id=$uid'>".$user['username']."</a><br>";
}
?>