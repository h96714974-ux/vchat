<?php
include "db.php";

$msg = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // 🖼️ IMAGE UPLOAD
    $imgName = "default.png";

    if(!empty($_FILES['dp']['name'])){
        $imgName = time() . "_" . $_FILES['dp']['name'];
        move_uploaded_file($_FILES['dp']['tmp_name'], "uploads/" . $imgName);
    }

    $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");

    if(mysqli_num_rows($check) > 0){
        $msg = "Username already taken!";
    } else {
        mysqli_query($conn, "INSERT INTO users(username,password,profile_pic) VALUES('$username','$password','$imgName')");
        $msg = "Registered successfully!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register - VChat</title>

<style>
/* SAME STYLE */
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
}

h2{color:#fff;text-align:center;}

input{
    width:100%;
    padding:12px;
    margin:8px 0;
    border:none;
    border-radius:8px;
    background:#2a2a2a;
    color:#fff;
}

button{
    width:100%;
    padding:12px;
    background:#25d366;
    border:none;
    border-radius:8px;
    color:white;
}

.msg{color:red;text-align:center;margin-top:10px;}
.success{color:#25d366;}
a{color:#25d366;text-align:center;display:block;margin-top:10px;}
</style>

</head>
<body>

<div class="box">

<h2>Create Account</h2>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="username" placeholder="Enter Username" required>
    <input type="password" name="password" placeholder="Enter Password" required>

    <!-- 🖼️ PROFILE PIC -->
    <input type="file" name="dp">

    <button type="submit">Register</button>
</form>

<?php if($msg): ?>
    <div class="msg <?php echo (strpos($msg,'success')!==false)?'success':''; ?>">
        <?php echo $msg; ?>
    </div>
<?php endif; ?>

<a href="login.php">Already have account? Login</a>

</div>

</body>
</html>