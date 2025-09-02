<?php


$fullname=$_POST['fname']." ".$_POST['mname']." ".$_POST['lname'];
$address=$_POST['address'];
$dob=$_POST['dob'];
$contact=$_POST['contact'];
$gender=$_POST['rdogender'];

$target="images/".$_FILES['image']['name'];

//uploading files from client location to server location
move_uploaded_file($_FILES['image']['tmp_name'], $target);


?>

<!DOCTYPE html>
<html>
<head>
	<title></title>
	<link rel="stylesheet" type="text/css" href="style.css"> 
</head>
<body>
	<div>
		<img src="<?php  echo $target;  ?>">
		<h2><?php   echo  $fullname;   ?></h2>
		<p><?php echo "address : ".$address;   ?></p>
		<p><?php echo "contact : ".$contact;   ?></p>
		<p><?php echo "Date of Birth : ".$dob;   ?></p>
		<p><?php echo "Gender : ".$gender;   ?></p>

	</div>
</body>
</html>