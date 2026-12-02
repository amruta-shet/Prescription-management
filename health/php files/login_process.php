<?php
session_start();
include 'db.php';

if($_SERVER["REQUEST_METHOD"]=="POST"){

    if(isset($_POST['doctor_id']) && isset($_POST['password'])){

        $doctor_id = $_POST['doctor_id'];
        $password = $_POST['password'];

        $query = "SELECT * FROM doctors 
                  WHERE doctor_id='$doctor_id' 
                  AND password='$password'";

        $result = mysqli_query($conn, $query);

        if(!$result){
            die("Query failed: " . mysqli_error($conn));
        }

        if(mysqli_num_rows($result) > 0){

            $row = mysqli_fetch_assoc($result);

            $_SESSION['doctor_id'] = $row['doctor_id'];
            $_SESSION['name'] = $row['name'];

            header("Location: dashbordd.php");
            exit();

        } else {
            echo "<script>
        alert('Invalid Login');
        window.location='login.php';
    </script>";
    exit();
        }

    } else {
          echo "<script>
        alert('Data Missing Request');
        window.location='login.php';
    </script>";
    exit();
    }

} else {
    echo "<script>
        alert('Invalid Request');
        window.location='login.php';
    </script>";
    exit(); 
}
?>