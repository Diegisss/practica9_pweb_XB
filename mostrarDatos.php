<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>inciso b Registro</title>
</head>
<body>
    <?php
        $nombre = filter_input(INPUT_POST, 'fNombre');
        $apellidoPat = filter_input(INPUT_POST, 'fPat');
        $apellidoMat = filter_input(INPUT_POST, 'fMat');
        $email = filter_input(INPUT_POST, 'fEmail');
        $contrasena = filter_input(INPUT_POST, 'fPassword');
        $confirmar = filter_input(INPUT_POST, 'fConfirmar');

        if($contrasena !== $confirmar){
            echo "<h2>no coincide la contraseña del campo confirmar</h2>";
        }else{
            echo "<h2>nombre: $nombre</h2>";
            echo "<h2>apellidoPaterno: $apellidoPat</h2>";
            echo "<h2>apellidoMaterno: $apellidoMat</h2>";
            echo "<h2>Email: $email</h2>";
        }


    ?>
</body>
</html>