<?php
include('db.php');
$query = "SELECT * FROM crud010";
$data = mysqli_query($db,$query);
?>


<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
  <h2>Insert Your data</h2>          
  <table class="table table-bordered">
    <thead>
      <tr>
      	<th>ID</th>
        <th>First-name</th>
        <th>Last-name</th>
        <th>Email</th>
        <th>Update</th>
        <th>Delete</th>
      </tr>
    </thead>

    <tbody>
    	<?php
        while($user = mysqli_fetch_assoc($data)){
            $id = $user ['ID'];
            $fname = $user ['First Name'];
            $lname = $user ['Last Name'];
            $email = $user ['Email'];

        ?>
        <tr>
            <td><?php echo "$id";?></td>
            <td><?php echo "$fname";?></td>
            <td><?php echo "$lname";?></td>
            <td><?php echo "$email";?></td>

            <td><a href="update.php?user_id=<?php echo $id;?>"><button type="button" class="btn btn-primary">Update</button></a></td>
            <td><a href="delete.php?user_id=<?php echo $id;?>"><button type="button" class="btn btn-danger">Delete</button></a></td>
          </tr>

          <?php } ?>
    </tbody>
  </table>
</div>

<a href="insert.php"><button type="submit" class="btn btn-primary" >Add User</button></a>
</body>
</html>