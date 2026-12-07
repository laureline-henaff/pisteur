<?php
// Projet TraceGPS - version web mobile
// fichier : vues/dialog_message.php
// Rôle : inclut la division permettant d'afficher un message avec une boîte de dialogue
// Dernière mise à jour : 21/12/2017 par JM CARTRON
?>

		<div data-role="dialog" id="affichage_message" data-close-btn="none">
			<div data-role="header" data-theme="<?php echo $themeFooter; ?>">
				<?php if ($typeMessage == 'avertissement') { ?>
					<h3>Avertissement...</h3>
				<?php } ?>
				<?php if ($typeMessage == 'information') { ?>
					<h3>Information...</h3>
				<?php } ?>
			</div>
			<div data-role="content">
				<?php if ($typeMessage == 'avertissement') { ?>
					<div class="message-icone message-icone-alerte"><?php echo icone('alerte'); ?></div>
				<?php } ?>
				<?php if ($typeMessage == 'information') { ?>
					<div class="message-icone"><?php echo icone('info'); ?></div>
				<?php } ?>
				<p class="message-texte"><?php echo $message; ?></p>
			</div>
			<div data-role="footer" class="ui-bar" data-theme="<?php echo $themeFooter; ?>">
				<a href="#page_principale" data-transition="<?php echo $transition; ?>">Fermer</a>
			</div>
		</div>