<?php
session_start();

                    include("admin/code_part/connection.php");
$id=$_GET['id'];
$sql="DELETE FROM `seating` WHERE id=$id;";
$run=mysqli_query($con,$sql);
if ($con) {

 echo "<script>window.location.href='review-booking.php';</script>";
}else{
   echo "<script>alert('error');</script>";
}

?>