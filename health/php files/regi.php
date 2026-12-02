<?php
include 'db.php';

$fullname = $_POST['full_name'];
$age = $_POST['age'];
$gender = $_POST['gender'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$blood = $_POST['blood_group'];
$address = $_POST['adress'];

if(strlen($phone) != 10){
    echo "<script>
    alert('Phone number must contain 10 digits');
    window.history.back();
    </script>";
    exit();
}

$checkQuery = "SELECT * FROM regg WHERE phone='$phone'";
$result = mysqli_query($conn, $checkQuery);

if(mysqli_num_rows($result) > 0){
    // ❌ Already registered
            echo "<script>
            alert('This number is already registered.Please login');
            window.location.href='log.php';
          </script>";
} else {
    // ✅ New user → generate Patient ID
    $patientID = "PAT" . rand(1000,9999);
    $sql = "INSERT INTO regg (patient_id,full_name, age, gender, phone, email, blood_group, adress)
    VALUES ('$patientID', '$fullname', '$age', '$gender', '$phone', '$email', '$blood', '$address')";
    if(mysqli_query($conn, $sql)){
    echo "<script>    
    alert('Registration Successful! Your Patient ID is: $patientID');
    window.location.href='log.php';
    </script>";
} else{
    echo "error:".mysqli_error($conn);
}
}
$conn->close();
?>


