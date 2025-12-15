<?php
$server="localhost";
$user="root";
$passwo="";
$db="student";
$conn=mysqli_connect($server,$user,$passwo,$db);
if ($conn) {
	echo "Connected successfully";
}
else
{
	echo "Not yet Connected";
}
?>