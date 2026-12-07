<?php
// Projet TraceGPS - version web mobile
// fichier : vues/VueChoisirParcoursAConsulter.php
// Rôle : éditer la liste des traces de l'utilisateur choisi pour en consulter une
// cette vue est appelée par le contôleur controleurs/CtrlChoisirParcoursAConsulter.php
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
				<h2 class="titre-page">Consulter un parcours</h2>
				<p class="sous-titre">Choisir le parcours à consulter</p>
				<p class="resume"><?php echo $message; ?></p>
				<ul data-role="listview">
				<?php
				// Avec jQuery Mobile, les utilisateurs sont affichés à l'aide d'une liste <ul>
				// chaque utilisateur est affiché à l'aide d'un élément de liste <li>
				// chaque élément de liste <li> peut contenir des titres et des paragraphes

				foreach ($lesTraces as $uneTrace)
				{   $lien = "index.php?action=ConsulterParcours&pseudoUtilisateur=" . $pseudoUtilisateur . "&idTraceAConsulter=" . $uneTrace->getId();
				    ?>
					<li><a href="<?php echo $lien; ?>" data-ajax="false" data-transition="<?php echo $transition; ?>">
					<?php echo contenuLigneParcours($uneTrace); ?>
					</a></li>
					<?php
				} ?>
				</ul>
				
				<p>&nbsp;</p>
				<p style="margin-top: 0px; margin-bottom: 0px;">
					<a href="index.php?action=ChoisirUtilisateurPourConsulterParcours" data-role="button" data-mini="true" data-transition="<?php echo $transition; ?>">Autre utilisateur</a>
				</p>

			</div>
			<div data-role="footer" data-position="fixed" data-theme="<?php echo $themeNormal;?>">
				<h4><?php echo $NOM_APPLI; ?></h4>
			</div>
		</div>
		
	</body>
</html>