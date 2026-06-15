<?php 
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "shopnow";

$conn = mysqli_connect($servername, $username, $password, $dbname);
if($conn){
    // echo "connection successfully";
}else{
    echo "connection not succesfull";
}

?>