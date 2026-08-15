<?php

session_start();

// Clear all session data
$_SESSION = array();

// Destroy session
session_destroy();

// Go back to admin login
header("Location: login.php");
exit();

?>