<?php
/**
 * Title: Page « Promotions »
 * Slug: maison-atlas/page-promotions
 * Categories: maison-atlas
 * Post Types: page
 *
 * @package MaisonAtlas
 */

echo maison_atlas_intro( 'En ce moment', 'Les offres de la semaine', 'Les promotions en cours à la boucherie et à l’épicerie. Elles sont disponibles en magasin et en commande avec retrait.' ); // phpcs:ignore
echo maison_atlas_wrap( '<!-- wp:maison-atlas/promotions {"limit":24,"showEmpty":true,"align":"wide"} /-->' ); // phpcs:ignore
