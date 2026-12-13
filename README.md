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

Les versions de PHP sont celles testées en CI. Les versions des bibliothèques correspondent à celles chargées par l’application.

<!-- readme-sync:start -->

| Tool | Version |
| --- | --- |
| PHP (CI) | `8.3, 8.4, 8.5, 8.6` |
| jQuery | `1.11.1` |
| jQuery Mobile | `1.4.5` |
| Mobile Detect | `2.8.17` |

<!-- readme-sync:end -->

## Installation

1. Copier le projet dans le dossier web d'un serveur Apache avec PHP et `mod_rewrite` activé.
2. Créer la base MySQL (tables `tracegps_utilisateurs`, `tracegps_traces`, `tracegps_points`, `tracegps_autorisations` et vue `tracegps_vue_utilisateurs`).
3. Renseigner `modele/parametres.php` : accès à la base de données, clé de l'API Google Maps, adresse mail d'envoi et URL des services web (`$ADR_SERVICE_WEB`).
4. Vérifier l'accès à la base avec `test_acces_bdd_tracegps.php`, puis ouvrir `index.php`.

## Tests

Le dossier `modele/` contient des scripts de test pour chaque classe (`*.test.php`), à ouvrir dans un navigateur.

## Suivi des migrations

Le workflow **Compatibilité et migrations** vérifie la syntaxe du PHP et exécute les scripts métier indépendants de MySQL sur les versions de PHP du tableau. Il tourne sur les PR vers `master`, après chaque mise à jour de `master`, tous les lundis à 07 h 23 UTC et à la demande depuis GitHub Actions.

Le résumé des exécutions planifiées, manuelles et sur `master` compare le jQuery chargé via CDN et la copie de Mobile Detect aux dernières versions publiées. La migration de jQuery doit être menée avec le remplacement de jQuery Mobile, dont le projet est arrêté. Le même workflow vérifie les actions GitHub et conserve leurs références épinglées à un commit. Il propose les mises à jour le lundi après validation PHP. Un lancement manuel reste en simulation tant que l’option `publier` est décochée.

Pour ouvrir une PR qui modifie le workflow, le bot utilise le secret `PISTEUR_WORKFLOWS_TOKEN`, autorisé à écrire les contenus, les pull requests et les workflows de pisteur. Sans ce secret, il joint le fichier candidat à l’exécution.

Les tests nécessitant MySQL, le rendu des cartes Google Maps et les APK se vérifient séparément. Le code du DAO utilise encore `utf8_encode()` et `utf8_decode()`, dépréciées depuis PHP 8.2. La vérification syntaxique ne valide pas les parcours qui utilisent ces fonctions.
