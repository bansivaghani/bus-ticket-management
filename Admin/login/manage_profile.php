                     <?php
                     include("../code_part/connection.php");
                     $sql="SELECT * FROM `registration` where id=1";
                    $run=mysqli_query($con,$sql);
                    $row=mysqli_fetch_assoc($run);
                    $image=$row['image'];
                    
                      $username=$row['username'];
                      $mobile_no=$row['mobile_no'];
                      $gmail=$row['gmail'];
                      $profession=$row['profession'];
                      $address=$row['address'];


                      ?>
<!DOCTYPE html>

<html lang="en" >
<head>
  <meta charset="UTF-8">
  <title>CodePen - Layout of a profile editing page</title>
  <link rel='stylesheet' href='https://cdn.jsdelivr.net/gh/luxonauta/luxa@8a98/dist/compressed/luxa.css'><link rel="stylesheet" href="./style.css">

</head>
<body>
<!-- partial:index.partial.html -->
<main class="has-dflex-center" style="position: relative;top: -60px;">
  <section>
    <div class="lx-container-70">
      
      <div class="lx-row align-stretch">
        <div class="lx-column column-user-pic">
          <div class="profile-pic bs-md" >
            <h1 class="pic-label">Profile picture</h1>
            <div class="pic bs-md" onclick="f_f_upload()">
              <img src="../<?php echo $image;?>" name="img1" alt="" width="4024" height="6048" loading="lazy" value="">
              <a id="change-avatar" class="lx-btn" ><i class="fas fa-camera-retro"></i>&nbsp;&nbsp;Change your profile picture.</a>
             
            </div>
            <div class="pic-info">
              <p><i class="fas fa-exclamation-triangle"></i>&nbsp;&nbsp;This photo will appear on the platform, in your contributions or where it is mentioned.</p>
            </div>
          </div>
        </div>
        <div class="lx-column">
          <form action="" method="post" enctype="multipart/form-data">


             <input type="file" id="f_f" name="img1" style="display:none;">
<script type="text/javascript">
  
  function f_f_upload(){
//ALERT('HY');
//alert('h');
var k=document.getElementById("f_f");
k.click();

  }
</script>
            <div class="fieldset">
              <label for="user-name">Name</label>
              <div class="input-wrapper">
                <span class="icon"><i class="fas fa-user"></i></span>
                <input type="text" id="user-name" name="username"  value="<?php echo $username; ?>"autocomplete="username" required>
              </div>
              <div id="user-name-helper" class="helper">
              </div>
            </div>
            <div class="fieldset">
              <label for="user-id">Mobile_no</label>
              <div class="input-wrapper">
                <span class="icon"><i class="fas fa-address-card"></i></span>
                <input type="number" name="mobile_no" value="<?php echo $mobile_no; ?>" id="user-id" required>
              </div>
              <div id="user-id-helper" class="helper"></div>
            </div>
            <div class="fieldset">
              <label for="email">E-mail</label>
              <div class="input-wrapper">
                <span class="icon"><i class="fas fa-envelope"></i></span>
                <input type="email" id="email" name="gmail" value="<?php echo $gmail; ?>"  autocomplete="username">
              </div>
              <div id="email-helper" class="helper"></div>
            </div>
            <div class="fieldset">
              <label for="pass">profession</label>
              <div class="input-wrapper">
                <span class="icon"><i class="fas fa-user"></i></span>
                <input type="text" id="pass" name="profession" value="<?php echo $profession; ?>" autocomplete="current-password">
              </div>
              <div id="pass-helper" class="helper"></div>
            </div>
                        <div class="fieldset">
              <label for="user-id">Address</label>
              <div class="input-wrapper">
                <span class="icon"><i class="fas fa-address-card"></i></span>
                <input type="text" name="address" value="<?php echo $address; ?>" id="user-id" required>
              </div>
              <div id="user-id-helper" class="helper"></div>
            </div>

            <div class="actions">

             <!-- <a id="cancel" class="lx-btn"><i class="fas fa-ban"></i>&nbsp;&nbsp;Cancel</a>
              <a id="clear" class="lx-btn"><i class="fas fa-broom"></i>&nbsp;&nbsp;Clean</a>-->
              <button style="height: 40px;position: relative;left: 280px" id="save" class="lx-btn" name="submit" value="submit"><i class="fas fa-save"></i>&nbsp;&nbsp;edit</button>
                     </div>
          </form>
            <?php 

if (isset($_POST['submit'])) {
 $image=$_FILES['img1']['tmp_name']; 
  $username=$_POST['username'];
  $mobile_no=$_POST['mobile_no'];
  $gmail=$_POST['gmail'];
  $profession=$_POST['profession'];
  $address=$_POST['address'];
  $path="../images/contact/".$_FILES['img1']['name'];
  $tmp_path="images/contact/".$_FILES['img1']['name'];
   if (move_uploaded_file($image,$path)) {
                         

 
  $sql1="UPDATE `registration` SET  `image` = '$tmp_path' ,`username` = '$username', `mobile_no` = '$mobile_no', `gmail` = '$gmail', `profession` = '$profession',`address` = '$address' WHERE `registration`.`id` = 1;";
  $run=mysqli_query($con,$sql1);
}
                       else{
                          $sql1="UPDATE `registration` SET   `username` = '$username', `mobile_no` = '$mobile_no', `gmail` = '$gmail', `profession` = '$profession',`address` = '$address' WHERE `registration`.`id` = 1;";
  $run=mysqli_query($con,$sql1);
}
  if($con)
  {
    echo "<script>alert('update');</script>";
  }else{
    echo "<script>alert('not update');</script>";
  }
  echo "<script>window.location.href='manage_profile.php';</script>";
  

 // echo "<script>alert('hy');</script>";
}
         ?>
 
        </div>
      </div>
    </div>
  </section>
</main>

<script src="https://use.fontawesome.com/releases/v5.14.0/js/all.js" defer crossorigin="anonymous" data-search-pseudo-elements></script>
<!-- partial -->
  
</body>
</html>
