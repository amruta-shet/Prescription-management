<?php
session_start();
include 'db.php';

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

/* 🔐 CHECK LOGIN */
if (!isset($_SESSION['doctor_id'])) {
    header("Location: login.php");
    exit();
}

$doctor_id = $_SESSION['doctor_id'];
$name = $_SESSION['name'];

/* ✅ MARK APPOINTMENT AS COMPLETED */
if(isset($_POST['done_btn'])){

    $appointment_id = $_POST['appointment_id'];

    $update = "UPDATE appointment 
               SET status='Completed'
               WHERE appointment_id='$appointment_id'
               AND doctor_id='$doctor_id'";

    if(mysqli_query($conn, $update)){
        echo "<script>
        alert('Appointment Completed');
        window.location.href='dashbordd.php?filter=today';
        </script>";
        exit();
    }
}

/* 📊 COUNTS */
$today = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as total FROM appointment 
 WHERE appointment_date = CURDATE() 
 AND doctor_id = '$doctor_id'
 AND status != 'Completed'"))['total'];

$upcoming = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as total FROM appointment 
 WHERE appointment_date > CURDATE() AND doctor_id='$doctor_id'"))['total'];

$completed = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as total FROM appointment
 WHERE status='Completed' AND doctor_id='$doctor_id'"))['total'];

$missed = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as total FROM appointment
 WHERE appointment_date < CURDATE() AND status!='Completed' AND doctor_id='$doctor_id'"))['total'];

/* 🔍 FILTER */
$filter = $_GET['filter'] ?? 'today';

/* 📋 DATA */
if ($filter == 'today') {
   $list = mysqli_query($conn,"SELECT * FROM appointment WHERE appointment_date=CURDATE() AND doctor_id='$doctor_id'AND status!='Completed'");
}
elseif ($filter == 'upcoming') {
    $list = mysqli_query($conn,"SELECT * FROM appointment WHERE appointment_date > CURDATE() AND doctor_id='$doctor_id'");
}
elseif ($filter == 'completed') {
    $list = mysqli_query($conn,"SELECT * FROM appointment WHERE status='Completed' AND doctor_id='$doctor_id'");
}
elseif ($filter == 'missed') {
    $list = mysqli_query($conn,"SELECT * FROM appointment WHERE appointment_date < CURDATE() AND status!='Completed' AND doctor_id='$doctor_id'");
}
else {
    $list = mysqli_query($conn,"SELECT * FROM appointment WHERE doctor_id='$doctor_id'");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Doctor Dashboard</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family: Arial, sans-serif;
    background: #eef4ff;

    min-height:100vh;
    display:flex;
    flex-direction:column;
}
/* HEADER */

.header{
    background: linear-gradient(135deg,#3a6ea5);
    color:white;
    padding:20px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 4px 10px rgba(0,0,0,0.15);
}

.header h2{
    font-size:28px;
}

.logout-btn{
    background:white;
    color:#007bff;
    border:none;
    padding:10px 18px;
    border-radius:8px;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

.logout-btn:hover{
    background:#dfefff;
    transform:scale(1.05);
}

/* CARDS */

.cards{
    display:flex;
    justify-content:center;
    gap:20px;
    flex-wrap:wrap;
    margin:30px 20px;
}

.cards a{
    text-decoration:none;
}

.card{
    width:130px;
    padding:15px 10px;
    border-radius:15px;
    color:white;
    text-align:center;
    font-weight:bold;
    font-size:16px;
    transition:0.3s;
    box-shadow:0 4px 10px rgba(0,0,0,0.15);
}
.card:hover{
    transform:translateY(-8px);
}

/* ALL BLUE SHADES */

.blue{
    background:linear-gradient(135deg,#3a6ea5, #5fa8d3ee);
}

.purple{
    background:linear-gradient(135deg,#3a6ea5, #5fa8d3ee);
}

.green{
    background:linear-gradient(135deg,#3a6ea5, #5fa8d3ee);
}

.red{
    background:linear-gradient(135deg,#3a6ea5, #5fa8d3ee);
}

/* TITLE */

.page-title{
    text-align:center;
    margin-bottom:20px;
    color:#3a6ea5;
    font-size:30px;
    font-weight:bold;
}

/* TABLE */

.table-box{
    width:92%;
    margin:auto;
    background:white;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:linear-gradient(135deg,#3a6ea5, #5fa8d3ee);
    color:white;
    padding:16px;
    font-size:17px;
}

td{
    padding:15px;
    text-align:center;
    border-bottom:1px solid #eee;
}

tr{
    transition:0.3s;
}

tr:hover{
    background:#f5f9ff;
    transform:translateY(-4px);
    box-shadow:0 4px 10px rgba(0,0,0,0.08);
}
/* BUTTONS */

.btn{
    padding:8px 16px;
    border:none;
    border-radius:25px;
    color:white;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

.btn:hover{
    transform:scale(1.08);
}

.pending{
    background:#3a6ea5;
}

.upcoming{
    background:#3a6ea5;
}

.completed{
    background:#3a6ea5;
}

.missed{
    background:#3a6ea5;
}

/* MOBILE */

@media(max-width:768px){

.cards{
    flex-direction:column;
    align-items:center;
}

.card{
    width:90%;
}

.header{
    flex-direction:column;
    gap:15px;
    text-align:center;
}

}
@media(max-width:768px){

cards{
...
}

}

footer{
    margin-top:auto;
    background:#3a6ea5;
    color:white;
    text-align:center;
    padding:15px;
    font-weight:bold;
}
/*.btn-completed{
    margin-top:5px;
}*/

</style>

</style>
</head>

<body>
    

<!-- HEADER -->
<div class="header">

    <h2>Welcome Dr. <?php echo $name; ?></h2>

    <a href="logout.php">
        <button class="logout-btn">Logout</button>
    </a>

</div>

<!-- CARDS -->
<div class="cards">

<a href="?filter=today">
<div class="card blue">
<?php echo $today; ?><br><br>
Today
</div>
</a>

<a href="?filter=upcoming">
<div class="card purple">
<?php echo $upcoming; ?><br><br>
Upcoming
</div>
</a>

<a href="?filter=missed">
<div class="card red">
<?php echo $missed; ?><br><br>
Missed
</div>
</a>

<a href="?filter=completed">
<div class="card green">
<?php echo $completed; ?><br><br>
Completed
</div>
</a>

</div>

<h2 class="page-title">
<?php echo ucfirst($filter); ?> Appointments
</h2>

<!-- TABLE -->
<div class="table-box">

<table>

<tr>
    <th>Patient Name</th>
    <th>Date</th>
    <th>Status</th>
</tr>

<?php 
if ($list && mysqli_num_rows($list) > 0) {

while($row = mysqli_fetch_assoc($list)) {

/* 🔥 STATUS LOGIC */
if ($row['status'] == 'Completed') {
    $status = "Completed";
}
elseif ($row['appointment_date'] == date('Y-m-d')) {
    $status = "Pending";
}
elseif ($row['appointment_date'] > date('Y-m-d')) {
    $status = "Upcoming";
}
else {
    $status = "Missed";
}
?>

<tr>

<td><?php echo $row['patient_name']; ?></td>

<td><?php echo $row['appointment_date']; ?></td>

<td>

<?php if ($status == "Pending") { ?>

<a href="prescriptionn.php?patient_id=<?php echo $row['patient_id']; ?>&appointment_date=<?php echo $row['appointment_date']; ?>">
<button class="btn pending">Pending</button>
</a>

<?php } elseif ($status == "Upcoming") { ?>

<button class="btn upcoming">Upcoming</button>

<?php } elseif ($status == "Missed") { ?>

<button class="btn missed">Missed</button>

<?php } else { ?>

<a href="history.php?patient_id=<?php echo $row['patient_id']; ?>"> 
<button class="btn completed">
    Completed</button>
</a>
<?php } ?>

<?php if($row['status'] == 'Approved') { ?>

<form method="POST">
    <input type="hidden" name="appointment_id" value="<?php echo $row['appointment_id']; ?>">

    <button type="submit" name="done_btn" class="btn completed">
        Done
    </button>
</form>

<?php } ?>

</td>

</tr>

<?php } 

} else { ?>

<tr>
<td colspan="3">No records found</td>
</tr>

<?php } ?>

</table>

</div>
<footer>
    <p>© 2026 Rule-Based Health Decision & Compliance System</p>
</footer>

</body>
</html>