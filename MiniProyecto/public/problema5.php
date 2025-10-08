<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../src/Validators.php';

$errores = [];
$edades = [];
$resultados = [
  'Niños' => 0,
  'Adolescentes' => 0,
  'Adultos' => 0,
  'Adultos mayores' => 0
];

$enviado = ($_SERVER['REQUEST_METHOD'] === 'POST');

if ($enviado) {
  for ($i = 1; $i <= 5; $i++) {
    $campo = $_POST["edad$i"] ?? '';
    if (!Validators::esEnteroPositivo($campo)) {
      $errores[] = "La edad #$i debe ser un número entero positivo.";
    } else {
      $edad = (int)$campo;
      if ($edad > 120) {
        $errores[] = "La edad #$i no puede ser mayor a 120 años.";
      } else {
        $edades[] = $edad;
      }
    }
  }

  if (empty($errores)) {
    foreach ($edades as $edad) {
      if ($edad <= 12) $resultados['Niños']++;
      elseif ($edad <= 17) $resultados['Adolescentes']++;
      elseif ($edad <= 64) $resultados['Adultos']++;
      else $resultados['Adultos mayores']++;
    }
  }
}
?>

<section class="problema-wrapper">
  <div class="problema-card">
    <h2 class="titulo-problema">Problema 5</h2>
    <p class="subtitulo">
      Ingresa las edades de <strong>5 personas</strong> y el sistema mostrará cuántas pertenecen a cada categoría.
    </p>

    <?php if ($enviado && $errores): ?>
      <div class="alerta-error">
        <?php foreach ($errores as $e): ?>
          <p>⚠️ <?= Validators::e($e) ?></p>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <form method="post" class="formulario">
      <?php for ($i=1; $i<=5; $i++): $name="edad$i"; ?>
        <div class="campo">
          <label for="<?=$name?>">Edad #<?=$i?>:</label>
          <input type="text" id="<?=$name?>" name="<?=$name?>" placeholder="Ej: 25"
                 value="<?= isset($_POST[$name]) ? Validators::e($_POST[$name]) : '' ?>" required>
        </div>
      <?php endfor; ?>

      <div class="acciones">
        <button type="submit" class="btn-principal">Clasificar</button>
        <a href="?p=5" class="btn-secundario">Limpiar</a>
      </div>
    </form>

    <?php if ($enviado && empty($errores)): ?>
      <div class="resultados">
        <h3>Resultados</h3>
        <table>
          <tr><th>Categoría</th><th>Cantidad</th></tr>
          <?php foreach ($resultados as $categoria => $cantidad): ?>
            <tr><td><?= $categoria ?></td><td><?= $cantidad ?></td></tr>
          <?php endforeach; ?>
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
    padding: 40px 20px 10px;
  }

  .problema-card {
    width: min(720px, 92vw);
    background: #fff;
    border-radius: 18px;
    box-shadow: 0 10px 28px rgba(0,0,0,.08);
    padding: 32px;
    animation: fadeIn 0.6s ease;
    margin-bottom: 10px;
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
  }

  td {
    font-weight: 600;
  }
</style>
