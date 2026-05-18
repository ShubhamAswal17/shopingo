<?php
session_start();
$_SESSION['logged_id'] = 1; // Simulating a logged-in user with ID 1
$servername="localhost";
$username="root";
$password="";
$dbname="shopingo";
$connection=mysqli_connect($servername,$username,$password,$dbname);
if(!$connection){
    echo "some errror in db";
}




?>