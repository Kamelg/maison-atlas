<?php
/**
 * Title: Page « Nos viandes »
 * Slug: maison-atlas/page-viandes
 * Categories: maison-atlas
 * Post Types: page
 *
 * @package MaisonAtlas
 */

$ma_meats = array(
	array(
		'boeuf',
		'Le bœuf',
		'Pièces à griller, à rôtir ou à mijoter : nous découpons le bœuf à la demande, à l’épaisseur que vous souhaitez.',
		array( 'À griller : entrecôte, faux-filet, bavette, onglet, côte à l’os', 'À rôtir : rosbif, rumsteck', 'À mijoter : paleron, jarret, plat de côtes', 'Haché préparé chaque jour' ),
		'Sortez la viande du réfrigérateur 30 minutes avant la cuisson et salez au dernier moment.',
	),
	array(
		'veau',
		'Le veau',
		'Une viande fine et tendre, idéale pour les plats du quotidien comme pour les repas de fête.',
		array( 'Escalopes et piccata', 'Côtes et carré', 'Blanquette et sauté', 'Osso buco' ),
		'Le veau se cuit à feu doux : une escalope fine ne demande qu’une minute par face.',
	),
	array(
		'agneau',
		'L’agneau',
		'Du gigot du dimanche aux côtelettes du barbecue, l’agneau est découpé selon vos recettes. Agneau entier ou demi-agneau sur commande.',
		array( 'Gigot entier ou tranché', 'Épaule et souris', 'Côtelettes et carré', 'Collier et poitrine pour les tajines' ),
		'Pour un tajine fondant, demandez-nous de l’épaule désossée coupée en morceaux réguliers.',
	),
	array(
		'poulet',
		'Le poulet et la volaille',
		'Poulet entier ou découpé, prêt à cuire : filets, cuisses, pilons, ailes.',
		array( 'Poulet entier', 'Filets et aiguillettes', 'Cuisses et pilons', 'Ailes' ),
		'Nous pouvons découper ou désosser votre poulet sur place, sans supplément.',
	),
	array(
		'preparations-maison',
		'Les préparations maison',
		'Préparées dans notre atelier : merguez, kefta, brochettes et viandes marinées, prêtes pour la poêle ou le barbecue.',
		array( 'Merguez et saucisses', 'Kefta', 'Brochettes', 'Viandes marinées' ),
		'Les allergènes de chaque préparation sont indiqués sur sa fiche et dans le tableau des allergènes.',
	),
);

echo maison_atlas_intro( 'La boucherie', 'Nos viandes à Bastogne', 'Bœuf, veau, agneau, poulet et préparations maison : des viandes de la région, découpées et préparées sur place, toutes halal.' ); // phpcs:ignore

$ma_blocks = maison_atlas_p( '[Morceaux cités à titre indicatif : adaptez la liste à votre offre réelle.]', 'ma-note' );
foreach ( $ma_meats as $ma_i => $ma_meat ) {
	$ma_blocks .= maison_atlas_h( $ma_meat[1] );
	$ma_blocks .= maison_atlas_p( $ma_meat[2] );
	$ma_blocks .= maison_atlas_list( $ma_meat[3] );
	$ma_blocks .= maison_atlas_p( '<strong>Le conseil du boucher :</strong> ' . $ma_meat[4] );
	$ma_blocks .= maison_atlas_p( '<a href="' . maison_atlas_term_link( $ma_meat[0] ) . '">Voir et commander : ' . esc_html( mb_strtolower( preg_replace( '/^(Le |La |Les |L’)/u', '', $ma_meat[1] ) ) ) . ' →</a>' );
	if ( $ma_i < count( $ma_meats ) - 1 ) {
		$ma_blocks .= '<!-- wp:separator {"className":"is-style-wide"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-wide"/>
<!-- /wp:separator -->

';
	}
}
echo maison_atlas_wrap( $ma_blocks ); // phpcs:ignore
echo maison_atlas_section( 'fetes' ); // phpcs:ignore
echo maison_atlas_section( 'visite' ); // phpcs:ignore
