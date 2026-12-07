<?php
    // Projet TraceGPS - version web mobile
    // fichier : vues/VueMenu.php
    // Rôle : visualiser le menu de l'utilisateur ou de l'administrateur
    // cette vue est appelée par le contrôleur controleurs/CtrlMenu.php
    // la barre d'entête possède un lien de déconnexion permettant de retourner à la page de connexion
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
				<a href="index.php?action=Connecter" data-ajax="false" data-transition="<?php echo $transition; ?>">Déconnexion</a>
			</div>
			<div data-role="content">
				<div class="bonjour">
					<span class="avatar avatar-moi"><?php echo e(initiale($pseudo)); ?></span>
					<div>
						<h2 class="titre-page">Bonjour, <?php echo e($pseudo); ?></h2>
						<p class="sous-titre"><?php if ($niveauConnexion == 2) echo 'Administrateur'; else echo 'Utilisateur'; ?> · que voulez-vous faire ?</p>
					</div>
				</div>
				<ul data-role="listview" data-inset="true">
					<li data-role="list-divider">Mes parcours</li>
					<li><a href="index.php?action=DemarrerEnregistrementParcours" data-ajax="false" data-transition="<?php echo $transition; ?>"><span class="icone-menu"><?php echo icone('demarrer'); ?></span><span class="ligne-corps"><span class="ligne-titre">Démarrer l'enregistrement d'un parcours</span><span class="ligne-infos">Transmettre ma position pendant l'effort</span></span></a></li>
					<li><a href="index.php?action=ChoisirUtilisateurPourConsulterParcours" data-transition="<?php echo $transition; ?>"><span class="icone-menu"><?php echo icone('parcours'); ?></span><span class="ligne-corps"><span class="ligne-titre">Consulter un parcours</span><span class="ligne-infos">Mes parcours et ceux des personnes qui m'autorisent</span></span></a></li>
					<li><a href="index.php?action=ChoisirParcoursASupprimer" data-transition="<?php echo $transition; ?>"><span class="icone-menu"><?php echo icone('supprimer'); ?></span><span class="ligne-corps"><span class="ligne-titre">Supprimer un de mes parcours</span><span class="ligne-infos">Retirer un parcours de mon historique</span></span></a></li>
					<li data-role="list-divider">Autorisations</li>
					<li><a href="index.php?action=ChoisirUtilisateurPourDemanderAutorisation" data-transition="<?php echo $transition; ?>"><span class="icone-menu"><?php echo icone('autorisation'); ?></span><span class="ligne-corps"><span class="ligne-titre">Demander une autorisation</span><span class="ligne-infos">Pour suivre les parcours d'un autre membre</span></span></a></li>
					<li><a href="index.php?action=ChoisirUtilisateurPourRetirerAutorisation" data-transition="<?php echo $transition; ?>"><span class="icone-menu"><?php echo icone('retirer'); ?></span><span class="ligne-corps"><span class="ligne-titre">Retirer une autorisation</span><span class="ligne-infos">Ne plus partager mes parcours avec un membre</span></span></a></li>
					<li data-role="list-divider">Mon compte</li>
					<li><a href="index.php?action=ChangerDeMdp" data-ajax="false" data-transition="<?php echo $transition; ?>"><span class="icone-menu"><?php echo icone('cle'); ?></span><span class="ligne-corps"><span class="ligne-titre">Changer de mot de passe</span><span class="ligne-infos">Choisir un nouveau mot de passe</span></span></a></li>
					<li><a href="index.php?action=TesterGeolocalisation" data-ajax="false" data-transition="<?php echo $transition; ?>"><span class="icone-menu"><?php echo icone('cible'); ?></span><span class="ligne-corps"><span class="ligne-titre">Tester la géolocalisation</span><span class="ligne-infos">Vérifier que l'appareil trouve ma position</span></span></a></li>
					<?php if ( $niveauConnexion == 2 ) {
						// le menu administrateur possède 2 options supplémentaires ?>
					<li data-role="list-divider">Administration</li>
					<li><a href="index.php?action=ConsulterListeUtilisateurs" data-transition="<?php echo $transition; ?>"><span class="icone-menu icone-menu-admin"><?php echo icone('utilisateurs'); ?></span><span class="ligne-corps"><span class="ligne-titre">Liste des utilisateurs</span><span class="ligne-infos">Les membres inscrits et leurs traces</span></span></a></li>
					<li><a href="index.php?action=ChoisirUtilisateurASupprimer" data-transition="<?php echo $transition; ?>"><span class="icone-menu icone-menu-danger"><?php echo icone('retirer-compte'); ?></span><span class="ligne-corps"><span class="ligne-titre">Supprimer un utilisateur</span><span class="ligne-infos">Supprimer le compte d'un membre</span></span></a></li>
					<?php } ?>
				</ul>
			</div>
			<div data-role="footer" data-position="fixed" data-theme="<?php echo $themeNormal; ?>">
				<h4><?php echo $NOM_APPLI; ?></h4>
			</div>
		</div>
	</body>
</html>