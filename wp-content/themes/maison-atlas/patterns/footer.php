<?php
/**
 * Title: Pied de page du site
 * Slug: maison-atlas/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Inserter: no
 *
 * @package MaisonAtlas
 */

$ma_nav   = get_page_by_path( 'menu-principal', OBJECT, 'wp_navigation' );
$ma_legal = get_page_by_path( 'menu-legal', OBJECT, 'wp_navigation' );
?>
<!-- wp:group {"align":"full","className":"ma-footer","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|40"}}},"backgroundColor":"anthracite","textColor":"bordure","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull ma-footer has-bordure-color has-anthracite-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"style":{"typography":{"letterSpacing":"0.04em","fontSize":"1.375rem"}},"textColor":"ivoire","fontFamily":"caslon"} -->
<p class="has-ivoire-color has-text-color has-caslon-font-family" style="font-size:1.375rem;letter-spacing:0.04em">MAISON ATLAS</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"ma-eyebrow","textColor":"or"} -->
<p class="ma-eyebrow has-or-color has-text-color">Boucherie &amp; épicerie · Bastogne</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:navigation {"overlayMenu":"never","layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"0.5rem"}},"ariaLabel":"Pied de page"<?php echo $ma_nav ? ',"ref":' . (int) $ma_nav->ID : ''; // phpcs:ignore ?>} /--></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:maison-atlas/contact-info {"compact":true} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:separator {"align":"wide","className":"is-style-wide","style":{"color":{"background":"#3d3936"}}} -->
<hr class="wp-block-separator alignwide has-text-color has-alpha-channel-opacity has-background is-style-wide" style="background-color:#3d3936;color:#3d3936"/>
<!-- /wp:separator -->

<!-- wp:group {"align":"wide","style":{"typography":{"fontSize":"0.8125rem"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="font-size:0.8125rem"><!-- wp:paragraph -->
<p>© <?php echo esc_html( wp_date( 'Y' ) ); ?> Maison Atlas · Bastogne</p>
<!-- /wp:paragraph -->

<!-- wp:navigation {"overlayMenu":"never","style":{"spacing":{"blockGap":"1.25rem"}},"ariaLabel":"Informations légales"<?php echo $ma_legal ? ',"ref":' . (int) $ma_legal->ID : ''; // phpcs:ignore ?>} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:maison-atlas/mobile-bar /-->
