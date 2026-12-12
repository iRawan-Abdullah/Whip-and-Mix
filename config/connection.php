<?php

function connectDB()

{

 $servername = "localhost";

 $username = "root";

 $password = "";

 $dbname = "cakeshop_db";


 $conn = mysqli_connect($servername, $username, $password,$dbname);

  if (!$conn) {

  die("Connection failed: " . mysqli_connect_error());

 }else{

   return $conn;

 }

}


?>
