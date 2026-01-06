<?php
$server = 'localhost';
$user = 'root';
$password= '';
$port= '3308';

$db_name="blog";
$conn = mysqli_connect($server, $user, $password, $db_name);
 
if(!$conn){
    // echo "Connection Failed";
}else{
    // echo "Connected Successfully";
}
?>