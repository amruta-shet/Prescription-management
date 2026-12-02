<?php
session_start();
include 'db.php';

/* CHECK ADMIN LOGIN */
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

if(isset($_GET['id'])){

    $doctor_id = mysqli_real_escape_string(
        $conn,
        $_GET['id']
    );

    /* CHECK APPOINTMENTS */
$check_query = "
SELECT * FROM appointment
WHERE doctor_id='$doctor_id'
";

$check_result = mysqli_query(
    $conn,
    $check_query
);

if(!$check_result){
    die("Query Failed: " . mysqli_error($conn));
}

if(mysqli_num_rows($check_result) > 0){

    echo "
    <script>
    alert('Doctor cannot be deleted because appointments exist.');
    window.location='view_doctors.php';
    </script>
    ";

}else{

    $query = "
    DELETE FROM doctors
    WHERE doctor_id='$doctor_id'
    ";

    if(mysqli_query($conn, $query)){
        header("Location: view_doctors.php");
        exit();
    }else{
        echo "Failed to delete doctor";
    }
}
}
?>