<?php
if(isset($_POST['submit'])) {
include("connect.php");
$class_id=$_POST['class_id'];
$delete="DELETE FROM class WHERE class_id='$class_id'";
if (mysqli_query($conn,$delete)) {

	echo "record deleted successfully";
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
	<input type="submit" name="submit" value="delete">
</form>
</body>
</html>
