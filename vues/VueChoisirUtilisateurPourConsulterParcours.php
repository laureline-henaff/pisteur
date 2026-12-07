<?php
// Projet TraceGPS - version web mobile
// fichier : vues/VueChoisirUtilisateurPourConsulterParcours.php
// Rôle : éditer la liste des utilisateurs m'autorisant à consulter leurs parcours
// cette vue est appelée par le contôleur controleurs/CtrlChoisirUtilisateurPourConsulterParcours.php
// Dernière mise à jour : 11/1/2018 par JM CARTRON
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
				<p class="sous-titre">Choisir l'auteur du parcours</p>
				<p class="resume"><?php echo $message; ?></p>
				<ul data-role="listview">
				<?php
				// Avec jQuery Mobile, les utilisateurs sont affichés à l'aide d'une liste <ul>
				// chaque utilisateur est affiché à l'aide d'un élément de liste <li>
				// chaque élément de liste <li> peut contenir des titres et des paragraphes

				$lien = "index.php?action=ChoisirParcoursAConsulter&pseudoUtilisateur=" . $pseudo;
				?>
				<li><a href="<?php echo $lien; ?>" data-transition="<?php echo $transition; ?>">
				<span class="avatar avatar-moi"><?php echo e(initiale($pseudo)); ?></span><span class="ligne-corps"><span class="ligne-titre">Mes propres parcours</span></span>
				</a></li>
				<?php
				foreach ($lesUtilisateurs as $unUtilisateur)
				{   $lien = "index.php?action=ChoisirParcoursAConsulter&pseudoUtilisateur=" . $unUtilisateur->getPseudo();
				    ?>
					<li><a href="<?php echo $lien; ?>" data-transition="<?php echo $transition; ?>">
					<?php echo avatar($unUtilisateur->getPseudo()); ?><span class="ligne-corps"><span class="ligne-titre">Les parcours de <?php echo e($unUtilisateur->getPseudo()); ?></span></span>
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