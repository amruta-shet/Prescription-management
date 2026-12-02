<?php
session_start();
include 'db.php';

/* LOGIN CHECK */

if (!isset($_SESSION['patient_id'])) {

    header("Location: patient_login.php");
    exit();
}


/* GET DATA */

$patient_id = $_SESSION['patient_id'];

$prescription_id = $_GET['prescription_id'];


/* SAVE REMINDER */

if($_SERVER['REQUEST_METHOD'] == "POST"){


    $times = $_POST['reminder_time'];

    $ampm = $_POST['ampm'];

    $days = $_POST['days'];


    /* FETCH MEDICINES AGAIN */

    $medicines2 = mysqli_query($conn,

    "SELECT * FROM prescription_medicines
     WHERE prescription_id='$prescription_id'");


    $i = 0;


    while($m = mysqli_fetch_assoc($medicines2)){


        $medicine_name = $m['medicine_name'];

        $time = $times[$i];

        $ampm_value = $ampm[$i];

        $total_days = $days[$i];


        /* INSERT MULTIPLE DAYS */

        for($d = 0; $d < $total_days; $d++){

            $date = date(
                'Y-m-d',
                strtotime("+$d days")
            );


            mysqli_query($conn,

            "INSERT INTO reminders

            (patient_id,
             prescription_id,
             medicine_name,
             reminder_time,
             ampm,
             reminder_date,
             total_days)

            VALUES

            ('$patient_id',
             '$prescription_id',
             '$medicine_name',
             '$time',
             '$ampm_value',
             '$date',
             '$total_days')");
        }


        $i++;
    }


    echo "

    <script>

    alert('Reminder Set Successfully');

    window.location='view_prescription.php';

    </script>

    ";
}


/* FETCH MEDICINES */

$medicines = mysqli_query($conn,

"SELECT * FROM prescription_medicines
 WHERE prescription_id='$prescription_id'");

?>

<!DOCTYPE html>
<html>

<head>

    <title>Set Reminder</title>

    <link rel="stylesheet" href="style_reminder.css">

</head>

<body>

<div class="popup-container">

    <div class="popup-box">

        <h2>⏰ Alarm Setting</h2>

        <form method="post">

        <?php

        if(mysqli_num_rows($medicines) > 0){

            while($m = mysqli_fetch_assoc($medicines)){

        ?>

        <div class="medicine-card">

            <p>
                <b>Medicine :</b>
                <?php echo $m['medicine_name']; ?>
            </p>

            <p>
                <b>Dosage :</b>
                <?php echo $m['dosage']; ?>
            </p>

            <p>
                <b>Timing :</b>
                <?php echo $m['timing']; ?>
            </p>


            <div class="time-section">

                <label>
                    Reminder Time
                </label>

                <input
                type="time"
                name="reminder_time[]"
                required>


                <select name="ampm[]">

                    <option>AM</option>

                    <option>PM</option>

                </select>

                <br><br>

                <label>
                    Number Of Days
                </label>

                <input
                type="number"
                name="days[]"
                min="1"
                required>

            </div>

        </div>

        <?php

            }

 } else {

    echo "<p style='color:red;
    font-weight:bold;
    text-align:center;'>
    You cannot set reminder. No medicine found.
    </p>";
}

?>


        <!-- BUTTON -->

 <?php
if(mysqli_num_rows($medicines) > 0){
?>

<button
type="submit"
class="set-btn">

    Set Reminder

</button>

<?php
}
?>

        </form>

    </div>

</div>

</body>
</html>  