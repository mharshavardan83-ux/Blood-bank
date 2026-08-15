<?php
session_start();

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

include("../database/db_connect.php");

$result=mysqli_query($conn,"SELECT * FROM blood_requests");
?>

<!DOCTYPE html>
<html>
<head>

<title>Blood Requests</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<h2 class="text-center text-danger">
Blood Requests
</h2>

<table class="table table-bordered table-striped">

<tr class="table-danger">

<th>ID</th>
<th>Patient</th>
<th>Hospital</th>
<th>Blood Group</th>
<th>Units</th>
<th>Status</th>
<th>Action</th>

</tr>

<?php

while($row=mysqli_fetch_assoc($result))
{

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['patient_name']; ?></td>

<td><?php echo $row['hospital_name']; ?></td>

<td><?php echo $row['blood_group']; ?></td>

<td><?php echo $row['units']; ?></td>

<td><?php echo $row['status']; ?></td>

<td>

<a href="approve.php?id=<?php echo $row['id']; ?>" class="btn btn-success btn-sm">
Approve
</a>

<a href="reject.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">
Reject
</a>

</td>

</tr>

<?php

}

?>

</table>

</div>

</body>
</html>