<?php
$db = mysqli_connect("localhost", "root", "", "crud123");

if (!$db) {
    die("Connection Failed: " . mysqli_connect_error());
}
?>