<?php
/**
 * Plugin Name: Mac's Cookie Banner
 * Plugin URI:  https://github.com/Thaimacky/macs-cookie-banner
 * Description: Lightweight cookie consent banner with script blocking for WordPress.
 * Version:     1.6.1
 * Author:      Mac's Cookie Banner
 * Text Domain: macs-cookie-banner
 * Domain Path: /languages
 *
 * @package MacsCookieBanner
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MCB_VERSION', '1.6.1' );

/**
 * Consent schema version. Bump this whenever the stored consent shape
 * changes in a backwards-incompatible way. Existing client-side consents
 * with a different version are treated as invalid and the banner re-appears.
 */
if ( ! defined( 'MCB_CONSENT_VERSION' ) ) {
	define( 'MCB_CONSENT_VERSION', 2 );
}

define( 'MCB_PLUGIN_FILE', __FILE__ );
define( 'MCB_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'MCB_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

if ( ! defined( 'MCB_DEBUG' ) ) {
	define( 'MCB_DEBUG', false );
}

/**
 * Emergency kill switch for the Google Tracking Shield (v1.0.7, ADR-40),
 * independent of the admin settings checkbox. Not required for normal
 * operation - wp-admin is never buffered by the shield, so the settings
 * checkbox alone is always reachable. Set in wp-config.php only if needed:
 * define( 'MCB_DISABLE_GOOGLE_SHIELD', true );
 */
if ( ! defined( 'MCB_DISABLE_GOOGLE_SHIELD' ) ) {
	define( 'MCB_DISABLE_GOOGLE_SHIELD', false );
}

/**
 * Main plugin class.
 */
final class Macs_Cookie_Banner {
	/**
	 * Option name used for all plugin settings.
	 */
	const OPTION_NAME = 'lscc_options';

	/**
	 * Consent cookie name.
	 */
	const COOKIE_NAME = 'lscc_consent';

	/**
	 * Boot the plugin.
	 *
	 * @return void
	 */
	public static function init() {
		self::maybe_migrate_google_shield();
		self::maybe_migrate_pys_gating();
		self::maybe_migrate_reopen_hero();

		// v1.5.0 (ADR-49): Google Consent Mode v2 defaults in <head>, before
		// every Google tag (priority far ahead of enqueued/hard-coded tags).
		add_action( 'wp_head', array( __CLASS__, 'render_consent_mode' ), -1000 );

		// v1.0.9 (ADR-43): purge page caches after updates/settings changes.
		require_once MCB_PLUGIN_DIR . 'includes/cache-purge.php';
		Macs_Cookie_Banner_Cache_Purge::init();

		add_action( 'plugins_loaded', array( __CLASS__, 'load_textdomain' ) );
		add_action( 'init', array( __CLASS__, 'register_wpml_strings' ) );
		add_action( 'admin_init', array( __CLASS__, 'maybe_refresh_imprint_detection' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue_assets' ) );
		add_action( 'wp_footer', array( __CLASS__, 'render_banner' ), 10 );
		add_shortcode( 'simple_cookie_settings', array( __CLASS__, 'render_settings_shortcode' ) );

		require_once MCB_PLUGIN_DIR . 'includes/service-components.php';
		Macs_Cookie_Banner_Service_Components::init();

		require_once MCB_PLUGIN_DIR . 'includes/avada-compat.php';
		Macs_Cookie_Banner_Avada_Compat::init();

		require_once MCB_PLUGIN_DIR . 'includes/yotu-compat.php';
		Macs_Cookie_Banner_Yotu_Compat::init();

		require_once MCB_PLUGIN_DIR . 'includes/avada-maps-compat.php';
		Macs_Cookie_Banner_Avada_Maps_Compat::init();

		require_once MCB_PLUGIN_DIR . 'includes/avada-code-compat.php';
		Macs_Cookie_Banner_Avada_Code_Compat::init();

		require_once MCB_PLUGIN_DIR . 'includes/meta-social-compat.php';
		Macs_Cookie_Banner_Meta_Social_Compat::init();

		require_once MCB_PLUGIN_DIR . 'includes/consent-codes.php';
		Macs_Cookie_Banner_Codes::init();

		// Requires Consent_Codes (match_vendor/transform_snippet/vendor_default_category).
		require_once MCB_PLUGIN_DIR . 'includes/google-tracking-shield.php';
		Macs_Cookie_Banner_Google_Tracking_Shield::init();

		// v1.0.8 (ADR-41): keep WP Rocket Delay JS away from gated scripts.
		require_once MCB_PLUGIN_DIR . 'includes/wp-rocket-compat.php';
		Macs_Cookie_Banner_Wp_Rocket_Compat::init();

		// v1.0.8 (ADR-41): PixelYourSite only after Marketing consent (opt-in).
		// Requires Consent_Codes (transform_snippet).
		require_once MCB_PLUGIN_DIR . 'includes/pixelyoursite-compat.php';
		Macs_Cookie_Banner_Pixelyoursite_Compat::init();

		// v1.1.0 (ADR-44): infrastructure services without consent - detect,
		// list, disclose. Never blocks or gates anything.
		require_once MCB_PLUGIN_DIR . 'includes/infra-services.php';
		Macs_Cookie_Banner_Infra_Services::init();

		// v1.5.0 (ADR-49): anonymous daily consent counts (no IP, no ID).
		require_once MCB_PLUGIN_DIR . 'includes/consent-stats.php';
		Macs_Cookie_Banner_Consent_Stats::init();

		require_once MCB_PLUGIN_DIR . 'includes/updater.php';
		Macs_Cookie_Banner_Updater::init();

		if ( is_admin() ) {
			require_once MCB_PLUGIN_DIR . 'includes/avada-colors.php';
			require_once MCB_PLUGIN_DIR . 'includes/admin-page.php';
			Macs_Cookie_Banner_Admin::init();
		}
	}

	/**
	 * Load translations.
	 *
	 * @return void
	 */
	public static function load_textdomain() {
		load_plugin_textdomain(
			'macs-cookie-banner',
			false,
			dirname( plugin_basename( __FILE__ ) ) . '/languages'
		);
	}

	/**
	 * Return plugin defaults.
	 *
	 * @return array
	 */
	public static function get_default_options() {
		return array(
			'banner_title'           => self::get_neutral_text( 'banner_title' ),
			'banner_text'            => self::get_neutral_text( 'banner_text' ),
			'accept_all_text'        => self::get_neutral_text( 'accept_all_text' ),
			'necessary_only_text'    => self::get_neutral_text( 'necessary_only_text' ),
			'settings_text'          => self::get_neutral_text( 'settings_text' ),
			'save_settings_text'     => self::get_neutral_text( 'save_settings_text' ),
			'reopen_text'            => self::get_neutral_text( 'reopen_text' ),
			'background_color'       => '#111827',
			'text_color'             => '#f9fafb',
			'primary_button_color'   => '#e11d48',
			'primary_text_color'     => '#ffffff',
			'secondary_button_color' => '#1f2937',
			'border_color'           => '#374151',
			'overlay_color'          => '#000000',
			'overlay_enabled'        => true,
			'overlay_opacity'        => 0.45,
			'blur_enabled'           => true,
			'blur_strength'          => 4,
			'reopen_position'        => 'bottom-right',
			'reopen_offset_x'        => 24,
			'reopen_offset_y'        => 24,
			// v1.2.0 (ADR-46): compact reopen button on scroll. OFF as structural
			// default, so an update never changes the look of an existing site
			// (ADR-27); fresh installs are seeded ON via get_recommended_defaults().
			'reopen_compact'           => false,
			'reopen_compact_threshold' => 100,
			'reopen_compact_selector'  => '',
			'reopen_compact_shape'     => 'round',
			// v1.5.0 (ADR-49): 44 px = small, still the minimum click target.
			'reopen_compact_size'      => 44,
			'reopen_compact_expand'    => true,
			'reopen_show_icon'         => false,
			// v1.3.0 (ADR-47): display variant icon | full | hero.
			// v1.6.0 (ADR-50, decision Marcel 2026-12-18): standard for every site
			// is "hero" - full button on load, cookie icon after 100 px of
			// scrolling, full again at the top. Hero detection OFF by default
			// (decision 2026-12-19: always after 100 px, no overlap with Avada's
			// "#toTop" that appears on scrolling). A missing reopen_style is read
			// as "hero" in sanitize_options().
			'reopen_style'             => 'hero',
			'reopen_hero_auto'         => false,
			// v1.4.0 (ADR-48): floating controls rest at the end of the page.
			// ON as structural default and therefore also as read-time fallback
			// for existing installs - an explicit, one-time exception to ADR-27
			// (decision Marcel, 2026-11-17). No database write on update; the
			// checkbox is the off switch.
			'reopen_rest'              => true,
			'reopen_rest_delay'        => 5,
			'reopen_rest_with'         => '#toTop',
			// v1.5.0 (ADR-49): Google Consent Mode v2 (default denied in <head>,
			// update on every decision), which consent GTM / Google tags
			// (GTM-, GT-, G-) need - statistics (as before) | marketing | both -
			// and anonymous daily consent counts.
			'google_consent_mode'      => true,
			'google_tag_category'      => 'statistics',
			'consent_stats'            => true,
			'show_legal_links'       => true,
			'privacy_url_override'   => '',
			'imprint_url_override'   => '',
			'consent_lifetime_days'      => 180,
			'avada_youtube_block'        => true,
			'youtube_remote_thumbnails'  => false,
			'yotu_consent_gating'        => false,
			'avada_maps_block'           => false,
			'avada_code_maps_block'      => false,
			'meta_social_block'          => false,
			'google_tracking_shield'     => false,
			'pys_consent_gating'         => false,
			'design_preset'              => 'classic',
		);
	}

	/**
	 * Recommended ("safe by default") option values (ADR-36).
	 *
	 * Single source of truth for the SAFE values: used for fresh-install seeding
	 * (on_activate) and for the explicit "restore recommended defaults" action.
	 * Privacy/blocking protections are ON, looseners are OFF. Deliberately NOT
	 * applied as the read-time fallback for existing installs — see
	 * get_baseline_fallback() — so an update never silently flips a site.
	 *
	 * @return array
	 */
	public static function get_recommended_defaults() {
		$recommended = array(
			// Protections ON.
			'avada_youtube_block'       => true,
			'avada_code_maps_block'     => true,
			'meta_social_block'         => true,
			'google_tracking_shield'    => true,
			'pys_consent_gating'        => true,
			'show_legal_links'          => true,
			// Looseners OFF.
			'youtube_remote_thumbnails' => false,
			// Consent lifetime baseline.
			'consent_lifetime_days'     => 180,
			// v1.6.0 (ADR-50): fresh installs - full button on load, cookie icon
			// after 100 px of scrolling. Not part of the restore keys
			// (presentation, not privacy).
			'reopen_compact'            => true,
			'reopen_style'              => 'hero',
			'reopen_hero_auto'          => false,
			'reopen_compact_threshold'  => 100,
			'reopen_compact_expand'     => true,
			'reopen_compact_size'       => 44,
		);

		// avada_maps_block / yotu_consent_gating are intentionally NOT part of the
		// safe set yet (one-consent-layer conflict / not field-tested); they stay
		// at their structural default (off) and remain manually enable-able.
		return array_merge( self::get_default_options(), $recommended );
	}

	/**
	 * Conservative read-time fallback for option keys missing from an existing
	 * install's stored options (ADR-36).
	 *
	 * Equals the structural defaults, so a freshly introduced protection that an
	 * upgraded site never persisted does NOT silently turn on. The recommended
	 * (safe) values are applied ONLY at fresh-install seeding and via the explicit
	 * restore action — never as a silent read-time flip.
	 *
	 * @return array
	 */
	public static function get_baseline_fallback() {
		return self::get_default_options();
	}

	/**
	 * Option keys reset by the "restore recommended privacy defaults" action.
	 *
	 * Intentionally limited to privacy/blocking + consent lifetime. Texts, colors,
	 * design preset, legal URLs, reopen position/offsets, consent-code snippets and
	 * the Avada auto-sync decision are NOT touched.
	 *
	 * @return array
	 */
	public static function get_restore_recommended_keys() {
		return array(
			'avada_youtube_block',
			'avada_code_maps_block',
			'meta_social_block',
			'google_tracking_shield',
			'pys_consent_gating',
			'youtube_remote_thumbnails',
			'show_legal_links',
			'consent_lifetime_days',
		);
	}

	/**
	 * One-time, version-stamped migration EXCEPTION to the ADR-36 rule
	 * ("existing installs are never silently changed") - ADR-40.
	 *
	 * The Google Tracking Shield closes a PROVEN active compliance gap
	 * (GA4/GTM/Ads script loading before consent, independent of the
	 * injecting plugin/theme/Site Kit/header field). Leaving it OFF on
	 * every one of the existing production installs until an operator
	 * happens to notice and opt in would leave that exact gap open
	 * indefinitely - unacceptable for a compliance-critical hotfix.
	 *
	 * This is therefore, deliberately and explicitly, the ONE feature in
	 * this plugin that force-enables itself once for EXISTING installs on
	 * upgrade, not only for fresh installs. Every other Safe-by-Default
	 * protection (ADR-36) keeps the "never touch existing installs"
	 * guarantee unchanged.
	 *
	 * Runs on every request (frontend AND admin) so an existing site is
	 * protected starting with the very next page load after the code
	 * update lands - not only after the operator's next wp-admin visit.
	 * Guarded by a dedicated version-stamp option so it executes AT MOST
	 * ONCE, ever: an operator who later switches the shield off manually
	 * (normal settings save) is never overridden again - the stamp alone
	 * gates this method, permanently, regardless of future updates.
	 *
	 * Cheap by design: a single autoloaded-option read short-circuits the
	 * method on every request after the one-time migration has run.
	 *
	 * @return void
	 */
	private static function maybe_migrate_google_shield() {
		if ( '' !== (string) get_option( 'mcb_google_shield_migrated', '' ) ) {
			return;
		}

		$stored = get_option( self::OPTION_NAME, false );

		if ( false === $stored ) {
			// No options row yet: brand-new install. on_activate() already
			// seeds get_recommended_defaults() (shield = true) via the
			// normal Safe-by-Default path (ADR-36). Just stamp so this
			// migration path never runs again for this site.
			update_option( 'mcb_google_shield_migrated', MCB_VERSION );
			return;
		}

		$options                           = self::sanitize_options( $stored );
		$options['google_tracking_shield'] = true;

		update_option( self::OPTION_NAME, self::sanitize_options( $options ) );
		update_option( 'mcb_google_shield_migrated', MCB_VERSION );
	}

	/**
	 * One-time migration for the PixelYourSite gating (v1.0.9, ADR-43) -
	 * second, explicitly approved exception to ADR-36, same mechanics as
	 * maybe_migrate_google_shield().
	 *
	 * Proven: on an existing 1.0.8 install the opt-in switch stayed OFF, so
	 * PixelYourSite kept firing the Meta Pixel before consent although the
	 * module was installed. Existing installs get the switch ON exactly once on
	 * upgrade; a later manual OFF is never overridden again (version stamp
	 * mcb_pys_gating_migrated). Without PixelYourSite the switch has no effect.
	 *
	 * @return void
	 */
	private static function maybe_migrate_pys_gating() {
		if ( '' !== (string) get_option( 'mcb_pys_gating_migrated', '' ) ) {
			return;
		}

		$stored = get_option( self::OPTION_NAME, false );

		if ( false === $stored ) {
			// Brand-new install: on_activate() seeds the recommended defaults
			// (pys_consent_gating = true). Only stamp.
			update_option( 'mcb_pys_gating_migrated', MCB_VERSION );
			return;
		}

		$options                       = self::sanitize_options( $stored );
		$options['pys_consent_gating'] = true;

		update_option( self::OPTION_NAME, self::sanitize_options( $options ) );
		update_option( 'mcb_pys_gating_migrated', MCB_VERSION );
	}

	/**
	 * One-time switch of the reopen button to "hero" (v1.6.0, ADR-50) -
	 * explicitly ordered, one-time exception to ADR-27 (Marcel, 2026-12-18).
	 *
	 * Replaces the never released 1.5.0 icon migration. Every install with
	 * reopen_style = "full" - also when "full" was saved explicitly - becomes
	 * "hero" (full button on load, cookie icon after scrolling) with hero
	 * detection off, so it shrinks after the stored scroll distance (default
	 * 100 px). "icon" and "hero" stay; every other setting (colours, position,
	 * texts, offsets, reopen_rest ...) stays. Installs without a stored
	 * reopen_style already read as "hero" (sanitize_options) - nothing is
	 * written for them, they only get the notice. Version stamp
	 * mcb_reopen_hero_migrated: a later change in the settings is never
	 * overridden again.
	 *
	 * @return void
	 */
	private static function maybe_migrate_reopen_hero() {
		if ( '' !== (string) get_option( 'mcb_reopen_hero_migrated', '' ) ) {
			return;
		}

		$stored = get_option( self::OPTION_NAME, false );

		if ( is_array( $stored ) && ! empty( $stored ) ) {
			$style = isset( $stored['reopen_style'] ) ? (string) $stored['reopen_style'] : '';

			if ( 'full' === $style ) {
				$stored['reopen_style']     = 'hero';
				$stored['reopen_hero_auto'] = false;
				$stored['reopen_compact']   = true;
				update_option( self::OPTION_NAME, $stored );
			}

			if ( 'full' === $style || '' === $style ) {
				// Shown once on the settings page until the settings are saved.
				update_option( 'mcb_reopen_hero_notice', '1', false );
			}
		}

		// Brand-new installs: on_activate() seeds reopen_style = hero. Only stamp.
		update_option( 'mcb_reopen_hero_migrated', MCB_VERSION );
	}

	/**
	 * Google Consent Mode v2 (v1.5.0, ADR-49): consent defaults in <head>.
	 *
	 * Runs at wp_head priority -1000, i.e. before enqueued, plugin and theme
	 * Google tags. Everything is denied by default; a stored, still valid
	 * decision is applied at once (consent update) - same cookie/localStorage
	 * as banner.js. The script is marked so that no optimiser delays or
	 * defers it (WP Rocket exclusion in wp-rocket-compat.php, Cloudflare
	 * Rocket Loader, LiteSpeed/Autoptimize) and the Google Tracking Shield
	 * leaves it alone (data-mcb-consent-mode).
	 *
	 * @return void
	 */
	public static function render_consent_mode() {
		if ( is_admin() || ( function_exists( 'is_feed' ) && is_feed() ) ) {
			return;
		}

		$options = self::get_options();

		if ( empty( $options['google_consent_mode'] ) ) {
			return;
		}

		$config = wp_json_encode(
			array(
				'n' => self::COOKIE_NAME,
				'v' => (string) MCB_CONSENT_VERSION,
				'd' => (int) $options['consent_lifetime_days'],
			)
		);

		$js = '(function(c){'
			. 'window.dataLayer=window.dataLayer||[];'
			. 'window.gtag=window.gtag||function(){window.dataLayer.push(arguments);};'
			. "gtag('consent','default',{ad_storage:'denied',ad_user_data:'denied',ad_personalization:'denied',analytics_storage:'denied',wait_for_update:500});"
			. 'function ok(s){try{var o=JSON.parse(s);if(!o||String(o.version)!==c.v||!o.categories){return null;}var t=Date.now();'
			. 'if(o.expiresAt&&Date.parse(o.expiresAt)<t){return null;}'
			. 'if(o.createdAt&&Date.parse(o.createdAt)+c.d*864e5<t){return null;}return o.categories;}catch(e){return null;}}'
			. 'var k=null;try{k=ok(window.localStorage.getItem(c.n));}catch(e){}'
			. "if(!k){var m=document.cookie.match(new RegExp('(?:^|; )'+c.n+'=([^;]*)'));if(m){try{k=ok(decodeURIComponent(m[1]));}catch(e){}}}"
			. "if(k){var s=k.statistics?'granted':'denied',a=k.marketing?'granted':'denied';"
			. "gtag('consent','update',{analytics_storage:s,ad_storage:a,ad_user_data:a,ad_personalization:a});}"
			. '})(' . $config . ');';

		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static code + wp_json_encode().
		echo '<script id="mcb-consent-mode" data-mcb-consent-mode data-cfasync="false" data-no-optimize="1" data-no-defer="1" data-no-minify="1" data-pagespeed-no-defer>' . $js . "</script>\n";
	}

	/**
	 * Resolve a locale-aware neutral default text for a single UI string.
	 *
	 * Picks the default that matches the currently active locale. Under WPML or
	 * Polylang the active locale follows the current front-end language, so the
	 * banner defaults automatically follow the visitor's language without any
	 * `.mo` lookup. Falls back to language-prefix matching (e.g. `de_AT` -> `de`)
	 * and finally to English when no specific language entry exists.
	 *
	 * @param string      $key    Text key (see get_default_text_table()).
	 * @param string|null $locale Optional explicit locale; defaults to the active one.
	 * @return string
	 */
	public static function get_neutral_text( $key, $locale = null ) {
		if ( null === $locale ) {
			$locale = function_exists( 'determine_locale' ) ? determine_locale() : get_locale();
		}

		$table = self::get_default_text_table();
		$lang  = self::extract_language_prefix( (string) $locale );

		if ( '' !== $lang && isset( $table[ $lang ][ $key ] ) ) {
			return $table[ $lang ][ $key ];
		}

		if ( isset( $table['en'][ $key ] ) ) {
			return $table['en'][ $key ];
		}

		return '';
	}

	/**
	 * Backwards-compatible wrapper resolving the neutral banner intro text.
	 *
	 * @return string
	 */
	public static function get_neutral_banner_text() {
		return self::get_neutral_text( 'banner_text' );
	}

	/**
	 * Extract the lowercase language prefix (e.g. "de") from any locale code.
	 *
	 * Accepts variants like `de_CH`, `de-CH`, `de`, `DE`, `de_AT`, `pt_BR`.
	 *
	 * @param string $locale Locale code.
	 * @return string
	 */
	public static function extract_language_prefix( $locale ) {
		$locale = strtolower( (string) $locale );
		$locale = preg_replace( '/[^a-z_]/', '_', $locale );
		$parts  = explode( '_', $locale );
		$prefix = isset( $parts[0] ) ? $parts[0] : '';

		if ( strlen( $prefix ) < 2 || strlen( $prefix ) > 3 ) {
			return '';
		}

		return $prefix;
	}

	/**
	 * Neutral default UI texts per language prefix.
	 *
	 * Holds the defaults for every editable banner string so that an unsaved
	 * install automatically renders in the active language (any current or
	 * future WPML/Polylang language that maps to one of these prefixes). Unknown
	 * languages fall back to English. Admin overrides and WPML/Polylang String
	 * Translation still take precedence over these defaults at render time.
	 *
	 * The texts are deliberately phrased without `du`/`Sie` so that they fit
	 * Swiss, German and international audiences alike. Swiss spelling: no `ß`.
	 *
	 * @return array Map of language prefix => map of text key => string.
	 */
	public static function get_default_text_table() {
		return array(
			'de' => array(
				'banner_title'        => 'Cookie-Einstellungen',
				'banner_text'         => 'Wir verwenden notwendige Cookies für den Betrieb dieser Website. Statistik, Marketing und externe Medien werden erst nach Zustimmung geladen.',
				'accept_all_text'     => 'Alle akzeptieren',
				'necessary_only_text' => 'Nur notwendige',
				'settings_text'       => 'Einstellungen',
				'save_settings_text'  => 'Auswahl speichern',
				'reopen_text'         => 'Cookie-Einstellungen',
			),
			'en' => array(
				'banner_title'        => 'Cookie settings',
				'banner_text'         => 'We use necessary cookies to operate this website. Statistics, marketing and external media are loaded only after consent.',
				'accept_all_text'     => 'Accept all',
				'necessary_only_text' => 'Necessary only',
				'settings_text'       => 'Settings',
				'save_settings_text'  => 'Save selection',
				'reopen_text'         => 'Cookie settings',
			),
			'fr' => array(
				'banner_title'        => 'Paramètres des cookies',
				'banner_text'         => 'Nous utilisons des cookies nécessaires au fonctionnement de ce site. Les statistiques, le marketing et les médias externes sont chargés uniquement après consentement.',
				'accept_all_text'     => 'Tout accepter',
				'necessary_only_text' => 'Nécessaires uniquement',
				'settings_text'       => 'Paramètres',
				'save_settings_text'  => 'Enregistrer la sélection',
				'reopen_text'         => 'Paramètres des cookies',
			),
			'it' => array(
				'banner_title'        => 'Impostazioni dei cookie',
				'banner_text'         => 'Utilizziamo cookie necessari per il funzionamento di questo sito. Statistiche, marketing e contenuti esterni vengono caricati solo dopo il consenso.',
				'accept_all_text'     => 'Accetta tutto',
				'necessary_only_text' => 'Solo necessari',
				'settings_text'       => 'Impostazioni',
				'save_settings_text'  => 'Salva selezione',
				'reopen_text'         => 'Impostazioni dei cookie',
			),
			'tr' => array(
				'banner_title'        => 'Çerez ayarları',
				'banner_text'         => 'Bu web sitesinin çalışması için gerekli çerezleri kullanıyoruz. İstatistik, pazarlama ve harici medya yalnızca onaydan sonra yüklenir.',
				'accept_all_text'     => 'Tümünü kabul et',
				'necessary_only_text' => 'Yalnızca gerekli',
				'settings_text'       => 'Ayarlar',
				'save_settings_text'  => 'Seçimi kaydet',
				'reopen_text'         => 'Çerez ayarları',
			),
			'hu' => array(
				'banner_title'        => 'Süti beállítások',
				'banner_text'         => 'A weboldal működéséhez szükséges sütiket használunk. A statisztika, marketing és külső média csak hozzájárulás után töltődik be.',
				'accept_all_text'     => 'Összes elfogadása',
				'necessary_only_text' => 'Csak a szükségesek',
				'settings_text'       => 'Beállítások',
				'save_settings_text'  => 'Kiválasztás mentése',
				'reopen_text'         => 'Süti beállítások',
			),
		);
	}

	/**
	 * Return option keys that contain plain text.
	 *
	 * @return array
	 */
	public static function get_text_option_keys() {
		return array(
			'banner_title',
			'banner_text',
			'accept_all_text',
			'necessary_only_text',
			'settings_text',
			'save_settings_text',
			'reopen_text',
		);
	}

	/**
	 * Return option keys that contain hex colors.
	 *
	 * @return array
	 */
	public static function get_color_option_keys() {
		return array(
			'background_color',
			'text_color',
			'primary_button_color',
			'primary_text_color',
			'secondary_button_color',
			'border_color',
			'overlay_color',
		);
	}

	/**
	 * Option keys that are stored as booleans (admin checkboxes).
	 *
	 * @return array
	 */
	public static function get_bool_option_keys() {
		return array(
			'overlay_enabled',
			'blur_enabled',
			'show_legal_links',
			'avada_youtube_block',
			'youtube_remote_thumbnails',
			'yotu_consent_gating',
			'avada_maps_block',
			'avada_code_maps_block',
			'meta_social_block',
			'google_tracking_shield',
			'pys_consent_gating',
			'reopen_rest',
			'google_consent_mode',
			'consent_stats',
			'reopen_compact',
			'reopen_compact_expand',
			'reopen_show_icon',
			'reopen_hero_auto',
		);
	}

	/**
	 * Allowed display variants of the reopen button (v1.3.0, ADR-47).
	 *
	 * @return array
	 */
	public static function get_reopen_styles() {
		return array( 'icon', 'full', 'hero' );
	}

	/**
	 * Option keys that are stored as clamped integers.
	 *
	 * @return array Map of key => array{min:int, max:int}.
	 */
	public static function get_int_option_keys() {
		return array(
			'blur_strength'         => array(
				'min' => 0,
				'max' => 20,
			),
			'reopen_offset_x'       => array(
				'min' => 0,
				'max' => 200,
			),
			'reopen_offset_y'       => array(
				'min' => 0,
				'max' => 200,
			),
			'reopen_compact_threshold' => array(
				'min' => 0,
				'max' => 2000,
			),
			'reopen_rest_delay'        => array(
				'min' => 2,
				'max' => 30,
			),
			'reopen_compact_size'      => array(
				'min' => 44,
				'max' => 64,
			),
			'consent_lifetime_days' => array(
				'min' => 1,
				'max' => 365,
			),
		);
	}

	/**
	 * Option keys that are stored as clamped floats.
	 *
	 * @return array Map of key => array{min:float, max:float}.
	 */
	public static function get_float_option_keys() {
		return array(
			'overlay_opacity' => array(
				'min' => 0.0,
				'max' => 1.0,
			),
		);
	}

	/**
	 * Option keys that are stored as URLs (may be empty).
	 *
	 * @return array
	 */
	public static function get_url_option_keys() {
		return array(
			'privacy_url_override',
			'imprint_url_override',
		);
	}

	/**
	 * Option keys that accept one value from a fixed list.
	 *
	 * @return array Map of key => array of allowed string values.
	 */
	public static function get_enum_option_keys() {
		return array(
			'reopen_position' => array(
				'bottom-right',
				'bottom-left',
				'top-right',
				'top-left',
				'hidden',
			),
			'design_preset'   => array(
				'classic',
				'modern',
				'premium',
			),
			'google_tag_category'  => array(
				'statistics',
				'marketing',
				'both',
			),
			'reopen_compact_shape' => array(
				'round',
				'square',
			),
		);
	}

	/**
	 * Sanitize the optional "compact only after this element" CSS selector
	 * (v1.2.0, ADR-46). Keeps the characters of ordinary selectors only; the
	 * value reaches the page as an escaped data attribute and is evaluated by
	 * document.querySelector() inside try/catch.
	 *
	 * Also used for the v1.4.0 list of further floating elements (ADR-48,
	 * comma-separated, up to 300 characters).
	 *
	 * @param mixed $raw Raw value.
	 * @param int   $max Maximum length.
	 * @return string
	 */
	public static function sanitize_css_selector( $raw, $max = 200 ) {
		if ( ! is_scalar( $raw ) ) {
			return '';
		}

		$selector = sanitize_text_field( (string) $raw );
		$selector = preg_replace( '/[^A-Za-z0-9_\-#.\s>+~\[\]=:"\'(),*^$|]/', '', $selector );
		$selector = trim( preg_replace( '/\s+/', ' ', $selector ) );

		return substr( $selector, 0, (int) $max );
	}

	/**
	 * Sanitize plugin options from any source.
	 *
	 * @param array $options Raw options.
	 * @return array
	 */
	public static function sanitize_options( $options ) {
		// Read-time fallback for missing keys uses the conservative baseline, NOT
		// the recommended (safe) set, so an update never silently flips a site.
		// Recommended values reach an install only via fresh-install seeding
		// (on_activate) or the explicit restore action. (ADR-36)
		$defaults  = self::get_baseline_fallback();
		$sanitized = array();

		if ( ! is_array( $options ) ) {
			$options = array();
		}

		foreach ( self::get_text_option_keys() as $key ) {
			$value = isset( $options[ $key ] ) && is_scalar( $options[ $key ] )
				? (string) $options[ $key ]
				: $defaults[ $key ];

			$sanitized[ $key ] = sanitize_text_field( $value );
		}

		foreach ( self::get_color_option_keys() as $key ) {
			$value = isset( $options[ $key ] ) && is_scalar( $options[ $key ] )
				? (string) $options[ $key ]
				: '';
			$color = sanitize_hex_color( $value );

			$sanitized[ $key ] = $color ? $color : $defaults[ $key ];
		}

		foreach ( self::get_bool_option_keys() as $key ) {
			if ( array_key_exists( $key, $options ) ) {
				$sanitized[ $key ] = ! empty( $options[ $key ] );
			} else {
				// Key not present at all (e.g. migration from an older saved
				// option set that did not yet contain this checkbox). Use the
				// documented default rather than silently flipping to false.
				$sanitized[ $key ] = (bool) $defaults[ $key ];
			}
		}

		foreach ( self::get_int_option_keys() as $key => $range ) {
			$raw = isset( $options[ $key ] ) && is_scalar( $options[ $key ] )
				? (int) $options[ $key ]
				: (int) $defaults[ $key ];

			$sanitized[ $key ] = max( $range['min'], min( $range['max'], $raw ) );
		}

		foreach ( self::get_float_option_keys() as $key => $range ) {
			$raw = isset( $options[ $key ] ) && is_scalar( $options[ $key ] )
				? (float) $options[ $key ]
				: (float) $defaults[ $key ];

			$sanitized[ $key ] = max( $range['min'], min( $range['max'], $raw ) );
		}

		foreach ( self::get_url_option_keys() as $key ) {
			$raw = isset( $options[ $key ] ) && is_scalar( $options[ $key ] )
				? trim( (string) $options[ $key ] )
				: '';

			$sanitized[ $key ] = '' !== $raw ? esc_url_raw( $raw ) : '';
		}

		foreach ( self::get_enum_option_keys() as $key => $allowed ) {
			$raw = isset( $options[ $key ] ) && is_scalar( $options[ $key ] )
				? (string) $options[ $key ]
				: '';

			$sanitized[ $key ] = in_array( $raw, $allowed, true ) ? $raw : $defaults[ $key ];
		}

		$sanitized['reopen_compact_selector'] = self::sanitize_css_selector(
			isset( $options['reopen_compact_selector'] ) ? $options['reopen_compact_selector'] : ''
		);

		// v1.4.0 (ADR-48): further floating elements resting with the button.
		// Missing key (installs before 1.4.0) -> default "#toTop"; an emptied
		// field stays empty (= only the button rests).
		$sanitized['reopen_rest_with'] = array_key_exists( 'reopen_rest_with', $options )
			? self::sanitize_css_selector( $options['reopen_rest_with'], 300 )
			: $defaults['reopen_rest_with'];

		// v1.3.0 (ADR-47): display variant. Installs from before 1.3.0 have no
		// reopen_style yet; derive it from the 1.2.0 checkbox (read-time only, no
		// database write): compact on -> "hero" with the 1.2.0 behaviour (own
		// selector, else scroll distance - no automatic hero detection, which
		// 1.2.0 did not have), compact off or missing -> "full" (unchanged look).
		$raw_style = isset( $options['reopen_style'] ) && is_scalar( $options['reopen_style'] )
			? (string) $options['reopen_style']
			: '';

		if ( in_array( $raw_style, self::get_reopen_styles(), true ) ) {
			$sanitized['reopen_style'] = $raw_style;
		} else {
			// v1.6.0 (ADR-50): a missing variant reads as "hero" (no longer
			// "full"), shrinking after the scroll distance - no hero detection.
			$sanitized['reopen_style']     = 'hero';
			$sanitized['reopen_hero_auto'] = false;
		}

		// Kept in sync for a rollback to 1.2.0, which only knows this checkbox.
		$sanitized['reopen_compact'] = ( 'full' !== $sanitized['reopen_style'] );

		return wp_parse_args( $sanitized, $defaults );
	}

	/**
	 * Return sanitized and merged options.
	 *
	 * @return array
	 */
	public static function get_options() {
		$options = get_option( self::OPTION_NAME, array() );

		return self::sanitize_options( $options );
	}

	/**
	 * Register editable strings for WPML String Translation when available.
	 *
	 * @return void
	 */
	public static function register_wpml_strings() {
		$options = self::get_options();
		$strings = array(
			'banner_title'        => 'Banner title',
			'banner_text'         => 'Banner text',
			'accept_all_text'     => 'Accept all button',
			'necessary_only_text' => 'Necessary only button',
			'settings_text'       => 'Settings button',
			'save_settings_text'  => 'Save settings button',
			'reopen_text'         => 'Reopen settings button',
		);

		foreach ( $strings as $key => $label ) {
			do_action( 'wpml_register_single_string', 'Light Swiss Cookie Consent', $label, $options[ $key ] );

			if ( function_exists( 'pll_register_string' ) ) {
				pll_register_string( $label, $options[ $key ], 'Light Swiss Cookie Consent' );
			}
		}
	}

	/**
	 * Get an option translated by WPML if available.
	 *
	 * @param string $key   Option key.
	 * @param string $label WPML string label.
	 * @return string
	 */
	public static function get_translated_option( $key, $label ) {
		$options = self::get_options();
		$value   = isset( $options[ $key ] ) ? $options[ $key ] : '';

		// A stored value that is empty or merely one of our shipped default
		// texts (in any bundled language) is not a deliberate operator override.
		// In that case follow the active locale so the banner never mixes
		// languages (e.g. a persisted English default shown on a German page).
		if ( '' === $value || self::is_shipped_default_text( $key, $value ) ) {
			$value = self::get_neutral_text( $key );
		}

		$value = apply_filters( 'wpml_translate_single_string', $value, 'Light Swiss Cookie Consent', $label );

		if ( function_exists( 'pll__' ) ) {
			return pll__( $value );
		}

		return $value;
	}

	/**
	 * Whether a stored text equals one of the bundled default texts in any
	 * bundled language. Such values are treated as non-overrides so the banner
	 * follows the active locale instead of a persisted default string.
	 *
	 * @param string $key   Option key.
	 * @param string $value Stored value.
	 * @return bool
	 */
	private static function is_shipped_default_text( $key, $value ) {
		foreach ( self::get_default_text_table() as $texts ) {
			if ( isset( $texts[ $key ] ) && $texts[ $key ] === $value ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Enqueue front-end assets.
	 *
	 * @return void
	 */
	public static function enqueue_assets() {
		wp_enqueue_style(
			'mcb-banner',
			MCB_PLUGIN_URL . 'assets/css/banner.css',
			array(),
			MCB_VERSION
		);

		wp_enqueue_script(
			'mcb-banner',
			MCB_PLUGIN_URL . 'assets/js/banner.js',
			array(),
			MCB_VERSION,
			true
		);

		$options = self::get_options();

		wp_localize_script(
			'mcb-banner',
			'mcbSettings',
			array(
				'cookieName'     => self::COOKIE_NAME,
				'storageKey'     => self::COOKIE_NAME,
				'consentVersion' => (int) MCB_CONSENT_VERSION,
				'lifetimeDays'   => (int) $options['consent_lifetime_days'],
				'debug'          => (bool) MCB_DEBUG,
				'locale'         => function_exists( 'determine_locale' ) ? determine_locale() : get_locale(),
				'categories'     => array(
					'necessary',
					'statistics',
					'marketing',
					'external_media',
				),
				// v1.5.0 (ADR-49): consent update on every decision; anonymous
				// daily consent counts (empty URL = counting off).
				'consentMode'    => (bool) $options['google_consent_mode'],
				'statsUrl'       => $options['consent_stats'] ? admin_url( 'admin-ajax.php' ) : '',
			)
		);
	}

	/**
	 * Return CSS variables for front-end elements.
	 *
	 * @param array $options Plugin options.
	 * @return string
	 */
	public static function get_css_variables( $options ) {
		$overlay_rgba = self::hex_with_opacity_to_rgba(
			isset( $options['overlay_color'] ) ? $options['overlay_color'] : '#000000',
			isset( $options['overlay_opacity'] ) ? (float) $options['overlay_opacity'] : 0.45
		);

		return sprintf(
			'--lscc-bg:%1$s;--lscc-text:%2$s;--lscc-primary:%3$s;--lscc-primary-text:%4$s;--lscc-secondary:%5$s;--lscc-border:%6$s;--lscc-overlay-bg:%7$s;--lscc-blur:%8$dpx;--lscc-reopen-ox:%9$dpx;--lscc-reopen-oy:%10$dpx;--lscc-reopen-size:%11$dpx;',
			$options['background_color'],
			$options['text_color'],
			$options['primary_button_color'],
			$options['primary_text_color'],
			$options['secondary_button_color'],
			$options['border_color'],
			$overlay_rgba,
			(int) $options['blur_strength'],
			(int) $options['reopen_offset_x'],
			(int) $options['reopen_offset_y'],
			(int) $options['reopen_compact_size']
		);
	}

	/**
	 * Convert hex + opacity to a CSS rgba() string.
	 *
	 * @param string $hex     Hex color like `#000000` or `#FFF`.
	 * @param float  $opacity Float between 0 and 1.
	 * @return string
	 */
	private static function hex_with_opacity_to_rgba( $hex, $opacity ) {
		$hex = ltrim( (string) $hex, '#' );
		if ( 3 === strlen( $hex ) ) {
			$r = hexdec( str_repeat( $hex[0], 2 ) );
			$g = hexdec( str_repeat( $hex[1], 2 ) );
			$b = hexdec( str_repeat( $hex[2], 2 ) );
		} elseif ( 6 === strlen( $hex ) ) {
			$r = hexdec( substr( $hex, 0, 2 ) );
			$g = hexdec( substr( $hex, 2, 2 ) );
			$b = hexdec( substr( $hex, 4, 2 ) );
		} else {
			$r = 0;
			$g = 0;
			$b = 0;
		}
		$opacity = max( 0.0, min( 1.0, (float) $opacity ) );

		return sprintf( 'rgba(%d,%d,%d,%.2f)', $r, $g, $b, $opacity );
	}

	/**
	 * Get the privacy URL for the banner.
	 *
	 * Order: manual override -> WordPress core privacy page -> empty.
	 * On WPML/Polylang sites the resulting page is resolved to the currently
	 * active language at render time (see localize_url/translate_post_id).
	 *
	 * @param array $options Resolved options array.
	 * @return string
	 */
	public static function get_privacy_url( $options ) {
		if ( ! empty( $options['privacy_url_override'] ) ) {
			return self::localize_url( (string) $options['privacy_url_override'] );
		}
		// On multilingual sites resolve the WordPress core privacy page by its
		// post ID directly (robust, no URL round-trip). Single-language sites keep
		// the unchanged get_privacy_policy_url() path below (filter + publish check).
		if ( self::is_multilingual() ) {
			$privacy_page_id = (int) get_option( 'wp_page_for_privacy_policy' );
			if ( $privacy_page_id > 0 ) {
				$translated_id = self::translate_post_id( $privacy_page_id );
				$url           = get_permalink( $translated_id );
				if ( $url ) {
					return (string) $url;
				}
			}
		}
		if ( function_exists( 'get_privacy_policy_url' ) ) {
			$url = get_privacy_policy_url();
			if ( $url ) {
				return $url;
			}
		}
		return '';
	}

	/**
	 * Get the imprint URL for the banner.
	 *
	 * Order: manual override -> cached detection (transient) -> empty.
	 * The detection itself runs only in the admin (see maybe_refresh_imprint_detection).
	 * On WPML/Polylang sites the resulting page is resolved to the currently
	 * active language at render time (see localize_url/translate_post_id).
	 *
	 * @param array $options Resolved options array.
	 * @return string
	 */
	public static function get_imprint_url( $options ) {
		if ( ! empty( $options['imprint_url_override'] ) ) {
			return self::localize_url( (string) $options['imprint_url_override'] );
		}
		$cached = get_transient( 'lscc_detected_imprint_url' );
		if ( is_string( $cached ) && '' !== $cached ) {
			return self::localize_url( $cached );
		}
		return '';
	}

	/**
	 * Resolve an internal page URL to the equivalent page in the active language.
	 *
	 * This performs no string manipulation on the URL: it maps the URL back to a
	 * WordPress post ID, asks the active multilingual plugin (WPML or Polylang)
	 * for the translation of that page in the current language, and returns that
	 * page's canonical permalink. External or unresolvable URLs are returned
	 * unchanged, and when no translation exists the original URL is preserved.
	 *
	 * No options are stored and the data model is untouched — the lookup happens
	 * entirely at render time and is a no-op on single-language sites.
	 *
	 * @param string $url Stored (default-language) page URL.
	 * @return string Localized URL, or the original URL when nothing maps.
	 */
	private static function localize_url( $url ) {
		$url = (string) $url;
		if ( '' === $url ) {
			return $url;
		}

		// No multilingual plugin active -> nothing to resolve, keep URL as-is.
		if ( ! self::is_multilingual() ) {
			return $url;
		}

		$post_id = (int) url_to_postid( $url );
		if ( $post_id <= 0 ) {
			// External link or not a resolvable internal page -> clean fallback.
			return $url;
		}

		$translated_id = self::translate_post_id( $post_id );
		if ( $translated_id === $post_id ) {
			// Already the current language (or no translation) -> keep original URL.
			return $url;
		}

		$permalink = get_permalink( $translated_id );
		return $permalink ? (string) $permalink : $url;
	}

	/**
	 * Resolve a post ID to its translation in the currently active language.
	 *
	 * WPML uses the `wpml_object_id` filter with the "return original" flag set,
	 * so an untranslated page falls back to itself. Polylang uses `pll_get_post`,
	 * which returns a falsy value when no translation exists; we then fall back
	 * to the original ID. Without a multilingual plugin the ID is returned as-is.
	 *
	 * @param int $post_id Original page ID.
	 * @return int Translated page ID, or the original ID when none exists.
	 */
	private static function translate_post_id( $post_id ) {
		$post_id = (int) $post_id;
		if ( $post_id <= 0 ) {
			return $post_id;
		}

		// WPML.
		if ( has_filter( 'wpml_object_id' ) ) {
			$post_type = get_post_type( $post_id );
			if ( $post_type ) {
				$translated = apply_filters( 'wpml_object_id', $post_id, $post_type, true );
				if ( $translated ) {
					return (int) $translated;
				}
			}
		}

		// Polylang.
		if ( function_exists( 'pll_get_post' ) ) {
			$translated = pll_get_post( $post_id );
			if ( $translated ) {
				return (int) $translated;
			}
		}

		return $post_id;
	}

	/**
	 * Whether a supported multilingual plugin (WPML or Polylang) is active.
	 *
	 * @return bool
	 */
	private static function is_multilingual() {
		return has_filter( 'wpml_object_id' ) || function_exists( 'pll_get_post' );
	}

	/**
	 * Populate the imprint detection cache. Admin-only by convention.
	 *
	 * @return string Detected URL or empty string.
	 */
	public static function refresh_imprint_detection() {
		$url = self::scan_imprint_pages();
		set_transient( 'lscc_detected_imprint_url', $url, DAY_IN_SECONDS );
		return $url;
	}

	/**
	 * Refresh the detection cache once per admin session if it is empty.
	 *
	 * Hooked on `admin_init` so the cost is paid only inside the admin and only
	 * once per cache lifetime. The frontend never runs this scan.
	 *
	 * @return void
	 */
	public static function maybe_refresh_imprint_detection() {
		if ( ! is_admin() ) {
			return;
		}
		if ( false === get_transient( 'lscc_detected_imprint_url' ) ) {
			self::refresh_imprint_detection();
		}
	}

	/**
	 * Search for an imprint-style page by typical slugs and titles.
	 *
	 * Lightweight: a handful of `get_page_by_path` lookups and a few
	 * single-row WP_Query calls by title. No frontend scanning.
	 *
	 * @return string Detected URL or empty string.
	 */
	private static function scan_imprint_pages() {
		$slug_candidates = array(
			'impressum',
			'impressum-datenschutz',
			'datenschutz-impressum',
			'datenschutz-und-impressum',
			'legal',
			'legal-notice',
			'mentions-legales',
			'note-legali',
		);

		foreach ( $slug_candidates as $slug ) {
			$page = get_page_by_path( $slug, OBJECT, array( 'page' ) );
			if ( $page instanceof WP_Post && 'publish' === $page->post_status ) {
				return (string) get_permalink( $page );
			}
		}

		$title_candidates = array(
			'Impressum',
			'Datenschutz & Impressum',
			'Datenschutz und Impressum',
			'Legal Notice',
			'Mentions légales',
			'Note legali',
		);

		foreach ( $title_candidates as $title ) {
			$query = new WP_Query(
				array(
					'post_type'              => 'page',
					'post_status'            => 'publish',
					'title'                  => $title,
					'posts_per_page'         => 1,
					'no_found_rows'          => true,
					'update_post_meta_cache' => false,
					'update_post_term_cache' => false,
					'fields'                 => 'ids',
				)
			);
			if ( ! empty( $query->posts ) ) {
				return (string) get_permalink( (int) $query->posts[0] );
			}
		}

		return '';
	}

	/**
	 * Render a front-end button that opens the consent settings.
	 *
	 * @return string
	 */
	public static function render_settings_shortcode() {
		$options     = self::get_options();
		$style       = self::get_css_variables( $options );
		$reopen_text  = self::get_translated_option( 'reopen_text', 'Reopen settings button' );
		$preset_class = 'lscc--preset-' . $options['design_preset'];

		return sprintf(
			'<button type="button" class="lscc-settings-button %3$s" style="%1$s" data-lscc-open-consent-settings aria-controls="lscc-root">%2$s</button>',
			esc_attr( $style ),
			esc_html( $reopen_text ),
			esc_attr( $preset_class )
		);
	}

	/**
	 * Render the consent banner.
	 *
	 * @return void
	 */
	public static function render_banner() {
		$options = self::get_options();
		$style   = self::get_css_variables( $options );

		$preset_class = 'lscc--preset-' . $options['design_preset'];

		$banner_title        = self::get_translated_option( 'banner_title', 'Banner title' );
		$banner_text         = self::get_translated_option( 'banner_text', 'Banner text' );
		$accept_all_text     = self::get_translated_option( 'accept_all_text', 'Accept all button' );
		$necessary_only_text = self::get_translated_option( 'necessary_only_text', 'Necessary only button' );
		$settings_text       = self::get_translated_option( 'settings_text', 'Settings button' );
		$save_settings_text  = self::get_translated_option( 'save_settings_text', 'Save settings button' );
		$reopen_text         = self::get_translated_option( 'reopen_text', 'Reopen settings button' );

		$privacy_url = self::get_privacy_url( $options );
		$imprint_url = self::get_imprint_url( $options );
		?>
		<?php if ( $options['overlay_enabled'] ) : ?>
			<div class="lscc-overlay <?php echo esc_attr( $preset_class ); ?><?php echo $options['blur_enabled'] ? ' lscc-overlay--blur' : ''; ?>" style="<?php echo esc_attr( $style ); ?>" data-lscc-overlay aria-hidden="true" hidden></div>
		<?php endif; ?>
		<div id="lscc-root" class="lscc <?php echo esc_attr( $preset_class ); ?>" style="<?php echo esc_attr( $style ); ?>" data-lscc-root aria-hidden="true" hidden>
			<div class="lscc__panel" role="dialog" aria-labelledby="lscc-title" aria-describedby="lscc-description">
				<div class="lscc__content">
					<div class="lscc__intro">
						<h2 id="lscc-title" class="lscc__title"><?php echo esc_html( $banner_title ); ?></h2>
						<p id="lscc-description" class="lscc__text"><?php echo esc_html( $banner_text ); ?></p>
					</div>

					<div class="lscc__actions" data-lscc-main-actions>
						<button type="button" class="lscc__button lscc__button--primary" data-lscc-accept-all aria-pressed="false">
							<?php echo esc_html( $accept_all_text ); ?>
						</button>
						<button type="button" class="lscc__button lscc__button--secondary" data-lscc-necessary aria-pressed="false">
							<?php echo esc_html( $necessary_only_text ); ?>
						</button>
						<button type="button" class="lscc__button lscc__button--ghost" data-lscc-open-settings>
							<?php echo esc_html( $settings_text ); ?>
						</button>
					</div>

					<form class="lscc__settings" data-lscc-settings hidden>
						<div class="lscc__categories">
							<label class="lscc__category">
								<span class="lscc__category-copy">
									<span class="lscc__category-title"><?php echo esc_html__( 'Notwendig', 'macs-cookie-banner' ); ?></span>
									<span class="lscc__category-text"><?php echo esc_html__( 'Erforderlich für Grundfunktionen der Website.', 'macs-cookie-banner' ); ?></span>
								</span>
								<input type="checkbox" data-lscc-category="necessary" autocomplete="off" checked disabled>
							</label>

							<label class="lscc__category">
								<span class="lscc__category-copy">
									<span class="lscc__category-title"><?php echo esc_html__( 'Statistik', 'macs-cookie-banner' ); ?></span>
									<span class="lscc__category-text"><?php echo esc_html__( 'Hilft uns, die Nutzung der Website zu verstehen.', 'macs-cookie-banner' ); ?></span>
								</span>
								<input type="checkbox" data-lscc-category="statistics" autocomplete="off">
							</label>

							<label class="lscc__category">
								<span class="lscc__category-copy">
									<span class="lscc__category-title"><?php echo esc_html__( 'Marketing', 'macs-cookie-banner' ); ?></span>
									<span class="lscc__category-text"><?php echo esc_html__( 'Erlaubt Marketing- und Tracking-Dienste.', 'macs-cookie-banner' ); ?></span>
								</span>
								<input type="checkbox" data-lscc-category="marketing" autocomplete="off">
							</label>

							<label class="lscc__category">
								<span class="lscc__category-copy">
									<span class="lscc__category-title"><?php echo esc_html__( 'Externe Medien', 'macs-cookie-banner' ); ?></span>
									<span class="lscc__category-text"><?php echo esc_html__( 'Lädt eingebettete Inhalte von externen Plattformen.', 'macs-cookie-banner' ); ?></span>
								</span>
								<input type="checkbox" data-lscc-category="external_media" autocomplete="off">
							</label>
						</div>

						<?php echo Macs_Cookie_Banner_Infra_Services::banner_line_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in banner_line_html(). ?>

						<div class="lscc__actions lscc__actions--settings">
							<button type="submit" class="lscc__button lscc__button--primary">
								<?php echo esc_html( $save_settings_text ); ?>
							</button>
						</div>
					</form>

					<?php if ( $options['show_legal_links'] && ( $privacy_url || $imprint_url ) ) : ?>
						<div class="lscc__legal" data-lscc-legal>
							<?php if ( $privacy_url && $imprint_url && $privacy_url === $imprint_url ) : ?>
								<a class="lscc__legal-link" href="<?php echo esc_url( $privacy_url ); ?>"><?php echo esc_html__( 'Datenschutz & Impressum', 'macs-cookie-banner' ); ?></a>
							<?php else : ?>
								<?php if ( $privacy_url ) : ?>
									<a class="lscc__legal-link" href="<?php echo esc_url( $privacy_url ); ?>"><?php echo esc_html__( 'Datenschutz', 'macs-cookie-banner' ); ?></a>
								<?php endif; ?>
								<?php if ( $imprint_url ) : ?>
									<a class="lscc__legal-link" href="<?php echo esc_url( $imprint_url ); ?>"><?php echo esc_html__( 'Impressum', 'macs-cookie-banner' ); ?></a>
								<?php endif; ?>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>

		<?php
		// v1.2.0 (ADR-46): optional icon + compact-on-scroll. With the feature off
		// (default on existing installs) the button looks exactly as before: the
		// icon stays display:none and the label span renders like plain text.
		// v1.3.0 (ADR-47): three variants. "icon" is compact server-side from the
		// start (no JS, no scroll listener, no expanding); "full" is the button
		// as before; "hero" is the 1.2.0 scroll behaviour, driven by banner.js.
		// v1.4.0 (ADR-48): data-rest* lets banner.js rest the button (and the
		// listed further floating elements) at the page end - for all variants,
		// never with position "hidden". Without data-rest no listener runs.
		$reopen_variant = $options['reopen_style'];
		$reopen_classes = array( 'lscc-reopen', $preset_class );
		if ( $options['reopen_show_icon'] && 'icon' !== $reopen_variant ) {
			$reopen_classes[] = 'lscc-reopen--with-icon';
		}
		if ( 'full' !== $reopen_variant && 'square' === $options['reopen_compact_shape'] ) {
			$reopen_classes[] = 'lscc-reopen--square';
		}
		if ( 'icon' === $reopen_variant ) {
			$reopen_classes[] = 'lscc-reopen--compact';
		}
		?>
		<button type="button" class="<?php echo esc_attr( implode( ' ', $reopen_classes ) ); ?>" style="<?php echo esc_attr( $style ); ?>" data-lscc-reopen data-lscc-open-consent-settings aria-controls="lscc-root" aria-label="<?php echo esc_attr( $reopen_text ); ?>" data-position="<?php echo esc_attr( $options['reopen_position'] ); ?>" data-style="<?php echo esc_attr( $reopen_variant ); ?>"<?php if ( 'hero' === $reopen_variant ) : ?> data-compact="1" data-compact-threshold="<?php echo esc_attr( (string) (int) $options['reopen_compact_threshold'] ); ?>" data-compact-selector="<?php echo esc_attr( $options['reopen_compact_selector'] ); ?>" data-compact-auto="<?php echo $options['reopen_hero_auto'] ? '1' : '0'; ?>" data-compact-expand="<?php echo $options['reopen_compact_expand'] ? '1' : '0'; ?>"<?php endif; ?><?php if ( $options['reopen_rest'] && 'hidden' !== $options['reopen_position'] ) : ?> data-rest="1" data-rest-delay="<?php echo esc_attr( (string) (int) $options['reopen_rest_delay'] ); ?>" data-rest-with="<?php echo esc_attr( $options['reopen_rest_with'] ); ?>"<?php endif; ?> hidden>
			<svg class="lscc-reopen__icon" viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false"><path fill="currentColor" fill-rule="evenodd" d="M12 2a10 10 0 1 0 10 10 4 4 0 0 1-5-5 4 4 0 0 1-5-5Zm-5 7.5a1.5 1.5 0 1 0 3 0 1.5 1.5 0 1 0-3 0Zm5.5 5a1.5 1.5 0 1 0 3 0 1.5 1.5 0 1 0-3 0Zm-5 1.5a1 1 0 1 0 2 0 1 1 0 1 0-2 0Zm4.5-6.5a1 1 0 1 0 2 0 1 1 0 1 0-2 0Z"/></svg>
			<span class="lscc-reopen__label"><?php echo esc_html( $reopen_text ); ?></span>
			<span class="lscc-reopen-dismiss" data-lscc-reopen-dismiss role="button" tabindex="-1" aria-label="<?php echo esc_attr__( 'Cookie-Einstellungen-Button ausblenden', 'macs-cookie-banner' ); ?>">&times;</span>
		</button>
		<?php
	}

	/**
	 * Activation hook (ADR-33).
	 *
	 * Flags that the Avada Auto-Sync decision must be forced on the next admin
	 * load, unless the operator already decided. The admin controller (loaded only
	 * in wp-admin) reads this flag; the actual prompt/redirect lives there.
	 *
	 * @return void
	 */
	public static function on_activate() {
		// Fresh-Install-Seeding (ADR-36): a brand-new install (no options row yet)
		// receives the recommended SAFE defaults once. add_option() only creates the
		// row when it does not exist, so an existing install is never overwritten —
		// its stored values stay exactly as they are.
		if ( false === get_option( self::OPTION_NAME, false ) ) {
			add_option( self::OPTION_NAME, self::get_recommended_defaults() );
		}

		if ( '1' !== (string) get_option( 'mcb_avada_sync_decided', '' ) ) {
			update_option( 'mcb_avada_decision_pending', '1' );
		}

		// v1.0.9 (ADR-43): (re)activation changes the delivered HTML.
		if ( class_exists( 'Macs_Cookie_Banner_Cache_Purge' ) ) {
			Macs_Cookie_Banner_Cache_Purge::on_activate();
		}
	}
}

register_activation_hook( MCB_PLUGIN_FILE, array( 'Macs_Cookie_Banner', 'on_activate' ) );

Macs_Cookie_Banner::init();
