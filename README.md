# Système de gestion des employés

Application web de gestion des ressources humaines réalisée avec Laravel, MySQL, Blade, HTML5, CSS3 et JavaScript. Elle couvre les employés, les horaires, les congés, les évaluations et un tableau de bord statistique.

## Prérequis

- PHP 8.2 ou plus récent
- Composer
- MySQL 8
- Extensions PHP usuelles de Laravel : `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`

## Installation

Dans le dossier du projet :

```bash
composer install
```

Copier l'environnement si besoin, puis renseigner l'accès MySQL :

```bash
cp .env.example .env
php artisan key:generate
```

Dans `.env` :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gestion_employes
DB_USERNAME=root
DB_PASSWORD=votre_mot_de_passe
```

Créer la base :

```sql
CREATE DATABASE gestion_employes CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Ou en ligne de commande :

```bash
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS gestion_employes CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

Lancer les migrations et les données de démonstration, puis le serveur :

```bash
php artisan migrate --seed
php artisan serve
```

L'application est disponible sur [http://localhost:8000](http://localhost:8000).

## Compte de démonstration

| Champ | Valeur |
| --- | --- |
| E-mail | `admin@emsi.ma` |
| Mot de passe | `password` |

Le compte a le rôle `admin`. Les routes métier exigent une session authentifiée et l'autorisation `manage-hr`.

## Données de démonstration

- 5 départements
- 12 employés, dont un inactif
- Horaires hebdomadaires, avec un temps partiel et des samedis pour le commercial
- Demandes de congés en attente, approuvées, refusées et annulées
- Évaluations avec note globale calculée

Les soldes de congés partent de 30 jours. Seuls les congés **annuels** et **exceptionnels** approuvés sont débités. Les week-ends ne comptent pas. Une demande ne peut pas chevaucher un congé déjà approuvé.

## Modules

1. **Employés** — création, modification, suppression avec confirmation, recherche, filtre par département, fiche détaillée.
2. **Horaires** — attribution par jour, durée calculée, planning hebdomadaire, total d'heures.
3. **Congés** — demande, modification tant qu'elle est en attente, approbation, refus, annulation, historique et solde.
4. **Évaluations** — quatre critères sur 20, moyenne automatique, historique par employé.
5. **Tableau de bord** — cartes et graphiques calculés depuis MySQL.

Les départements se gèrent depuis la page Employés.

## Architecture

```text
app/Http/Controllers   Contrôleurs MVC
app/Models             Modèles Eloquent
app/Services           Règles métier des congés
database/migrations    Schéma MySQL
database/seeders       Données de démonstration
resources/views        Vues Blade
resources/css          Feuille de style
resources/js           JavaScript
public/assets          Fichiers servis par le navigateur
routes/web.php         Routes web
```

Les fichiers CSS et JavaScript présents dans `resources/` sont aussi copiés dans `public/assets` pour être servis sans compilation frontend. Aucun framework JavaScript n'est utilisé.

## Réinitialiser la base

```bash
php artisan migrate:fresh --seed
```

Cette commande supprime les tables puis les recrée avec les données de démonstration.
