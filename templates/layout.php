
<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= h($title ?? 'Librairie du Savoir') ?></title>
  <link rel="stylesheet" href="/styles.css">
</head>
<body>
  <header class="header">
    <div class="container">
      <h1>Librairie du Savoir</h1>
      <nav>
        <a href="/index.php">Accueil</a>
      </nav>
    </div>
  </header>

  <main class="container">
    <?php if (!empty($_SESSION['flash_message'])): ?>
      <div class="alert"><?= h($_SESSION['flash_message']); unset($_SESSION['flash_message']); ?></div>
    <?php endif; ?>

    <?= $content ?? '' ?>
  </main>

  <footer class="footer">
    <div class="container">
      <small>© <?= date('Y') ?> Librairie du Savoir — Démo E2 (PDO & Transactions)</small>
    </div>
  </footer>
</body>
</html>
