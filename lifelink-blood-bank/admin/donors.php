<?php
session_start();

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

include("../database/db_connect.php");

$sql = "SELECT * FROM donors";
$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>

<title>Manage Donors</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<h2 class="text-center text-danger">
Registered Donors
</h2>

<table class="table table-bordered table-striped mt-4">

<tr class="table-danger">

<th>ID</th>
<th>Name</th>
<th>Age</th>
<th>Gender</th>
<th>Blood Group</th>
<th>Phone</th>
<th>Email</th>
<th>Action</th>

</tr>

<?php

while($row=mysqli_fetch_assoc($result))
{

?>

<tr>
<td>
    <a href="edit_donor.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>

    <a href="delete_donor.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm"
    onclick="return confirm('Are you sure you want to delete this donor?');">
        Delete
    </a>
</td>
<td><?php echo $row['id']; ?></td>

<td><?php echo $row['full_name']; ?></td>

<td><?php echo $row['age']; ?></td>

<td><?php echo $row['gender']; ?></td>

<td><?php echo $row['blood_group']; ?></td>

<td><?php echo $row['phone']; ?></td>

<td><?php echo $row['email']; ?></td>

</tr>

<?php
}
?>

</table>

</div>

</body>
</html>