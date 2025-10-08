<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../src/Validators.php';
require_once __DIR__ . '/../src/Utils.php';

// Inicialización de variables
$errores = [];
$numeros = [];
$enviado = ($_SERVER['REQUEST_METHOD'] === 'POST');

// Si se envía el formulario
if ($enviado) {
  for ($i = 1; $i <= 5; $i++) {
    $valor = $_POST["n$i"] ?? '';
    if (!Validators::esNumeroPositivo($valor)) {
      $errores[] = "El número $i no es válido. Debe ser positivo (usa punto o coma).";
    } else {
      $numeros[] = Validators::aFloat($valor);
    }
  }
}

// Si todo está correcto, calcular resultados
if ($enviado && empty($errores)) {
  $media = Utils::media($numeros);
  $desv  = Utils::desviacion($numeros);
  $min   = Utils::minimo($numeros);
  $max   = Utils::maximo($numeros);
}
?>

<section class="problema-wrapper">
  <div class="problema-card">
    <h2 class="titulo-problema">Problema 1</h2>
    <p class="subtitulo">Ingresa <strong>5 números positivos</strong> para calcular la media, desviación estándar, mínimo y máximo.</p>

    <?php if ($enviado && $errores): ?>
      <div class="alerta-error">
        <?php foreach ($errores as $e): ?>
          <p>⚠️ <?= Validators::e($e) ?></p>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <form method="post" class="formulario">
      <?php for ($i=1; $i<=5; $i++): $nombre = "n$i"; ?>
        <div class="campo">
          <label for="<?=$nombre?>">Número <?=$i?>:</label>
          <input type="text" id="<?=$nombre?>" name="<?=$nombre?>"
                 value="<?= isset($_POST[$nombre]) ? Validators::e($_POST[$nombre]) : '' ?>"
                 placeholder="Ej: 12.5" required>
        </div>
      <?php endfor; ?>

      <div class="acciones">
        <button type="submit" class="btn-principal">Calcular</button>
        <a href="?p=1" class="btn-secundario">Limpiar</a>
      </div>
    </form>

    <?php if ($enviado && empty($errores)): ?>
      <div class="resultados">
        <h3>Resultados</h3>
        <table>
          <tr><th>Media</th><td><?= number_format($media, 2, ',', '.') ?></td></tr>
          <tr><th>Desviación estándar</th><td><?= number_format($desv, 2, ',', '.') ?></td></tr>
          <tr><th>Mínimo</th><td><?= number_format($min, 2, ',', '.') ?></td></tr>
          <tr><th>Máximo</th><td><?= number_format($max, 2, ',', '.') ?></td></tr>
        </table>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<style>
  body {
    background:
      radial-gradient(1200px 600px at 10% 0%, #faabc5ff, transparent),
      radial-gradient(1000px 500px at 90% 100%, #ff7dabff, transparent),
      #FAFAFA;
    font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
    color: #222;
    margin: 0;
    padding: 0;
  }

  .problema-wrapper {
    display: flex;
    justify-content: center;
    align-items: flex-start;
    min-height: 80vh;
    padding: 40px 20px 10px; /* reduce espacio inferior */
  }

  .problema-card {
    width: min(720px, 92vw);
    background: #fff;
    border-radius: 18px;
    box-shadow: 0 10px 28px rgba(0,0,0,.08);
    padding: 32px;
    animation: fadeIn 0.6s ease;
    margin-bottom: 10px; /* acercamos más al footer */
  }

  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
  }

  .titulo-problema {
    margin: 0;
    font-size: 26px;
    color: #880E4F;
    font-weight: 700;
  }

  .subtitulo {
    margin: 6px 0 18px;
    color: #666;
    font-size: 15px;
  }

  .alerta-error {
    background: #fff0f5;
    border: 1px solid #ffb6c1;
    color: #7a1e3a;
    padding: 12px;
    border-radius: 10px;
    margin-bottom: 20px;
  }

  .formulario {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
    gap: 16px;
  }

  .campo label {
    display: block;
    margin-bottom: 6px;
    color: #880E4F;
    font-weight: 600;
  }

  .campo input {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #ddd;
    border-radius: 10px;
    font-size: 14px;
    transition: border-color .2s ease, box-shadow .2s ease;
  }

  .campo input:focus {
    outline: none;
    border-color: #f06292;
    box-shadow: 0 0 0 3px rgba(240,98,146,0.2);
  }

  .acciones {
    grid-column: 1 / -1;
    display: flex;
    justify-content: center;
    gap: 12px;
    margin-top: 16px;
  }

  .btn-principal {
    background: linear-gradient(135deg, #ff97bf, #ff209bff);
    border: none;
    color: #fff;
    padding: 10px 18px;
    border-radius: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }

  .btn-principal:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
  }

  .btn-secundario {
    background: #fff;
    border: 1px solid #ddd;
    color: #222;
    text-decoration: none;
    padding: 10px 18px;
    border-radius: 12px;
    font-weight: 600;
    transition: background 0.3s ease;
  }

  .btn-secundario:hover {
    background: #ffe4ee;
  }

  .resultados {
    margin-top: 24px;
  }

  .resultados h3 {
    color: #880E4F;
    font-size: 18px;
    margin-bottom: 10px;
  }

  table {
    width: 100%;
    border-collapse: collapse;
  }

  th, td {
    border: 1px solid #eee;
    padding: 10px;
    text-align: left;
  }

  th {
    background: #fff0f5;
    color: #880E4F;
    width: 40%;
  }
</style>

