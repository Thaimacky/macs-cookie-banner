<?php
/**
 * Test setup Polylang (wp eval-file): languages de_CH (default), en_US, fr_FR,
 * existing content German, page "Kurz" translated, custom reopen text with
 * string translations. Only for the local test site.
 */
$model = PLL()->model;
$want  = array(
	array( 'name' => 'Deutsch', 'slug' => 'de', 'locale' => 'de_CH', 'rtl' => 0, 'term_group' => 0, 'flag' => 'ch' ),
	array( 'name' => 'English', 'slug' => 'en', 'locale' => 'en_US', 'rtl' => 0, 'term_group' => 1, 'flag' => 'us' ),
	array( 'name' => 'Français', 'slug' => 'fr', 'locale' => 'fr_FR', 'rtl' => 0, 'term_group' => 2, 'flag' => 'fr' ),
);
foreach ( $want as $l ) {
	if ( ! $model->get_language( $l['slug'] ) ) {
		$r = $model->add_language( $l );
		echo 'add ' . $l['slug'] . ': ' . ( is_wp_error( $r ) ? $r->get_error_message() : 'ok' ) . "\n";
	}
}
$model->clean_languages_cache();
$opts                 = get_option( 'polylang' );
$opts['default_lang'] = 'de';
$opts['force_lang']   = 0; // ?lang=xx
$opts['hide_default'] = 1;
update_option( 'polylang', $opts );
$model->set_language_in_mass( 'post', $model->get_objects_with_no_lang( 100 )['posts'] ?? array(), 'de' );
foreach ( get_posts( array( 'post_type' => array( 'post', 'page' ), 'numberposts' => -1, 'post_status' => 'any', 'lang' => '' ) ) as $p ) {
	if ( ! pll_get_post_language( $p->ID ) ) {
		pll_set_post_language( $p->ID, 'de' );
	}
}
// Translations of page "Kurz" (id 5).
$tr = array( 'de' => 5 );
foreach ( array( 'en' => array( 'Short', 'Hello.' ), 'fr' => array( 'Court', 'Bonjour.' ) ) as $slug => $c ) {
	$existing = pll_get_post( 5, $slug );
	if ( ! $existing ) {
		$existing = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $c[0], 'post_content' => '<!-- wp:paragraph --><p>' . $c[1] . '</p><!-- /wp:paragraph -->' ) );
		pll_set_post_language( $existing, $slug );
	}
	$tr[ $slug ] = $existing;
}
pll_save_post_translations( $tr );
echo 'pages ' . wp_json_encode( $tr ) . "\n";

// Custom reopen text + string translations (Polylang strings translations).
$o                = get_option( 'lscc_options' );
$o['reopen_text'] = 'Datenschutz-Optionen';
update_option( 'lscc_options', $o );
foreach ( array( 'en' => 'Privacy options', 'fr' => 'Options de confidentialité', 'de' => 'Datenschutz-Optionen' ) as $slug => $t ) {
	$lang = $model->get_language( $slug );
	$mo   = new PLL_MO();
	$mo->import_from_db( $lang );
	$mo->add_entry( $mo->make_entry( 'Datenschutz-Optionen', $t ) );
	$mo->export_to_db( $lang );
}
echo "strings ok\n";
