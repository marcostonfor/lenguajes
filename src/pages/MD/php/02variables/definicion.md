# ![Logo de php](./images/logoClasico.jpeg) Concepto de **variable** en **PHP**, incluyendo su **declaración**, **inicialización** y **tipos**:

---

## 📘 Variables en PHP

### ¿Qué es una variable?

Una **variable** es un espacio de memoria que almacena un valor que puede cambiar durante la ejecución de un programa. En PHP, todas las variables comienzan con el símbolo **\$**.

---

### 🔹 Declaración de una variable

En PHP, **no se necesita declarar explícitamente** el tipo de la variable como en otros lenguajes (como C o Java). PHP es un lenguaje **débilmente tipado y dinámico**, por lo que el tipo se asigna automáticamente según el valor.

**Sintaxis:**

```php
$nombre_variable;
```

Esto crea la variable, aunque **sin asignarle aún un valor**.

---

### 🔹 Inicialización de una variable

Inicializar una variable es simplemente **asignarle un valor por primera vez**. En PHP se hace con el operador de asignación `=`.

**Ejemplo:**

```php
$nombre = "Juan";
$edad = 25;
```

---

### 🔹 Tipos de datos en PHP

PHP puede manejar varios **tipos de datos** básicos:

| Tipo    | Ejemplo                      | Descripción                     |
| ------- | ---------------------------- | ------------------------------- |
| string  | `"Hola mundo"`               | Cadena de texto                 |
| integer | `42`                         | Número entero                   |
| float   | `3.14`                       | Número decimal (punto flotante) |
| boolean | `true`, `false`              | Valor lógico                    |
| array   | `["manzana", "pera", "uva"]` | Conjunto de valores indexados   |
| object  | `new Clase()`                | Instancia de una clase          |
| NULL    | `NULL`                       | Valor nulo (sin contenido)      |

**Ejemplos en código:**

```php
$nombre = "Ana";       // string
$edad = 30;            // integer
$precio = 9.99;        // float
$activo = true;        // boolean
$colores = ["rojo", "verde"];  // array
$persona = new stdClass();     // object
$vacio = NULL;         // null
```

---

### 🧠 Notas importantes

* Los nombres de variables en PHP **distinguen entre mayúsculas y minúsculas** (`$edad` ≠ `$EDAD`).
* No pueden comenzar con un número y deben comenzar con `$` seguido de una letra o guion bajo.

---

<nav>

> #### [README - Texto raíz.](./README.md)

</nav>
