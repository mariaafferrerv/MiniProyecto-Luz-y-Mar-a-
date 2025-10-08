<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../src/Utils.php';

// Variables iniciales
$enviado = ($_SERVER['REQUEST_METHOD'] === 'POST');
$metodo = $_POST['metodo'] ?? 'for';
$n = 1000;
$resultado = null;
$explicacion = '';

if ($enviado) {
  if ($metodo === 'for') {
    $suma = 0;
    for ($i = 1; $i <= $n; $i++) {
      $suma += $i;
    }
    $resultado = $suma;
    $explicacion = "Usamos un bucle <strong>for</strong> que suma uno por uno desde 1 hasta $n.";
  } else {
    $resultado = Utils::sumaUnoAN($n);
    $explicacion = "Usamos la <strong>fórmula de Gauss</strong>: n × (n + 1) / 2, con n = $n.";
  }
}
?>

<section class="problema-wrapper">
  <div class="problema-card">
    <h2 class="titulo-problema">Problema 2</h2>
    <p class="subtitulo">Calcular la <strong>suma de los números del 1 al <?=$n?></strong>.  
      El resultado esperado es <strong>500 500</strong>.</p>

    <form method="post" class="formulario" style="max-width: 400px; margin:auto;">
      <label style="color:#880E4F; font-weight:600;">Selecciona el método:</label>

      <div class="opciones">
        <label><input type="radio" name="metodo" value="for" <?= $metodo==='for'?'checked':'' ?>> Bucle for</label>
        <label><input type="radio" name="metodo" value="gauss" <?= $metodo==='gauss'?'checked':'' ?>> Fórmula de Gauss</label>
      </div>

      <div class="acciones">
        <button type="submit" class="btn-principal">Calcular</button>
      </div>
    </form>

    <?php if ($enviado): ?>
      <div class="resultados">
        <h3>Resultado</h3>
        <p><?=$explicacion?></p>
        <table>
          <tr><th>Resultado obtenido</th><td><strong><?= number_format($resultado, 0, ',', '.') ?></strong></td></tr>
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

  .formulario {
    display: flex;
    flex-direction: column;
    gap: 12px;
  }

  .opciones {
    display: flex;
    flex-direction: column;
    gap: 6px;
    margin: 8px 0;
  }

  .opciones label {
    font-size: 15px;
    color: #333;
  }

  .acciones {
    text-align: center;
    margin-top: 10px;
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

  .resultados {
    margin-top: 24px;
  }

  .resultados h3 {
    color: #880E4F;
    font-size: 18px;
    margin-bottom: 10px;
  }

  .resultados p {
    margin-bottom: 12px;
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
