<?php
// local host = host name,   root = username,  "" = password, php practice = xamppp database name (ye xampp mai working ke wajha sa sabka name is tarha ha q ka ye local server ha agar like hostinger par kam karraha honga tu local host ma local host ke jagha hostinger then user ka name aur  password ayega 
$db = mysqli_connect("localhost","root","","php practice");  

if($db){
    echo "Database Connected Successfully!";
} else{
    echo "Database Not Connected:" .mysqli_connect_error();
}
?>