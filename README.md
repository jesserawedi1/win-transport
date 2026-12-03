# Corrections apportées

## Bloquant (l'application plantait ou ne fonctionnait pas)
- **Schémas SQL incompatibles** : le frontoffice et le backoffice définissaient des tables `tickets`, `stops`, `vehicles`… différentes dans la même base `win_transport`. Selon le fichier importé en premier, l'autre application plantait (ex. colonne `user_id` absente). Les deux `schema.sql` sont maintenant **identiques**, et re-importables sans doublons.
- **Backoffice / Travaux** : `WorksController` appelait `requireAdmin()` et `pullFlash()` (inexistants), la route `/works/store` pointait vers une méthode `store` absente, la vue `works/form` n'existait pas, et le modèle utilisait des colonnes (`work_type`, `status`, `impact_note`) absentes de la base. Contrôleur et modèle réécrits pour correspondre au schéma et à la vue existante.
- **Backoffice / autoload** : le fichier `WorksModel.php` contenait la classe `WorkModel` → introuvable. Renommé en `WorkModel.php`.
- **Backoffice / Arrêts** : `StopModel` écrivait dans `latitude`, `longitude`, `is_accessible` (colonnes inexistantes) au lieu de `pos_x`, `pos_y`.
- **Backoffice / Véhicules** : `VehicleModel` utilisait `fleet_code`, `vehicle_type`, `capacity`, `status` (inexistantes) au lieu de `label`, `route_key`, `next_stop`, `speed_kmh`, `distance_km`, `progress_t`, `direction`.
- **Backoffice / Billets** : `TicketModel::updateStatusByCode()` n'existait pas (erreur fatale au changement de statut). Ajoutée.
- **Backoffice / Billets** : le compteur « Annulés » restait à 0 (clé `canceled_count` au lieu de `cancelled_count`).
- **Backoffice / Droits** : un refus d'accès envoyait un code 403 *avec* un en-tête `Location` → page blanche. Le 403 a été retiré, la redirection fonctionne.
- **Frontoffice / Achat en ligne** : `window.WIN_APP` était défini après `purchase.js` (dans le footer), donc l'appel API d'achat n'était jamais utilisé. Déplacé dans le header.

## Logique / robustesse
- Frontoffice : date de voyage non validée (`abc` ou `2027-02-31` passaient puis provoquaient une erreur SQL) → validation réelle.
- Frontoffice : un billet utilisé ou annulé pouvait être re-scanné, ré-annulé ou « ressuscité » (y compris par l'API) → seul un billet valide peut passer à Utilisé/Annulé ; l'API renvoie 409 sinon.
- Frontoffice : une ligne avec plusieurs chantiers apparaissait en double (LEFT JOIN) → un seul chantier (le plus proche) par ligne.
- Frontoffice : « prochain arrêt » des véhicules jamais mis à jour ; la vitesse dérivait sans limite à chaque rafraîchissement → recalcul du prochain arrêt, vitesse bornée (6–90 km/h).
- Frontoffice : routeur — un code de billet purement numérique était converti en `int` (TypeError) ; conversion maintenant basée sur le type déclaré de la méthode.
- Frontoffice : collision (rare) du code de billet unique → nouvelle tentative automatique.
- Frontoffice : compteur « My tickets (n) » à 0 sur certaines pages, et chargement de tous les billets juste pour les compter → `COUNT(*)`.
- Backoffice : suppression d'une ligne ayant des billets, ajout d'un arrêt/véhicule sur une ligne inexistante ou avec un matricule en double, e-mail en double → erreurs SQL non gérées (page blanche) → messages clairs.
- Backoffice : e-mails normalisés en minuscules (le frontoffice les stocke ainsi, la connexion backoffice était sensible à la casse).
- Backoffice : un admin pouvait retirer son propre rôle administrateur (risque de verrouillage) → refusé.

## Sécurité
- Frontoffice / `map.js` : valeurs issues de la base insérées via `innerHTML` sans échappement (XSS stocké via le backoffice) → échappées.
- Cookies de session `HttpOnly` + `SameSite=Lax` (les deux apps), `session_regenerate_id()` à la connexion/inscription du frontoffice, CSRF vérifié sur la déconnexion du backoffice.

## Textes
- Accents manquants dans l'interface française du backoffice (Arrêts, Véhicules, Contrôle, Rôle, déjà, réussie…).

## Non modifié (à connaître)
- Frontoffice : « My tickets » liste **tous** les billets et n'importe qui peut annuler/« scanner » un billet dont il connaît le code (pas de compte lié aux achats ; le bouton « Agent scans » est visible par tous). C'est un choix de conception à revoir avant toute mise en production.
- Frontoffice : `/api/map/positions` modifie la base à chaque appel (plus il y a de visiteurs, plus les véhicules avancent vite) ; simulation de démonstration.
- Pas de protection CSRF sur le frontoffice, pas de limitation des tentatives de connexion.
- Compte admin de démonstration : `admin@wintransport.tn` / `password` → à changer.
