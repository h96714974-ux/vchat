<?php
session_start();
include "db.php";

$my_id = $_SESSION['user_id'];

$q = "
SELECT DISTINCT 
CASE 
    WHEN sender_id = $my_id THEN receiver_id
    ELSE sender_id
END as uid
FROM messages
WHERE sender_id=$my_id OR receiver_id=$my_id
";

$res = mysqli_query($conn, $q);

while($row = mysqli_fetch_assoc($res)){
    $uid = $row['uid'];

    $u = mysqli_fetch_assoc(
        mysqli_query($conn, "SELECT username, profile_pic FROM users WHERE id=$uid")
    );

    // 🔥 FORCE FIX
    $dp = (!empty($u['profile_pic']) && file_exists("uploads/".$u['profile_pic']))
          ? $u['profile_pic']
          : "default.jpg";

    echo "<div onclick='openChat(".$uid.",\"".$u['username']."\",\"".$dp."\")'>
            <img src='uploads/".$dp."' class='dp'>
            <span>".$u['username']."</span>
          </div>";
}
?>