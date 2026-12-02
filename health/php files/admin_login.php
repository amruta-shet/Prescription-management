<?php
session_start();
include 'db.php';

if(isset($_SESSION['admin'])){
    header("Location: admin_dashboard.php");
    exit();
}

if(isset($_POST['login'])){

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = "SELECT * FROM admin 
              WHERE username='$username' 
              AND password='$password'";

    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) > 0){

        $_SESSION['admin'] = $username;

        echo "<script>
        alert('Admin Login Successful');
        window.location='admin_dashboard.php';
        </script>";

    }else{

        echo "<script>
        alert('Invalid Username or Password');
        </script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI';
}

body{
    background:#def2f1;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.container{
    width:400px;
    background:white;
    padding:35px;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,0.2);
}

h2{
    text-align:center;
    color:#2c5f8a;
    margin-bottom:25px;
}

input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:1px solid #ccc;
    border-radius:8px;
    font-size:15px;
}

button{
    width:100%;
    padding:12px;
    background:#2c5f8a;
    color:white;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-size:16px;
}

button:hover{
    background:#1d4566;
}

.admin-icon{
    text-align:center;
    font-size:50px;
    margin-bottom:10px;
}

</style>
</head>

<body>

<div class="container">

    <div class="admin-icon">👨‍⚕️</div>

    <h2>Admin Login</h2>

    <form method="POST">

        <input type="text"
        name="username"
        placeholder="Enter Username"
        required>

        <input type="password"
        name="password"
        placeholder="Enter Password"
        required>

        <button type="submit" name="login">
            Login
        </button>

    </form>

</div>

</body>
</html>