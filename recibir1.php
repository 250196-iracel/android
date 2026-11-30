
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Datos recibidos</title>
</head>
<body>

    <h1>Datos recibidos del formulario</h1>

    <?php

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        echo "<h3>Nombre:</h3>";
        echo htmlspecialchars($_POST["nombre"] ?? "");

        echo "<h3>Información del archivo:</h3>";

        if (isset($_FILES["archivo"]) &&
            $_FILES["archivo"]["error"] == 0) {

            echo "Nombre del archivo: ";
            echo htmlspecialchars($_FILES["archivo"]["name"]);
            echo "<br><br>";

            echo "Tipo de archivo: ";
            echo htmlspecialchars($_FILES["archivo"]["type"]);
            echo "<br><br>";

            echo "Tamaño del archivo: ";
            echo $_FILES["archivo"]["size"] . " bytes";

        } else {
            echo "No se seleccionó ningún archivo.";
        }

    }

    ?>

    <br><br>

    <a href="formulario2.html">Regresar al formulario</a>

</body>
</html>
