<?php
/**
 * Title: L'épicerie orientale (section olive)
 * Slug: maison-atlas/epicerie
 * Categories: maison-atlas
 *
 * @package MaisonAtlas
 */

$ma_cats = array(
	'epices-aromates'    => 'Épices & aromates',
	'riz-semoules'       => 'Riz & semoules',
	'legumineuses'       => 'Légumineuses',
	'huiles'             => 'Huiles',
	'olives-condiments'  => 'Olives & condiments',
	'conserves-sauces'   => 'Conserves & sauces',
	'dattes-fruits-secs' => 'Dattes & fruits secs',
	'thes-boissons'      => 'Thés & boissons',
	'patisseries'        => 'Pâtisseries',
);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}},"elements":{"link":{"color":{"text":"var:preset|color|ivoire"}}}},"backgroundColor":"olive","textColor":"ivoire","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-ivoire-color has-olive-background-color has-text-color has-background has-link-color" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"3.5rem"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:paragraph {"className":"ma-eyebrow","textColor":"or-clair"} -->
<p class="ma-eyebrow has-or-clair-color has-text-color">Au fond du magasin</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textColor":"ivoire"} -->
<h2 class="wp-block-heading has-ivoire-color has-text-color">L’épicerie orientale</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Tout ce qu’il faut pour accompagner vos viandes : épices et mélanges, semoules, légumineuses, olives, dattes, thés… une sélection de produits du Maghreb et du Moyen-Orient.</p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<ul class="ma-chips">
<?php foreach ( $ma_cats as $ma_slug => $ma_label ) : ?>
<li><a href="<?php echo maison_atlas_term_link( $ma_slug ); // phpcs:ignore ?>"><?php echo esc_html( $ma_label ); ?></a></li>
<?php endforeach; ?>
</ul>
<!-- /wp:html -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"2rem"}}}} -->
<div class="wp-block-buttons" style="margin-top:2rem"><!-- wp:button {"className":"is-style-ma-clair"} -->
<div class="wp-block-button is-style-ma-clair"><a class="wp-block-button__link wp-element-button" href="<?php echo maison_atlas_link( 'epicerie' ); // phpcs:ignore ?>">Découvrir l’épicerie</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:group {"className":"ma-mosaic","layout":{"type":"default"}} -->
<div class="wp-block-group ma-mosaic"><!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo maison_atlas_img( 'placeholder-olive.webp', 'epices' ); // phpcs:ignore ?>" alt="Image provisoire : épices en vrac"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo maison_atlas_img( 'placeholder-olive.webp', 'dattes' ); // phpcs:ignore ?>" alt="Image provisoire : dattes"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo maison_atlas_img( 'placeholder-olive.webp', 'olives' ); // phpcs:ignore ?>" alt="Image provisoire : olives"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
