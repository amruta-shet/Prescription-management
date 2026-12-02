<?php
session_start();
session_unset();
session_destroy();
session_start();
include 'db.php';

$patientValue = "";
/*if(isset($_SESSION['phone'])){
    $phoneValue = $_SESSION['phone'];
}else{
    $phoneValue="";
}*/
$otpExists = isset($_SESSION['otp']);

if(isset($_POST['login'])){
$patientId=trim($_POST['patient_id']);
/*$phone=trim($_POST['phone']);*/

$sql="SELECT * FROM regg WHERE binary patient_id='$patientId'";
$result=mysqli_query($conn,$sql);
if($result && mysqli_num_rows($result)>0){
    $otp=rand(1000,9999);
    $_SESSION['otp']=$otp;
    $_SESSION['patient_id']=$patientId;
   /* $_SESSION['phone']=$phone;*/
    
    echo "<script>
    alert('Your otp is:".$_SESSION['otp']."');
    </script>";

    $patientValue = $patientId;
   /* $phoneValue = $phone;*/
    $otpExists = true;

} else{
    echo"<script>
    alert('Invalid Patient Id');
    </script>";
 }
}

if(isset($_POST['verify'])){

    $enteredOtp = $_POST['otp'];

    if(isset($_SESSION['otp']) && $enteredOtp == $_SESSION['otp']){

        $loggedPatient = $_SESSION['patient_id'];

        session_unset();
        session_destroy();
        session_start();

        $_SESSION['patient_id'] = $loggedPatient;

        echo "<script>
        alert('Login successful');
        window.location.href='apntmnt.php';
        </script>";

        exit();

    }else{

        echo "<script>
        alert('Invalid OTP');
        </script>";
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Patient Login</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI';
}

/* BODY LAYOUT */
body {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    background: linear-gradient(120deg, #3a6ea5, #5fa8d3);
}

/* 🔵 HEADER */
header {
    height: 60px;
    background: #2c5f8a;
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 30px;
}

header h1 {
    font-size: 20px;
}

nav a {
    color: white;
    margin-left: 20px;
    text-decoration: none;
}

nav a:hover {
    text-decoration: underline;
}

/* CENTER AREA */
.main {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* LOGIN BOX */
.container {
    width: 850px;
    height: 450px;
    background: white;
    border-radius: 17px;
    display: flex;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

/* LEFT IMAGE */
.left {
    width: 50%;
    background: url("doc.jpg") no-repeat center;
    background-size: cover;
}

/* RIGHT SIDE */
.right {
    width: 50%;
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 40px;
}

h2 {
    margin-bottom: 20px;
    color: #2c5f8a;
}

/* INPUT */
input {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border-radius: 8px;
    border: 1px solid #ccc;
}

input:focus {
    border-color: #2c5f8a;
    outline: none;
}

/* BUTTON */
button {
    width: 100%;
    padding: 12px;
    margin-top: 10px;
    background: #2c5f8a;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
}

button:hover {
    background: #1f4a6a;
}

/* LINKS */
.links {
    margin-top: 10px;
    display: flex;
    justify-content: flex-end;
    font-size: 14px;
}

.links a {
    text-decoration: none;
    color: #2c5f8a;
}

/* MESSAGE */
#msg {
    margin-top: 10px;
    font-weight: bold;
}

/* 🔵 FOOTER */
footer {
    height: 50px;
    background: #2c5f8a;
    color: white;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 14px;
}
#otpSec{
    margin-top:15px;
    display: <?php echo $otpExists ? 'block' : 'none';?>;
}
</style>
</head>

<body>

<!-- HEADER -->
<header>
    <h1>HealthCare System</h1>
    <nav>
        <a href="homepage.html">Home</a>
    </nav>
</header>

<!-- MAIN CONTENT -->
<div class="main">
    <div class="container">

        <div class="left"></div>

        <div class="right">
            <h2>Patient Login</h2>
            <div>
            <form action="log.php" method="POST">
            <input type="text" name="patient_id" id="id" placeholder="Enter Patient Id" value="<?php echo $patientValue;?>"><br>
            <!--<input type="text" name="phone" id="phone" placeholder="Enter Phone Number" value="<?php echo $phoneValue;?>"><br>-->
            <button type="submit" name="login">Login</button>
            </div>

            <div id="otpSec">
                <input type="text" name="otp" placeholder="Enter OTP"><br>
                <button type="submit" name="verify">Verify OTP</button>
            </div>

            </form>
            <div class="links">
                <a href="reg.html">Click here to register..!!
                </a>
            </div>

            <div id="msg"></div>
        </div>

    </div>
</div>

<!-- FOOTER -->
<footer>
    © 2026 HealthCare System | All Rights Reserved
</footer>
</body>
</html>