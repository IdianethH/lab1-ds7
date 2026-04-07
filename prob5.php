<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Enlace al archivo CSS externo -->
    <link rel="stylesheet" href="css/prob5.css">

    <title>Formulario de entrada del dato</title>
</head>

<body>

<!-- Contenedor principal -->
<div class="container">

    <!-- Formulario que envía datos por método POST -->
    <form method="post">

        <!-- Campo para ingresar el nombre -->
        Ingrese su nombre:
        <input type="text" name="nombre" required>

        <br><br>

        <!-- Campo para ingresar la edad -->
        Ingrese su edad:
        <input type="number" name="edad" required>

        <br><br>

        <!-- Botón para enviar el formulario -->
        <input type="submit" value="Confirmar">
    </form>

    <?php
    // Verifica si el formulario fue enviado
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        // Obtener los datos enviados por el usuario
        $nombre = $_POST["nombre"];
        $edad = $_POST["edad"];

        // Mostrar el nombre ingresado
        echo "El nombre es: " . $nombre . "<br>";

        // Validar si la persona es mayor de edad
        if ($edad >= 18) {
            echo "Usted puede votar en las próximas elecciones 2028";
        } else {
            echo "Usted no es mayor de edad";
        }
    }
    ?>

</div>

</body>
</html>