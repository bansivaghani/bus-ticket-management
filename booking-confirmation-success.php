<!doctype html>
<html lang="en">
<?php

include("admin/code_part/connection.php");
$id=$_GET['id'];







$order="SELECT * FROM payment where id=$id";
  $order_id=mysqli_query($con,$order);    


$total=mysqli_num_rows($order_id);

if ($total<=0) {
  # code...

  echo '<script>
  alert("Ticket Ref No is Not Metch ");
window.location.href="index.php";
</script>';
}


  $row=mysqli_fetch_assoc($order_id);

$my_root=explode(" ", $row['location']);

  
 ?>


<!-- Mirrored from designmilitary.com/preview/html-websites/flight-world/booking-confirmation-success.html by HTTrack Website Copier/3.x [XR&CO'2017], Tue, 01 Aug 2023 09:48:34 GMT -->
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
    <title>BusTick - Booking Confirmation - Success</title>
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
                        <a class="navbar-brand ms-5" href=""><img src="assets\images\bus_logo.png" style="height:50px; width: 200px; position: relative; right: 100px; top: -10px;" 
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
                                                        href="signin.html">Login</a></li>
                                                <li class="nav-item"><a class="dropdown-item"
                                                        href="signup.html">Register</a></li>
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
                            <span class="fw-bold theme-text-white">Booking Confirmation</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- body section -->
        <div class="content-section">
            <!-- Booking Confirmation Section -->
            <div class="review-flight py-5">
                <div class="container">
                    <!-- flight confirmation section -->
                    <div class="theme-box-shadow theme-border-radius bg-light mb-5">
                        <div class="row py-4 m-auto">
                            <div class="col-12 col-md-8">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <div class="p-2 border border-success rounded-circle lh-1"><i
                                                class="bi bi-check-lg fs-2 text-success"></i></div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <span class="fs-4 fw-bold">Your Booking is Confirmed!</span>
                                        <p class="mb-0 font-medium">Thank you for booking with Bus World. You
                                            will soon
                                            receive a
                                            confirmation via email.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-4 text-end">
                                <div class="font-medium fw-bold border p-2 d-inline-block theme-border-radius">Booking
                                    ID: <a href="#" class="text-success"><?php echo $_GET['id']; ?></a>
                                </div>
                                <div class="font-medium mt-3"><span class="fw-bold">Booked on:</span> <?php echo $row['paydate']; ?> </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 col-md-9">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <span class="fw-bold">Booking Details</span>
                            </div>
                            <!-- flight details section -->
                            <div class="theme-box-shadow theme-border-radius bg-light mb-3 px-3">
                                <div class="row g-0">
                                    <!-- repetable element -->
                                  











                                    <div class="col-sm-12 border-bottom">
                                        <div class="row" style="position: relative;left: 70px;">
                                            <i class="bi bi-geo-alt-fill position-absolute h2 icon-pos" style="position:absolute;right: 40px;top: 20px;"></i>
                                            <div class="col-6 col-md-3 col-lg-3 py-3">Origin
                                                <div class="fw-bold text-uppercase">
                                                </div>

                                                <div class="fw-bold"><?php echo $my_root[0]; ?></div>
                                            </div>

                                            <i class="bi bi-geo-alt-fill position-absolute h2 icon-pos" style="position:absolute;left:200px;top: 20px;"></i>
                                            
                                            <div class="col-6 col-md-3 col-lg-3 py-3">Destination
                                                <div class="fw-bold text-uppercase">
                                                </div>
                                                <div class="fw-bold"><?php echo $my_root[2]; ?></div>
                                            </div>
                                              <i class="bi bi-clock position-absolute h2 icon-pos" style="position:absolute;left:430px;top: 20px;"></i>
                                            <div class="col-6 col-md-6 col-lg-3 py-3">
                                                <div class="float-start">
                                                    <span class="font-medium d-block">Duration</span>
                                                    <span class="fw-bold"><?php echo $row['Duration']; ?></span>
                                                </div>
                                            </div>
                                            <i
                                                        class="bi bi-person-lines-fill position-absolute h2 icon-pos" style="position:absolute;left:670px;top: 20px;"></i>
                                            <div class="col-6 col-md-6 col-lg-3 py-3">Total Person
                                                <div class="fw-bold text-uppercase"></div>
                                                <div class="fw-bold"><?php echo $row['total_person']; ?></div>
                                            </div>
                                        </div>
                                    </div>












                                    <!-- repetable element -->
                                    
                                </div>
                            </div>
                            <!-- traveller details section -->
                            <div class="row">
                                <div class="col-12 col-md-6 mb-3 mb-md-0">
                                    <!-- travel details -->
                                    <div class="theme-box-shadow theme-border-radius bg-light p-3">
                                        <div class="d-flex mb-3">
                                            <span class="fw-bold font-medium"></span>
                                        </div>
                                        <div class="col-12">
                                            
                                            <div class="d-flex justify-content-between">
                                                <span class="font-medium" style="text-align: justify;">
                                                    Thank you! However, it's important to note that I am a computer program and don't have the ability to embark on tours or engage in physical activities. If you're planning a tour or a trip, I wish you a fantastic and enjoyable experience! If you have any specific questions or need information related to your travel plans, feel free to ask. Safe travels!
                                                </span>
                                               
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6 mb-3 mb-md-0">
                                    <!-- contact details -->
                                    <div class="theme-box-shadow theme-border-radius bg-light p-3">
                                        <div class="d-flex mb-3">
                                            <span class="fw-bold font-medium">Contact Details</span>
                                        </div>
                                        <div class="col-12">
                                            <div class="d-flex mb-3">
                                                <span class="font-medium">
                                                    <i class="bi bi-envelope fs-6 me-2"></i><?php echo $row['gmail']; ?>
                                                </span>
                                            </div>
                                            <div class="d-flex mb-3">
                                                <span class="font-medium">
                                                    <i class="bi bi-telephone fs-6 me-2"></i>(+91) <?php echo $row['mobile']; ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <div class="fw-bold mb-3">Fare Details</div>
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <div class="theme-box-shadow theme-border-radius bg-light">
                                        <ul class="">
                                            <!-- base fare section -->
                                                
                                            <!-- airline charge fare -->
                                            
                                            <!-- hc charge fare -->
                                            <li class="border-bottom p-3 font-medium">
                                                <div class="d-flex justify-content-between">
                                                    <span class="font-medium fw-bold text-uppercase">
                                                        Booking Fees</span>
                                                    <span>
                                                        <i class="bi bi-currency-"></i><span
                                                            class="fw-normal"><?php echo $row['amount']-5; ?></span>
                                                    </span>
                                                </div>
                                            </li>
                                            <li class="border-bottom p-3 font-medium">
                                                <div class="d-flex justify-content-between">
                                                    <span class="font-medium fw-bold text-uppercase">
                                                        HC</span>
                                                    <span>
                                                        <i class="bi bi-currency-"></i><span
                                                            class="fw-normal">1.5</span>
                                                    </span>
                                                </div>
                                            </li>
                                            <!-- gst charge fare -->
                                            <li class="border-bottom p-3 font-medium">
                                                <div class="d-flex justify-content-between">
                                                    <span class="font-medium fw-bold text-uppercase">
                                                        GST</span>
                                                    <span>
                                                        <i class="bi bi-currency-"></i><span
                                                            class="fw-normal">3.5</span>
                                                    </span>
                                                </div>
                                            </li>
                                            <!-- grand total charge fare -->
                                            <li class="border-bottom p-3 font-medium">
                                                <div class="d-flex justify-content-between" >
                                                    <span class="fs-6 fw-bold">
                                                        Grand Total</span>
                                                    <span class="fs-6">
                                                        <i class="bi bi-currency-rupees"></i><span
                                                            class="fw-bold"><?php echo $row['amount']; ?></span>
                                                    </span>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="theme-box-shadow theme-border-radius bg-light p-3 font-small">
                                        Cancellation &amp;
                                        Ticket Request <a href="success/index.php?id=<?php echo $id; ?>" onclick="return confirm('Are you sure ?')"  class="">


                                            <button type="submit" class="btn btn-effect btn-book px-3";>
                                        <span class="fw-bold">Request</span>
                    </button></a>
                </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- button section -->
                    <center>
                    <button type="submit" onclick="window.location.href='ticket/index.php?ref_no=<?php echo $id; ?>'" class="btn btn-effect btn-book px-5";>
                                        <span class="fw-bold">Show Ticket</span>
                    </button>  
                   
                   
                    </center>



                    
                </div>
            </div>


        </div>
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


<!-- Mirrored from designmilitary.com/preview/html-websites/flight-world/booking-confirmation-success.html by HTTrack Website Copier/3.x [XR&CO'2017], Tue, 01 Aug 2023 09:48:34 GMT -->
</html>