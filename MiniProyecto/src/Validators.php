<?php
class Validators {
  public static function esNumeroPositivo(string $v): bool {
    $v = trim($v);
    if ($v === '') return false;
    $normalizado = str_replace(',', '.', $v);
    if (filter_var($normalizado, FILTER_VALIDATE_FLOAT) === false) return false;
    return (float)$normalizado > 0;
  }

  public static function aFloat(string $v): float {
    return (float) str_replace(',', '.', $v);
  }

  public static function e(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
  }

  // 👉 Añade esto
  public static function esEnteroPositivo(string $v): bool {
    return preg_match('/^[1-9]\d*$/', trim($v)) === 1;
  }

  // Valida que una cadena sea un entero y esté dentro de un rango [min, max]
  public static function esEnteroEnRango(string $v, int $min, int $max): bool {
    if (preg_match('/^-?\d+$/', trim($v)) !== 1) return false;
    $n = (int) $v;
    return ($n >= $min && $n <= $max);
  }

  // Valida formato de fecha ISO (YYYY-MM-DD) y que crea un objeto DateTime válido
  public static function esFechaISO(string $v): bool {
    $v = trim($v);
    if ($v === '') return false;

    // Crear DateTime con formato exacto y verificar que formateando de nuevo
    // obtenemos exactamente la misma cadena (esto evita dependencias en getLastErrors()).
    $d = DateTime::createFromFormat('Y-m-d', $v);
    if ($d === false) return false;
    return $d->format('Y-m-d') === $v;
  }
}
