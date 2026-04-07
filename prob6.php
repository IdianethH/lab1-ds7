<?php 
// Inicia la sesión para poder guardar datos entre recargas de la página
session_start();
if (!isset($_SESSION['exp'])) {
    $_SESSION['exp'] = "";
}

// botones y operadores
if (isset($_POST['btn'])) {

    // Valor del botón presionado
    $valor = $_POST['btn'];

    // Expresión actual guardada en sesión
    $exp = $_SESSION['exp'];

    // Obtener el último carácter de la expresión
    $ultimo = substr($exp, -1);

    // Verifica si el valor presionado es un operador
    if (in_array($valor, ['+', '-', '*'])) {

        // Evita operadores consecutivos (++, --, **)
        if (in_array($ultimo, ['+', '-', '*'])) {
            // Reemplaza el último operador por el nuevo
            $_SESSION['exp'] = substr($exp, 0, -1) . $valor;
        } else {
            // Agrega el operador normalmente
            $_SESSION['exp'] .= $valor;
        }

    } else {
        // Si es numero, simplemente lo agrega a la expresión
        $_SESSION['exp'] .= $valor;
    }
}

// limpiar
if (isset($_POST['clear'])) {
    // Reinicia la expresión
    $_SESSION['exp'] = "";
}

// cuando presiones igual
if (isset($_POST['igual'])) {
    try {
        // eval() evalúa la expresión matemática almacenada
        $_SESSION['exp'] = eval("return " . $_SESSION['exp'] . ";");
    } catch (Throwable $e) {
        // Si ocurre un error, muestra "Error"
        $_SESSION['exp'] = "Error";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/calc.css">
<title>Calculadora</title>
</head>
<body>
<div class="calc">
<form method="POST">

<input type="text" 
<input type="text" value="<?php echo $_SESSION['exp'] ?? ''; ?>" readonly>

<div class="contenedor">

    <!-- numeros -->
    <div class="numeros">
        <button class="btn num" name="btn" value="1">1</button>
        <button class="btn num" name="btn" value="2">2</button>
        <button class="btn num" name="btn" value="3">3</button>

        <button class="btn num" name="btn" value="4">4</button>
        <button class="btn num" name="btn" value="5">5</button>
        <button class="btn num" name="btn" value="6">6</button>

        <button class="btn num" name="btn" value="7">7</button>
        <button class="btn num" name="btn" value="8">8</button>
        <button class="btn num" name="btn" value="9">9</button>

        <button class="btn num" name="btn" value="0">0</button>
    </div>

    <!-- signos de operaciones -->
    <div class="operaciones">
        <button class="btn" name="btn" value="+">+</button>
        <button class="btn" name="btn" value="-">-</button>
        <button class="btn" name="btn" value="*">x</button>
        <button class="btn igual" name="igual">=</button>
        <button class="btn clear" name="clear">C</button>
    </div>

</div>

</form>
</div>

</body>
</html>