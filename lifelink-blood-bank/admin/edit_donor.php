<?php
include("../database/db_connect.php");

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM donors WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
    $name = $_POST['full_name'];
    $age = $_POST['age'];
    $phone = $_POST['phone'];

    mysqli_query($conn,
    "UPDATE donors
     SET full_name='$name',
         age='$age',
         phone='$phone'
     WHERE id=$id");

    header("Location: donors.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Donor</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="col-md-6 mx-auto">

<div class="card shadow">

<div class="card-header bg-warning">

<h3>Edit Donor</h3>

</div>

<div class="card-body">

<form method="POST">

<input type="text"
name="full_name"
class="form-control mb-3"
value="<?php echo $row['full_name']; ?>">

<input type="number"
name="age"
class="form-control mb-3"
value="<?php echo $row['age']; ?>">

<input type="text"
name="phone"
class="form-control mb-3"
value="<?php echo $row['phone']; ?>">

<button class="btn btn-success" name="update">
Update
</button>

</form>

</div>

</div>

</div>

</div>

</body>
</html>