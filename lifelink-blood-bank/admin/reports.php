<?php
session_start();

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

include("../database/db_connect.php");

// Total Donors
$donors = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM donors"))['total'];

// Total Hospitals
$hospitals = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM hospitals"))['total'];

// Total Blood Units
$blood = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(units) AS total FROM blood_inventory"))['total'];

// Total Requests
$requests = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM blood_requests"))['total'];
?>

<!DOCTYPE html>
<html>
<head>

<title>Reports</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<h2 class="text-center text-danger">
Blood Bank Reports
</h2>

<table class="table table-bordered mt-4">

<tr class="table-danger">

<th>Report</th>

<th>Total</th>

</tr>

<tr>

<td>Total Donors</td>

<td><?php echo $donors; ?></td>

</tr>

<tr>

<td>Total Hospitals</td>

<td><?php echo $hospitals; ?></td>

</tr>

<tr>

<td>Total Blood Units</td>

<td><?php echo $blood; ?></td>

</tr>

<tr>

<td>Total Blood Requests</td>

<td><?php echo $requests; ?></td>

</tr>

</table>

<a href="dashboard.php" class="btn btn-danger">
Back to Dashboard
</a>

</div>

</body>
</html>