<?php
include("../database/db_connect.php");

if(isset($_POST['register']))
{
    $hospital_name = $_POST['hospital_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $password = $_POST['password'];

    $sql = "INSERT INTO hospitals(hospital_name,email,phone,address,password)
            VALUES('$hospital_name','$email','$phone','$address','$password')";

    if(mysqli_query($conn,$sql))
    {
        echo "<script>alert('Hospital Registered Successfully');</script>";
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
    <title>Hospital Registration</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card shadow">

<div class="card-header bg-danger text-white text-center">
<h3>Hospital Registration</h3>
</div>

<div class="card-body">

<form method="POST">

<input type="text" name="hospital_name" class="form-control mb-3" placeholder="Hospital Name" required>

<input type="email" name="email" class="form-control mb-3" placeholder="Email" required>

<input type="text" name="phone" class="form-control mb-3" placeholder="Phone Number" required>

<textarea name="address" class="form-control mb-3" placeholder="Address" required></textarea>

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