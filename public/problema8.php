<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../src/Validators.php';
require_once __DIR__ . '/../src/Utils.php';

// Problema 8 - Estación del Año
$errores = [];
$enviado = ($_SERVER['REQUEST_METHOD'] === 'POST');
$resultado = null;
$fechaRaw = $_POST['fecha'] ?? '';

if ($enviado) {
  if (trim($fechaRaw) === '') {
    $errores[] = 'Debes seleccionar una fecha.';
  } else {
    // Validamos el formato y la validez usando Validators
    if (!Validators::esFechaISO($fechaRaw)) {
      $errores[] = 'La fecha no tiene un formato válido. Usa el selector de fecha.';
    } else {
      $fecha = DateTime::createFromFormat('Y-m-d', $fechaRaw);
      $estacion = Utils::estacionPorFecha($fecha);
      $resultado = [
        'fecha' => Utils::formatearFecha($fecha),
        'estacion' => $estacion,
        'imagen' => Utils::imagenPorEstacion($estacion)
      ];
    }
  }
}
?>

<section class="problema-wrapper">
  <div class="problema-card">
    <h2 class="titulo-problema">Problema 8</h2>
    <p class="subtitulo">
        Enunciado: Al ingresar una fecha, devolver la estación del año según la tabla.
    </p>

    <?php if ($enviado && $errores): ?>
      <div class="alerta-error">
        <?php foreach ($errores as $e): ?>
          <p>⚠️ <?= Validators::e($e) ?></p>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <form method="post" class="formulario" style="max-width:480px; margin:auto;">
      <div class="campo">
        <label for="fecha">Selecciona una fecha:</label>
        <input type="date" id="fecha" name="fecha" required
               value="<?= isset($_POST['fecha']) ? Validators::e($_POST['fecha']) : '' ?>">
      </div>

      <div class="acciones">
        <button type="submit" class="btn-principal">Calcular estación</button>
        <a href="?p=8" class="btn-secundario">Limpiar</a>
      </div>
    </form>

    <?php if ($enviado && empty($errores) && is_array($resultado)): ?>
      <div class="resultados">
        <h3>Resultado</h3>
        <table>
          <tr><th>Fecha</th><td><?= Validators::e($resultado['fecha']) ?></td></tr>
          <tr>
            <th>Estación</th>
            <td>
              <strong><?= Validators::e($resultado['estacion']) ?></strong>
              <?php if (!empty($resultado['imagen'])): ?>
                <br>
                <img class="estacion-img" src="<?= Validators::e($resultado['imagen']) ?>" alt="Imagen de <?= Validators::e($resultado['estacion']) ?>">
              <?php endif; ?>
            </td>
          </tr>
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
  /* Imagen de la estación (estilos mínimos locales solicitados) */
  .estacion-img { display:block; max-width:220px; width:70%; height:auto; margin:10px auto 0; border-radius:10px; box-shadow:0 6px 18px rgba(0,0,0,0.08); }
</style>
