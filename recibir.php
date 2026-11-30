
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Datos recibidos</title>
</head>
<body>

    <h1>Datos del formulario</h1>

    <?php

    foreach ($_POST as $nombre => $valor) {

        echo "<strong>" . htmlspecialchars($nombre) . ":</strong> ";

        if (is_array($valor)) {
            echo htmlspecialchars(implode(", ", $valor));
        } else {
            echo htmlspecialchars($valor);
        }

        echo "<br><br>";

    }

    ?>

    <a href="formulario.html">Regresar al formulario</a>

</body>
</html>
