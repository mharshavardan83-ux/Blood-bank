<?php
session_start();
include("../database/db_connect.php");

$hospital = $_SESSION['hospital_name'];

$result = mysqli_query($conn,"SELECT * FROM blood_requests WHERE hospital_name='$hospital'");
?>

<!DOCTYPE html>
<html>
<head>

<title>My Requests</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="container mt-5">

<h2 class="text-danger">My Blood Requests</h2>

<table class="table table-bordered">

<tr class="table-danger">

<th>Patient</th>
<th>Blood Group</th>
<th>Units</th>
<th>Status</th>

</tr>

<?php
while($row=mysqli_fetch_assoc($result))
{
?>

<tr>

<td><?php echo $row['patient_name']; ?></td>

<td><?php echo $row['blood_group']; ?></td>

<td><?php echo $row['units']; ?></td>

<td><?php echo $row['status']; ?></td>

</tr>

<?php
}
?>

</table>

</body>
</html>