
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
                            <style type="text/css">
    
    .header .btn-left {
    width: auto;
    height: auto;
    min-height: 50px;
    background-color: #002d5b;
    color: #ffffff;
    background-position: 0 0;
    position: fixed;
    left: 25px;
    top: 0;
    z-index: 10;
}
</style>
                            <!-- left side menu section -->
                            <?php
                            include("code_part/navbar.php")
                            ?>
                        <nav class="navbar navbar-expand-md navbar-light py-0 px-0">
                        <a class="navbar-brand ms-5" href="index.php"><img src="assets\images\bus_logo.png" style="height:50px; width: 200px; position: relative; right: 130px; top: -6px;" 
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
                            <span class="fw-bold theme-text-white">Review your booking</span>
                        </div>
                        <div class="col-12 col-md-6 mb-4 mb-md-0">
                            <ul class="reviewStatus step2">
                                <li><span class="numbering completed">1</span><span
                                        class="reviewText grayText font12 ">Flight Selected</span></li>
                                <li><span class="numbering onpage">2</span><span
                                        class="reviewText grayText font12 active">Review</span></li>
                                <li><span class="numbering ">3</span><span class="reviewText grayText font12 ">Traveller
                                        &amp; Addons</span></li>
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
                        <div class="col-12 mb-3 aos-init aos-animate" data-aos="fade-up" data-aos-delay="300">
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

                       
                        <!-- repetable -->
                        <!-- repetable -->
                        <!-- repetable -->
                    </div>
                </div>
            </div>


        </div>







                     <div class="theme-box-shadow theme-border-radius bg-light mb-3" style="width:967px; height: 500px;">
                                <div class="row border-bottom py-2 m-auto">
                                    <div class="col-8">
                                       <style type="text/css">
  
  td:hover{
  }
  .seat{
     -webkit-mask-box-image: url(assets/images/slepping.png);
width: 50px;
height: 50px;

  }
  .bus-center{

    display: flex;
    justify-content: center;
    align-items: center;

  }
  .seat-num{
    position: absolute;
    font-size: 20px;
  }
  .driver{
    background: ;
    border:1px solid black;
  position: relative;
  top: 20px;
    border-left:  none;
      border-top: none;
        border-bottom: none;

    width: 200px;
    height: 210px;
    margin: 8px;
  }

.main_div{
  display: flex;
  position: relative;
  top: 30px;
  left: 50px;
  border:1px solid black; width:500px;height:250px;

}
.guid{
  position: relative;
  top: 0px;
}

div:focus {
    background-color:green;
</style>

</div>
<div class="main_div">
  <div class="driver">
    <img src="assets\images\st.png" width="40px" height="40px">

  </div>
<div style="position: relative;top: 20px; ">



<table>
  
<tr>

    <td>
      <div class="bus-center">
        
                <span class="seat-num">4</span>
<div class="seat" style="background-color:red;" tabindex="1">

      </div>
        
    </td>
        <td  class="">
        <div class="bus-center">
        
                <span class="seat-num">5</span>
<img src="assets/images/slepping.png" class="seat">

      </div>
    </td>
        <td>
     <div class="bus-center">
        
                <span class="seat-num">12</span>
<img src="assets/images/slepping.png" class="seat">

      </div>
    </td>
     <td>
           <div class="bus-center">
        
                <span class="seat-num">13</span>
<img src="assets/images/slepping.png" class="seat">

      </div>
    </td>
     <td>
<div class="bus-center">
        
                <span class="seat-num">20</span>
<img src="assets/images/slepping.png" class="seat">

      </div>
    </td>
    <td>
<div class="bus-center">
        
                <span class="seat-num">21</span>
<img src="assets/images/slepping.png" class="seat">

      </div>
    </td>
    <td>
<div class="bus-center">
        
                <span class="seat-num">28</span>
<img src="assets/images/slepping.png" class="seat">

      </div>
    </td>
    <td>
<div class="bus-center">
        
                <span class="seat-num">29</span>
<img src="assets/images/slepping.png" class="seat">

      </div>
    </td>
    



  </tr> 

    <tr>

    <td>
<div class="bus-center">
        
                <span class="seat-num">3</span>
<img src="assets/images/slepping.png" class="seat">

      </div>
    </td>
        <td>
<div class="bus-center">
        
                <span class="seat-num">6</span>
<img src="assets/images/slepping.png" class="seat">

      </div>
    </td>
       <td>
<div class="bus-center">
        
                <span class="seat-num">11</span>
<img src="assets/images/slepping.png" class="seat">

      </div>
    </td>
     <td>
<div class="bus-center">
        
                <span class="seat-num">14</span>
<img src="assets/images/slepping.png" class="seat">

      </div>
    </td>
     <td>
<div class="bus-center">
        
                <span class="seat-num">19</span>
<img src="assets/images/slepping.png" class="seat">

      </div>
    </td>
    <td>
<div class="bus-center">
        
                <span class="seat-num">22</span>
<img src="assets/images/slepping.png" class="seat">

      </div>
    </td>
    <td>
<div class="bus-center">
        
                <span class="seat-num">27</span>
<img src="assets/images/slepping.png" class="seat">

      </div>
    </td>
    <td>
<div class="bus-center">
        
                <span class="seat-num">30</span>
<img src="assets/images/slepping.png" class="seat">

      </div>
    </td>

    



  </tr>
<tr>
   <td colspan="7">
      <div style="height: 10px;"></div>
    </td>
     <td>
<div class="bus-center">
        
                <span class="seat-num">31</span>
<img src="assets/images/slepping.png" class="seat">

      </div>
    </td>
  </tr>

    <tr>
    <td>
<div class="bus-center">
        
                <span class="seat-num">2</span>
<img src="assets/images/slepping.png" class="seat">

      </div>
    </td>
        <td>
<div class="bus-center">
        
                <span class="seat-num">7</span>
<img src="assets/images/slepping.png" class="seat">

      </div>
    </td>
        <td>
<div class="bus-center">
        
                <span class="seat-num">10</span>
<img src="assets/images/slepping.png" class="seat">

      </div>
    </td>
     <td>
<div class="bus-center">
        
                <span class="seat-num">15</span>
<img src="assets/images/slepping.png" class="seat">

      </div>
    </td>
    <td>
<div class="bus-center">
        
                <span class="seat-num">18</span>
<img src="assets/images/slepping.png" class="seat">

      </div>
    </td>
    <td>
<div class="bus-center">
        
                <span class="seat-num">23</span>
<img src="assets/images/slepping.png" class="seat">

      </div>
    </td>
     <td>
<div class="bus-center">
        
                <span class="seat-num">26</span>
<img src="assets/images/slepping.png" class="seat">

      </div>
    </td>
     <td>
<div class="bus-center">
        
                <span class="seat-num">32</span>
<img src="assets/images/slepping.png" class="seat">

      </div>
    </td>
   
   




  </tr>


  </tr>
</table>
</div>
</div></br>

<div style="position:relative;left: 120px;top: 50px;">


<span class="seat-num"></span>
<img src="assets/images/slepping.png" class="seat" style="height:30px; width:30px;">
<span class="guid">Available</span>

<span class="seat-num"></span>
<img src="assets/images/slepping.png" class="seat" style="height:30px; width:30px; background-color:red;">
<span class="guid">Occupied</span>



<span class="seat-num"></span>
<img src="assets/images/slepping.png" class="seat" style="height:30px; width:30px;background-color:gray;">
<span class="guid">Selected</span>

<br><br>
                        <div class="col-12" style="display:flex;justify-content: center;align-items: center;">
                            <button type="submit" class="btn btn-effect btn-book" onclick="window.location.href='traveller-details.php';" style="position:relative;left: -100px;top: 30px;">Continue</button>
                    </div>
</div>
<div class="col-12 col-md-3" data-aos="fade-down" data-aos-delay="300" style="position: relative;top: -350px;left: 600px;">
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
                                                        Journey information</span>
                                                    <span>
                                                       <!-- <i class="bi bi-plus-circle-fill theme-text-accent-two"></i>
                                                    </span>
                                                </a>
                                                <div class="collapse" id="baseFare">
                                                    <div class="d-flex justify-content-between pt-3">
                                                        <span class="font-medium">Adult(s)
                                                            (1 X ₹ 11,545)</span>
                                                        <span class="font-medium">
                                                            <i class="bi bi-currency-dollar"></i>
                                                            <span class="fw-normal">11,545</span>
                                                        </span>
                                                    </div>
                                                </div>
                                            </li>-->
                                            <!-- airline charge fare -->
                                            <li class="border-bottom p-3 font-medium">
                                                <a class="d-flex justify-content-between theme-text-accent-one"
                                                    data-bs-toggle="collapse" href="#airlineSurcharge" role="button"
                                                    aria-expanded="false" aria-controls="airlineSurcharge">
                                                    <span class="font-medium fw-bold">
                                                        Route Name</span>
                                                    <span>
                                                        <i class="bi bi-plus-circle-fill theme-text-accent-two"></i>
                                                    </span>
                                                </a>
                                                <div class="collapse" id="airlineSurcharge">
                                                    <div class="d-flex justify-content-between pt-3">
                                                        <span class="font-medium">surat to Ahembadab</span>
                                                        <span class="font-mediu">
                                                            <span class="fw-normal">800</span>
                                                        </span>
                                                    </div>
                                                </div>
                                            </li>
                                            <!-- other charge fare -->
                                            <li class="border-bottom p-3 font-medium">
                                                <a class="d-flex justify-content-between theme-text-accent-one"
                                                    data-bs-toggle="collapse" href="#otherCharges" role="button"
                                                    aria-expanded="false" aria-controls="otherCharges">
                                                    <span class="font-medium fw-bold">
                                                        Date</span>
                                                    <span>
                                                        <i class="bi bi-plus-circle-fill theme-text-accent-two"></i>
                                                    </span>
                                                </a>
                                                <div class="collapse" id="otherCharges">
                                                    <div class="d-flex justify-content-between pt-3">
                                                        <span class="font-medium">30-9-2019</span>
                                                    </div>
                                                </div>
                                            </li>
                                            <!-- hc charge fare -->
                                            <li class="border-bottom p-3 font-medium">
                                                <div class="d-flex justify-content-between">
                                                    <span class="font-medium fw-bold text-uppercase">
                                                        Seat</span>
                                                    <span>
                                                        </i><span
                                                            class="fw-normal">A</span>
                                                    </span>
                                                </div>
                                            </li>
                                            <!-- gst charge fare -->
                                            <li class="border-bottom p-3 font-medium">
                                                <div class="d-flex justify-content-between">
                                                    <span class="font-medium fw-bold text-uppercase">
                                                        Genders</span>
                                                    <span>
                                                        <span
                                                            class="fw-normal">M</span>
                                                    </span>
                                                </div>
                                            </li>
                                             <li class="border-bottom p-3 font-medium">
                                                <div class="d-flex justify-content-between">
                                                    <span class="font-medium fw-bold text-uppercase">
                                                        Pickup Time</span>
                                                    <span>
                                                        <span
                                                            class="fw-normal">6:15 PM</span>
                                                    </span>
                                                </div>
                                            </li>
                                             <li class="border-bottom p-3 font-medium">
                                                <div class="d-flex justify-content-between">
                                                    <span class="font-medium fw-bold text-uppercase">
                                                        Arrival time</span>
                                                    <span>
                                                        <span
                                                            class="fw-normal">1:00AM</span>
                                                    </span>
                                                </div>
                                            </li>
                                           
                                           
                                            <!-- grand total charge fare -->
                                            <li class="border-bottom p-3 font-medium">
                                                <div class="d-flex justify-content-between">
                                                    <span class="fs-6 fw-bold">
                                                        Grand Total</span>
                                                    <span class="fs-6">
                                                    <span
                                                            class="fw-bold">14952</span>
                                                    </span>
                                                </div>
                                            </li>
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
        <footer class="footer" id="footerSec">
            <div class="container" data-aos="fade-up">
                <div class="row">
                   

<!-- 
                    <div class="col-12 col-lg-6 pt-5">
                        <img src="assets\images\logo1.png"
                            title="Brand color white">
                        <p class="text-justify pt-5">Flight World Travel Agent dashboard is a specialized travel service
                            for organizations from flightworld.com</p>
                        <p class="pt-lg-5">Get Latest Deals, Upcoming Flight Offers and Cheap Fare</p>
                        <form class="form">
                            <div class="row">
                                <div class="col-12">
                                    <div class="input-group">
                                        <input type="text" class="form-control py-3 rounded-0" id="inputPassword2"
                                            placeholder="Enter your email address">
                                        <button type="button"
                                            class="btn btn-outline-light rounded-0 custom-btn-subscribe btn-effect">Subscribe</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="col-12 mt-5">
                            <img src="assets/images/tafi.svg" class="img-fluid me-4" alt="tafi" title="tafi">
                            <img src="assets/images/taai.svg" class="img-fluid" alt="taai" title="taai">
                        </div>
                    </div> -->

<div style="position:absolute;left: 60%;top: 10%; width: 50px;">
    

    <img src="assets\images\acbus.png" width="500px">
</div>







                    <div class="col-12 col-lg-6 pt-5">
                        <!--<img src="assets/images/iata.svg" class="img-fluid d-inline-flex" alt="IATA" title="IATA">
                        <p class="fw-bold text-uppercase mb-0 ms-2 d-inline-flex">We are an IATA Certified travel agency
                        </p>-->
                        <div class="row">
                            <div class="col-md-4 mt-5">
                                <p class="text-uppercase fw-bold mb-4">Company</p>
                                <ul class="fl-menu">
                                    <li class="nav-item"><a href="index.php">Home</a></li>
                                    <li class="nav-item"><a href="#about">About</a></li>
                                    <li class="nav-item"><a href="#contact">Contact us</a></li>
                                    <li class="nav-item"><a href="#gallery">Gallery</a></li>
                                      <li class="nav-item"><a href="#news">News</a></li>
                                        <li class="nav-item"><a href="#schedual">Schedual
                                        </a></li>
                                          
                                </ul>
                            </div>
                            <div class="col-md-4 mt-5">
                                <p class="text-uppercase fw-bold">Support</p>
                                <ul class="fl-menu">
                                    <li class="nav-item"><a href="">My Booking</a></li>
                                    <li class="nav-item"><a href="#">modify ticket</a></li>
                                    <li class="nav-item"><a href="#feedback">Feedback</a></li>
                                </ul>
                            </div>
                            <div class="col-md-4 mt-5">
                                <p class="text-uppercase fw-bold">Information</p>
                                <ul class="fl-menu">
                                    <li class="nav-item"><a href="payment.php">Pay For Phone Booking</a></li>
                                    <li class="nav-item"><a href="terms.php">Terms&condition</a></li>
                                    <li class="nav-item"><a href="privacy.php">Privacy Policy</a></li>
                                  
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row g-0 pt-5">
                    <div class="col-12 border-top border-bottom">
                        <div class="row">
                            <div class="col-12 col-lg-4 text-start py-3">
                                <p class="d-inline-flex text-uppercase mb-0">Follow Us</p>
                                <div class="d-inline-flex social">
                                    <a href="#" class="ps-3"><i class="bi bi-facebook"></i></a>
                                    <a href="#" class="ps-3"><i class="bi bi-twitter"></i></a>
                                    <a href="#" class="ps-3"><i class="bi bi-linkedin"></i></a>
                                    <a href="#" class="ps-3"><i class="bi bi-instagram"></i></a>
                                </div>
                            </div>
                            <div class="col-12 col-lg-4 text-lg-center social py-3">
                                <p class="d-inline-flex text-uppercase mb-0">Support Center:</p>
                                <a href="#" class="botom-link">(769) 25698745</a>
                            </div>
                            <div class="col-12 col-lg-4 text-lg-end social py-3">
                                <a href="mailto:support@example.com" class="botom-link">support@example.com</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <p class="text-center py-2 mb-0 font-small">                        </p>
                    </div>
                </div>
            </div>
            
            <p id="back-top" class="back-to-top bg-dark" style="display: block;">
                <a href="#top"><i class="bi bi-chevron-up"></i></a>
            </p>

        </footer>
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