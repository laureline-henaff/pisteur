<?php
// Projet TraceGPS - version web mobile
// fichier : vues/VueChoisirParcoursASupprimer.php
// Rôle : éditer la liste des traces de l'utilisateur pour en supprimer une
// cette vue est appelée par le contôleur controleurs/CtrlChoisirParcoursASupprimer.php
// Dernière mise à jour : 12/1/2018 par JM CARTRON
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
				<h2 class="titre-page">Supprimer un de mes parcours</h2>
				<p class="sous-titre">Choisir le parcours à supprimer</p>
				<p class="resume"><?php echo $message; ?></p>
				<ul data-role="listview">
				<?php
				// Avec jQuery Mobile, les utilisateurs sont affichés à l'aide d'une liste <ul>
				// chaque utilisateur est affiché à l'aide d'un élément de liste <li>
				// chaque élément de liste <li> peut contenir des titres et des paragraphes

				foreach ($lesTraces as $uneTrace)
				{   $lien = "index.php?action=SupprimerParcours&idTraceASupprimer=" . $uneTrace->getId();
				    ?>
					<li><a href="<?php echo $lien; ?>" data-ajax="false" data-transition="<?php echo $transition; ?>">
					<?php echo contenuLigneParcours($uneTrace); ?>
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