<?php
/**
 * Title: Bande de réassurance (4 atouts)
 * Slug: maison-atlas/assurances
 * Categories: maison-atlas
 *
 * @package MaisonAtlas
 */

$ma_items = array(
	array( 'pin', 'Viandes de la région', 'Sélectionnées avec soin' ),
	array( 'home', 'Tout est fait maison', 'Préparations, marinades, brochettes' ),
	array( 'knife', 'Découpe à la demande', 'Et mise sous vide' ),
	array( 'check', 'Viandes halal', 'Pour toutes nos viandes' ),
);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"1.75rem","bottom":"1.75rem"}},"border":{"bottom":{"color":"var:preset|color|bordure","width":"1px"}}},"backgroundColor":"creme","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-creme-background-color has-background" style="border-bottom-color:var(--wp--preset--color--bordure);border-bottom-width:1px;padding-top:1.75rem;padding-bottom:1.75rem"><!-- wp:html -->
<ul class="ma-assurances alignwide" role="list" style="list-style:none;margin:0 auto;padding:0">
<?php foreach ( $ma_items as $ma_item ) : ?>
<li class="ma-assurance"><?php echo maison_atlas_icon( $ma_item[0], '#6B1C2C' ); // phpcs:ignore ?><p><strong><?php echo esc_html( $ma_item[1] ); ?></strong><?php echo esc_html( $ma_item[2] ); ?></p></li>
<?php endforeach; ?>
</ul>
<!-- /wp:html --></div>
<!-- /wp:group -->
