<?php
/**
 * Front-end output: the [kaae_institution_directory] shortcode and the
 * institution profile added to single institution pages.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function kaae_id_register_styles() {
	wp_register_style( 'kaae-institution-directory', KAAE_ID_URL . 'assets/css/directory.css', array(), KAAE_ID_VERSION );
}
add_action( 'wp_enqueue_scripts', 'kaae_id_register_styles' );

function kaae_id_enqueue_on_profile() {
	if ( is_singular( 'kaae_institution' ) ) {
		wp_enqueue_style( 'kaae-institution-directory' );
	}
}
add_action( 'wp_enqueue_scripts', 'kaae_id_enqueue_on_profile', 20 );

/**
 * Block themes: provide a simple single-institution template (title + content)
 * instead of the blog post template with its author and "more posts" blocks.
 * It can still be customised in Appearance > Editor > Templates.
 */
function kaae_id_register_block_template() {
	if ( ! function_exists( 'register_block_template' ) || ! wp_is_block_theme() ) {
		return;
	}
	register_block_template(
		'kaae-institution-directory//single-kaae_institution',
		array(
			'title'       => __( 'Single Institution', 'kaae-institution-directory' ),
			'description' => __( 'Displays a single institution profile.', 'kaae-institution-directory' ),
			'content'     => file_get_contents( KAAE_ID_PATH . 'templates/single-kaae_institution.html' ),
			'post_types'  => array( 'kaae_institution' ),
		)
	);
}
add_action( 'init', 'kaae_id_register_block_template' );

/**
 * [kaae_institution_directory type="private"]
 *
 * Lists published institutions only. Drafts, pending and private records are
 * never shown here, whoever is logged in.
 */
function kaae_id_directory_shortcode( $atts ) {
	$atts = shortcode_atts( array( 'type' => '' ), $atts, 'kaae_institution_directory' );

	$query_args = array(
		'post_type'      => 'kaae_institution',
		'post_status'    => 'publish',
		'posts_per_page' => 200,
		'orderby'        => 'title',
		'order'          => 'ASC',
		'no_found_rows'  => true,
	);

	if ( '' !== $atts['type'] ) {
		$query_args['tax_query'] = array(
			array(
				'taxonomy' => 'kaae_institution_type',
				'field'    => 'slug',
				'terms'    => array_map( 'sanitize_title', explode( ',', $atts['type'] ) ),
			),
		);
	}

	wp_enqueue_style( 'kaae-institution-directory' );

	$query  = new WP_Query( $query_args );
	$output = kaae_id_get_template( 'directory', array( 'query' => $query ) );
	wp_reset_postdata();

	return $output;
}
add_shortcode( 'kaae_institution_directory', 'kaae_id_directory_shortcode' );

/**
 * Wraps the institution description with the profile details on single
 * institution pages, so it works with block and classic themes alike.
 */
function kaae_id_profile_content( $content ) {
	if ( ! is_singular( 'kaae_institution' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}

	if ( post_password_required() ) {
		return $content;
	}

	remove_filter( 'the_content', 'kaae_id_profile_content', 20 );
	$profile = kaae_id_get_template(
		'profile',
		array(
			'post_id'     => get_the_ID(),
			'description' => $content,
		)
	);
	add_filter( 'the_content', 'kaae_id_profile_content', 20 );

	return $profile;
}
add_filter( 'the_content', 'kaae_id_profile_content', 20 );
