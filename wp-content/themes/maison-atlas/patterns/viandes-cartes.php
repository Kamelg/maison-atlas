<?php
/**
 * Title: Nos viandes — cartes des catégories
 * Slug: maison-atlas/viandes-cartes
 * Categories: maison-atlas
 *
 * @package MaisonAtlas
 */

$ma_cats = array(
	array( 'boeuf', 'Bœuf', 'Entrecôte, faux-filet, bavette, rôtis, haché du jour.' ),
	array( 'veau', 'Veau', 'Escalopes, côtes, blanquette, osso buco.' ),
	array( 'agneau', 'Agneau', 'Gigot, épaule, côtelettes, souris. Entier ou demi sur commande.' ),
	array( 'poulet', 'Poulet & volaille', 'Poulet entier, filets, cuisses, ailes.' ),
	array( 'preparations-maison', 'Préparations maison', 'Merguez, kefta, brochettes, viandes marinées.' ),
);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"bottom":"2.5rem"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group alignwide" style="margin-bottom:2.5rem"><!-- wp:group {"style":{"layout":{"selfStretch":"fixed","flexSize":"40rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"ma-eyebrow"} -->
<p class="ma-eyebrow">La boucherie</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Nos viandes</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"texte-doux"} -->
<p class="has-texte-doux-color has-text-color">Chaque pièce est choisie, parée et découpée sur place. Demandez-nous conseil : nous vous orientons selon votre recette et le nombre de convives.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}}} -->
<p style="font-weight:600"><a href="<?php echo maison_atlas_link( 'viandes' ); // phpcs:ignore ?>">Toutes nos viandes →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"ma-cards ma-cards--deux","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide ma-cards ma-cards--deux"><?php foreach ( $ma_cats as $ma_cat ) : ?><!-- wp:group {"className":"ma-card","layout":{"type":"default"}} -->
<div class="wp-block-group ma-card"><!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo maison_atlas_term_image( $ma_cat[0] ); // phpcs:ignore ?>" alt="" loading="lazy"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"ma-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group ma-card__body"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="<?php echo maison_atlas_term_link( $ma_cat[0] ); // phpcs:ignore ?>"><?php echo esc_html( $ma_cat[1] ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $ma_cat[2] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --><?php endforeach; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
