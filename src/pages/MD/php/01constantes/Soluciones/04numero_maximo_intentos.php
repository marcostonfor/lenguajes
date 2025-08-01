<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Numero máximo de intentos</title>
</head>
<body>
    
<?php
// Definimos una constante para el número máximo de intentos
define('NUMERO_MAXIMO_INTENTOS', 3);
// Definimos una variable para el número de intentos realizados
$intentos_realizados = 0;
// Simulamos un bucle que representa los intentos de un usuario
while ($intentos_realizados < NUMERO_MAXIMO_INTENTOS) {
    // Simulamos un intento
    echo "Intento número: " . ($intentos_realizados + 1) . "<br>";
    $intentos_realizados++;
}
// Comprobamos si se han alcanzado el número máximo de intentos
if ($intentos_realizados >= NUMERO_MAXIMO_INTENTOS) {
    echo "Se ha alcanzado el número máximo de intentos: " . NUMERO_MAXIMO_INTENTOS;
} else {
    echo "Aún quedan intentos disponibles.";
}
?>
</body>
</html>
