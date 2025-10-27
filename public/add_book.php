
<?php

require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /index.php'); exit;
}

$titre  = trim((string)($_POST['titre'] ?? ''));
$auteur = trim((string)($_POST['auteur'] ?? ''));
$prix   = (float)($_POST['prix'] ?? 0);
$stock  = (int)($_POST['stock'] ?? 0);

if ($titre === '' || $auteur === '' || $prix < 0 || $stock < 0) {
    flash_set('Erreur: données invalides.');
    header('Location: /index.php'); exit;
}

$sql = "INSERT INTO livres (titre, auteur, prix, stock) VALUES (?, ?, ?, ?)";
$stmt = $pdo->prepare($sql);
$stmt->execute([$titre, $auteur, $prix, $stock]);

flash_set('Livre ajouté avec succès.');
header('Location: /index.php');
