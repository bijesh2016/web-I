<!DOCTYPE html>
<html>
<head>
	<title></title>
	<link rel="stylesheet" type="text/css" href="style.css">
	<style type="text/css">
		
	</style>
</head>
<body>
<form name='person_profile' action='person_profile.php' method="post" enctype="multipart/form-data">
	<p>First Name</p>
	<input type="text" name="fname">

	<p>Middle Name</p>
	<input type="text" name="mname">

	<p>Last Name</p>
	<input type="text" name="lname">

	<p>Address</p>
	<input type="text" name="address">

	<p>Contact</p>
	<input type="text" name="contact">

	<p>Date of Birth</p>
	<input type="text" name="dob">

	<p>Gender</p>
	<input type="radio" name="rdogender" value="Male">MALE
	<input type="radio" name="rdogender" value="Female">FEMALE
	<br><br>
	<input type='file' name='image'>
<br>
	<input type="submit" name="save" value="save">
	<input type="reset" name="clear" value="clear">


</form>
</body>
</html>