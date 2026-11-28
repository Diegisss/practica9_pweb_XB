<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>inciso b par</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
    <?php
        $numero = (int)filter_input(INPUT_POST, 'numero');
        echo ($numero % 2 == 0) ? '<h1>' . $numero . ' es par ' . '</h1>' :
            '<h1>' . $numero . ' es impar ' . '</h1>';
    ?>
</body>
</html>