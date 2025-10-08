<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../src/Validators.php';


// Variables iniciales
$errores = [];
$enviado = ($_SERVER['REQUEST_METHOD'] === 'POST');
$rawN = $_POST['n'] ?? '';
$N = null;
$maximoSeguro = 1000;
$multiplos = [];

if ($enviado) {
  if (!Validators::esEnteroPositivo($rawN)) {
    $errores[] = "Debes ingresar un número entero positivo (1, 2, 3, ...).";
  } else {
    $N = (int)$rawN;
    if ($N > $maximoSeguro) {
      $errores[] = "El número es muy grande. Por favor ingresa un valor menor o igual a $maximoSeguro.";
    } else {
      for ($i = 1; $i <= $N; $i++) {
        $multiplos[] = 4 * $i;
      }
    }
  }
}
?>

<section class="problema-wrapper">
  <div class="problema-card">
    <h2 class="titulo-problema">Problema 3</h2>
    <p class="subtitulo">
      Ingresa un número entero positivo <strong>N</strong> para mostrar los primeros <strong>N múltiplos de 4</strong>.
    </p>

    <?php if ($enviado && $errores): ?>
      <div class="alerta-error">
        <?php foreach ($errores as $e): ?>
          <p>⚠️ <?= Validators::e($e) ?></p>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <form method="post" class="formulario" style="max-width: 360px; margin:auto;">
      <div class="campo">
        <label for="n">Valor de N:</label>
        <input type="text" id="n" name="n" placeholder="Ej: 10"
               value="<?= Validators::e($rawN) ?>" required>
      </div>

      <div class="acciones">
        <button type="submit" class="btn-principal">Generar</button>
        <a href="?p=3" class="btn-secundario">Limpiar</a>
      </div>
    </form>

    <?php if ($enviado && empty($errores)): ?>
      <div class="resultados">
        <h3>Resultado</h3>
        <p>Los primeros <strong><?= $N ?></strong> múltiplos de 4 son:</p>
        <div class="lista-multiplos">
          <?php foreach ($multiplos as $m): ?>
            <span><?= $m ?></span>
          <?php endforeach; ?>
        </div>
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

  .lista-multiplos {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    background: #fff0f5;
    padding: 12px;
    border-radius: 12px;
    border: 1px solid #ffe4ee;
  }

  .lista-multiplos span {
    background: #fff;
    border-radius: 8px;
    padding: 6px 10px;
    font-weight: 500;
    border: 1px solid #ffb6c1;
    box-shadow: 0 1px 4px rgba(0,0,0,0.05);
  }
</style>
