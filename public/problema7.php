<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../src/Validators.php';
require_once __DIR__ . '/../src/Utils.php';
require_once __DIR__ . '/../src/Views.php';

// -----------------------------------------------------------
// VARIABLES INICIALES
// -----------------------------------------------------------
$errores = [];
$enviado = ($_SERVER['REQUEST_METHOD'] === 'POST');
$numeros = [];
$resultados = [];

// -----------------------------------------------------------
// PROCESAR DATOS DEL FORMULARIO
// -----------------------------------------------------------
if ($enviado) {
  // Separa los números por coma o espacio
  $entrada = $_POST['numeros'] ?? '';
  $partes = preg_split('/[,\s]+/', trim($entrada));

  foreach ($partes as $i => $valor) {
    if ($valor === '') continue; // ignora valores vacíos
    if (!Validators::esNumeroPositivo($valor)) {
      $errores[] = "El valor #" . ($i + 1) . " no es válido. Debe ser un número positivo.";
    } else {
      $numeros[] = Validators::aFloat($valor);
    }
  }

  // ---------------------------------------------------------
  // SI NO HAY ERRORES, USAR LAS FUNCIONES DE UTILS
  // ---------------------------------------------------------
  if (empty($errores) && count($numeros) > 0) {
    $resultados = [
      'Media' => Utils::media($numeros),
      'Desviación estándar' => Utils::desviacion($numeros),
      'Mínimo' => Utils::minimo($numeros),
      'Máximo' => Utils::maximo($numeros)
    ];
  } elseif (empty($errores)) {
    $errores[] = "Por favor ingresa al menos un número.";
  }
}
?>

<!-- -----------------------------------------------------------
     ESTRUCTURA VISUAL (HTML + PHP)
     ----------------------------------------------------------- -->
<section class="problema-wrapper">
  <div class="problema-card">
    <h2 class="titulo-problema">Problema 7</h2>
    <p class="subtitulo">
      Ingresa una lista de números positivos separados por comas o espacios para calcular:
      <strong>media, desviación estándar, mínimo y máximo</strong>.
    </p>

    <!-- Mensajes de error -->
    <?php if ($enviado && $errores): ?>
      <div class="alerta-error">
        <?php foreach ($errores as $e): ?>
          <p>⚠️ <?= Validators::e($e) ?></p>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <!-- Formulario -->
    <form method="post" class="formulario" style="max-width:420px; margin:auto;">
      <div class="campo">
        <label for="numeros">Números:</label>
        <textarea id="numeros" name="numeros" rows="3" placeholder="Ejemplo: 10, 25, 30, 45"><?= isset($_POST['numeros']) ? Validators::e($_POST['numeros']) : '' ?></textarea>
      </div>

      <div class="acciones">
        <button type="submit" class="btn-principal">Calcular</button>
        <a href="?p=7" class="btn-secundario">Limpiar</a>
      </div>
    </form>

    <!-- Resultados -->
    <?php if ($enviado && empty($errores) && !empty($resultados)): ?>
      <div class="resultados">
        <h3>Resultados</h3>
        <table>
          <?php foreach ($resultados as $nombre => $valor): ?>
            <tr>
              <th><?= $nombre ?></th>
              <td><?= number_format($valor, 2, ',', '.') ?></td>
            </tr>
          <?php endforeach; ?>
        </table>
      </div>
      <?= Views::volverAlMenu() ?>
    <?php endif; ?>
  </div>
</section>

