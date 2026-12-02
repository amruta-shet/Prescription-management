<?php
session_start();
include 'db.php';

if (!isset($_SESSION['patient_id'])) {
    header("Location: patient_login.php");
    exit();
}

$patient_id = $_SESSION['patient_id'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Prescriptions</title>

    <link rel="stylesheet" href="style_view_prescription.css">

</head>
<body>

<h1 class="main-title">My Prescriptions</h1>

<?php

$prescriptions = mysqli_query($conn,
"SELECT * FROM prescriptions
 WHERE patient_id='$patient_id'
 ORDER BY date DESC");

if(mysqli_num_rows($prescriptions) > 0){

    while($p = mysqli_fetch_assoc($prescriptions)){

        echo "<div class='prescription-card'>";



        /* TOP SECTION */

        echo "<div class='top-section'>";

        echo "<div>";

        echo "<div class='hospital-name'>
                City Hospital
              </div>";

        $getDoctor = mysqli_query($conn,
        "SELECT name FROM doctors
         WHERE doctor_id='".$p['doctor_id']."'");

        $doctor = mysqli_fetch_assoc($getDoctor);

        /*echo "<div class='doctor-details'>
        <b>Doctor Name :</b> Dr. ".$doctor['name']."<br>
        <b>Doctor ID :</b> ".$p['doctor_id']."
        </div>";*/

        echo "</div>";



        $getDoctor = mysqli_query($conn,
        "SELECT name FROM doctors
         WHERE doctor_id='".$p['doctor_id']."'");

        $doctor = mysqli_fetch_assoc($getDoctor);

        echo "<div class='doctor-details'>
        <b>Doctor Name :</b> Dr. ".$doctor['name']."<br>
        <b>Doctor ID :</b> ".$p['doctor_id']."
        </div>";
        echo "</div>";



        /* MEDICINES + TESTS */

        echo "<div class='main-flex'>";



        /* MEDICINES */

        echo "<div class='left-box'>";

        echo "<h3 class='section-title'>Medicines</h3>";

        $meds = mysqli_query($conn,
        "SELECT * FROM prescription_medicines
         WHERE prescription_id='".$p['id']."'");

        if(mysqli_num_rows($meds) > 0){

            while($m = mysqli_fetch_assoc($meds)){

                echo "<div class='medicine-box'>";

                echo "<b>Medicine :</b> ".$m['medicine_name']."<br>";
                echo "<b>Dosage :</b> ".$m['dosage']."<br>";
                echo "<b>Timing :</b> ".$m['timing'];

                echo "</div>";
            }

        } else {

            echo "No medicines";
        }

        echo "</div>";



        /* TESTS */

        echo "<div class='right-box'>";

        echo "<h3 class='section-title'>Tests</h3>";

        $tests = mysqli_query($conn,
        "SELECT * FROM prescription_tests
         WHERE prescription_id='".$p['id']."'");

        if(mysqli_num_rows($tests) > 0){

            while($t = mysqli_fetch_assoc($tests)){

                echo "<div class='test-box'>";

                echo "<b>Test :</b> ".$t['test_name']."<br>";

        if($t['report_visibility']=="Yes"
        && !empty($t['report_file'])){

                    echo "<a class='view-btn'
                    href='".$t['report_file']."'
                    target='_blank'>
                    View Report
                    </a>";

                } else {

                    echo "<span class='hidden-report'>
                    Report Hidden
                    </span>";
                }

                echo "</div>";
            }

        } else {

            echo "No tests";
        }

        echo "</div>";

        echo "</div>";



        /* SUGGESTIONS */

        echo "<h3 class='section-title'>
              Doctor Suggestions
              </h3>";

        echo "<div class='suggestion-box'>";

        if(!empty($p['advice'])){

            echo $p['advice'];

        } else {

            echo "No suggestions";
        }

        echo "</div>";



        /* BUTTON SECTION */

        echo "
        <div class='button-section'>

            <a href='download_prescription.php?id=".$p['id']."'>
                <button class='download-btn'>
                    Download Prescription
                </button>
            </a>

            <button class='reminder-btn'
            onclick='openReminder(".$p['id'].")'>
                Set Reminder
            </button>

        </div>
        ";

        echo "</div>";
    }

} else {

    echo "<div class='prescription-card'>
            No prescriptions found
          </div>";
}
?>




<!-- MODAL -->

<div id="reminderModal" class="modal">

    <div class="modal-content">

        <span class="close-btn"
        onclick="closeReminder()">
            &times;
        </span>

        <iframe id="reminderFrame"></iframe>

    </div>

</div>



<script>

function openReminder(id){

    document.getElementById("reminderModal")
    .style.display = "flex";

    document.getElementById("reminderFrame").src =
    "set_reminder.php?prescription_id=" + id;
}

function closeReminder(){

    document.getElementById("reminderModal")
    .style.display = "none";
}

</script>

</body>
</html>