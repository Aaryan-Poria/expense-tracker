<?php
session_start();
require 'db.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
  header("Location: login.php");
  exit; 
}


$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
?>