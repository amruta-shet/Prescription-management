<?php
session_start();
include 'db.php';

/* CHECK ADMIN LOGIN */
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

/* ADD DOCTOR */
if(isset($_POST['add_doctor'])){

    $doctor_id = mysqli_real_escape_string(
    $conn,
    $_POST['doctor_id']
    );

    $name = mysqli_real_escape_string(
    $conn,
    $_POST['name']
    );

    $email = mysqli_real_escape_string(
    $conn,
    $_POST['email']
    );

    $password = mysqli_real_escape_string(
    $conn,
    $_POST['password']
    );

    $hospital_name = mysqli_real_escape_string(
    $conn,
    $_POST['hospital_name']
    );

    $department_name = mysqli_real_escape_string(
    $conn,
    $_POST['department_name']
    );

    /* CHECK DUPLICATE EMAIL */
    $checkQuery = mysqli_query($conn,
    "SELECT * FROM doctors 
    WHERE email='$email'");

    if(mysqli_num_rows($checkQuery) > 0){

        echo "<script>
        alert('Doctor Email Already Exists');
        </script>";
    }
    else{

        $insertQuery = "
        INSERT INTO doctors
        (doctor_id,name,email,password,
        hospital_name,department_name)

        VALUES(
        '$doctor_id',
        '$name',
        '$email',
        '$password',
        '$hospital_name',
        '$department_name'
        )
        ";

        if(mysqli_query($conn,$insertQuery)){

            echo "<script>
            alert('Doctor Added Successfully');
            window.location='view_doctors.php';
            </script>";
        }
        else{

            echo "<script>
            alert('Failed To Add Doctor');
            </script>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Doctor</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI';
}

body{
    background:#f4f6f9;
}

/* HEADER */

.header{
    background:#2c5f8a;
    color:white;
    padding:18px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.back-btn{
    text-decoration:none;
    background:white;
    color:#2c5f8a;
    padding:10px 15px;
    border-radius:8px;
    font-weight:bold;
}

/* FORM */

.container{
    display:flex;
    justify-content:center;
    align-items:center;
    padding:40px;
}

.form-box{
    width:500px;
    background:white;
    padding:35px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.form-box h2{
    text-align:center;
    color:#2c5f8a;
    margin-bottom:25px;
}

input{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:8px;
}

button{
    width:100%;
    padding:12px;
    border:none;
    background:#2c5f8a;
    color:white;
    border-radius:8px;
    cursor:pointer;
    font-size:16px;
}

button:hover{
    background:#1d4566;
}

</style>
</head>

<body>

<div class="header">

<h2>Add Doctor</h2>

<a href="view_doctors.php"
class="back-btn">
Back
</a>

</div>

<div class="container">

<div class="form-box">

<h2>Doctor Registration</h2>

<form method="POST">

<input type="text"
name="doctor_id"
placeholder="Doctor ID"
required>

<input type="text"
name="name"
placeholder="Doctor Name"
required>

<input type="email"
name="email"
placeholder="Email"
required>

<input type="password"
name="password"
placeholder="Password"
required>

<input type="text"
name="hospital_name"
placeholder="Hospital Name"
required>

<input type="text"
name="department_name"
placeholder="Department Name"
required>

<button type="submit"
name="add_doctor">
Add Doctor
</button>

</form>

</div>

</div>

</body>
</html>