
# Librairie du Savoir — Évaluation SQL avancé (E2)

Ce projet fournit une application **PHP + PDO** sécurisée pour gérer une petite bibliothèque : ajout de livres, mise à jour du stock, et **achat avec transaction** assurant l’intégrité (insertion vente + décrément du stock dans la même transaction).

## Contenu du dossier
- `db.sql` : script SQL de création de la base et des tables `livres` et `ventes`, avec quelques données de test.
- `src/db.php` : connexion PDO (MySQL) et chargement du `.env`.
- `src/functions.php` : fonctions utilitaires (échappement, flash messages).
- `public/` : pages publiques (UI propre et responsive).
  - `index.php` : tableau des livres + formulaires (ajouter livre, acheter, mettre à jour stock).
  - `add_book.php` : POST sécurisé pour ajouter un livre (requêtes préparées).
  - `update_stock.php` : POST sécurisé pour mettre à jour le stock par `idLivre` (requêtes préparées).
  - `purchase.php` : **transaction** d’achat (`BEGIN` → insert vente + update stock → `COMMIT` / `ROLLBACK`).
  - `styles.css` : style moderne minimaliste (sans framework externe).
- `templates/layout.php` : layout HTML commun (en-tête, footer, messages).
- `docs/reponses.md` : réponses synthétiques aux questions théoriques demandées.

## Configuration
1. Créez une base et un utilisateur MySQL. Importez `db.sql` :
   ```bash
   mysql -u root -p < db.sql
   ```
2. Copiez `.env.example` vers `.env` et adaptez vos variables :
   ```env
   DB_HOST=127.0.0.1
   DB_NAME=bibliotheque
   DB_USER=root
   DB_PASS=
   DB_CHARSET=utf8mb4
   ```
3. Placez le dossier `public/` dans le répertoire servi par votre serveur (ou utilisez `php -S 127.0.0.1:8000 -t public` depuis la racine du projet).

## Sécurité et bonnes pratiques
- Requêtes **préparées** partout : aucune concaténation de valeurs usagers dans le SQL.
- Types stricts côté serveur, validations côté client et serveur.
- **Transactions** lors des achats, avec vérification du stock et rollback en cas d’insuffisance.
- `SELECT ... FOR UPDATE` sur la ligne du livre pour éviter les races conditions concurrentes.

## Démarrage rapide
```bash
php -S 127.0.0.1:8000 -t public
# Ouvrir http://127.0.0.1:8000
```
