
# Réponses — Partie théorique

## 1) Intérêt principal des requêtes préparées (PHP / PDO)
- **Sécurité** : empêche les injections SQL en séparant le code SQL des valeurs (paramètres liés).
- **Performance** : le plan d’exécution peut être réutilisé par le SGBD pour plusieurs exécutions.
- **Robustesse** : typage plus explicite, gestion uniforme des valeurs (null, quotes, etc.).

## 2) Requête préparée pour ajouter un livre depuis un formulaire
Extrait (voir `public/add_book.php`) :
```php
$sql = "INSERT INTO livres (titre, auteur, prix, stock) VALUES (?, ?, ?, ?)";
$stmt = $pdo->prepare($sql);
$stmt->execute([$titre, $auteur, (float)$prix, (int)$stock]);
```

## 3) Requête préparée pour mise à jour de stock par idLivre
Extrait (voir `public/update_stock.php`) :
```php
$sql = "UPDATE livres SET stock = ? WHERE idLivre = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([(int)$nouveauStock, (int)$idLivre]);
```

## 4) Qu’est-ce qu’une transaction ?
Une transaction est une **unité logique de travail** regroupant plusieurs opérations qui doivent être **validées ensemble (COMMIT)** ou **annulées (ROLLBACK)**. Elle garantit les propriétés **ACID** (Atomicité, Cohérence, Isolation, Durabilité).

## 5) Achat avec transaction + conditions (stock, total, rollback si insuffisant)
Extrait (voir `public/purchase.php`) :
- `BEGIN` → `SELECT ... FOR UPDATE` sur le livre → `INSERT INTO ventes` → `UPDATE livres SET stock = stock - ?` → `COMMIT`.
- En cas d’erreur/stock insuffisant → `ROLLBACK` automatique via `catch`.

## 6) Différence COMMIT vs ROLLBACK
- **COMMIT** : valide définitivement toutes les opérations de la transaction.
- **ROLLBACK** : annule toutes les opérations depuis le début de la transaction (état initial rétabli).
