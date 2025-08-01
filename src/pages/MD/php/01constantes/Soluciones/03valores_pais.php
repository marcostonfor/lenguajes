<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Constantes de un país</title>
</head>
<body>
    
<?php
//Definicíon de constantes
define("PAIS", "España");
define("CAPITAL", "Madrid");
define("MONEDA", "Euro");
//Definición del resultado
$resultado = "El país es " . PAIS . ", su capital es " . CAPITAL . " su moneda es el " . MONEDA . " €.";
//Impresión del resultado
echo "<h1>Constantes de un país</h1>";
echo "<p>$resultado</p>";
?>
</body>
</html>