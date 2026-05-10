<!doctype html>
<html lang="en">


<!-- Mirrored from designmilitary.com/preview/html-websites/flight-world/deals-offers.html by HTTrack Website Copier/3.x [XR&CO'2017], Tue, 01 Aug 2023 09:47:19 GMT -->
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
    <title>FlightWorld - Deals and Offers</title>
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
                            id="offcanvasWithBackdrop">
                            <div class="p-0">
                                <span class="p-0" id="offcanvasLabel"></span>
                                <button type="button" class="btn-close custom-btn-close theme-text-white"
                                    data-bs-dismiss="offcanvas" aria-label="Close">
                                    <i class="bi bi bi-x-lg"></i>
                                </button>
                            </div>
                            <!-- left side menu section -->
                            <?php
                                include("code_part/navbar.php")
                            ?>
                           </div>
                    </div>
                    <nav class="navbar navbar-expand-md navbar-light py-0 px-0">
                        <a class="navbar-brand ms-5" href="index.html"><img src="assets/images/logo.png"
                                alt="Brand Logo" title="Brand Logo" class="img-fluid"></a>
                        <button class="navbar-toggler px-1 btn rounded-0" type="button" data-bs-toggle="collapse"
                            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                            aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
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
                        </div>
                    </nav>
                </div>
            </header>
            <!-- review booking flight-->
            <div class="flight-search">
                <div class="container">
                    <div class="row">
                        <div class="col-12 col-md-12">
                            <span class="fw-bold theme-text-white">Deals & Offers</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- body section -->
        <div class="inner-banner deals-page-bg"></div>
        <div class="content-section">
            <!-- Deals & Offers page -->
            <section class="theme-bg-white py-5">
                <div class="container">
                    <div class="row">
                        <div class="col-12 text-center">
                            <h2 class="fs-2 mb-5">Flight World Offers, Coupons and Daily Deals
                            </h2>
                        </div>
                        <div class="col-12">
                            <div class=" d-flex justify-content-center">
                                <ul class="nav nav-pills mb-3 deals-tab" id="pills-tab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="domestic-tab" data-bs-toggle="pill"
                                            data-bs-target="#domestic" type="button" role="tab" aria-controls="domestic"
                                            aria-selected="true">Domestic Flights</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="international-tab" data-bs-toggle="pill"
                                            data-bs-target="#international" type="button" role="tab"
                                            aria-controls="international" aria-selected="false">International
                                            Flights</button>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-12 mt-5">
                            <div class="tab-content offers-content" id="pills-tabContent">
                                <div class="tab-pane fade show active" id="domestic" role="tabpanel"
                                    aria-labelledby="domestic-tab">
                                    <!-- Domestic flight offers -->
                                    <div class="row">
                                        <div class="col-12 col-md-6 col-lg-4 mb-3">
                                            <div class="d-flex flex-column theme-box-shadow theme-border-radius">
                                                <div class="wrap-img theme-border-radius-top img-effect">
                                                    <img src="assets/images/promotional/deals-offers01.jpg"
                                                        class="img-fluid" alt="deals-offers01">
                                                </div>
                                                <div class="d-flex flex-column p-3">
                                                    <span>Pay with UPI</span>
                                                    <span class="font-medium theme-text-accent-one">Coupon Code :
                                                        YTUPI</span>
                                                </div>
                                                <div class="d-flex justify-content-between p-3">
                                                    <span class="font-medium theme-text-accent-two">Validity:
                                                        <span>Jul 31, 2022</span></span>
                                                    <a href="#" class="font-medium">View Details</a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- repetable -->
                                        <div class="col-12 col-md-6 col-lg-4 mb-3">
                                            <div class="d-flex flex-column theme-box-shadow theme-border-radius">
                                                <div class="wrap-img theme-border-radius-top img-effect">
                                                    <img src="assets/images/promotional/deals-offers02.jpg"
                                                        class="img-fluid" alt="deals-offers01">
                                                </div>
                                                <div class="d-flex flex-column p-3">
                                                    <span>Flight World Exclusive Offer! </span>
                                                    <span class="font-medium theme-text-accent-one">Coupon Code :
                                                        FLYMONSOON</span>
                                                </div>
                                                <div class="d-flex justify-content-between p-3">
                                                    <span class="font-medium theme-text-accent-two">Validity:
                                                        <span>Aug 31, 2022</span></span>
                                                    <a href="#" class="font-medium">View Details</a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- repetable -->
                                        <div class="col-12 col-md-6 col-lg-4 mb-3">
                                            <div class="d-flex flex-column theme-box-shadow theme-border-radius">
                                                <div class="wrap-img theme-border-radius-top img-effect">
                                                    <img src="assets/images/promotional/deals-offers03.jpg"
                                                        class="img-fluid" alt="deals-offers01">
                                                </div>
                                                <div class="d-flex flex-column p-3">
                                                    <span>Amazing discounts</span>
                                                    <span class="font-medium theme-text-accent-one">Coupon Code :
                                                        FREEFLY</span>
                                                </div>
                                                <div class="d-flex justify-content-between p-3">
                                                    <span class="font-medium theme-text-accent-two">Validity:
                                                        <span>Sep 31, 2022</span></span>
                                                    <a href="#" class="font-medium">View Details</a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- repetable -->
                                        <div class="col-12 col-md-6 col-lg-4 mb-3">
                                            <div class="d-flex flex-column theme-box-shadow theme-border-radius">
                                                <div class="wrap-img theme-border-radius-top img-effect">
                                                    <img src="assets/images/promotional/deals-offers04.jpg"
                                                        class="img-fluid" alt="deals-offers01">
                                                </div>
                                                <div class="d-flex flex-column p-3">
                                                    <span>No Cost EMI Available</span>
                                                    <span class="font-medium theme-text-accent-one">Coupon Code :
                                                        YTBOBEMI</span>
                                                </div>
                                                <div class="d-flex justify-content-between p-3">
                                                    <span class="font-medium theme-text-accent-two">Validity:
                                                        <span>Sep 31, 2022</span></span>
                                                    <a href="#" class="font-medium">View Details</a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- repetable -->
                                        <div class="col-12 col-md-6 col-lg-4 mb-3">
                                            <div class="d-flex flex-column theme-box-shadow theme-border-radius">
                                                <div class="wrap-img theme-border-radius-top img-effect">
                                                    <img src="assets/images/promotional/deals-offers05.jpg"
                                                        class="img-fluid" alt="deals-offers01">
                                                </div>
                                                <div class="d-flex flex-column p-3">
                                                    <span>Flat 10% Cashback</span>
                                                    <span class="font-medium theme-text-accent-one">With Airtel Money
                                                        Wallet & Payments Bank</span>
                                                </div>
                                                <div class="d-flex justify-content-between p-3">
                                                    <span class="font-medium theme-text-accent-two">Validity:
                                                        <span>Oct 31, 2022</span></span>
                                                    <a href="#" class="font-medium">View Details</a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- repetable -->
                                        <div class="col-12 col-md-6 col-lg-4 mb-3">
                                            <div class="d-flex flex-column theme-box-shadow theme-border-radius">
                                                <div class="wrap-img theme-border-radius-top img-effect">
                                                    <img src="assets/images/promotional/deals-offers06.jpg"
                                                        class="img-fluid" alt="deals-offers01">
                                                </div>
                                                <div class="d-flex flex-column p-3">
                                                    <span>Up to 800 SuperCash</span>
                                                    <span class="font-medium theme-text-accent-one">On Flights, Hotels &
                                                        Bus</span>
                                                </div>
                                                <div class="d-flex justify-content-between p-3">
                                                    <span class="font-medium theme-text-accent-two">Validity:
                                                        <span>Oct 31, 2022</span></span>
                                                    <a href="#" class="font-medium">View Details</a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- repetable -->
                                        <div class="col-12 col-md-6 col-lg-4 mb-3">
                                            <div class="d-flex flex-column theme-box-shadow theme-border-radius">
                                                <div class="wrap-img theme-border-radius-top img-effect">
                                                    <img src="assets/images/promotional/deals-offers07.jpg"
                                                        class="img-fluid" alt="deals-offers01">
                                                </div>
                                                <div class="d-flex flex-column p-3">
                                                    <span>Cancellation Protection </span>
                                                    <span class="font-medium theme-text-accent-one">On Domestic
                                                        Flights</span>
                                                </div>
                                                <div class="d-flex justify-content-between p-3">
                                                    <span class="font-medium theme-text-accent-two">Validity:
                                                        <span>Oct 31, 2022</span></span>
                                                    <a href="#" class="font-medium">View Details</a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- repetable -->
                                        <div class="col-12 col-md-6 col-lg-4 mb-3">
                                            <div class="d-flex flex-column theme-box-shadow theme-border-radius">
                                                <div class="wrap-img theme-border-radius-top img-effect">
                                                    <img src="assets/images/promotional/deals-offers08.jpg"
                                                        class="img-fluid" alt="deals-offers01">
                                                </div>
                                                <div class="d-flex flex-column p-3">
                                                    <span>Fare Drop Protection</span>
                                                    <span class="font-medium theme-text-accent-one">On International
                                                        Flights</span>
                                                </div>
                                                <div class="d-flex justify-content-between p-3">
                                                    <span class="font-medium theme-text-accent-two">Validity:
                                                        <span>oct 31, 2022</span></span>
                                                    <a href="#" class="font-medium">View Details</a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- repetable -->
                                        <div class="col-12 col-md-6 col-lg-4 mb-3">
                                            <div class="d-flex flex-column theme-box-shadow theme-border-radius">
                                                <div class="wrap-img theme-border-radius-top img-effect">
                                                    <img src="assets/images/promotional/deals-offers09.jpg"
                                                        class="img-fluid" alt="deals-offers01">
                                                </div>
                                                <div class="d-flex flex-column p-3">
                                                    <span>Pay with UPI</span>
                                                    <span class="font-medium theme-text-accent-one">Coupon Code :
                                                        YTUPI</span>
                                                </div>
                                                <div class="d-flex justify-content-between p-3">
                                                    <span class="font-medium theme-text-accent-two">Validity:
                                                        <span>Oct 31, 2022</span></span>
                                                    <a href="#" class="font-medium">View Details</a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- repetable -->
                                        <div class="col-12 col-md-6 col-lg-4 mb-3">
                                            <div class="d-flex flex-column theme-box-shadow theme-border-radius">
                                                <div class="wrap-img theme-border-radius-top img-effect">
                                                    <img src="assets/images/promotional/deals-offers10.jpg"
                                                        class="img-fluid" alt="deals-offers01">
                                                </div>
                                                <div class="d-flex flex-column p-3">
                                                    <span>Hold Seats For FREE</span>
                                                    <span class="font-medium theme-text-accent-one">On international
                                                        flights</span>
                                                </div>
                                                <div class="d-flex justify-content-between p-3">
                                                    <span class="font-medium theme-text-accent-two">Validity:
                                                        <span>Oct 31, 2022</span></span>
                                                    <a href="#" class="font-medium">View Details</a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- repetable -->
                                        <div class="col-12 col-md-6 col-lg-4 mb-3">
                                            <div class="d-flex flex-column theme-box-shadow theme-border-radius">
                                                <div class="wrap-img theme-border-radius-top img-effect">
                                                    <img src="assets/images/promotional/deals-offers11.jpg"
                                                        class="img-fluid" alt="deals-offers01">
                                                </div>
                                                <div class="d-flex flex-column p-3">
                                                    <span>Flight World Exclusive Offer! </span>
                                                    <span class="font-medium theme-text-accent-one">Coupon Code :
                                                        FLYMONSOON</span>
                                                </div>
                                                <div class="d-flex justify-content-between p-3">
                                                    <span class="font-medium theme-text-accent-two">Validity:
                                                        <span>Oct 31, 2022</span></span>
                                                    <a href="#" class="font-medium">View Details</a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- repetable -->
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="international" role="tabpanel"
                                    aria-labelledby="international-tab">
                                    <!-- Domestic flight offers -->
                                    <div class="row">
                                        <div class="col-12 col-md-6 col-lg-4 mb-3">
                                            <div class="d-flex flex-column theme-box-shadow theme-border-radius">
                                                <div class="wrap-img theme-border-radius-top img-effect">
                                                    <img src="assets/images/promotional/deals-offers01.jpg"
                                                        class="img-fluid" alt="deals-offers01">
                                                </div>
                                                <div class="d-flex flex-column p-3">
                                                    <span>Pay with UPI</span>
                                                    <span class="font-medium theme-text-accent-one">Coupon Code :
                                                        YTUPI</span>
                                                </div>
                                                <div class="d-flex justify-content-between p-3">
                                                    <span class="font-medium theme-text-accent-two">Validity:
                                                        <span>Jul 31, 2022</span></span>
                                                    <a href="#" class="font-medium">View Details</a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- repetable -->
                                        <div class="col-12 col-md-6 col-lg-4 mb-3">
                                            <div class="d-flex flex-column theme-box-shadow theme-border-radius">
                                                <div class="wrap-img theme-border-radius-top img-effect">
                                                    <img src="assets/images/promotional/deals-offers02.jpg"
                                                        class="img-fluid" alt="deals-offers01">
                                                </div>
                                                <div class="d-flex flex-column p-3">
                                                    <span>Flight World Exclusive Offer! </span>
                                                    <span class="font-medium theme-text-accent-one">Coupon Code :
                                                        FLYMONSOON</span>
                                                </div>
                                                <div class="d-flex justify-content-between p-3">
                                                    <span class="font-medium theme-text-accent-two">Validity:
                                                        <span>Aug 31, 2022</span></span>
                                                    <a href="#" class="font-medium">View Details</a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- repetable -->
                                        <div class="col-12 col-md-6 col-lg-4 mb-3">
                                            <div class="d-flex flex-column theme-box-shadow theme-border-radius">
                                                <div class="wrap-img theme-border-radius-top img-effect">
                                                    <img src="assets/images/promotional/deals-offers03.jpg"
                                                        class="img-fluid" alt="deals-offers01">
                                                </div>
                                                <div class="d-flex flex-column p-3">
                                                    <span>Amazing discounts</span>
                                                    <span class="font-medium theme-text-accent-one">Coupon Code :
                                                        FREEFLY</span>
                                                </div>
                                                <div class="d-flex justify-content-between p-3">
                                                    <span class="font-medium theme-text-accent-two">Validity:
                                                        <span>Sep 31, 2022</span></span>
                                                    <a href="#" class="font-medium">View Details</a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- repetable -->
                                        <div class="col-12 col-md-6 col-lg-4 mb-3">
                                            <div class="d-flex flex-column theme-box-shadow theme-border-radius">
                                                <div class="wrap-img theme-border-radius-top img-effect">
                                                    <img src="assets/images/promotional/deals-offers04.jpg"
                                                        class="img-fluid" alt="deals-offers01">
                                                </div>
                                                <div class="d-flex flex-column p-3">
                                                    <span>No Cost EMI Available</span>
                                                    <span class="font-medium theme-text-accent-one">Coupon Code :
                                                        YTBOBEMI</span>
                                                </div>
                                                <div class="d-flex justify-content-between p-3">
                                                    <span class="font-medium theme-text-accent-two">Validity:
                                                        <span>Sep 31, 2022</span></span>
                                                    <a href="#" class="font-medium">View Details</a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- repetable -->
                                        <div class="col-12 col-md-6 col-lg-4 mb-3">
                                            <div class="d-flex flex-column theme-box-shadow theme-border-radius">
                                                <div class="wrap-img theme-border-radius-top img-effect">
                                                    <img src="assets/images/promotional/deals-offers05.jpg"
                                                        class="img-fluid" alt="deals-offers01">
                                                </div>
                                                <div class="d-flex flex-column p-3">
                                                    <span>Flat 10% Cashback</span>
                                                    <span class="font-medium theme-text-accent-one">With Airtel Money
                                                        Wallet & Payments Bank</span>
                                                </div>
                                                <div class="d-flex justify-content-between p-3">
                                                    <span class="font-medium theme-text-accent-two">Validity:
                                                        <span>Oct 31, 2022</span></span>
                                                    <a href="#" class="font-medium">View Details</a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- repetable -->
                                        <div class="col-12 col-md-6 col-lg-4 mb-3">
                                            <div class="d-flex flex-column theme-box-shadow theme-border-radius">
                                                <div class="wrap-img theme-border-radius-top img-effect">
                                                    <img src="assets/images/promotional/deals-offers06.jpg"
                                                        class="img-fluid" alt="deals-offers01">
                                                </div>
                                                <div class="d-flex flex-column p-3">
                                                    <span>Up to 800 SuperCash</span>
                                                    <span class="font-medium theme-text-accent-one">On Flights, Hotels &
                                                        Bus</span>
                                                </div>
                                                <div class="d-flex justify-content-between p-3">
                                                    <span class="font-medium theme-text-accent-two">Validity:
                                                        <span>Oct 31, 2022</span></span>
                                                    <a href="#" class="font-medium">View Details</a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- repetable -->
                                        <div class="col-12 col-md-6 col-lg-4 mb-3">
                                            <div class="d-flex flex-column theme-box-shadow theme-border-radius">
                                                <div class="wrap-img theme-border-radius-top img-effect">
                                                    <img src="assets/images/promotional/deals-offers07.jpg"
                                                        class="img-fluid" alt="deals-offers01">
                                                </div>
                                                <div class="d-flex flex-column p-3">
                                                    <span>Cancellation Protection </span>
                                                    <span class="font-medium theme-text-accent-one">On Domestic
                                                        Flights</span>
                                                </div>
                                                <div class="d-flex justify-content-between p-3">
                                                    <span class="font-medium theme-text-accent-two">Validity:
                                                        <span>Oct 31, 2022</span></span>
                                                    <a href="#" class="font-medium">View Details</a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- repetable -->
                                        <div class="col-12 col-md-6 col-lg-4 mb-3">
                                            <div class="d-flex flex-column theme-box-shadow theme-border-radius">
                                                <div class="wrap-img theme-border-radius-top img-effect">
                                                    <img src="assets/images/promotional/deals-offers08.jpg"
                                                        class="img-fluid" alt="deals-offers01">
                                                </div>
                                                <div class="d-flex flex-column p-3">
                                                    <span>Fare Drop Protection</span>
                                                    <span class="font-medium theme-text-accent-one">On International
                                                        Flights</span>
                                                </div>
                                                <div class="d-flex justify-content-between p-3">
                                                    <span class="font-medium theme-text-accent-two">Validity:
                                                        <span>oct 31, 2022</span></span>
                                                    <a href="#" class="font-medium">View Details</a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- repetable -->
                                        <div class="col-12 col-md-6 col-lg-4 mb-3">
                                            <div class="d-flex flex-column theme-box-shadow theme-border-radius">
                                                <div class="wrap-img theme-border-radius-top img-effect">
                                                    <img src="assets/images/promotional/deals-offers09.jpg"
                                                        class="img-fluid" alt="deals-offers01">
                                                </div>
                                                <div class="d-flex flex-column p-3">
                                                    <span>Pay with UPI</span>
                                                    <span class="font-medium theme-text-accent-one">Coupon Code :
                                                        YTUPI</span>
                                                </div>
                                                <div class="d-flex justify-content-between p-3">
                                                    <span class="font-medium theme-text-accent-two">Validity:
                                                        <span>Oct 31, 2022</span></span>
                                                    <a href="#" class="font-medium">View Details</a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- repetable -->
                                        <div class="col-12 col-md-6 col-lg-4 mb-3">
                                            <div class="d-flex flex-column theme-box-shadow theme-border-radius">
                                                <div class="wrap-img theme-border-radius-top img-effect">
                                                    <img src="assets/images/promotional/deals-offers10.jpg"
                                                        class="img-fluid" alt="deals-offers01">
                                                </div>
                                                <div class="d-flex flex-column p-3">
                                                    <span>Hold Seats For FREE</span>
                                                    <span class="font-medium theme-text-accent-one">On international
                                                        flights</span>
                                                </div>
                                                <div class="d-flex justify-content-between p-3">
                                                    <span class="font-medium theme-text-accent-two">Validity:
                                                        <span>Oct 31, 2022</span></span>
                                                    <a href="#" class="font-medium">View Details</a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- repetable -->
                                        <div class="col-12 col-md-6 col-lg-4 mb-3">
                                            <div class="d-flex flex-column theme-box-shadow theme-border-radius">
                                                <div class="wrap-img theme-border-radius-top img-effect">
                                                    <img src="assets/images/promotional/deals-offers11.jpg"
                                                        class="img-fluid" alt="deals-offers01">
                                                </div>
                                                <div class="d-flex flex-column p-3">
                                                    <span>Flight World Exclusive Offer! </span>
                                                    <span class="font-medium theme-text-accent-one">Coupon Code :
                                                        FLYMONSOON</span>
                                                </div>
                                                <div class="d-flex justify-content-between p-3">
                                                    <span class="font-medium theme-text-accent-two">Validity:
                                                        <span>Oct 31, 2022</span></span>
                                                    <a href="#" class="font-medium">View Details</a>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- repetable -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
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


<!-- Mirrored from designmilitary.com/preview/html-websites/flight-world/deals-offers.html by HTTrack Website Copier/3.x [XR&CO'2017], Tue, 01 Aug 2023 09:47:31 GMT -->
</html>