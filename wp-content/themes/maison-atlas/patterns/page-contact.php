<?php
/**
 * Title: Page « Contact & accès »
 * Slug: maison-atlas/page-contact
 * Categories: maison-atlas
 * Post Types: page
 *
 * @package MaisonAtlas
 */

echo maison_atlas_intro( 'Contact & accès', 'Venir chez Maison Atlas', 'Adresse, horaires, itinéraire et coordonnées : tout pour nous rendre visite ou nous joindre.' ); // phpcs:ignore
echo maison_atlas_section( 'visite' ); // phpcs:ignore
echo maison_atlas_wrap( // phpcs:ignore
	maison_atlas_h( 'Informations pratiques' )
	. maison_atlas_list(
		array(
			'Commandes en ligne : retrait en magasin sur le créneau choisi, paiement sur place.',
			'Grandes quantités et pièces entières : <a href="' . maison_atlas_link( 'fetes' ) . '">demandez un devis</a>.',
			'Allergènes : consultez le <a href="' . maison_atlas_link( 'allergenes' ) . '">tableau des allergènes</a> ou demandez-nous en magasin.',
		)
	),
	'sable'
);
echo maison_atlas_section( 'contact-rapide' ); // phpcs:ignore
