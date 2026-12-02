<?php
session_start();
include 'db.php';

if (!isset($_GET['patient_id'])) {
    die("Patient ID Missing");
}

$patient_id = $_GET['patient_id'];

/* FETCH ALL PRESCRIPTIONS */
$sql = "SELECT * FROM prescriptions 
        WHERE patient_id='$patient_id'
        ORDER BY id DESC 
        LIMIT 1";

$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    die("No Prescription Found");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Prescription History</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg,#eef4ff,#dbeafe);
    padding:40px 20px;
}

.history-card{
    max-width:950px;
    margin:auto;
    background:rgba(255,255,255,0.95);
    border-radius:28px;
    padding:35px;
    box-shadow:0 10px 30px rgba(0,0,0,0.12);
}

h2{
    text-align:center;
    color:#3a6ea5;
    font-size:34px;
    margin-bottom:35px;
}

.box{
    background:white;
    border-radius:22px;
    padding:25px;
    margin-bottom:28px;
    box-shadow:0 5px 18px rgba(0,0,0,0.08);
    border-left:6px solid #3a6ea5;
}

.box b{
    color:#3a6ea5;
    font-size:22px;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

th{
    background:linear-gradient(135deg,#3a6ea5,#5fa8d3);
    color:white;
    padding:15px;
}

td{
    padding:14px;
    background:#f9fbff;
    border-bottom:1px solid #e5e7eb;
    text-align:center;
}

.advice-text{
    margin-top:15px;
    font-size:16px;
    line-height:1.8;
    color:#444;
}

a{
    display:inline-block;
    background:#3a6ea5;
    color:white;
    padding:8px 14px;
    border-radius:10px;
    text-decoration:none;
}

</style>
</head>

<body>

<div class="history-card">

<h2>Prescription History</h2>

<?php 
while($prescription = mysqli_fetch_assoc($result)) {

$prescription_id = $prescription['id'];
?>

<div class="box">

<b>Date :</b> <?php echo $prescription['date']; ?>

<br><br>

<!-- MEDICINES -->

<b>Medicines</b>

<table>

<tr>
<th>Medicine Name</th>
<th>Dosage</th>
<th>Timing</th>
<th>Days</th>
</tr>

<?php

$med_sql = "SELECT * FROM prescription_medicines 
            WHERE prescription_id='$prescription_id'";

$med_result = mysqli_query($conn, $med_sql);

while($med = mysqli_fetch_assoc($med_result)){
    
?>
<?php print_r($med); ?>

<tr>

<td><?php echo $med['medicine_name']; ?></td>

<td><?php echo $med['dosage']; ?></td>

<td><?php echo $med['timing']; ?></td>

<td><?php echo $med['duration']; ?></td>

</tr>

<?php } ?>

</table>

<br><br>

<!-- TESTS -->

<b>Tests</b>

<table>

<tr>
<th>Test Name</th>
<th>Visibility</th>
<th>Report</th>
</tr>

<?php

$test_sql = "SELECT * FROM prescription_tests 
             WHERE prescription_id='$prescription_id'";

$test_result = mysqli_query($conn, $test_sql);

while($test = mysqli_fetch_assoc($test_result)){
?>

<tr>

<td><?php echo $test['test_name']; ?></td>

<td><?php echo $test['report_visibility']; ?></td>

<td>

<?php if(!empty($test['report_file'])) { ?>

<a href="<?php echo $test['report_file']; ?>" target="_blank">
View File
</a>

<?php } else { ?>

No File

<?php } ?>

</td>

</tr>

<?php } ?>

</table>

<br><br>

<!-- ADVICE -->

<b>Advice</b>

<div class="advice-text">

<?php echo nl2br($prescription['advice']); ?>

</div>

</div>

<?php } ?>

</div>

</body>
</html>