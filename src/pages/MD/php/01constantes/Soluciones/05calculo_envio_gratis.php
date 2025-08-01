<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calcular envío gratuito</title>
</head>
<body>
    
<?php
// Definimos la constante de envío gratuito
define('ENVIO_GRATUITO', 50);
// Definimos la función para calcular el costo de envío
function calcularEnvio($totalCompra) {
    // Verificamos si el total de la compra es mayor o igual al costo de envío gratuito
    if ($totalCompra >= ENVIO_GRATUITO) {
        return 0; // Envío gratuito
    } else {
        return 10; // Costo de envío estándar
    }
}
// Ejemplo de uso
$totalCompra = 60; // Total de la compra
$costoEnvio = calcularEnvio($totalCompra);
// Mostramos el resultado
echo "El costo de envío para una compra de $$totalCompra es: $$costoEnvio";
// Cambiamos el total de la compra para ver el efecto del envío gratuito
$totalCompra = 40; // Total de la compra
$costoEnvio = calcularEnvio($totalCompra);
// Mostramos el resultado
echo "<br>El costo de envío para una compra de $$totalCompra es: $$costoEnvio";
?>
</body>
</html>