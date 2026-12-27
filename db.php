<?php
$conn = mysqli_connect("localhost", "root", "", "music-hub");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
