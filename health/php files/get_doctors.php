<?php
include 'db.php';

if(isset($_GET['dept'])){

    $dept = $_GET['dept'];

    $query = "SELECT * FROM doctors 
              WHERE department_name='$dept'";

    $result = mysqli_query($conn, $query);

    $doctors = [];

    while($row = mysqli_fetch_assoc($result)){
        $doctors[] = $row;
    }

    echo json_encode($doctors);
}
?>