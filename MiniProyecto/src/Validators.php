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
}
