# Mini Proyecto PHP - Sistema de Resolución de Problemas Algorítmicos

## 📋 Descripción General

Aplicación web desarrollada en PHP que implementa la solución de 10 problemas algorítmicos diferentes, aplicando buenas prácticas de programación, arquitectura modular y medidas de seguridad web según estándares OWASP.

## 🎯 Objetivos del Proyecto

- Implementar soluciones algorítmicas variadas en PHP
- Aplicar arquitectura modular con separación de responsabilidades
- Implementar validaciones robustas y prevención de vulnerabilidades XSS
- Crear una interfaz de usuario intuitiva y profesional
- Utilizar programación orientada a objetos para reutilización de código

## 🏗️ Arquitectura del Proyecto

### Estructura de Carpetas

```
MiniProyecto-Luz-y-María/
├── assets/               # Recursos estáticos (imágenes)
│   ├── invierno.png
│   ├── otoño.png
│   ├── primavera.png
│   └── verano.png
├── includes/             # Componentes reutilizables
│   ├── header.php       # Encabezado con navegación
│   └── footer.php       # Pie de página
├── public/               # Archivos públicos accesibles
│   ├── index.php        # Menú principal y cargador de problemas
│   ├── problema1.php    # Estadísticas de 5 números
│   ├── problema2.php    # Suma del 1 al 1000
│   ├── problema3.php    # Múltiplos de 4
│   ├── problema4.php    # Suma pares e impares
│   ├── problema5.php    # Clasificación por edades
│   ├── problema6.php    # Números primos
│   ├── problema7.php    # Tabla de multiplicar
│   ├── problema8.php    # Estación del año
│   ├── problema9.php    # Potencias de un número
│   └── problema10.php   # Matriz de ventas
└── src/                  # Lógica de negocio
    ├── Utils.php        # Funciones de utilidad
    ├── Validators.php   # Validaciones de entrada
    └── Views.php        # Helpers de presentación
```

### Patrón de Arquitectura

**Modelo simplificado MVC (Model-View-Controller)**:
- **Modelo**: Clases en `src/` (Utils, Validators)
- **Vista**: Archivos PHP en `public/` con HTML embebido
- **Controlador**: Lógica de procesamiento en cada archivo de problema

## 🔧 Tecnologías Utilizadas

- **Backend**: PHP 8+
- **Frontend**: HTML5, CSS3 (variables CSS, gradientes, animaciones)
- **Servidor**: Apache (XAMPP)
- **Paradigma**: Programación Orientada a Objetos (POO)

## 🔐 Seguridad Implementada

### Prevención de XSS (Cross-Site Scripting)

Cumplimiento de estándares OWASP mediante:

1. **`htmlspecialchars()` en todas las salidas**:
   ```php
   // Método centralizado en Validators.php
   public static function e(string $s): string {
       return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
   }
   ```
   Uso en vistas: `<?= Validators::e($variable) ?>`

2. **Validaciones con expresiones regulares** (`preg_match`):
   ```php
   // Validación de enteros positivos
   public static function esEnteroPositivo(string $v): bool {
       return preg_match('/^[1-9]\d*$/', trim($v)) === 1;
   }
   ```

3. **Sanitización con funciones nativas**:
   - Validación de rangos de enteros
   - Normalización de números decimales (coma/punto)

## 📦 Componentes Principales

### 1. Clase `Validators` (`src/Validators.php`)

**Responsabilidad**: Validación y sanitización de entradas del usuario.

**Métodos principales**:
- `esNumeroPositivo(string $v): bool` - Valida números decimales positivos
- `esEnteroPositivo(string $v): bool` - Valida enteros positivos con regex
- `esEnteroEnRango(string $v, int $min, int $max): bool` - Valida rango
- `esFechaISO(string $v): bool` - Valida formato YYYY-MM-DD
- `e(string $s): string` - Escape HTML para prevenir XSS
- `aFloat(string $v): float` - Convierte string a float (normaliza coma/punto)

### 2. Clase `Utils` (`src/Utils.php`)

**Responsabilidad**: Funciones de utilidad y lógica de negocio reutilizable.

**Métodos principales**:

**Matemáticos**:
- `media(array $xs): float` - Media aritmética
- `desviacion(array $xs): float` - Desviación estándar
- `minimo(array $xs)` - Valor mínimo
- `maximo(array $xs)` - Valor máximo
- `sumaUnoAN(int $n): int` - Fórmula de Gauss
- `esPar(int $n): bool` - Determina si es par
- `esPrimo(int $n): bool` - Determina si es primo

**Fechas y estaciones**:
- `estacionPorFecha(DateTime $fecha): string` - Retorna estación (hemisferio sur)
- `formatearFecha(DateTime $fecha): string` - Formato dd/mm/YYYY
- `imagenPorEstacion(string $estacion): string` - Ruta de imagen

**Potencias**:
- `generarPotencias(int $base, int $count): array` - Genera array de potencias

**Matrices**:
- `inicializarMatriz(int $filas, int $cols): array` - Matriz de ceros
- `procesarNotasVentas(array $lines, int $numVendedores, int $numProductos): array` - Procesa ventas

### 3. Clase `Views` (`src/Views.php`)

**Responsabilidad**: Helpers de presentación.

**Métodos**:
- `volverAlMenu(string $url): string` - Genera enlace de retorno (requisito 10)

## 🎮 Problemas Implementados

### Problema 1: Estadísticas de 5 Números
**Entrada**: 5 números positivos (decimales)  
**Salida**: Media, desviación estándar, mínimo y máximo  
**Archivo**: `public/problema1.php`

### Problema 2: Suma del 1 al 1000
**Entrada**: Selección de método (bucle for o fórmula de Gauss)  
**Salida**: Resultado 500,500  
**Archivo**: `public/problema2.php`

### Problema 3: Múltiplos de 4
**Entrada**: Número entero positivo N  
**Salida**: Primeros N múltiplos de 4  
**Archivo**: `public/problema3.php`

### Problema 4: Suma Pares e Impares
**Entrada**: Ninguna (cálculo automático)  
**Salida**: Suma de pares e impares del 1 al 200  
**Archivo**: `public/problema4.php`

### Problema 5: Clasificación por Edades
**Entrada**: 5 edades  
**Salida**: Cantidad por categoría (Niños ≤12, Adolescentes 13-17, Adultos 18-64, Adultos mayores ≥65)  
**Archivo**: `public/problema5.php`

### Problema 6: Números Primos
**Entrada**: Número entero positivo N  
**Salida**: Todos los primos entre 1 y N  
**Archivo**: `public/problema6.php`

### Problema 7: Tabla de Multiplicar
**Entrada**: Número entero positivo  
**Salida**: Tabla del 1 al 12  
**Archivo**: `public/problema7.php`

### Problema 8: Estación del Año
**Entrada**: Fecha (date picker)  
**Salida**: Estación según hemisferio sur + imagen representativa  
**Referencia**: Estaciones definidas:
- Verano: 21 dic - 20 mar
- Otoño: 21 mar - 21 jun
- Invierno: 22 jun - 22 sep
- Primavera: 23 sep - 20 dic  

**Archivo**: `public/problema8.php`

### Problema 9: Potencias
**Entrada**: Número del 1 al 9  
**Salida**: Primeras 15 potencias del número  
**Archivo**: `public/problema9.php`

### Problema 10: Matriz de Ventas
**Entrada**: Notas de venta (formato: vendedor, producto, valor)  
**Salida**: Matriz bidimensional con totales por vendedor y producto  
**Parámetros**: 4 vendedores, 5 productos  
**Archivo**: `public/problema10.php`

## 🎨 Diseño Visual

### Paleta de Colores
Variables CSS definidas en `public/index.php`:
```css
--c1:  #ffbedeff;  /* Rosa claro */
--c2:  #faabc5ff;
--c3:  #ff97bfff;
--c4:  #ff7dabff;
--c5:  #ff679fff;
--c6:  #ff508aff;
--c7:  #ff3f82ff;
--c8:  #ff209bff;
--c9:  #ff15a1ff;
--c10: #ff009dff;  /* Magenta oscuro */
```

### Características Visuales
- **Fondo**: Degradados radiales con paleta rosa-magenta
- **Tarjetas**: Fondo blanco, bordes redondeados (18px), sombras suaves
- **Botones**: Degradados dinámicos, efectos hover con elevación
- **Navegación**: Menú horizontal responsivo con 10 problemas
- **Animaciones**: Transiciones suaves (0.2-0.3s) en hover y focus
- **Tipografía**: System fonts (system-ui, Segoe UI, Roboto)

### Responsive Design
- Ancho máximo: `min(720px, 92vw)`
- Grid adaptativo para campos de entrada
- Viewport meta tag configurado

## 🚀 Instalación y Uso

### Requisitos Previos
- XAMPP (o cualquier servidor Apache + PHP 8+)
- Navegador web moderno

### Pasos de Instalación

1. **Clonar/Descargar el proyecto**:
   ```bash
   git clone https://github.com/mariaafferrerv/MiniProyecto-Luz-y-Mar-a-.git
   ```

2. **Mover a htdocs**:
   ```bash
   # Windows (XAMPP)
   C:\xampp\htdocs\MiniProyecto-Luz-y-María\
   ```

3. **Iniciar servidor Apache** desde XAMPP Control Panel

4. **Acceder en navegador**:
   ```
   http://localhost/MiniProyecto-Luz-y-María/public/index.php
   ```

### Navegación

**Menú Principal** (Requisito 9):
- Acceso directo a los 10 problemas mediante enlaces GET (`?p=1`, `?p=2`, etc.)
- Cada problema incluye botón "Volver al menú" (Requisito 10)

**URLs directas**:
```
http://localhost/MiniProyecto-Luz-y-María/public/index.php?p=1  # Problema 1
http://localhost/MiniProyecto-Luz-y-María/public/index.php?p=2  # Problema 2
...
http://localhost/MiniProyecto-Luz-y-María/public/index.php?p=10 # Problema 10
```

## 📝 Validaciones Implementadas

### Por Tipo de Dato

| Tipo | Método | Descripción |
|------|--------|-------------|
| Decimal positivo | `esNumeroPositivo()` | Acepta punto/coma, valida > 0 |
| Entero positivo | `esEnteroPositivo()` | Regex `/^[1-9]\d*$/` |
| Rango de enteros | `esEnteroEnRango()` | Valida entre min y max |
| Fecha ISO | `esFechaISO()` | Formato YYYY-MM-DD con DateTime |

### Mensajes de Error

Formato unificado:
```php
⚠️ [Mensaje descriptivo del error]
```

Ejemplos:
- "Debes ingresar un número entero positivo (1, 2, 3, ...)."
- "El número es muy grande. Por favor ingresa un valor menor o igual a 1000."
- "La fecha no tiene un formato válido. Usa el selector de fecha."

## 🧪 Casos de Uso y Ejemplos

### Problema 1 - Estadísticas
```
Entrada: 10, 20.5, 15, 30, 25.5
Salida:
  Media: 20.20
  Desviación estándar: 7.42
  Mínimo: 10.00
  Máximo: 30.00
```

### Problema 8 - Estación del Año
```
Entrada: 2025-01-15
Salida: Verano + imagen verano.png
```

### Problema 9 - Potencias
```
Entrada: 4
Salida:
  4^1 = 4
  4^2 = 16
  4^3 = 64
  ...
  4^15 = 1,073,741,824
```

### Problema 10 - Matriz de Ventas
```
Entrada (formato libre):
1, 3, 125.50
2, 1, 200
4, 5, 350.75

Salida: Tabla con totales por vendedor/producto
```

## ✅ Cumplimiento de Requisitos

### Requisitos Técnicos Cumplidos

| # | Requisito | Estado | Ubicación |
|---|-----------|--------|-----------|
| 7 | Funciones de validación (`preg_match`, `filter_var`, `htmlspecialchars`) | ✅ | `src/Validators.php` |
| 9 | Menú de selección de problemas | ✅ | `public/index.php` (líneas 78-82) |
| 10 | Enlace "Volver al menú" con función y parámetro URL | ✅ | `src/Views.php::volverAlMenu()` |
| - | Prevención XSS (OWASP) | ✅ | `Validators::e()` usado en todas las vistas |

### Seguridad OWASP

**Apéndice A - Scripts entre sitios (XSS)**:
- ✅ Uso de `htmlspecialchars()` con `ENT_QUOTES` y `UTF-8`
- ✅ Escape de todas las salidas de usuario
- ✅ Validación de entradas antes de procesamiento
- ✅ Sanitización con expresiones regulares y validaciones nativas

## 🔄 Flujo de Ejecución

```
1. Usuario accede a index.php
2. Se muestra menú con 10 problemas
3. Usuario selecciona problema (?p=N)
4. index.php carga problema correspondiente
5. Usuario completa formulario
6. POST → Validación en Validators
7. Procesamiento en Utils (si aplica)
8. Resultados mostrados con escape HTML
9. Botón "Volver al menú" para nueva selección
```

## 📚 Buenas Prácticas Implementadas

1. **Reutilización de código**: Clases estáticas con métodos compartidos
2. **Separación de responsabilidades**: Lógica/Validación/Vista separadas
3. **Validación en capas**: Cliente (HTML5) + Servidor (PHP)
4. **Nomenclatura descriptiva**: Variables y métodos autoexplicativos
5. **Comentarios claros**: Documentación inline en métodos complejos
6. **Manejo de errores**: Arrays de errores con mensajes específicos
7. **Seguridad first**: Escape HTML en todas las salidas
8. **DRY (Don't Repeat Yourself)**: Funciones centralizadas

## 🎓 Conceptos Aplicados

- Programación Orientada a Objetos (POO)
- Métodos estáticos y de clase
- Arrays asociativos y multidimensionales
- Expresiones regulares (regex)
- Manipulación de fechas con DateTime
- Algoritmos matemáticos (Gauss, primos, desviación estándar)
- Estructuras de control (for, foreach, while)
- Validación de formularios
- Arquitectura MVC simplificada

## 🐛 Limitaciones Conocidas

1. **Problema 6 y 10**: Límites de tamaño (10,000 y matriz 4x5) para prevenir timeout
2. **Problema 10**: Parsing flexible acepta múltiples formatos pero puede fallar con formatos muy irregulares
3. **Fechas**: Validación asume calendario gregoriano estándar
4. **Decimal separator**: Acepta punto y coma pero no notación científica

## 📄 Licencia

Proyecto educativo - Mini Proyecto PHP  
Desarrollado como ejercicio académico de programación web

---

## 👥 Información del Proyecto

**Nombre del proyecto**: Mini Proyecto PHP - Sistema de Resolución de Problemas Algorítmicos  
**Repositorio**: [MiniProyecto-Luz-y-Mar-a-](https://github.com/mariaafferrerv/MiniProyecto-Luz-y-Mar-a-)  
**Branch**: luzbranch  
**Versión**: 1.0  
**Fecha**: 2025  
**Lenguaje**: PHP 8+  
**Framework**: Ninguno (PHP vanilla)
