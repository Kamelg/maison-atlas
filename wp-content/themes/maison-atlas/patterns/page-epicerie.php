<?php
/**
 * Title: Page « Épicerie orientale »
 * Slug: maison-atlas/page-epicerie
 * Categories: maison-atlas
 * Post Types: page
 *
 * @package MaisonAtlas
 */

echo maison_atlas_intro( 'Au fond du magasin', 'L’épicerie orientale', 'Épices, semoules, légumineuses, olives, dattes, thés et pâtisseries : une sélection de produits du Maghreb et du Moyen-Orient, à deux pas de nos viandes.' ); // phpcs:ignore
echo maison_atlas_wrap( // phpcs:ignore
	maison_atlas_h( 'Ce que vous trouverez en rayon' )
	. maison_atlas_p( 'Notre épicerie complète la boucherie : de quoi préparer un couscous, un tajine ou des grillades, et rapporter quelques douceurs pour le thé. Le rayon évolue au fil des arrivages ; n’hésitez pas à nous demander un produit.' )
	. '<!-- wp:shortcode -->
[product_categories parent="' . (int) ( taxonomy_exists( 'product_cat' ) && get_term_by( 'slug', 'epicerie-orientale', 'product_cat' ) ? get_term_by( 'slug', 'epicerie-orientale', 'product_cat' )->term_id : 0 ) . '" hide_empty="0" columns="3"]
<!-- /wp:shortcode -->

'
	. maison_atlas_h( 'Quelques produits du rayon' )
	. '<!-- wp:shortcode -->
[products category="epicerie-orientale" limit="8" columns="4" orderby="title"]
<!-- /wp:shortcode -->

'
);
echo maison_atlas_section( 'visite' ); // phpcs:ignore
