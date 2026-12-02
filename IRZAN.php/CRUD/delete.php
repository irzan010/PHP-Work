<?php
include 'db.php';

$id = $_GET['user_id'];

$query = "DELETE FROM crud000 WHERE `ID` = '$id'";

$data = mysqli_query($db, $query);



if ($data) {
    header("Location: index.php");
    exit();
}

else {
    echo "Failed to delete user.";
}
?>
