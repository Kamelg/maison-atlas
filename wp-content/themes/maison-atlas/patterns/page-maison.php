<?php
/**
 * Title: Page « Notre maison »
 * Slug: maison-atlas/page-maison
 * Categories: maison-atlas
 * Post Types: page
 *
 * @package MaisonAtlas
 */

echo maison_atlas_intro( 'Notre maison', 'Une boucherie de quartier, à Bastogne', 'Maison Atlas, c’est une boucherie artisanale et une épicerie orientale réunies sous le même toit, pour les familles de Bastogne et des environs.' ); // phpcs:ignore
echo maison_atlas_wrap( // phpcs:ignore
	maison_atlas_h( 'Qui sommes-nous ?' )
	. maison_atlas_p( '[À compléter : présentation des fondatrices et fondateurs, leur parcours, ce qui les a amenés à ouvrir Maison Atlas. Ne rien inventer : quelques phrases sincères suffisent.]', 'ma-note' )
	. maison_atlas_h( 'Notre façon de travailler' )
	. maison_atlas_p( 'Nous sélectionnons des viandes de la région, que nous découpons et préparons nous-mêmes. Merguez, brochettes, marinades et haché sont faits dans notre atelier. Toutes nos viandes sont halal.' )
	. maison_atlas_p( 'Derrière le comptoir, nous prenons le temps de vous conseiller : le bon morceau pour votre recette, la bonne quantité pour vos invités, la cuisson qui convient.' )
	. maison_atlas_h( 'L’épicerie orientale' )
	. maison_atlas_p( 'Au fond du magasin, un rayon d’épicerie du Maghreb et du Moyen-Orient : épices, semoules, légumineuses, olives, dattes, thés… pour accompagner vos viandes.' )
	. '<!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"ma-rounded"} -->
<figure class="wp-block-image size-large ma-rounded"><img src="' . maison_atlas_img( 'placeholder.webp', 'boutique' ) . '" alt="Image provisoire : photo de la boutique à venir"/></figure>
<!-- /wp:image -->

'
);
echo maison_atlas_section( 'engagements' ); // phpcs:ignore
echo maison_atlas_section( 'visite' ); // phpcs:ignore
