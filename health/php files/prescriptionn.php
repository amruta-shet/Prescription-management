<?php
session_start();
include 'db.php';

/* 🔐 CHECK LOGIN */
if (!isset($_SESSION['doctor_id']) || !isset($_SESSION['name'])) {
    header("Location: login.php");
    exit();
}

$doctor_id = $_SESSION['doctor_id'];
$doctor_name = $_SESSION['name'];

/* GET DATA */
if (!isset($_GET['patient_id']) || !isset($_GET['appointment_date'])) {
    die("Missing data");
}

$patient_id = mysqli_real_escape_string($conn, $_GET['patient_id']);
$date= mysqli_real_escape_string($conn, $_GET['appointment_date']);

/* FETCH PATIENT */
$res = mysqli_query($conn, "SELECT * FROM regg WHERE patient_id='$patient_id'");
if (!$res || mysqli_num_rows($res) == 0) {
    die("Patient not found");
}
$patient = mysqli_fetch_assoc($res);

/* FORM SUBMIT */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $suggestion = mysqli_real_escape_string($conn, $_POST['suggestion']);
    $next_visit = $_POST['next_visit'];

/* 1️⃣ INSERT MAIN PRESCRIPTION */
$insert = mysqli_query($conn, "INSERT INTO prescriptions
(patient_id, doctor_id, date, advice)
VALUES ('$patient_id','$doctor_id',CURDATE(),'$suggestion')");

if (!$insert) {
    die(mysqli_error($conn));
}

$prescription_id = mysqli_insert_id($conn);

    /* 2️⃣ SAVE MEDICINES */
    $medicines = $_POST['medicine'];
    $dosages = $_POST['dosage'];
    $timings = $_POST['timing'];
    $days = $_POST['days'];

    for ($i = 0; $i < count($medicines); $i++) {
        $med = mysqli_real_escape_string($conn, $medicines[$i]);
        $dos = mysqli_real_escape_string($conn, $dosages[$i]);
       $tim = mysqli_real_escape_string($conn, $timings[$i]);
    $day = mysqli_real_escape_string($conn, $days[$i]);

    if (!empty($med)) {
        mysqli_query($conn, "INSERT INTO prescription_medicines 
        (prescription_id, medicine_name, dosage, timing, duration)
       VALUES ('$prescription_id','$med','$dos','$tim','$day')");
    }
    }
    /* 3️⃣ SAVE TESTS + FILE UPLOAD */
    $tests = $_POST['test'];
    $visibility = $_POST['visibility'];
    $uploadDir = "uploads/";

    for ($i = 0; $i < count($tests); $i++) {

        $test_name = mysqli_real_escape_string($conn, $tests[$i]);
        $vis = mysqli_real_escape_string($conn, $visibility[$i]);

        $fileName = $_FILES['report']['name'][$i];
        $tmpName = $_FILES['report']['tmp_name'][$i];

        $filePath = "";

        if (!empty($fileName)) {
            $filePath = $uploadDir . time() . "_" . basename($fileName);
            move_uploaded_file($tmpName, $filePath);
        }

        if (!empty($test_name)) {
            mysqli_query($conn, "INSERT INTO prescription_tests 
            (prescription_id, test_name, report_visibility, report_file)
            VALUES ('$prescription_id','$test_name','$vis','$filePath')");
        }
    }

    /* 4️⃣ MARK CURRENT APPOINTMENT AS COMPLETED */
    mysqli_query($conn, "UPDATE appointment
    SET status='Completed'
    WHERE patient_id='$patient_id' 
    AND doctor_id='$doctor_id' 
    AND appointment_date='$appointment_date'");

    /* 5️⃣ CREATE NEXT VISIT (FUTURE → PENDING) */
    if (!empty($next_visit)) {
        mysqli_query($conn, "INSERT INTO appointment 
        (patient_id, doctor_id, patient_name, appointment_date, phone, status)
        VALUES 
        ('$patient_id','$doctor_id','{$patient['fullname']}','$next_visit','{$patient['phone']}','Pending')");
    }

    echo "<script>alert('Prescription Saved'); window.location='dashbordd.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Prescription</title>

<style>
body { font-family: Arial; background:#f4f6f9; padding:20px; }
.header{
    background:#3a6ea5;color:white;padding:20px;border-radius:10px;}
.container { background:white;padding:20px;margin-top:20px;border-radius:10px; }
.section{
    border:1px solid #ddd;
    padding:18px;
    margin-top:20px;
    border-radius:10px;
    background:#fff;
    box-shadow:0 2px 5px rgba(0,0,0,0.05);
}

.section h3{
    margin-top:0;
    margin-bottom:15px;
    color:#3a6ea5;
}

textarea{
    width:100%;
    min-height:120px;
    border-radius:8px;
    border:1px solid #ccc;
    padding:10px;
    font-size:15px;
    resize:vertical;
    box-sizing:border-box;
}
table { width:100%; border-collapse:collapse; margin-top:10px; table-layout:fixed;}
th,td{
    border:1px solid #ccc;
    padding: 5px;
    text-align:center;
    vertical-align:middle;
    font-size:13px;
}
th{
    background: #5fa8d3ee;
    color:white;
}

input,
select{
    width:100%;
    padding:5px;
    font-size:12px;
    box-sizing:border-box;
}


#medicineTable td:nth-child(1),
#testTable td:nth-child(1){  
    width:40px;
}
#medicineTable td:nth-child(5),
#testTable td:nth-child(5){
    width:90px;
}
.remove-btn{
    background:#e74c3c;
    color:white;
    padding:5px 8px;
    border:none;
    border-radius:4px;
    cursor:pointer;
    font-size:11px;
    width:100%;
}


input,select,textarea { width:100%; padding:8px; }
button{
    padding:8px 12px;
    border:none;
    border-radius:5px;
    cursor:pointer;
    transition:0.2s ease;
}

/* CLICK EFFECT */
button:active{
    transform:scale(0.95);
}

button:hover{
    opacity:0.9;
}
.add-btn { background: #5fa8d3ee;color:#154360;margin-top:10px; }
.submit-btn { background:#3a6ea5;color:white;width:100%;margin-top:20px; }
.remove-btn{
    background:#e74c3c;
    color:white;
    padding:4px 6px;
    border:none;
    border-radius:4px;
    cursor:pointer;
    width:auto;
    font-size:11px;
}
.remove-btn:active{
    transform:scale(0.95);
}

/* MEDICINE TABLE */
#medicineTable th:nth-child(1),
#medicineTable td:nth-child(1){
width:5%;
}

#medicineTable th:nth-child(2),
#medicineTable td:nth-child(2){
width:30%;
}

#medicineTable th:nth-child(3),
#medicineTable td:nth-child(3){
width:25%;
}

#medicineTable th:nth-child(4),
#medicineTable td:nth-child(4){
width:20%;
}

#medicineTable th:nth-child(5),
#medicineTable td:nth-child(5){
width:10%;
}


/* TEST TABLE */
#testTable th:nth-child(1),
#testTable td:nth-child(1){
width:5%;
}

#testTable th:nth-child(2),
#testTable td:nth-child(2){
width:25%;
}

#testTable th:nth-child(3),
#testTable td:nth-child(3){
width:20%;
}

#testTable th:nth-child(4),
#testTable td:nth-child(4){
width:30%;
}

#testTable th:nth-child(5),
#testTable td:nth-child(5){
width:10%;
}
/* INPUT FIX */
input, select {
    width: 100%;
    box-sizing: border-box;
}
h3{
    color:#3a6ea5;
}
.history-btn{
    display:inline-block;
    background:#3a6ea5;
    color:white;
    padding:10px 15px;
    border-radius:10px;
    text-decoration:none;
    margin:10px 0;
}

.history-btn:hover{
    background:#295785;
}
</style>
</head>

<body>

<div class="header">
<h2>City Hospital</h2>
<p>Dr. <?php echo $doctor_name; ?> | ID: <?php echo $doctor_id; ?></p>
</div>

<div class="container">

<h3>Patient Details</h3>
<a class="history-btn"
href="old_history.php?patient_id=<?php echo $patient_id; ?>">

📜 View Old Prescription
</a>
<p><b>Name:</b> <?php echo $patient['full_name']; ?></p>
<p><b>Age:</b> <?php echo $patient['age']; ?></p>
<p><b>Phone:</b> <?php echo $patient['phone']; ?></p>

<form method="post" enctype="multipart/form-data">

<!-- MEDICINES -->
<h3>Medicines</h3>
<table id="medicineTable">
<tr><th>#</th><th>Medicine</th><th>Dosage</th><th>Timing</th><th>Days<th>Action</th></tr>
<tr>

<td>1</td>

<td><input name="medicine[]"></td>

<td><input name="dosage[]"></td>

<td>
<select name="timing[]">
<option>Morning</option>
<option>Afternoon</option>
<option>Evening</option>
<option>Night</option>
</select>
</td>

<td>
<input type="text" name="days[]" placeholder="Eg: 5 days">
</td>

<td>
<button type="button"
class="remove-btn"
onclick="removeMedicineRow(this)">
Remove
</button>
</td>

</tr></table>
<button type="button" class="add-btn" onclick="addRow()">Add Medicine</button>

<!-- TESTS -->
<h3>Tests</h3>
<table id="testTable">
<tr><th>#</th><th>Test</th><th>Visibility</th><th>Report</th><th>Action</th></tr>
<tr>

<td>1</td>

<td><input name="test[]"></td>

<td>
<select name="visibility[]">
<option value="Yes">Visible</option>
<option value="No">Hidden</option>
</select>
</td>

<td><input type="file" name="report[]"></td>

<td>
<button type="button"
class="remove-btn"
onclick="removeTestRow(this)">
Remove
</button>
</td>

</tr>
</table>
<button type="button" class="add-btn" onclick="addTestRow()">Add Test</button>

<!-- SUGGESTIONS -->
<!-- SUGGESTIONS -->
<div class="section">

<h3>Suggestions</h3>

<textarea 
name="suggestion"
placeholder=" suggestions here..."></textarea>

</div>

<!-- NEXT VISIT -->
<div class="section">

<h3>Next Visit</h3>

<div style="max-width:300px;">
<input type="date" name="next_visit">
</div>

</div>
<button type="submit" class="submit-btn">Save Prescription</button>

</form>

</div>

<script>
function addRow(){

let t=document.getElementById("medicineTable");

let r=t.insertRow();

r.innerHTML=`
<td>${t.rows.length-1}</td>

<td><input name="medicine[]"></td>

<td><input name="dosage[]"></td>

<td>
<select name="timing[]">
<option>Morning</option>
<option>Afternoon</option>
<option>Evening</option>
<option>Night</option>
</select>
</td>

<td>
<input type="text" name="days[]" placeholder="Eg: 5 days">
</td>

<td>
<button type="button"
class="remove-btn"
onclick="removeMedicineRow(this)">
Remove
</button>
</td>
`;
}

function removeMedicineRow(btn){

let row = btn.parentNode.parentNode;

row.remove();

let table=document.getElementById("medicineTable");

for(let i=1;i<table.rows.length;i++){
table.rows[i].cells[0].innerHTML=i;
}
}


function addTestRow(){

let t=document.getElementById("testTable");

let r=t.insertRow();

r.innerHTML=`
<td>${t.rows.length-1}</td>

<td><input name="test[]"></td>

<td>
<select name="visibility[]">
<option value="Yes">Visible</option>
<option value="No">Hidden</option>
</select>
</td>

<td><input type="file" name="report[]"></td>

<td>
<button type="button"
class="remove-btn"
onclick="removeTestRow(this)">
Remove
</button>
</td>
`;
}

function removeTestRow(btn){

let row = btn.parentNode.parentNode;

row.remove();

let table=document.getElementById("testTable");

for(let i=1;i<table.rows.length;i++){
table.rows[i].cells[0].innerHTML=i;
}
}
</script>

</body>
</html>