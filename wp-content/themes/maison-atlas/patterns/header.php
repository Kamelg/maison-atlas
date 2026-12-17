<?php
/**
 * Title: En-tête du site
 * Slug: maison-atlas/header
 * Categories: header
 * Block Types: core/template-part/header
 * Inserter: no
 *
 * @package MaisonAtlas
 */

$ma_nav = get_page_by_path( 'menu-principal', OBJECT, 'wp_navigation' );
$ma_ref = $ma_nav ? ',"ref":' . (int) $ma_nav->ID : '';
?>
<!-- wp:group {"align":"full","className":"ma-topbar","style":{"spacing":{"padding":{"top":"0.5rem","bottom":"0.5rem"}}},"backgroundColor":"anthracite","textColor":"ivoire","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"center"}} -->
<div class="wp-block-group alignfull ma-topbar has-ivoire-color has-anthracite-background-color has-text-color has-background" style="padding-top:0.5rem;padding-bottom:0.5rem"><!-- wp:maison-atlas/hours-summary /-->

<!-- wp:paragraph {"className":"ma-hide-mobile"} -->
<p class="ma-hide-mobile">· Commandez en ligne, retirez en magasin</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"ma-header","style":{"spacing":{"padding":{"top":"0.75rem","bottom":"0.75rem"}}},"backgroundColor":"ivoire","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull ma-header has-ivoire-background-color has-background" style="padding-top:0.75rem;padding-bottom:0.75rem"><!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"className":"ma-brand","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group ma-brand"><!-- wp:site-logo {"width":54,"shouldSyncIcon":false} /-->

<!-- wp:group {"className":"ma-brand__text","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group ma-brand__text"><!-- wp:site-title {"level":0,"className":"ma-brand__name"} /-->

<!-- wp:site-tagline {"className":"ma-brand__tag"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:navigation {"overlayMenu":"mobile","layout":{"type":"flex","justifyContent":"right"},"style":{"spacing":{"blockGap":"1.25rem"}}<?php echo $ma_ref; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- entier. ?>} /-->

<!-- wp:maison-atlas/call-button {"className":"ma-hide-mobile"} /-->

<!-- wp:buttons {"className":"ma-hide-mobile"} -->
<div class="wp-block-buttons ma-hide-mobile"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo maison_atlas_link( 'commander' ); // phpcs:ignore ?>">Commander</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
