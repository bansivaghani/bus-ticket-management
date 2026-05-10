<!doctype html>
<html lang="en">


<!-- Mirrored from designmilitary.com/preview/html-websites/flight-world/about.html by HTTrack Website Copier/3.x [XR&CO'2017], Tue, 01 Aug 2023 09:47:31 GMT -->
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
    <title>Flight World - About Us Page</title>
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
                            <!--left side menu section-->
                            <?php 
                            include("code_part/navbar.php");
                            ?>
                           
                        </div>
                    </div>
                    <nav class="navbar navbar-expand-md navbar-light py-0 px-0">
                        <a class="navbar-brand ms-5" href="index.html"><img src="assets/images/logo1.png" style="width: 180px;" 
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
                            <span class="fw-bold theme-text-white">About Us</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- body section -->
        <div class="content-section">
            <!-- flight result page - oneway start -->
            <section class="theme-bg-white pt-5">
                <div class="container">
                    <div class="row">
                        <div class="col-12 col-md-2 mb-4 mb-md-0 aos-init aos-animate" data-aos="fade-up">
                            <div class="d-flex flex-column theme-border-radius theme-bg-white theme-box-shadow">
                                <a href="#about" class="border-bottom p-4 theme-text-accent-one">Company</a>
                                <a href="#our-team" class="border-bottom p-4 theme-text-accent-one">Team</a>
                                <a href="#why-us" class="border-bottom p-4 theme-text-accent-one">Why Us</a>
                            </div>
                        </div>
                        <div class="col-12 col-md-10 aos-init aos-animate" id="about" data-aos="fade-up" data-aos-delay="200">
                            <h2 class="fs-2 mb-3">About Bus World
                            </h2>
                            <p class="mb-3 theme-text-accent-two font-medium lh-lg">Bus World is a renowned name in the Travel industry since 1982,the promoter Mr. Rajesh Bansal was born and brought up in Mount Abu. As he has a great attachment with his motherland, he has started different tour packages to Mount Abu, From Ahmedabad & Baroda city of Gujarat State.

providing different tour packages for Hill station Mount Abu, many wonderful cities of Gujrat like Surat,  Gandhinagar along with providing comfortable journey to many business hubs like mahesana, Rajkot, Junagadh and places of religious importance like Somnath, Dwarka and Ambaji.
                                <br>
                                <br>
                                Bus World basically deals with a fleet of 70+ LUXURY buses including Premium multi axle, Ashok Leyland and TATA buses with a wide variety of comfortable coaches like A/C Sleeper, A/C seater, A/C Semi-sleeper, Non A/C Seating and Sleeper etc. We strive to provide a stress free journey equipped with all luxurious amenities like reading lights, charging points, blankets .etc and all safety equipments like Emergency exit , fire extinguisher, central TV and track my bus enabled with GPS System
                                <br>
                                <br>
                                </p>
                        </div>
                        <div class="col-12 col-md-12 mt-4 aos-init aos-animate" data-aos="fade-down" data-aos-delay="300">
                            <img src="assets/images/about-us-bg.jpg" alt="about us" class="img-fluid w-100">
                        </div>
                        <div class="col-12 col-md-6 mt-5 align-self-center aos-init aos-animate" data-aos="fade-up" data-aos-delay="300">
                            <p class="company-qotes fst-italic">Our work does make sense
                                only if it is a faithful witness
                                of his time.
                                <span class="d-flex mt-5 font-medium">John Doe - Director</span>
                            </p>

                        </div>
                        <!-- team meeting collarge -->
                        <div class="col-12 col-md-6 mt-5 aos-init aos-animate" data-aos="fade-down" data-aos-delay="400">
                            <img src="assets\images\b1.jpeg" alt="about us" class="img-fluid w-100 about-pic">
                        </div>
                        <!-- team picture collarge -->
                       <div class="col-12 col-md-6 mt-5 aos-init aos-animate" data-aos="fade-down" data-aos-delay="400">
                            <img src="assets\images\acbus.png" alt="" class="img-fluid w-100 about-pic">
                        </div>
                         <!-- our team content -->
                        <div class="col-12 col-md-6 mt-5 align-self-center aos-init aos-animate" id="our-team" data-aos="fade-down" data-aos-delay="300">
                            
                            <p class="mb-3 theme-text-accent-two font-medium lh-lg">Our company caters to all the upcoming needs of the customers and works eco-friendly. Bus World is committed towards the punctuality of the trip and hence value for the time of every customer. Bus World have one of the most professional staff in the industry divided within several departments to cooperate with the customers and generate necessary solutions towards every complaint and feedback by our customer. We value the feedback of our customers and also reward cashbacks to our regular customers.
                                <br><br>
                                Our buses go on general check up every month to ensure the bus can provide the most during the trip. Our drivers are properly groomed during the journey with the assigned uniform, properly shined shoes, haircut and a smile on face. To enhance the quality of service we also organise quarterly driver’s training programme which aims to sort out all the minor mistakes by the drivers during any trip.
                                 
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
                </div>
                <!-- why us section -->
                <div class="why-us mt-5 py-5 theme-bg-accent-three" id="why-us">
                    <div class="container">
                        <div class="row">
                            <div class="col-12 col-md-12 text-center mb-5 aos-init aos-animate" data-aos="fade-up" data-aos-delay="500">
                                <h4 class="mb-3 fs-2">Why Bus World</h4>
                                <p class="mb-0 max-1 theme-text-accent-two">Working at Bus World is bound to be one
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


<!-- Mirrored from designmilitary.com/preview/html-websites/flight-world/about.html by HTTrack Website Copier/3.x [XR&CO'2017], Tue, 01 Aug 2023 09:47:40 GMT -->
</html>