<?php
/**
 * Helpers for reading and formatting institution data.
 *
 * Field values are read unformatted (the raw value SCF stores in post meta),
 * so output is the same whether or not SCF is active.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function kaae_id_get_value( $name, $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();

	if ( function_exists( 'get_field' ) ) {
		$value = get_field( $name, $post_id, false );
	} else {
		$value = get_post_meta( $post_id, $name, true );
	}

	return is_string( $value ) ? trim( $value ) : $value;
}

function kaae_id_get_website( $post_id = 0 ) {
	$url = kaae_id_get_value( 'institution_website', $post_id );
	if ( ! $url || ! wp_http_validate_url( $url ) ) {
		return null;
	}
	$host = wp_parse_url( $url, PHP_URL_HOST );
	return array(
		'url'   => $url,
		'label' => $host ? preg_replace( '/^www\./', '', $host ) : $url,
	);
}

function kaae_id_get_email( $post_id = 0 ) {
	$email = kaae_id_get_value( 'institution_contact_email', $post_id );
	return ( $email && is_email( $email ) ) ? $email : '';
}

function kaae_id_get_date( $post_id = 0 ) {
	if ( '' === (string) kaae_id_get_value( 'phase_status', $post_id ) ) {
		return '';
	}
	return kaae_id_format_date( (string) kaae_id_get_value( 'accreditation_date', $post_id ) );
}

function kaae_id_has_content( $html ) {
	if ( '' !== trim( html_entity_decode( wp_strip_all_tags( (string) $html ), ENT_QUOTES, 'UTF-8' ), " \t\n\r\0\x0B\xC2\xA0" ) ) {
		return true;
	}
	return (bool) preg_match( '/<(img|picture|video|audio|iframe|embed|object|svg|canvas)\b/i', (string) $html );
}

function kaae_id_format_date( $raw ) {
	$raw = trim( (string) $raw );
	if ( '' === $raw ) {
		return '';
	}
	$utc  = new DateTimeZone( 'UTC' );
	$date = DateTime::createFromFormat( 'Ymd', $raw, $utc );
	if ( ! $date ) {
		$date = DateTime::createFromFormat( 'Y-m-d', $raw, $utc );
	}
	return $date ? wp_date( get_option( 'date_format' ), $date->getTimestamp(), $utc ) : '';
}

/**
 * Accreditation history rows, newest first.
 *
 * SCF stores a repeater as a row count in "accreditation_history" plus one
 * meta entry per sub field, e.g. "accreditation_history_0_action_title".
 * Reading that directly keeps the history visible even if SCF is inactive.
 * Rows without a title are skipped.
 *
 * @return array[] Each row: date (formatted), datetime (Y-m-d), title, description.
 */
function kaae_id_get_history( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$count   = absint( get_post_meta( $post_id, 'accreditation_history', true ) );
	$rows    = array();

	for ( $i = 0; $i < $count; $i++ ) {
		$prefix = 'accreditation_history_' . $i . '_';
		$title  = trim( (string) get_post_meta( $post_id, $prefix . 'action_title', true ) );
		if ( '' === $title ) {
			continue;
		}
		$raw_date = trim( (string) get_post_meta( $post_id, $prefix . 'action_date', true ) );
		$rows[]   = array(
			'sort'        => $raw_date,
			'date'        => kaae_id_format_date( $raw_date ),
			'datetime'    => preg_match( '/^(\d{4})(\d{2})(\d{2})$/', $raw_date, $m ) ? "$m[1]-$m[2]-$m[3]" : '',
			'title'       => $title,
			'description' => trim( (string) get_post_meta( $post_id, $prefix . 'action_description', true ) ),
		);
	}

	usort(
		$rows,
		function ( $a, $b ) {
			return strcmp( $b['sort'], $a['sort'] );
		}
	);

	return $rows;
}

function kaae_id_get_logo( $post_id = 0, $size = 'medium' ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$logo_id = absint( kaae_id_get_value( 'institution_logo', $post_id ) );
	if ( ! $logo_id ) {
		return '';
	}
	return wp_get_attachment_image(
		$logo_id,
		$size,
		false,
		array(
			'class'   => 'kaae-id-logo',
			/* translators: %s: institution name. */
			'alt'     => sprintf( __( '%s logo', 'kaae-institution-directory' ), get_the_title( $post_id ) ),
			'loading' => 'lazy',
		)
	);
}

function kaae_id_get_types( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$terms   = get_the_terms( $post_id, 'kaae_institution_type' );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return array();
	}
	return wp_list_pluck( $terms, 'name' );
}

function kaae_id_directory_page_id() {
	$page_id = get_transient( 'kaae_id_directory_page_id' );
	if ( false === $page_id ) {
		$pages   = get_posts(
			array(
				'post_type'        => 'page',
				'post_status'      => 'publish',
				's'                => '[kaae_institution_directory',
				'posts_per_page'   => 1,
				'fields'           => 'ids',
				'suppress_filters' => true,
			)
		);
		$page_id = $pages ? (int) $pages[0] : 0;
		set_transient( 'kaae_id_directory_page_id', $page_id, DAY_IN_SECONDS );
	}
	return (int) apply_filters( 'kaae_id_directory_page_id', $page_id );
}

function kaae_id_directory_url() {
	$page_id = kaae_id_directory_page_id();
	if ( ! $page_id ) {
		return apply_filters( 'kaae_id_directory_url', '', 0 );
	}

	if ( function_exists( 'pll_get_post' ) ) {
		$translated = pll_get_post( $page_id );
		$page_id    = $translated ? $translated : $page_id;
	}
	$page_id = (int) apply_filters( 'wpml_object_id', $page_id, 'page', true );

	$url = get_permalink( $page_id );

	global $TRP_LANGUAGE; // phpcs:ignore WordPress.NamingConventions.ValidVariableName -- TranslatePress global.
	if ( $url && ! empty( $TRP_LANGUAGE ) && class_exists( 'TRP_Translate_Press' ) ) {
		$url_converter = TRP_Translate_Press::get_trp_instance()->get_component( 'url_converter' );
		if ( $url_converter ) {
			$url = $url_converter->get_url_for_language( $TRP_LANGUAGE, $url, '' );
		}
	}

	return apply_filters( 'kaae_id_directory_url', $url ? $url : '', $page_id );
}

function kaae_id_clear_directory_url( $post_id ) {
	if ( 'page' === get_post_type( $post_id ) ) {
		delete_transient( 'kaae_id_directory_page_id' );
	}
}
add_action( 'save_post', 'kaae_id_clear_directory_url' );
add_action( 'before_delete_post', 'kaae_id_clear_directory_url' );

function kaae_id_get_template( $name, $args = array() ) {
	$template = locate_template( 'kaae-institution-directory/' . $name . '.php' );
	if ( ! $template ) {
		$template = KAAE_ID_PATH . 'templates/' . $name . '.php';
	}
	ob_start();
	load_template( $template, false, $args );
	return ob_get_clean();
}
