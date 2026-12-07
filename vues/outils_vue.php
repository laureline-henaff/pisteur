<?php
// Projet TraceGPS - version web mobile
// fichier : vues/outils_vue.php
// Rôle : petites fonctions d'affichage communes à toutes les vues (inclus par vues/head.php)

// échapper une valeur avant de l'afficher dans la page
if ( ! function_exists('e') ) {
	function e($valeur) {
		return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
	}
}

// petites icônes SVG utilisées dans l'interface
function icone($nom) {
	$icones = array(
		'autorisation' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6"/><path d="M22 11h-6"/>',
		'retirer'      => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 11h-6"/>',
		'demarrer'     => '<circle cx="12" cy="12" r="9"/><path d="m10 8 6 4-6 4z"/>',
		'parcours'     => '<circle cx="6" cy="19" r="2.5"/><circle cx="18" cy="5" r="2.5"/><path d="M8.5 19H16a3.5 3.5 0 0 0 0-7H8a3.5 3.5 0 0 1 0-7h7.5"/>',
		'supprimer'    => '<path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/>',
		'cle'          => '<circle cx="7.5" cy="15.5" r="4.5"/><path d="m10.7 12.3 9.8-9.8"/><path d="m16 7 3 3"/><path d="m18.5 4.5 2 2"/>',
		'cible'        => '<circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="3"/><path d="M12 2v2M12 20v2M2 12h2M20 12h2"/>',
		'utilisateurs' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
		'retirer-compte' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="m17 8 5 5M22 8l-5 5"/>',
		'administrateur' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M12 8v5M9.5 10.5h5"/>',
		'calendrier'   => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
		'horloge'      => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		'distance'     => '<path d="M3 17l6-6 4 4 8-8"/><path d="M14 7h7v7"/>',
		'montee'       => '<path d="m3 20 7-10 4 5 3-4 4 9z"/>',
		'vitesse'      => '<path d="M12 14l4-4"/><path d="M3.3 19a10 10 0 1 1 17.4 0"/>',
		'drapeau'      => '<path d="M4 22V4"/><path d="M4 4h12l-2 4 2 4H4"/>',
		'courrier'     => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 6-10 7L2 6"/>',
		'telephone'    => '<rect x="6" y="2" width="12" height="20" rx="2"/><path d="M11 18h2"/>',
		'info'         => '<circle cx="12" cy="12" r="9"/><path d="M12 11v5"/><path d="M12 8h.01"/>',
		'alerte'       => '<path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/><path d="M12 9v4"/><path d="M12 17h.01"/>',
		'android'      => '<rect x="5" y="9" width="14" height="10" rx="2"/><path d="M8 9a4 4 0 0 1 8 0"/><path d="M9 6 7.5 4M15 6l1.5-2"/>',
	);
	return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
		. $icones[$nom] . '</svg>';
}

// première lettre d'un pseudo, en majuscule (pour les avatars)
function initiale($texte) {
	if (function_exists('mb_substr')) {
		return mb_strtoupper(mb_substr((string) $texte, 0, 1, 'UTF-8'), 'UTF-8');
	}
	return strtoupper(substr((string) $texte, 0, 1));
}

// avatar rond avec l'initiale du pseudo
function avatar($pseudo) {
	return '<span class="avatar">' . e(initiale($pseudo)) . '</span>';
}

// date "aaaa-mm-jj ..." au format jj/mm/aaaa
function dateFR($dateHeure) {
	$d = substr((string) $dateHeure, 0, 10);
	if (strlen($d) != 10) return (string) $dateHeure;
	return substr($d, 8, 2) . '/' . substr($d, 5, 2) . '/' . substr($d, 0, 4);
}

// pluriel simple : "1 trace", "2 traces"
function pluriel($nombre, $mot) {
	return $nombre . ' ' . $mot . ($nombre > 1 ? 's' : '');
}

// nombre au format français : 4,2
function nombreFR($nombre, $decimales) {
	return number_format((float) $nombre, $decimales, ',', ' ');
}

// une statistique d'un parcours (distance, durée…)
function afficherStat($icone, $libelle, $valeur, $unite = '', $large = false) {
	echo '<div class="stat' . ($large ? ' stat-large' : '') . '">';
	echo '<div class="stat-libelle">' . icone($icone) . e($libelle) . '</div>';
	echo '<div class="stat-valeur">' . e($valeur) . ($unite !== '' ? ' <small>' . e($unite) . '</small>' : '') . '</div>';
	echo '</div>';
}

// contenu d'une ligne de liste pour un parcours (objet Trace)
function contenuLigneParcours($uneTrace) {
	$debut = $uneTrace->getDateHeureDebut();
	$html = '<span class="vignette">' . icone('parcours') . '</span>';
	$html .= '<span class="ligne-corps"><span class="ligne-titre">Parcours du ' . e(dateFR($debut)) . '</span>';
	$html .= '<span class="ligne-infos"><span>' . icone('horloge') . e(substr($debut, 11, 5));
	if ($uneTrace->getTerminee() == true) $html .= ' → ' . e(substr($uneTrace->getDateHeureFin(), 11, 5));
	$html .= '</span><span>' . icone('distance') . e(nombreFR($uneTrace->getDistanceTotale(), 1)) . ' km</span></span></span>';
	if ($uneTrace->getTerminee() != true) $html .= '<span class="pastille pastille-direct">En cours</span>';
	return $html;
}

// contenu d'une ligne de liste pour un utilisateur (objet Utilisateur), avec ses coordonnées
function contenuLigneUtilisateur($unUtilisateur) {
	$html = avatar($unUtilisateur->getPseudo());
	$html .= '<span class="ligne-corps"><span class="ligne-titre">' . e($unUtilisateur->getPseudo()) . '</span>';
	$html .= '<span class="ligne-infos">';
	$html .= '<span>' . icone('courrier') . e($unUtilisateur->getAdrMail()) . '</span>';
	if ($unUtilisateur->getNumTel() != '') $html .= '<span>' . icone('telephone') . e($unUtilisateur->getNumTel()) . '</span>';
	$html .= '<span>' . icone('calendrier') . 'Inscrit le ' . e(dateFR($unUtilisateur->getDateCreation())) . '</span>';
	if ($unUtilisateur->getNbTraces() > 0) $html .= '<span>' . icone('drapeau') . 'Dernière trace le ' . e(dateFR($unUtilisateur->getDateDerniereTrace())) . '</span>';
	$html .= '</span></span>';
	$html .= '<span class="pastille">' . e(pluriel($unUtilisateur->getNbTraces(), 'trace')) . '</span>';
	return $html;
}
