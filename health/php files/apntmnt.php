<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'db.php';

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

//✅ CHECK LOGIN
if(!isset($_SESSION['patient_id'])){
   // header("Location: log.php");
    exit();
}
$patientId = $_SESSION['patient_id'];



// ✅ FETCH DATA
$query1 = "SELECT * FROM regg WHERE  patient_id='$patientId'";
$result1 = mysqli_query($conn, $query1);


if($result1 && mysqli_num_rows($result1) > 0){
    $patient = mysqli_fetch_assoc($result1);
}else{
    echo "No data found";
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Appointment Page</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI';
}

/* HEADER */
header {
    background: #2c5f8a;
    color: white;
    padding: 25px 50px;
    font-size: 22px;
    font-weight: bold;
}

/* FOOTER */
footer {
    background: #2c5f8a;
    color: white;
    text-align: center;
    padding: 10px;
   /* position: fixed;
    bottom: 0;*/
    width: 100%;
}

/* MAIN */
.main-container {
    height: calc(100vh - 100px);
    display: flex;
}

/* LEFT SIDE */
.left-side {
    width: 50%;
    background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
    url('https://images.unsplash.com/photo-1580281657527-47f249e8f0b3');
    background-size: cover;
    background-position: center;
    color: white;
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
    align-items: center;
    padding: 20px;
}

.left-side h1 {
    font-size: 40px;
    margin-bottom: 20px;
}

/* RIGHT SIDE */
.right-side {
    width: 50%;
    background: #def2f1;
    padding: 30px;
    overflow-y: auto;
}

/* FORM BOX */
.form-box {
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.2);
}

.form-box h2 {
    text-align: center;
    margin-bottom: 15px;
    color:#2c5f8a;
}

/* SELECT */
select {
    width: 100%;
    padding: 10px;
    margin-bottom: 20px;
}

/* DOCTOR CARD */
.doctor-card {
    border: 1px solid #ddd;
    padding: 15px;
    margin-bottom: 15px;
    border-radius: 8px;
    background: #f9f9f9;
}

.doctor-card h3 {
    margin-bottom: 5px;
}

.doctor-card p {
    font-size: 14px;
    margin-bottom: 10px;
}

/* BUTTONS */
.btn-group {
    display: flex;
    gap: 10px;
}

button {
    flex: 1;
    padding: 8px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.view-btn {
    background: #2c5f8a;
    color: white;
}

.book-btn {
    background: #2c5f8a;
    color: white;
}

button:hover {
    opacity: 0.9;
}
.box {
    width: 80%;
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(10px);
    padding: 20px;
    border-radius: 12px;
    margin-top: 20px;
    color: white;
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
}

.box h2 {
    margin-bottom: 15px;
    font-size: 22px;
    border-bottom: 1px solid rgba(255,255,255,0.3);
    padding-bottom: 5px;
}

.box h3 {
    font-size: 16px;
    margin: 8px 0;
}
.logout{
    position:absolute;
    top:20px;
    right:20px;
    text-decoration:none;
    background:white;
    color:#2c5f8a;
    padding:10px 18px;
    border-radius:8px;
    font-weight:bold;
}

.logout:hover{
    background:#1f4a6d;
}
.prescription-btn{
    display:inline-block;
    margin-top:15px;
    padding:12px 20px;
    background:white;
    color:#2c5f8a;
    text-decoration:none;
    border-radius:8px;
    font-weight:bold;
    transition:0.3s;
}

.prescription-btn:hover{
    background:#2c5f8a;
    color:white;
}
</style>
</head>

<body>

<header>
    Hospital Appointment System
     <a href="logout.php" class="logout">
        Logout
    </a>
</header>

<div class="main-container">

    <!-- LEFT -->
    <div class="left-side">
        <h1>Your Health, Our Priority</h1>
        <p>Choose your department and doctor easily.</p>
        <div class="box">
        <h2>Patient Details</h2>
        <h3>Name: <?php echo $patient['full_name']; ?></h3>
        <h3>Patient Id: <?php echo $patient['patient_id']; ?></h3>
        <h3>Age: <?php echo $patient['age'];?></h3>
        <h3>Phone: <?php echo $patient['phone'];?></h3>
        <h3>Blood_group: <?php echo $patient['blood_group'];?></h3>
</div>

<a href="view_prescription.php" class="prescription-btn">
    View Prescription
</a>

</div>


    <!-- RIGHT -->
    <div class="right-side">
        <div class="form-box">
            <h2>Select Department</h2>

            <select onchange="showDoctors(this.value)">
                <option value="">-- Select Department --</option>
                <option value="general">General Medicine</option>
                <option value="neurology">Neurology</option>
                <option value="cardiology">Cardiology</option>
                <option value="pediatrician">pediatrics</option>
                <option value="gynacology">Gynecology</option>
                <option value="surgery">Surgery</option>
            </select>

            <!-- DOCTORS LIST -->
            <div id="doctorList"></div>
        </div>
    </div>

</div>

<footer>
    © 2026 Hospital Management System
</footer>

<script>
function showDoctors(dept) {

    let container = document.getElementById("doctorList");
    container.innerHTML = "";

    if (!dept) return;

    fetch("get_doctors.php?dept=" + dept)
    .then(response => response.json())
    .then(data => {

        if(data.length === 0){
            container.innerHTML =
            "<p>No doctors available in this department.</p>";
            return;
        }

        data.forEach(doc => {

            container.innerHTML += `
                <div class="doctor-card">
                    <h3>${doc.name}</h3>
                    <p>Department: ${doc.department_name}</p>
                    <p>Hospital: ${doc.hospital_name}</p>

                    <div class="btn-group">
                        <a href="book.php?doctor_id=${doc.doctor_id}">
                            <button class="book-btn">
                                Book Now
                            </button>
                        </a>
                    </div>
                </div>
            `;
        });

    })
    .catch(error => {
        console.log(error);
    });
}
</script>


</body>
</html>


