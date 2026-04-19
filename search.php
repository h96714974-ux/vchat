<?php
session_start();
include "db.php";

$search = $_GET['search'] ?? '';
$my_id = $_SESSION['user_id'];

if($search == '') exit();

$res = mysqli_query($conn, "
SELECT * FROM users 
WHERE username LIKE '%$search%' 
AND id != $my_id
");

while($u = mysqli_fetch_assoc($res)){

    // 🔥 fallback DP fix
    $dp = (!empty($u['profile_pic']) && file_exists("uploads/".$u['profile_pic']))
          ? $u['profile_pic']
          : "default.jpg";

    echo "<div onclick='openChat(".$u['id'].",\"".$u['username']."\",\"".$dp."\")'>
            <img src='uploads/".$dp."' class='dp'>
            <span>".$u['username']."</span>
          </div>";
}
?>