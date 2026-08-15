<?php

include("../database/db_connect.php");


// Approve request
if(isset($_GET['approve']))
{
    $id = intval($_GET['approve']);

    $sql = "UPDATE blood_requests
            SET status='Approved'
            WHERE id=$id";

    mysqli_query($conn, $sql);

    header("Location: blood_requests.php");
    exit();
}


// Reject request
if(isset($_GET['reject']))
{
    $id = intval($_GET['reject']);

    $sql = "UPDATE blood_requests
            SET status='Rejected'
            WHERE id=$id";

    mysqli_query($conn, $sql);

    header("Location: blood_requests.php");
    exit();
}


// Get all requests
$sql = "SELECT * FROM blood_requests ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>

<html>

<head>

<title>Blood Requests - LifeLink</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet"
>

<style>

body
{
    background:#f4f6f9;
}

.container
{
    margin-top:50px;
}

h1
{
    color:#e52f45;
    text-align:center;
    margin-bottom:30px;
}

th
{
    background:#e52f45 !important;
    color:white !important;
}

</style>

</head>


<body>

<div class="container">

<h1>📋 Blood Requests</h1>


<div class="card shadow p-4">

<div class="table-responsive">

<table class="table table-bordered table-hover text-center">

<thead>

<tr>

<th>ID</th>

<th>Patient</th>

<th>Hospital</th>

<th>Blood Group</th>

<th>Units</th>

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
<?php echo htmlspecialchars($row['patient_name']); ?>
</td>

<td>
<?php echo htmlspecialchars($row['hospital_name']); ?>
</td>

<td>
<?php echo $row['blood_group']; ?>
</td>

<td>
<?php echo $row['units']; ?>
</td>

<td>

<?php

if($row['status'] == 'Approved')
{
    echo '<span class="badge bg-success">Approved</span>';
}
elseif($row['status'] == 'Rejected')
{
    echo '<span class="badge bg-danger">Rejected</span>';
}
else
{
    echo '<span class="badge bg-warning text-dark">Pending</span>';
}

?>

</td>


<td>

<?php

if($row['status'] == 'Pending')
{

?>

<a
href="blood_requests.php?approve=<?php echo $row['id']; ?>"
class="btn btn-success btn-sm"
onclick="return confirm('Approve this blood request?');"
>
Approve
</a>


<a
href="blood_requests.php?reject=<?php echo $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Reject this blood request?');"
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

<td colspan="7">

No Blood Requests Found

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