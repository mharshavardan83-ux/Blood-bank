<?php
session_start();

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

include("../database/db_connect.php");

// Add Blood Stock
if(isset($_POST['add']))
{
    $blood_group = $_POST['blood_group'];
    $units = $_POST['units'];

    mysqli_query($conn,"INSERT INTO blood_inventory(blood_group,units)
    VALUES('$blood_group','$units')");
}

$result = mysqli_query($conn,"SELECT * FROM blood_inventory");
?>

<!DOCTYPE html>
<html>
<head>
<title>Blood Inventory</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<h2 class="text-center text-danger">Blood Inventory</h2>

<div class="card p-4 shadow mb-4">

<form method="POST">

<div class="row">

<div class="col-md-5">

<select name="blood_group" class="form-control">

<option>A+</option>
<option>A-</option>
<option>B+</option>
<option>B-</option>
<option>O+</option>
<option>O-</option>
<option>AB+</option>
<option>AB-</option>

</select>

</div>

<div class="col-md-5">

<input type="number" name="units"
class="form-control"
placeholder="Units" required>

</div>

<div class="col-md-2">

<button class="btn btn-danger w-100"
name="add">

Add

</button>

</div>

</div>

</form>

</div>

<table class="table table-bordered">

<tr class="table-danger">

<th>ID</th>
<th>Blood Group</th>
<th>Units</th>

</tr>

<?php
while($row=mysqli_fetch_assoc($result))
{
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['blood_group']; ?></td>

<td><?php echo $row['units']; ?></td>

</tr>

<?php
}
?>

</table>

</div>

</body>
</html>