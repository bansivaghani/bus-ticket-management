<?php 
session_start();
                    include("admin/code_part/connection.php");
$seat=$_GET['seat'];
$date_ab=$_SESSION['date_selected'];
$query="INSERT INTO `seating` (`id`, `date`, `status`, `seat_no`) VALUES (NULL, '$date_ab', 'tmp', '$seat');";
    $result = mysqli_query($con, $query);  



if ($result) {
	// code...

	header("location:review-booking-sleeping.php");
}


 ?>