<?php
session_start();
$_SESSION['logged_id'] = 1; // Simulating a logged-in user with ID 1
if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit();
}


?>