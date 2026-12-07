<?php
// Projet TraceGPS - version web mobile
// fichier : vues/VueConsulterListeUtilisateurs.php
// Rôle : éditer la liste des utilisateurs
// cette vue est appelée par le contôleur controleurs/CtrlConsulterListeUtilisateurs.php
// Dernière mise à jour : 24/12/2017 par JM CARTRON
?>
<!doctype html>
<html>
	<head>
		<?php include_once ('vues/head.php'); ?>
	</head>
	 
	<body>
		<div data-role="page">
			<div data-role="header" data-theme="<?php echo $themeNormal; ?>">
				<h4><?php echo $TITRE_APPLI; ?></h4>
				<a href="index.php?action=Menu" data-transition="<?php echo $transition; ?>">Retour menu</a>
			</div>
			<div data-role="content">
				<h2 class="titre-page">Répertoire des utilisateurs</h2>
				<p class="resume"><?php echo $message; ?></p>
				<ul data-role="listview" data-icon="false">
				<?php
				// Avec jQuery Mobile, les utilisateurs sont affichés à l'aide d'une liste <ul>
				// chaque utilisateur est affiché à l'aide d'un élément de liste <li>
				// chaque élément de liste <li> peut contenir des titres et des paragraphes

				foreach ($lesUtilisateurs as $unUtilisateur)
				{ ?>
					<li><a href="#">
					<?php echo contenuLigneUtilisateur($unUtilisateur); ?>
					</a></li>
					<?php
				} ?>
				</ul>

			</div>
			<div data-role="footer" data-position="fixed" data-theme="<?php echo $themeNormal;?>">
				<h4><?php echo $NOM_APPLI; ?></h4>
			</div>
		</div>
		
	</body>
</html>