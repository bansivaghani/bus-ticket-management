<!doctype html>

<?php 
session_start();
error_reporting(0);
                    include("admin/code_part/connection.php");

         $sql_1="SELECT * FROM `seating` where status='tmp'";
         $run_seat=mysqli_query($con,$sql_1);    
         $pri=$_SESSION['price'];


$total=mysqli_num_rows($run_seat);



$toal_price=$total*$pri;

if ($toal_price<=0) {

 echo "<script>alert('Please Selecte Propar Root');

window.location.href='shedual.php';
 </script>";

   }


   if ($_SESSION['date_selected']=="") {

 echo "<script>alert('Please Selecte Propar Date');

window.location.href='shedual.php';
 </script>";

       # code...
   }




$order="SELECT * FROM payment ORDER BY id DESC";
  $order_id=mysqli_query($con,$order);    

  $new_id=mysqli_fetch_assoc($order_id);
       $new_ref_id=$new_id['id']+1;
       $_SESSION['order_id']=$new_ref_id;
  //echo "<script>alert('".$new_id['id']."');</script>";
                   
?>
<html lang="en">


<!-- Mirrored from designmilitary.com/preview/html-websites/flight-world/traveller-details.php by HTTrack Website Copier/3.x [XR&CO'2017], Tue, 01 Aug 2023 09:48:10 GMT -->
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
    <title>BusTick - Traveller Details</title>
</head>

<body>
    <!-- preloader area -->
    <div class="preloader">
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
    </div>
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
                        <a class="navbar-brand ms-5" href=""><img src="assets\images\bus_logo.png" style="height:50px; width: 200px; position: relative; right: 90px; top: -6px;" 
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
            
        </div>
        <!-- body section -->
        <div class="content-section">
            <!-- flight result page - oneway start -->
            <div class="review-flight py-3">
                <div class="container">
                    <div class="row">
                        <div class="col-12 col-md-9">
                          
                            <!-- flight details section -->
                            <!-- flight details section -->
                            <!--<div class="theme-box-shadow theme-border-radius bg-light mb-3">
                                <div class="row border-bottom py-2 m-auto">
                                    <div class="col-8">
                                        <div class="fw-bold">Dubai To New Delhi</div>
                                        <div class="font-medium">Departure Sat, 30 Mar - Return Mon, 01 Apr</div>
                                    </div>
                                    <div class="col-4 text-end align-self-center">
                                        <a class="font-small theme-text-accent-one" data-bs-toggle="collapse"
                                            href="#collapseReturn" role="button" aria-expanded="false"
                                            aria-controls="collapseReturn">Flight
                                            Details
                                            <i class="bi bi-chevron-down ps-1"></i></a>
                                    </div>
                                </div>
                                <div class="collapse" id="collapseReturn">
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
                                                        <div class="float-start"><i class="bi bi-clock pe-2 fs-6"></i>
                                                        </div>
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
                                                                class="bi bi-briefcase me-2 fs-6"></i> Baggage </span>
                                                        <span class="font-small d-block">CHECK-IN : 15 Kgs</span><span
                                                            class="font-small d-block">CABIN : 7 Kgs</span>
                                                    </li>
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
                                                        <div class="float-start"><i class="bi bi-clock pe-2 fs-6"></i>
                                                        </div>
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
                                                                class="bi bi-briefcase me-2 fs-6"></i> Baggage </span>
                                                        <span class="font-small d-block">CHECK-IN : 15 Kgs</span><span
                                                            class="font-small d-block">CABIN : 7 Kgs</span>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>-->







                            <!-- travel details section -->
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="fw-bold">Traveller Details</div>
                            </div>
                            <!-- add traveller details -->
                            
                            <!-- contact information details section -->
                            
                            <!-- add contact details -->
                            <div class="theme-box-shadow theme-border-radius bg-light mb-3 p-3 pb-0">
                                <div class="row mb-3">
                                    <div class="col-12">
                                        <span class=" font-medium">Note: All communication related to booking
                                            will be sent to this email address and mobile.</span>
                                    </div>

                                    <form method="post">
                                    <div class="col-12">
                                        <ul class="row pt-3">
                                                                                       <li class="col-12 col-md-4 pb-3">
                                                <label class="font-medium" for="specificSizeInputEmail">Total Person</label>
                                                <input type="text" class="form-control" value="<?php echo($total); ?>" id="specificSizeInputEmail"
                                                    placeholder="<?php echo($total); ?>" name="" readonly >
                                            </li>

                                            <li class="col-12 col-md-4 pb-3">
                                                <label class="font-medium" for="specificSizeInputMobileNo">Mobile
                                                    No</label>
                                                <input type="number" name="mobile" class="form-control" id="specificSizeInputMobileNo"
                                                    placeholder="Mobile No" required>
                                            </li>
                                            <li class="col-12 col-md-4 pb-3">
                                                <label class="font-medium" for="specificSizeInputEmail">Email</label>
                                                <input type="text"  name="email" class="form-control" id="specificSizeInputEmail"
                                                    placeholder="Email" required>
                                            </li>
                                            <li class="col-12 col-md-4 pb-3">
                                                <label class="font-medium" for="specificSizeInputEmail">Price</label>
                                                <input type="text" value="<?php echo($toal_price); ?>" class="form-control" id="specificSizeInputEmail"
                                                    placeholder="price" name="price" readonly>
                                            </li>

                                            <li class="col-12 col-md-4 pb-3">
                                                <label class="font-medium" for="specificSizeInputEmail">Tiket No</label>
                                                <input type="text" class="form-control" value="<?php echo($new_ref_id) ?>" id="specificSizeInputEmail"
                                                    placeholder="price" name="" readonly>
                                            </li>


                                            <li class="col-12 col-md-4 pb-3">
                                                <label class="font-medium" for="specificSizeInputEmail">Tiket Date</label>
                                                <input type="date" name="" class="form-control" value="<?php echo($_SESSION['date_selected']) ?>" id="specificSizeInputEmail"
                                                    placeholder="price" readonly>
                                            </li>
                                        </ul>
                                    </div>


                                    <center> 
                        <button type="submit" name="pay" class="btn btn-effect btn-book px-5"
                                           >Continue</button>
                    </center>
                    <br>
                                    </form>
                                </div>
                            </div>
                           
                    <!-- button section -->
                    
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <?php 


if (isset($_POST['pay'])) {
    # code...
// onclick="window.location.href='payment/payment.php';"


                    $Arrive=$_SESSION['Arrive'];
                    $Duration=$_SESSION['Duration'];
                    $Depart=$_SESSION['Depart'];
                    $root=$_SESSION['myroute'];
extract($_POST);

$sql="INSERT INTO `payment` (`id`, `image`, `gmail`, `location`, `paydate`, `amount`, `mobile`, `total_person`, `status`, `Depart`, `Duration`, `Arrive`) VALUES (NULL, 'im', '$email', '$root', current_timestamp(), '$price', '$mobile', '$total', 'pending', '$Depart', '$Duration', '$Arrive');";


    $run=mysqli_query($con,$sql);
$_SESSION['pay_gmail']=$email;
$_SESSION['amount']=$price;
$_SESSION['mobile']=$mobile;

   
if ($run) {
    # code...

    echo("<script>window.location.href='payment/payment.php';</script>");

}

}

         ?>
        <!-- page footer section -->
      <?php
        include("code_part/footer.php")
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


<!-- Mirrored from designmilitary.com/preview/html-websites/flight-world/traveller-details.php by HTTrack Website Copier/3.x [XR&CO'2017], Tue, 01 Aug 2023 09:48:16 GMT -->
</html>