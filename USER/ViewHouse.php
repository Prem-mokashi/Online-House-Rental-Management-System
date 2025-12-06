<?php
session_start();
if(isset($_SESSION['mobno']))
{
	
	$mobno=$_SESSION['mobno'];
	include('config1.php');
	$queryget="select  *from customer where mobno='$mobno'";
	$resultget=mysqli_query($connect,$queryget);
	$row1=mysqli_fetch_array($resultget);
	
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin::View-House</title>
<!--
Setting logo for title bar and image size should be 50X50.
-->
<link rel="shortcut icon" href="IMAGES/housel.jpg" type="image/x-icon">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="CSS/admin.css" rel="stylesheet" type="text/css" media="all" />
<link href="CSS/style.css" rel="stylesheet" type="text/css" media="all" />

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>
<body>
<!--header-->
<header>
<table>
  <tr><td><img src="IMAGES/housel.jpg" style="margin-left:400px;" /></td><td><h2 style="color:#F1F1F1;margin-left:
  0px;"><b>WELCOME TO OUR RENTAL SYSTEM</b></h2></td></tr></table>

</header>
<!-- end of header-->
<!-- start of side navigation bar-->
<div class="sidenav">
  <a  href="UserHome.php">USER HOME</a>
  <a href="ViewProfile.php">PROFILE</a>
  <button class="dropdown-btn">BOOKINGS</button>
  <div class="dropdown-container">
    <a style="color: black;background-color:#35f50f;border-radius:10px;" href="ViewHouse.php" class="fa fa-eye">VIEW HOUSES</a>
    <a href="Userbookedhouses.php" class="fa fa-plus" >VIEW BOOKED HOUSES</a>
  </div>
<button class="dropdown-btn" >FEEDBACK
    
  </button>
  <div class="dropdown-container">
    <a href="UserGiveFeedback.php" class="fa fa-plus" >GIVE FEEDBACK</a>
    <a href="UserViewFeedback.php" class="fa fa-eye">VIEW FEEDBACK</a> </div>
	<a href="changepassword.php">CHANGE PASSWORD</a>
  <a href="logout.php?logout">LOGOUT</a>
</div>
<!-- end of side navigation bar-->
<!-- start of main content-->

<div class="main">
<!--start of add product --> 
<br>

  <div class="container3" style="width:1400px;" >
    <center>
    <h1 style="color:purple;">House Details</h1>
    <p>Please see the house details you can delete or update(price,model) of house.</p>
	</center>
    <hr>
	
  	
<style>
table {
  font-family: arial, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

td, th {
  border: 1px solid #e6d577;
  text-align: left;
  padding: 8px;
}

tr:nth-child(even) {
  background-color: #dddddd;
}
</style>
<table border="1">
  <tr>
    <th>SL.NO</th>
    <th>HOUSE ID</th>
    <th>HOUSE MODEL</th>
    <th>BOOKING PRICE</th>
	<th>ADDRESS</th>
	<th>IMAGE</th>
	<th>BUY</th>
  </tr>
 <?php
include('config1.php');
$query="select * from adhouse";
$result=mysqli_query($connect,$query) or die("could not execute query");
$slno=1;
while($row=mysqli_fetch_array($result))
{
	
?>
<form action="#" method="post">
   <input type="hidden" name="hmodel" id="hmodel" value="<?php echo $row['hmodel']; ?>"/>
  <input type="hidden" name="price" id="price" value="<?php echo $row['price']; ?>"/>
  <input type="hidden" name="address" id="address" value="<?php echo $row['address']; ?>"/>
  <input type="hidden" name="cname" id="cname" value="<?php echo $row1['name']; ?>"/>
  <input type="hidden" name="cmobno" id="cmobno" value="<?php echo $row1['mobno']; ?>"/>

  <tr>
    <td><?php echo $slno;?></td>
	<td><?php echo $row['hid'];?></td>
	<td><?php echo $row['hmodel']; ?></td>
	<td><?php echo $row['price'];?></td>
	<td><?php echo $row['address']; ?></td>
	<td><?php echo '<img src="data:image;base64,'.base64_encode($row['image']).'" alt="image" style="width:200px;height:200px;">'; ?></td>
	<td><input type="button" name="btn" id="btn" value="Pay Now" onclick="pay_now()"/></td>
  </tr>
  </form>
<?php
$slno=$slno+1;
}
?>
</table>
  </div>
  <br><br>
  

<!--end of add product --> 
  
</div>
<script>
    function pay_now(){
        
        var price=jQuery('#price').val();
		var hmodel=jQuery('#hmodel').val();
        var address=jQuery('#address').val();
		var cname=jQuery('#cname').val();
		 var cmobno=jQuery('#cmobno').val();
		
        
         jQuery.ajax({
               type:'post',
               url:'payment_process.php',
               data:"price="+price+"&hmodel="+hmodel+"&address="+address+"&cname="+cname+"&cmobno="+cmobno,
               success:function(result){
                   var options = {
                        "key": "rzp_live_kk5tGkTaooRTd0", 
                        "amount": 1*100, 
                        "currency": "INR",
                        "name": "Acme Corp",
                        "description": "Test Transaction",
                        "image": "https://image.freepik.com/free-vector/logo-sample-text_355-558.jpg",
                        "handler": function (response){
                           jQuery.ajax({
                               type:'post',
                               url:'payment_process.php',
                               data:"payment_id="+response.razorpay_payment_id,
                               success:function(result){
                                   window.location.href="thank_you.php";
                               }
                           });
                        }
                    };
                    var rzp1 = new Razorpay(options);
                    rzp1.open();
               }
           });
        
        
    }
</script>
<!-- end of main content-->
<!-- start of footer-->
<div class="footer">
  
    <p>&copy; 2022 ONLINE HOUSE RENTAL MANAGEMENT| Design by 3A-(Mob-0143143143).</p>
</div>
<!-- end of footer-->
<script type="text/javascript" src="JS/dropdownjs.js"></script>
</body>
</html> 

<?php
}
else{
	header('location:../customersignin.php');
}
?>
