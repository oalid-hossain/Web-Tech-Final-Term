<?php

require_once "config.php";

// Clear session data
$_SESSION = [];

// Destroy session
session_destroy();

// Redirect to login
header("Location: kitchen-login.php");

exit();

?>