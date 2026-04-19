<?php
session_start();

// agar login hai → chat/home bhej
if(isset($_SESSION['user_id'])){
    header("Location: home.php");
    exit();
}

// agar login nahi → login page bhej
else{
    header("Location: login.php");
    exit();
}
?>