<?php
session_start();
include("connection.php");
$action = $_POST['action'];

if($action == "register"){
    $myphone = $_POST['phone'];
    $mypwd = $_POST['password'];
    $sameuser = $conn->query(query:"SELECT * FROM `registerid` WHERE phone='$myphone' ");
    if(mysqli_num_rows(result:$sameuser)==1){
        echo 11;
        // header("location:login.php");
    }else{
        $insertuser = $conn->query(query:"INSERT INTO `registerid`(`id`, `phone`, `password`) VALUES (NULL,'$myphone','$mypwd')");
        // echo $myphone. "and" . $mypwd;
    
        if($insertuser){
            echo 1;
        }else{
            echo "register Error";
        }
    }
    }else if($action == "loginUser"){
        $Loginphone = $_POST['loginphone'];
        $Loginpwd = $_POST['loginpwd'];
        $LoginData = $conn->query(query:"SELECT * FROM `registerid` WHERE phone='$Loginphone' and password='$Loginpwd' ");
        if(mysqli_num_rows(result:$LoginData) == 1){
            echo 2;
            $_SESSION['UserLoginNo'] = $Loginphone;
            // echo "loginsucces"; 
        } else{
            echo 0;
        }
        // echo "loginuser yes";
     } 


?> 