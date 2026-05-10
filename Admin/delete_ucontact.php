<?php
session_start();
include("code_part/connection.php");
$id=$_GET['id'];
$sql="DELETE FROM `user_contact` WHERE id=$id;";
$run=mysqli_query($con,$sql);
if ($con) {
  $_SESSION['alert']=1;

$_SESSION['alert_title']="Delete";

 echo "<script>window.location.href='user_contact.php';</script>";
}else{
   echo "<script>alert('error');</script>";
}

?>