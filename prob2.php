<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/prob2.css">
    <title>Calcular el area de un circulo</title>
</head>
<body>

    <!-- Contenedor principal -->
    <div class="container">

        <!-- Título del formulario -->
        <h2>Área de un Círculo</h2>

        <!-- Formulario que envía datos por POST -->
        <form method="post">

            <!-- Campo para ingresar el radio -->
            Ingrese el radio:
            <input type="number" step="any" name="radio" required>

            <!-- Botón para enviar -->
            <input type="submit" value="Calcular">

        </form>

        <?php
        // Verifica si el formulario fue enviado
        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            // Obtener el valor ingresado
            $radio = floatval($_POST["radio"]);

            // Definir el valor de pi
            $pi = 3.1416;

            // Fórmula del área: π * r^2
            $area = $pi * pow($radio, 2);

            // Mostrar el resultado en pantalla
            echo "<h3>El área de la circunferencia es: " . $area . "</h3>";
        }
        ?>
</div>
</body>
</html>