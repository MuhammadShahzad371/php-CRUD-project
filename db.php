<?php
$conn = mysqli_connect("localhost", "root", "", "xyz");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>