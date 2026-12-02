<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'db.php';

/* CHECK LOGIN */
if(!isset($_SESSION['patient_id'])){
    echo "Access Denied. Please login first.";
    exit();
}

$patientId = $_SESSION['patient_id'];

/* FETCH PATIENT */
$query = "SELECT * FROM regg WHERE patient_id='$patientId'";
$result = mysqli_query($conn, $query);

if($result && mysqli_num_rows($result) > 0){
    $patient = mysqli_fetch_assoc($result);
}else{
    echo "Patient not found";
    exit();
}

/* DOCTOR */
$doctor = "";
$doctor_id = "";

if(isset($_GET['doctor_id'])){
    $doctor_id = $_GET['doctor_id'];

    $doctorQuery = "SELECT * FROM doctors WHERE doctor_id='$doctor_id'";
    $doctorResult = mysqli_query($conn, $doctorQuery);

    if($doctorResult && mysqli_num_rows($doctorResult) > 0){
        $doctorData = mysqli_fetch_assoc($doctorResult);
        $doctor = $doctorData['name'];
    }
}

/* PAYMENT */
$upiId = "ammu@upi";
$amount = "500";

$upiLink = "upi://pay?pa=$upiId&pn=HospitalPayment&am=$amount&cu=INR";
$qrImage = "https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=" . urlencode($upiLink);

/* FLAGS */
$showQR = isset($_POST['check']) ? true : false;

/* DAILY LIMIT */
$dailyLimit = 10;

/* CHECK AVAILABILITY */
if(isset($_POST['check'])){

    $date = $_POST['date'];
    $time = $_POST['time'];
    $symptoms = $_POST['symptoms'];

    $_SESSION['date'] = $date;
    $_SESSION['time'] = $time;
    $_SESSION['symptoms'] = $symptoms;

    /* IMPORTANT: doctor + date wise limit */
    $countQuery = "
    SELECT COUNT(*) AS total
    FROM appointment
    WHERE appointment_date='$date'
    AND doctor_id='$doctor_id'
    AND status='Approved'
    ";

    $countResult = mysqli_query($conn, $countQuery);
    $countData = mysqli_fetch_assoc($countResult);

    if($countData['total'] < $dailyLimit){
        $showQR = true;
    }else{
        echo "<script>
        alert('Slots full for this doctor on selected date');
        window.location='book.php?doctor_id=$doctor_id';
        </script>";
        exit();
    }
}

/* CONFIRM BOOKING */
if(isset($_POST['book'])){

    $doctor_id = $_POST['doctor_id'];
    $date = $_SESSION['date'];
    $time = $_SESSION['time'];
    $symptoms = $_SESSION['symptoms'];

    /* 🔥 FINAL SAFETY CHECK (VERY IMPORTANT) */
$countQuery = "
SELECT COUNT(*) AS total
FROM appointment
WHERE appointment_date='$date'
AND doctor_id='$doctor_id'
AND status='Approved'
";

    $countResult = mysqli_query($conn, $countQuery);
    $countData = mysqli_fetch_assoc($countResult);

    if($countData['total'] >= $dailyLimit){
        echo "<script>
        alert('Sorry! Slot just got full.');
        window.location='book.php?doctor_id=$doctor_id';
        </script>";
        exit();
    }

    $patientName = $patient['full_name'];

$insert = "
INSERT INTO appointment
(patient_id, patient_name, doctor_name, appointment_date, appointment_time, symptoms, status, doctor_id)
VALUES
('$patientId','$patientName','$doctor','$date','$time','$symptoms','Approved','$doctor_id')";

    if(mysqli_query($conn, $insert)){

        unset($_SESSION['date']);
        unset($_SESSION['time']);
        unset($_SESSION['symptoms']);

        echo "<script>
        alert('Appointment Booked Successfully');
        window.location='book.php?doctor_id=$doctor_id';
        </script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Book Appointment</title>

<style>
.logout{
    position:absolute;
    top:20px;
    right:20px;
    text-decoration:none;
    background:#2c5f8a;
    color:white;
    padding:6px 12px;
    border-radius:6px;
    font-size:14px;
}

.logout:hover{
    background:#1f4a6d;
}

body{
    font-family:Segoe UI;
    background:#def2f1;
    margin:0;
    padding-top:50px;
}

.container{
    width:550px;
    margin:40px auto;
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0 5px 20px rgba(0,0,0,0.2);
}

h2{
    text-align:center;
    color:#2c5f8a;
}

.box{
    background:#f1f1f1;
    padding:12px;
    border-radius:8px;
    margin-bottom:15px;
}

input,select,textarea{
    width:100%;
    padding:10px;
    margin:8px 0 15px;
    border:1px solid #ccc;
    border-radius:5px;
}

button{
    width:100%;
    padding:12px;
    margin-top:15px;
    background:#2c5f8a;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
}

button:hover{
    opacity:0.9;
}

.qr-box{
    text-align:center;
    margin-top:20px;
    background:#f9f9f9;
    padding:20px;
    border-radius:10px;
}
</style>
</head>

<body>

<a class="logout" href="logout.php">Logout</a>

<div class="container">

<h2>Book Appointment</h2>

<div class="box">
    <p><b>Patient:</b> <?php echo $patient['full_name']; ?></p>
    <p><b>Doctor:</b> <?php echo $doctor; ?></p>
</div>

<form method="POST">

<input type="date" name="date" required
value="<?php echo isset($_SESSION['date']) ? $_SESSION['date'] : ''; ?>">

<select name="time" required>

<option value="">Select Time</option>

<option value="10:00 AM" 
<?php if(isset($_SESSION['time']) && $_SESSION['time']=="10:00 AM") echo "selected"; ?>>
10:00 AM
</option>

<option value="11:00 AM" 
<?php if(isset($_SESSION['time']) && $_SESSION['time']=="11:00 AM") echo "selected"; ?>>
11:00 AM
</option>

<option value="12:00 PM" 
<?php if(isset($_SESSION['time']) && $_SESSION['time']=="12:00 PM") echo "selected"; ?>>
12:00 PM
</option>

<option value="2:00 PM" 
<?php if(isset($_SESSION['time']) && $_SESSION['time']=="2:00 PM") echo "selected"; ?>>
2:00 PM
</option>

<option value="3:00 PM" 
<?php if(isset($_SESSION['time']) && $_SESSION['time']=="3:00 PM") echo "selected"; ?>>
3:00 PM
</option>

</select>

<textarea name="symptoms" rows="4"><?php 
echo isset($_SESSION['symptoms']) ? $_SESSION['symptoms'] : '';
?></textarea>

<!-- 🔥 ADD THIS BUTTON (THIS WAS MISSING) -->
<button type="submit" name="check">
Check Availability
</button>

</form>

<?php if($showQR){ ?>

<div class="qr-box">

<p><b>Fee:</b> ₹<?php echo $amount; ?></p>
<img src="<?php echo $qrImage; ?>" width="200" height="200" alt="QR Code">

<form method="POST">
<input type="hidden" name="doctor_id" value="<?php echo $doctor_id; ?>">
<button type="submit" name="book">
Confirm Appointment
</button>
</form>

</div>

<?php } ?>

</div>

</body>
</html>