<?php
session_start();
include 'db.php';

/* CHECK ADMIN LOGIN */
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

if(isset($_GET['id'])){

    $patient_id = mysqli_real_escape_string(
        $conn,
        $_GET['id']
    );

    /* CHECK APPOINTMENTS */
    $check_query = "
    SELECT * FROM appointment
    WHERE patient_id='$patient_id'
    ";

    $check_result = mysqli_query(
        $conn,
        $check_query
    );

    if(mysqli_num_rows($check_result) > 0){

        echo "
        <script>
        alert('Patient cannot be deleted because appointments exist.');
        window.location='view_patients.php';
        </script>
        ";

    }else{

        $query = "
        DELETE FROM regg
        WHERE patient_id='$patient_id'
        ";

        if(mysqli_query($conn, $query)){
            header("Location:view_patients.php");
            exit();
        }else{
            echo "Failed to delete patient";
        }
    }
}
?>