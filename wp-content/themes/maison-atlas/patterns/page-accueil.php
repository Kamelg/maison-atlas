<?php
/**
 * Title: Page d'accueil complète
 * Slug: maison-atlas/page-accueil
 * Categories: maison-atlas
 * Post Types: page
 * Viewport Width: 1400
 *
 * @package MaisonAtlas
 */

foreach ( array( 'hero', 'assurances', 'viandes-cartes', 'commander-etapes', 'promotions', 'engagements', 'epicerie', 'fetes', 'visite', 'contact-rapide' ) as $ma_section ) {
	echo maison_atlas_section( $ma_section ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- balisage de blocs du thème.
}
