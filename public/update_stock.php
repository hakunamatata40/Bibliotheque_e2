
<?php

require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /index.php'); exit;
}

$idLivre = (int)($_POST['idLivre'] ?? 0);
$nouveauStock = (int)($_POST['nouveauStock'] ?? -1);

if ($idLivre <= 0 || $nouveauStock < 0) {
    flash_set('Erreur: données invalides.');
    header('Location: /index.php'); exit;
}

$sql = "UPDATE livres SET stock = ? WHERE idLivre = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$nouveauStock, $idLivre]);

if ($stmt->rowCount() === 0) {
    flash_set('Aucun livre trouvé avec cet ID.');
} else {
    flash_set('Stock mis à jour avec succès.');
}
header('Location: /index.php');
