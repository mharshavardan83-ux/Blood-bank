<?php

include("../database/db_connect.php");

$id=$_GET['id'];

mysqli_query($conn,"UPDATE blood_requests SET status='Approved' WHERE id=$id");

header("Location: requests.php");

?>