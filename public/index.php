
<?php

require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/functions.php';

$title = 'Catalogue & Opérations';
ob_start();

// Récupérer les livres
$stmt = $pdo->query("SELECT idLivre, titre, auteur, prix, stock FROM livres ORDER BY idLivre DESC");
$livres = $stmt->fetchAll();
?>

<div class="grid">
  <section class="card span-8">
    <h2>Catalogue des livres</h2>
    <table class="table">
      <thead>
        <tr>
          <th>#</th><th>Titre</th><th>Auteur</th><th>Prix (€)</th><th>Stock</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($livres as $l): ?>
          <tr>
            <td><?= (int)$l['idLivre'] ?></td>
            <td><?= h($l['titre']) ?></td>
            <td><span class="badge"><?= h($l['auteur']) ?></span></td>
            <td><?= number_format((float)$l['prix'], 2, ',', ' ') ?></td>
            <td><?= (int)$l['stock'] ?></td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$livres): ?>
          <tr><td colspan="5">Aucun livre pour le moment.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </section>

  <section class="card span-4">
    <h2>Ajouter un livre</h2>
    <form method="post" action="/add_book.php">
      <label for="titre">Titre</label>
      <input id="titre" name="titre" required maxlength="255">
      <label for="auteur">Auteur</label>
      <input id="auteur" name="auteur" required maxlength="255">
      <label for="prix">Prix (€)</label>
      <input type="number" step="0.01" min="0" id="prix" name="prix" required>
      <label for="stock">Stock</label>
      <input type="number" min="0" id="stock" name="stock" required>
      <div style="display:flex;gap:8px;margin-top:10px;">
        <button type="submit">Enregistrer</button>
        <button class="secondary" type="reset">Réinitialiser</button>
      </div>
    </form>
  </section>

  <section class="card span-4">
    <h2>Mettre à jour le stock</h2>
    <form method="post" action="/update_stock.php">
      <label for="idLivre">ID Livre</label>
      <input type="number" min="1" id="idLivre" name="idLivre" required>
      <label for="nouveauStock">Nouveau stock</label>
      <input type="number" min="0" id="nouveauStock" name="nouveauStock" required>
      <div style="display:flex;gap:8px;margin-top:10px;">
        <button type="submit">Mettre à jour</button>
      </div>
    </form>
  </section>

  <section class="card span-8">
    <h2>Acheter (Transaction)</h2>
    <form method="post" action="/purchase.php">
      <div class="grid" style="grid-template-columns: repeat(12,1fr);gap:12px;">
        <div style="grid-column: span 3;">
          <label for="idLivre2">ID Livre</label>
          <input type="number" min="1" id="idLivre2" name="idLivre" required>
        </div>
        <div style="grid-column: span 3;">
          <label for="quantite">Quantité</label>
          <input type="number" min="1" id="quantite" name="quantite" required>
        </div>
        <div style="grid-column: span 6;display:flex;align-items:flex-end;gap:8px;">
          <button type="submit">Procéder à l'achat</button>
          <span class="badge">Transaction avec vérification de stock</span>
        </div>
      </div>
    </form>
  </section>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../templates/layout.php';
