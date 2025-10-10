<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../src/Validators.php';
require_once __DIR__ . '/../src/Utils.php';

// Problema 10 - Ventas por vendedor y producto
$errores = [];
$enviado = ($_SERVER['REQUEST_METHOD'] === 'POST');
$resultado = null;
$detalles = null;

// Parámetros del problema
$NUM_VENDEDORES = 4;
$NUM_PRODUCTOS = 5;

if ($enviado) {
  $raw = $_POST['notas'] ?? '';
  if (trim($raw) === '') {
    $errores[] = 'Debes pegar las notas de ventas en el área de texto.';
  } else {
    $lines = preg_split('/\r?\n/', $raw);
    $res = Utils::procesarNotasVentas($lines, $NUM_VENDEDORES, $NUM_PRODUCTOS);
    $detalles = $res;
    if (!empty($res['errores'])) {
      $errores = array_merge($errores, $res['errores']);
    }
    $resultado = $res['matriz'];
  }
}
?>

<section class="problema-wrapper">
  <div class="problema-card">
    <h2 class="titulo-problema">Problema 10</h2>
    <p class="subtitulo">Enunciado: Use un arreglo bidimensional para procesar las notas de ventas del último mes.
      Ingrese las notas (una por línea) con formato que incluya vendedor, producto y valor. Ejemplos de líneas válidas:
      <ul>
        <li>1, 3, 125.50</li>
        <li>Juan Perez, 2, 40</li>
        <li>3 5 200</li>
      </ul>
      El programa resume las ventas por producto (filas) y por vendedor (columnas) e incluye totales.</p>

    <?php if ($enviado && $errores): ?>
      <div class="alerta-error">
        <?php foreach ($errores as $e): ?>
          <p>⚠️ <?= Validators::e($e) ?></p>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <form method="post" class="formulario" style="max-width:720px; margin:auto;">
      <div class="campo" style="grid-column:1 / -1;">
        <label for="notas">Notas de ventas (una por línea):</label>
        <textarea id="notas" name="notas" rows="10" placeholder="Pega aquí las notas del mes..." style="width:100%; padding:10px; border-radius:8px;"><?= isset($_POST['notas']) ? Validators::e($_POST['notas']) : '' ?></textarea>
      </div>

      <div class="acciones">
        <button type="submit" class="btn-principal">Procesar</button>
        <a href="?p=10" class="btn-secundario">Limpiar</a>
      </div>
    </form>

    <?php if ($enviado && is_array($resultado)): ?>
      <div class="resultados">
        <h3>Resumen de ventas</h3>
        <p>Notas procesadas: <?= isset($detalles['procesadas']) ? $detalles['procesadas'] : 0 ?></p>

        <table>
          <thead>
            <tr>
              <th>Producto \ Vendedor</th>
              <?php for ($v = 1; $v <= $NUM_VENDEDORES; $v++): ?>
                <th>Vendedor <?= $v ?></th>
              <?php endfor; ?>
              <th>Total Producto</th>
            </tr>
          </thead>
          <tbody>
            <?php
              $totalesPorVendedor = array_fill(0, $NUM_VENDEDORES, 0.0);
              $totalGeneral = 0.0;
              for ($p = 0; $p < $NUM_PRODUCTOS; $p++):
                $totalFila = 0.0;
            ?>
              <tr>
                <td style="font-weight:600">Producto <?= $p+1 ?></td>
                <?php for ($v = 0; $v < $NUM_VENDEDORES; $v++):
                  $val = $resultado[$p][$v];
                  $totalFila += $val;
                  $totalesPorVendedor[$v] += $val;
                  $totalGeneral += $val;
                ?>
                  <td><?= number_format($val, 2, ',', '.') ?></td>
                <?php endfor; ?>
                <td style="font-weight:700"><?= number_format($totalFila, 2, ',', '.') ?></td>
              </tr>
            <?php endfor; ?>
          </tbody>
          <tfoot>
            <tr>
              <th>Total Vendedor</th>
              <?php for ($v = 0; $v < $NUM_VENDEDORES; $v++): ?>
                <th><?= number_format($totalesPorVendedor[$v], 2, ',', '.') ?></th>
              <?php endfor; ?>
              <th><?= number_format($totalGeneral, 2, ',', '.') ?></th>
            </tr>
          </tfoot>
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
    text-align: center;
  }

  th {
    background: #fff0f5;
    color: #880E4F;
  }

  td {
    font-weight: 500;
  }

</style>
