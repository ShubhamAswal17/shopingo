<?php
$servername="localhost";
$username="root";
$password="";
$dbname="shopingo";
$connection=mysqli_connect($servername,$username,$password,$dbname);
if(!$connection){
    echo "some errror in db";
}




?>