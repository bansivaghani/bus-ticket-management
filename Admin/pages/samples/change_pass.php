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
              <h4>Change Your Passowrd</h4>
              <h6 class="font-weight-light"></h6>
              <form class="pt-3" action="" method="post" style="width:500px;">
                <div class="form-group">

                  <div class="form-group">

                <div class="form-group">
                  <input type="password" name="old" class="form-control form-control-lg" id="exampleInputPassword1" placeholder="Enter Your Old Password" required="required" data-error="Name is required.">
                </div>
                                <div class="form-group">
                  <input type="password" name="new" class="form-control form-control-lg" id="exampleInputPassword1" placeholder="New Password" required="required" data-error="Name is required.">
                </div>
                <div class="form-group">
                  <input type="password" name="con" class="form-control form-control-lg" id="exampleInputPassword1" placeholder="Confirm Password" required="required" data-error="Name is required.">
                </div>
                <div class="mt-3">

 <button type="submit" name="submit" class="btn btn-block btn-primary btn-lg font-weight-medium auth-form-btn">SUBMIT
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

if (isset($_POST['submit'])) {
$old=$_POST['old'];
$new=$_POST['new'];
$con1=$_POST['con'];
$ac=$_SESSION['password'];
$gmail=$_SESSION['gmail'];
if ($old==$ac and $new==$con1) {
  // code...

  $sql="UPDATE `registration` SET `password` = '$new' WHERE `registration`.`gmail` = '$gmail';";
  $run=mysqli_query($con,$sql);

  if ($run) {
   echo"<script>alert('Change password is send sucessfully');</script>";
       echo "<script>
window.location.href='../../';
       </script>";
  }
     
 

}
 else
  {
    echo"<script>alert('password is not match');</script>";
  }




 
}
       //  include("code_part/connection.php");

//$sql="SELECT * FROM `schedule`";
//$run=mysqli_query($con,$sql);

//$row=mysqli_fetch_assoc($run);
//if (isset($_POST['submit'])) {
  

     //  include("../../code_part/connection.php");
//$gmail=$_POST['gmail'];
//$pass=$_POST['pass'];
//$sql="SELECT * FROM `registration`;";
//$run=mysqli_query($con,$sql);

//while($row=mysqli_fetch_assoc($run)) {
   
 
//if ($row['gmail']==$gmail and $row['password']==$pass) {
  //$_SESSION['gmail']=$gmail;
  //$_SESSION['password']=$pass;
  
 // echo "<script>window.location.href='../../';</script>"; 
//}else
//{
  //echo "<script>alert('not mech gamil password');</script>"; 
//}
//}
 
//}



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
