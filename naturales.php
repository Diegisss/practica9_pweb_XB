<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>inciso c natural</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
    <?php
    $natural = (int)filter_input(INPUT_POST, 'natural');
    $i = 1;
    $cad = "";
    for($i; $i<=$natural; $i++){
        if($natural % $i == 0){
            $cad .= $i . " ";
        }
    }
    echo "<h2>Los multiplos son: " . $cad ."</h2>";


    ?>
</body>
</html>