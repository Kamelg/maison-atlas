<?php
/**
 * Title: Page « Fêtes & commandes spéciales »
 * Slug: maison-atlas/page-fetes
 * Categories: maison-atlas
 * Post Types: page
 *
 * @package MaisonAtlas
 */

echo maison_atlas_intro( 'Sur devis', 'Fêtes & commandes spéciales', 'Aïd, mariages, barbecues, repas de famille : nous préparons les grandes quantités et les pièces entières sur commande.' ); // phpcs:ignore
echo maison_atlas_wrap( // phpcs:ignore
	maison_atlas_h( 'Ce que nous préparons pour vous' )
	. maison_atlas_list(
		array(
			'<strong>Agneau entier ou demi-agneau</strong>, découpé selon vos indications',
			'<strong>Colis de viande</strong> composés selon votre budget et le nombre de personnes',
			'<strong>Barbecues</strong> : brochettes, merguez, côtelettes, viandes marinées',
			'<strong>Mariages et réceptions</strong> : grandes quantités, découpe et conditionnement adaptés',
			'<strong>Mise sous vide</strong> pour une conservation facilitée',
		)
	)
	. maison_atlas_p( 'Pour les périodes de fête, pensez à réserver tôt : les quantités sont limitées. Décrivez votre besoin ci-dessous, nous vous rappelons pour préciser la commande et établir un devis.' )
	. maison_atlas_h( 'Demander un devis' )
	. '<!-- wp:maison-atlas/form {"formType":"special"} /-->

'
);
