<?php
// Projet TraceGPS - version web mobile
// fichier : vues/VueSupprimerParcours.php
// Rôle : afficher la vue permettant de supprimer un parcours
// cette vue est appelée par le contrôleur controleurs/CtrlSupprimerParcours.php
// Dernière mise à jour : 12/1/2018 par JM CARTRON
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
				<h2 class="titre-page">Supprimer un de mes parcours</h2>
				<?php if ($typeMessage != 'information')    // si la suppression vient de se faire, ne pas afficher le formulaire
				{ ?>
    				<div class="note note-alerte"><?php echo icone('alerte'); ?><p>Vous souhaitez supprimer le parcours suivant. Cette action est définitive.</p></div>
				<div class="stats">
					<?php afficherStat('horloge', 'Début', $laTrace->getDateHeureDebut(), '', true); ?>
					<?php afficherStat('drapeau', 'Fin', $laTrace->getDateHeureFin(), '', true); ?>
					<?php afficherStat('distance', 'Distance', nombreFR($laTrace->getDistanceTotale(), 1), 'km'); ?>
				</div>
    				
    				<div class="carte-blanche">
    				<form action="index.php?action=SupprimerParcours&idTraceASupprimer=<?php echo $idTraceASupprimer; ?>" method="post" data-ajax="false">
    					<div data-role="fieldcontain">
    					<p style="margin-top: 0px; margin-bottom: 0px;">
    						<a href="index.php?action=Menu" data-role="button" data-mini="true" data-transition="<?php echo $transition; ?>">Annuler et retourner au menu</a>
    					</p>
    					<p style="margin-top: 0px; margin-bottom: 0px;">
        					<a href="index.php?action=ChoisirParcoursASupprimer" data-role="button" data-mini="true" data-transition="<?php echo $transition; ?>">Choisir un autre parcours</a>
        				</p>
    						<input type="submit" name="btnSupprimerParcours" id="btnSupprimerParcours" data-wrapper-class="bouton-danger" data-mini="true" value="Supprimer ce parcours" data-mini="true">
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