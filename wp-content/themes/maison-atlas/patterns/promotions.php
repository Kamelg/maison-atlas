<?php
/**
 * Title: Offres du moment (masquée sans promotion)
 * Slug: maison-atlas/promotions
 * Categories: maison-atlas
 * Description: Affiche les produits en promotion. La section entière disparaît quand aucune offre n'est en cours.
 *
 * @package MaisonAtlas
 */

?>
<!-- wp:group {"align":"full","className":"ma-si-promotions","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull ma-si-promotions" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"ma-eyebrow"} -->
<p class="ma-eyebrow">En ce moment</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Les offres de la semaine</h2>
<!-- /wp:heading -->

<!-- wp:maison-atlas/promotions {"limit":3} /-->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}}} -->
<p style="font-weight:600"><a href="<?php echo maison_atlas_link( 'promotions' ); // phpcs:ignore ?>">Toutes les offres →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
