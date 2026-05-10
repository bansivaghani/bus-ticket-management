<?php
error_reporting(0); 
?>
<!doctype html>
<html lang="en">


<!-- Mirrored from designmilitary.com/preview/html-websites/flight-world/index.html by HTTrack Website Copier/3.x [XR&CO'2017], Tue, 01 Aug 2023 09:45:54 GMT -->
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
    <title>Bus Tick</title>
</head>


<body class="theme-bg-white">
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
    <div class="pagewrap" id="default-page">
        <div class="head-wrapper">
            <!-- page header section -->
            <header class="header" id="home">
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
                            <?php
                            include("code_part/navbar.php"); 
                            ?>
                        </div>
                    </div>
                    <nav class="navbar navbar-expand-md navbar-light py-0 px-0">
                        <a class="navbar-brand ms-5" href="index.php"><img src="assets\images\logo1.png" style="width:250px;position: absolute;left: 570px;top: 50px;" 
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
                                        

                                       <!-- <div class="dropdown-toggle click-dropdown">
                                            <i class="bi bi-currency-exchange">
                                                
                                            </i> currency
                                        </div>


                                        <div class="dropdown-menu">
                                            <ul>
                                                <li class="nav-item"><a class="dropdown-item" href="#">INR</a></li>
                                                <li class="nav-item"><a class="dropdown-item" href="#">USD</a></li>
                                                <li class="nav-item"><a class="dropdown-item" href="#">EUR</a></li>
                                            </ul>
                                        </div>-->
                                    </div>
                                </li>






                                <li class="nav-item">
                                    <div class="dropdown-container pe-md-4">
                                        <!--<div class="dropdown-toggle click-dropdown">
                                            <i class="bi bi-translate"></i> language
                                        </div>
                                        <div class="dropdown-menu">
                                            <ul>
                                                <li class="nav-item"><a class="dropdown-item" href="#">English</a></li>
                                                <li class="nav-item"><a class="dropdown-item" href="#">Rusian</a></li>
                                                <li class="nav-item"><a class="dropdown-item" href="#">French</a></li>
                                            </ul>
                                        </div>-->
                                    </div>
                                </li>
                               <!-- <li class="nav-item">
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
                                </li>-->
                                <li class="nav-item">
                                    <div class="dropdown-container">
                                        <div class="dropdown-toggle click-dropdown">
                                            <i class="bi bi-book-half ps-4 pe-2"></i>Show Ticket
                                        </div>

                                        <div class="dropdown-menu">
                                            <ul>
                                                <!--<li class="nav-item"><a class="dropdown-item"
                                                        href="signin.php">Login</a></li>
                                                <li class="nav-item"><a class="dropdown-item"
                                                        href="signup.php">Register</a></li>
                                                         <li class="nav-item"><a class="dropdown-item"
                                                        href="cancle-ticket.php">Cancle Ticket</a></li>
                                                <li class="nav-item"><a class="dropdown-item"
                                                        href="signup.php">Change Travel date</a></li>
                                                        <li class="nav-item"><a class="dropdown-item"
                                                        href="signup.php">Show ticket</a></li> -->

                                                         <li class="nav-item">
<form  style="padding: 20px;" method="get" action="booking-confirmation-success.php"><!--ticket/index.php-->

                                                            <a class="dropdown-item"
                                                        href="">Enter ticket No</a>
                                                        <div style="display: flex;">
<input type="number" name="id" style="width: 90px;border-radius: 5px">&nbsp;<button type="submit"  value="submit" class="btn btn-search" style="background-color: #002d5b;color: white">
                                                <span class="fw-bold">Search</span>
                                                </div>

                                                </form>
                                            </button>

                                                    </li> 

                                            </ul>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </nav>
                </div>
            </header>
            <!-- Search engine section -->
            <section class="py-5">
                <div class="container">
                    <div class="row">
                        <div class="col-12 mt-5">
                            <h2 class="h4 text-center text-white mb-4">The best bus experience</h2>
                            <h1 class="h1 text-center theme-text-white fw-bold theme-text-shadow mb-4">Find and book
                                best <span class="theme-text-primary" id="changingword">bus</span></h1>
                            <!--<p class="font-small text-white text-center px-5 max-1">Curabitur nunc erat, consequat in
                                erat ut, congue bibendum nulla. Suspendisse id pharetra lacus,
                                et hendrerit mi quis leo elementum.</p>-->
                        </div>
                    </div>
                </div>
            </section>
            <!-- search engine flight-->
            <div class="flight-search" data-aos="fade-up">
                <div class="container">
                    <!-- Nav tabs -->
                    <ul class="nav nav-tabs border-0" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active" id="oneway-tab" data-bs-toggle="tab"
                                data-bs-target="#oneway" type="button" role="tab" aria-controls="oneway"
                                aria-selected="true">
                                <span
                                    class="d-inline-block icon-20 rounded-circle bg-white align-middle me-2"></span>One-way
                            </button>
                        </li>
                        <!--<li class="nav-item">
                            <button class="nav-link" id="return-tab" data-bs-toggle="tab" data-bs-target="#return"
                                type="button" role="tab" aria-controls="return" aria-selected="false">
                                <span
                                    class="d-inline-block icon-20 rounded-circle bg-white align-middle me-2"></span>Return
                            </button>
                        </li>
                     <li class="nav-item">
                            <button class="nav-link" id="multiCity-tab" data-bs-toggle="tab" data-bs-target="#multiCity"
                                type="button" role="tab" aria-controls="multiCity" aria-selected="false">
                                <span
                                    class="d-inline-block icon-20 rounded-circle bg-white align-middle me-2"></span>Multi-city
                            </button>
                        </li>-->
                    </ul>
                    <!-- Tab content -->
                    <div class="tab-content">
                        <!-- oneway search -->
                 <?php 
include("code_part/form.php");

                  ?>
                    
                        <!-- Return search -->
                        <div id="return" class="tab-pane fade">
                            <div class="row">
                                <div class="col-sm-12 col-md-12">
                                    <div class="search-pan row mx-0 theme-border-radius">
                                        <div class="col-12 col-lg-4 col-xl-2 ps-0 mb-2 mb-xl-0 pe-0 pe-lg-2">
                                            <div class="form-group">
                                                <i class="bi bi-geo-alt-fill position-absolute h2 icon-pos"></i>
                                                <input type="text" class="form-control ps-5" id="returnOrigin"
                                                    placeholder="Origin">
                                                <button class="pos-swap"><i
                                                        class="bi bi-arrow-left-right pl-1"></i></button>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-4 col-xl-2 ps-0 mb-2 mb-xl-0 pe-0 pe-lg-2">
                                            <div class="form-group">
                                                <i class="bi bi-geo-alt-fill position-absolute h2 icon-pos"></i>
                                                <input type="text" class="form-control ps-5" id="returnDestination"
                                                    placeholder="Destination">
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-4 col-xl-3 ps-0 mb-2 mb-xl-0 pe-0 pe-lg-0 pe-xl-2">
                                            <div class="form-control form-group d-flex">
                                                <i class="bi bi-calendar3 position-absolute h2 icon-pos"></i>
                                                <span class="dep-date-input">
                                                    <input type="text" class="cal-input" placeholder="Depart Date"
                                                        id="datepicker1">
                                                </span>
                                                <span class="arv-date-input ms-2">
                                                    <input type="text" class="cal-input" placeholder="Return Date"
                                                        id="datepickerNull">
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6 col-xl-3 ps-0 mb-2 mb-lg-0 mb-xl-0 pe-0 pe-lg-2">
                                            <div class="dropdown" id="myDDReturn">
                                                <button class="dropdown-toggle form-control" type="button"
                                                    id="travellerInfoReturn" data-bs-toggle="dropdown"
                                                    aria-expanded="false">
                                                    <i
                                                        class="bi bi-person-lines-fill position-absolute h2 icon-pos"></i>
                                                    <span class="text-truncate">1 Traveller(s), Economy </span>
                                                </button>
                                                <div class="dropdown-menu" aria-labelledby="travellerInfoReturn">
                                                    <ul class="drop-rest">
                                                        <li>
                                                            <div class="d-flex">Select Adults</div>
                                                            <div class="ms-auto input-group plus-minus-input">
                                                                <div class="input-group-button">
                                                                    <button type="button" class="circle"
                                                                        data-quantity="minus" data-field="onewayAdult">
                                                                        <i class="bi bi-dash"></i>
                                                                    </button>
                                                                </div>
                                                                <input class="input-group-field" type="number"
                                                                    name="onewayAdult" value="0">
                                                                <div class="input-group-button">
                                                                    <button type="button" class="circle"
                                                                        data-quantity="plus" data-field="onewayAdult">
                                                                        <i class="bi bi-plus"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="d-flex">Select Child</div>
                                                            <div class="ms-auto input-group plus-minus-input">
                                                                <div class="input-group-button">
                                                                    <button type="button" class="circle"
                                                                        data-quantity="minus" data-field="onewayChild">
                                                                        <i class="bi bi-dash"></i>
                                                                    </button>
                                                                </div>
                                                                <input class="input-group-field" type="number"
                                                                    name="onewayChild" value="0">
                                                                <div class="input-group-button">
                                                                    <button type="button" class="circle"
                                                                        data-quantity="plus" data-field="onewayChild">
                                                                        <i class="bi bi-plus"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <div class="d-flex">Select Infants</div>
                                                            <div class="ms-auto input-group plus-minus-input">
                                                                <div class="input-group-button">
                                                                    <button type="button" class="circle"
                                                                        data-quantity="minus" data-field="onewayInfant">
                                                                        <i class="bi bi-dash"></i>
                                                                    </button>
                                                                </div>
                                                                <input class="input-group-field" type="number"
                                                                    name="onewayInfant" value="0">
                                                                <div class="input-group-button">
                                                                    <button type="button" class="circle"
                                                                        data-quantity="plus" data-field="onewayInfant">
                                                                        <i class="bi bi-plus"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </li>
                                                        <li>
                                                            <label class="radio-inline">
                                                                <input type="radio" name="class" value="Economy"
                                                                    class="me-2">Economy </label>
                                                        </li>
                                                        <li>
                                                            <label class="radio-inline">
                                                                <input type="radio" name="class" value="Special"
                                                                    class="me-2">Premium Economy </label>
                                                        </li>
                                                        <li>
                                                            <label class="radio-inline">
                                                                <input type="radio" name="class" value="Business"
                                                                    class="me-2">Business </label>
                                                        </li>
                                                        <li>
                                                            <label class="radio-inline">
                                                                <input type="radio" name="class" value="First"
                                                                    class="me-2">First Class </label>
                                                        </li>
                                                        <li>
                                                            <button type="button" class="btn btn"
                                                                onclick="">Done</button>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6 col-xl-2 px-0">
                                            <button type="submit" class="btn btn-search"
                                                onclick="window.location.href='shedual.php';">
                                                <span class="fw-bold">Search</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Multicity search -->
                        <div id="multiCity" class="tab-pane fade">
                            <div class="row">
                                <div class="col-sm-12 col-md-12">
                                    <div class="search-pan row mx-0 theme-border-radius">
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-12 col-lg-6 col-xl-3 ps-0 mb-2 mb-xl-0 pe-0 pe-lg-2">
                                                    <div class="form-group">
                                                        <i class="bi bi-geo-alt-fill position-absolute h2 icon-pos"></i>
                                                        <input type="text" class="form-control ps-5" id="multiOrigin"
                                                            placeholder="Origin">
                                                    </div>
                                                </div>
                                                <div
                                                    class="col-12 col-lg-6 col-xl-3 ps-0 mb-2 mb-xl-0 pe-0 pe-lg-0 pe-xl-2">
                                                    <div class="form-group">
                                                        <i class="bi bi-geo-alt-fill position-absolute h2 icon-pos"></i>
                                                        <input type="text" class="form-control ps-5"
                                                            id="multiDestination" placeholder="Destination">
                                                    </div>
                                                </div>
                                                <div
                                                    class="col-12 col-lg-6 col-xl-2 ps-0 mb-2 mb-xl-0 pe-0 pe-lg-2 pe-xl-2">
                                                    <div class="form-control form-group d-flex">
                                                        <i class="bi bi-calendar3 position-absolute h2 icon-pos"></i>
                                                        <span class="dep-date-input">
                                                            <input type="text" class="cal-input"
                                                                placeholder="Depart Date" id="datepicker3">
                                                        </span>
                                                    </div>
                                                </div>
                                                <div
                                                    class="col-12 col-lg-6 col-xl-4 ps-0 mb-2 mb-lg-0 mb-xl-0 pe-0 pe-lg-0 pe-xl-0">
                                                    <div class="dropdown" id="myDDRound">
                                                        <button class="dropdown-toggle form-control" type="button"
                                                            id="travellerInfoMulti" data-bs-toggle="dropdown"
                                                            aria-expanded="false">
                                                            <i
                                                                class="bi bi-person-lines-fill position-absolute h2 icon-pos"></i>
                                                            <span class="text-truncate">1 Traveller(s), Economy </span>
                                                        </button>
                                                        <div class="dropdown-menu" aria-labelledby="travellerInfoMulti">
                                                            <ul class="drop-rest">
                                                                <li>
                                                                    <div class="d-flex">Select Adults</div>
                                                                    <div class="ms-auto input-group plus-minus-input">
                                                                        <div class="input-group-button">
                                                                            <button type="button" class="circle"
                                                                                data-quantity="minus"
                                                                                data-field="onewayAdult">
                                                                                <i class="bi bi-dash"></i>
                                                                            </button>
                                                                        </div>
                                                                        <input class="input-group-field" type="number"
                                                                            name="onewayAdult" value="0">
                                                                        <div class="input-group-button">
                                                                            <button type="button" class="circle"
                                                                                data-quantity="plus"
                                                                                data-field="onewayAdult">
                                                                                <i class="bi bi-plus"></i>
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li>
                                                                    <div class="d-flex">Select Child</div>
                                                                    <div class="ms-auto input-group plus-minus-input">
                                                                        <div class="input-group-button">
                                                                            <button type="button" class="circle"
                                                                                data-quantity="minus"
                                                                                data-field="onewayChild">
                                                                                <i class="bi bi-dash"></i>
                                                                            </button>
                                                                        </div>
                                                                        <input class="input-group-field" type="number"
                                                                            name="onewayChild" value="0">
                                                                        <div class="input-group-button">
                                                                            <button type="button" class="circle"
                                                                                data-quantity="plus"
                                                                                data-field="onewayChild">
                                                                                <i class="bi bi-plus"></i>
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li>
                                                                    <div class="d-flex">Select Infants</div>
                                                                    <div class="ms-auto input-group plus-minus-input">
                                                                        <div class="input-group-button">
                                                                            <button type="button" class="circle"
                                                                                data-quantity="minus"
                                                                                data-field="onewayInfant">
                                                                                <i class="bi bi-dash"></i>
                                                                            </button>
                                                                        </div>
                                                                        <input class="input-group-field" type="number"
                                                                            name="onewayInfant" value="0">
                                                                        <div class="input-group-button">
                                                                            <button type="button" class="circle"
                                                                                data-quantity="plus"
                                                                                data-field="onewayInfant">
                                                                                <i class="bi bi-plus"></i>
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                </li>
                                                                <li>
                                                                    <label class="radio-inline">
                                                                        <input type="radio" name="class" value="Economy"
                                                                            class="me-2">Economy </label>
                                                                </li>
                                                                <li>
                                                                    <label class="radio-inline">
                                                                        <input type="radio" name="class" value="Special"
                                                                            class="me-2">Premium Economy </label>
                                                                </li>
                                                                <li>
                                                                    <label class="radio-inline">
                                                                        <input type="radio" name="class"
                                                                            value="Business" class="me-2">Business
                                                                    </label>
                                                                </li>
                                                                <li>
                                                                    <label class="radio-inline">
                                                                        <input type="radio" name="class" value="First"
                                                                            class="me-2">First Class </label>
                                                                </li>
                                                                <li>
                                                                    <button type="button" class="btn btn"
                                                                        onclick="">Done</button>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="multi_city_form_wrapper"></div>
                                            <div class="row mt-0 mt-md-0 mt-lg-0 mt-xl-2">
                                                <div class="col-12 col-lg-12 col-xl-8">
                                                    <div class="row">
                                                        <div
                                                            class="col-12 col-lg-4 col-xl-4 ps-0 mb-2 mb-xl-0 pe-0 pe-lg-2">
                                                            <div class="form-group">
                                                                <i
                                                                    class="bi bi-geo-alt-fill position-absolute h2 icon-pos"></i>
                                                                <input type="text" class="form-control ps-5"
                                                                    id="multiOrigin2" placeholder="Origin">
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="col-12 col-lg-4 col-xl-4 ps-0 mb-2 mb-xl-0 pe-0 pe-lg-2">
                                                            <div class="form-group">
                                                                <i
                                                                    class="bi bi-geo-alt-fill position-absolute h2 icon-pos"></i>
                                                                <input type="text" class="form-control ps-5"
                                                                    id="multiDestination2" placeholder="Destination">
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="col-12 col-lg-4 col-xl-4 ps-0 mb-2 mb-xl-0 pe-0 pe-lg-0 pe-xl-2">
                                                            <div class="form-control form-group d-flex">
                                                                <i
                                                                    class="bi bi-calendar3 position-absolute h2 icon-pos"></i>
                                                                <span class="dep-date-input">
                                                                    <input type="text" class="cal-input"
                                                                        placeholder="Depart Date" id="datepicker4">
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-lg-12 col-xl-4 px-0">
                                                    <div class="row">
                                                        <div class="col-12 col-lg-6 col-xl-5 mb-2 mb-md-2 mb-lg-0 d-flex justify-content-center align-items-center"
                                                            id="wrapper">
                                                            <button type="submit" class="btn btn-light font-small"
                                                                id="addMulticityRow">
                                                                <span class="fw-bold">+ Add City</span> </button>
                                                        </div>
                                                        <div class="col-12 col-lg-6 col-xl-7">
                                                            <button type="submit" class="btn btn-search"
                                                                onclick="window.location.href='shedual.php';">
                                                                <span class="fw-bold">Search</span>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Promotion banner section -->
                    <!-- promotional Slider -->
                    <!--<div class="row">
                        <div class="col-12" data-aos="fade-down">
                            <div class="owl-carousel owl-theme" id="carouselPromo">
                                <div class="item">
                                    <span class="position-absolute px-3 py-3">
                                        <img src="assets/images/icons/6E.jpg" class="rounded-circle"
                                            alt="airline-logo-6E" title="airline-logo-6E">
                                    </span>
                                    <a href="#" class="d-block promo">
                                        <img src="assets/images/promotional/flihgt-offer01.png" class="img-fluid"
                                            alt="banner">
                                        <div class="w-100">
                                            <p class="font-small text-center promo-hover">Flash Sale! Fares starting at
                                                $89</p>
                                        </div>
                                    </a>
                                </div>
                                <div class="item">
                                    <span class="position-absolute px-3 py-3">
                                        <img src="assets/images/icons/airasia.jpg" class="rounded-circle"
                                            alt="airline-logo-airasia" title="airline-logo-airasia">
                                    </span>
                                    <a href="#" class="d-block promo">
                                        <img src="assets/images/promotional/flihgt-offer02.png" class="img-fluid"
                                            alt="banner">
                                        <div class="w-100">
                                            <p class="font-small text-center promo-hover">Pre Book Sale off 40%</p>
                                        </div>
                                    </a>
                                </div>
                                <div class="item">
                                    <span class="position-absolute px-3 py-3">
                                        <img src="assets/images/icons/spicejet.jpg" class="rounded-circle"
                                            alt="airline-logo-spicejet" title="airline-logo-spicejet">
                                    </span>
                                    <a href="#" class="d-block promo">
                                        <img src="assets/images/promotional/flihgt-offer03.png" class="img-fluid"
                                            alt="banner">
                                        <div class="w-100">
                                            <p class="font-small text-center promo-hover">Book a deal in selected flight
                                            </p>
                                        </div>
                                    </a>
                                </div>
                                <div class="item">
                                    <span class="position-absolute px-3 py-3">
                                        <img src="assets/images/icons/vistara.jpg" class="rounded-circle"
                                            alt="airline-logo-vistara" title="airline-logo-vistara">
                                    </span>
                                    <a href="#" class="d-block promo">
                                        <img src="assets/images/promotional/flihgt-offer04.png" class="img-fluid"
                                            alt="banner">
                                        <div class="w-100">
                                            <p class="font-small text-center promo-hover">Fresh Sale! Fares starting at
                                                $30</p>
                                        </div>
                                    </a>
                                </div>
                                <div class="item">
                                    <span class="position-absolute px-3 py-3">
                                        <img src="assets/images/icons/thaiAir.jpg" class="rounded-circle"
                                            alt="airline-logo" title="airline-logo">
                                    </span>
                                    <a href="#" class="d-block promo">
                                        <img src="assets/images/promotional/flihgt-offer05.png" class="img-fluid"
                                            alt="banner">
                                        <div class="w-100">
                                            <p class="font-small text-center promo-hover">Flash Sale! upto 25% off</p>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                                           </div>
                </div>-->
                <span id="travelDeals"></span>
 
            </section>
        </div>
        <!-- body section -->
        <div class="content-section">
            <!-- Travel deals & more start -->
            <section class="travel-deal py-5 border-top" id="#travelDeals">
                <div class="container">
                    <div class="row my-5" data-aos="fade-up">
                        <div class="col-12">
                            <h3 class="h3 text-center theme-text-secondary fw-bold mb-3">Amazing travel deals & More
                            </h3>
                            <p class="text-center theme-text-accent-two mb-0">Explore the best of travel with our
                                exclusive deals for </p>
                        </div>
                    </div>
                    <div class="row" data-aos="fade-down">
                        <div class="col-12 col-md-6 col-xl-4 mb-3">
                            <div
                                class="p-3 d-flex flex-row border theme-box-shadow theme-bg-white theme-border-radius cardeffect">
                                <div class="flex-grow-1">
                                    <h6 class="fw-bold">Ahemdabad<i class="bi bi-arrow-right mx-2"></i>Bhavnagar</h6>
                                    <p class="mb-3">Sun, 31/03 - Thu, 04/04</p>
                                    <div class="float-end">
                                        <span class="float-end h5 fw-bold theme-text-secondary">
                                            ₹300
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-xl-4 mb-3">
                            <div
                                class="p-3 d-flex flex-row border theme-box-shadow theme-bg-white theme-border-radius cardeffect">
                                <div class="flex-grow-1">
                                    <h6 class="fw-bold">Bhavnagar<i class="bi bi-arrow-right mx-2"></i>Surat
                                    </h6>
                                    <p class="mb-3">Sun, 31/03 - Thu, 04/04</p>
                                    <div class="float-end">
                                        <span class="float-end h5 fw-bold theme-text-secondary">
                                             ₹400
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-xl-4 mb-3">
                            <div
                                class="p-3 d-flex flex-row border theme-box-shadow theme-bg-white theme-border-radius cardeffect">
                                <div class="flex-grow-1">
                                    <h6 class="fw-bold">Ahemdabad<i class="bi bi-arrow-right mx-2"></i>Gandhinagar</h6>
                                    <p class="mb-3">Sun, 31/03 - Thu, 04/04</p>
                                    <div class="float-end">
                                        <span class="float-end h5 fw-bold theme-text-secondary">
                                            ₹200
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-xl-4 mb-3">
                            <div
                                class="p-3 d-flex flex-row border theme-box-shadow theme-bg-white theme-border-radius cardeffect">
                                <div class="flex-grow-1">
                                    <h6 class="fw-bold">Surat<i class="bi bi-arrow-right mx-2"></i>Palitana
                                    </h6>
                                    <p class="mb-3">Sun, 31/03 - Thu, 04/04</p>
                                    <div class="float-end">
                                        <span class="float-end h5 fw-bold theme-text-secondary">
                                            ₹800
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-xl-4 mb-3">
                            <div
                                class="p-3 d-flex flex-row border theme-box-shadow theme-bg-white theme-border-radius cardeffect">
                                <div class="flex-grow-1">
                                    <h6 class="fw-bold">Surat<i class="bi bi-arrow-right mx-2"></i>Ahemdabad</h6>
                                    <p class="mb-3">Sun, 31/03 - Thu, 04/04</p>
                                    <div class="float-end">
                                        <span class="float-end h5 fw-bold theme-text-secondary">
                                            ₹500
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-xl-4 mb-3">
                            <div
                                class="p-3 d-flex flex-row border theme-box-shadow theme-bg-white theme-border-radius cardeffect">
                                <div class="flex-grow-1">
                                    <h6 class="fw-bold">Palitana<i class="bi bi-arrow-right mx-2"></i>Mahesana</h6>
                                    <p class="mb-3">Sun, 31/03 - Thu, 04/04</p>
                                    <div class="float-end">
                                        <span class="float-end h5 fw-bold theme-text-secondary">
                                        ₹600
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- repetable -->
                        <div class="col-12 col-md-6 col-xl-4 mb-3">
                            <div
                                class="p-3 d-flex flex-row border theme-box-shadow theme-bg-white theme-border-radius cardeffect">
                                <div class="flex-grow-1">
                                    <h6 class="fw-bold">Vadodara<i class="bi bi-arrow-right mx-2"></i>Bhavnagar</h6>
                                    <p class="mb-3">Sun, 31/03 - Thu, 04/04</p>
                                    <div class="float-end">
                                        <span class="float-end h5 fw-bold theme-text-secondary">
                                            ₹500
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- repetable -->
                        <div class="col-12 col-md-6 col-xl-4 mb-3">
                            <div
                                class="p-3 d-flex flex-row border theme-box-shadow theme-bg-white theme-border-radius cardeffect">
                                <div class="flex-grow-1">
                                    <h6 class="fw-bold">Rajkot<i class="bi bi-arrow-right mx-2"></i>Ahemdabad</h6>
                                    <p class="mb-3">Sun, 31/03 - Thu, 04/04</p>
                                    <div class="float-end">
                                        <span class="float-end h5 fw-bold theme-text-secondary">
                                            ₹450
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- repetable -->
                        <div class="col-12 col-md-6 col-xl-4 mb-3">
                            <div
                                class="p-3 d-flex flex-row border theme-box-shadow theme-bg-white theme-border-radius cardeffect">
                                <div class="flex-grow-1">
                                    <h6 class="fw-bold">Vadodara<i class="bi bi-arrow-right mx-2"></i>Surat</h6>
                                    <p class="mb-3">Sun, 31/03 - Thu, 04/04</p>
                                    <div class="float-end">
                                        <span class="float-end h5 fw-bold theme-text-secondary">
                                            ₹500
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <span id="ourinvendory"></span>
                </div>
            </section>
            <!-- Travel deals -->
            <section class="featured-deal border-top py-5" id="#ourinvendory">
                <div class="container">
                    <div class="row my-5" data-aos="fade-up">
                        <div class="col-12">
                            <h4 class="h3 text-center theme-text-secondary fw-bold mb-3">Our Invendory</h4>
                            <p class="text-center theme-text-accent-two mb-0">Everything You Want &amp; More</p>
                        </div>
                    </div>
                    <div class="row" data-aos="fade-down">




                        <div class="col-12 col-md-6 col-lg-3 mb-3">
                            <div class="d-flex flex-column theme-box-shadow theme-border-radius">
                                <div class="picHeight overflow-hidden hoverShine theme-border-radius-top">
                                    <figure class="mb-0 img-effect">
                                        <img src="assets\images\seatbus.jpeg" class="img-fluid"
                                            alt="Deals One" title="Deals One">
                                    </figure>
                                    <div class="airline-tags position-absolute">
                                        <div class="flood-effect airline-icon">
                                            <!--<img src="assets/images/icons/thaiAir.jpg" alt="airline"
                                                class="img-fluid rounded-pill">
                                            <a href="#" class="font-small pe-2">Thai Airlines</a>-->
                                        </div>
                                    </div>
                                </div>
                                <a href="#"
                                    class="position-relative py-3 px-3 mb-0 theme-border-radius-bottom card-effect theme-bg-white">
                                    <div class="card-box"></div>
                                    <span class="mb-0 pb-2 theme-text-accent-one">Seating Bus</span>
                                    <span class="d-flex pb-2 font-small theme-text-accent-two">Oneway Trip,
                                        <span class="d-inline-flex">Economy</span>
                                    </span>
                                    <span class="d-flex theme-text-accent-one">From
                                         ₹200
                                    </span>
                                </a>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-lg-3 mb-3">
                            <div class="d-flex flex-column theme-box-shadow theme-border-radius">
                                <div class="picHeight overflow-hidden hoverShine theme-border-radius-top">
                                    <figure class="mb-0 img-effect">
                                        <img src="assets\images\seepingbus,jpeg.jpg" class="img-fluid"
                                            alt="Deals Two" title="Deals Two">
                                    </figure>
                                    <div class="airline-tags position-absolute">
                                        <!--<div class="flood-effect airline-icon">
                                            <img src="assets/images/icons/vistara.jpg" alt="airline"
                                                class="img-fluid rounded-pill">
                                            <a href="#" class="font-small pe-2">Vistara Airlines</a>
                                        </div>-->
                                    </div>
                                </div>
                                <a href="#"
                                    class="position-relative py-3 px-3 mb-0 theme-border-radius-bottom card-effect theme-bg-white">
                                    <div class="card-box"></div>
                                    <span class="mb-0 pb-2 theme-text-accent-one">Sleeping Bus</span>
                                    <span class="d-flex pb-2 font-small theme-text-accent-two">Oneway Trip,
                                        <span class="d-inline-flex">Economy</span>
                                    </span>
                                    <span class="d-flex theme-text-accent-one">From ₹500
                                    </span>
                                </a>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-lg-3 mb-3">
                            <div class="d-flex flex-column theme-box-shadow theme-border-radius">
                                <div class="picHeight overflow-hidden hoverShine theme-border-radius-top">
                                    <figure class="mb-0 img-effect">
                                        <img src="assets\images\acbus.png" style="width:400px;height: 230px;" class="img-fluid"
                                            alt="Deals Three" title="Deals Three">
                                    </figure>
                                    <div class="airline-tags position-absolute">
                                        <!--<div class="flood-effect airline-icon">
                                            <img src="assets/images/icons/spicejet.jpg" alt="airline"
                                                class="img-fluid rounded-pill">
                                            <a href="#" class="font-small pe-2">Spicejet Airlines</a>
                                        </div>-->
                                    </div>
                                </div>
                                <a href="#"
                                    class="position-relative py-3 px-3 mb-0 theme-border-radius-bottom card-effect theme-bg-white">
                                    <div class="card-box"></div>
                                    <span class="mb-0 pb-2 theme-text-accent-one">Ac Bus</span>
                                    <span class="d-flex pb-2 font-small theme-text-accent-two">Oneway Trip,
                                        <span class="d-inline-flex">Economy</span>
                                    </span>
                                    <span class="d-flex theme-text-accent-one">From
                                        ₹800
                                    </span>
                                </a>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-lg-3 mb-3">
                            <div class="d-flex flex-column theme-box-shadow theme-border-radius">
                                <div class="picHeight overflow-hidden hoverShine theme-border-radius-top">
                                    <figure class="mb-0 img-effect">
                                        <img src="assets\images\nonacbus.jpeg" style="width:400px;height: 230px" class="img-fluid"
                                            alt="Deals Four" title="Deals Four">
                                    </figure>
                                    <div class="airline-tags position-absolute">
                                       <!-- <div class="flood-effect airline-icon">
                                            <img src="assets/images/icons/airasia.jpg" alt="airline"
                                                class="img-fluid rounded-pill">
                                            <a href="#" class="font-small pe-2">Airasia Airlines</a>
                                        </div>-->
                                    </div>
                                </div>
                                <a href="#"
                                    class="position-relative py-3 px-3 mb-0 theme-border-radius-bottom card-effect theme-bg-white">
                                    <div class="card-box"></div>
                                    <span class="mb-0 pb-2 theme-text-accent-one"> Non Ac Bus</span>
                                    <span class="d-flex pb-2 font-small theme-text-accent-two">Oneway Trip,
                                        <span class="d-inline-flex">Economy</span>
                                    </span>
                                    <span class="d-flex theme-text-accent-one">From
                                        ₹300
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <span id="schedule"></span>
                </div>
            </section>



<section class="featured-deal border-top py-5" id="#schedule">
                <div class="container">
                    
                        <div class="col-12">
                            <h4 class="h3 text-center theme-text-secondary fw-bold mb-3">Our Schedule</h4>
                            <p class="text-center theme-text-accent-two mb-0">Everything You Want &amp; More</p>
                        </div>
            


<div class="content-section">
            <!-- flight result page - oneway start -->
            <div class="srp py-3">
                <div class="container">


                   

                    <div class="row">
                        <div class="col-12 mb-3">
                            <div class="row">
                                <div class="col-10 col-md-12 d-none d-md-block">
                                    <div class="row g-0 border theme-border-radius p-2 theme-bg-accent-three">
                                        <div class="col-md-3">
                                            <span class="font-large fw-bold">Route Name</span>
                                        </div>
                                        <div class="col-md-2">
                                            <span class="font-large fw-bold">Depart</span>
                                        </div>
                                        <div class="col-md-2">
                                            <span class="font-large fw-bold">Duration</span>
                                        </div>
                                        <div class="col-md-2">
                                            <span class="font-large fw-bold">Arrive</span>
                                        </div>
                                        <div class="col-md-1 text-md-center">
                                            <span class="font-large fw-bold">Price<i class="bi bi-arrow-up"></i>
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

                    <div class="row">
                    <?php
                    include("admin/code_part/connection.php");
                    $sql="SELECT * FROM `schedule`";
                    $run=mysqli_query($con,$sql);

                    while ($row=mysqli_fetch_assoc($run))
                {
  
  echo '

                    

                        <div class="col-12 mb-3 aos-init aos-animate" data-aos="fade-up">
                            <div class="row g-0 border theme-border-radius theme-box-shadow p-2 align-items-center theme-bg-white">
                                <div class="col-12 col-md-3" >
                                    <div class="d-flex" >
                                        
                                        <div class="d-flex flex-column ms-2">
                                            <span class="font-medium d-inline-flex mb-1 align-middle">'.$row['route_name'].'
                                            </span>
                                           
                                        </div>
                                    </div>
                                    
                                </div>
                                <div class="col-4 col-md-2">
                                    <div class="fw-bold">'.$row['depart'].'</div>
                                    <div class="font-small">BER</div>
                                </div>
                                <div class="col-4 col-md-2">
                                    <div class="font-medium">'.$row['duration'].'</div>
                                    <span class="stops"></span>
                                    <div class="font-small">Non Stop</div>
                                </div>
                                <div class="col-4 col-md-2">
                                    <div class="fw-bold">'.$row['arrive'].'</div>
                                    <div class="font-small">LHR</div>
                                </div>
                                <div class="col-12 col-md-1 text-center mt-md-0 mt-4">
                                    <div class="fw-bold">'.$row['price'].'</div>
                                 
                                </div>
                            </div>
                        </div>
                        ';
                    }
                    ?>
                     <!--<a href="review-booking.php">
                                    <button type="submit" class="btn-select btn btn-effect">
                                        <span class="font-small">Select</span>
                                    </button>
                                    </a>-->

                        <!-- repetable -->
                    </div>
                </div>
            </div>


        </div>
        




                </div>
            </section>

            <!-- Flight top destination -->
           <!--<section class="flight-destination py-5 border-top" id="topDestination">
                <div class="container">
                    <div class="row my-5" data-aos="fade-down">
                        <div class="col-12">
                            <h4 class="h3 text-center fw-bold theme-text-secondary mb-3">Buses to top destinations
                            </h4>
                            <p class="text-center theme-text-accent-two mb-0">Everything You Want &amp; More</p>
                        </div>
                    </div>
                    <div class="row" data-aos="fade-up">
                        
                        <div class="col-12 col-md-4 mb-3">
                            <div class="theme-box-shadow theme-border-radius px-4 py-4 theme-bg-white">
                                <div class="row g-0">
                                    <div class="col-12 col-xxl-6 overflow-hidden theme-border-radius">
                                        <div class="overflow-hidden hoverShine">
                                            <figure class="mb-0 img-effect">
                                                <img src="assets/images/destination/destination01.png" class="img-fluid"
                                                    alt="flight-destination-one" title="flight-destination-one">
                                            </figure>
                                        </div>
                                    </div>
                                    <div class="col-12 col-xxl-6">
                                        <div class="mt-2 mt-xxl-0 ps-md-0 ps-xxl-3">
                                            <span class="d-flex fw-bold">Emirrates Flights to Mumbai</span>
                                            <span class="d-flex font-small fw-normal theme-text-accent-two">Book your
                                                faviort itiniary in best price</span>
                                            <a href="#" class="d-inline-flex mt-2 text-link text-link-effect"><span>Book
                                                    Now</span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-12 col-md-4 mb-3">
                            <div class="theme-box-shadow theme-border-radius px-4 py-4 theme-bg-white">
                                <div class="row g-0">
                                    <div class="col-12 col-xxl-6 overflow-hidden theme-border-radius">
                                        <div class="overflow-hidden hoverShine">
                                            <figure class="mb-0 img-effect">
                                                <img src="assets/images/destination/destination02.png" class="img-fluid"
                                                    alt="flight-destination-two" title="flight-destination-two">
                                            </figure>
                                        </div>
                                    </div>
                                    <div class="col-12 col-xxl-6">
                                        <div class="mt-2 mt-xxl-0 ps-md-0 ps-xxl-3">
                                            <span class="d-flex fw-bold">Qatar Airways Flights to Dubai</span>
                                            <span class="d-flex font-small fw-normal theme-text-accent-two">Book your
                                                faviort itiniary in best price</span>
                                            <a href="#" class="d-inline-flex mt-2 text-link text-link-effect"><span>Book
                                                    Now</span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-12 col-md-4 mb-3">
                            <div class="theme-box-shadow theme-border-radius px-4 py-4 theme-bg-white">
                                <div class="row g-0">
                                    <div class="col-12 col-xxl-6 overflow-hidden theme-border-radius">
                                        <div class="overflow-hidden hoverShine">
                                            <figure class="mb-0 img-effect">
                                                <img src="assets/images/destination/destination03.png" class="img-fluid"
                                                    alt="flight-destination-three" title="flight-destination-three">
                                            </figure>
                                        </div>
                                    </div>
                                    <div class="col-12 col-xxl-6">
                                        <div class="mt-2 mt-xxl-0 ps-md-0 ps-xxl-3">
                                            <span class="d-flex fw-bold">Singapore Airlines to Thiland</span>
                                            <span class="d-flex font-small fw-normal theme-text-accent-two">Book your
                                                faviort itiniary in best price</span>
                                            <a href="#" class="d-inline-flex mt-2 text-link text-link-effect"><span>Book
                                                    Now</span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-12 col-md-4 mb-3">
                            <div class="theme-box-shadow theme-border-radius px-4 py-4 theme-bg-white">
                                <div class="row g-0">
                                    <div class="col-12 col-xxl-6 overflow-hidden theme-border-radius">
                                        <div class="overflow-hidden hoverShine">
                                            <figure class="mb-0 img-effect">
                                                <img src="assets/images/destination/destination04.png" class="img-fluid"
                                                    alt="flight-destination-four" title="flight-destination-four">
                                            </figure>
                                        </div>
                                    </div>
                                    <div class="col-12 col-xxl-6">
                                        <div class="mt-2 mt-xxl-0 ps-md-0 ps-xxl-3">
                                            <span class="d-flex fw-bold">Cathay Pacific Airways to Tokiyo</span>
                                            <span class="d-flex font-small fw-normal theme-text-accent-two">Book your
                                                faviort itiniary in best price</span>
                                            <a href="#" class="d-inline-flex mt-2 text-link text-link-effect"><span>Book
                                                    Now</span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
    
                        <div class="col-12 col-md-4 mb-3">
                            <div class="theme-box-shadow theme-border-radius px-4 py-4 theme-bg-white">
                                <div class="row g-0">
                                    <div class="col-12 col-xxl-6 overflow-hidden theme-border-radius">
                                        <div class="overflow-hidden hoverShine">
                                            <figure class="mb-0 img-effect">
                                                <img src="assets/images/destination/destination05.png" class="img-fluid"
                                                    alt="flight-destination-five" title="flight-destination-five">
                                            </figure>
                                        </div>
                                    </div>
                                    <div class="col-12 col-xxl-6">
                                        <div class="mt-2 mt-xxl-0 ps-md-0 ps-xxl-3">
                                            <span class="d-flex fw-bold">Eqantas Airways to Austrailia</span>
                                            <span class="d-flex font-small fw-normal theme-text-accent-two">Book your
                                                faviort itiniary in best price</span>
                                            <a href="#" class="d-inline-flex mt-2 text-link text-link-effect"><span>Book
                                                    Now</span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-12 col-md-4 mb-3">
                            <div class="theme-box-shadow theme-border-radius px-4 py-4 theme-bg-white">
                                <div class="row g-0">
                                    <div class="col-12 col-xxl-6 overflow-hidden theme-border-radius">
                                        <div class="overflow-hidden hoverShine">
                                            <figure class="mb-0 img-effect">
                                                <img src="assets/images/destination/destination06.png" class="img-fluid"
                                                    alt="flight-destination-six" title="flight-destination-six">
                                            </figure>
                                        </div>
                                    </div>
                                    <div class="col-12 col-xxl-6">
                                        <div class="mt-2 mt-xxl-0 ps-md-0 ps-xxl-3">
                                            <span class="d-flex fw-bold">EVA Air to Wasington DC</span>
                                            <span class="d-flex font-small fw-normal theme-text-accent-two">Book your
                                                faviort itiniary in best price</span>
                                            <a href="#" class="d-inline-flex mt-2 text-link text-link-effect"><span>Book
                                                    Now</span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                
                        <div class="col-12 col-md-4 mb-3">
                            <div class="theme-box-shadow theme-border-radius px-4 py-4 theme-bg-white">
                                <div class="row g-0">
                                    <div class="col-12 col-xxl-6 overflow-hidden theme-border-radius">
                                        <div class="overflow-hidden hoverShine">
                                            <figure class="mb-0 img-effect">
                                                <img src="assets/images/destination/destination07.png" class="img-fluid"
                                                    alt="flight-destination-six" title="flight-destination-six">
                                            </figure>
                                        </div>
                                    </div>
                                    <div class="col-12 col-xxl-6">
                                        <div class="mt-2 mt-xxl-0 ps-md-0 ps-xxl-3">
                                            <span class="d-flex fw-bold">Egypt Air to Las Vegas</span>
                                            <span class="d-flex font-small fw-normal theme-text-accent-two">Book your
                                                faviort itiniary in best price</span>
                                            <a href="#" class="d-inline-flex mt-2 text-link text-link-effect"><span>Book
                                                    Now</span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-12 col-md-4 mb-3">
                            <div class="theme-box-shadow theme-border-radius px-4 py-4 theme-bg-white">
                                <div class="row g-0">
                                    <div class="col-12 col-xxl-6 overflow-hidden theme-border-radius">
                                        <div class="overflow-hidden hoverShine">
                                            <figure class="mb-0 img-effect">
                                                <img src="assets/images/destination/destination08.png" class="img-fluid"
                                                    alt="flight-destination-six" title="flight-destination-six">
                                            </figure>
                                        </div>
                                    </div>
                                    <div class="col-12 col-xxl-6">
                                        <div class="mt-2 mt-xxl-0 ps-md-0 ps-xxl-3">
                                            <span class="d-flex fw-bold">Indian Special Turkey Vacation</span>
                                            <span class="d-flex font-small fw-normal theme-text-accent-two">Book your
                                                faviort itiniary in best price</span>
                                            <a href="#" class="d-inline-flex mt-2 text-link text-link-effect"><span>Book
                                                    Now</span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-12 col-md-4 mb-3">
                            <div class="theme-box-shadow theme-border-radius px-4 py-4 theme-bg-white">
                                <div class="row g-0">
                                    <div class="col-12 col-xxl-6 overflow-hidden theme-border-radius">
                                        <div class="overflow-hidden hoverShine">
                                            <figure class="mb-0 img-effect">
                                                <img src="assets/images/destination/destination09.png" class="img-fluid"
                                                    alt="flight-destination-six" title="flight-destination-six">
                                            </figure>
                                        </div>
                                    </div>
                                    <div class="col-12 col-xxl-6">
                                        <div class="mt-2 mt-xxl-0 ps-md-0 ps-xxl-3">
                                            <span class="d-flex fw-bold">Middle East to Wasington DC</span>
                                            <span class="d-flex font-small fw-normal theme-text-accent-two">Book your
                                                faviort itiniary in best price</span>
                                            <a href="#" class="d-inline-flex mt-2 text-link text-link-effect"><span>Book
                                                    Now</span></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <span id="howWork"></span>
                </div>
            </section>-->
            <!-- how it work -->
            <section class="py-5 theme-bg-white border-top" id="howWork">
                <div class="container">
                    <div class="col-12">
                            <h4 class="h3 text-center theme-text-secondary fw-bold mb-3">How It Works</h4>
                            
                        </div>
            

                    <div class="row overflow-hidden py-5">
                        <div class="col-12 col-lg-3 align-self-center" data-aos="fade-right">
                            <p class="fw-bold theme-text-accent-two">How it works?</p>
                            <h3 class="h3 fw-bold theme-text-secondary mb-3">Amazing Deals Best Prices</h3>
                            <p class="font-small fw-bold theme-text-accent-one mb-0">Search &amp; Book in 3 Simple Steps
                            </p>
                        </div>
                        <!-- over -->
                        <div class="col-12 col-lg-3 mb-4 mb-lg-0" data-aos="fade-left">
                            <div class="text-center theme-box-shadow theme-border-radius process-card">
                                <img src="assets\images\search.png" height="200px">
                                <p class="pt-4 pb-2 mb-0" style="position: absolute;top:130px;left:33%">Search your bus</p>
                                <p class="mb-0 pb-5 theme-text-accent-two">& tell us your preferences</p>
                                <div class="step-corner">
                                    <div class="step-arrow">1</div>
                                </div>
                            </div>
                        </div>
<!-- over -->
                        <div class="col-12 col-lg-3 mb-4 mb-lg-0" data-aos="fade-left">
                            <div class="text-center theme-box-shadow theme-border-radius process-card">
                                <img src="assets\images\seat.png" height="200px">
                                <p class="pt-4 pb-2 mb-0" style="position: absolute;top:130px;left:33%">Pick Your Seat</p>
                                <p class="mb-0 pb-5 theme-text-accent-two">from verified travel experts</p>           
                                 <div class="step-corner">
                                    <div class="step-arrow">2</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-lg-3  mb-4 mb-lg-0" data-aos="fade-left">
                            <div class="text-center theme-box-shadow theme-border-radius process-card">
                                <img src="assets\images\tik.png" height="200px">
                                <p class="pt-4 pb-2 mb-0" style="position: absolute;top:130px;left:33%">Get e-ticket</p>
                                <p class="mb-0 pb-5 theme-text-accent-two">a perfect travel experience</p>
                                <div class="step-corner">
                                    <div class="step-arrow">3</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <span id="gallery"></span>
                </div>
            </section>

            <!-- code -->

            <!-- code -->
            <!-- recommendations content -->
            <section class="recom-sec py-5 border-top" id="#gallery">
                <div class="container">
                    <div class="row my-5">
                        <div class="col-12" data-aos="fade-up" data-aos-delay="200">
                            <!--<p class="text-center theme-text-accent-two mb-3">
                                <span class="ribbon">Recommendations</span>
                            </p>-->
                            <h5 class="theme-text-secondary h3 fw-bold text-center mb-0">Gallery</h5>
                        </div>
                    </div>
                    <div class="row">
                        <?php
                    include("admin/code_part/connection.php");
                    
             $results_per_page = 6;  
    $query = "SELECT * FROM gallery;";  
    $result = mysqli_query($con, $query);  
    $number_of_result = mysqli_num_rows($result);  
    $number_of_page = ceil ($number_of_result / $results_per_page);  
    if (!isset ($_GET['page']) ) {  
        $page = 1;  
    } else {  
        $page = $_GET['page'];  
    } 
    $page_first_result = ($page-1) * $results_per_page;
    $query = "SELECT * FROM gallery LIMIT " . $page_first_result . ',' . $results_per_page;  
    $result = mysqli_query($con, $query);  
      

while ($row=mysqli_fetch_assoc($result))
{
                echo'

                   <div class="col-12 col-md-4 mb-4" data-aos="fade-down" data-aos-delay="300">
                            <div class="position-relative theme-border-radius theme-box-shadow item-effect">
                                <div class="con theme-text-white theme-text-shadow">
                                    <h2 class="h6 fw-bold d-inline-flex border-bottom pb-2">'.$row['title'].'</h2>
                                    <span class="d-flex font-14">Get prices</span>
                                </div>
                                <img src="Admin/'.$row['image'].'" class="img-fluid"
                                    alt="Unique Experience One" title="Unique Experience One">


                             

                            </div>
                        </div>
                        ';
                    }

                    ?>
                       <!-- <div class="col-12 col-md-4 mb-4" data-aos="fade-up" data-aos-delay="400">
                            <div class="position-relative theme-border-radius theme-box-shadow item-effect">
                                <div class="con theme-text-white theme-text-shadow">
                                    <h2 class="h6 fw-bold d-inline-flex border-bottom pb-2">Paris, France</h2>
                                    <span class="d-flex font-14">Get prices</span>
                                </div>
                                <img src="assets/images/unique-ex/articles11.png" class="img-fluid"
                                    alt="Unique Experience Two" title="Unique Experience Two">
                                <a href="#" class="text-center"><i class="bi bi-search"></i></a>
                            </div>
                        </div>
                        <div class="col-12 col-md-4 mb-4" data-aos="fade-down" data-aos-delay="500">
                            <div class="position-relative theme-border-radius theme-box-shadow item-effect">
                                <div class="con theme-text-white theme-text-shadow">
                                    <h2 class="h6 fw-bold d-inline-flex border-bottom pb-2">Hamburg Speicherstadt,
                                        Germany</h2>
                                    <span class="d-flex font-14">Get prices</span>
                                </div>
                                <img src="assets/images/unique-ex/articles09.png" class="img-fluid"
                                    alt="Unique Experience Three" title="Unique Experience Three">
                                <a href="#" class="text-center"><i class="bi bi-search"></i></a>
                            </div>
                        </div>
                        <div class="col-12 col-md-4 mb-4" data-aos="fade-down" data-aos-delay="600">
                            <div class="position-relative theme-border-radius theme-box-shadow item-effect">
                                <div class="con theme-text-white theme-text-shadow">
                                    <h2 class="h6 fw-bold d-inline-flex border-bottom pb-2">London, England</h2>
                                    <span class="d-flex font-14">Get prices</span>
                                </div>
                                <img src="assets/images/unique-ex/articles04.png" class="img-fluid"
                                    alt="Unique Experience Four" title="Unique Experience Four">
                                <a href="#" class="text-center"><i class="bi bi-search"></i></a>
                            </div>
                        </div>
                        <div class="col-12 col-md-4 mb-4" data-aos="fade-up" data-aos-delay="700">
                            <div class="position-relative theme-border-radius theme-box-shadow item-effect">
                                <div class="con theme-text-white theme-text-shadow">
                                    <h2 class="h6 fw-bold d-inline-flex border-bottom pb-2">Budapest, Hungary</h2>
                                    <span class="d-flex font-14">Get prices</span>
                                </div>
                                <img src="assets/images/unique-ex/articles12.png" class="img-fluid"
                                    alt="Unique Experience Five" title="Unique Experience Five">
                                <a href="#" class="text-center"><i class="bi bi-search"></i></a>
                            </div>
                        </div>
                        <div class="col-12 col-md-4 mb-4" data-aos="fade-down" data-aos-delay="800">
                            <div class="position-relative theme-border-radius theme-box-shadow item-effect">
                                <div class="con theme-text-white theme-text-shadow">
                                    <h2 class="h6 fw-bold d-inline-flex border-bottom pb-2">Bangkok, Thailand</h2>
                                    <span class="d-flex font-14">Get prices</span>
                                </div>
                                <img src="assets/images/unique-ex/articles06.png" class="img-fluid"
                                    alt="Unique Experience Six" title="Unique Experience Six">
                                <a href="#" class="text-center"><i class="bi bi-search"></i></a>
                            </div>
                        </div>-->
                        <style>
.pagination {
  display: inline-block;

  border: 2px solid black;
  border-radius: 30px;

}

.pagination a {
  color: black;
  float: left;
  padding: 8px 16px;
  text-decoration: none;

    
}
.pagination>a{
    border: 1px solid black;
}
</style>



  <center>  
<div class="pagination">





      <?php   
if ($_GET['page']>1) {
    // code...
$less=$_GET['page']-1;

            echo '

  <a href="http://localhost/bus-tick/?page='.$less.'#gallery" style="border-left: none;border-top: none;border-bottom: none;">&laquo;</a>

        ';  

}

    
    for($page = 1; $page<= $number_of_page; $page++) {  
        echo '



  <a href="http://localhost/bus-tick/?page='.$page.'#gallery" style="border-left: none;border-top: none;border-bottom: none;">'.$page.'</a>
                         

        ';  
    } 




    if ($_GET['page']<$number_of_page) {
    // code...
$less=$_GET['page']+1;

            echo '


  <a href="http://localhost/bus-tick/?page='.$less.'#gallery" style="border-top: none;border-bottom: none;border-right:none;">&raquo;</a>
                         
        ';  

}  
?>
</div>
</center>

                    </div>
                    <!-- more button-->
                    <!--<div class="row my-4">
                        <div class="col-12 text-center">
                            <a href="gallery.php" class="d-inline-flex mt-2 text-link text-link-effect">
                                <span class="py-4 px-4">See more Popular Experiences</span>
                            </a>
                        </div>
                    </div>-->
                    <span id="feedback"></span>
                </div>
            </section>

        </div>




        <section class="promo-ban" id="#feedback">
                <div class="container">
                    <div class="row my-5 aos-init aos-animate" data-aos="fade-up">
                        <div class="col-12">
                            <h5 class="theme-text-secondary h3 fw-bold text-center mb-0"> User Feedback</h5>
                        </div>
                    </div>
                    <!-- promotional Slider -->
                    <div class="row">
                        <div class="col-12 aos-init aos-animate" data-aos="fade-down">
                            <div class="owl-carousel owl-theme owl-loaded owl-drag" id="carouselPromo">
                                
                                
                                
                                
                                
                            <div class="owl-stage-outer"><div class="owl-stage" style="transform: translate3d(-2488px, 0px, 0px); transition: all 0.25s ease 0s; width: 3911px;">


                            <!--     <div class="owl-item cloned" style="width: 340.5px; margin-right: 15px;">
                                <div class="item">
                                    <span class="position-absolute px-3 py-3">
                                        <img src="assets/images/icons/spicejet.jpg" class="rounded-circle" alt="airline-logo-spicejet" title="airline-logo-spicejet">
                                    </span>
                                    <a href="#" class="d-block promo">
                                        <img src="assets/images/promotional/flihgt-offer03.png" class="img-fluid" alt="banner">
                                        <div class="w-100">
                                            <p class="font-small text-center promo-hover">Book a deal in selected flight
                                            </p>
                                        </div>
                                    </a>
                                </div>
                            </div>

                             -->
                                                 <?php
                    include("admin/code_part/connection.php");
                    $sql="SELECT * FROM `feedback`";
                    $run=mysqli_query($con,$sql);

                    while ($row=mysqli_fetch_assoc($run))
                {
  
  echo '

                    
                                <div class="owl-item" style="width:500px; margin-right: 15px; border: 1px solid black;border-radius: 30px; background-color:whitesmoke;"><div class="item" >
                                   <center>
                                    <span class="position-absolute px-3 py-3">
                                    <img src="Admin/images/contact/'.$row['image'].'" style="width:120px;height: 120px;left:-90px;position: relative; background-color: pink;" class="rounded-circle" alt="airline-logo-6E" title="airline-logo-6E">
                                    <br>
                                    <center style="width:100px;left:-90px;position: relative;">'.$row['username'].'</center>
                                  
                                    <center style="position: relative;left: -90px;top: 10px;width:150px;">
                                        '.$row['description'].'
                                    </center>
                                    </span>

                                    </center>
                                    
                                <div style="height: 244px;height: ;"></div>


                                      
                                </div>
                            </div>';
                        }
                        ?>

                             
                           <!-- <div class="owl-item" style="width:500px; margin-right: 15px; border: 1px solid black;border-radius: 30px; background-color:whitesmoke;"><div class="item" >
                                   <center>
                                    <span class="position-absolute px-3 py-3">
                                    <img src="assets\images\user_logo.jpeg" style="width:120px;height: 120px;left:-70px;position: relative; background-color: pink;" class="rounded-circle" alt="airline-logo-6E" title="airline-logo-6E">
                                    <br>
                                    <center style="width:100px;left:-70px;position: relative;">User Name2</center>
                                  
                                    <center style="position: relative;left: -70px;top: 10px;">
                                        message is here
                                    </center>
                                    </span>

                                    </center>
                                    
                                <div style="height: 244px;height: ;"></div>


                                      
                                </div>
                            </div>-->

                   


                                


                            </div></div><div class="owl-nav"><button type="button" role="presentation" class="owl-prev"><i class="bi bi-arrow-left-short"></i></button><button type="button" role="presentation" class="owl-next"><i class="bi bi-arrow-right-short"></i></button></div><div class="owl-dots"><button role="button" class="owl-dot"><span></span></button><button role="button" class="owl-dot"><span></span></button><button role="button" class="owl-dot active"><span></span></button></div></div>
                        </div>
                        <span id="news"></span>
                    </div>
                </div>
            </section>

        <section class="recom-sec py-5 border-top" id="#news">
                <div class="container">
                    <div class="row my-5">
                        <div class="col-12" data-aos="fade-up" data-aos-delay="200">
                            <h5 class="theme-text-secondary h3 fw-bold text-center mb-0">News</h5>
                        </div>
                    </div>
                    <section class="theme-bg-white pt-5">

                    <div class="row aos-init aos-animate" data-aos="fade-down">


 <?php
                    include("admin/code_part/connection.php");
                
    $results_per_page = 4;  
    $query = "SELECT * FROM news;";  
    $result = mysqli_query($con, $query);  
    $number_of_result = mysqli_num_rows($result);  
    $number_of_page = ceil ($number_of_result / $results_per_page);  
    if (!isset ($_GET['page']) ) {  
        $page = 1;  
    } else {  
        $page = $_GET['page'];  
    } 
    $page_first_result = ($page-1) * $results_per_page;
    $query = "SELECT * FROM news LIMIT " . $page_first_result . ',' . $results_per_page;  
    $result = mysqli_query($con, $query);  
      

while ($row=mysqli_fetch_assoc($result))
{
  echo '


                        <div class="col-12 col-md-6 col-lg-3 mb-3">
                            <div class="d-flex flex-column theme-box-shadow theme-border-radius">
                                <div class="picHeight overflow-hidden hoverShine theme-border-radius-top">
                                    <figure class="mb-0 img-effect">
                                        <img src="Admin/'.$row['image'].'" style="width:400px;height: 195px; class=" img-fluid="" alt="Deals One" title="Deals One">
                                    </figure>
                                    <div class="airline-tags position-absolute">
                                        <div class="flood-effect airline-icon">
                                            <img src="" alt="airline" class="img-fluid rounded-pill">
                                            <a href="#" class="font-small pe-2">Thai Airlines</a>
                                        </div>
                                    </div>
                                </div>
                                <a href="#" class="position-relative py-3 px-3 mb-0 theme-border-radius-bottom card-effect theme-bg-white">
                                    <div class="card-box"></div>
                                    <span style="position: relative;right:-190px;" class="d-flex theme-text-accent-one">'.$row['date'].'
                                         
                                    </span>
                                    <span  style="position: relative;top:-25px;"class="mb-0 pb-2 theme-text-accent-one">'.$row['title'].'</span>

                                    <span style="position: relative;top:-10px;" class="d-flex pb-2 font-small theme-text-accent-two">'.$row['description'].'

                                       
                                    </span>
                                   
                                </a>
                            </div>
                        </div>
                        ';}
                        ?>


                        

                       <!-- <div class="col-12 col-md-6 col-lg-3 mb-3">
                            <div class="d-flex flex-column theme-box-shadow theme-border-radius">
                                <div class="picHeight overflow-hidden hoverShine theme-border-radius-top">
                                    <figure class="mb-0 img-effect">
                                        <img src="assets\images\nonacbus.jpeg" style="width:400px;height: 195px" class="img-fluid" alt="Deals Four" title="Deals Four">
                                    </figure>
                                    <div class="airline-tags position-absolute">
                                        <div class="flood-effect airline-icon">
                                            <img src="assets/images/icons/airasia.jpg" alt="airline" class="img-fluid rounded-pill">
                                            <a href="#" class="font-small pe-2">Airasia Airlines</a>
                                        </div>
                                    </div>
                                </div>
                                <a href="#" class="position-relative py-3 px-3 mb-0 theme-border-radius-bottom card-effect theme-bg-white">
                                    <div class="card-box"></div>
                                    <span class="mb-0 pb-2 theme-text-accent-one"> Non Ac Bus</span>
                                    <span class="d-flex pb-2 font-small theme-text-accent-two">Oneway Trip,
                                        <span class="d-inline-flex">Economy</span>
                                    </span>
                                    <span class="d-flex theme-text-accent-one">From
                                        $300
                                    </span>
                                </a>
                            </div>
                        </div>-->
<style>

.pagination {
  display: inline-block;

  border: 2px solid black;
  border-radius: 30px;

}

.pagination a {
  color: black;
  float: left;
  padding: 8px 16px;
  text-decoration: none;

    
}
.pagination>a{
    border: 1px solid black;
}
</style>



  <center>  
<div class="pagination">





      <?php   
if ($_GET['page']>1) {
    // code...
$less=$_GET['page']-1;

            echo '

  <a href="http://localhost/bus-tick/?page='.$less.'#news" style="border-left: none;border-top: none;border-bottom: none;">&laquo;</a>

        ';  

}

    
    for($page = 1; $page<= $number_of_page; $page++) {  
        echo '



  <a href="http://localhost/bus-tick/?page='.$page.'#news" style="border-left: none;border-top: none;border-bottom: none;">'.$page.'</a>
                         

        ';  
    } 




    if ($_GET['page']<$number_of_page) {
    // code...
$less=$_GET['page']+1;

            echo '


  <a href="http://localhost/bus-tick/?page='.$less.'#news" style="border-top: none;border-bottom: none;border-right:none;">&raquo;</a>
                         
        ';  

}  
?>

</div>
</center>


                        <span id="about"></span>

                    </div>
                </div>
                <!-- <div class="container">
                    <div class="row">
                        <div class="col-12 col-md-5 mb-4 mb-md-0">
                            <div class="d-flex flex-column theme-border-radius theme-bg-white theme-box-shadow">
                                <iframe
                                    src="../../../../external.html?link=https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2483.5404266061414!2d-0.12403836556756871!3d51.50330055369121!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x487604b900d26973%3A0x4291f3172409ea92!2slastminute.com%20London%20Eye!5e0!3m2!1sen!2sin!4v1662441698175!5m2!1sen!2sin"
                                    width="1000" height="800" style="border:0;" allowfullscreen="" loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 offset-lg-1 align-self-center">
                            <h2 class="display-4 mb-3 fw-bold text-color">Feel Free Contact
                                Us Now
                            </h2>
                            <p class="font-medium theme-text-accent-two mb-0"> Submit your queries here and we will get
                                back to you as soon as possible.</p>
                            <div class="mt-5">
                                <form id="contact-form" method="post" action="../../../../external.html?link=https://designmilitary.com/preview/html-websites/flight-world/contact.php" class="send">
                                    <div class="messages"></div>
                                    <div class="controls">
                                        <div class="form-floating mb-4">
                                            <input id="form_name" type="text" name="name"
                                                class="form-control custum-input" placeholder="Your Name"
                                                required="required" data-error="Name is required.">
                                            <label>Your Name</label>
                                            <div class="help-block with-errors"></div>
                                        </div>
                                        <div class="form-floating mb-4">
                                            <input id="form_email" type="email" name="email"
                                                class="form-control custum-input " placeholder="Your Email"
                                                required="required" data-error="Valid Email is required.">
                                            <label>Your Email</label>
                                            <div class="help-block with-errors"></div>
                                        </div>
                                        <div class="form-floating mb-4">
                                            <input id="form_phone" type="Number" name="phone"
                                                class="form-control custum-input" placeholder="Your Phone"
                                                required="required" data-error="Please specify your Phone.">
                                            <label>Your Phone Number</label>
                                            <div class="help-block with-errors"></div>
                                        </div>
                                        <div class="form-floating mb-4">
                                            <textarea id="form_message" name="message" class="form-control custum-input"
                                                placeholder="Message" rows="4" required="required"
                                                data-error="Please, leave us a message."></textarea>
                                            <label>Comments</label>
                                            <div class="help-block with-errors"></div>
                                        </div>
                                        <div class="mb-4 text-center">
                                            <button type="Submit" value="Send message"
                                                class="btn btn-effect btn-book px-5 min-h58">Send
                                                Request</button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                        </div>
                         our team content -->
                    </section>



                    <section class="recom-sec py-5 border-top" id="#about">
                <div class="container">
                    <div class="row my-5">
                        <div class="col-12" data-aos="fade-up" data-aos-delay="200">
                            <h5 class="theme-text-secondary h3 fw-bold text-center mb-0">About Us</h5>
                        </div>
                    </div>

                    <section class="theme-bg-white pt-5">
                <div class="container">
                    <?php
                    include("admin/code_part/connection.php");
                    $sql="SELECT * FROM `about`";
                    $run=mysqli_query($con,$sql);

                    while ($row=mysqli_fetch_assoc($run))
                {
  
  echo '

                    <div class="row">
                        <div class="col-12 col-md-2 mb-4 mb-md-0 aos-init aos-animate" data-aos="fade-up">
                            <div class="d-flex flex-column theme-border-radius theme-bg-white theme-box-shadow">
                                <a href="#about" class="border-bottom p-4 theme-text-accent-one">Company</a>
                                <a href="#our-team" class="border-bottom p-4 theme-text-accent-one">Team</a>
                                <a href="#why-us" class="border-bottom p-4 theme-text-accent-one">Why Us</a>
                            </div>
                        </div>
                        <div class="col-12 col-md-10 aos-init aos-animate" id="about" data-aos="fade-up" data-aos-delay="200">
                            <h2 class="fs-2 mb-3">'.$row['title'].'
                            </h2>
                            <p class="mb-3 theme-text-accent-two font-medium lh-lg">'.$row['description'].'
                                <br>
                                <br>
                               
                                <br>
                                <br>
                                </p>
                        </div>
                        <div class="col-12 col-md-12 mt-4 aos-init aos-animate" data-aos="fade-down" data-aos-delay="300">
                            <img src="Admin/'.$row['image1'].'" alt="about us" class="img-fluid w-100">
                        </div>
                        <div class="col-12 col-md-6 mt-5 align-self-center aos-init aos-animate" data-aos="fade-up" data-aos-delay="300">
                            <p class="company-qotes fst-italic">'.$row['slogan'].'
                                <span class="d-flex mt-5 font-medium">John Doe - Director</span>
                            </p>

                        </div>
                        <!-- team meeting collarge -->
                        <div class="col-12 col-md-6 mt-5 aos-init aos-animate" data-aos="fade-down" data-aos-delay="400">
                            <img src="Admin/'.$row['image2'].'" alt="about us" class="img-fluid w-100 about-pic">
                        </div>
                        <!-- team picture collarge -->
                       <div class="col-12 col-md-6 mt-5 aos-init aos-animate" data-aos="fade-down" data-aos-delay="400">
                            <img src="Admin/'.$row['image3'].'" alt="" class="img-fluid w-100 about-pic">
                        </div>
                         <!-- our team content -->
                        <div class="col-12 col-md-6 mt-5 align-self-center aos-init aos-animate" id="our-team" data-aos="fade-down" data-aos-delay="300">
                            
                            <p class="mb-3 theme-text-accent-two font-medium lh-lg">'.$row['bottom_description'].'
                                 
                                </p>
                            <!--<div class="row">
                                <div class="col-12 col-md-3">
                                    <h3 class="fs-1 fw-bold mb-2">600</h3>
                                    <p class="font-medium theme-text-accent-two mb-0">million flight
                                        sustainable work</p>
                                </div>
                                <div class="col-12 col-md-3">
                                    <h3 class="fs-1 fw-bold mb-2">700</h3>
                                    <p class="font-medium theme-text-accent-two mb-0">million flight
                                        sustainable work</p>
                                </div>
                                <div class="col-12 col-md-3">
                                    <h3 class="fs-1 fw-bold mb-2">1.2</h3>
                                    <p class="font-medium theme-text-accent-two mb-0">million flight
                                        sustainable work</p>
                                </div>
                                <div class="col-12 col-md-3">
                                    <h3 class="fs-1 fw-bold mb-2">110</h3>
                                    <p class="font-medium theme-text-accent-two mb-0">million flight
                                        sustainable work</p>
                                </div>
                            </div>-->
                        </div>
                    </div>
                    ';}
                    ?>





                </div>
                <!-- why us section -->
                <div class="why-us mt-5 py-5 theme-bg-accent-three" id="why-us">
                    <div class="container">
                        <div class="row">
                            <div class="col-12 col-md-12 text-center mb-5 aos-init aos-animate" data-aos="fade-up" data-aos-delay="500">
                                <h4 class="mb-3 fs-2">Why Bus Tick</h4>
                                <p class="mb-0 max-1 theme-text-accent-two">Working at Bus tick is bound to be one
                                    of the most amazing
                                    experiences of your
                                    life. The bonds you build, the friends you make and the stupendous</p>
                            </div>
                            <div class="col-12 col-md-3 text-center mb-3 mb-md-0 aos-init aos-animate" data-aos="fade-up" data-aos-delay="600">
                                <div class="d-inline-flex mb-3 p-4 rounded-circle theme-bg-white theme-box-shadow">
                                    <img src="assets/images/icons/about-us-icon01.png" alt="about us" class="img-fluid">
                                </div>
                                <h2 class="mb-3 fw-bold fs-5">Great Peers
                                </h2>
                                <p class="mb-0 max-1 theme-text-accent-two font-medium">We are a team of achievers.
                                    Our folks are ambitious, go getters,
                                    fun loving, aware and proactive</p>
                            </div>
                            <div class="col-12 col-md-3 text-center mb-3 mb-md-0 aos-init aos-animate" data-aos="fade-down" data-aos-delay="600">
                                <div class="d-inline-flex mb-3 p-4 rounded-circle theme-bg-white theme-box-shadow">
                                    <img src="assets/images/icons/about-us-icon02.png" alt="about us" class="img-fluid">
                                </div>
                                <h2 class="mb-3 fw-bold fs-5">Most Trusted Brand
                                </h2>
                                <p class="mb-0 max-1 theme-text-accent-two font-medium">With a strong focus on
                                    fulfilling
                                    customer needs and service, we are
                                    the most trusted online travel brand</p>
                            </div>
                            <div class="col-12 col-md-3 text-center mb-3 mb-md-0 aos-init aos-animate" data-aos="fade-up" data-aos-delay="600">
                                <div class="d-inline-flex mb-3 p-4 rounded-circle theme-bg-white theme-box-shadow">
                                    <img src="assets/images/icons/about-us-icon03.png" alt="about us" class="img-fluid">
                                </div>
                                <h2 class="mb-3 fw-bold fs-5">Fun at Work
                                </h2>
                                <p class="mb-0 max-1 theme-text-accent-two font-medium">Cricket Matches, Festival
                                    Celebrations, Yummy Food Stalls,Surprise Games…. working with us is never boring!
                                </p>
                            </div>
                            <div class="col-12 col-md-3 text-center mb-3 mb-md-0 aos-init aos-animate" data-aos="fade-down" data-aos-delay="600">
                                <div class="d-inline-flex mb-3 p-4 rounded-circle theme-bg-white theme-box-shadow">
                                    <img src="assets/images/icons/about-us-icon04.png" alt="about us" class="img-fluid">
                                </div>
                                <h2 class="mb-3 fw-bold fs-5">Open Culture
                                </h2>
                                <p class="mb-0 max-1 theme-text-accent-two font-medium">Every view and opinion is heard
                                    and respected. We talk to people not
                                    their designations.</p>
                            </div>
                        </div>
                    </div>
                    <span id="contact"></span>
                </div>
            </section>


             <section class="recom-sec py-5 border-top" id="#contact">
                <div class="container">
                    <div class="row my-5">
                        <div class="col-12" data-aos="fade-up" data-aos-delay="200">
                            <h5 class="theme-text-secondary h3 fw-bold text-center mb-0">Contact Us</h5>
                        </div>
                    </div>

                    <section class="theme-bg-white pt-5">
                <div class="container">
                    <div class="row">
                        <div class="col-12 col-md-5 mb-4 mb-md-0">
                            <div class="d-flex flex-column theme-border-radius theme-bg-white theme-box-shadow">
                                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3711.022224650947!2d71.82448907507143!3d21.54598628023587!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be2069705cba9ad%3A0xa5dfdcac2147066c!2sSmt.%20Kamlaben%20Shantilal%20Kapashi%20B.C.A.%20College!5e0!3m2!1sen!2sin!4v1693054978496!5m2!1sen!2sin" width="1000" height="800" style="border:0; height: 500px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>


                            <div class="d-flex flex-column theme-border-radius theme-bg-white theme-box-shadow" style="position-relative;top: 100px;">
                               
                                <div class="col-12 col-lg-10 align-self-center aos-init aos-animate" data-aos="fade-right" align="center" style="height: 200px;">
                            <p class="fw-bold theme-text-accent-two"></p>
                            <h3 class="h3 fw-bold theme-text-secondary mb-3">Bus Tick Travels</h3>

                            <p class="font-large fw-bold theme-text-accent-one mb-0">Prahlad Nagar Cross Road, (H.O.)
                            </p>



                            <p class="font-large fw-bold theme-text-accent-one mb-0">607 Iscon Elegance Near Shapath V
                            </p>
                            <p class="font-large fw-bold theme-text-accent-one mb-0">S.G.High Way Bhavnagar - 380015
                            </p>
                       
                       <p class="font-large fw-bold theme-text-accent-one mb-0">Head Office
                            </p>
                            <p class="font-large fw-bold theme-text-accent-one mb-0">Working Hours From: 09:30:00 To: 06:30:00
                            </p>
                       
                       
                        </div>

                            </div>



                        </div>
                        
                        <div class="col-12 col-md-6 offset-lg-1 align-self-center">
                            <h2 class="display-4 mb-3 fw-bold text-color">Feel Free Contact
                                Us Now
                            </h2>
                            <p class="font-medium theme-text-accent-two mb-0"> Submit your queries here and we will get
                                back to you as soon as possible.</p>
                            



                                
                            <div class="mt-5">
                                <form method="post"  enctype="multipart/form-data">
                                    <div class="messages"></div>
                                    <div class="controls">
                                    


                                        <div class="form-floating mb-4">
                                            <input  type="file" name="img"
                                                class="form-control custum-input" placeholder="Your Name"
                                                required="required" data-error="Name is required.">
                                            <label>Image</label>
                                            <div class="help-block with-errors"></div>
                                        </div>
                                    


                                        <div class="form-floating mb-4">
                                            <input  type="text" name="username"
                                                class="form-control custum-input" placeholder="Your Name"
                                                required="required" data-error="Name is required.">
                                            <label>Your Name</label>
                                            <div class="help-block with-errors"></div>
                                        </div>
                                        
                                        <div class="form-floating mb-4">
                                            <input  name="message"
                                                class="form-control custum-input" placeholder="Your Phone"
                                                required="required" data-error="Please specify your Phone.">
                                            <label>message</label>
                                            <div class="help-block with-errors"></div>
                                        </div>
                                        <div class="form-floating mb-4">
                                            <input  type="text" name="email"
                                                class="form-control custum-input" placeholder="Your Name"
                                                required="required" data-error="Name is required.">
                                            <label>Email</label>
                                            <div class="help-block with-errors"></div>
                                        </div>
                                        <div class="form-floating mb-4">
                                            <input  type="text" name="subject"
                                                class="form-control custum-input" placeholder="Your Name"
                                                required="required" data-error="Name is required.">
                                            <label>subject</label>
                                            <div class="help-block with-errors"></div>
                                        </div>
                                        
                                        
                                        <div class="form-floating mb-4">
                                            <input  type="number" name="ref_id"
                                                class="form-control custum-input" placeholder="Your Name"
                                                required="required" data-error="Name is required.">
                                            <label>ref-id</label>
                                            <div class="help-block with-errors"></div>
                                        </div>
                                        <div class="mb-4 text-center">
                                            <button type="submit" name="submit" value="submit"
                                                class="btn btn-effect btn-book px-5 min-h58">Send
                                                Review</button>
                                        </div>
                                    </div>
                                </form>
                                <?php
                                  if (isset($_POST['submit'])) {
                       $image=$_FILES['img']['tmp_name'];  
                        $username=$_POST['username'];
                         $message=$_POST['message'];
                        $email=$_POST['email'];
                        $subject=$_POST['subject'];
                       $ref_id=$_POST['ref_id'];
                        $path="user_contact/".$_FILES['img']['name'];

                       if (move_uploaded_file($image,$path)) {
                         // code...
                                                   //echo"<script>alert('image');</script>";
                       }

                       
                       

                        $sql1="INSERT INTO `user_contact` ( `image`, `username`, `message`, `email` ,`subject`, `ref_id`) VALUES ( '$path', ' $username',  '$message','$email','$subject','$ref_id')";
                        $qry=mysqli_query($con,$sql1);
                        if($qry){
                            echo"<script>alert('Review is send sucessfully.');</script>";
                            
                      }
                      else
                      {
                        echo"<script>alert('fail');</script>";
                      }

                        }
                     ?>
                

                            </div>
                        </div>
                    </section>
                        <!-- our team content -->
                    </div>
                </div>
                <!-- customer service section -->
                <div class="why-us mt-5 py-5">
                    <div class="container">
                        <div class="row">
                            <div class="col-12 col-md-12 text-center mb-5 aos-init" data-aos="fade-up" data-aos-delay="200">
                                <h4 class="display-4 mb-3 fw-bold text-color">We Are Here For You</h4>
                                <p class="font-medium theme-text-accent-two mb-0 max-1">We’d love to hear about it. Take
                                    five
                                    minutes to fill out our project form so that we can get to know you and understand
                                    your project.</p>
                            </div>
                            <div class="col-12 col-lg-4 mb-3 mb-md-0 aos-init" data-aos="fade-up" data-aos-delay="300">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <div class="d-inline-flex mb-3 p-4 rounded-circle theme-bg-white theme-box-shadow">
                                            <img src="assets/images/icons/enquiry-icon.svg" alt="enquiry-icon" class="img-fluid">
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h2 class="mb-3 fw-bold fs-6">Write to us
                                        </h2>
                                        <a href="mailto:support@flightworld.com" class="mb-0 max-1 theme-text-accent-one font-medium">Support@Bus-tick.com</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-lg-4 mb-3 mb-md-0 aos-init" data-aos="fade-down" data-aos-delay="300">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <div class="d-inline-flex mb-3 p-4 rounded-circle theme-bg-white theme-box-shadow">
                                            <img src="assets/images/icons/customer-care.svg" alt="customer-care" class="img-fluid">
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h2 class="mb-3 fw-bold fs-6">Customer Care
                                        </h2>
                                        <span class="mb-0 max-1 theme-text-accent-one font-medium">+91 011 - 1111
                                            1100</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-lg-4 mb-3 mb-md-0 aos-init" data-aos="fade-up" data-aos-delay="300">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <div class="d-inline-flex mb-3 p-4 rounded-circle theme-bg-white theme-box-shadow">
                                            <img src="assets/images/icons/office-hours.svg" alt="office-hours" class="img-fluid">
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h2 class="mb-3 fw-bold fs-6">Office Hours
                                        </h2>
                                        <span class="mb-0 max-1 theme-text-accent-one font-medium">7 days a week
                                            <br>
                                            09:00am to 5:00pm</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

        




            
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
    <!-- animation aos library -->
    <script src="assets/js/aos.js"></script>
    <script src="assets/js/main.js"></script>
    <!--Multicity form js -->
    <script src="assets/js/addCity-form.js"></script>
</body>


<!-- Mirrored from designmilitary.com/preview/html-websites/flight-world/index.html by HTTrack Website Copier/3.x [XR&CO'2017], Tue, 01 Aug 2023 09:46:57 GMT -->
</html>