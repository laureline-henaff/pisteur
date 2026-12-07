# pisteur

> Enregistrez vos parcours, suivez ceux des autres.

**pisteur** (anciennement *TraceGPS*) est une application de **suivi de parcours sportifs en extérieur** (course, randonnée, vélo…), réalisée dans le cadre du PPE du BTS SIO.
Pendant l'effort, l'utilisateur enregistre son parcours point par point (position, altitude, rythme cardiaque). Les personnes qu'il y autorise peuvent suivre ce tracé en direct ou le consulter une fois terminé.

## Fonctionnalités

- **Comptes utilisateurs** : création de compte, connexion, changement de mot de passe, mot de passe oublié (envoi par mail).
- **Enregistrement de parcours** : démarrage, envoi de la position (latitude, longitude, altitude, rythme cardiaque), arrêt.
- **Consultation de parcours** : parcours en cours (rafraîchis toutes les 60 s) ou terminés, affichés sur une carte Google Maps.
- **Autorisations** : demander, valider ou retirer l'autorisation de suivre les parcours d'un autre utilisateur.
- **Gestion de ses parcours** : suppression de ses propres parcours.
- **Test de la géolocalisation** du terminal.
- **Administration** : liste des utilisateurs, création d'un administrateur, suppression d'un utilisateur.
- **Application Android** téléchargeable depuis le site (dossier `downloads/`).

## Architecture

Le projet comprend deux parties :

| Partie | Dossier | Description |
|---|---|---|
| Site web mobile | `index.php`, `controleurs/`, `vues/`, `styles/` | Interface en MVC avec jQuery Mobile ; `index.php` aiguille chaque `action` vers son contrôleur. L'affichage est personnalisé par `styles/pisteur.css` et les fonctions de `vues/outils_vue.php`. |
| Services web (API REST) | `api/` | Réponses en **XML** ou en **JSON** (paramètre `lang`), utilisées par l'application Android. |
| Modèle partagé | `modele/` | Classes métier (`Utilisateur`, `Point`, `PointDeTrace`, `Trace`), accès aux données (`DAO`) et outils. |

### Services web disponibles

`Connecter` · `CreerUnUtilisateur` · `ChangerDeMdp` · `DemanderMdp` · `GetTousLesUtilisateurs` · `SupprimerUnUtilisateur`
`DemanderUneAutorisation` · `ValiderDemandeAutorisation` · `RetirerUneAutorisation` · `GetLesUtilisateursQueJautorise` · `GetLesUtilisateursQuiMautorisent`
`DemarrerEnregistrementParcours` · `EnvoyerPosition` · `ArreterEnregistrementParcours` · `GetLesParcoursDunUtilisateur` · `GetUnParcoursEtSesPoints` · `SupprimerUnParcours`

Exemple d'appel (grâce à la réécriture d'URL de `api/.htaccess`) :

```
http://<serveur>/<dossier>/api/Connecter?pseudo=...&mdp=<sha1>&lang=json
```

## Technologies

- PHP (PDO) et MySQL
- jQuery Mobile, Google Maps JavaScript API
- Apache avec `mod_rewrite` (pour l'API)
- `Mobile_Detect` pour détecter le type de terminal

## Installation

1. Copier le projet dans le dossier web d'un serveur Apache avec PHP et `mod_rewrite` activé.
2. Créer la base MySQL (tables `tracegps_utilisateurs`, `tracegps_traces`, `tracegps_points`, `tracegps_autorisations` et vue `tracegps_vue_utilisateurs`).
3. Renseigner `modele/parametres.php` : accès à la base de données, clé de l'API Google Maps, adresse mail d'envoi et URL des services web (`$ADR_SERVICE_WEB`).
4. Vérifier l'accès à la base avec `test_acces_bdd_tracegps.php`, puis ouvrir `index.php`.

## Tests

Le dossier `modele/` contient des scripts de test pour chaque classe (`*.test.php`), à ouvrir dans un navigateur.
