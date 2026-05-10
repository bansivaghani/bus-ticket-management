<?php 			

session_start();

if (isset($_GET['ty'])) {
	// code...



$ty=$_GET['ty'];

$_SESSION['ty']=$ty;
}
if (isset($_GET['cat'])) {
	// code...
	$cat=$_GET['cat'];
$_SESSION['category']=$cat;
}
if (isset($_GET['tm_g'])) {


$tm_g=$_GET['tm_g'];
$tm_l=$_GET['tm_l'];

$_SESSION['tm_g']=$tm_g;
$_SESSION['tm_l']=$tm_l;

	# code...
}



 ?>
<script>
	
window.location="shedual.php";

</script>