<?php
session_start();
$userOtp=$_POST['otp'];
if($userOtp==$_SESSION['otp']){
    echo"<script>
    alert('login successfully');
    window.location.href='apntmnt.html';
    </script>";
} else{
    echo"<script>
    alert('Invalid OTP');
    window.location.href='otp.html';
    </script>";
} 
?>