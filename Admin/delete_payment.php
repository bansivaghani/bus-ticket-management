<?php
session_start();
include("code_part/connection.php");
$id=$_GET['id'];
$sql="DELETE FROM `payment` WHERE id=$id;";
$run=mysqli_query($con,$sql);
if ($con) {
  $_SESSION['alert']=1;

$_SESSION['alert_title']="Delete";
 echo "<script>window.location.href='payment.php';</script>";
}else{
   echo "<script>alert('error');</script>";
}

?>