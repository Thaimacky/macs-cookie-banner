<?php
/**
 * Plugin Name: MCB Test WPML-Stub
 * Description: Nur Testumgebung. Bedient die WPML-Schnittstellen, die Mac's Cookie Banner nutzt
 * (Sprache per ?lang=xx als Locale, wpml_translate_single_string, wpml_register_single_string),
 * weil WPML selbst ein Bezahl-Plugin ist. Ersetzt keinen Test mit echtem WPML.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
function mcb_test_wpml_lang() {
	$l = isset( $_GET['lang'] ) ? sanitize_key( wp_unslash( $_GET['lang'] ) ) : 'de';
	return in_array( $l, array( 'de', 'en', 'fr' ), true ) ? $l : 'de';
}
add_filter( 'locale', function ( $locale ) {
	if ( is_admin() ) {
		return $locale;
	}
	$map = array( 'de' => 'de_CH', 'en' => 'en_US', 'fr' => 'fr_FR' );
	return $map[ mcb_test_wpml_lang() ];
} );
add_action( 'wpml_register_single_string', function ( $context, $name, $value ) {
	$GLOBALS['mcb_test_wpml_registered'][ $context ][ $name ] = $value;
}, 10, 3 );
add_filter( 'wpml_translate_single_string', function ( $value, $context, $name ) {
	$t = array(
		'Reopen settings button' => array(
			'Datenschutz-Optionen' => array( 'en' => 'Privacy options', 'fr' => 'Options de confidentialité' ),
		),
	);
	$lang = mcb_test_wpml_lang();
	if ( 'Light Swiss Cookie Consent' === $context && isset( $t[ $name ][ $value ][ $lang ] ) ) {
		return $t[ $name ][ $value ][ $lang ];
	}
	return $value;
}, 10, 3 );
