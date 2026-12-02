<?php
session_start();
include 'db.php';

/* CHECK ADMIN LOGIN */
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

/* MARK AS COMPLETED */
if(isset($_GET['complete'])){

    $appointmentId = $_GET['complete'];

    mysqli_query($conn,
    "UPDATE appointment
    SET status='Completed'
    WHERE appointment_id='$appointmentId'");

    echo "<script>
    alert('Appointment Completed');
    window.location='view_appointments.php';
    </script>";
}

/* SEARCH */
$search = "";

if(isset($_GET['search']) && 
!empty(trim($_GET['search']))){

    $search = mysqli_real_escape_string(
    $conn,
    $_GET['search']
    );

    $query = "
    SELECT * FROM appointment
    WHERE patient_id LIKE '%$search%'
    OR patient_name LIKE '%$search%'
    OR doctor_name LIKE '%$search%'
    ORDER BY appointment_id DESC
    ";
}
else{

    $query = "
    SELECT * FROM appointment
    ORDER BY appointment_id DESC
    ";
}

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
<title>View Appointments</title>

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

/* SEARCH */

.search-box{
    margin-bottom:20px;
    display:flex;
    gap:10px;
}

.search-box input{
    width:300px;
    padding:12px;
    border:1px solid #ccc;
    border-radius:8px;
    outline:none;
}

.search-box button{
    background:#2c5f8a;
    color:white;
    border:none;
    padding:12px 18px;
    border-radius:8px;
    cursor:pointer;
}

.search-box button:hover{
    background:#1d4566;
}

/* TABLE */

.table-box{
    background:white;
    border-radius:15px;
    overflow:auto;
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

.complete-btn{
    background:#2c5f8a;
    color:white;
    padding:8px 12px;
    border-radius:6px;
    text-decoration:none;
}

.complete-btn:hover{
    background:#1d4566;
}

</style>
</head>

<body>

<div class="header">

<h2>Appointments</h2>

<a href="admin_dashboard.php"
class="back-btn">
Dashboard
</a>

</div>

<div class="container">

<form method="GET" class="search-box">

<input type="text"
name="search"
placeholder="Search Patient ID / Name / Doctor"
value="<?php echo $search; ?>"
oninput="checkSearch(this)">

<button type="submit">
Search
</button>

</form>

<div class="table-box">

<table>

<tr>
<th>ID</th>
<th>Patient ID</th>
<th>Patient Name</th>
<th>Doctor</th>
<th>Date</th>
<th>Time</th>
<th>Symptoms</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php
if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){
?>

<tr>

<td>
<?php echo $row['appointment_id']; ?>
</td>

<td>
<?php echo $row['patient_id']; ?>
</td>

<td>
<?php echo $row['patient_name']; ?>
</td>

<td>
<?php echo $row['doctor_name']; ?>
</td>

<td>
<?php echo $row['appointment_date']; ?>
</td>

<td>
<?php echo $row['appointment_time']; ?>
</td>

<td>
<?php echo $row['symptoms']; ?>
</td>

<td>

<?php
if($row['status']=="Pending"){
    echo "<span style='color:orange;
    font-weight:bold;'>
    Pending
    </span>";
}
elseif($row['status']=="Confirmed"){
    echo "<span style='color:green;
    font-weight:bold;'>
    Confirmed
    </span>";
}
elseif($row['status']=="Completed"){
    echo "<span style='color:blue;
    font-weight:bold;'>
    Completed
    </span>";
}
else{
    echo "<span style='color:red;
    font-weight:bold;'>
    Cancelled
    </span>";
}
?>

</td>

<td>

<?php
if($row['status']=="Confirmed"){
?>

<a class="complete-btn"
href="view_appointments.php?complete=<?php echo $row['appointment_id']; ?>">
Complete
</a>

<?php
}
elseif($row['status']=="Completed"){
    echo "<span style='color:blue;
    font-weight:bold;'>
    Done
    </span>";
}
elseif($row['status']=="Pending"){
    echo "<span style='color:orange;
    font-weight:bold;'>
    Waiting
    </span>";
}
else{
    echo "-";
}
?>

</td>
</tr>

<?php
}
}else{
?>

<tr>
<td colspan="9">
No Appointments Found
</td>
</tr>

<?php } ?>

</table>

</div>

</div>

<script>
function checkSearch(input){

    if(input.value.trim() === ""){
        window.location =
        "view_appointments.php";
    }

}
</script>

</body>
</html>