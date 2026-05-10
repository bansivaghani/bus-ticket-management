<!doctype html>
<html lang="en">


<!-- Mirrored from designmilitary.com/preview/html-websites/flight-world/flight-listing-oneway.html by HTTrack Website Copier/3.x [XR&CO'2017], Tue, 01 Aug 2023 09:47:55 GMT -->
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
    <title>FlightWorld - Flight Listing - Oneway</title>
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
                            include("code_part/navbar.php"); 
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
            <!-- modify search engine flight-->
            <div class="flight-search">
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
                        <li class="nav-item">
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
                        </li>
                    </ul>
                    <!-- Tab content -->
                    <div class="tab-content">
                        <!-- oneway search -->
                        <div id="oneway" class="tab-pane active">
                            <div class="row">
                                <div class="col-12">
                                    <div class="search-pan row mx-0 theme-border-radius">
                                        <div class="col-12 col-lg-4 col-xl-2 ps-0 mb-2 mb-xl-0 pe-0 pe-lg-2">
                                            <div class="form-group">
                                                <i class="bi bi-geo-alt-fill position-absolute h2 icon-pos"></i>
                                                <input type="text" class="form-control ps-5" id="onewayOrigin"
                                                    placeholder="Origin">
                                                <button class="pos-swap"><i
                                                        class="bi bi-arrow-left-right pl-1"></i></button>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-4 col-xl-2 ps-0 mb-2 mb-xl-0 pe-0 pe-lg-2">
                                            <div class="form-group">
                                                <i class="bi bi-geo-alt-fill position-absolute h2 icon-pos"></i>
                                                <input type="text" class="form-control ps-5" id="onewayDestination"
                                                    placeholder="Destination">
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-4 col-xl-3 ps-0 mb-2 mb-xl-0 pe-0 pe-lg-0 pe-xl-2">
                                            <div class="form-control form-group d-flex">
                                                <i class="bi bi-calendar3 position-absolute h2 icon-pos"></i>
                                                <span class="dep-date-input">
                                                    <input type="text" class="cal-input" placeholder="Depart Date"
                                                        id="datepicker">
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6 col-xl-3 ps-0 mb-2 mb-lg-0 mb-xl-0 pe-0 pe-lg-2">
                                            <div class="dropdown" id="myDD">
                                                <button class="dropdown-toggle form-control" type="button"
                                                    id="travellerInfoOneway" data-bs-toggle="dropdown"
                                                    aria-expanded="false">
                                                    <i
                                                        class="bi bi-person-lines-fill position-absolute h2 icon-pos"></i>
                                                    <span class="text-truncate">1 Traveller(s), Economy </span>
                                                </button>
                                                <div class="dropdown-menu" aria-labelledby="travellerInfoOneway">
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
                                                onclick="window.location.href='flight-listing-oneway.html';">
                                                <span class="fw-bold">Search</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 mt-4">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="form-check-inline">
                                                <label class="check-wrap">Refundable Flights
                                                    <input type="checkbox">
                                                    <span class="checkmark"></span> </label>
                                            </div>
                                            <div class="form-check-inline">
                                                <label class="check-wrap"> Non Stop Flights
                                                    <input type="checkbox">
                                                    <span class="checkmark"></span> </label>
                                            </div>
                                            <div class="form-check-inline">
                                                <label class="check-wrap"> GDS Special Return
                                                    <input type="checkbox">
                                                    <span class="checkmark"></span> </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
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
                                                onclick="window.location.href='flight-listing-round-trip.html';">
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
                                            <div class="row mt-0 mt-md-0 mt-lg-0 mt-xl-2">
                                                <div class="col-12 col-lg-4 col-xl-3 ps-0 mb-2 mb-xl-0 pe-0 pe-lg-2">
                                                    <div class="form-group">
                                                        <i class="bi bi-geo-alt-fill position-absolute h2 icon-pos"></i>
                                                        <input type="text" class="form-control ps-5" id="multiOrigin2"
                                                            placeholder="Origin">
                                                    </div>
                                                </div>
                                                <div class="col-12 col-lg-4 col-xl-3 ps-0 mb-2 mb-xl-0 pe-0 pe-lg-2">
                                                    <div class="form-group">
                                                        <i class="bi bi-geo-alt-fill position-absolute h2 icon-pos"></i>
                                                        <input type="text" class="form-control ps-5"
                                                            id="multiDestination2" placeholder="Destination">
                                                    </div>
                                                </div>
                                                <div
                                                    class="col-12 col-lg-4 col-xl-2 ps-0 mb-2 mb-xl-0 pe-0 pe-lg-0 pe-xl-2">
                                                    <div class="form-control form-group d-flex">
                                                        <i class="bi bi-calendar3 position-absolute h2 icon-pos"></i>
                                                        <span class="dep-date-input">
                                                            <input type="text" class="cal-input"
                                                                placeholder="Depart Date" id="datepicker4">
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-lg-12 col-xl-4 px-0">
                                                    <div class="row">
                                                        <div
                                                            class="col-12 col-lg-6 col-xl-7 mb-2 mb-md-2 mb-lg-0 d-flex justify-content-center align-items-center">
                                                            <button type="submit" class="btn btn-light" id="add-button">
                                                                <span class="fw-bold">+ Add City</span> </button>
                                                            <button type="submit" class="btn" id="remove-button"> <span
                                                                    class="fw-bold">Close</span> </button>
                                                        </div>
                                                        <div class="col-12 col-lg-6 col-xl-5">
                                                            <button type="submit" class="btn btn-search"
                                                                onclick="window.location.href='flight-listing-multicity.html';">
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
        </div>
        <!-- body section -->
        <!-- filter section -->
        <div class="filter-sec py-2">
            <div class="container">
                <div class="d-flex justify-content-between">
                    <div class="fw-bold"><i class="bi bi-funnel pe-2"></i>Filters</div>
                    <div>
                        <a class="btn flt-btn" data-bs-toggle="collapse" href="#collapseExample" role="button"
                            aria-expanded="false" aria-controls="collapseExample">Reset All
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="border-bottom theme-bg-white">
            <div class="container">
                <div class="collapse show" id="collapseExample">
                    <div class="row mb-3 pb-2 border-bottom">
                        <!--<div class="col-12 col-md-3 col-lg-2 py-2 border-end"><span class="d-flex mb-3">Bus type</span>
                            <div class="price-range-slider">
                                <p class="range-value">
                                    <input type="text" id="amount" readonly>
                                </p>
                                <div id="slider-range" class="range-bar"></div>
                            </div>
                        </div>-->
                        <div class="col-12 col-md-3 col-lg-3 py-2 border-end">
                            
                            <span class="d-flex mb-3 fw-bold">Bus type</span>
                            <ul>
                                <li class="d-flex justify-content-between">
                                    <div class="form-check-inline">
                                        <label class="check-wrap">AC
                                            <input type="checkbox"><span class="checkmark"></span>
                                        </label>
                                    </div>
                                </li>
                                    <div class="pull-right">
                                        <div class="form-check-inline">
                                            <label class="check-wrap">NON AC
                                                <input type="checkbox"><span class="checkmark"></span>
                                            </label>
                                        </div>
                                    </div>
                                </li>
                                <li class="d-flex justify-content-between">
                                    <div class="form-check-inline">
                                        <label class="check-wrap">VOLVO
                                            <input type="checkbox"><span class="checkmark"></span>
                                        </label>
                                    </div>
                                   <!-- <div class="pull-right">
                                        <div class="form-check-inline">
                                            <label class="check-wrap">6AM-12 Noon
                                                <input type="checkbox"><span class="checkmark"></span>
                                            </label>
                                        </div>
                                    </div>-->
                                </li>
                            </ul>
                        </div>
                        <div class="col-12 col-md-3 col-lg-3 py-3 border-end">
                            <span class="d-flex mb-3 fw-bold">Seating Type</span>
                                                       <ul>
                                <li class="d-flex justify-content-between">
                                    <div class="form-check-inline">
                                        <label class="check-wrap">Sleeper
                                            <input type="checkbox"><span class="checkmark"></span>
                                        </label>
                                    </div>
                                </li>
                                    <div class="pull-right">
                                        <div class="form-check-inline">
                                            <label class="check-wrap">Single seating
                                                <input type="checkbox"><span class="checkmark"></span>
                                            </label>
                                        </div>
                                    </div>
                                </li>
                               <!-- <li class="d-flex justify-content-between">
                                    <div class="form-check-inline">
                                        <label class="check-wrap">After 6PM
                                            <input type="checkbox"><span class="checkmark"></span>
                                        </label>
                                    </div>
                                    <div class="pull-right">
                                        <div class="form-check-inline">
                                            <label class="check-wrap">6AM-12 Noon
                                                <input type="checkbox"><span class="checkmark"></span>
                                            </label>
                                        </div>
                                    </div>
                                </li>-->
                            </ul>
                        </div>
                        <!--<div class="col-12 col-md-3 col-lg-2 border-end">
                            <span class="d-flex mb-3">Timing</span>
                            <div class="price-range-slider">
                                <p class="range-value">
                                    <input type="text" id="duration" readonly>
                                </p>
                                <div id="duration-range" class="range-bar"></div>
                            </div>
                        </div>-->
                <style type="text/css">
                    .xyz> ul li
                        {
                            display: inline-block;
                         }
                            .timing{
                                background-color: #fff;
                                padding: 10px;
                                border: 1px solid black;
                            }
                            .t{
                                font-size: 15px;
                            }
                        </style>
                        <div class="col-12 col-md-3 col-lg-2 py-2 xyz" style="width:650px;">
                            <span class="d-flex mb-3 fw-bold">Timing</span>
                            <ul>
                                <li>
                                    <div class="form-check-inline timing">
                                        <label class="check-wrap">5 AM TO 12 AM
                                            <input type="checkbox"><span class="checkmark"></span>
                                        </label>
                                    </div>
                                    <label class="check-wrap t">Morning</label>
                                </li>
                                <li>
                                    <div class="form-check-inline timing">
                                        <label class="check-wrap">12 PM TO 5 PM
                                            <input type="checkbox"><span class="checkmark"></span>
                                        </label>
                                    </div>
                                    <label class="check-wrap t">Afternoon</label>
                                </li>
                                <li>
                                    <div class="form-check-inline timing">
                                        <label class="check-wrap">5 PM TO 10 PM
                                            <input type="checkbox"><span class="checkmark"></span>
                                        </label>
                                    </div>
                                    <label class="check-wrap t">Evening</label>
                                </li>
                                <li>
                                    <div class="form-check-inline timing">
                                        <label class="check-wrap">10 PM TO 5 PM
                                            <input type="checkbox"><span class="checkmark"></span>
                                        </label>
                                    </div>
                                    <label class="check-wrap t">Overnight</label>
                                </li>
                            </ul>
                        </div>
                    </div>

                   <!-- <div class="row mb-3">
                        <div class="col-12 col-md-3 py-2 border-end">
                            <span class="d-flex mb-3">Fare Type</span>
                            <ul>
                                <li>
                                    <div class="form-check-inline">
                                        <label class="check-wrap">Refundable Fares Only
                                            <input type="checkbox"><span class="checkmark"></span>
                                        </label>
                                    </div>
                                </li>
                                <li>
                                    <div class="form-check-inline">
                                        <label class="check-wrap">Nonfundable Fares
                                            <input type="checkbox"><span class="checkmark"></span>
                                        </label>
                                    </div>
                                </li>
                                <li>
                                    <div class="form-check-inline">
                                        <label class="check-wrap">Partially refundable
                                            <input type="checkbox"><span class="checkmark"></span>
                                        </label>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <div class="col-12 col-md-3 py-2 border-end">
                            <span class="d-flex mb-3">Fare Category</span>
                            <ul>
                                <li>
                                    <div class="form-check-inline">
                                        <label class="check-wrap">Retail
                                            <input type="checkbox"><span class="checkmark"></span>
                                        </label>
                                    </div>
                                </li>
                                <li>
                                    <div class="form-check-inline">
                                        <label class="check-wrap">Special Return Fare
                                            <input type="checkbox"><span class="checkmark"></span>
                                        </label>
                                    </div>
                                </li>
                                <li>
                                    <div class="form-check-inline">
                                        <label class="check-wrap">Flexi
                                            <input type="checkbox"><span class="checkmark"></span>
                                        </label>
                                    </div>
                                </li>
                                <li>
                                    <div class="form-check-inline">
                                        <label class="check-wrap">SME
                                            <input type="checkbox"><span class="checkmark"></span>
                                        </label>
                                    </div>
                                </li>
                                <li>
                                    <div class="form-check-inline">
                                        <label class="check-wrap">Business
                                            <input type="checkbox"><span class="checkmark"></span>
                                        </label>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <div class="col-12 col-md-4 py-2">
                            <span class="d-flex mb-3">Airlines</span>
                            <ul class="d-flex flex-wrap justify-content-between">
                                <li class="w-50">
                                    <div class="form-check-inline">
                                        <label class="check-wrap">Spicejet<br>
                                            <i class="fa fa-rupee"></i> 4288 onwards
                                            <input type="checkbox"><span class="checkmark"></span>
                                        </label>
                                    </div>
                                </li>
                                <li class="w-50">
                                    <div class="form-check-inline">
                                        <label class="check-wrap">Goair<br>
                                            <i class="fa fa-rupee"></i> 4240 onwards
                                            <input type="checkbox"><span class="checkmark"></span>
                                        </label>
                                    </div>
                                </li>
                                <li class="w-50">
                                    <div class="form-check-inline">
                                        <label class="check-wrap">IndiGo<br>
                                            <i class="fa fa-rupee"></i> 4494 onwards
                                            <input type="checkbox"><span class="checkmark"></span>
                                        </label>
                                    </div>
                                </li>
                                <li class="w-50">
                                    <div class="form-check-inline">
                                        <label class="check-wrap">Vistara<br>
                                            <i class="fa fa-rupee"></i> 3065 onwards
                                            <input type="checkbox"><span class="checkmark"></span>
                                        </label>
                                    </div>
                                </li>
                                <li class="w-50">
                                    <div class="form-check-inline">
                                        <label class="check-wrap">Air India<br>
                       -                     <i class="fa fa-rupee"></i> 5779 onwards
                                            <input type="checkbox"><span class="checkmark"></span>
                                        </label>
                                    </div>
                                </li>
                                <li class="w-50">
                                    <div class="form-check-inline">
                                        <label class="check-wrap">Jet Airways<br>
                                            <i class="fa fa-rupee"></i> 9055 onwards
                                            <input type="checkbox"><span class="checkmark"></span>
                                        </label>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <div class="col-12 col-md-2 align-self-end">
                            <button type="submit" class="btn btn-light">
                                <span class="fw-bold">Reset</span>
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <span class="fw-bold">Apply</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>-->

        <div class="content-section">
            <!-- flight result page - oneway start -->
            <div class="srp py-2">
                <div class="container">


                    <div class="row">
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
                    </div>


                    <div class="row">
                        <div class="col-12 mb-3">
                            <div class="row">
                                <div class="col-12 col-md-12 d-none d-md-block">
                                    <div class="row g-0 border theme-border-radius p-2 theme-bg-accent-three">
                                        <div class="col-md-3">
                                            <span class="font-small fw-bold">Airline</span>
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
                                    <button class="btn w-100 border theme-border-radius p-2 theme-bg-accent-three"
                                        type="button">
                                        <i class="bi bi-sliders me-2"></i><span class="visible-xs font-medium">Sort
                                            Depart</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>



                    <div class="row">
                        <div class="col-12 mb-3" data-aos="fade-up">
                            <div
                                class="row g-0 border theme-border-radius theme-box-shadow p-2 align-items-center theme-bg-white">
                                <div class="col-12 col-md-3">
                                    <div class="d-flex">
                                        <div>
                                            <img src="assets/images/icons/6E.jpg" class="img-fluid theme-border-radius"
                                                alt="Indigo" title="airline Indigo">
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
                                    <button type="submit" class="btn-select btn btn-effect"
                                        onclick="window.location.href='review-booking.php';">
                                        <span class="font-small">Select</span>
                                    </button>
                                </div>
                            </div>
                        </div>


                        <!-- repetable -->
                        <div class="col-12 mb-3" data-aos="fade-up" data-aos-delay="300">
                            <div
                                class="row g-0 border theme-border-radius theme-box-shadow p-2 align-items-center theme-bg-white">
                                <div class="col-12 col-md-3">
                                    <div class="d-flex">
                                        <div>
                                            <img src="assets/images/icons/airasia.jpg"
                                                class="img-fluid theme-border-radius" alt="airasia"
                                                title="airline airasia">
                                        </div>
                                        <div class="d-flex flex-column ms-2">
                                            <span class="font-small d-inline-flex mb-0 align-middle">Airasia
                                            </span>
                                            <span class="font-small d-inline-flex mb-0 align-middle">AE - 315</span>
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
                                    <button type="submit" class="btn-select btn btn-effect"
                                        onclick="window.location.href='review-booking.php';">
                                        <span class="font-small">Select</span>
                                    </button>
                                </div>
                            </div>
                        </div>


                        <!-- repetable -->
                        <div class="col-12 mb-3" data-aos="fade-up" data-aos-delay="300">
                            <div
                                class="row g-0 border theme-border-radius theme-box-shadow p-2 align-items-center theme-bg-white">
                                <div class="col-12 col-md-3">
                                    <div class="d-flex">
                                        <div>
                                            <img src="assets/images/icons/spicejet.jpg"
                                                class="img-fluid theme-border-radius" alt="spicejet"
                                                title="airline spicejet">
                                        </div>
                                        <div class="d-flex flex-column ms-2">
                                            <span class="font-small d-inline-flex mb-0 align-middle">Spicejet
                                            </span>
                                            <span class="font-small d-inline-flex mb-0 align-middle">SP - 315</span>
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
                                    <button type="submit" class="btn-select btn btn-effect"
                                        onclick="window.location.href='review-booking.php';">
                                        <span class="font-small">Select</span>
                                    </button>
                                </div>
                            </div>
                        </div>



<div class="row">
                        <div class="col-12 my-2">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="fw-bold">Bhavnagar<i class="bi bi-arrow-right mx-2"></i>surat
                                    </div>
                                    <div class="mb-1 font-small">Sun, Mar 30</div>
                                </div>
                                <div>
                                    <span class="font-small">Showing 118 of 118 flights.</span>
                                </div>
                            </div>
                        </div>
                    </div>


                        <!-- repetable -->

                        <div class="col-12 mb-3" data-aos="fade-up" data-aos-delay="300">
                            <div
                                class="row g-0 border theme-border-radius theme-box-shadow p-2 align-items-center theme-bg-white">
                                <div class="col-12 col-md-3">
                                    <div class="d-flex">
                                        <div>
                                            <img src="assets/images/icons/vistara.jpg"
                                                class="img-fluid theme-border-radius" alt="vistara"
                                                title="airline vistara">
                                        </div>
                                        <div class="d-flex flex-column ms-2">
                                            <span class="font-small d-inline-flex mb-0 align-middle">Vistara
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
                                    <button type="submit" class="btn-select btn btn-effect"
                                        onclick="window.location.href='review-booking.php';">
                                        <span class="font-small">Select</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <!-- repetable -->
                        <div class="col-12 mb-3" data-aos="fade-up" data-aos-delay="300">
                            <div
                                class="row g-0 border theme-border-radius theme-box-shadow p-2 align-items-center theme-bg-white">
                                <div class="col-12 col-md-3">
                                    <div class="d-flex">
                                        <div>
                                            <img src="assets/images/icons/thaiAir.jpg"
                                                class="img-fluid theme-border-radius" alt="thaiAir"
                                                title="airline thaiAir">
                                        </div>
                                        <div class="d-flex flex-column ms-2">
                                            <span class="font-small d-inline-flex mb-0 align-middle">ThaiAir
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
                                    <button type="submit" class="btn-select btn btn-effect"
                                        onclick="window.location.href='review-booking.php';">
                                        <span class="font-small">Select</span>
                                    </button>
                                </div>
                            </div>
                        </div>


                        <!-- repetable -->
                        <div class="col-12 mb-3" data-aos="fade-up" data-aos-delay="300">
                            <div
                                class="row g-0 border theme-border-radius theme-box-shadow p-2 align-items-center theme-bg-white">
                                <div class="col-12 col-md-3">
                                    <div class="d-flex">
                                        <div>
                                            <img src="assets/images/icons/6E.jpg" class="img-fluid theme-border-radius"
                                                alt="Indigo" title="airline Indigo">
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
                                    <button type="submit" class="btn-select btn btn-effect"
                                        onclick="window.location.href='review-booking.html';">
                                        <span class="font-small">Select</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                        <div class="col-12 my-2">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="fw-bold">Ahemdabad<i class="bi bi-arrow-right mx-2"></i>Bhavngar
                                    </div>
                                    <div class="mb-1 font-small">Sun, Mar 30</div>
                                </div>
                                <div>
                                    <span class="font-small">Showing 118 of 118 flights.</span>
                                </div>
                            </div>
                        </div>
                    </div>

                        <!-- repetable -->
                        <div class="col-12 mb-3" data-aos="fade-up" data-aos-delay="300">
                            <div
                                class="row g-0 border theme-border-radius theme-box-shadow p-2 align-items-center theme-bg-white">
                                <div class="col-12 col-md-3">
                                    <div class="d-flex">
                                        <div>
                                            <img src="assets/images/icons/airasia.jpg"
                                                class="img-fluid theme-border-radius" alt="airasia"
                                                title="airline airasia">
                                        </div>
                                        <div class="d-flex flex-column ms-2">
                                            <span class="font-small d-inline-flex mb-0 align-middle">Airasia
                                            </span>
                                            <span class="font-small d-inline-flex mb-0 align-middle">AE - 315</span>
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
                                    <button type="submit" class="btn-select btn btn-effect"
                                        onclick="window.location.href='review-booking.html';">
                                        <span class="font-small">Select</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <!-- repetable -->
                        <div class="col-12 mb-3" data-aos="fade-up" data-aos-delay="300">
                            <div
                                class="row g-0 border theme-border-radius theme-box-shadow p-2 align-items-center theme-bg-white">
                                <div class="col-12 col-md-3">
                                    <div class="d-flex">
                                        <div>
                                            <img src="assets/images/icons/spicejet.jpg"
                                                class="img-fluid theme-border-radius" alt="spicejet"
                                                title="airline spicejet">
                                        </div>
                                        <div class="d-flex flex-column ms-2">
                                            <span class="font-small d-inline-flex mb-0 align-middle">Spicejet
                                            </span>
                                            <span class="font-small d-inline-flex mb-0 align-middle">SP - 315</span>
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
                                    <button type="submit" class="btn-select btn btn-effect"
                                        onclick="window.location.href='review-booking.html';">
                                        <span class="font-small">Select</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <!-- repetable -->
                        <div class="col-12 mb-3" data-aos="fade-up" data-aos-delay="300">
                            <div
                                class="row g-0 border theme-border-radius theme-box-shadow p-2 align-items-center theme-bg-white">
                                <div class="col-12 col-md-3">
                                    <div class="d-flex">
                                        <div>
                                            <img src="assets/images/icons/vistara.jpg"
                                                class="img-fluid theme-border-radius" alt="vistara"
                                                title="airline vistara">
                                        </div>
                                        <div class="d-flex flex-column ms-2">
                                            <span class="font-small d-inline-flex mb-0 align-middle">Vistara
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
                                    <button type="submit" class="btn-select btn btn-effect"
                                        onclick="window.location.href='review-booking.html';">
                                        <span class="font-small">Select</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <!-- repetable -->
                        <div class="col-12 mb-3" data-aos="fade-up" data-aos-delay="300">
                            <div
                                class="row g-0 border theme-border-radius theme-box-shadow p-2 align-items-center theme-bg-white">
                                <div class="col-12 col-md-3">
                                    <div class="d-flex">
                                        <div>
                                            <img src="assets/images/icons/thaiAir.jpg"
                                                class="img-fluid theme-border-radius" alt="thaiAir"
                                                title="airline thaiAir">
                                        </div>
                                        <div class="d-flex flex-column ms-2">
                                            <span class="font-small d-inline-flex mb-0 align-middle">ThaiAir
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
                                    <button type="submit" class="btn-select btn btn-effect"
                                        onclick="window.location.href='review-booking.html';">
                                        <span class="font-small">Select</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <!-- repetable -->
                    </div>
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
    <!-- animation aos library -->
    <script src="assets/js/aos.js"></script>
    <script src="assets/js/main.js"></script>
</body>


<!-- Mirrored from designmilitary.com/preview/html-websites/flight-world/flight-listing-oneway.html by HTTrack Website Copier/3.x [XR&CO'2017], Tue, 01 Aug 2023 09:47:56 GMT -->
</html>