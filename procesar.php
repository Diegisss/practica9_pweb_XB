<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>inciso d</title>
</head>
<body>
    <?php
        $nombre = filter_input(INPUT_GET, 'nombre');
        echo '<h1 style="background-color: yellow;">Bienvenido ' . $nombre . '</h1>';
    ?>
</body>
</html>