<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>procesaLogin</title>
</head>
<body>
    <?php
       $correo = filter_input(INPUT_POST, "fEmail", FILTER_VALIDATE_EMAIL);
       $contrasena = sha1(filter_input(INPUT_POST, 'fPassword'));
       $opcion = filter_input(INPUT_POST, "fCaja");

       $valor = ($opcion == 1) ? 'recordando contraseña exitosamente' : 'No se recordara la contrasena';

       echo ($correo) ? "<h2>Bienvenido $correo <br>
        $valor</h2>":"<h2>Correo no valido, operacion fallida</h2>";
    ?>
   
</body>
</html>