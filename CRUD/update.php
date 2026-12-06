
<?php
include 'db.php';

$id = $_GET['user_id'] ?? '';

if (empty($id) || !ctype_digit($id)) {
    die("Invalid User ID");
}

$stmt = mysqli_prepare($db, "SELECT * FROM crud010 WHERE ID = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    die("User Not Found");
}

if (isset($_POST['update'])) {

    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $email = $_POST['email'];

    $stmt = mysqli_prepare($db, 
        "UPDATE crud010 SET `First Name`=?, `Last Name`=?, Email=? WHERE ID=?"
    );

    mysqli_stmt_bind_param($stmt, "sssi", $fname, $lname, $email, $id);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>
        alert('Data Updated Successfully!');
        window.location='index.php';
        </script>";
        exit;
    } else {
        echo "Error: " . mysqli_error($db);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Update User</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet"
    href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h2>Update User</h2>

    <form method="POST">

        <div class="form-group">
            <label>First Name:</label>
            <input type="text" class="form-control"
            name="fname"
            value="<?php echo htmlspecialchars($user['First Name']); ?>"
            required>
        </div>

        <div class="form-group">
            <label>Last Name:</label>
            <input type="text" class="form-control"
            name="lname"
            value="<?php echo htmlspecialchars($user['Last Name']); ?>"
            required>
        </div>

        <div class="form-group">
            <label>Email:</label>
            <input type="email" class="form-control"
            name="email"
            value="<?php echo htmlspecialchars($user['Email']); ?>"
            required>
        </div>

        <button type="submit" name="update" class="btn btn-primary">
            Update
        </button>

        <a href="index.php" class="btn btn-success">User List</a>

    </form>

</div>

</body>
</html>
