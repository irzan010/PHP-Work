<?php
session_start();

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "student_auth_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if( $conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>