<?php
/**
 * WP Rocket compatibility (v1.0.8, ADR-41): never let "Delay JavaScript
 * execution" re-arm a consent-gated script.
 *
 * Proven failure (production Avada site, 2026-11-08): WP Rocket's Delay JS
 * (inc/Engine/Optimization/DelayJS/HTML.php::replace_scripts()) decides
 * whether a <script> is JavaScript by reading the FIRST "type=" substring of
 * its attributes - without a word boundary. On a gated tag whose
 * data-cookie-type="text/javascript" preceded type="text/plain" it took the
 * data attribute for the real type, rewrote the tag to
 * type="text/rocketlazyloadscript" + data-rocket-src and executed it on the
 * first mouse move/scroll - i.e. Google Analytics loaded without consent and
 * even after "Nur notwendige".
 *
 * Two independent safeguards close this:
 * 1. google-tracking-shield.php no longer emits data-cookie-type ahead of
 *    type="text/plain" (attribute-order fix at the source).
 * 2. This module adds "data-cookie-category" to WP Rocket's own, documented
 *    exclusion filter `rocket_delay_js_exclusions`. WP Rocket matches every
 *    exclusion pattern against the complete <script> tag, so EVERY gated
 *    script of this plugin (Consent-Code-Manager, Google Tracking Shield,
 *    Meta Social, YOTU, Avada Maps, PixelYourSite) is left untouched by Delay
 *    JS, regardless of attribute order. Activation after consent keeps running
 *    exclusively through the unchanged banner.js mechanic.
 *
 * Scope: this does not rewrite, block or delay anything itself. It only tells
 * WP Rocket to leave already-gated scripts alone. Without WP Rocket the filter
 * is never applied (zero cost). Always active - it is a bugfix that keeps the
 * existing gating effective, not a new protection feature, hence no option.
 *
 * @package MacsCookieBanner
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Keeps WP Rocket Delay JS away from consent-gated scripts.
 */
final class Macs_Cookie_Banner_Wp_Rocket_Compat {
	/**
	 * Exclusion pattern. WP Rocket wraps each pattern as "#{$pattern}#i" and
	 * tests it against the full script tag; a plain attribute name is safe in
	 * that context (no regex metacharacters).
	 */
	const GATED_PATTERN = 'data-cookie-category';

	/**
	 * v1.2.0 (ADR-46): state classes that banner.js adds to the reopen button
	 * at runtime. WP Rocket "Remove Unused CSS" only keeps rules whose selectors
	 * occur in the HTML, so these must be safelisted (documented wildcard
	 * syntax "(.*)"). Without it the button would simply stay full-size.
	 */
	const RUCSS_SAFELIST = array(
		'(.*).lscc-reopen--compact(.*)',
		'(.*).lscc-reopen--peek(.*)',
		'(.*).lscc-reopen--morph(.*)',
		// v1.3.0 (ADR-47): variant classes rendered server-side; safelisted so a
		// Used CSS computed before switching the variant still contains them.
		'(.*).lscc-reopen--square(.*)',
		'(.*).lscc-reopen--with-icon(.*)',
		// v1.4.0 (ADR-48): resting state at the page end, set on <html> by JS,
		// plus the attribute banner.js puts on further floating elements.
		'(.*).mcb-reopen-rest(.*)',
		'(.*).mcb-reopen-back(.*)',
		'(.*)data-mcb-rest-with(.*)',
		// v1.5.0 (ADR-49): proven on live sites - a stale Used CSS without .lscc
		// left the whole banner unstyled, and states created only by JS
		// (.lscc-media, .lscc-yotu-consent, html.mcb-...) were missing. Keep every
		// plugin selector; the whole banner.css file is added in safelist().
		'.lscc(.*)',
		'.mcb-(.*)',
		'(.*).lscc(.*)',
		'(.*).mcb-(.*)',
	);

	/**
	 * v1.5.0 (ADR-49): pattern that keeps the Consent Mode defaults script out
	 * of Delay JS (it must run before every Google tag).
	 */
	const CONSENT_MODE_PATTERN = 'mcb-consent-mode';

	/**
	 * v1.5.0 (ADR-49): stamp of the one-time Used CSS rebuild per version.
	 */
	const RUCSS_STAMP = 'mcb_rucss_cleaned_version';

	/**
	 * Register the filters. The RUCSS safelist is also needed outside the
	 * frontend: WP Rocket sends its jobs from background requests (Action
	 * Scheduler via admin-ajax), where is_admin() is true.
	 *
	 * @return void
	 */
	public static function init() {
		add_filter( 'rocket_rucss_safelist', array( __CLASS__, 'safelist_runtime_classes' ) );

		if ( is_admin() ) {
			add_action( 'admin_init', array( __CLASS__, 'maybe_rebuild_used_css' ), 20 );
			return;
		}

		add_filter( 'rocket_delay_js_exclusions', array( __CLASS__, 'exclude_gated_scripts' ) );
	}

	/**
	 * Add the runtime state classes of the reopen button to the RUCSS safelist
	 * (WP Rocket >= 3.11, filter `rocket_rucss_safelist`).
	 *
	 * @param mixed $safelist Existing safelist values.
	 * @return array
	 */
	public static function safelist_runtime_classes( $safelist ) {
		$safelist = is_array( $safelist ) ? $safelist : array();

		$entries = self::RUCSS_SAFELIST;

		// v1.5.0 (ADR-49): the whole stylesheet as a file entry (WP Rocket
		// safelist accepts CSS file paths), as site-relative path and full URL.
		if ( defined( 'MCB_PLUGIN_URL' ) ) {
			$url  = MCB_PLUGIN_URL . 'assets/css/banner.css';
			$path = (string) wp_parse_url( $url, PHP_URL_PATH );
			if ( '' !== $path ) {
				$entries[] = $path;
			}
			$entries[] = $url;
		}

		foreach ( $entries as $pattern ) {
			if ( ! in_array( $pattern, $safelist, true ) ) {
				$safelist[] = $pattern;
			}
		}

		return $safelist;
	}

	/**
	 * v1.5.0 (ADR-49): once per plugin version, let WP Rocket rebuild its Used
	 * CSS (stale Used CSS without the banner rules was proven on live sites).
	 * Uses WP Rocket's own "Clear Used CSS" path (filter rocket_saas_clean_all,
	 * handler needs the capability rocket_remove_unused_css, so this runs in an
	 * admin request of such a user). Saves no WP Rocket setting. Without WP
	 * Rocket or with Remove Unused CSS off it only stamps.
	 *
	 * @return void
	 */
	public static function maybe_rebuild_used_css() {
		if ( (string) get_option( self::RUCSS_STAMP, '' ) === (string) MCB_VERSION ) {
			return;
		}

		if ( ! defined( 'WP_ROCKET_VERSION' ) || ! has_filter( 'rocket_saas_clean_all' ) ) {
			update_option( self::RUCSS_STAMP, MCB_VERSION, false );
			return;
		}

		if ( ! current_user_can( 'rocket_remove_unused_css' ) ) {
			return; // Try again in the next admin request of a capable user.
		}

		$result = apply_filters( 'rocket_saas_clean_all', array() );

		if ( is_array( $result ) && isset( $result['status'] ) && 'die' === $result['status'] ) {
			return;
		}

		update_option( self::RUCSS_STAMP, MCB_VERSION, false );
	}

	/**
	 * Add the gated-script pattern to WP Rocket's Delay JS exclusions.
	 *
	 * @param mixed $exclusions Existing exclusion patterns.
	 * @return array
	 */
	public static function exclude_gated_scripts( $exclusions ) {
		$exclusions = is_array( $exclusions ) ? $exclusions : array();

		foreach ( array( self::GATED_PATTERN, self::CONSENT_MODE_PATTERN ) as $pattern ) {
			if ( ! in_array( $pattern, $exclusions, true ) ) {
				$exclusions[] = $pattern;
			}
		}

		return $exclusions;
	}
}
