<?php
$host= "localhost";
$user = "root";
$password = "";
$db = "event_booking";

$conn = mysqli_connect($host,$user,$password,$db);

if($conn){
   echo"connection succefull";
   }else{
      echo"connection failed";
   }
    ?>
