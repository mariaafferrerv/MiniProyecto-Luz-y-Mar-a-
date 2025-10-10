<?php
// public/index.php

// Variable para saber qué problema abrir (?p=1, ?p=2, etc.)
$p = $_GET['p'] ?? null;

// Incluir clases y funciones
require_once __DIR__.'/../src/Views.php';
require_once __DIR__.'/../src/Validators.php';
require_once __DIR__.'/../src/Utils.php';
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Mini Proyecto – Menú</title>
<style>
  :root{
    /* Paleta base (de claro a oscuro) */
    --c1:  #ffbedeff;
    --c2:  #faabc5ff;
    --c3:  #ff97bfff;
    --c4:  #ff7dabff;
    --c5:  #ff679fff;
    --c6:  #ff508aff;
    --c7:  #ff3f82ff;
    --c8:  #ff209bff;
    --c9:  #ff15a1ff;
    --c10: #ff009dff;

    --bg: #FAFAFA;
    --card: #FFFFFF;
    --text-main:#222;
    --text-muted:#666;
  }

  body{
    margin:0;
    font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
    background:
      radial-gradient(1200px 600px at 10% 0%, var(--c2), transparent),
      radial-gradient(1000px 500px at 90% 100%, var(--c4), transparent),
      var(--bg);
    color: var(--text-main);
  }

  .menu-wrapper{
    min-height: 100dvh;
    display: grid;
    place-items: center;
    padding: 24px;
  }

  .menu-card{
    width: min(720px, 92vw);
    background: var(--card);
    border-radius: 18px;
    box-shadow: 0 10px 28px rgba(0,0,0,.06);
    padding: 28px;
  }

  .menu-title{
    margin:0 0 4px;
    font-size: clamp(22px, 2.6vw, 28px);
    font-weight: 700;
  }
  .menu-sub{
    margin:0 0 18px;
    color: var(--text-muted);
    font-size: 14px;
  }

  .menu-list{
    list-style:none;
    margin:0;
    padding:0;
    display:grid;
    gap:12px;
  }

  .menu-item{
    display:flex;
    align-items:center;
    justify-content:space-between;
    text-decoration:none;
    font-weight:600;
    padding:14px 16px;
    border-radius:12px;
    background:#fff;
    border:1px solid #eee;
    color:var(--text-main);
    transition: transform .22s ease,
                background .22s ease,
                color .22s ease,
                border-color .22s ease,
                box-shadow .22s ease;
    will-change: transform, box-shadow, background;
  }
  .menu-item .chevron{
    opacity:.7;
    transition: transform .22s ease, opacity .22s ease;
  }
  .menu-item:hover{
    color:#fff;
    transform: translateY(-3px);
    border-color: transparent;
    box-shadow: 0 14px 26px rgba(0,0,0,.16);
  }
  .menu-item:hover .chevron{
    transform: translateX(3px);
    opacity:1;
  }

  /* Degradados */
  .menu-list li:nth-child(1)  .menu-item{ --a: var(--c1);  --b: var(--c2);  }
  .menu-list li:nth-child(2)  .menu-item{ --a: var(--c2);  --b: var(--c3);  }
  .menu-list li:nth-child(3)  .menu-item{ --a: var(--c3);  --b: var(--c4);  }
  .menu-list li:nth-child(4)  .menu-item{ --a: var(--c4);  --b: var(--c5);  }
  .menu-list li:nth-child(5)  .menu-item{ --a: var(--c5);  --b: var(--c6);  }
  .menu-list li:nth-child(6)  .menu-item{ --a: var(--c6);  --b: var(--c7);  }
  .menu-list li:nth-child(7)  .menu-item{ --a: var(--c7);  --b: var(--c8);  }
  .menu-list li:nth-child(8)  .menu-item{ --a: var(--c8);  --b: var(--c9);  }
  .menu-list li:nth-child(9)  .menu-item{ --a: var(--c9);  --b: var(--c10); }
  .menu-list li:nth-child(10) .menu-item{ --a: var(--c10); --b: #a52d4f; }
  .menu-item:hover{ background: linear-gradient(135deg, var(--a) 0%, var(--b) 100%); }

  .problem-card {
    width: min(720px, 92vw);
    background: #fff;
    border-radius: 18px;
    box-shadow: 0 10px 28px rgba(0,0,0,.06);
    padding: 28px;
    margin: 40px auto;
  }
</style>
</head>
<body>
  <section class="menu-wrapper">
    <?php if (!$p): ?>
     

      <!-- Menú principal -->
      <div class="menu-card">
        <h1 class="menu-title">Mini Proyecto – Menú</h1>
        <p class="menu-sub">Selecciona un problema para ejecutarlo</p>
        <ul class="menu-list">
          <?php for ($i=1; $i<=10; $i++): ?>
            <li><a class="menu-item" href="?p=<?=$i?>"><span>Problema #<?=$i?></span><span class="chevron">›</span></a></li>
          <?php endfor; ?>
        </ul>
      </div>

    <?php else: ?>
      <!-- Carga del problema -->
      <div class="problem-card">
        <?php
          switch ($p) {
            case '1': require __DIR__.'/problema1.php'; break;
            case '2': require __DIR__.'/problema2.php'; break;
            case '3': require __DIR__.'/problema3.php'; break;
            case '4': require __DIR__.'/problema4.php'; break;
            case '5': require __DIR__.'/problema5.php'; break;
            case '6': require __DIR__.'/problema6.php'; break;
            case '7': require __DIR__.'/problema7.php'; break;
            case '8': require __DIR__.'/problema8.php'; break;
            case '9': require __DIR__.'/problema9.php'; break;
            case '10': require __DIR__.'/problema10.php'; break;
            default: echo "<p>Problema no encontrado.</p>";
          }
          echo Views::volverAlMenu('index.php');
        ?>
      </div>
    <?php endif; ?>
  </section>

  <?php require_once __DIR__.'/../includes/footer.php'; ?>
</body>
</html>
