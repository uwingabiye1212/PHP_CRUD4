<?php
if(isset($_POST['submit'])) {
include("connect.php");
$class_id=$_POST['class_id'];
$class_name=$_POST['class_name'];
$class_marks=$_POST['class_marks'];
$location=$_POST['location'];
$insert="INSERT INTO class(class_id,class_name,class_marks,location)VALUES('$class_id','$class_name','$class_marks','$location')";
if (mysqli_query($conn,$insert)) {

	echo "record inserted successfully";
}
else{
	echo "record not yet inserted";
}
//mysqli_close($conn,$insert);
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
<form action="" method="POST">
	class_id:
	<input type="number" name="class_id"><br>
	class_name:
	<input type="text" name="class_name"><br>
	class_marks:
	<input type="number" name="class_marks"><br>
	location:
	<input type="text" name="location"><br>
	<input type="submit" name="submit" value="submit">
</form>
</body>
</html>
