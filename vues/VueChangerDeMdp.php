<?php
    // Projet TraceGPS - version web mobile
    // fichier : vues/VueChangerDeMdp.php
    // Rôle : visualiser la demande de changement de mot de passe
    // cette vue est appelée par le contrôleur controleurs/CtrlChangerDeMdp.php
// Dernière mise à jour : 11/1/2018 par JM CARTRON
	
	// pour obliger la page à se recharger
	/*
	header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
	header('Pragma: no-cache');
	header('Content-Tranfer-Encoding: none');
	header('Expires: 0');
	*/
?>
<!doctype html>
<html>
	<head>
		<?php include_once ('vues/head.php'); ?>
		
		<script>
			$(document).on('pageinit', '.page-changer-mdp', function() {
				$(this).on('change', '#caseAfficherMdp', function() {
					const type = this.checked ? 'text' : 'password';
					$(this.form).find('#txtNouveauMdp, #txtConfirmationMdp').attr('type', type);
				});

				<?php if ($typeMessage != '') { ?>
					$(this).one('pageshow', function() {
						$.mobile.changePage('#affichage_message', {
							transition: "<?php echo $transition; ?>",
							changeHash: false
						});
					});
				<?php } ?>
			});
		</script>
	</head> 
	<body>
		<div data-role="page" id="page_principale" class="page-changer-mdp">
			<div data-role="header" data-theme="<?php echo $themeNormal; ?>">
				<h4><?php echo $TITRE_APPLI; ?></h4>
				<a href="index.php?action=Menu" data-transition="<?php echo $transition; ?>">Retour menu</a>
			</div>
			<div data-role="content">
				<h2 class="titre-page">Changer de mot de passe</h2>
				<?php if ($typeMessage != 'information')    // si l'envoi vient de se faire, ne pas réafficher le formulaire
				{ ?>
    				<div class="carte-blanche">
    				<form action="index.php?action=ChangerDeMdp" method="post" data-ajax="false">
    					<div data-role="fieldcontain">
    						<label for="txtNouveauMdp">Nouveau mot de passe :</label>
    						<input type="<?php if ($afficherMdp == 'off') echo 'password'; else echo 'text'; ?>" name="txtNouveauMdp" id="txtNouveauMdp" 
    							placeholder="Mon nouveau mot de passe" required value="<?php echo e($nouveauMdp); ?>">
    					</div>
    					<div data-role="fieldcontain">
    						<label for="txtConfirmationMdp">Confirmation nouveau mot de passe :</label>
    						<input type="<?php if ($afficherMdp == 'off') echo 'password'; else echo 'text'; ?>" name="txtConfirmationMdp" id="txtConfirmationMdp" 
    							placeholder="Confirmation de mon nouveau mot de passe" required value="<?php echo e($confirmationMdp); ?>">
    					</div>
    					<div data-role="fieldcontain" data-type="horizontal" class="ui-hide-label">
    						<label for="caseAfficherMdp">Afficher le mot de passe en clair</label>
    						<input type="checkbox" name="caseAfficherMdp" id="caseAfficherMdp" data-mini="true" <?php if ($afficherMdp == 'on') echo 'checked'; ?>>
    					</div>
    					<div data-role="fieldcontain">
    						<input type="submit" name="btnChangerDeMdp" id="btnChangerDeMdp" value="Envoyer les données" data-mini="true">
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
