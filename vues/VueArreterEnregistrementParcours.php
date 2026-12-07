<?php
// Projet TraceGPS - version web mobile
// fichier : vues/VueArreterEnregistrementParcours.php
// Rôle : afficher les données du parcours qui vient de se terminer
// cette vue est appelée par le contrôleur controleurs/CtrlArreterEnregistrementParcours.php
// Dernière mise à jour : 6/1/2018 par JM CARTRON
?>
<!doctype html>
<html>
	<head>
    	<?php include_once ('vues/head.php');?>
	</head>
	
	<body>
		<div data-role="page" id="page_principale">
			<div data-role="header" data-theme="<?php echo $themeNormal; ?>">
				<h4><?php echo $TITRE_APPLI; ?></h4>
				<a href="index.php?action=Menu" data-transition="<?php echo $transition; ?>">Retour menu</a>
			</div>
			
			<div data-role="content">
				<h2 class="titre-page">Fin de parcours</h2>
				<div class="etat"><span class="pastille pastille-ok">Parcours terminé, bravo !</span></div>
				<div class="stats">
					<?php afficherStat('horloge', 'Début', $laTrace->getDateHeureDebut(), '', true); ?>
					<?php afficherStat('drapeau', 'Fin', $laTrace->getDateHeureFin(), '', true); ?>
					<?php afficherStat('distance', 'Distance', nombreFR($laTrace->getDistanceTotale(), 1), 'km'); ?>
					<?php afficherStat('horloge', 'Durée', $laTrace->getDureeTotale()); ?>
					<?php afficherStat('vitesse', 'Vitesse moyenne', nombreFR($laTrace->getVitesseMoyenne(), 1), 'km/h'); ?>
					<?php afficherStat('montee', 'Dénivelé', '+' . nombreFR($laTrace->getDenivelePositif(), 0) . ' / -' . nombreFR($laTrace->getDeniveleNegatif(), 0), 'm'); ?>
				</div>

			</div>
			
			<div data-role="footer" data-position="fixed" data-theme="<?php echo $themeNormal; ?>">
				<h4><?php echo $NOM_APPLI; ?></h4>
			</div>
		</div>
		
		<?php include_once ('vues/dialog_message.php'); ?>
		
	</body>
</html>