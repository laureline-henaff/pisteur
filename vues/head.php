<?php
// Projet TraceGPS - version web mobile
// fichier : vues/head.php
// Rôle : fournit les données du bloc <head> de toutes les vues
// Dernière mise à jour : 19/12/2017 par JM CARTRON

// Ce fichier inclut les données du bloc <head> :
//  - jeu de caractères
//  - balises <meta>
//  - l'icone de l'application
//  - la feuille de styles et le framework jQuery Mobile


// fonctions d'affichage communes aux vues (e, icone, avatar…)
include_once ('vues/outils_vue.php');
?>

		<title><?php echo $TITRE_APPLI; ?></title> 
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
		<meta name="theme-color" content="#182233">

		<!-- favicon -->
		<link rel="shortcut icon" type="image/x-icon" href="./images/favicon.ico" />
		<link rel="shortcut icon" type="image/png" href="./images/favicon.png">
		<link rel="icon" type="image/x-icon" href="./images/favicon.ico" />
		<link rel="icon" type="image/png" href="./images/favicon.png" />
		<link rel="apple-touch-icon" href="./images/apple-touch-icon.png" />

		<link rel="stylesheet" href="https://code.jquery.com/mobile/1.4.5/jquery.mobile-1.4.5.min.css"
			integrity="sha384-/Ayp+mRNZjWzcpWvoDvKSHShOLWNo8Xvhjt1jsuzrSlEUnuydeBTHeA13ApkKvSP" crossorigin="anonymous">
		<script src="https://code.jquery.com/jquery-3.7.1.min.js"
			integrity="sha384-1H217gwSVyLSIfaLxHbE7dRb3v4mYCKbpQvzx0cegeju1MVsGrX5xXxAvs/HgeFs" crossorigin="anonymous"></script>
		<!-- Compatibilité de jQuery Mobile 1.4.5 avec les API de jQuery 3. -->
		<script src="https://code.jquery.com/jquery-migrate-3.5.2.min.js"
			integrity="sha384-q8xaSZ1piumPohq/TeRG7Teq801W0tUq/00Kt0PcnM9d4hb3w9+vMocDmnPq72ts" crossorigin="anonymous"></script>
		<script src="https://code.jquery.com/mobile/1.4.5/jquery.mobile-1.4.5.min.js"
			integrity="sha384-u7i0wHEdsFrw92D1Z0sk2r6kiOGnZJhnawPUT0he8TRKfD4/XMEsj22l/cHFXO3v" crossorigin="anonymous"></script>

		<!-- feuille de style de l'application, chargée après celle de jQuery Mobile pour la remplacer -->
		<link rel="stylesheet" href="./styles/pisteur.css">
