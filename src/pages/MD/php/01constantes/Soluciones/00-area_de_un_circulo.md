---
Title: Solucíon al ejercicío 1
---

# 🧮 Cálculo del Área de un Círculo en PHP

Este documento explica cómo resolver un problema sencillo: calcular el área de un círculo dado su radio, utilizando PHP incrustado en una página HTML.

## 📌 Descripción del Problema

Queremos calcular el área de un círculo con un radio conocido. La fórmula matemática para el área de un círculo es:

\[
\text{Área} = \pi \times r^2
\]

Donde:
- \( \pi \) (pi) es una constante matemática, aproximadamente 3.1416.
- \( r \) es el radio del círculo.

## 🧑‍💻 Solución en PHP

A continuación se muestra el código fuente que implementa esta solución:

```php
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

// Definición del radio
$radio = 5;

// Cálculo del área
$area = PI * ($radio ** 2);

// Mostrar el resultado
echo "<h1>El área de un círculo con radio $radio es: $area</h1>";
?>

</body>
</html>
```

## 🧾 Explicación del Código

- `define("PI", 3.1416);`: Se define una constante llamada `PI` con el valor aproximado de π.
- `$radio = 5;`: Se asigna el valor 5 al radio del círculo.
- `$area = PI * ($radio ** 2);`: Se calcula el área utilizando la fórmula matemática.
- `echo "<h1>...</h1>";`: Se imprime el resultado dentro de una etiqueta HTML `<h1>` para resaltarlo visualmente.

## ✅ Resultado Esperado

Cuando se ejecuta este script en un servidor con soporte PHP, se mostrará en el navegador:

> El área de un círculo con radio 5 es: 78.54

## 🧠 Observaciones

- Puedes cambiar el valor de `$radio` para calcular el área de círculos con diferentes tamaños.
- Para mayor precisión, podrías usar la constante `M_PI` que viene incluida en PHP si tienes habilitada la extensión matemática (`math`).

---

