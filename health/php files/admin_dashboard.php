<?php
session_start();
include 'db.php';

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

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

.header h2{
    font-size:26px;
}

.logout{
    text-decoration:none;
    background:white;
    color:#2c5f8a;
    padding:10px 18px;
    border-radius:8px;
    font-weight:bold;
}

.logout:hover{
    background:#ddd;
}

/* CONTAINER */

.container{
    padding:60px;
}

/* MENU */

.menu{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:25px;
    max-width:700px;
    margin:auto;
}

.menu a{
    text-decoration:none;
    background:white;
    color:#2c5f8a;
    padding:45px;
    border-radius:18px;
    text-align:center;
    font-size:22px;
    font-weight:bold;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    transition:0.3s;
}

.menu a:hover{
    transform:translateY(-5px);
}

</style>
</head>

<body>

<div class="header">

    <h2>Admin Dashboard</h2>

    <a class="logout"
    href="logout.php">
    Logout
    </a>

</div>

<div class="container">

<div class="menu">

<a href="view_patients.php">
👤 View Patients
</a>

<a href="view_doctors.php">
🩺 View Doctors
</a>

<a href="view_appointments.php">
📅 View Appointments
</a>

<a href="reports.php">
📊 Reports
</a>

</div>

</div>

</body>
</html>