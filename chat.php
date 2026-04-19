<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>VChat</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="chat.css">
</head>

<body>

<div class="container">

    <!-- SIDEBAR -->
    <div class="sidebar">

        <div class="search-box">
            <span class="icon">🔍</span>
            <input type="text" id="search" placeholder="Search contact">
        </div>

        <div id="userList"></div>

    </div>

    <!-- CHAT AREA -->
    <div class="chat-area">

        <!-- HEADER -->
        <div id="chatHeader">
            <div class="chat-info">
                <button class="back-btn" onclick="goBack()">←</button>
                <img id="chatDp" class="dp" src="uploads/default.jpg">
                <span id="chatName">Select user</span>
            </div>

            <a href="login.php" class="logout-btn">Logout</a>
        </div>

        <div id="messages"></div>

        <div class="input-box">
            <input id="msg" placeholder="Type a message">
            <button onclick="sendMsg()">➤</button>
        </div>

    </div>

</div>

<script src="script.js"></script>

</body>
</html>