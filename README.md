# 🚍 Win-Transport

**Win-Transport** est une plateforme web complète de gestion et d'achat de titres de transport public, structurée autour d'une architecture **MVC personnalisée en PHP** avec deux espaces dédiés : un **Frontoffice** pensé pour les voyageurs et un **Backoffice** conçu pour l'administration et la supervision opérationnelle.

## ✨ Points forts du projet

* **Expérience Voyageur (Frontoffice)** : consultation des lignes et des arrêts, exploration de la carte interactive, parcours d'achat et de confirmation de billets, ainsi que gestion de l'authentification.
* **Administration & Pilotage (Backoffice)** : tableau de bord centralisé, gestion des lignes, arrêts, véhicules, billets, utilisateurs et travaux/chantiers (`works`).
* **Architecture claire et modulaire** : séparation nette entre `app/controllers`, `app/models`, `app/views`, `app/core` (`Router`, `Controller`, `Model`, `Database`), `config` et `public`, accompagnée de son schéma SQL (`database/schema.sql`) et d'un journal de suivi (`CORRECTIONS.md`).

## 🗂️ Structure du dépôt

* `frontoffice/` — Interface voyageur (lignes, carte, achat de billets, authentification et ressources CSS/JS).
* `backoffice/` — Interface d'administration (tableau de bord et CRUD complet sur les lignes, arrêts, véhicules, billets, utilisateurs et travaux).
* `CORRECTIONS.md` — Notes et corrections apportées au fil du développement.
