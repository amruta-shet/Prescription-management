<?php
session_start();
include 'db.php';

/* CHECK ADMIN LOGIN */
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

/* TOTAL PATIENTS */
$patientQuery = mysqli_query($conn,
"SELECT COUNT(*) AS total FROM regg");
$patientData = mysqli_fetch_assoc($patientQuery);
$totalPatients = $patientData['total'];

/* TOTAL DOCTORS */
$doctorQuery = mysqli_query($conn,
"SELECT COUNT(*) AS total FROM doctors");
$doctorData = mysqli_fetch_assoc($doctorQuery);
$totalDoctors = $doctorData['total'];

/* TOTAL APPOINTMENTS */
$appointmentQuery = mysqli_query($conn,
"SELECT COUNT(*) AS total FROM appointment");
$appointmentData = mysqli_fetch_assoc($appointmentQuery);
$totalAppointments = $appointmentData['total'];

/* TODAY APPOINTMENTS */
$today = date('Y-m-d');

$todayQuery = mysqli_query($conn,
"SELECT COUNT(*) AS total 
FROM appointment
WHERE appointment_date='$today'");

$todayData = mysqli_fetch_assoc($todayQuery);
$todayAppointments = $todayData['total'];

/* DOCTOR WISE APPOINTMENTS */
$doctorReportQuery = mysqli_query($conn,
"SELECT doctor_name,
COUNT(*) AS total_appointments
FROM appointment
GROUP BY doctor_name");
?>

<!DOCTYPE html>
<html>
<head>
<title>Reports</title>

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

/* CONTAINER */

.container{
    padding:30px;
}

/* CARDS */

.cards{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:20px;
    margin-bottom:30px;
}

.card{
    background:white;
    padding:25px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.card h3{
    color:#555;
    margin-bottom:10px;
}

.card h1{
    color:#2c5f8a;
    font-size:35px;
}

/* TABLE */

.table-box{
    background:white;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#2c5f8a;
    color:white;
    padding:15px;
}

td{
    padding:15px;
    text-align:center;
    border-bottom:1px solid #ddd;
}

tr:hover{
    background:#f2f2f2;
}

h2{
    margin-bottom:20px;
    color:#2c5f8a;
}

</style>
</head>

<body>

<div class="header">

<h1>Reports</h1>

<a href="admin_dashboard.php"
class="back-btn">
Dashboard
</a>

</div>

<div class="container">

<div class="cards">

<div class="card">
<h3>Total Patients</h3>
<h1><?php echo $totalPatients; ?></h1>
</div>

<div class="card">
<h3>Total Doctors</h3>
<h1><?php echo $totalDoctors; ?></h1>
</div>

<div class="card">
<h3>Total Appointments</h3>
<h1><?php echo $totalAppointments; ?></h1>
</div>

<div class="card">
<h3>Today's Appointments</h3>
<h1><?php echo $todayAppointments; ?></h1>
</div>

</div>

<h2>Doctor-wise Appointments</h2>

<div class="table-box">

<table>

<tr>
<th>Doctor Name</th>
<th>Total Appointments</th>
</tr>

<?php
if(mysqli_num_rows($doctorReportQuery)>0){

while($row=mysqli_fetch_assoc($doctorReportQuery)){
?>

<tr>

<td>
<?php echo $row['doctor_name']; ?>
</td>

<td>
<?php echo $row['total_appointments']; ?>
</td>

</tr>

<?php
}
}else{
?>

<tr>
<td colspan="2">
No Report Data Found
</td>
</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>