<?php
/**
 * Title: Nos engagements
 * Slug: maison-atlas/engagements
 * Categories: maison-atlas, about
 *
 * @package MaisonAtlas
 */

$ma_items = array(
	array( 'Une sélection régionale', 'Nous choisissons nos viandes auprès d’éleveurs et de fournisseurs de la région. [Fournisseurs à préciser]' ),
	array( 'Tout est préparé ici', 'Saucisses, brochettes, marinades et haché sont préparés dans notre atelier.' ),
	array( 'La découpe qui vous convient', 'Épaisseur, portions, désossage, mise sous vide : dites-nous ce qu’il vous faut.' ),
	array( 'Des conseils, sans détour', 'Quel morceau, quelle quantité, quelle cuisson : on prend le temps de vous répondre.' ),
);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"sable","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-sable-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"3.5rem"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"ma-rounded"} -->
<figure class="wp-block-image size-large ma-rounded"><img src="<?php echo maison_atlas_img( 'placeholder.webp', 'decoupe' ); // phpcs:ignore ?>" alt="Image provisoire : photo du boucher à la découpe à venir"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:paragraph {"className":"ma-eyebrow"} -->
<p class="ma-eyebrow">Nos engagements</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Le métier de boucher, fait avec soin</h2>
<!-- /wp:heading -->
<?php foreach ( $ma_items as $ma_item ) : ?>

<!-- wp:group {"className":"ma-engagement","layout":{"type":"default"}} -->
<div class="wp-block-group ma-engagement"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( $ma_item[0] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $ma_item[1] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<?php endforeach; ?></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
