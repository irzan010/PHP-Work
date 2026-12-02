<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Enter Your Score</h2>
    <form method="post">
        <input type="text" name="score">
        <input type="submit" value="Check Your Result">
    </form>
    <?php
    if ($_SERVER["REQUEST_METHOD"]=="POST") {
        
        $score = $_POST["score"];
    if ($score >=90){
        $grade = "A+";
    } elseif ($score >= 80){
        $grade = "A";
    } elseif ($score >= 70){
        $grade = "B";
    } elseif($score >=60){
        $grade = "C";
    } elseif($score >=50){
        $grade = "D";
    }elseif($score >=40){
        $grade = "FAIL";
    }
    echo "<h3>Your Grade is: $grade</h3>";
    }
    ?>
</body>
</html>