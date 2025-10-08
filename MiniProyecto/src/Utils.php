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
}


