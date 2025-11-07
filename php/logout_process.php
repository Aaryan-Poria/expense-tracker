<?php
// logout_process.php

session_start(); // Resume the session

// Unset all session variables
$_SESSION = array();

// Destroy the session
session_destroy();

header("Location: ../login.php");
exit;
?>