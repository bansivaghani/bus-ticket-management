
<?php 
session_start();
error_reporting(0);
                    include("admin/code_part/connection.php");





                    if ($_SESSION['ty']=="SLEEPING"){

echo '<script>
window.location.href="review-booking-sleeping.php";
</script>';
}


if ($_GET['id']=="") {
    # code...

$id=$_SESSION['id_s'];
}else{

$id=$_GET['id'];
$_SESSION['id_s']=$_GET['id'];

}
                    $date_ab=$_SESSION['date_selected'];
                    // echo "<script>alert('".$date_ab."');</script>";
                      

 ?>
<!doctype html>
<html lang="en">


<!-- Mirrored from designmilitary.com/preview/html-websites/flight-world/review-booking.php by HTTrack Website Copier/3.x [XR&CO'2017], Tue, 01 Aug 2023 09:48:05 GMT -->
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="ThemesLay">
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="assets/images/favicon.png">

    <!-- Bootstrap CSS -->
    <link href="assets/css/main.css" rel="stylesheet">

    <!--title tag for page -->
    <title>BusTick - Review Booking</title>
</head>

<body>
    <!-- preloader area -->
    <!--<div class="preloader">
        <div class="d-table">
            <div class="d-table-cell">
                <div class="load-spinner">
                    <div></div>
                    <div></div>
                    <div></div>
                    <div></div>
                    <div></div>
                    <div></div>
                    <div></div>
                    <div></div>
                    <div></div>
                    <div></div>
                    <div></div>
                    <div></div>
                </div>
            </div>
        </div>
    </div>-->
    <div class="pagewrap modify-search">
        <div class="head-wrapper">
            <!-- page header section -->
            <header class="header header-light">
                <div class="container">
                    <div class="sideMenu">
                        <button type="button" class="btn rounded-0 btn-left toggle-slide-right"
                            data-bs-toggle="offcanvas" data-bs-target="#offcanvasWithBackdrop"
                            aria-controls="offcanvasWithBackdrop">
                            <i class="bi bi-text-center"></i>
                        </button>
                        <div class="offcanvas offcanvas-start theme-bg-secondary border-0" tabindex="-1"
                            id="offcanvasWithBackdrop" style="width:250px">
                            <div class="p-0">
                                <span class="p-0" id="offcanvasLabel"></span>
                                <button type="button" class="btn-close custom-btn-close theme-text-white"
                                    data-bs-dismiss="offcanvas" aria-label="Close">
                                    <i class="bi bi bi-x-lg"></i>
                                </button>
                            </div>
                            <!-- left side menu section -->
                            <?php

include("code_part/navbar.php");
        ?>

                           </div>
                    </div>
                    <nav class="navbar navbar-expand-md navbar-light py-0 px-0">
                        <a class="navbar-brand ms-5" href=""><img src="assets\images\bus_logo.png" style="height:50px; width: 200px; position: relative; right: 100px; top: -6px;" 
                                alt="Brand Logo" title="Brand Logo" class="img-fluid"></a>
                        <button class="navbar-toggler px-1 btn rounded-0" type="button" data-bs-toggle="collapse"
                            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                            aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <!--<div class="collapse navbar-collapse" id="navbarSupportedContent">
                            <ul class="navbar-nav ms-auto">
                                <li class="nav-item">
                                    <div class="dropdown-container pe-md-4">
                                        <div class="dropdown-toggle click-dropdown">
                                            <i class="bi bi-currency-exchange"></i> Currency
                                        </div>
                                        <div class="dropdown-menu">
                                            <ul>
                                                <li class="nav-item"><a class="dropdown-item" href="#">INR</a></li>
                                                <li class="nav-item"><a class="dropdown-item" href="#">USD</a></li>
                                                <li class="nav-item"><a class="dropdown-item" href="#">EUR</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </li>
                                <li class="nav-item">
                                    <div class="dropdown-container pe-md-4">
                                        <div class="dropdown-toggle click-dropdown">
                                            <i class="bi bi-translate"></i> Language
                                        </div>
                                        <div class="dropdown-menu">
                                            <ul>
                                                <li class="nav-item"><a class="dropdown-item" href="#">English</a></li>
                                                <li class="nav-item"><a class="dropdown-item" href="#">Rusian</a></li>
                                                <li class="nav-item"><a class="dropdown-item" href="#">French</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </li>
                                <li class="nav-item">
                                    <div class="dropdown-container">
                                        <div class="dropdown-toggle click-dropdown">
                                            <i class="bi bi-person-circle"></i> Account
                                        </div>
                                        <div class="dropdown-menu">
                                            <ul>
                                                <li class="nav-item"><a class="dropdown-item"
                                                        href="signin.php">Login</a></li>
                                                <li class="nav-item"><a class="dropdown-item"
                                                        href="signup.php">Register</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>-->
                    </nav>
                </div>
            </header>
            <!-- review booking flight-->



            <div class="flight-search">
                <div class="container">
                    <div class="row">
                        <div class="col-12 col-md-6 mb-4 mb-md-0">
                            <span class="fw-bold theme-text-white">Seat booking</span>
                        </div>
                        <div class="col-12 col-md-6 mb-4 mb-md-0">
                            <ul class="reviewStatus step2">
                                <li><span class="numbering completed">1</span><span
                                        class="reviewText grayText font12 ">Bus Selected</span></li>
                                <li><span class="numbering onpage">2</span><span
                                        class="reviewText grayText font12 active">Seat Selected</span></li>
                                <li><span class="numbering ">3</span><span class="reviewText grayText font12 ">Traveller
                                        &amp; Detail</span></li>
                                <li><span class="numbering ">4</span><span class="reviewText grayText font12 ">Make
                                        Payment</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- body section -->
        <div class="content-section">
            <!-- flight revew booking page -->
            <div class="review-flight py-3">
                <div class="container">
                    <div class="row">
                        <div class="col-12 col-md-9" data-aos="fade-up" data-aos-delay="200">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="fw-bold">Bus Details</div>


                                <div>
                                    <span class="font-small"><i class="bi bi-arrow-left mx-2"></i>Back To Search</span>
                                </div>
                            </div>
                            <!-- flight details section -->

                           <!--  <div class="row g-0 border theme-border-radius p-2 theme-bg-accent-three">
                                        <div class="col-md-3">
                                            <span class="font-small fw-bold">Route name</span>
                                        </div>
                                        <div class="col-md-2">
                                            <span class="font-small fw-bold">Duration</span>
                                        </div>
                                        <div class="col-md-2">
                                            <span class="font-small fw-bold">Arrive</span>
                                        </div>
                                        <div class="col-md-3 text-md-center">
                                            <span class="font-small fw-bold">Price<i class="bi bi-arrow-up"></i>
                                                <input type="checkbox" class="cursor-pointer">
                                            </span>
                                        </div>
                                         <div class="col-md-2">
                                            <span class="font-small fw-bold">Select</span>
                                        </div>
                                       
                                    </div>
                            --> <!-- <div class="theme-box-shadow theme-border-radius bg-light mb-3">
                                <div class="row border-bottom py-2 m-auto">
                                    <div class="col-8">
                                        <span class="fw-bold">
                                            <span class="text-uppercase">Depart - </span>
                                            <span>New Delhi To Kochi</span>
                                        </span>

                                        <div class="row g-0 border theme-border-radius theme-box-shadow p-2 align-items-center theme-bg-white">
                                <div class="col-12 col-md-3">
                                    <div class="d-flex">
                                        <div>
                                            <img src="assets/images/icons/6E.jpg" class="img-fluid theme-border-radius" alt="Indigo" title="airline Indigo">
                                        </div>
                                        <div class="d-flex flex-column ms-2">
                                            <span class="font-small d-inline-flex mb-0 align-middle">IndiGo
                                            </span>
                                            <span class="font-small d-inline-flex mb-0 align-middle">6E - 315</span>
                                        </div>
                                    </div>
                                    <div>
                                        <a href="#" class="font-small">Flight Details</a>
                                    </div>
                                </div>
                                <div class="col-4 col-md-2">
                                    <div class="fw-bold">07:20</div>
                                    <div class="font-small">BER</div>
                                </div>
                                <div class="col-4 col-md-2">
                                    <div class="font-small">03h 15m</div>
                                    <span class="stops"></span>
                                    <div class="font-small">Non Stop</div>
                                </div>
                                <div class="col-4 col-md-2">
                                    <div class="fw-bold">08:20</div>
                                    <div class="font-small">LHR</div>
                                </div>
                                <div class="col-12 col-md-3 text-center mt-md-0 mt-2">
                                    <div class="fw-bold"><i class="bi bi-currency-dollar ms-2"></i>4755</div>
                                    <button type="submit" class="btn-select btn btn-effect" onclick="window.location.href='review-booking.php';">
                                        <span class="font-small">Select</span>
                                    </button>
                                </div>
                            </div>
                                    </div>
                                    <div class="col-4 text-end">
                                        <span class="font-small">Fare Rules</span>
                                        <i class="bi bi-info-circle-fill pl-1"></i>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="px-3">
                                            <ul class="row py-3">
                                                <li class="col-12 pb-3">
                                                    <div class="float-start">
                                                        <img src="assets/images/icons/D-indigo.jpg" alt="indigo">
                                                    </div>
                                                    <div class="float-start ms-2">
                                                        <div class="font-medium">Spicejet</div>
                                                        <div class="font-small">SG-191</div>
                                                    </div>
                                                    <div
                                                        class="float-start rounded theme-bg-secondary theme-text-white font-medium px-2 ms-5">
                                                        Class - SS</div>
                                                    <div class="font-medium float-start mx-5">Economy</div>
                                                    <div class="font-medium float-start mx-5">Refundable</div>

                                                </li>
                                                <li class="col-12 col-md-6 col-lg-3 pb-3">
                                                    <div class="font-medium fw-bold text-uppercase">New Delhi
                                                    </div>
                                                    <div class="font-medium fw-bold">07:20 | <span
                                                            class="fw-normal">Sat,
                                                            Mar 30</span></div>
                                                    <div class="font-small">Indira Gandhi, T - 1D</div>
                                                </li>
                                                <li class="col-12 col-md-6 col-lg-3 pb-3">
                                                    <div class="float-start"><i class="bi bi-clock pe-2 fs-6"></i></div>
                                                    <div class="float-start"> <span class="font-medium d-block">03h
                                                            15m</span>
                                                        <span class="font-small d-block">Non Stop</span> <span
                                                            class="font-small d-block">Equipment:737</span>
                                                    </div>
                                                </li>
                                                <li class="col-12 col-md-6 col-lg-3 pb-3">
                                                    <div class="font-medium fw-bold text-uppercase">KOCHI</div>
                                                    <div class="font-medium fw-bold">10:35 | <span
                                                            class="fw-normal">Sat,
                                                            Mar 30</span></div>
                                                    <div class="font-small">Cochin, T - 2</div>
                                                </li>
                                                <li class="col-12 col-md-6 col-lg-3 pb-3"> <span
                                                        class="font-small text-uppercase fw-bold"> <i
                                                            class="bi bi-briefcase me-2 fs-6"></i> Baggage </span> <span
                                                        class="font-small d-block">CHECK-IN : 15 Kgs</span><span
                                                        class="font-small d-block">CABIN : 7 Kgs</span> </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
 -->

<div class="content-section">
            <!-- flight result page - oneway start -->
            <div class="srp py-2">
                <div class="container">


                   <!-- <div class="row">
                        <div class="col-12 my-2">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="fw-bold">surat<i class="bi bi-arrow-right mx-2"></i>ahemdabad
                                    </div>
                                    <div class="mb-1 font-small">Sun, Mar 30</div>
                                </div>
                                <div>
                                    <span class="font-small">Showing 118 of 118 flights.</span>
                                </div>
                            </div>
                        </div>
                    </div>-->


                    <div class="row">
                        <div class="col-12 mb-3">
                            <div class="row">
                                <div class="col-12 col-md-12 d-none d-md-block">
                                    <div class="row g-0 border theme-border-radius p-2 theme-bg-accent-three">
                                        <div class="col-md-3">
                                            <span class="font-small fw-bold">Route Name</span>
                                        </div>
                                        <div class="col-md-2">
                                            <span class="font-small fw-bold">Depart</span>
                                        </div>
                                        <div class="col-md-2">
                                            <span class="font-small fw-bold">Duration</span>
                                        </div>
                                        <div class="col-md-2">
                                            <span class="font-small fw-bold">Arrive</span>
                                        </div>
                                        <div class="col-md-3 text-md-center">
                                            <span class="font-small fw-bold">Price<i class="bi bi-arrow-up"></i>
                                                <input type="checkbox" class="cursor-pointer">
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-12 d-md-block d-md-none">
                                    <button class="btn w-100 border theme-border-radius p-2 theme-bg-accent-three" type="button">
                                        <i class="bi bi-sliders me-2"></i><span class="visible-xs font-medium">Sort
                                            Depart</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>


                        <!-- repetable -->
                       





<?php 

$sql="SELECT * FROM `category` where id=$id;";


                    $run=mysqli_query($con,$sql);

                    while ($row=mysqli_fetch_assoc($run))
                {

                    $_SESSION['price']=$row['price'];
                    $_SESSION['Arrive']=$row['timing'];
                    $_SESSION['Duration']=$row['Duration'];
                    $_SESSION['Depart']=$row['Depart'];

                    
                    
                    
  
  echo '

                    

                        <div class="col-12 mb-3 aos-init aos-animate" data-aos="fade-up">
                            <div class="row g-0 border theme-border-radius theme-box-shadow p-2 align-items-center theme-bg-white">
                                <div class="col-12 col-md-3" >
                                    <div class="d-flex" >
                                        
                                        <div class="d-flex flex-column ms-2">
                                            <span class="font-small d-inline-flex mb-0 align-middle">'.$row['select_route'].'
                                            </span>
                                           
                                        </div>
                                    </div>
                                    
                                </div>
                                <div class="col-4 col-md-2">
                                    <div class="fw-bold">'.$row['Depart'].'</div>
                                    <div class="font-small">BER</div>
                                </div>
                                <div class="col-4 col-md-2">
                                    <div class="font-small">'.$row['Duration'].'</div>
                                    <span class="stops"></span>
                                    <div class="font-small">Non Stop</div>
                                </div>
                                <div class="col-4 col-md-2">
                                    <div class="fw-bold">'.$row['timing'].'</div>
                                    <div class="font-small">LHR</div>
                                </div>
                                <div class="col-12 col-md-3 text-center mt-md-0 mt-2">
                                    <div class="fw-bold">'.$row['price'].'</div>
                                   <a href="review-booking.php?id='.$row['id'].'">
                                    <button type="submit" class="btn-select btn btn-effect">
                                        <span class="font-small">Select</span>
                                    </button>
                                    </a>
                                </div>
                            </div>
                        </div>
                        ';
                    }
                    ?>
                       
                        <!-- repetable -->
                        <!-- repetable -->
                        <!-- repetable -->
                    </div>
                </div>
            </div>


        </div>



                            <!-- flight details section -->
                            <div class="theme-box-shadow theme-border-radius bg-light mb-3" style="width:967px; height: ;">
                                <div class="row border-bottom py-2 m-auto">
                                    <div class="col-8">
                                       <style type="text/css">
  
  td:hover{
  }
  .seat{
     -webkit-mask-box-image: url(assets/images/sit.png);
width: 50px;
height: 50px;
  }
  .bus-center{

    display: flex;justify-content: center;align-items: center;
  }
  .seat-num{
    position: absolute;
    font-size: 15px;
  }
  .driver{
    background: ;
    border:1px solid black;
  
    border-left:  none;
      border-top: none;
        border-bottom: none;

    width: 200px;
    height: 270px;
    margin: 8px;
  }

.main_div{
  display: flex;
  position: relative;
  top: 30px;
  left: 50px;
  border:1px solid black; width:500px;

}
.guid{
  position: relative;
  top: 0px;
}
div:focus {
    background-color:green;
</style>
<?php 
$date=$_SESSSION['date_selected'];

// $sql_seat="SELECT * FROM `seating` where seat_no='4' ";
// $run_seat=mysqli_query($con,$sql_seat);
// $row_seat=mysqli_fetch_assoc($run_seat);

// $total=mysqli_num_rows($run_seat);


// if ($total=='0') {
//     # code...

// echo "<script>alert('".$total."');</script>";
// }

 ?>

<tr>     
</tr>
</div>
<div class="main_div">
  <div class="driver">
    <img src="assets\images\st.png" width="40px" height="40px">

  </div>
<div style=" ">
<table>
  
<tr>

    <td>
      <div class="bus-center" <?php



$sql_seat="SELECT * FROM `seating` where seat_no='4' and `date`='$date_ab' ";
$run_seat=mysqli_query($con,$sql_seat);
$row_seat=mysqli_fetch_assoc($run_seat);

       if($row_seat['seat_no']=='4' and $row_seat['status']=='app'  or  $row_seat['status']=='tmp' ){}else{
            # code...
          ?> onclick="go(4)" <?php  } ?> >
        
                <span class="seat-num" >4</span>
<div class="seat" style="
background-color:black;<?php 



$total=mysqli_num_rows($run_seat);
if ($row_seat['seat_no']=='4' and $row_seat['status']=='tmp' ) { ?>

background-color:green;
   
<?php }  elseif($row_seat['seat_no']=='4' and $row_seat['status']=='app' ){  ?>

background-color:red;
<?php } ?>

 " tabindex="1">

      </div>
  </div>    
        
    </td>
       <td>
      <div class="bus-center" <?php



$sql_seat="SELECT * FROM `seating` where seat_no='5' ";
$run_seat=mysqli_query($con,$sql_seat);
$row_seat=mysqli_fetch_assoc($run_seat);

       if($row_seat['seat_no']=='5' and $row_seat['status']=='app'  or  $row_seat['status']=='tmp' ){}else{
            # code...
          ?> onclick="go(5)" <?php  } ?> >
        
                <span class="seat-num" >5</span>
<div class="seat" style="
background-color:black;<?php 



$total=mysqli_num_rows($run_seat);
if ($row_seat['seat_no']=='5' and $row_seat['status']=='tmp' ) { ?>

background-color:green;
   
<?php }  elseif($row_seat['seat_no']=='5' and $row_seat['status']=='app' ){  ?>

background-color:red;
<?php } ?>

 " tabindex="1">

      </div>
  </div>    
        
    </td>
    



      


    <td>
      <div class="bus-center" <?php



$sql_seat="SELECT * FROM `seating` where seat_no='12' and `date`='$date_ab' ";
$run_seat=mysqli_query($con,$sql_seat);
$row_seat=mysqli_fetch_assoc($run_seat);

       if($row_seat['seat_no']=='12' and $row_seat['status']=='app'  or  $row_seat['status']=='tmp' ){}else{
            # code...
          ?> onclick="go(12)" <?php  } ?> >
        
                <span class="seat-num" >12</span>
<div class="seat" style="
background-color:black;<?php 



$total=mysqli_num_rows($run_seat);
if ($row_seat['seat_no']=='12' and $row_seat['status']=='tmp' ) { ?>

background-color:green;
   
<?php }  elseif($row_seat['seat_no']=='12' and $row_seat['status']=='app' ){  ?>

background-color:red;
<?php } ?>

 " tabindex="1">

      </div>
  </div>    
        
    </td>










    <td>
      <div class="bus-center" <?php



$sql_seat="SELECT * FROM `seating` where seat_no='13' and `date`='$date_ab' ";
$run_seat=mysqli_query($con,$sql_seat);
$row_seat=mysqli_fetch_assoc($run_seat);

       if($row_seat['seat_no']=='13' and $row_seat['status']=='app'  or  $row_seat['status']=='tmp' ){}else{
            # code...
          ?> onclick="go(13)" <?php  } ?> >
        
                <span class="seat-num" >13</span>
<div class="seat" style="
background-color:black;<?php 



$total=mysqli_num_rows($run_seat);
if ($row_seat['seat_no']=='13' and $row_seat['status']=='tmp' ) { ?>

background-color:green;
   
<?php }  elseif($row_seat['seat_no']=='13' and $row_seat['status']=='app' ){  ?>

background-color:red;
<?php } ?>

 " tabindex="1">

      </div>
  </div>    
        
    </td>












    <td>
      <div class="bus-center" <?php



$sql_seat="SELECT * FROM `seating` where seat_no='20' and `date`='$date_ab' ";
$run_seat=mysqli_query($con,$sql_seat);
$row_seat=mysqli_fetch_assoc($run_seat);

       if($row_seat['seat_no']=='20' and $row_seat['status']=='app'  or  $row_seat['status']=='tmp' ){}else{
            # code...
          ?> onclick="go(20)" <?php  } ?> >
        
                <span class="seat-num" >20</span>
<div class="seat" style="
background-color:black;<?php 



$total=mysqli_num_rows($run_seat);
if ($row_seat['seat_no']=='20' and $row_seat['status']=='tmp' ) { ?>

background-color:green;
   
<?php }  elseif($row_seat['seat_no']=='20' and $row_seat['status']=='app' ){  ?>

background-color:red;
<?php } ?>

 " tabindex="1">

      </div>
  </div>    
        
    </td>







    <td>
      <div class="bus-center" <?php



$sql_seat="SELECT * FROM `seating` where seat_no='21' and `date`='$date_ab' ";
$run_seat=mysqli_query($con,$sql_seat);
$row_seat=mysqli_fetch_assoc($run_seat);

       if($row_seat['seat_no']=='21' and $row_seat['status']=='app'  or  $row_seat['status']=='tmp' ){}else{
            # code...
          ?> onclick="go(21)" <?php  } ?> >
        
                <span class="seat-num" >21</span>
<div class="seat" style="
background-color:black;<?php 



$total=mysqli_num_rows($run_seat);
if ($row_seat['seat_no']=='21' and $row_seat['status']=='tmp' ) { ?>

background-color:green;
   
<?php }  elseif($row_seat['seat_no']=='21' and $row_seat['status']=='app' ){  ?>

background-color:red;
<?php } ?>

 " tabindex="1">

      </div>
  </div>    
        
    </td>





    <td>
      <div class="bus-center" <?php



$sql_seat="SELECT * FROM `seating` where seat_no='28' and `date`='$date_ab' ";
$run_seat=mysqli_query($con,$sql_seat);
$row_seat=mysqli_fetch_assoc($run_seat);

       if($row_seat['seat_no']=='28' and $row_seat['status']=='app'  or  $row_seat['status']=='tmp' ){}else{
            # code...
          ?> onclick="go(28)" <?php  } ?> >
        
                <span class="seat-num" >28</span>
<div class="seat" style="
background-color:black;<?php 



$total=mysqli_num_rows($run_seat);
if ($row_seat['seat_no']=='28' and $row_seat['status']=='tmp' ) { ?>

background-color:green;
   
<?php }  elseif($row_seat['seat_no']=='28' and $row_seat['status']=='app' ){  ?>

background-color:red;
<?php } ?>

 " tabindex="1">

      </div>
  </div>    
        
    </td>









    <td>
      <div class="bus-center" <?php



$sql_seat="SELECT * FROM `seating` where seat_no='29' and `date`='$date_ab' ";
$run_seat=mysqli_query($con,$sql_seat);
$row_seat=mysqli_fetch_assoc($run_seat);

       if($row_seat['seat_no']=='29' and $row_seat['status']=='app'  or  $row_seat['status']=='tmp' ){}else{
            # code...
          ?> onclick="go(29)" <?php  } ?> >
        
                <span class="seat-num" >29</span>
<div class="seat" style="
background-color:black;<?php 



$total=mysqli_num_rows($run_seat);
if ($row_seat['seat_no']=='29' and $row_seat['status']=='tmp' ) { ?>

background-color:green;
   
<?php }  elseif($row_seat['seat_no']=='29' and $row_seat['status']=='app' ){  ?>

background-color:red;
<?php } ?>

 " tabindex="1">

      </div>
  </div>    
        
    </td>






  </tr> 

    <tr>





    <td>
      <div class="bus-center" <?php



$sql_seat="SELECT * FROM `seating` where seat_no='3' and `date`='$date_ab' ";
$run_seat=mysqli_query($con,$sql_seat);
$row_seat=mysqli_fetch_assoc($run_seat);

       if($row_seat['seat_no']=='3' and $row_seat['status']=='app'  or  $row_seat['status']=='tmp' ){}else{
            # code...
          ?> onclick="go(3)" <?php  } ?> >
        
                <span class="seat-num" >3</span>
<div class="seat" style="
background-color:black;<?php 



$total=mysqli_num_rows($run_seat);
if ($row_seat['seat_no']=='3' and $row_seat['status']=='tmp' ) { ?>

background-color:green;
   
<?php }  elseif($row_seat['seat_no']=='3' and $row_seat['status']=='app' ){  ?>

background-color:red;
<?php } ?>

 " tabindex="1">

      </div>
  </div>    
        
    </td>








    <td>
      <div class="bus-center" <?php



$sql_seat="SELECT * FROM `seating` where seat_no='6' and `date`='$date_ab' ";
$run_seat=mysqli_query($con,$sql_seat);
$row_seat=mysqli_fetch_assoc($run_seat);

       if($row_seat['seat_no']=='6' and $row_seat['status']=='app'  or  $row_seat['status']=='tmp' ){}else{
            # code...
          ?> onclick="go(6)" <?php  } ?> >
        
                <span class="seat-num" >6</span>
<div class="seat" style="
background-color:black;<?php 



$total=mysqli_num_rows($run_seat);
if ($row_seat['seat_no']=='6' and $row_seat['status']=='tmp' ) { ?>

background-color:green;
   
<?php }  elseif($row_seat['seat_no']=='6' and $row_seat['status']=='app' ){  ?>

background-color:red;
<?php } ?>

 " tabindex="1">

      </div>
  </div>    
        
    </td>






    
    <td>
      <div class="bus-center" <?php



$sql_seat="SELECT * FROM `seating` where seat_no='11' and `date`='$date_ab' ";
$run_seat=mysqli_query($con,$sql_seat);
$row_seat=mysqli_fetch_assoc($run_seat);

       if($row_seat['seat_no']=='11' and $row_seat['status']=='app'  or  $row_seat['status']=='tmp' ){}else{
            # code...
          ?> onclick="go(11)" <?php  } ?> >
        
                <span class="seat-num" >11</span>
<div class="seat" style="
background-color:black;<?php 



$total=mysqli_num_rows($run_seat);
if ($row_seat['seat_no']=='11' and $row_seat['status']=='tmp' ) { ?>

background-color:green;
   
<?php }  elseif($row_seat['seat_no']=='11' and $row_seat['status']=='app' ){  ?>

background-color:red;
<?php } ?>

 " tabindex="1">

      </div>
  </div>    
        
    </td>





    <td>
      <div class="bus-center" <?php



$sql_seat="SELECT * FROM `seating` where seat_no='14' and `date`='$date_ab' ";
$run_seat=mysqli_query($con,$sql_seat);
$row_seat=mysqli_fetch_assoc($run_seat);

       if($row_seat['seat_no']=='14' and $row_seat['status']=='app'  or  $row_seat['status']=='tmp' ){}else{
            # code...
          ?> onclick="go(14)" <?php  } ?> >
        
                <span class="seat-num" >14</span>
<div class="seat" style="
background-color:black;<?php 



$total=mysqli_num_rows($run_seat);
if ($row_seat['seat_no']=='14' and $row_seat['status']=='tmp' ) { ?>

background-color:green;
   
<?php }  elseif($row_seat['seat_no']=='14' and $row_seat['status']=='app' ){  ?>

background-color:red;
<?php } ?>

 " tabindex="1">

      </div>
  </div>    
        
    </td>






    <td>
      <div class="bus-center" <?php



$sql_seat="SELECT * FROM `seating` where seat_no='19' and `date`='$date_ab' ";
$run_seat=mysqli_query($con,$sql_seat);
$row_seat=mysqli_fetch_assoc($run_seat);

       if($row_seat['seat_no']=='19' and $row_seat['status']=='app'  or  $row_seat['status']=='tmp' ){}else{
            # code...
          ?> onclick="go(19)" <?php  } ?> >
        
                <span class="seat-num" >19</span>
<div class="seat" style="
background-color:black;<?php 



$total=mysqli_num_rows($run_seat);
if ($row_seat['seat_no']=='19' and $row_seat['status']=='tmp' ) { ?>

background-color:green;
   
<?php }  elseif($row_seat['seat_no']=='19' and $row_seat['status']=='app' ){  ?>

background-color:red;
<?php } ?>

 " tabindex="1">

      </div>
  </div>    
        
    </td>









    <td>
      <div class="bus-center" <?php



$sql_seat="SELECT * FROM `seating` where seat_no='22' and `date`='$date_ab' ";
$run_seat=mysqli_query($con,$sql_seat);
$row_seat=mysqli_fetch_assoc($run_seat);

       if($row_seat['seat_no']=='22' and $row_seat['status']=='app'  or  $row_seat['status']=='tmp' ){}else{
            # code...
          ?> onclick="go(22)" <?php  } ?> >
        
                <span class="seat-num" >22</span>
<div class="seat" style="
background-color:black;<?php 



$total=mysqli_num_rows($run_seat);
if ($row_seat['seat_no']=='22' and $row_seat['status']=='tmp' ) { ?>

background-color:green;
   
<?php }  elseif($row_seat['seat_no']=='22' and $row_seat['status']=='app' ){  ?>

background-color:red;
<?php } ?>

 " tabindex="1">

      </div>
  </div>    
        
    </td>








    <td>
      <div class="bus-center" <?php



$sql_seat="SELECT * FROM `seating` where seat_no='27' and `date`='$date_ab' ";
$run_seat=mysqli_query($con,$sql_seat);
$row_seat=mysqli_fetch_assoc($run_seat);

       if($row_seat['seat_no']=='27' and $row_seat['status']=='app'  or  $row_seat['status']=='tmp' ){}else{
            # code...
          ?> onclick="go(27)" <?php  } ?> >
        
                <span class="seat-num" >27</span>
<div class="seat" style="
background-color:black;<?php 



$total=mysqli_num_rows($run_seat);
if ($row_seat['seat_no']=='27' and $row_seat['status']=='tmp' ) { ?>

background-color:green;
   
<?php }  elseif($row_seat['seat_no']=='27' and $row_seat['status']=='app' ){  ?>

background-color:red;
<?php } ?>

 " tabindex="1">

      </div>
  </div>    
        
    </td>




    <td>
      <div class="bus-center" <?php



$sql_seat="SELECT * FROM `seating` where seat_no='30' and `date`='$date_ab' ";
$run_seat=mysqli_query($con,$sql_seat);
$row_seat=mysqli_fetch_assoc($run_seat);

       if($row_seat['seat_no']=='30' and $row_seat['status']=='app'  or  $row_seat['status']=='tmp' ){}else{
            # code...
          ?> onclick="go(30)" <?php  } ?> >
        
                <span class="seat-num" >30</span>
<div class="seat" style="
background-color:black;<?php 



$total=mysqli_num_rows($run_seat);
if ($row_seat['seat_no']=='30' and $row_seat['status']=='tmp' ) { ?>

background-color:green;
   
<?php }  elseif($row_seat['seat_no']=='30' and $row_seat['status']=='app' ){  ?>

background-color:red;
<?php } ?>

 " tabindex="1">

      </div>
  </div>    
        
    </td>



    



  </tr>
<tr>
   <td colspan="7">
      <div style="height: 10px;"></div>
    </td>






    <td>
      <div class="bus-center" <?php



$sql_seat="SELECT * FROM `seating` where seat_no='31' and `date`='$date_ab' ";
$run_seat=mysqli_query($con,$sql_seat);
$row_seat=mysqli_fetch_assoc($run_seat);

       if($row_seat['seat_no']=='31' and $row_seat['status']=='app'  or  $row_seat['status']=='tmp' ){}else{
            # code...
          ?> onclick="go(31)" <?php  } ?> >
        
                <span class="seat-num" >31</span>
<div class="seat" style="
background-color:black;<?php 



$total=mysqli_num_rows($run_seat);
if ($row_seat['seat_no']=='31' and $row_seat['status']=='tmp' ) { ?>

background-color:green;
   
<?php }  elseif($row_seat['seat_no']=='31' and $row_seat['status']=='app' ){  ?>

background-color:red;
<?php } ?>

 " tabindex="1">

      </div>
  </div>    
        
    </td>










  </tr>

    <tr>





    <td>
      <div class="bus-center" <?php



$sql_seat="SELECT * FROM `seating` where seat_no='2' and `date`='$date_ab' ";
$run_seat=mysqli_query($con,$sql_seat);
$row_seat=mysqli_fetch_assoc($run_seat);

       if($row_seat['seat_no']=='2' and $row_seat['status']=='app'  or  $row_seat['status']=='tmp' ){}else{
            # code...
          ?> onclick="go(2)" <?php  } ?> >
        
                <span class="seat-num" >2</span>
<div class="seat" style="
background-color:black;<?php 



$total=mysqli_num_rows($run_seat);
if ($row_seat['seat_no']=='2' and $row_seat['status']=='tmp' ) { ?>

background-color:green;
   
<?php }  elseif($row_seat['seat_no']=='2' and $row_seat['status']=='app' ){  ?>

background-color:red;
<?php } ?>

 " tabindex="1">

      </div>
  </div>    
        
    </td>













    <td>
      <div class="bus-center" <?php



$sql_seat="SELECT * FROM `seating` where seat_no='7' and `date`='$date_ab' ";
$run_seat=mysqli_query($con,$sql_seat);
$row_seat=mysqli_fetch_assoc($run_seat);

       if($row_seat['seat_no']=='7' and $row_seat['status']=='app'  or  $row_seat['status']=='tmp' ){}else{
            # code...
          ?> onclick="go(7)" <?php  } ?> >
        
                <span class="seat-num" >7</span>
<div class="seat" style="
background-color:black;<?php 



$total=mysqli_num_rows($run_seat);
if ($row_seat['seat_no']=='7' and $row_seat['status']=='tmp' ) { ?>

background-color:green;
   
<?php }  elseif($row_seat['seat_no']=='7' and $row_seat['status']=='app' ){  ?>

background-color:red;
<?php } ?>

 " tabindex="1">

      </div>
  </div>    
        
    </td>




    
    <td>
      <div class="bus-center" <?php



$sql_seat="SELECT * FROM `seating` where seat_no='10' and `date`='$date_ab' ";
$run_seat=mysqli_query($con,$sql_seat);
$row_seat=mysqli_fetch_assoc($run_seat);

       if($row_seat['seat_no']=='10' and $row_seat['status']=='app'  or  $row_seat['status']=='tmp' ){}else{
            # code...
          ?> onclick="go(10)" <?php  } ?> >
        
                <span class="seat-num" >10</span>
<div class="seat" style="
background-color:black;<?php 



$total=mysqli_num_rows($run_seat);
if ($row_seat['seat_no']=='10' and $row_seat['status']=='tmp' ) { ?>

background-color:green;
   
<?php }  elseif($row_seat['seat_no']=='10' and $row_seat['status']=='app' ){  ?>

background-color:red;
<?php } ?>

 " tabindex="1">

      </div>
  </div>    
        
    </td>





    <td>
      <div class="bus-center" <?php



$sql_seat="SELECT * FROM `seating` where seat_no='15' and `date`='$date_ab' ";
$run_seat=mysqli_query($con,$sql_seat);
$row_seat=mysqli_fetch_assoc($run_seat);

       if($row_seat['seat_no']=='15' and $row_seat['status']=='app'  or  $row_seat['status']=='tmp' ){}else{
            # code...
          ?> onclick="go(15)" <?php  } ?> >
        
                <span class="seat-num" >15</span>
<div class="seat" style="
background-color:black;<?php 



$total=mysqli_num_rows($run_seat);
if ($row_seat['seat_no']=='15' and $row_seat['status']=='tmp' ) { ?>

background-color:green;
   
<?php }  elseif($row_seat['seat_no']=='15' and $row_seat['status']=='app' ){  ?>

background-color:red;
<?php } ?>

 " tabindex="1">

      </div>
  </div>    
        
    </td>





    <td>
      <div class="bus-center" <?php



$sql_seat="SELECT * FROM `seating` where seat_no='18' and `date`='$date_ab' ";
$run_seat=mysqli_query($con,$sql_seat);
$row_seat=mysqli_fetch_assoc($run_seat);

       if($row_seat['seat_no']=='18' and $row_seat['status']=='app'  or  $row_seat['status']=='tmp' ){}else{
            # code...
          ?> onclick="go(18)" <?php  } ?> >
        
                <span class="seat-num" >18</span>
<div class="seat" style="
background-color:black;<?php 



$total=mysqli_num_rows($run_seat);
if ($row_seat['seat_no']=='18' and $row_seat['status']=='tmp' ) { ?>

background-color:green;
   
<?php }  elseif($row_seat['seat_no']=='18' and $row_seat['status']=='app' ){  ?>

background-color:red;
<?php } ?>

 " tabindex="1">

      </div>
  </div>    
        
    </td>



    <td>
      <div class="bus-center" <?php



$sql_seat="SELECT * FROM `seating` where seat_no='23' and `date`='$date_ab' ";
$run_seat=mysqli_query($con,$sql_seat);
$row_seat=mysqli_fetch_assoc($run_seat);

       if($row_seat['seat_no']=='23' and $row_seat['status']=='app'  or  $row_seat['status']=='tmp' ){}else{
            # code...
          ?> onclick="go(23)" <?php  } ?> >
        
                <span class="seat-num" >23</span>
<div class="seat" style="
background-color:black;<?php 



$total=mysqli_num_rows($run_seat);
if ($row_seat['seat_no']=='23' and $row_seat['status']=='tmp' ) { ?>

background-color:green;
   
<?php }  elseif($row_seat['seat_no']=='23' and $row_seat['status']=='app' ){  ?>

background-color:red;
<?php } ?>

 " tabindex="1">

      </div>
  </div>    
        
    </td>





    <td>
      <div class="bus-center" <?php



$sql_seat="SELECT * FROM `seating` where seat_no='26' and `date`='$date_ab' ";
$run_seat=mysqli_query($con,$sql_seat);
$row_seat=mysqli_fetch_assoc($run_seat);

       if($row_seat['seat_no']=='26' and $row_seat['status']=='app'  or  $row_seat['status']=='tmp' ){}else{
            # code...
          ?> onclick="go(26)" <?php  } ?> >
        
                <span class="seat-num" >26</span>
<div class="seat" style="
background-color:black;<?php 



$total=mysqli_num_rows($run_seat);
if ($row_seat['seat_no']=='26' and $row_seat['status']=='tmp' ) { ?>

background-color:green;
   
<?php }  elseif($row_seat['seat_no']=='26' and $row_seat['status']=='app' ){  ?>

background-color:red;
<?php } ?>

 " tabindex="1">

      </div>
  </div>    
        
    </td>





    <td>
      <div class="bus-center" <?php



$sql_seat="SELECT * FROM `seating` where seat_no='32' and `date`='$date_ab' ";
$run_seat=mysqli_query($con,$sql_seat);
$row_seat=mysqli_fetch_assoc($run_seat);

       if($row_seat['seat_no']=='32' and $row_seat['status']=='app'  or  $row_seat['status']=='tmp' ){}else{
            # code...
          ?> onclick="go(32)" <?php  } ?> >
        
                <span class="seat-num" >32</span>
<div class="seat" style="
background-color:black;<?php 



$total=mysqli_num_rows($run_seat);
if ($row_seat['seat_no']=='32' and $row_seat['status']=='tmp' ) { ?>

background-color:green;
   
<?php }  elseif($row_seat['seat_no']=='32' and $row_seat['status']=='app' ){  ?>

background-color:red;
<?php } ?>

 " tabindex="1">

      </div>
  </div>    
        
    </td>
   
   




  </tr>
  <tr>

    
    <td>
      <div class="bus-center" <?php



$sql_seat="SELECT * FROM `seating` where seat_no='1' and `date`='$date_ab' ";
$run_seat=mysqli_query($con,$sql_seat);
$row_seat=mysqli_fetch_assoc($run_seat);

       if($row_seat['seat_no']=='1' and $row_seat['status']=='app'  or  $row_seat['status']=='tmp' ){}else{
            # code...
          ?> onclick="go(1)" <?php  } ?> >
        
                <span class="seat-num" >1</span>
<div class="seat" style="
background-color:black;<?php 



$total=mysqli_num_rows($run_seat);
if ($row_seat['seat_no']=='1' and $row_seat['status']=='tmp' ) { ?>

background-color:green;
   
<?php }  elseif($row_seat['seat_no']=='1' and $row_seat['status']=='app' ){  ?>

background-color:red;
<?php } ?>

 " tabindex="1">

      </div>
  </div>    
        
    </td>




    <td>
      <div class="bus-center" <?php



$sql_seat="SELECT * FROM `seating` where seat_no='8' and `date`='$date_ab' ";
$run_seat=mysqli_query($con,$sql_seat);
$row_seat=mysqli_fetch_assoc($run_seat);

       if($row_seat['seat_no']=='8' and $row_seat['status']=='app'  or  $row_seat['status']=='tmp' ){}else{
            # code...
          ?> onclick="go(8)" <?php  } ?> >
        
                <span class="seat-num" >8</span>
<div class="seat" style="
background-color:black;<?php 



$total=mysqli_num_rows($run_seat);
if ($row_seat['seat_no']=='8' and $row_seat['status']=='tmp' ) { ?>

background-color:green;
   
<?php }  elseif($row_seat['seat_no']=='8' and $row_seat['status']=='app' ){  ?>

background-color:red;
<?php } ?>

 " tabindex="1">

      </div>
  </div>    
        
    </td>



    
    <td>
      <div class="bus-center" <?php



$sql_seat="SELECT * FROM `seating` where seat_no='9' and `date`='$date_ab' ";
$run_seat=mysqli_query($con,$sql_seat);
$row_seat=mysqli_fetch_assoc($run_seat);

       if($row_seat['seat_no']=='9' and $row_seat['status']=='app'  or  $row_seat['status']=='tmp' ){}else{
            # code...
          ?> onclick="go(9)" <?php  } ?> >
        
                <span class="seat-num" >9</span>
<div class="seat" style="
background-color:black;<?php 



$total=mysqli_num_rows($run_seat);
if ($row_seat['seat_no']=='9' and $row_seat['status']=='tmp' ) { ?>

background-color:green;
   
<?php }  elseif($row_seat['seat_no']=='9' and $row_seat['status']=='app' ){  ?>

background-color:red;
<?php } ?>

 " tabindex="1">

      </div>
  </div>    
        
    </td>




    
    <td>
      <div class="bus-center" <?php



$sql_seat="SELECT * FROM `seating` where seat_no='16' and `date`='$date_ab' ";
$run_seat=mysqli_query($con,$sql_seat);
$row_seat=mysqli_fetch_assoc($run_seat);

       if($row_seat['seat_no']=='16' and $row_seat['status']=='app'  or  $row_seat['status']=='tmp' ){}else{
            # code...
          ?> onclick="go(16)" <?php  } ?> >
        
                <span class="seat-num" >16</span>
<div class="seat" style="
background-color:black;<?php 



$total=mysqli_num_rows($run_seat);
if ($row_seat['seat_no']=='16' and $row_seat['status']=='tmp' ) { ?>

background-color:green;
   
<?php }  elseif($row_seat['seat_no']=='16' and $row_seat['status']=='app' ){  ?>

background-color:red;
<?php } ?>

 " tabindex="1">

      </div>
  </div>    
        
    </td>



    
    <td>
      <div class="bus-center" <?php



$sql_seat="SELECT * FROM `seating` where seat_no='17' and `date`='$date_ab' ";
$run_seat=mysqli_query($con,$sql_seat);
$row_seat=mysqli_fetch_assoc($run_seat);

       if($row_seat['seat_no']=='17' and $row_seat['status']=='app'  or  $row_seat['status']=='tmp' ){}else{
            # code...
          ?> onclick="go(17)" <?php  } ?> >
        
                <span class="seat-num" >17</span>
<div class="seat" style="
background-color:black;<?php 



$total=mysqli_num_rows($run_seat);
if ($row_seat['seat_no']=='17' and $row_seat['status']=='tmp' ) { ?>

background-color:green;
   
<?php }  elseif($row_seat['seat_no']=='17' and $row_seat['status']=='app' ){  ?>

background-color:red;
<?php } ?>

 " tabindex="1">

      </div>
  </div>    
        
    </td>



    <td>
      <div class="bus-center" <?php



$sql_seat="SELECT * FROM `seating` where seat_no='24' and `date`='$date_ab' ";
$run_seat=mysqli_query($con,$sql_seat);
$row_seat=mysqli_fetch_assoc($run_seat);

       if($row_seat['seat_no']=='24' and $row_seat['status']=='app'  or  $row_seat['status']=='tmp' ){}else{
            # code...
          ?> onclick="go(24)" <?php  } ?> >
        
                <span class="seat-num" >24</span>
<div class="seat" style="
background-color:black;<?php 



$total=mysqli_num_rows($run_seat);
if ($row_seat['seat_no']=='24' and $row_seat['status']=='tmp' ) { ?>

background-color:green;
   
<?php }  elseif($row_seat['seat_no']=='24' and $row_seat['status']=='app' ){  ?>

background-color:red;
<?php } ?>

 " tabindex="1">

      </div>
  </div>    
        
    </td>





    <td>
      <div class="bus-center" <?php



$sql_seat="SELECT * FROM `seating` where seat_no='25' and `date`='$date_ab' ";
$run_seat=mysqli_query($con,$sql_seat);
$row_seat=mysqli_fetch_assoc($run_seat);

       if($row_seat['seat_no']=='25' and $row_seat['status']=='app'  or  $row_seat['status']=='tmp' ){}else{
            # code...
          ?> onclick="go(25)" <?php  } ?> >
        
                <span class="seat-num" >25</span>
<div class="seat" style="
background-color:black;<?php 



$total=mysqli_num_rows($run_seat);
if ($row_seat['seat_no']=='25' and $row_seat['status']=='tmp' ) { ?>

background-color:green;
   
<?php }  elseif($row_seat['seat_no']=='25' and $row_seat['status']=='app' ){  ?>

background-color:red;
<?php } ?>

 " tabindex="1">

      </div>
  </div>    
        
    </td>



    <td>
      <div class="bus-center" <?php



$sql_seat="SELECT * FROM `seating` where seat_no='33' and `date`='$date_ab' ";
$run_seat=mysqli_query($con,$sql_seat);
$row_seat=mysqli_fetch_assoc($run_seat);

       if($row_seat['seat_no']=='33' and $row_seat['status']=='app'  or  $row_seat['status']=='tmp' ){}else{
            # code...
          ?> onclick="go(33)" <?php  } ?> >
        
                <span class="seat-num" >33</span>
<div class="seat" style="
background-color:black;<?php 



$total=mysqli_num_rows($run_seat);
if ($row_seat['seat_no']=='33' and $row_seat['status']=='tmp' ) { ?>

background-color:green;
   
<?php }  elseif($row_seat['seat_no']=='33' and $row_seat['status']=='app' ){  ?>

background-color:red;
<?php } ?>

 " tabindex="1">

      </div>
  </div>    
        
    </td>

   



  </tr>
</table>
</div>
</div></br>
<script type="">
    
    function go(val){
window.location.href='seating_manage.php?seat='+val


    }
</script>
<div style="position:relative;left: 120px;top: 50px;">


<span class="seat-num"></span>
<img src="assets/images/sit.png" class="seat" style="height:30px; width:30px;background-color: black">
<span class="guid">Available</span>

<span class="seat-num"></span>
<img src="assets/images/sit.png" class="seat" style="height:30px; width:30px; background-color:red;">
<span class="guid">Occupied</span>



<span class="seat-num"></span>
<img src="assets/images/sit.png" class="seat" style="height:30px; width:30px;background-color:green;">
<span class="guid">Selected</span>

<br><br>



                        <div class="col-12" style="display:flex;justify-content: center;align-items: center;">
                            <button type="submit" class="btn btn-effect btn-book" onclick="window.location.href='traveller-details.php';" style="position:relative;left: -100px;top: 30px;">Continue</button>
                    </div>




<br>
<br>
<br>




</div>



<div class="col-12 col-md-3" data-aos="fade-down" data-aos-delay="300" style="position: relative;top: -400px;left: 600px;">
                          <!--  <div class="fw-bold mb-3">Fare Details</div>
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <div class="theme-box-shadow theme-border-radius bg-light">
                                        <ul class="">-->
                                            <!-- base fare section -->
                                            <li class="border-bottom p-3 font-medium">
                                                <a class="d-flex justify-content-between theme-text-accent-one"
                                                    data-bs-toggle="collapse" href="#baseFare" role="button"
                                                    aria-expanded="false" aria-controls="baseFare">
                                                    <span class="font-medium fw-bold">
                                                        Seat selected</span>
                                                    <span>
                                            
                                            <!-- other charge fare -->
                                            
                                            <!-- hc charge fare -->
                                                   


<?php 

$sql="SELECT * FROM `seating` where status='tmp'";

   $result =mysqli_query($con, $sql);  
      

while ($row=mysqli_fetch_assoc($result))
{


echo '

<li class="border-bottom p-3 font-medium">
                                                <a class="d-flex justify-content-between theme-text-accent-one"
                                                    data-bs-toggle="collapse" href="#otherCharges'.$row['id'].'" role="button"
                                                    aria-expanded="false" aria-controls="otherCharges">
                                                    <span class="font-medium fw-bold">
                                                        Seat  '.$row['seat_no'].'</span>
                                                    <span>
                                                        <i class="bi bi-plus-circle-fill theme-text-accent-two"></i>
                                                    </span>
                                                </a>
                                                <div class="collapse" id="otherCharges'.$row['id'].'">
                                                    <div class="d-flex justify-content-between pt-3">
                                                        <a href="delete.php?id='.$row['id'].'" class="font-medium">delete</a>
                                                    </div>
                                                </div>
                                            </li>
                                            


';
}

 ?>





                                            <!-- gst charge fare -->
                                           
                                           
                                            <!-- grand total charge fare -->
                                           
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        
                        </div>
                    </div>


                                       <!-- <span class="fw-bold">
                                            <span class="text-uppercase">Return - </span>
                                            <span>Kochi To New Delhi</span>
                                        </span>
                                    </div>
                                    <div class="col-4 text-end">
                                        <span class="font-small">Fare Rules</span>
                                        <i class="bi bi-info-circle-fill pl-1"></i>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="px-3">
                                            <ul class="row py-3">
                                                <li class="col-12 pb-3">
                                                    <div class="float-start">
                                                        <img src="assets/images/icons/D-goair.jpg" alt="goair">
                                                    </div>
                                                    <div class="float-start ms-2">
                                                        <div class="font-medium">Spicejet</div>
                                                        <div class="font-small">SG-191</div>
                                                    </div>
                                                    <div
                                                        class="float-start rounded theme-bg-secondary theme-text-white font-medium px-2 ms-5">
                                                        Class - SS</div>
                                                    <div class="font-medium float-start mx-5">Economy</div>
                                                    <div class="font-medium float-start mx-5">Refundable</div>

                                                </li>
                                                <li class="col-12 col-md-6 col-lg-3 pb-3">
                                                    <div class="font-medium fw-bold text-uppercase">KOCHI
                                                    </div>
                                                    <div class="font-medium fw-bold">14:05 | <span
                                                            class="fw-normal">Sat,
                                                            Mar 30</span></div>
                                                    <div class="font-small">Indira Gandhi, T - 1D</div>
                                                </li>
                                                <li class="col-12 col-md-6 col-lg-3 pb-3">
                                                    <div class="float-start"><i class="bi bi-clock pe-2 fs-6"></i></div>
                                                    <div class="float-start"> <span class="font-medium d-block">03h
                                                            15m</span>
                                                        <span class="font-small d-block">Non Stop</span> <span
                                                            class="font-small d-block">Equipment:737</span>
                                                    </div>
                                                </li>
                                                <li class="col-12 col-md-6 col-lg-3 pb-3">
                                                    <div class="font-medium fw-bold text-uppercase">New Delhi</div>
                                                    <div class="font-medium fw-bold">15:30 | <span
                                                            class="fw-normal">Sat,
                                                            Mar 30</span></div>
                                                    <div class="font-small">Cochin, T - 2</div>
                                                </li>
                                                <li class="col-12 col-md-6 col-lg-3 pb-3"> <span
                                                        class="font-small text-uppercase fw-bold"> <i
                                                            class="bi bi-briefcase me-2 fs-6"></i> Baggage </span> <span
                                                        class="font-small d-block">CHECK-IN : 15 Kgs</span><span
                                                        class="font-small d-block">CABIN : 7 Kgs</span> </li>
                                                <li class="col-12 mb-3 text-center">
                                                    <div
                                                        class="border d-inline-block theme-border-radius font-small p-2">
                                                        Change planes at Mumbai, Connecting Time: 2h 50m Connecting
                                                        flight may depart from a different terminal</div>
                                                </li>
                                                <li class="col-12 pb-3">
                                                    <div class="float-start">
                                                        <img src="assets/images/icons/D-goair.jpg" alt="goair">
                                                    </div>
                                                    <div class="float-start ms-2">
                                                        <div class="font-medium">Spicejet</div>
                                                        <div class="font-small">SG-191</div>
                                                    </div>
                                                    <div
                                                        class="float-start rounded theme-bg-secondary theme-text-white font-medium px-2 ms-5">
                                                        Class - SS</div>
                                                    <div class="font-medium float-start mx-5">Economy</div>
                                                    <div class="font-medium float-start mx-5">Refundable</div>

                                                </li>
                                                <li class="col-12 col-md-6 col-lg-3 pb-3">
                                                    <div class="font-medium fw-bold text-uppercase">KOCHI
                                                    </div>
                                                    <div class="font-medium fw-bold">14:05 | <span
                                                            class="fw-normal">Sat,
                                                            Mar 30</span></div>
                                                    <div class="font-small">Indira Gandhi, T - 1D</div>
                                                </li>
                                                <li class="col-12 col-md-6 col-lg-3 pb-3">
                                                    <div class="float-start"><i class="bi bi-clock pe-2 fs-6"></i></div>
                                                    <div class="float-start"> <span class="font-medium d-block">03h
                                                            15m</span>
                                                        <span class="font-small d-block">Non Stop</span> <span
                                                            class="font-small d-block">Equipment:737</span>
                                                    </div>
                                                </li>
                                                <li class="col-12 col-md-6 col-lg-3 pb-3">
                                                    <div class="font-medium fw-bold text-uppercase">New Delhi</div>
                                                    <div class="font-medium fw-bold">15:30 | <span
                                                            class="fw-normal">Sat,
                                                            Mar 30</span></div>
                                                    <div class="font-small">Cochin, T - 2</div>
                                                </li>
                                                <li class="col-12 col-md-6 col-lg-3 pb-3"> <span
                                                        class="font-small text-uppercase fw-bold"> <i
                                                            class="bi bi-briefcase me-2 fs-6"></i> Baggage </span> <span
                                                        class="font-small d-block">CHECK-IN : 15 Kgs</span><span
                                                        class="font-small d-block">CABIN : 7 Kgs</span> </li>
                                            </ul>
                                        </div>-->
                                    </div>
                                </div>
                            </div>
                            <!-- travel insurance section -->
                           <!-- <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="fw-bold">Add-ons</div>
                            </div>
                            <div class="theme-box-shadow theme-border-radius bg-light mb-3 p-3">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="flex-shrink-0">
                                        <img src="assets/images/travel-secure-icon.png" alt="Travel Secure">
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <span class="fw-bold">Secure your trip</span>
                                        <p class="font-small mb-0">See all the benefits you get
                                            for
                                            just $ 159 (18% GST
                                            included)
                                        </p>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="d-flex flex-column">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="flexRadioDefault"
                                                id="flexRadioDefault1">
                                            <label class="form-check-label font-medium" for="flexRadioDefault1">
                                                Yes, secure my trip, I agree to the <a href="#">Terms & Conditions</a> &
                                                <a href="#">Good Health</a>
                                                terms, and confirm all passengers are
                                                between 2 to 70 years of age

                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="flexRadioDefault"
                                                id="flexRadioDefault2" checked>
                                            <label class="form-check-label font-medium" for="flexRadioDefault2">
                                                No, I do not wish to secure my trip
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="theme-box-shadow theme-border-radius bg-light p-3 font-small">
                                        Cancellation &amp;
                                        Date change
                                        charges <a href="#" class="">More</a></div>
                                </div>
                            </div>
                        </div>
                    </div>-->
                   <!-- button section 
                    <div class="row">
                        <div class="col-12">
                            <button type="submit" class="btn btn-effect btn-book"
                                onclick="window.location.href='traveller-details.php';">Continue</button>
                        </div>
                    </div>
                </div>
            </div>


        </div>-->
        
        <!-- page footer section -->
        <?php

include("code_part/footer.php");
        ?>

    </div>


    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <!--This page JavaScript -->
    <script src="assets/js/owl.carousel.min.js"></script>
    <!--Data Calendar js -->
    <script src="assets/js/jquery-ui.js"></script>
    <!--Traveler counter js -->
    <script src="assets/js/counter.js"></script>
    <script src="assets/js/main.js"></script>
    <!-- animation aos library -->
    <script src="assets/js/aos.js"></script>
</body>


<!-- Mirrored from designmilitary.com/preview/html-websites/flight-world/review-booking.php by HTTrack Website Copier/3.x [XR&CO'2017], Tue, 01 Aug 2023 09:48:09 GMT -->
</html>