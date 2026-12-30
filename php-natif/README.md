# Réservation de salles

Projet EMSI - Programmation PHP et Framework (3e année IIR, 2026/2027).
Encadrante : Mme Saadia Nemmaoui.

Plateforme de réservation de salles de réunion développée en PHP natif (prototype), qui sera ensuite migrée vers Laravel.

## Fonctionnalités

- Inscription, connexion, déconnexion et modification du profil (mots de passe hachés avec `password_hash`)
- Catalogue et recherche des salles (capacité, bâtiment, équipement)
- Réservation d'un créneau avec vérification des conflits, historique et annulation
- Administration : utilisateurs, salles et équipements, désactivation d'une salle, maintenance, calendrier, toutes les réservations
- Statistiques : salles les plus demandées et taux d'occupation
- Détection des annulations abusives par automate fini (comptes signalés)

## Répartition

- **Personne A (Oumaima El Houti Tlemcani)** : comptes et sessions, rôles, catalogue et gestion des salles, équipements, classement des salles
- **Personne B (Yasmine Jebari)** : réservations, maintenance, calendrier, taux d'occupation, détection des annulations abusives

## Prérequis

- XAMPP (Apache + MySQL) avec PHP 8.2
- Git

## Installation (version PHP natif)

1. Cloner le dépôt dans le dossier `htdocs` de XAMPP :
   ```bash
   cd C:\xampp\htdocs
   git clone https://github.com/yasmine-jebari/Reservation-salles.git
   ```
2. Démarrer **Apache** et **MySQL** depuis le panneau de contrôle XAMPP.
3. Ouvrir phpMyAdmin (`http://localhost/phpmyadmin`), onglet **SQL**, et créer la base :
   ```sql
   CREATE DATABASE reservation_salles CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
   ```
4. Sélectionner la base `reservation_salles`, puis importer **dans cet ordre** (onglet *Importer*) les scripts du dossier `database/`, **une seule fois chacun** :
   1. `01_comptes_salles.sql` (tables `users`, `rooms`, `equipments`, `equipment_room`, avec 3 salles et 3 équipements d'exemple)
   2. `02_planning.sql` (tables `reservations`, `maintenance_blocks`)
   3. `03_abus.sql` (table `abuse_states` et colonne `honored_applied`, détection des annulations abusives)
5. Vérifier les paramètres de connexion dans `config/config.php`. Valeurs par défaut de XAMPP :
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'reservation_salles');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```
6. Ouvrir `http://localhost/Reservation-salles/public/index.php?url=connexion`.

## Compte administrateur

Aucun compte n'est créé par les scripts SQL. Créer un compte depuis la page d'inscription, puis le passer administrateur dans phpMyAdmin (onglet SQL) :

```sql
UPDATE users SET role = 'admin' WHERE email = 'votre_email@exemple.com';
```

Se déconnecter puis se reconnecter pour que le rôle soit pris en compte. Tout nouveau compte créé par l'inscription est un employé.

## Structure du projet

```
public/              point d'entrée (index.php), CSS, JavaScript
config/              configuration (connexion MySQL)
database/            scripts SQL
src/Domain/          règles métier
src/Application/     cas d'utilisation et interfaces d'accès aux données
src/Infrastructure/  accès MySQL (PDO)
src/Http/            contrôleurs
views/               pages
tests/               scripts de test
routes.php           table des routes (url => contrôleur, méthode)
bootstrap.php        chargement des dépendances et fonctions communes
```

## Sécurité

- Mots de passe hachés (`password_hash` / `password_verify`)
- Requêtes SQL préparées (PDO)
- Échappement des sorties (`htmlspecialchars`)
- Jeton CSRF sur les formulaires
- Contrôle d'accès par rôle (employé / administrateur)
- Réservations et désactivation de salle protégées par transaction et verrou de la salle (pas de double réservation)

## Équipe

- Oumaima El Houti Tlemcani (Personne A)
- Yasmine Jebari (Personne B)