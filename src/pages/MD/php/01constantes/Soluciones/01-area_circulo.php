<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculo del área de un círculo</title>
</head>
<body>

<?php
// Definición de la constante PI
define("PI", 3.1416);
$radio = 5;
// Cálculo del área
$area = PI * ($radio ** 2);
// Mostrar el resultado
echo "<h1>El área de un círculo con radio $radio es: $area</h1>";
?>

</body>
</html>