<!doctype html>
<html lang="en">


<!-- Mirrored from designmilitary.com/preview/html-websites/flight-world/contact.html by HTTrack Website Copier/3.x [XR&CO'2017], Tue, 01 Aug 2023 09:47:40 GMT -->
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
    <title>BusTick - Feedback Page</title>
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
                             include("admin/code_part/connection.php");
                           ?>
                        </div>
                    </div>
                    <nav class="navbar navbar-expand-md navbar-light py-0 px-0">
                        <a class="navbar-brand ms-5" href="index.html"><img src="assets\images\bus_logo.png" style="height:50px; width: 200px; position: relative; right: 100px; top: -6px;"
                                alt="Brand Logo" title="Brand Logo" class="img-fluid"></a>
                        <button class="navbar-toggler px-1 btn rounded-0" type="button" data-bs-toggle="collapse"
                            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                            aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                            <ul class="navbar-nav ms-auto">
                               <!-- <li class="nav-item">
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
                                </li>-->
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
                            <h2><span class="fw-bold theme-text-white">Feedback</span></h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- body section -->
       <center> <div class="content-section">
            <!-- flight result page - oneway start -->
            <section class="theme-bg-white pt-5">
                <!--<div class="container">
                    <div class="row">
                        <div class="col-12 col-md-5 mb-4 mb-md-0">
                            <div class="d-flex flex-column theme-border-radius theme-bg-white theme-box-shadow">
                                <iframe
                                    src="../../../../external.html?link=https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2483.5404266061414!2d-0.12403836556756871!3d51.50330055369121!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x487604b900d26973%3A0x4291f3172409ea92!2slastminute.com%20London%20Eye!5e0!3m2!1sen!2sin!4v1662441698175!5m2!1sen!2sin"
                                    width="1000" height="800" style="border:0;" allowfullscreen="" loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                        </div>-->
                        <div class="col-12 col-md-6 offset-lg-1 align-self-center">
                            <h2 class="display-4 mb-3 fw-bold text-color">Feel Free Feedback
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
                                            <input type="date" name="post_date"
                                                class="form-control custum-input" placeholder="Your Phone"
                                                required="required" data-error="Please specify your Phone.">
                                            <label>Date</label>
                                            <div class="help-block with-errors"></div>
                                        </div>
                                        <div class="form-floating mb-4">
                                            <textarea  name="description" class="form-control custum-input"
                                                placeholder="Message" rows="4" required="required"
                                                data-error="Please, leave us a message."></textarea>
                                            <label>Comments</label>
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
                        $post_date=$_POST['post_date'];
                        $description=$_POST['description'];
                       



                        $path="Admin/images/contact/".$_FILES['img']['name'];
                        $tmp_img=$_FILES['img']['name'];
                         if (move_uploaded_file($image,$path)) {
                         // code...
                                                   //echo"<script>alert('image');</script>";
                       }


                        $sql1="INSERT INTO `feedback`(`image`, `username`, `post_date`, `description`) VALUES ('$tmp_img','$username','$post_date','$description')";
                        $qry=mysqli_query($con,$sql1);
                        if($qry){
                           
                        echo"<script>alert('Feedback is send sucessfully');</script>";
                      }
                      else
                      {
                        echo"<script>alert('fail');</script>";
                      }
 }
                     ?>
                

                            </div>
                        </div>
                        <!-- our team content -->
                    </div>
                </div></center>
                <!-- customer service section -->
                <!--<div class="why-us mt-5 py-5">
                    <div class="container">
                        <div class="row">
                            <div class="col-12 col-md-12 text-center mb-5" data-aos="fade-up" data-aos-delay="200">
                                <h4 class="display-4 mb-3 fw-bold text-color">We Are Here For You</h4>
                                <p class="font-medium theme-text-accent-two mb-0 max-1">We’d love to hear about it. Take
                                    five
                                    minutes to fill out our project form so that we can get to know you and understand
                                    your project.</p>
                            </div>
                            <div class="col-12 col-lg-4 mb-3 mb-md-0" data-aos="fade-up" data-aos-delay="300">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <div
                                            class="d-inline-flex mb-3 p-4 rounded-circle theme-bg-white theme-box-shadow">
                                            <img src="assets/images/icons/enquiry-icon.svg" alt="enquiry-icon"
                                                class="img-fluid">
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h2 class="mb-3 fw-bold fs-6">Write to us
                                        </h2>
                                        <a href="mailto:support@flightworld.com"
                                            class="mb-0 max-1 theme-text-accent-one font-medium">Support@flightworld.com</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-lg-4 mb-3 mb-md-0" data-aos="fade-down" data-aos-delay="300">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <div
                                            class="d-inline-flex mb-3 p-4 rounded-circle theme-bg-white theme-box-shadow">
                                            <img src="assets/images/icons/customer-care.svg" alt="customer-care"
                                                class="img-fluid">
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
                            <div class="col-12 col-lg-4 mb-3 mb-md-0" data-aos="fade-up" data-aos-delay="300">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <div
                                            class="d-inline-flex mb-3 p-4 rounded-circle theme-bg-white theme-box-shadow">
                                            <img src="assets/images/icons/office-hours.svg" alt="office-hours"
                                                class="img-fluid">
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
                </div>-->
            </section>


        </div>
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
    <!-- Contact Form js files -->
    <script src="assets/js/validator.min.js"></script>
    <script src="assets/js/contact.js"></script>
</body>


<!-- Mirrored from designmilitary.com/preview/html-websites/flight-world/contact.html by HTTrack Website Copier/3.x [XR&CO'2017], Tue, 01 Aug 2023 09:47:45 GMT -->
</html>