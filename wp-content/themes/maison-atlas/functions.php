<?php
/**
 * Maison Atlas — fonctions du thème.
 *
 * Le thème ne gère que la présentation. Les fonctions métier (coordonnées,
 * horaires, commande et retrait, formulaires, données structurées) sont dans
 * l'extension « Maison Atlas — Fonctions du commerce ».
 *
 * @package MaisonAtlas
 */

defined( 'ABSPATH' ) || exit;

define( 'MAISON_ATLAS_THEME_VERSION', '1.0.0' );

/**
 * Configuration du thème.
 */
function maison_atlas_setup() {
	load_theme_textdomain( 'maison-atlas', get_template_directory() . '/languages' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'woocommerce' );
	add_editor_style( 'style.css' );
}
add_action( 'after_setup_theme', 'maison_atlas_setup' );

/**
 * Feuille de style principale (une seule, légère).
 */
function maison_atlas_enqueue() {
	wp_enqueue_style(
		'maison-atlas',
		get_stylesheet_uri(),
		array(),
		MAISON_ATLAS_THEME_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'maison_atlas_enqueue' );

/**
 * Précharge la police des titres (utilisée dans le hero, au-dessus de la ligne de flottaison).
 */
function maison_atlas_preload_fonts() {
	printf(
		'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
		esc_url( get_theme_file_uri( 'assets/fonts/libre-caslon-text-latin-400-normal.woff2' ) )
	);
}
add_action( 'wp_head', 'maison_atlas_preload_fonts', 1 );

/**
 * Styles de blocs proposés dans l'éditeur.
 */
function maison_atlas_block_styles() {
	register_block_style(
		'core/button',
		array(
			'name'  => 'ma-contour',
			'label' => __( 'Contour bordeaux', 'maison-atlas' ),
		)
	);
	register_block_style(
		'core/button',
		array(
			'name'  => 'ma-clair',
			'label' => __( 'Clair (sur fond sombre)', 'maison-atlas' ),
		)
	);
}
add_action( 'init', 'maison_atlas_block_styles' );

/**
 * Catégorie de compositions.
 */
function maison_atlas_pattern_categories() {
	register_block_pattern_category(
		'maison-atlas',
		array(
			'label'       => __( 'Maison Atlas', 'maison-atlas' ),
			'description' => __( 'Sections prêtes à l’emploi du site Maison Atlas.', 'maison-atlas' ),
		)
	);
}
add_action( 'init', 'maison_atlas_pattern_categories' );

/**
 * URL d'une image du thème (utilisée dans les compositions).
 *
 * @param string $file  Nom du fichier dans assets/images.
 * @param string $photo Photo facultative (assets/images/photos/<nom>.webp), utilisée si elle existe.
 * @return string
 */
function maison_atlas_img( $file, $photo = '' ) {
	if ( $photo && file_exists( get_theme_file_path( 'assets/images/photos/' . $photo . '.webp' ) ) ) {
		$file = 'photos/' . $photo . '.webp';
	}
	return esc_url( get_theme_file_uri( 'assets/images/' . $file ) );
}

/**
 * Icônes SVG en ligne (décoratives, masquées aux lecteurs d'écran).
 *
 * @param string $name Nom de l'icône.
 * @param string $color Couleur du trait.
 * @return string
 */
function maison_atlas_icon( $name, $color = 'currentColor' ) {
	$paths = array(
		'phone'    => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/>',
		'chat'     => '<path d="M21 11.5a8.4 8.4 0 0 1-12.4 7.4L3 21l2.1-5.6A8.4 8.4 0 1 1 21 11.5z"/>',
		'route'    => '<path d="M3 11 21 3l-8 18-2-8z"/>',
		'bag'      => '<path d="M5 8h14l-1.2 12H6.2z"/><path d="M9 10V6a3 3 0 0 1 6 0v4"/>',
		'pin'      => '<path d="M12 21s-7-5.5-7-11a7 7 0 0 1 14 0c0 5.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>',
		'home'     => '<path d="M4 20h16M6 20V10l6-5 6 5v10M10 20v-5h4v5"/>',
		'knife'    => '<path d="M3 17 17 3l4 4L7 21H3z"/><path d="m13 7 4 4"/>',
		'check'    => '<path d="M20 6 9 17l-5-5"/>',
		'arrow'    => '<path d="M5 12h14M13 6l6 6-6 6"/>',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	return sprintf(
		'<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="%s" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%s</svg>',
		esc_attr( $color ),
		$paths[ $name ]
	);
}

/**
 * Lien vers une page du site (pages créées par l'extension Maison Atlas).
 *
 * @param string $key Identifiant de page (contact, viandes, epicerie, fetes, maison, promotions).
 * @return string URL échappée.
 */
function maison_atlas_link( $key ) {
	if ( 'commander' === $key && function_exists( 'wc_get_page_permalink' ) ) {
		return esc_url( wc_get_page_permalink( 'shop' ) );
	}
	if ( function_exists( 'ma_page_url' ) ) {
		return esc_url( ma_page_url( $key ) );
	}
	return esc_url( home_url( '/' ) );
}

/**
 * Lien vers une catégorie de produits.
 *
 * @param string $slug Slug de la catégorie.
 * @return string URL échappée.
 */
function maison_atlas_term_link( $slug ) {
	$term = taxonomy_exists( 'product_cat' ) ? get_term_by( 'slug', $slug, 'product_cat' ) : false;
	$link = $term ? get_term_link( $term ) : '';
	return esc_url( $link && ! is_wp_error( $link ) ? $link : maison_atlas_link( 'viandes' ) );
}

/**
 * Image d'une catégorie (vignette choisie dans WooCommerce) ou image provisoire.
 *
 * @param string $slug Slug de la catégorie.
 * @return string URL échappée.
 */
function maison_atlas_term_image( $slug ) {
	$term = taxonomy_exists( 'product_cat' ) ? get_term_by( 'slug', $slug, 'product_cat' ) : false;
	$id   = $term ? (int) get_term_meta( $term->term_id, 'thumbnail_id', true ) : 0;
	$url  = $id ? wp_get_attachment_image_url( $id, 'medium_large' ) : '';
	return esc_url( $url ? $url : get_theme_file_uri( 'assets/images/placeholder.webp' ) );
}

/**
 * Contenu d'une composition (utilisé pour assembler les pages).
 *
 * @param string $name Nom du fichier dans patterns/.
 * @return string Balisage de blocs.
 */
function maison_atlas_section( $name ) {
	$file = get_theme_file_path( 'patterns/' . sanitize_file_name( $name ) . '.php' );
	if ( ! file_exists( $file ) ) {
		return '';
	}
	ob_start();
	include $file;
	return trim( ob_get_clean() ) . "\n\n";
}

/**
 * Bandeau d'introduction d'une page (titre H1 + chapeau).
 *
 * @param string $eyebrow Surtitre.
 * @param string $title   Titre H1.
 * @param string $text    Chapeau.
 * @return string Balisage de blocs.
 */
function maison_atlas_intro( $eyebrow, $title, $text ) {
	return '<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|50"}},"border":{"bottom":{"color":"var:preset|color|bordure","width":"1px"}}},"backgroundColor":"sable","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-sable-background-color has-background" style="border-bottom-color:var(--wp--preset--color--bordure);border-bottom-width:1px;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"ma-eyebrow"} -->
<p class="ma-eyebrow">' . esc_html( $eyebrow ) . '</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">' . esc_html( $title ) . '</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"ma-lead","textColor":"texte-doux"} -->
<p class="ma-lead has-texte-doux-color has-text-color">' . esc_html( $text ) . '</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

';
}

/**
 * Section de contenu simple (largeur de lecture) à partir de blocs.
 *
 * @param string $blocks Balisage de blocs.
 * @param string $bg     Couleur de fond (slug) ou vide.
 * @return string
 */
function maison_atlas_wrap( $blocks, $bg = '' ) {
	$attrs = $bg ? ',"backgroundColor":"' . $bg . '"' : '';
	$class = $bg ? ' has-' . $bg . '-background-color has-background' : '';
	return '<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}}' . $attrs . ',"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull' . $class . '" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">' . $blocks . '</div>
<!-- /wp:group -->

';
}

/**
 * Bloc titre.
 *
 * @param string $text  Texte.
 * @param int    $level Niveau.
 * @return string
 */
function maison_atlas_h( $text, $level = 2 ) {
	$attr = 2 === $level ? '' : ' {"level":' . (int) $level . '}';
	return '<!-- wp:heading' . $attr . ' -->
<h' . (int) $level . ' class="wp-block-heading">' . esc_html( $text ) . '</h' . (int) $level . '>
<!-- /wp:heading -->

';
}

/**
 * Bloc paragraphe (HTML simple autorisé : liens, gras).
 *
 * @param string $html  Contenu.
 * @param string $class Classe éventuelle.
 * @return string
 */
function maison_atlas_p( $html, $class = '' ) {
	$attr = $class ? ' {"className":"' . esc_attr( $class ) . '"}' : '';
	$cls  = $class ? ' class="' . esc_attr( $class ) . '"' : '';
	return '<!-- wp:paragraph' . $attr . ' -->
<p' . $cls . '>' . wp_kses_post( $html ) . '</p>
<!-- /wp:paragraph -->

';
}

/**
 * Bloc liste.
 *
 * @param array $items Éléments (HTML simple).
 * @return string
 */
function maison_atlas_list( $items ) {
	$out = '<!-- wp:list -->
<ul class="wp-block-list">';
	foreach ( $items as $item ) {
		$out .= '<!-- wp:list-item -->
<li>' . wp_kses_post( $item ) . '</li>
<!-- /wp:list-item -->';
	}
	return $out . '</ul>
<!-- /wp:list -->

';
}
