<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../src/Validators.php';
require_once __DIR__ . '/../src/Utils.php';

// Plantilla para Problema 8 - pendiente de enunciado
$errores = [];
$enviado = ($_SERVER['REQUEST_METHOD'] === 'POST');
$resultado = null;

if ($enviado) {
  // Aquí irá la validación e implementación según el enunciado del PDF
  $input = $_POST['input'] ?? '';
  if (trim($input) === '') {
    $errores[] = 'Debes ingresar los datos requeridos por el problema.';
  } else {
    // Ejemplo: guardamos el input como resultado hasta recibir el enunciado
    $resultado = 'Pendiente: implementar la lógica usando el enunciado del PDF. Valor enviado: ' . Validators::e($input);
  }
}
?>

<section class="problema-wrapper">
  <div class="problema-card">
    <h2 class="titulo-problema">Problema 8</h2>
    <p class="subtitulo">Enunciado: (pendiente) — copia el texto del PDF aquí o confirma que implemente según el PDF.</p>

    <?php if ($enviado && $errores): ?>
      <div class="alerta-error">
        <?php foreach ($errores as $e): ?>
          <p>⚠️ <?= Validators::e($e) ?></p>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <form method="post" class="formulario" style="max-width:480px; margin:auto;">
      <div class="campo">
        <label for="input">Entrada (ejemplo):</label>
        <input type="text" id="input" name="input" placeholder="Ingresa los datos aquí"
               value="<?= isset($_POST['input']) ? Validators::e($_POST['input']) : '' ?>">
      </div>

      <div class="acciones">
        <button type="submit" class="btn-principal">Procesar</button>
        <a href="?p=8" class="btn-secundario">Limpiar</a>
      </div>
    </form>

    <?php if ($enviado && empty($errores)): ?>
      <div class="resultados">
        <h3>Resultado</h3>
        <p><?= $resultado ?></p>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<style>
  /* Reutiliza el mismo estilo que los otros problemas para consistencia visual */
  body { background: radial-gradient(1200px 600px at 10% 0%, #faabc5ff, transparent), radial-gradient(1000px 500px at 90% 100%, #ff7dabff, transparent), #FAFAFA; font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif; color: #222; margin:0; padding:0; }
  .problema-wrapper { display:flex; justify-content:center; align-items:flex-start; min-height:80vh; padding:40px 20px 10px; }
  .problema-card { width:min(720px,92vw); background:#fff; border-radius:18px; box-shadow:0 10px 28px rgba(0,0,0,.08); padding:32px; animation:fadeIn .6s ease; margin-bottom:10px; }
  @keyframes fadeIn { from{opacity:0; transform:translateY(10px);} to{opacity:1; transform:translateY(0);} }
  .titulo-problema { margin:0; font-size:26px; color:#880E4F; font-weight:700; }
  .subtitulo { margin:6px 0 18px; color:#666; font-size:15px; }
  .alerta-error { background:#fff0f5; border:1px solid #ffb6c1; color:#7a1e3a; padding:12px; border-radius:10px; margin-bottom:20px; }
  .formulario { display:grid; grid-template-columns: repeat(auto-fit, minmax(160px,1fr)); gap:16px; }
  .campo label { display:block; margin-bottom:6px; color:#880E4F; font-weight:600; }
  .campo input { width:100%; padding:10px 12px; border:1px solid #ddd; border-radius:10px; font-size:14px; }
  .acciones { grid-column:1 / -1; display:flex; justify-content:center; gap:12px; margin-top:16px; }
  .btn-principal { background:linear-gradient(135deg,#ff97bf,#ff209bff); border:none; color:#fff; padding:10px 18px; border-radius:12px; font-weight:600; cursor:pointer; }
  .btn-secundario { background:#fff; border:1px solid #ddd; color:#222; text-decoration:none; padding:10px 18px; border-radius:12px; font-weight:600; }
  .resultados { margin-top:24px; }
  .resultados h3 { color:#880E4F; font-size:18px; margin-bottom:10px; }
</style>
