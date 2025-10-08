<?php // includes/header.php ?>
<header class="header">
  <div class="header-container">
    <h1 class="titulo">Mini Proyecto PHP</h1>
    <nav class="nav">
      <a href="../public/index.php" class="nav-link">Inicio</a>
      <?php for ($i = 1; $i <= 10; $i++): ?>
        <a href="index.php?p=<?=$i?>" class="nav-link">Problema <?=$i?></a>
      <?php endfor; ?>
    </nav>
  </div>
</header>

<style>
  .header {
    background: linear-gradient(90deg, #ffbede, #faabc5, #ff7dab);
    padding: 10px 0;
    box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    border-radius: 0 0 12px 12px;
  }
  .header-container {
    max-width: 900px;
    margin: 0 auto;
    padding: 0 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
  }
  .titulo {
    margin: 0;
    font-size: 20px;
    font-weight: bold;
    color: #880E4F;
  }
  .nav {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
  }
  .nav-link {
    text-decoration: none;
    padding: 6px 10px;
    border-radius: 8px;
    font-weight: 600;
    color: #880E4F;
    transition: all 0.2s ease;
  }
  .nav-link:hover {
    background: #E91E63;
    color: white;
    transform: translateY(-2px);
  }
</style>
