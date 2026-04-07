<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/prob1.css">
    <title>Laboratorio #1: Pulgadas a Centímetros </title>
</head>
<body>
  
    <!-- Título principal de la página -->
    <h2>Convertidor de Pulgadas a Centímetros</h2>

    <!-- Contenedor para centrar el contenido -->
    <div class="centrar">

        <!-- Caja que contiene el formulario -->
        <div class="caja">

            <!-- Formulario que envía datos por método POST -->
            <form method="POST">

                <!-- Etiqueta del campo -->
                <label for="pulgadas">Ingrese la cantidad en pulgadas:</label>

                <!-- Input numérico -->
                <!-- value mantiene el valor ingresado después de enviar -->
                <input type="number" step="any" name="pulgadas" id="pulgadas"
                    value="<?php echo isset($_POST['pulgadas']) ? $_POST['pulgadas'] : ''; ?>" required>

                <!-- Botón para enviar el formulario -->
                <button type="submit">convertir</button>

            </form>

            <?php
            // Verifica si el formulario fue enviado por método POST
            if ($_SERVER["REQUEST_METHOD"] == "POST") {

                // Obtener el valor ingresado por el usuario
                $pulgadas = $_POST['pulgadas'];

                // Validar que sea un número y no negativo
                if (is_numeric($pulgadas) && $pulgadas >= 0) {

                    // Conversión: 1 pulgada = 2.54 cm
                    $centimetros = round($pulgadas * 2.54, 2);

                    // Mostrar el resultado
                    echo "$pulgadas pulgadas equivalen a $centimetros centímetros.";

                } else {
                    // Mensaje de error si el dato no es válido
                    echo "<span class='error'>Por favor ingrese un número válido.</span>";
                }
            }
            ?>
        </div>
    </div>
</body>
</html>