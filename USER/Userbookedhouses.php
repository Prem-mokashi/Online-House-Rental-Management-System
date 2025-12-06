<?php
session_start();
if(isset($_SESSION['mobno']))
{
	$mobno=$_SESSION['mobno'];
	include('config1.php');
	$queryget="select  *from customer where mobno='$mobno'";
	$resultget=mysqli_query($connect,$queryget);
	$row=mysqli_fetch_array($resultget);
?>

<!DOCTYPE html>
<html>
<head>
<title>User:Booked House</title>
<!--
Setting logo for title bar and image size should be 50X50.
-->
<link rel="shortcut icon" href="housel.jpg" type="image/x-icon">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="CSS/style.css" rel="stylesheet" type="text/css" media="all" />
<link href="CSS/addproductstyle.css" rel="stylesheet" type="text/css" media="all" />
<link href="CSS/viewstaffstyle.css" rel="stylesheet" type="text/css" media="all" />

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
<!--header-->
<header>
<table>
  <tr><td><img src="IMAGES/housel.jpg" style="margin-left:400px;" /></td><td><h2 style="color:#0A3D62;margin-left:
  0px;"><b>Online House Rental Management</b></h2></td></tr></table>

</header>
<!-- end of header-->
<!-- start of side navigation bar-->
<div class="sidenav">
  <a href="UserHome.php">USER HOME</a>
  <a href="ViewProfile.php">PROFILE</a>
  <button class="dropdown-btn">BOOKINGS</button>
  <div class="dropdown-container">
    <a href="ViewHouse.php" class="fa fa-eye">VIEW HOUSES</a>
    <a style="color: black;background-color:#35f50f;border-radius:10px;" href="Userbookedhouses.php" >VIEW BOOKED HOUSES</a>
  </div>
<button  class="dropdown-btn" >FEEDBACK
    
  </button>
  <div class="dropdown-container">
    <a href="UserGiveFeedback.php" class="fa fa-plus" >GIVE FEEDBACK</a>
    <a href="UserViewFeedback.php" class="fa fa-eye">VIEW FEEDBACK</a> </div>
	<a href="changepassword.php">CHANGE PASSWORD</a>
  <a href="logout.php?logout">LOGOUT</a>
</div>
<!-- end of side navigation bar-->
<!-- START of CONTAINER  -->
<div class="content">
	<!--start of view profile --> 
<br>
<form action="#">
  <div class="container3">
    <center>
    <h2 style="color:purple;">View Booked House</h2>
    
	</center>
    <hr>
	<table>
 <tr>
    <th>HOUSE ID</th>
    <th>DATE</th>
	<th>HOUSE MODEL</th>
	<th>PRICE</th>
	<th>ADDRESS</th>
	<th>NAME</th>
	<th>MOBILE NO.</th>
	<th>PAYMENT STATUS</th>
  </tr>
  <?php
include('config1.php');
$query="select *from payment where cmobnno='$mobno'";
$result=mysqli_query($connect,$query) or die("could not execute query");

while($row=mysqli_fetch_array($result))
{
	
?>

  <tr>
    
	<td><?php echo $row['pid']; ?></td>
	<td><?php echo $row['pdate']; ?></td>
	<td><?php echo $row['hmodel']; ?></td>
	<td><?php echo $row['price']; ?></td>
	<td><?php echo $row['address']; ?></td>
	<td><?php echo $row['cname']; ?></td>
	<td><?php echo $row['cmobnno'];?></td>
	<td><?php echo $row['payment_status']; ?></td>
	
	
  </tr>
  
<?php

}
?>
  
</table>
  </div>
  <br><br>
  
</form>
<!--end of view profile -->
</div>	
<!-- END of CONTAINER  -->	
<!-- start of footer-->
<div class="footer">
  
  <p>&copy; 2022 Online House Rental Management| Design by 3A(Mob-0143143143).</p>
</div>
<!-- end of footer-->
  </body>
  </body>
</html>
<?php
}
else{
	header('location:../customersignin.php');
}
?>