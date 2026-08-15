<?php
session_start();

if(!isset($_SESSION['donor_name']))
{
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Donor Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f5f5f5;
}

.sidebar{
height:100vh;
background:#dc3545;
padding-top:30px;
}

.sidebar a{
display:block;
color:white;
text-decoration:none;
padding:15px;
font-size:18px;
}

.sidebar a:hover{
background:#bb2d3b;
}

.card{
border:none;
border-radius:15px;
}

</style>

</head>

<body>

<div class="container-fluid">

<div class="row">

<div class="col-md-2 sidebar">

<h3 class="text-white text-center">🩸 LifeLink</h3>

<hr>

<a href="#">🏠 Dashboard</a>

<a href="#">👤 Profile</a>

<a href="#">📅 Appointment</a>

<a href="#">🩸 Donation History</a>

<a href="../index.php">🏡 Home</a>

<a href="../logout.php">🚪 Logout</a>

</div>

<div class="col-md-10">

<div class="container mt-4">

<h2>
Welcome,
<?php echo $_SESSION['donor_name']; ?>
</h2>

<p>
Email:
<?php echo $_SESSION['donor_email']; ?>
</p>

<div class="row mt-4">

<div class="col-md-4">

<div class="card shadow">

<div class="card-body text-center">

<h3>Blood Group</h3>

<h1 class="text-danger">A+</h1>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card shadow">

<div class="card-body text-center">

<h3>Total Donations</h3>

<h1 class="text-success">1</h1>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card shadow">

<div class="card-body text-center">

<h3>Status</h3>

<h1 class="text-primary">Active</h1>

</div>

</div>

</div>

</div>

</div>

</div>

</div>

</div>

</body>
</html>