<?php
session_start();
include "db.php";

$msg = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $res = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    $user = mysqli_fetch_assoc($res);

    if($user && password_verify($password, $user['password'])){
        $_SESSION['user_id'] = $user['id'];
        header("Location: chat.php");
        exit();
    } else {
        $msg = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login - VChat</title>

<style>
body{
    margin:0;
    padding:0;
    font-family: Arial;
    background: #0d0d0d;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.box{
    background:#1a1a1a;
    padding:30px;
    border-radius:15px;
    width:320px;
    box-shadow:0 0 20px rgba(0,0,0,0.7);
}

h2{
    text-align:center;
    color:#fff;
    margin-bottom:20px;
}

input{
    width:100%;
    padding:12px;
    margin:8px 0;
    border:none;
    outline:none;
    border-radius:8px;
    background:#2a2a2a;
    color:#fff;
}

input::placeholder{
    color:#aaa;
}

button{
    width:100%;
    padding:12px;
    margin-top:10px;
    border:none;
    border-radius:8px;
    background:#25d366;
    color:white;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#1ebe5d;
}

.msg{
    color:#ff4d4d;
    text-align:center;
    margin-top:10px;
}

a{
    display:block;
    text-align:center;
    margin-top:15px;
    color:#25d366;
    text-decoration:none;
}
</style>

</head>
<body>

<div class="box">

<h2>Welcome Back</h2>

<form method="POST">
    <input type="text" name="username" placeholder="Enter Username" required>
    <input type="password" name="password" placeholder="Enter Password" required>
    <button type="submit">Login</button>
</form>

<?php if($msg): ?>
    <div class="msg"><?php echo $msg; ?></div>
<?php endif; ?>

<a href="register.php">Create new account</a>

</div>

</body>
</html>