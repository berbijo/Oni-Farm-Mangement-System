<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "onifarm");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>