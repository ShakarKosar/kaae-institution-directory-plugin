<?php
/**
 * Secure Custom Fields (SCF) integration.
 *
 * The "Institution Details" field group lives in acf-json/ as a JSON file.
 * SCF loads it from there automatically (Local JSON), so the fields exist on
 * any site where this plugin and SCF are active, without importing anything.
 * Edits made to the group in the dashboard are saved back to the same file.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const KAAE_ID_FIELD_GROUP = 'group_kaae_institution_details';

function kaae_id_scf_is_active() {
	return function_exists( 'acf_get_field_groups' ) && function_exists( 'get_field' );
}

function kaae_id_scf_json_path() {
	return KAAE_ID_PATH . 'acf-json';
}

function kaae_id_scf_load_json( $paths ) {
	$paths[] = kaae_id_scf_json_path();
	return $paths;
}
add_filter( 'acf/settings/load_json', 'kaae_id_scf_load_json' );

function kaae_id_scf_save_json( $paths, $post ) {
	if ( isset( $post['key'] ) && KAAE_ID_FIELD_GROUP === $post['key'] ) {
		return array( kaae_id_scf_json_path() );
	}
	return $paths;
}
add_filter( 'acf/json/save_paths', 'kaae_id_scf_save_json', 10, 2 );

function kaae_id_validate_acronym( $valid, $value ) {
	if ( true !== $valid || '' === $value ) {
		return $valid;
	}
	if ( ! preg_match( '/^[A-Za-z][A-Za-z0-9&\-]{1,14}$/', $value ) ) {
		return __( 'Use 2–15 characters: letters, numbers, "&" or "-", starting with a letter (for example AUK).', 'kaae-institution-directory' );
	}
	return $valid;
}
add_filter( 'acf/validate_value/name=institution_acronym', 'kaae_id_validate_acronym', 10, 2 );

function kaae_id_scf_missing_notice() {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	if ( ! kaae_id_scf_is_active() ) {
		$message = __( 'KAAE Institution Directory needs Secure Custom Fields (SCF) or Advanced Custom Fields PRO to edit institution details. The directory still shows saved records, but the Institution Details fields will not appear until one of them is installed and active.', 'kaae-institution-directory' );
	} elseif ( function_exists( 'acf_get_field_type' ) && ! acf_get_field_type( 'repeater' ) ) {
		// The free version of ACF has no Repeater field.
		$message = __( 'KAAE Institution Directory: the active custom fields plugin has no Repeater field, so Accreditation History cannot be edited. Use Secure Custom Fields (SCF) or Advanced Custom Fields PRO instead of the free version of ACF.', 'kaae-institution-directory' );
	} else {
		return;
	}

	printf( '<div class="notice notice-warning"><p>%s</p></div>', esc_html( $message ) );
}
add_action( 'admin_notices', 'kaae_id_scf_missing_notice' );
