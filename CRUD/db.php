<?php
$db = mysqli_connect("localhost", "root", "", "crud");

if (!$db) {
    die("Connection Failed: " . mysqli_connect_error());
}
?>