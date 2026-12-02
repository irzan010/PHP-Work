<?php
$db =mysqli_connect("localhost","root", "","students");
if(isset($_POST['btn'])){

// ye first name last name single quotation wala register.php ke input ke name sa connect ha aur yaha wala sara single quotation walo ko ab hum sql sa connect karraha ha
    $firstname = $_POST['firstname']; 
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $phonenumber = $_POST['number'];
    // echo " $firstname $lastname $email $password $phonenumber";

    // half line copy paste in sql table insert button
    $query = "INSERT INTO `26-05b`(`ID`, `Name`, `Last Name`, `Email`, `Password`, `phone number`) VALUES 
    ('','$firstname','$lastname','$email','$password','$phonenumber')"; 
    mysqli_query($db,$query);
}
?>