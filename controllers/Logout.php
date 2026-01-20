<?php
session_start();
//Clear all session variables
$_SESSION = array();

//Destroy the session
session_destroy();

//Redirect to Login page
header("Location: ../views/login.php");
exit;
?>