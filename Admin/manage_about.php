<?php   

session_start();

 ?>
<?php
 include("code_part/connection.php");
                    //$id=$_GET['id'];
                     $sql="SELECT * FROM `about` where id=1";
                    $run=mysqli_query($con,$sql);
                    $row=mysqli_fetch_assoc($run);
                    
                      $title=$row['title'];
                      $description=$row['description'];
                      $image1=$row['image1'];
                      $slogan=$row['slogan'];
                      $image2=$row['image2'];
                      $image3=$row['image3'];
                      $bottom_description=$row['bottom_description'];
                    
                      ?>
<!DOCTYPE html>

<html lang="en">


<!-- Mirrored from themewagon.github.io/skydash/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 04 Aug 2023 11:56:02 GMT -->
<!-- Added by HTTrack --><meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->
<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title> Bus-pulse Admin</title>
  <!-- plugins:css -->
  <link rel="stylesheet" href="vendors/feather/feather.css">
  <link rel="stylesheet" href="vendors/ti-icons/css/themify-icons.css">
  <link rel="stylesheet" href="vendors/css/vendor.bundle.base.css">
  <!-- endinject -->
  <!-- Plugin css for this page -->
  <link rel="stylesheet" href="vendors/datatables.net-bs4/dataTables.bootstrap4.css">
  <link rel="stylesheet" href="vendors/ti-icons/css/themify-icons.css">
  <link rel="stylesheet" type="text/css" href="js/select.dataTables.min.css">
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <link rel="stylesheet" href="css/vertical-layout-light/style.css">
  <!-- endinject -->
  <link rel="shortcut icon" href="images/favicon.png" />
  <style type="text/css">
    
    .navbar .navbar-brand-wrapper .navbar-brand img {
    /* max-width: 100%; */
    position: absolute;
    top: 8px;
    left: 35px;
    height: 50px;
    margin: auto;
    vertical-align: middle;
}
.navbar .navbar-brand-wrapper .brand-logo-mini img {
    width: 110px;
    /* width: calc(70px - 30px); */
    /* max-width: 100%; */
    top: 3px;
    left: 0px;
    height: 50px;
    position: absolute;
    margin: auto;
}
</style>
<style type="text/css">
  .swal-modal {
  font-family: sans-serif;
}

.swal-text {
  text-align: center;
}
.swal-button {
    background-color: #4B49AC;
    color: #fff;
    border: none;
    box-shadow: none;
    border-radius: 5px;
    font-weight: 600;
    font-size: 14px;
    padding: 10px 24px;
    margin: 0;
    cursor: pointer;
}
.swal-button:not([disabled]):hover {
    background-color: #4B49AC;
}
</style>
  <script src='https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js'></script>

</head>
<body>
  <div class="container-scroller">
    <!-- partial:partials/_navbar.html -->
    <?php
    include("code_part/profile.php");
    ?> <!-- partial -->
    <div class="container-fluid page-body-wrapper">
      <!-- partial:partials/_settings-panel.html -->
      
      <div id="right-sidebar" class="settings-panel">
        <i class="settings-close ti-close"></i>
        <ul class="nav nav-tabs border-top" id="setting-panel" role="tablist">
          <li class="nav-item">
            <a class="nav-link active" id="todo-tab" data-toggle="tab" href="#todo-section" role="tab" aria-controls="todo-section" aria-expanded="true">TO DO LIST</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" id="chats-tab" data-toggle="tab" href="#chats-section" role="tab" aria-controls="chats-section">CHATS</a>
          </li>
        </ul>
        <div class="tab-content" id="setting-content">
          <div class="tab-pane fade show active scroll-wrapper" id="todo-section" role="tabpanel" aria-labelledby="todo-section">
            <div class="add-items d-flex px-3 mb-0">
              <form class="form w-100">
                <div class="form-group d-flex">
                  <input type="text" class="form-control todo-list-input" placeholder="Add To-do">
                  <button type="submit" class="add btn btn-primary todo-list-add-btn" id="add-task">Add</button>
                </div>
              </form>
            </div>
            <div class="list-wrapper px-3">
              <ul class="d-flex flex-column-reverse todo-list">
                <li>
                  <div class="form-check">
                    <label class="form-check-label">
                      <input class="checkbox" type="checkbox">
                      Team review meeting at 3.00 PM
                    </label>
                  </div>
                  <i class="remove ti-close"></i>
                </li>
                <li>
                  <div class="form-check">
                    <label class="form-check-label">
                      <input class="checkbox" type="checkbox">
                      Prepare for presentation
                    </label>
                  </div>
                  <i class="remove ti-close"></i>
                </li>
                <li>
                  <div class="form-check">
                    <label class="form-check-label">
                      <input class="checkbox" type="checkbox">
                      Resolve all the low priority tickets due today
                    </label>
                  </div>
                  <i class="remove ti-close"></i>
                </li>
                <li class="completed">
                  <div class="form-check">
                    <label class="form-check-label">
                      <input class="checkbox" type="checkbox" checked>
                      Schedule meeting for next week
                    </label>
                  </div>
                  <i class="remove ti-close"></i>
                </li>
                <li class="completed">
                  <div class="form-check">
                    <label class="form-check-label">
                      <input class="checkbox" type="checkbox" checked>
                      Project review
                    </label>
                  </div>
                  <i class="remove ti-close"></i>
                </li>
              </ul>
            </div>
            <h4 class="px-3 text-muted mt-5 font-weight-light mb-0">Events</h4>
            <div class="events pt-4 px-3">
              <div class="wrapper d-flex mb-2">
                <i class="ti-control-record text-primary mr-2"></i>
                <span>Feb 11 2018</span>
              </div>
              <p class="mb-0 font-weight-thin text-gray">Creating component page build a js</p>
              <p class="text-gray mb-0">The total number of sessions</p>
            </div>
            <div class="events pt-4 px-3">
              <div class="wrapper d-flex mb-2">
                <i class="ti-control-record text-primary mr-2"></i>
                <span>Feb 7 2018</span>
              </div>
              <p class="mb-0 font-weight-thin text-gray">Meeting with Alisa</p>
              <p class="text-gray mb-0 ">Call Sarah Graves</p>
            </div>
          </div>
          <!-- To do section tab ends -->
          <div class="tab-pane fade" id="chats-section" role="tabpanel" aria-labelledby="chats-section">
            <div class="d-flex align-items-center justify-content-between border-bottom">
              <p class="settings-heading border-top-0 mb-3 pl-3 pt-0 border-bottom-0 pb-0">Friends</p>
              <small class="settings-heading border-top-0 mb-3 pt-0 border-bottom-0 pb-0 pr-3 font-weight-normal">See All</small>
            </div>
            <ul class="chat-list">
              <li class="list active">
                <div class="profile"><img src="images/faces/face1.jpg" alt="image"><span class="online"></span></div>
                <div class="info">
                  <p>Thomas Douglas</p>
                  <p>Available</p>
                </div>
                <small class="text-muted my-auto">19 min</small>
              </li>
              <li class="list">
                <div class="profile"><img src="images/faces/face2.jpg" alt="image"><span class="offline"></span></div>
                <div class="info">
                  <div class="wrapper d-flex">
                    <p>Catherine</p>
                  </div>
                  <p>Away</p>
                </div>
                <div class="badge badge-success badge-pill my-auto mx-2">4</div>
                <small class="text-muted my-auto">23 min</small>
              </li>
              <li class="list">
                <div class="profile"><img src="images/faces/face3.jpg" alt="image"><span class="online"></span></div>
                <div class="info">
                  <p>Daniel Russell</p>
                  <p>Available</p>
                </div>
                <small class="text-muted my-auto">14 min</small>
              </li>
              <li class="list">
                <div class="profile"><img src="images/faces/face4.jpg" alt="image"><span class="offline"></span></div>
                <div class="info">
                  <p>James Richardson</p>
                  <p>Away</p>
                </div>
                <small class="text-muted my-auto">2 min</small>
              </li>
              <li class="list">
                <div class="profile"><img src="images/faces/face5.jpg" alt="image"><span class="online"></span></div>
                <div class="info">
                  <p>Madeline Kennedy</p>
                  <p>Available</p>
                </div>
                <small class="text-muted my-auto">5 min</small>
              </li>
              <li class="list">
                <div class="profile"><img src="images/faces/face6.jpg" alt="image"><span class="online"></span></div>
                <div class="info">
                  <p>Sarah Graves</p>
                  <p>Available</p>
                </div>
                <small class="text-muted my-auto">47 min</small>
              </li>
            </ul>
          </div>
          <!-- chat tab ends -->
        </div>
      </div>
      <!-- partial -->
      <!-- partial:partials/_sidebar.html -->


      <?php
        include("code_part/nav.php");
       
      ?>    <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            <div class="col-md-12 grid-margin">
              <div class="row">
                <div class="col-12 col-xl-8 mb-4 mb-xl-0">
                 
                </div>
                
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 grid-margin stretch-card">
              <!-- <div class="card tale-bg">
                <div class="card-people mt-auto">
                  <img src="images/dashboard/people.svg" alt="people">
                  <div class="weather-info">
                    <div class="d-flex">
                      <div>
                        <h2 class="mb-0 font-weight-normal"><i class="icon-sun mr-2"></i>31<sup>C</sup></h2>
                      </div>
                      <div class="ml-2">
                        <h4 class="location font-weight-normal">Bangalore</h4>
                        <h6 class="font-weight-normal">India</h6>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div> -->
           <!--  <div class="col-md-6 grid-margin transparent">
              <div class="row">
                <div class="col-md-6 mb-4 stretch-card transparent">
                  <div class="card card-tale">
                    <div class="card-body">
                      <p class="mb-4">Today’s Bookings</p>
                      <p class="fs-30 mb-2">4006</p>
                      <p>10.00% (30 days)</p>
                    </div>
                  </div>
                </div>
                <div class="col-md-6 mb-4 stretch-card transparent">
                  <div class="card card-dark-blue">
                    <div class="card-body">
                      <p class="mb-4">Total Bookings</p>
                      <p class="fs-30 mb-2">61344</p>
                      <p>22.00% (30 days)</p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-6 mb-4 mb-lg-0 stretch-card transparent">
                  <div class="card card-light-blue">
                    <div class="card-body">
                      <p class="mb-4">Total Income</p>
                      <p class="fs-30 mb-2">34040</p>
                      <p>2.00% (30 days)</p>
                    </div>
                  </div>
                </div>
                <div class="col-md-6 stretch-card transparent">
                  <div class="card card-light-danger">
                    <div class="card-body">
                      <p class="mb-4">Number of feedback</p>
                      <p class="fs-30 mb-2">47033</p>
                      <p>0.22% (30 days)</p>
                    </div>
                  </div>
                </div>
              </div>





            --> </div>


















          </div>


          <div class="row">
            <div class="col-md-6 grid-margin stretch-card">
              

             <!--  <div class="card">
                <div class="card-body">
                  



                  <p class="card-title mb-0">Top Products</p>
                  <div class="table-responsive">
                    <table class="table table-striped table-borderless">
                      <thead>
                        <tr>
                          <th>Product</th>
                          <th>Price</th>
                          <th>Date</th>
                          <th>Status</th>
                        </tr>  
                      </thead>
                      <tbody>
                        <tr>
                          <td>Search Engine Marketing</td>
                          <td class="font-weight-bold">$362</td>
                          <td>21 Sep 2018</td>
                          <td class="font-weight-medium"><div class="badge badge-success">Completed</div></td>
                        </tr>
                        <tr>
                          <td>Search Engine Optimization</td>
                          <td class="font-weight-bold">$116</td>
                          <td>13 Jun 2018</td>
                          <td class="font-weight-medium"><div class="badge badge-success">Completed</div></td>
                        </tr>
                        <tr>
                          <td>Display Advertising</td>
                          <td class="font-weight-bold">$551</td>
                          <td>28 Sep 2018</td>
                          <td class="font-weight-medium"><div class="badge badge-warning">Pending</div></td>
                        </tr>
                        <tr>
                          <td>Pay Per Click Advertising</td>
                          <td class="font-weight-bold">$523</td>
                          <td>30 Jun 2018</td>
                          <td class="font-weight-medium"><div class="badge badge-warning">Pending</div></td>
                        </tr>
                        <tr>
                          <td>E-Mail Marketing</td>
                          <td class="font-weight-bold">$781</td>
                          <td>01 Nov 2018</td>
                          <td class="font-weight-medium"><div class="badge badge-danger">Cancelled</div></td>
                        </tr>
                        <tr>
                          <td>Referral Marketing</td>
                          <td class="font-weight-bold">$283</td>
                          <td>20 Mar 2018</td>
                          <td class="font-weight-medium"><div class="badge badge-warning">Pending</div></td>
                        </tr>
                        <tr>
                          <td>Social media marketing</td>
                          <td class="font-weight-bold">$897</td>
                          <td>26 Oct 2018</td>
                          <td class="font-weight-medium"><div class="badge badge-success">Completed</div></td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                

                </div>
              </div>
            --> </div>


<!-- 
            <div class="col-md-6 grid-margin stretch-card">
              <div class="card">
<div class="card-body">
                  <p class="card-title">Notifications</p>
                  <ul class="icon-data-list">
                    <li>
                      <div class="d-flex">
                        <img src="images/faces/face1.jpg" alt="user">
                        <div>
                          <p class="text-info mb-1">Isabella Becker</p>
                          <p class="mb-0">Sales dashboard have been created</p>
                          <small>9:30 am</small>
                        </div>
                      </div>
                    </li>
                    <li>
                      <div class="d-flex">
                        <img src="images/faces/face2.jpg" alt="user">
                        <div>
                          <p class="text-info mb-1">Adam Warren</p>
                          <p class="mb-0">You have done a great job #TW111</p>
                          <small>10:30 am</small>
                        </div>
                      </div>
                    </li>
                    <li>
                      <div class="d-flex">
                      <img src="images/faces/face3.jpg" alt="user">
                     <div>
                      <p class="text-info mb-1">Leonard Thornton</p>
                      <p class="mb-0">Sales dashboard have been created</p>
                      <small>11:30 am</small>
                     </div>
                      </div>
                    </li>
                    <li>
                      <div class="d-flex">
                        <img src="images/faces/face4.jpg" alt="user">
                        <div>
                          <p class="text-info mb-1">George Morrison</p>
                          <p class="mb-0">Sales dashboard have been created</p>
                          <small>8:50 am</small>
                        </div>
                      </div>
                    </li>
                    <li>
                      <div class="d-flex">
                        <img src="images/faces/face5.jpg" alt="user">
                        <div>
                        <p class="text-info mb-1">Ryan Cortez</p>
                        <p class="mb-0">Herbs are fun and easy to grow.</p>
                        <small>9:00 am</small>
                        </div>
                      </div>
                    </li>
                  </ul>
                </div>              </div>
            </div>



 -->

          </div>


     
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            <div class="col-md-12 grid-margin">
              <div class="row">
                <div class="col-12 col-xl-8 mb-4 mb-xl-0">
                 
                </div>
                
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 grid-margin stretch-card">
             




           </div>















                    
                  


          </div>


          <div class="row">
            <div class="col-md-6 grid-margin stretch-card">
              

             </div>



          </div>


           <div class="row" style="position: relative;top: -250px;width: 900px;left: 14%;">
            <div class="col-md-12 grid-margin stretch-card">
          <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Manage About</h4>
                 
                  <form class="forms-sample" action="" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                      <label for="exampleInputName1">Title</label>
                      <input type="text" name="title" value="<?php echo $title; ?>" class="form-control" id="exampleInputName1" placeholder="Title" fdprocessedid="dfzkwb">
                    </div>
                     <div class="form-group">
                      <label for="exampleTextarea1">Description</label>
                      <textarea class="form-control" id="exampleTextarea1" rows="4" name="description"><?php echo $description; ?>"</textarea>
                    </div>

                    <div class="form-group">
                      <label>Image 1</label>
                      <input type="file" name="img1" class="file-upload-default">
                      <div class="input-group col-xs-12">
                        <input type="text" name="image" value="<?php echo $image1; ?>" class="form-control file-upload-info" disabled="" placeholder="Upload Image" fdprocessedid="oerjhwf">
                        <span class="input-group-append">
                          <button class="file-upload-browse btn btn-primary" type="button" fdprocessedid="a2dh7">Upload</button>
                        </span>
                      </div>
                    </div>





          
                    <div class="form-group">
                      <label for="exampleInputPassword4">Slogan</label>
                      <input type="text" name="Slogan" value="<?php echo $slogan; ?>"  class="form-control" id="exampleInputPassword4" placeholder="Slogan" fdprocessedid="9du5o">
                    </div>
                     <div class="form-group">
                      <label>Image 2</label>
                      <input type="file" name="img2" class="file-upload-default">
                      <div class="input-group col-xs-12">
                        <input type="text" name="image2" class="form-control file-upload-info" disabled="" placeholder="Upload Image" fdprocessedid="oerjhwf" value="<?php echo $image2; ?>" >
                        <span class="input-group-append">
                          <button class="file-upload-browse btn btn-primary" type="button" fdprocessedid="a2dh7">Upload</button>
                        </span>
                      </div>
                    </div>
                   
                    <div class="form-group">
                      <label>Image 3</label>
                      <input type="file" name="img3" class="file-upload-default">
                      <div class="input-group col-xs-12">
                        <input type="text" name="image3" class="form-control file-upload-info" disabled="" placeholder="Upload Image" fdprocessedid="oerjhwf" value="<?php echo $image3; ?>" >
                        <span class="input-group-append">
                          <button class="file-upload-browse btn btn-primary" type="button" fdprocessedid="a2dh7">Upload</button>
                        </span>
                      </div>
                    </div>
                      <div class="form-group">
                      <label for="exampleTextarea1">Description Bottom</label>
                      <textarea class="form-control" id="exampleTextarea1" rows="4" name="bottom_description"><?php echo $bottom_description; ?> </textarea>
                    </div>
                   
                    <button type="submit" name="submit" value="submit" class="btn btn-inverse-primary btn-fw" fdprocessedid="ej4xah">Submit</button>
                    <button type="button" class="btn btn-inverse-primary btn-fw" fdprocessedid="ej4xah">cancel</button>
          
                  </form>

                </div>
              </div>

                  
                  
                  </div>
                </div>

                
              </div>
            </div>
        </div>
        <?php
                      if (isset($_POST['submit'])) {
                        $title=$_POST['title'];
                        $description=$_POST['description'];
                        
                        $image1=$_FILES['img1']['tmp_name']; 
                        $slogan=$_POST['Slogan'];
                       
                       $image2=$_FILES['img2']['tmp_name']; 
                       
                       $image3=$_FILES['img3']['tmp_name']; 
                        $bottom_description=$_POST['bottom_description'];
                        $path1="images/about/".$_FILES['img1']['name'];
                        $path2="images/about/".$_FILES['img2']['name'];


                        $path3="images/about/".$_FILES['img3']['name'];


                       if (move_uploaded_file($image1,$path1)) {
                         // code...
                                            
                                             $sql1="UPDATE `about` SET `title` = '$title', `description` = '$description', `image1` = '$path1', `slogan` = '$slogan', `image2` = '$path2', `image3` = '$path3' , `bottom_description` = '$bottom_description' WHERE `about`.`id` = 1;";
       //echo"<script>alert('image');</script>";
                       }
                       else{

 $sql1="UPDATE `about` SET `title` = '$title', `description` = '$description',  `slogan` = '$slogan',  `bottom_description` = '$bottom_description' WHERE `about`.`id` = 1;";
                       }
                       if (move_uploaded_file($image2,$path2)) {
                         // code...
                          
                          $sql1="UPDATE `about` SET `title` = '$title', `description` = '$description', `image1` = '$path1', `slogan` = '$slogan', `image2` = '$path2', `image3` = '$path3' , `bottom_description` = '$bottom_description' WHERE `about`.`id` = 1;";
                         //echo"<script>alert('image');</script>";
                       }

                       else{
$sql1="UPDATE `about` SET `title` = '$title', `description` = '$description',  `slogan` = '$slogan',  `bottom_description` = '$bottom_description' WHERE `about`.`id` = 1;";
                        
                       }
                       if (move_uploaded_file($image3,$path3)) {
                         // code...
                                  
                                  $sql1="UPDATE `about` SET `title` = '$title', `description` = '$description', `image1` = '$path1', `slogan` = '$slogan', `image2` = '$path2', `image3` = '$path3' , `bottom_description` = '$bottom_description' WHERE `about`.`id` = 1;";
                 //echo"<script>alert('image');</script>";
                       }

                       else{
$sql1="UPDATE `about` SET `title` = '$title', `description` = '$description',  `slogan` = '$slogan',  `bottom_description` = '$bottom_description' WHERE `about`.`id` = 1;";
                        
                       }

                       
                       

                       




                        $qry=mysqli_query($con,$sql1);
                        if($qry){
                                $_SESSION['alert']=1;
                           echo "<script>window.location.href='manage_about.php?alert=Update';</script>";
                       
                      }
                      else
                      {
                        echo"<script>alert('fail');</script>";
                      }

                        }
                     ?>
        <!-- content-wrapper ends -->
        <!-- partial:partials/_footer.html -->
         <?php
      include("code_part/footer.php");
      ?>
      
      </div>
      <!-- main-panel ends -->
    </div>   
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->

  <!-- plugins:js -->
  <script src="vendors/js/vendor.bundle.base.js"></script>
  <!-- endinject -->
  <!-- Plugin js for this page -->
  <script src="vendors/chart.js/Chart.min.js"></script>

  <script src="vendors/datatables.net-bs4/dataTables.bootstrap4.js"></script>
  <script src="js/dataTables.select.min.js"></script>

  <!-- End plugin js for this page -->
  <!-- inject:js -->
  <script src="js/off-canvas.js"></script>
  <script src="js/hoverable-collapse.js"></script>
  <script src="js/template.js"></script>
  <script src="js/settings.js"></script>
  <script src="js/todolist.js"></script>
  <!-- endinject -->
  <!-- Custom js for this page-->
  <script src="js/dashboard.js"></script>
  <script src="js/Chart.roundedBarCharts.js"></script>
  <!-- End custom js for this page-->
</body>

 <script src="vendors/js/vendor.bundle.base.js"></script>
  <!-- endinject -->
  <!-- Plugin js for this page -->
  <script src="vendors/typeahead.js/typeahead.bundle.min.js"></script>
  <script src="vendors/select2/select2.min.js"></script>
  <!-- End plugin js for this page -->
  <!-- inject:js -->
  <script src="js/off-canvas.js"></script>
  <script src="js/hoverable-collapse.js"></script>
  <script src="js/template.js"></script>
  <script src="js/settings.js"></script>
  <script src="js/todolist.js"></script>
  <!-- endinject -->
  <!-- Custom js for this page-->
  <script src="js/file-upload.js"></script>
  <script src="js/typeahead.js"></script>
  <script src="js/select2.js"></script>
 
<script src="js/template.js"></script>
<?php
$alert=$_GET['alert'];
$alt=$_SESSION['alert'];
if($alt==1) {
  // code...
  echo
  '

        <script>
    swal({
  title: "'.$alert.' Successfully",
  text:
    "",
  icon: "success",
  buttons: {
    
    confirm: "Okay"
  },
  closeOnClickOutside: false
});
  </script>

';
$_SESSION['alert']=0;
}

 ?>
 
<!-- Mirrored from themewagon.github.io/skydash/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 04 Aug 2023 11:56:02 GMT -->
</html>


