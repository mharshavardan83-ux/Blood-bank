<?php
session_start();
include("../database/db_connect.php");

if(isset($_POST['submit']))
{
    $patient = $_POST['patient_name'];
    $hospital = $_SESSION['hospital_name'];
    $blood = $_POST['blood_group'];
    $units = $_POST['units'];

    mysqli_query($conn,"INSERT INTO blood_requests(patient_name,hospital_name,blood_group,units)
    VALUES('$patient','$hospital','$blood','$units')");

    echo "<script>alert('Blood Request Sent Successfully');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Request Blood</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h2 class="text-danger">Request Blood</h2>

<form method="POST">

<input type="text" name="patient_name" class="form-control mb-3" placeholder="Patient Name" required>

<select name="blood_group" class="form-control mb-3">
<option>A+</option>
<option>A-</option>
<option>B+</option>
<option>B-</option>
<option>O+</option>
<option>O-</option>
<option>AB+</option>
<option>AB-</option>
</select>

<input type="number" name="units" class="form-control mb-3" placeholder="Units Required" required>

<button class="btn btn-danger" name="submit">
Send Request
</button>

</form>

</body>
</html>