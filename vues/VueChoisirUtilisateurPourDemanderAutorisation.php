<?php
// Projet TraceGPS - version web mobile
// fichier : vues/VueChoisirUtilisateurPourDemanderAutorisation.php
// Rôle : éditer la liste des utilisateurs pour demander une autorisation
// cette vue est appelée par le contôleur controleurs/CtrlChoisirUtilisateurPourDemanderAutorisation.php
// Dernière mise à jour : 29/12/2017 par JM CARTRON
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
				<h2 class="titre-page">Demander une autorisation</h2>
				<p class="sous-titre">Choisir l'utilisateur que je veux suivre</p>
				<p class="resume"><?php echo $message; ?></p>
				<ul data-role="listview">
				<?php
				// Avec jQuery Mobile, les utilisateurs sont affichés à l'aide d'une liste <ul>
				// chaque utilisateur est affiché à l'aide d'un élément de liste <li>
				// chaque élément de liste <li> peut contenir des titres et des paragraphes

				foreach ($lesUtilisateurs as $unUtilisateur)
				{   $idAutorisant = $unUtilisateur->getId();
				    if ($dao->autoriseAConsulter($idAutorisant, $idDemandeur))
				        $lien = "#";
				    else
				        $lien = "index.php?action=DemanderAutorisation&pseudoDestinataire=" . $unUtilisateur->getPseudo();
				    if ($idAutorisant != $idDemandeur)
				    {
    				    ?>
    					<li<?php if ($lien == "#") echo ' data-icon="false"'; ?>><a href="<?php echo $lien; ?>" data-transition="<?php echo $transition; ?>">
    					<?php echo avatar($unUtilisateur->getPseudo()); ?><span class="ligne-corps"><span class="ligne-titre"><?php echo e($unUtilisateur->getPseudo()); ?></span>
    					<?php if ($dao->autoriseAConsulter($idAutorisant, $idDemandeur)) echo '<span class="ligne-infos"><span class="pastille pastille-ok">Autorisation déjà accordée</span></span>';?></span>
    					</a></li>
    					<?php
				    }
				} ?>
				</ul>

			</div>
			<div data-role="footer" data-position="fixed" data-theme="<?php echo $themeNormal;?>">
				<h4><?php echo $NOM_APPLI; ?></h4>
			</div>
		</div>
		
	</body>
</html>