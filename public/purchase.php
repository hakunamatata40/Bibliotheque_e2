
<?php

require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /index.php'); exit;
}

$idLivre = (int)($_POST['idLivre'] ?? 0);
$quantite = (int)($_POST['quantite'] ?? 0);

if ($idLivre <= 0 || $quantite <= 0) {
    flash_set('Erreur: données invalides.');
    header('Location: /index.php'); exit;
}

try {
    $pdo->beginTransaction();

    // Verrouiller la ligne du livre le temps de la transaction
    $stmt = $pdo->prepare("SELECT idLivre, prix, stock FROM livres WHERE idLivre = ? FOR UPDATE");
    $stmt->execute([$idLivre]);
    $livre = $stmt->fetch();

    if (!$livre) {
        throw new RuntimeException("Livre introuvable.");
    }

    $stock = (int)$livre['stock'];
    $prix  = (float)$livre['prix'];

    if ($stock < $quantite) {
        throw new RuntimeException("Stock insuffisant: disponible {$stock}, demandé {$quantite}.");
    }

    $total = $prix * $quantite;

    // Insérer la vente
    $stmt = $pdo->prepare("INSERT INTO ventes (quantite, total, idLivre) VALUES (?, ?, ?)");
    $stmt->execute([$quantite, $total, $idLivre]);

    // Décrémenter le stock
    $stmt = $pdo->prepare("UPDATE livres SET stock = stock - ? WHERE idLivre = ?");
    $stmt->execute([$quantite, $idLivre]);

    $pdo->commit();
    flash_set("Achat validé. Total: " . number_format($total, 2, ',', ' ') . " €");
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    flash_set("Erreur transaction: " . $e->getMessage());
}

header('Location: /index.php');
