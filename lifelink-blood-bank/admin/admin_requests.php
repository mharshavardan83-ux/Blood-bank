<?php

session_start();

include("../database/db_connect.php");

/* =========================
   APPROVE ADMIN
========================= */

if(isset($_GET['approve']))
{
    $id = intval($_GET['approve']);

    $sql = "UPDATE admin_requests 
            SET status='Approved' 
            WHERE id=$id";

    mysqli_query($conn, $sql);

    header("Location: admin_requests.php");
    exit();
}


/* =========================
   REJECT ADMIN
========================= */

if(isset($_GET['reject']))
{
    $id = intval($_GET['reject']);

    $sql = "UPDATE admin_requests 
            SET status='Rejected' 
            WHERE id=$id";

    mysqli_query($conn, $sql);

    header("Location: admin_requests.php");
    exit();
}


/* =========================
   GET ADMIN REQUESTS
========================= */

$sql = "SELECT * FROM admin_requests ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Requests - LifeLink</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet"
>

<style>

body {
    background: #f4f6f9;
    font-family: Arial, sans-serif;
}

.container-box {
    width: 90%;
    margin: 50px auto;
}

h1 {
    color: #e52f45;
    text-align: center;
    margin-bottom: 30px;
}

.card {
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

table {
    background: white;
}

th {
    background: #e52f45 !important;
    color: white !important;
}

.approve {
    background: #198754;
    color: white;
    padding: 7px 15px;
    border-radius: 5px;
    text-decoration: none;
}

.reject {
    background: #dc3545;
    color: white;
    padding: 7px 15px;
    border-radius: 5px;
    text-decoration: none;
}

.approve:hover,
.reject:hover {
    color: white;
    opacity: 0.85;
}

</style>

</head>

<body>


<div class="container-box">

<h1>👤 Admin Requests</h1>


<div class="card p-4">

<div class="table-responsive">

<table class="table table-bordered table-hover text-center">

<thead>

<tr>

<th>ID</th>

<th>Username</th>

<th>Password</th>

<th>Status</th>

<th>Action</th>

</tr>

</thead>


<tbody>

<?php

if(mysqli_num_rows($result) > 0)
{

    while($row = mysqli_fetch_assoc($result))
    {

?>

<tr>

<td>
<?php echo $row['id']; ?>
</td>

<td>
<?php echo htmlspecialchars($row['username']); ?>
</td>

<td>
********
</td>

<td>

<?php

if($row['status'] == 'Pending')
{
    echo '<span class="badge bg-warning text-dark">Pending</span>';
}

elseif($row['status'] == 'Approved')
{
    echo '<span class="badge bg-success">Approved</span>';
}

else
{
    echo '<span class="badge bg-danger">Rejected</span>';
}

?>

</td>


<td>

<?php

if($row['status'] == 'Pending')
{

?>

<a
href="admin_requests.php?approve=<?php echo $row['id']; ?>"
class="approve"
onclick="return confirm('Approve this admin request?');"
>
Approve
</a>

&nbsp;

<a
href="admin_requests.php?reject=<?php echo $row['id']; ?>"
class="reject"
onclick="return confirm('Reject this admin request?');"
>
Reject
</a>

<?php

}
else
{

    echo "No Action";

}

?>

</td>

</tr>

<?php

    }

}
else
{

?>

<tr>

<td colspan="5">

No admin requests found.

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>

</div>


<br>

<a
href="dashboard.php"
class="btn btn-danger"
>
← Back to Dashboard
</a>

</div>


</body>

</html>