<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

include 'db.php';

date_default_timezone_set("Asia/Kolkata");


/* CURRENT TIME */

$current_time = date("H:i");

echo "Current Time : ".$current_time."<br>";


/* GET REMINDERS */

$query = mysqli_query($conn,

"SELECT * FROM reminders

 WHERE TIME_FORMAT(reminder_time,'%H:%i')='$current_time'

 AND status='Pending'
");

echo "Rows Found : ".mysqli_num_rows($query)."<br>";


while($r = mysqli_fetch_assoc($query)){


    $patient_id = $r['patient_id'];

    $medicine = $r['medicine_name'];


    echo "Reminder Found For : ".$medicine."<br>";


    /* GET PATIENT DETAILS */

    $patient = mysqli_query($conn,

    "SELECT * FROM regg

     WHERE patient_id='$patient_id'");


    $p = mysqli_fetch_assoc($patient);

    $email = $p['email'];

    $name = $p['full_name'];



    /* EMAIL */

    $mail = new PHPMailer(true);

    try{

        $mail->isSMTP();

        $mail->SMTPDebug = 0;

        $mail->Host = 'smtp.gmail.com';

        $mail->SMTPAuth = true;

        $mail->Username = 'anjunaik9876@gmail.com';

        $mail->Password = 'xlseozctwoegfydj';

        $mail->SMTPSecure = 'ssl';

        $mail->Port = 465;



        /* SENDER */

        $mail->setFrom(
            'anjunaik9876@gmail.com',
            'City Hospital'
        );



        /* RECEIVER */

        $mail->addAddress($email);



        /* EMAIL CONTENT */

        $mail->isHTML(true);

        $mail->Subject = 'Medicine Reminder';



        $mail->Body = "

        <h2>Medicine Reminder</h2>

        <p>Hello ".$name.",</p>

        <p>
        Time to take your medicine.
        </p>

        <hr>

        <p>
        <b>Medicine :</b>
        ".$medicine."
        </p>

        <p>
        <b>Reminder Time :</b>
        ".$r['reminder_time']."
        </p>

        <br>

        <p>
        Stay Healthy ❤️
        </p>

        <p>
        City Hospital
        </p>

        ";



        /* SEND MAIL */

        $mail->send();

        echo "Reminder sent to ".$email."<br>";



        /* UPDATE STATUS */
        $current_date = date("Y-m-d");

        mysqli_query($conn,

        "UPDATE reminders

        SET status='Sent'

        WHERE id='".$r['id']."'

        AND reminder_date='$current_date'");
    }

    catch (Exception $e){

        echo "Mailer Error : ".$mail->ErrorInfo."<br>";
    }
}

?>