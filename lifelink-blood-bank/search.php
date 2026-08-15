<?php
include("database/db_connect.php");

$selected_group = "";
$results = [];

/* Get blood group from Home page click */
if (isset($_GET['blood_group'])) {
    $selected_group = $_GET['blood_group'];
}

/* Get blood group from Search form */
if (isset($_POST['search'])) {
    $selected_group = $_POST['blood_group'];
}

/* Search database */
if ($selected_group != "") {

    $sql = "SELECT * FROM blood_inventory 
            WHERE blood_group='$selected_group'
            AND units > 0";

    $query = mysqli_query($conn, $sql);

    if ($query && mysqli_num_rows($query) > 0) {

        while ($row = mysqli_fetch_assoc($query)) {
            $results[] = $row;
        }

    }
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Search Blood Availability</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<h2 class="text-center text-danger mb-4">
🩸 Search Blood Availability
</h2>


<!-- Search Form -->

<div class="card shadow p-4">

<form method="POST">

<label class="mb-2">
Select Blood Group
</label>

<select name="blood_group" class="form-control mb-3">

<option value="">-- Select Blood Group --</option>

<option value="A+" <?php if($selected_group=="A+") echo "selected"; ?>>
A+
</option>

<option value="A-" <?php if($selected_group=="A-") echo "selected"; ?>>
A-
</option>

<option value="B+" <?php if($selected_group=="B+") echo "selected"; ?>>
B+
</option>

<option value="B-" <?php if($selected_group=="B-") echo "selected"; ?>>
B-
</option>

<option value="O+" <?php if($selected_group=="O+") echo "selected"; ?>>
O+
</option>

<option value="O-" <?php if($selected_group=="O-") echo "selected"; ?>>
O-
</option>

<option value="AB+" <?php if($selected_group=="AB+") echo "selected"; ?>>
AB+
</option>

<option value="AB-" <?php if($selected_group=="AB-") echo "selected"; ?>>
AB-
</option>

</select>

<button type="submit"
name="search"
class="btn btn-danger">

Search Blood

</button>

</form>

</div>


<!-- Results -->

<?php if(count($results) > 0) { ?>

<h3 class="text-center text-danger mt-5">
Available <?php echo $selected_group; ?> Blood
</h3>


<?php foreach($results as $result) { ?>

<div class="card shadow mt-3">

<div class="card-body">

<h3 class="text-success">
🩸 Blood Group:
<?php echo $result['blood_group']; ?>
</h3>

<hr>

<h5>
🏥 Hospital:
<?php echo $result['hospital_name']; ?>
</h5>

<h5>
📍 Location:
<?php echo $result['location']; ?>
</h5>

<h5>
🩸 Available Units:
<span class="text-danger">
<?php echo $result['units']; ?>
</span>
</h5>

<p class="text-success">
✅ Blood Available
</p>

</div>

</div>

<?php } ?>


<?php } elseif($selected_group != "") { ?>

<div class="alert alert-danger mt-4 text-center">

❌ No <?php echo $selected_group; ?> blood is currently available.

</div>

<?php } ?>


</div>

</body>

</html>