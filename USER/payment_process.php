<?php
session_start();

if(isset($_POST['cmobno']) && isset($_POST['price'])){
	
	
	$added_on=date('Y-m-d h:i:s');
    $price=$_POST['price'];
    $hmodel=$_POST['hmodel'];
	$address=$_POST['address'];
    $cname=$_POST['cname'];
	$cmobno=$_POST['cmobno'];
    
    
    $payment_status="pending";
	$payment_id=$_POST['payment_id'];
   /*create table payment(pid int AUTO_INCREMENT primary key,pdate datetime,hmodel varchar(100),
   price int,address varchar(100),cname varchar(100),cmobnno varchar(100),payment_status varchar(100));*/
	include('config1.php');
	$query1="insert into payment(pdate,hmodel,price,address,cname,cmobnno,payment_status) values('$added_on','$hmodel','$price','$address','$cname','$cmobno','Complete')";
	mysqli_query($connect,$query1) or die ('could perfrom query');
   
		
}



?>