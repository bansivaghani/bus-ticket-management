
                    <?php
                    include("../admin/code_part/connection.php");
                    $id=$_GET['id'];
                    $sql_del="DELETE FROM `payment` WHERE id=$id";
                    $run_del=mysqli_query($con,$sql_del);
?>

<!DOCTYPE html>
<html lang="en" >
<head>
  <meta charset="UTF-8">
  <title>Cancel Ticket</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/5.0.0/normalize.min.css">
<link rel="stylesheet" href="./style.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/prefixfree/1.0.7/prefixfree.min.js"></script>

</head>
<body>
<!-- partial:index.partial.html -->
<div class="success-message">
    <svg viewBox="0 0 76 76" class="success-message__icon icon-checkmark">
        <circle cx="38" cy="38" r="36"/>
        <path fill="none" stroke="#FFFFFF" stroke-width="5" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" d="M17.7,40.9l10.9,10.9l28.7-28.7"/>
    </svg>
    <h1 class="success-message__title">Payment Return Request Received</h1>
    <div class="success-message__content">
        <p>We will Received Your payment approximately 30 minutes</p>
    </div>
</div>
<!-- partial -->
  <script  src="./script.js"></script>

</body>
</html>

<script type="text/javascript">   
    function Redirect() 
    {  
        window.location="../resetall.php"; 
    } 

    setTimeout('Redirect()', 5000);   
</script>