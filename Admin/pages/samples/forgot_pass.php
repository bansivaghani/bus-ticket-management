<?php 
session_start();
include("../../code_part/connection.php");
?>

<!DOCTYPE php>
<php lang="en">


<!-- Mirrored from themewagon.github.io/skydash/pages/samples/login.php by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 04 Aug 2023 11:56:06 GMT -->
<!-- Added by HTTrack --><meta http-equiv="content-type" content="text/php;charset=utf-8" /><!-- /Added by HTTrack -->
<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
  <title>Bus-pulse Admin</title>
  <!-- plugins:css -->
  <link rel="stylesheet" href="../../vendors/feather/feather.css">
  <link rel="stylesheet" href="../../vendors/ti-icons/css/themify-icons.css">
  <link rel="stylesheet" href="../../vendors/css/vendo.bundle.base.css">
  <!-- endinject -->
  <!-- Plugin css for this page -->
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <link rel="stylesheet" href="../../css/vertical-layout-light/style.css">
  <!-- endinject -->
  <link rel="shortcut icon" href="../../images/favicon.png" />
</head>

<body>
  <div class="container-scroller">
    <div class="container-fluid page-body-wrapper full-page-wrapper">
      <div class="content-wrapper d-flex align-items-center auth px-0">
        <div class="row w-100 mx-0">
          <div class="col-lg-4 mx-auto">
            <div class="auth-form-light text-left py-5 px-4 px-sm-5" style="width:600px;" >
              <div class="brand-logo">
                <img src="../../images/bus2_dash.png" alt="logo">
              </div>
              <h4>Hello! let's get started</h4>
              <h6 class="font-weight-light"></h6>
              <form class="pt-3" action="" method="post" style="width:500px;">
                <div class="form-group">
                  <input type="email" name="gmail" class="form-control form-control-lg" id="exampleInputEmail1" placeholder=" Enter Email"  required="required" data-error="Name is required."></br>

                  <input type="number"  class="form-control" id="exampleInputName1" placeholder="mobile_no" fdprocessedid="dfzkwb" name="mobile_no"  required="required" data-error="Name is required."></br>

                   <input type="text" name="color" class="form-control" id="exampleInputName1" placeholder="Which is your favorite color ?" fdprocessedid="dfzkwb" required="required" data-error="Name is required.">
                
                
                </div>
                <!--<div class="form-group">
                  <input type="password" name="pass" class="form-control form-control-lg" id="exampleInputPassword1" placeholder="Password">
                </div>-->
                <div class="mt-3">

 <button type="submit" name="go" class="btn btn-block btn-primary btn-lg font-weight-medium auth-form-btn">verify
                 </button>

                 </div>
                <!--<div class="my-2 d-flex justify-content-between align-items-center">
                  <div class="form-check">
                    <label class="form-check-label text-muted">
                      <input type="checkbox" class="form-check-input">
                      Keep me signed in
                    </label>
                  </div>
                  <a href="forgot_pass.php" class="auth-link text-black">Forgot password?</a>
                </div>
                <div class="mb-2">
                  <button type="button" class="btn btn-block btn-facebook auth-form-btn">
                    <i class="ti-facebook mr-2"></i>Connect using facebook
                  </button>
                </div>
                <div class="text-center mt-4 font-weight-light">
                  Don't have an account? <a href="register.php" class="text-primary">Create</a>
                </div>-->
              </form>
            </div>
          </div>
        </div>
      </div>

      <?php 

if (isset($_POST['go'])) {

  extract($_POST);
  
  $sql="SELECT * FROM `registration` where gmail='$gmail' and mobile_no='$mobile_no' and color='$color';";
  $run=mysqli_query($con,$sql);
  $row=mysqli_fetch_assoc($run);
  $total=mysqli_num_rows($run);
  if ($total>=1) {
    $_SESSION['id']=$row['id'];
    echo("<script>window.location.href='conform.php';</script>");
  }
  else
  {
    echo("<script>alert('is not get');</script>");
  }

    
  
 
}

?>
      <!-- content-wrapper ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->
  <!-- plugins:js -->
  <script src="../../vendors/js/vendor.bundle.base.js"></script>
  <!-- endinject -->
  <!-- Plugin js for this page -->
  <!-- End plugin js for this page -->
  <!-- inject:js -->
  <script src="../../js/off-canvas.js"></script>
  <script src="../../js/hoverable-collapse.js"></script>
  <script src="../../js/template.js"></script>
  <script src="../../js/settings.js"></script>
  <script src="../../js/todolist.js"></script>
  <!-- endinject -->
</body>
<!-- Mirrored from themewagon.github.io/skydash/pages/samples/login.php by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 04 Aug 2023 11:56:06 GMT -->
</php>
