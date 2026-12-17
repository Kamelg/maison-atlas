<?php
/**
 * Title: Commander en 3 étapes
 * Slug: maison-atlas/commander-etapes
 * Categories: maison-atlas, call-to-action
 *
 * @package MaisonAtlas
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"anthracite","textColor":"ivoire","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-ivoire-color has-anthracite-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"3rem"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"40%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:40%"><!-- wp:paragraph {"className":"ma-eyebrow","textColor":"or"} -->
<p class="ma-eyebrow has-or-color has-text-color">Commande &amp; retrait</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textColor":"ivoire"} -->
<h2 class="wp-block-heading has-ivoire-color has-text-color">Commandez en ligne, retirez en magasin</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"color":{"text":"#d9d1c2"}}} -->
<p class="has-text-color" style="color:#d9d1c2">Le prix affiché est estimé : le montant définitif est calculé à la pesée, au moment du retrait.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-ma-clair"} -->
<div class="wp-block-button is-style-ma-clair"><a class="wp-block-button__link wp-element-button" href="<?php echo maison_atlas_link( 'commander' ); // phpcs:ignore ?>">Passer commande</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"60%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:60%"><!-- wp:html -->
<ol class="ma-steps">
<li><strong>Choisissez</strong><span>Vos produits, au poids ou à la pièce.</span></li>
<li><strong>Réservez un créneau</strong><span>Le jour et l’heure de votre retrait.</span></li>
<li><strong>Retirez et payez</strong><span>En magasin, par carte ou en espèces.</span></li>
</ol>
<!-- /wp:html --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
