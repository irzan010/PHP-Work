<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $grade = 90;
    if($grade >=90){
        echo "A+";
    }
    elseif($grade>=80){
        echo"A";
    }
    elseif($grade >= 40){
        echo "pass";
    }
    else{
        echo "fail";
    };
    ?>
</body>
</html>