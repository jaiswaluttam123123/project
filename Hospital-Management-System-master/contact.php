<?php 
require_once __DIR__ . '/include/db.php';
$con = hms_connect();
if(isset($_POST['btnSubmit']))
{
	$name = hms_escape($con, $_POST['txtName']);
	$email = hms_escape($con, $_POST['txtEmail']);
	$contact = hms_escape($con, $_POST['txtPhone']);
	$message = hms_escape($con, $_POST['txtMsg']);

	$query="insert into contact(name,email,contact,message) values('$name','$email','$contact','$message');";
	$result = mysqli_query($con,$query);
	
	if($result)
    {
    	echo '<script type="text/javascript">'; 
		echo 'alert("Message sent successfully!");'; 
		echo 'window.location.href = "contact.html";';
		echo '</script>';
    }
}
