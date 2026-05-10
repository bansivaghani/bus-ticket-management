<?php 

session_start();
session_destroy();
session_unset();

//$_SESSION['control']=1;
header("location:shedual.php");

 ?>