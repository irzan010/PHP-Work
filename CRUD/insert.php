<?php
include('db.php');
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <title>Insert Your Data</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<link rel="stylesheet" href="style.css">
</head>

<body>

  <div class="container">
    <h2>Insert Your Data</h2>
    <form method="POST">
      <div class="form-group">
        <label>First Name:</label>
        <input type="text" class="form-control" placeholder="First Name" name="fname">
      </div>

      <div class="form-group">
        <label>Last Name:</label>
        <input type="text" class="form-control" placeholder="Last Name" name="lname">
      </div>

      <div class="form-group">
        <label>Email:</label>
        <input type="email" class="form-control" placeholder="Enter Your Email" name="email">
      </div>

      <button type="submit" class="btn btn-default" name="btn">Submit</button>
    </form>
  </div>

  <a href="index.php"><button type="submit" class="btn btn-primary" name="btn">User List</button></a>
</body>

</html>

<?php

if (isset($_POST['btn'])) {

    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $email = $_POST['email'];

    $query = "INSERT INTO `crud010`
    (`First Name`, `Last Name`, `Email`)
    VALUES ('$fname', '$lname', '$email')";

    if (mysqli_query($db, $query)) {
        echo "<script>alert('Data Inserted Successfully!'); 
        window.location='index.php';</script>";
    } else {
        echo "Error: " . mysqli_error($db);
    }
}
?>