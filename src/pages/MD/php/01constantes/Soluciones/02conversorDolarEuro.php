<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conversor de dolares a euros</title>
</head>
<body>
    
<?php
// Definición de la constante de conversión
define("TASA_EURO", 0.91);
$dollars = 100;
// Cálculo de la conversión
$euros = $dollars * TASA_EURO;
// Mostrar el resultado
echo "<h1>La conversión de $dollars dólares a euros es: $euros €</h1>";
?>

</body>
</html>