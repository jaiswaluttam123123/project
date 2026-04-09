<?php
session_start();
require_once __DIR__ . '/include/db.php';
$con = hms_connect();
if(isset($_POST['adsub'])){
	$username=hms_escape($con, $_POST['username1']);
	$password=hms_escape($con, $_POST['password2']);
	$query="select * from admintb where username='$username' and password='$password';";
	$result=mysqli_query($con,$query);
	if(mysqli_num_rows($result)==1)
	{
		$_SESSION['username']=$username;
		header("Location:admin-panel1.php");
	}
	else
		// header("Location:error2.php");
		echo("<script>alert('Invalid Username or Password. Try Again!');
          window.location.href = 'index.php';</script>");
}
if(isset($_POST['update_data']))
{
	$contact=hms_escape($con, $_POST['contact']);
	$status=hms_escape($con, $_POST['status']);
	$query="update appointmenttb set payment='$status' where contact='$contact';";
	$result=mysqli_query($con,$query);
	if($result)
		header("Location:updated.php");
}




function display_docs()
{
	global $con;
	$query="select * from doctb";
	$result=mysqli_query($con,$query);
	while($row=mysqli_fetch_array($result))
	{
		$name=$row['name'];
		# echo'<option value="" disabled selected>Select Doctor</option>';
		echo '<option value="'.$name.'">'.$name.'</option>';
	}
}

if(isset($_POST['doc_sub']))
{
	echo("<script>alert('Doctor management is available from the receptionist dashboard.');
          window.location.href = 'admin-panel1.php#list-settings';</script>");
	exit();
}
