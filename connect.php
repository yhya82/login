<?php
$host="127.0.0.1";
$user="root";
$pass="";
$db="customers";
$port= 3307;



$conn = new mysqli($host, $user, $pass, $db, $port);
if($conn->connect_error){
    echo"Failed to connect".$conn->connect_error;
}else{
    echo "Connected Successfully";
}

?>