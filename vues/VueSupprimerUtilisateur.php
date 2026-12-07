<?php
    // Projet TraceGPS - version web mobile
    // fichier : vues/VueSupprimerUtilisateur.php
    // Rôle : visualiser la demande de suppression d'un utilisateur
    // cette vue est appelée par le contôleur controleurs/CtrlSupprimerUtilisateur.php
    // Dernière mise à jour : 31/12/2017 par JM CARTRON
?>
<!doctype html>
<html>
	<head>
		<?php include_once ('vues/head.php'); ?>
		
		<script>
			// associe une fonction à l'événement pageinit
			$(document).bind('pageinit', function() {
				<?php if ($typeMessage != '') { ?>
					// affiche la boîte de dialogue 'affichage_message'
					$.mobile.changePage('#affichage_message', {transition: "<?php echo $transition; ?>"});
				<?php } ?>
			} );
		</script>
	</head>
	 
	<body>
		<div data-role="page" id="page_principale">
			<div data-role="header" data-theme="<?php echo $themeNormal; ?>">
				<h4><?php echo $TITRE_APPLI; ?></h4>
				<a href="index.php?action=Menu" data-transition="<?php echo $transition; ?>">Retour menu</a>
			</div>
			
			<div data-role="content">
				<h2 class="titre-page">Supprimer un compte utilisateur</h2>
				<?php if ($typeMessage != 'information')    // si la suppression vient de se faire, ne pas afficher le formulaire
				{ ?>
    				<div class="note note-alerte"><?php echo icone('alerte'); ?><p>Vous souhaitez supprimer cet utilisateur. Cette action est définitive.</p></div>
    				<ul data-role="listview" data-icon="false">
    					<li><a href="#"><?php echo contenuLigneUtilisateur($unUtilisateur); ?></a></li>
    				</ul>
    				
    				<div class="carte-blanche">
    				<form action="index.php?action=SupprimerUtilisateur&pseudoUtilisateurASupprimer=<?php echo $pseudoUtilisateurASupprimer; ?>" method="post" data-ajax="false">
    					<p style="margin-top: 0px; margin-bottom: 0px;">
    						<a href="index.php?action=ChoisirUtilisateurASupprimer" data-role="button" data-mini="true" data-transition="<?php echo $transition; ?>">Choisir un autre utilisateur</a>
    					</p>
    					<div data-role="fieldcontain">
    						<input type="submit" name="btnSupprimerUtilisateur" id="btnSupprimerUtilisateur" data-wrapper-class="bouton-danger" value="Supprimer l'utilisateur" data-mini="true">
    					</div>
    				</form>
</div>
    				<?php 
				} ?>
			</div>
			
			<div data-role="footer" data-position="fixed" data-theme="<?php echo $themeNormal; ?>">
				<h4><?php echo $NOM_APPLI; ?></h4>
			</div>
		</div>
		
		<?php include_once ('vues/dialog_message.php'); ?>
		
	</body>
</html>