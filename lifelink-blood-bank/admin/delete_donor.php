<?php
include("../database/db_connect.php");

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM donors WHERE id=$id");

header("Location: donors.php");
exit();
?>