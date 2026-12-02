<?php
session_start();
include 'db.php';

/* CHECK ADMIN LOGIN */
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

/* SEARCH */
$search = "";

if(isset($_GET['search']) && 
!empty(trim($_GET['search']))){

    $search = mysqli_real_escape_string(
    $conn,
    $_GET['search']
    );

    $query = "
    SELECT * FROM doctors
    WHERE doctor_id LIKE '%$search%'
    OR name LIKE '%$search%'
    OR email LIKE '%$search%'
    OR department_name LIKE '%$search%'
    ORDER BY doctor_id DESC
    ";
}
else{

    $query = "
    SELECT * FROM doctors
    ORDER BY doctor_id DESC
    ";
}

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
<title>View Doctors</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI';
}

body{
    background:#f4f6f9;
}

/* HEADER */

.header{
    background:#2c5f8a;
    color:white;
    padding:18px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.header h2{
    font-size:24px;
}

.back-btn{
    text-decoration:none;
    background:white;
    color:#2c5f8a;
    padding:10px 15px;
    border-radius:8px;
    font-weight:bold;
}

/* CONTAINER */

.container{
    padding:30px;
}

h3{
    margin-bottom:20px;
    color:#2c5f8a;
}

/* SEARCH */

.search-box{
    margin-bottom:20px;
    display:flex;
    gap:10px;
}

.search-box input{
    width:320px;
    padding:12px;
    border:1px solid #ccc;
    border-radius:8px;
    outline:none;
}

.search-box button{
    background:#2c5f8a;
    color:white;
    border:none;
    padding:12px 18px;
    border-radius:8px;
    cursor:pointer;
}

.search-box button:hover{
    background:#1d4566;
}

/* TABLE */

.table-box{
    background:white;
    border-radius:15px;
    overflow:auto;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#2c5f8a;
    color:white;
    padding:15px;
    text-align:center;
}

td{
    padding:15px;
    text-align:center;
    border-bottom:1px solid #ddd;
}

tr:hover{
    background:#f2f2f2;
}

.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
    flex-wrap:wrap;
    gap:15px;
}

.add-btn{
    text-decoration:none;
    background:green;
    color:white;
    padding:12px 18px;
    border-radius:8px;
    font-weight:bold;
}

.add-btn:hover{
    background:darkgreen;
}
.delete-btn{
    background:red;
    color:white;
    padding:8px 14px;
    border-radius:8px;
    text-decoration:none;
    font-weight:bold;
}

.delete-btn:hover{
    background:darkred;
}

</style>
</head>

<body>

<div class="header">

    <h2>Doctor Details</h2>

    <a href="admin_dashboard.php"
    class="back-btn">
    Dashboard
    </a>

</div>

<div class="container">

<h3>Registered Doctors</h3>


<div class="top-bar">

<form method="GET" class="search-box">

<input type="text"
name="search"
placeholder="Search Doctor ID / Name / Department"
value="<?php echo $search; ?>"
oninput="checkSearch(this)">

<button type="submit">
Search
</button>

</form>

<a href="add_doctor.php"
class="add-btn">
+ Add Doctor
</a>

</div>


<div class="table-box">

<table>

<tr>
    <th>Doctor ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Hospital Name</th>
    <th>Department Name</th>
    <th>Action</th>
</tr>

<?php
if(mysqli_num_rows($result) > 0){

    while($row = mysqli_fetch_assoc($result)){
?>

<tr>

<td>
<?php echo $row['doctor_id']; ?>
</td>

<td>
<?php echo $row['name']; ?>
</td>

<td>
<?php echo $row['email']; ?>
</td>

<td>
<?php echo $row['hospital_name']; ?>
</td>

<td>
<?php echo $row['department_name']; ?>
</td>

<td>
<a href="delete_doctor.php?id=<?php echo $row['doctor_id']; ?>"
onclick="return confirm('Are you sure you want to delete this doctor?');"
class="delete-btn">
Delete
</a>
</td>

</tr>

<?php
    }
}else{
?>

<tr>
<td colspan="5">
No Doctors Found
</td>
</tr>

<?php } ?>

</table>

</div>

</div>

<script>
function checkSearch(input){

    if(input.value.trim() === ""){
        window.location = "view_doctors.php";
    }

}
</script>

</body>
</html>