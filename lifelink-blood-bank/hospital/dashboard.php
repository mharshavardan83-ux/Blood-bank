<?php
session_start();

if(!isset($_SESSION['hospital_name']))
{
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Hospital Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-danger">

<div class="container">

<h3 class="text-white">
🏥 Hospital Dashboard
</h3>

<a href="../index.php" class="btn btn-light">
Home
</a>

</div>

</nav>

<div class="container mt-5">

<h2>
Welcome,
<?php echo $_SESSION['hospital_name']; ?>
</h2>

<div class="row mt-4">

<div class="col-md-4">

<div class="card shadow">

<div class="card-body text-center">

<h4>🩸 Request Blood</h4>

<a href="request.php" class="btn btn-danger">
Open
</a>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card shadow">

<div class="card-body text-center">

<h4>📦 Blood Stock</h4>

<a href="../admin/inventory.php" class="btn btn-primary">
View
</a>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card shadow">

<div class="card-body text-center">

<h4>📋 My Requests</h4>

<a href="my_requests.php" class="btn btn-success">
View
</a>


</div>

</div>

</div>

</div>

</div>

</body>
</html>