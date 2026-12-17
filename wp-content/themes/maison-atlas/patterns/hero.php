<?php
/**
 * Title: Hero — grande photo et accroche
 * Slug: maison-atlas/hero
 * Categories: maison-atlas, banner
 *
 * @package MaisonAtlas
 */

?>
<!-- wp:cover {"url":"<?php echo maison_atlas_img( 'placeholder-hero.webp', 'hero' ); // phpcs:ignore ?>","alt":"Image provisoire à remplacer par une photo de viande fraîche","dimRatio":60,"overlayColor":"anthracite","isUserOverlayColor":true,"minHeight":680,"contentPosition":"bottom left","align":"full","className":"ma-hero","style":{"spacing":{"padding":{"top":"8rem","bottom":"4.5rem"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-bottom-left ma-hero" style="padding-top:8rem;padding-bottom:4.5rem;min-height:680px"><span aria-hidden="true" class="wp-block-cover__background has-anthracite-background-color has-background-dim-60 has-background-dim"></span><img class="wp-block-cover__image-background" alt="Image provisoire à remplacer par une photo de viande fraîche" src="<?php echo maison_atlas_img( 'placeholder-hero.webp', 'hero' ); // phpcs:ignore ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"ma-eyebrow","textColor":"or-clair"} -->
<p class="ma-eyebrow has-or-clair-color has-text-color">Boucherie artisanale · Bastogne</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"textColor":"blanc"} -->
<h1 class="wp-block-heading has-blanc-color has-text-color">Le goût de la qualité, au cœur de Bastogne</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"ma-lead","textColor":"ivoire"} -->
<p class="ma-lead has-ivoire-color has-text-color">Bœuf, veau, agneau et volaille de la région, découpés et préparés sur place. Et au fond du magasin, une épicerie orientale aux saveurs du Maghreb et du Moyen-Orient.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"2rem"}}}} -->
<div class="wp-block-buttons" style="margin-top:2rem"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo maison_atlas_link( 'viandes' ); // phpcs:ignore ?>">Découvrir nos viandes</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-ma-clair"} -->
<div class="wp-block-button is-style-ma-clair"><a class="wp-block-button__link wp-element-button" href="<?php echo maison_atlas_link( 'contact' ); // phpcs:ignore ?>">Nous rendre visite</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
