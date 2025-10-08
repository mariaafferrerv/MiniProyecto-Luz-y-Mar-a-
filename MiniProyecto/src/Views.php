<?php
class Views {
  public static function volverAlMenu(string $url = 'index.php'): string {
    $u = htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
    return '<p style="margin-top:16px"><a href="'.$u.'">← Volver al menú</a></p>';
  }
}
