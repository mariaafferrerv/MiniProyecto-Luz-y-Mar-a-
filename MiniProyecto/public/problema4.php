<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../src/Utils.php';

// Variables
$sumaPares = 0;
$sumaImpares = 0;

// Recorrer del 1 al 200
for ($i = 1; $i <= 200; $i++) {
  if (Utils::esPar($i)) {
    $sumaPares += $i;
  } else {
    $sumaImpares += $i;
  }
}
?>

<section class="problema-wrapper">
  <div class="problema-card">
    <h2 class="titulo-problema">Problema 4</h2>
    <p class="subtitulo">
      Calcular la <strong>suma de los números pares</strong> y la <strong>suma de los números impares</strong> del 1 al 200.
    </p>

    <div class="resultados">
      <h3>Resultados</h3>
      <table>
        <tr><th>Suma de números pares</th><td><?= number_format($sumaPares, 0, ',', '.') ?></td></tr>
        <tr><th>Suma de números impares</th><td><?= number_format($sumaImpares, 0, ',', '.') ?></td></tr>
      </table>
    </div>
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
    width: 50%;
  }

  td {
    font-weight: 600;
  }
</style>
