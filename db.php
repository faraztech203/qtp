<?php
$conn = new mysqli(
     "localhost",
     "root",
     "",
     "StudentDB" );
if ($conn->connect_error)
{
die("connection failed:" . $conn->connect_error);
}
?>