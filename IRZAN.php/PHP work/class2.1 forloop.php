<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    // for ($i = 1; $i <=50; $i++){
    //     echo "$i I Am Sorry <br>";
    // }
    // echo"<br>";

    $names = ["Ali", "Ahmed", "Daniyal", "Usman", "Ghani", "Sufiyan", "Abdul Basit"];
    for($i = 0; $i < count($names); $i++){
        echo "Hello,$names[$i]!<br>";
    }
    ?>
</body>
</html>