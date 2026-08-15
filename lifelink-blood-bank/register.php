<?php
include("database/db_connect.php");

if(isset($_POST['register']))
{
    $full_name = $_POST['full_name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $blood_group = $_POST['blood_group'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $password = $_POST['password'];

    $sql = "INSERT INTO donors(full_name,age,gender,blood_group,phone,email,address,password)
    VALUES('$full_name','$age','$gender','$blood_group','$phone','$email','$address','$password')";

    if(mysqli_query($conn,$sql))
    {
        echo "<script>alert('Registration Successful');</script>";
    }
    else
    {
        echo "<script>alert('Registration Failed');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Donor Registration</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card shadow">

<div class="card-header bg-danger text-white text-center">

<h3>Donor Registration</h3>

</div>

<div class="card-body">

<form method="POST">

<input type="text" name="full_name" class="form-control mb-3" placeholder="Full Name" required>

<input type="number" name="age" class="form-control mb-3" placeholder="Age" required>

<select name="gender" class="form-control mb-3" required>

<option>Male</option>

<option>Female</option>

<option>Other</option>

</select>

<select name="blood_group" class="form-control mb-3" required>

<option>A+</option>
<option>A-</option>
<option>B+</option>
<option>B-</option>
<option>O+</option>
<option>O-</option>
<option>AB+</option>
<option>AB-</option>

</select>

<input type="text" name="phone" class="form-control mb-3" placeholder="Phone Number" required>

<input type="email" name="email" class="form-control mb-3" placeholder="Email" required>

<textarea name="address" class="form-control mb-3" placeholder="Address"></textarea>

<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

<button class="btn btn-danger w-100" name="register">

Register

</button>

</form>

</div>

</div>

</div>

</div>

</div>

</body>
</html>