<?php
class Utils {
  // Media aritmética
  public static function media(array $xs): float {
    return array_sum($xs) / max(count($xs), 1);
  }

  // Desviación estándar
  public static function desviacion(array $xs): float {
    $n = count($xs);
    if ($n === 0) return 0.0;
    $m = self::media($xs);
    $acum = 0.0;
    foreach ($xs as $x) $acum += ($x - $m) ** 2;
    return sqrt($acum / $n);
  }

  // Valor mínimo
  public static function minimo(array $xs) {
    return min($xs);
  }

  // Valor máximo
  public static function maximo(array $xs) {
    return max($xs);
  }

  // Suma del 1 a N (fórmula de Gauss)
  public static function sumaUnoAN(int $n): int {
    return (int)(($n * ($n + 1)) / 2);
  }

  // Determina si un número es par
  public static function esPar(int $n): bool {
    return $n % 2 === 0;
  }

  // 👉 Determina si un número es primo
  public static function esPrimo(int $n): bool {
    if ($n < 2) return false;
    for ($i = 2; $i <= sqrt($n); $i++) {
      if ($n % $i === 0) return false;
    }
    return true;
  }

  // Devuelve la estación (hemisferio sur) para una fecha dada
  public static function estacionPorFecha(DateTime $fecha): string {
    $month = (int)$fecha->format('n');
    $day = (int)$fecha->format('j');

    // Verano:   Del 21 de diciembre al 20 de marzo
    // Otoño:    Del 21 de marzo al 21 de junio
    // Invierno: Del 22 de junio al 22 de septiembre
    // Primavera:Del 23 de septiembre al 20 de diciembre
    if (( $month == 12 && $day >= 21 ) || $month == 1 || $month == 2 || ($month == 3 && $day <= 20)) {
      return 'Verano';
    } elseif (($month == 3 && $day >= 21) || $month == 4 || $month == 5 || ($month == 6 && $day <= 21)) {
      return 'Otoño';
    } elseif (($month == 6 && $day >= 22) || $month == 7 || $month == 8 || ($month == 9 && $day <= 22)) {
      return 'Invierno';
    }
    return 'Primavera';
  }

  // Formatea una fecha DateTime a dd/mm/YYYY
  public static function formatearFecha(DateTime $fecha): string {
    return $fecha->format('d/m/Y');
  }

  // Devuelve la ruta de la imagen correspondiente a una estación (hemisferio sur)
  public static function imagenPorEstacion(string $estacion): string {
    $mapeo = [
      'Verano' => '../assets/verano.png',
      'Otoño' => '../assets/otoño.png',
      'Invierno' => '../assets/invierno.png',
      'Primavera' => '../assets/primavera.png',
    ];
    return $mapeo[$estacion] ?? '';
  }

  // Genera un array de potencias para una base entera: devuelve [['exp'=>i,'valor'=>v], ...]
  public static function generarPotencias(int $base, int $count = 15): array {
    $out = [];
    for ($i = 1; $i <= $count; $i++) {
      $out[] = ['exp' => $i, 'valor' => pow($base, $i)];
    }
    return $out;
  }

  // Inicializa una matriz de filas x cols con ceros (float)
  public static function inicializarMatriz(int $filas, int $cols): array {
    $m = [];
    for ($i = 0; $i < $filas; $i++) {
      $m[$i] = array_fill(0, $cols, 0.0);
    }
    return $m;
  }

  // Procesa un array de líneas (notas) y suma ventas en una matriz [producto][vendedor]
  // Cada línea puede tener formato: vendor,product,value o cualquier texto donde los últimos 3 campos sean vendor,product,value
  public static function procesarNotasVentas(array $lines, int $numVendedores = 4, int $numProductos = 5): array {
    $mat = self::inicializarMatriz($numProductos, $numVendedores);
    $errores = [];
    $processed = 0;

    foreach ($lines as $idx => $raw) {
      $lineNumber = $idx + 1;
      $raw = trim($raw);
      if ($raw === '') continue; // ignorar líneas vacías

      // Separadores comunes
      $parts = preg_split('/\s*,\s*|\s+;\s+|\s+\|\s+|\s+/', $raw);

      if (count($parts) < 3) {
        $errores[] = "Línea $lineNumber: formato inválido (se esperan al menos 3 campos).";
        continue;
      }

      // Tomamos los últimos 3 elementos como vendor, product, value
      $vendorRaw = $parts[count($parts)-3];
      $productRaw = $parts[count($parts)-2];
      $valueRaw = $parts[count($parts)-1];

      // Normalizar valor (coma -> punto)
      $valueNorm = str_replace(',', '.', $valueRaw);

      // Validaciones
      if (!Validators::esEnteroEnRango((string)$vendorRaw, 1, $numVendedores)) {
        $errores[] = "Línea $lineNumber: número de vendedor inválido ('$vendorRaw'). Debe ser 1-$numVendedores.";
        continue;
      }
      if (!Validators::esEnteroEnRango((string)$productRaw, 1, $numProductos)) {
        $errores[] = "Línea $lineNumber: número de producto inválido ('$productRaw'). Debe ser 1-$numProductos.";
        continue;
      }
      if (!Validators::esNumeroPositivo((string)$valueNorm)) {
        $errores[] = "Línea $lineNumber: valor inválido ('$valueRaw'). Debe ser un número positivo.";
        continue;
      }

      $vendor = (int)$vendorRaw;
      $product = (int)$productRaw;
      $valor = (float)$valueNorm;

      // Sumar en matriz (filas = producto-1, cols = vendor-1)
      $mat[$product-1][$vendor-1] += $valor;
      $processed++;
    }

    return ['matriz' => $mat, 'errores' => $errores, 'procesadas' => $processed];
  }
}


