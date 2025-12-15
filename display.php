<?php
include"connect.php";
$sql="select * from student";
$display=mysqli_query($conn,$sql);
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
<table border="1">
	<tr>
		<th>class_id</th>
		<th>class_name</th>
		<th>class_marks</th>
		<th>location</th>
	</tr>
	<?php
	if (mysqli_num_row($display))>0{
		while ($row=myqli_fetch_assoc($display)) {
		echo "
		<tr><td>{$row['class_id']}</td>
		<td>{$row['class_name']}</td>
		<td>{$row['class_marks']}</td>
		<td>{$row['location']}</td>
		<td>
		<a href='delete.php?class_id={$row['class_id']}'
		<button>delete</button>
	</a>
</td>
<td>
	<a href='insert.php'><button>insert</button></a>
</td>
</tr>
		";
		}
		}
		else{
			echo"<tr><td colspan="5">no user found</td></tr>";
		}
	?>
</table>
</body>
</html>