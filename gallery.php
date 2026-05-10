<!doctype html>
<html lang="en">


<!-- Mirrored from designmilitary.com/preview/html-websites/flight-world/blog.html by HTTrack Website Copier/3.x [XR&CO'2017], Tue, 01 Aug 2023 09:47:45 GMT -->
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
    <title></title>
</head>

<body>
    <!-- preloader area -->
   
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
                        <a class="navbar-brand ms-5" href="index.html"><img src="assets\images\bus_logo.png" style="height:50px; width: 200px; position: relative; right: 350px; top: -6px;"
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
                                            <i class="bi bi-currency-exchange"></i> Currency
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
                                       <!-- <div class="dropdown-toggle click-dropdown">
                                            <i class="bi bi-translate"></i> Language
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
                                <li class="nav-item">
                                    <div class="dropdown-container">
                                        <!--<div class="dropdown-toggle click-dropdown">
                                            <i class="bi bi-person-circle"></i> Account
                                        </div>
                                        <div class="dropdown-menu">
                                            <ul>
                                                <li class="nav-item"><a class="dropdown-item"
                                                        href="signin.html">Login</a></li>
                                                <li class="nav-item"><a class="dropdown-item"
                                                        href="signup.html">Register</a></li>
                                            </ul>
                                        </div>-->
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
                            <span class="fw-bold theme-text-white">Gallery - Unique Experiences</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- body section -->
        <div class="content-section">
            <!-- blog page section -->
            <section class="recom-sec theme-bg-white py-5">
                <div class="container">
                    <?php
                    include("admin/code_part/connection.php");
                    $sql="SELECT * FROM `gallery`";
                    $run=mysqli_query($con,$sql);

                    while ($row=mysqli_fetch_assoc($run))
                    {
                echo'

                    <div class="row" data-aos="fade-up" data-aos-delay="200">
                        <div class="col-12 col-md-4 mb-4">
                            <div class="position-relative theme-border-radius theme-box-shadow item-effect mh-100">
                                <div class="con theme-text-white theme-text-shadow">
                                    <h2 class="h6 fw-bold d-inline-flex border-bottom pb-2">'.$row['title'].'</h2>
                                    <span class="d-flex font-14">Get prices</span>
                                </div>
                                <img src="Admin/'.$row['image'].'" style="width:350px; height:350px;" class="img-fluid"
                                    alt="Unique Experience One" title="Unique Experience One" >
                                      <a style="background:none;">
<p style="width:350px;color:white;font-size:20px;position:relative;top:-80px;height:10px;margin:0px;padding:0px;">'.$row['description'].'</p>
                                </a>

                               
                            </div>
                            ';
                        }?>
                        </div>
                        <div class="col-12 col-md-4 mb-4">
                            <div class="position-relative theme-border-radius theme-box-shadow item-effect mh-100">
                                <div class="con theme-text-white theme-text-shadow">
                                    <h2 class="h6 fw-bold d-inline-flex border-bottom pb-2">Paris, France</h2>
                                    <span class="d-flex font-14">Get prices</span>
                                </div>
                                <img src="assets/images/unique-ex/articles02.png" class="img-fluid"
                                    alt="Unique Experience Two" title="Unique Experience Two">
                                <a href="#" class="text-center"><i class="bi bi-search"></i></a>
                            </div>
                        </div>
                        <div class="col-12 col-md-4 mb-4">
                            <div class="position-relative theme-border-radius theme-box-shadow item-effect mh-100">
                                <div class="con theme-text-white theme-text-shadow">
                                    <h2 class="h6 fw-bold d-inline-flex border-bottom pb-2">Hamburg Speicherstadt,
                                        Germany</h2>
                                    <span class="d-flex font-14">Get prices</span>
                                </div>
                                <img src="assets/images/unique-ex/articles03.png" class="img-fluid"
                                    alt="Unique Experience Three" title="Unique Experience Three">
                                <a href="#" class="text-center"><i class="bi bi-search"></i></a>
                            </div>
                        </div>
                        <div class="col-12 col-md-4 mb-4">
                            <div class="position-relative theme-border-radius theme-box-shadow item-effect mh-100">
                                <div class="con theme-text-white theme-text-shadow">
                                    <h2 class="h6 fw-bold d-inline-flex border-bottom pb-2">London, England</h2>
                                    <span class="d-flex font-14">Get prices</span>
                                </div>
                                <img src="assets/images/unique-ex/articles04.png" class="img-fluid"
                                    alt="Unique Experience Four" title="Unique Experience Four">
                                <a href="#" class="text-center"><i class="bi bi-search"></i></a>
                            </div>
                        </div>
                        <div class="col-12 col-md-4 mb-4">
                            <div class="position-relative theme-border-radius theme-box-shadow item-effect mh-100">
                                <div class="con theme-text-white theme-text-shadow">
                                    <h2 class="h6 fw-bold d-inline-flex border-bottom pb-2">Budapest, Hungary</h2>
                                    <span class="d-flex font-14">Get prices</span>
                                </div>
                                <img src="assets/images/unique-ex/articles05.png" class="img-fluid"
                                    alt="Unique Experience Five" title="Unique Experience Five">
                                <a href="#" class="text-center"><i class="bi bi-search"></i></a>
                            </div>
                        </div>
                        <div class="col-12 col-md-4 mb-4">
                            <div class="position-relative theme-border-radius theme-box-shadow item-effect mh-100">
                                <div class="con theme-text-white theme-text-shadow">
                                    <h2 class="h6 fw-bold d-inline-flex border-bottom pb-2">Bangkok, Thailand</h2>
                                    <span class="d-flex font-14">Get prices</span>
                                </div>
                                <img src="assets/images/unique-ex/articles06.png" class="img-fluid"
                                    alt="Unique Experience Six" title="Unique Experience Six">
                                <a href="#" class="text-center"><i class="bi bi-search"></i></a>
                            </div>
                        </div>
                        <!-- repetable -->
                        <div class="col-12 col-md-4 mb-4">
                            <div class="position-relative theme-border-radius theme-box-shadow item-effect mh-100">
                                <div class="con theme-text-white theme-text-shadow">
                                    <h2 class="h6 fw-bold d-inline-flex border-bottom pb-2">Machu Picchu, Peru</h2>
                                    <span class="d-flex font-14">Get prices</span>
                                </div>
                                <img src="assets/images/unique-ex/articles07.png" class="img-fluid"
                                    alt="Unique Experience Six" title="Unique Experience Six">
                                <a href="#" class="text-center"><i class="bi bi-search"></i></a>
                            </div>
                        </div>
                        <!-- repetable -->
                        <div class="col-12 col-md-4 mb-4">
                            <div class="position-relative theme-border-radius theme-box-shadow item-effect mh-100">
                                <div class="con theme-text-white theme-text-shadow">
                                    <h2 class="h6 fw-bold d-inline-flex border-bottom pb-2">Safari, Africa</h2>
                                    <span class="d-flex font-14">Get prices</span>
                                </div>
                                <img src="assets/images/unique-ex/articles08.png" class="img-fluid"
                                    alt="Unique Experience Six" title="Unique Experience Six">
                                <a href="#" class="text-center"><i class="bi bi-search"></i></a>
                            </div>
                        </div>
                        <!-- repetable -->
                        <div class="col-12 col-md-4 mb-4">
                            <div class="position-relative theme-border-radius theme-box-shadow item-effect mh-100">
                                <div class="con theme-text-white theme-text-shadow">
                                    <h2 class="h6 fw-bold d-inline-flex border-bottom pb-2">Paris, France</h2>
                                    <span class="d-flex font-14">Get prices</span>
                                </div>
                                <img src="assets/images/unique-ex/articles09.png" class="img-fluid"
                                    alt="Unique Experience Six" title="Unique Experience Six">
                                <a href="#" class="text-center"><i class="bi bi-search"></i></a>
                            </div>
                        </div><!-- repetable -->
                        <div class="col-12 col-md-4 mb-4">
                            <div class="position-relative theme-border-radius theme-box-shadow item-effect mh-100">
                                <div class="con theme-text-white theme-text-shadow">
                                    <h2 class="h6 fw-bold d-inline-flex border-bottom pb-2">Rainforest, Brazil</h2>
                                    <span class="d-flex font-14">Get prices</span>
                                </div>
                                <img src="assets/images/unique-ex/articles10.png" class="img-fluid"
                                    alt="Unique Experience Six" title="Unique Experience Six">
                                <a href="#" class="text-center"><i class="bi bi-search"></i></a>
                            </div>
                        </div><!-- repetable -->
                        <div class="col-12 col-md-4 mb-4">
                            <div class="position-relative theme-border-radius theme-box-shadow item-effect mh-100">
                                <div class="con theme-text-white theme-text-shadow">
                                    <h2 class="h6 fw-bold d-inline-flex border-bottom pb-2">Santorini, Greece</h2>
                                    <span class="d-flex font-14">Get prices</span>
                                </div>
                                <img src="assets/images/unique-ex/articles11.png" class="img-fluid"
                                    alt="Unique Experience Six" title="Unique Experience Six">
                                <a href="#" class="text-center"><i class="bi bi-search"></i></a>
                            </div>
                        </div><!-- repetable -->
                        <div class="col-12 col-md-4 mb-4">
                            <div class="position-relative theme-border-radius theme-box-shadow item-effect mh-100">
                                <div class="con theme-text-white theme-text-shadow">
                                    <h2 class="h6 fw-bold d-inline-flex border-bottom pb-2">Bali, Indonesia</h2>
                                    <span class="d-flex font-14">Get prices</span>
                                </div>
                                <img src="assets/images/unique-ex/articles12.png" class="img-fluid"
                                    alt="Unique Experience Six" title="Unique Experience">
                                <a href="#" class="text-center"><i class="bi bi-search"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="row" data-aos="fade-up" data-aos-delay="300">
                        <div class="col-12 mt-5">
                            <nav aria-label="Page navigation example">
                                <ul class="pagination justify-content-center">
                                    <li class="page-item disabled">
                                        <a class="page-link" href="blog.html" tabindex="-1"><i
                                                class="bi bi-arrow-left"></i></a>
                                    </li>
                                    <li class="page-item"><a class="page-link" href="#">1</a></li>
                                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                                    <li class="page-item">
                                        <a class="page-link" href="#"><i class="bi bi-arrow-right"></i></a>
                                    </li>
                                </ul>
                            </nav>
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
    <script src="cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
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


<!-- Mirrored from designmilitary.com/preview/html-websites/flight-world/blog.html by HTTrack Website Copier/3.x [XR&CO'2017], Tue, 01 Aug 2023 09:47:55 GMT -->
</html>