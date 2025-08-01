---
Title: Definicíon de constante
---

# Constantes en PHP

> En PHP, una **constante** es un identificador (nombre) para un valor único. Una vez definida, su valor no puede cambiar durante la ejecución del script. Las constantes son útiles para almacenar valores que no deberían modificarse, como configuraciones o valores fijos.

## Características de las constantes
- Se definen utilizando la función `define()` o la palabra clave `const`.
- No llevan el signo `$` al inicio, a diferencia de las variables.
- Son globales y accesibles en todo el script.
- Los nombres de las constantes suelen escribirse en mayúsculas por convención.

---

## Formas de definir constantes

### 1. Usando `define()`
La función `define()` permite definir una constante. Su sintaxis es:

```php
define("NOMBRE_CONSTANTE", "valor");
```

#### Ejemplo:
```php
<?php
define("PI", 3.1416);
define("SALUDO", "Hola, mundo!");

echo PI; // Salida: 3.1416
echo SALUDO; // Salida: Hola, mundo!
?>
```

---

### 2. Usando `const`
La palabra clave `const` se utiliza para definir constantes dentro de clases o en el ámbito global. A diferencia de `define()`, `const` solo puede usarse en tiempo de compilación.

#### Ejemplo:
```php
<?php
const NOMBRE = "PHP";
const VERSION = 8.1;

echo NOMBRE; // Salida: PHP
echo VERSION; // Salida: 8.1
?>
```

---

## Constantes dentro de clases
Las constantes también pueden definirse dentro de clases y accederse utilizando el operador de resolución de ámbito `::`.

#### Ejemplo:
```php
<?php
class Configuracion {
    const BASE_URL = "https://mi-sitio.com";
    const TIEMPO_ESPERA = 30;
}

echo Configuracion::BASE_URL; // Salida: https://mi-sitio.com
echo Configuracion::TIEMPO_ESPERA; // Salida: 30
?>
```

---

## Constantes predefinidas
PHP incluye muchas constantes predefinidas que son útiles para el desarrollo. Algunos ejemplos son:

- `PHP_VERSION`: Versión actual de PHP.
- `PHP_OS`: Sistema operativo en el que se ejecuta PHP.
- `__LINE__`: Número de línea actual en el archivo.
- `__FILE__`: Ruta completa del archivo actual.

#### Ejemplo:
```php
<?php
echo PHP_VERSION; // Salida: 8.1.0 (o la versión instalada)
echo PHP_OS; // Salida: Linux (o el sistema operativo)
echo __LINE__; // Salida: 3 (o el número de línea actual)
echo __FILE__; // Salida: /ruta/a/este/archivo.php
?>
```

---

## Resumen
Las constantes son una herramienta poderosa en PHP para manejar valores inmutables. Puedes definirlas con `define()` o `const`, usarlas en clases o scripts globales, y aprovechar las constantes predefinidas para obtener información del entorno.

```php
// Ejemplo final
define("APP_NAME", "Mi Aplicación");
const VERSION = "1.0";

echo "Bienvenido a " . APP_NAME . " versión " . VERSION;
// Salida: Bienvenido a Mi Aplicación versión 1.0
```
---
