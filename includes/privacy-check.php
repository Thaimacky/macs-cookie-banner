<?php
/**
 * Lightweight privacy check admin page.
 *
 * @package MacsCookieBanner
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Passive privacy hint checker.
 */
final class Macs_Cookie_Banner_Privacy_Check {
	/**
	 * Render the privacy check page.
	 *
	 * @return void
	 */
	public static function render_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$scan     = self::resolve_scan_url();
		$scan_url = $scan['url'];
		$fetch    = self::fetch_html( $scan_url );

		$content_scan_results = null;
		if ( isset( $_POST['mcb_run_content_scan'] ) ) {
			check_admin_referer( 'mcb_content_scan', 'mcb_content_scan_nonce' );
			$content_scan_results = self::run_content_scan();
		}

		$headline_results = array(
			array(
				'status'         => 'info',
				'problem'        => sprintf(
					/* translators: %s: Checked URL. */
					__( 'Geprüfte URL: %s', 'macs-cookie-banner' ),
					$scan_url
				),
				'recommendation' => __( 'Nur diese eine URL wird geprüft (Server-Sicht, kein JavaScript). Es findet kein Crawl statt.', 'macs-cookie-banner' ),
			),
		);

		$surface = null;
		if ( ! $fetch['ok'] ) {
			$headline_results[] = array(
				'status'         => 'info',
				'problem'        => $fetch['error_problem'],
				'recommendation' => $fetch['error_reco'],
			);
		} else {
			$headline_results = array_merge( $headline_results, self::detect_services( $fetch['body'] ) );
			$surface          = self::detect_surface( $fetch['body'] );
		}

		// v1.1.0 (ADR-44): infrastructure services - plugin register + the
		// signals of the page fetched above (HTML + headers). No extra request.
		Macs_Cookie_Banner_Infra_Services::record_scan( 'plugin', Macs_Cookie_Banner_Infra_Services::detect_from_plugins() );
		if ( $fetch['ok'] ) {
			Macs_Cookie_Banner_Infra_Services::record_scan( 'page', Macs_Cookie_Banner_Infra_Services::detect_from_page( $fetch['body'], $fetch['headers'] ) );
		}
		?>
		<div class="wrap">
			<h1><?php echo esc_html__( 'Privacy Check', 'macs-cookie-banner' ); ?></h1>

			<div class="notice notice-info inline" style="margin:12px 0;"><p>
				<strong><?php echo esc_html__( 'Hinweis:', 'macs-cookie-banner' ); ?></strong>
				<?php echo esc_html__( 'Diese Prüfung ist ein Risiko-Indikator, kein Compliance-Beweis. Sie betrachtet nur das serverseitig ausgelieferte HTML einer Seite. JavaScript-Runtime, Google-Tag-Manager-Inhalte und dynamisch nachgeladene Ressourcen können damit nicht vollständig geprüft werden.', 'macs-cookie-banner' ); ?>
			</p></div>

			<?php if ( 'host_mismatch' === $scan['notice'] ) : ?>
				<div class="notice notice-warning"><p><?php echo esc_html__( 'Nur URLs dieser Website sind erlaubt. Es wurde die Startseite geprüft.', 'macs-cookie-banner' ); ?></p></div>
			<?php endif; ?>

			<h2><?php echo esc_html__( 'Drittanbieter-Oberfläche', 'macs-cookie-banner' ); ?></h2>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin.php?page=macs-cookie-banner-privacy-check' ) ); ?>">
				<?php wp_nonce_field( 'mcb_surface_scan', 'mcb_surface_nonce' ); ?>
				<input type="url" name="mcb_scan_url" class="regular-text" value="<?php echo esc_attr( $scan_url ); ?>" />
				<?php submit_button( esc_html__( 'URL prüfen', 'macs-cookie-banner' ), 'secondary', 'mcb_check_url', false ); ?>
				<p class="description"><?php echo esc_html__( 'Nur URLs dieser Website. Server-Sicht ohne JavaScript — von GTM geladene Tags, klick-/JS-geladene Widgets und Unterseiten werden nicht erfasst.', 'macs-cookie-banner' ); ?></p>
			</form>

			<?php if ( null !== $surface ) : ?>
				<?php self::render_surface_section( $surface ); ?>
			<?php endif; ?>

			<h2><?php echo esc_html__( 'Muster-Schnellprüfung', 'macs-cookie-banner' ); ?></h2>
			<table class="widefat striped">
				<thead>
					<tr>
						<th scope="col"><?php echo esc_html__( 'Status', 'macs-cookie-banner' ); ?></th>
						<th scope="col"><?php echo esc_html__( 'Problem', 'macs-cookie-banner' ); ?></th>
						<th scope="col"><?php echo esc_html__( 'Empfehlung', 'macs-cookie-banner' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $headline_results as $result ) : ?>
						<tr>
							<td><?php echo esc_html( self::get_status_label( $result['status'] ) ); ?></td>
							<td><?php echo esc_html( $result['problem'] ); ?></td>
							<td><?php echo esc_html( $result['recommendation'] ); ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>

			<?php self::render_disclosure_section( $fetch ); ?>

			<?php self::render_consent_checks_section( $fetch ); ?>

			<?php self::render_content_scan_section( $content_scan_results ); ?>
		</div>
		<?php
	}

	/**
	 * Pure analysis for the section "Widerruf und Google-Tags" (v1.5.0, ADR-49).
	 *
	 * @param string $html     Fetched start page HTML.
	 * @param string $category Option google_tag_category.
	 * @return array{footer_link: bool, ids: string[], warn_google: bool}
	 */
	public static function consent_checks( $html, $category ) {
		$html = (string) $html;

		// A withdrawal link besides the floating button: an <a> with the trigger
		// attribute or a #cookie-settings link, or the shortcode button.
		$footer_link = (bool) preg_match( '#<a\b[^>]*(\bdata-lscc-open-consent-settings\b|href=("|\')[^"\']*\#cookie-settings\2)#i', $html )
			|| false !== strpos( $html, 'lscc-settings-button' );

		preg_match_all( '/\b(?:AW|GT)-[A-Z0-9]{6,}\b/', $html, $m );
		$ids = array_values( array_unique( $m[0] ) );

		return array(
			'footer_link' => $footer_link,
			'ids'         => $ids,
			'warn_google' => ! empty( $ids ) && 'statistics' === $category,
		);
	}

	/**
	 * Section "Widerruf und Google-Tags" (v1.5.0, ADR-49). Passive.
	 *
	 * @param array $fetch Result of fetch_html().
	 * @return void
	 */
	private static function render_consent_checks_section( $fetch ) {
		if ( empty( $fetch['ok'] ) ) {
			return;
		}

		$options = Macs_Cookie_Banner::get_options();
		$checks  = self::consent_checks( $fetch['body'], $options['google_tag_category'] );
		$names   = array(
			'statistics' => __( 'Statistik', 'macs-cookie-banner' ),
			'marketing'  => __( 'Marketing', 'macs-cookie-banner' ),
			'both'       => __( 'Statistik und Marketing', 'macs-cookie-banner' ),
		);
		?>
		<h2><?php echo esc_html__( 'Widerruf und Google-Tags', 'macs-cookie-banner' ); ?></h2>
		<table class="widefat striped">
			<thead>
				<tr>
					<th scope="col"><?php echo esc_html__( 'Status', 'macs-cookie-banner' ); ?></th>
					<th scope="col"><?php echo esc_html__( 'Prüfung', 'macs-cookie-banner' ); ?></th>
					<th scope="col"><?php echo esc_html__( 'Befund', 'macs-cookie-banner' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td><strong><?php echo $checks['footer_link'] ? esc_html__( 'OK', 'macs-cookie-banner' ) : esc_html__( 'WARNUNG', 'macs-cookie-banner' ); ?></strong></td>
					<td><?php echo esc_html__( 'Link «Cookie-Einstellungen» (z. B. Fusszeile)', 'macs-cookie-banner' ); ?></td>
					<td><?php echo $checks['footer_link'] ? esc_html__( 'Gefunden. Der Widerruf ist auch ohne das Cookie-Symbol erreichbar.', 'macs-cookie-banner' ) : esc_html__( 'Kein Link gefunden. Empfehlung: in der Fusszeile <a href="#cookie-settings" data-lscc-open-consent-settings>Cookie-Einstellungen</a> oder den Shortcode [simple_cookie_settings] einfügen. Das Cookie-Symbol ruht am Seitenende kurz; der Link hält den Widerruf jederzeit erreichbar.', 'macs-cookie-banner' ); ?></td>
				</tr>
				<tr>
					<td><strong><?php echo $checks['warn_google'] ? esc_html__( 'WARNUNG', 'macs-cookie-banner' ) : esc_html__( 'OK', 'macs-cookie-banner' ); ?></strong></td>
					<td><?php echo esc_html__( 'Google Ads (AW-) / Google-Tag (GT-)', 'macs-cookie-banner' ); ?></td>
					<td>
						<?php
						if ( empty( $checks['ids'] ) ) {
							echo esc_html__( 'Keine AW- oder GT-Kennung auf der Startseite gefunden.', 'macs-cookie-banner' );
						} elseif ( $checks['warn_google'] ) {
							echo esc_html( sprintf( /* translators: %s: tag ids. */ __( 'Gefunden: %s. GTM/Google-Tag laden derzeit schon mit «Statistik»; enthalten sie Werbe-Tags, sendet Google bei «nur Statistik» Werbeaufrufe. Empfehlung: Einstellung «GTM und Google-Tag laden mit Zustimmung zu» auf «Statistik und Marketing».', 'macs-cookie-banner' ), implode( ', ', $checks['ids'] ) ) );
						} else {
							echo esc_html( sprintf( /* translators: 1: tag ids, 2: category. */ __( 'Gefunden: %1$s. GTM/Google-Tag laden mit «%2$s».', 'macs-cookie-banner' ), implode( ', ', $checks['ids'] ), $names[ $options['google_tag_category'] ] ) );
						}
						?>
					</td>
				</tr>
				<tr>
					<td><strong><?php echo $options['google_consent_mode'] ? esc_html__( 'OK', 'macs-cookie-banner' ) : esc_html__( 'INFO', 'macs-cookie-banner' ); ?></strong></td>
					<td><?php echo esc_html__( 'Google Consent Mode v2', 'macs-cookie-banner' ); ?></td>
					<td><?php echo $options['google_consent_mode'] ? esc_html__( 'Aktiv: Standardwerte «denied» im <head>, Update bei jeder Wahl.', 'macs-cookie-banner' ) : esc_html__( 'Ausgeschaltet.', 'macs-cookie-banner' ); ?></td>
				</tr>
			</tbody>
		</table>
		<?php
	}

	/**
	 * Section "Offenlegung" (v1.1.0, ADR-44): infrastructure services without
	 * consent must be named in the privacy policy. Passive: reads the privacy
	 * page from the database, changes nothing.
	 *
	 * @param array $fetch Result of fetch_html().
	 * @return void
	 */
	private static function render_disclosure_section( $fetch ) {
		$status = Macs_Cookie_Banner_Infra_Services::disclosure_status();
		$list   = admin_url( 'admin.php?page=' . Macs_Cookie_Banner_Infra_Services::PAGE_SLUG );
		?>
		<h2><?php echo esc_html__( 'Offenlegung', 'macs-cookie-banner' ); ?></h2>
		<p class="description">
			<?php echo esc_html__( 'Dienste ohne Einwilligung (z. B. Bild-CDN, Cloudflare) werden nicht blockiert, müssen aber in der Datenschutzerklärung genannt werden. Geprüft wird, ob die Datenschutzseite den Dienstnamen enthält oder den Shortcode [lscc_privacy_services] mit dem auf der Website angezeigten Dienst.', 'macs-cookie-banner' ); ?>
			<a href="<?php echo esc_url( $list ); ?>"><?php echo esc_html__( 'Liste bearbeiten', 'macs-cookie-banner' ); ?></a>
		</p>
		<table class="widefat striped">
			<thead>
				<tr>
					<th scope="col"><?php echo esc_html__( 'Status', 'macs-cookie-banner' ); ?></th>
					<th scope="col"><?php echo esc_html__( 'Dienst', 'macs-cookie-banner' ); ?></th>
					<th scope="col"><?php echo esc_html__( 'Befund', 'macs-cookie-banner' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( 0 === $status['page_id'] ) : ?>
					<tr>
						<td><?php echo esc_html__( 'FEHLT', 'macs-cookie-banner' ); ?></td>
						<td>&mdash;</td>
						<td><?php echo esc_html__( 'Keine Datenschutzseite gefunden (weder „Datenschutz-URL überschreiben" noch die WordPress-Datenschutzseite). Bitte unter Einstellungen → Datenschutz festlegen.', 'macs-cookie-banner' ); ?></td>
					</tr>
				<?php endif; ?>
				<?php foreach ( $status['rows'] as $row ) : ?>
					<tr>
						<td><strong><?php echo 'ok' === $row['status'] ? esc_html__( 'OK', 'macs-cookie-banner' ) : esc_html__( 'FEHLT', 'macs-cookie-banner' ); ?></strong></td>
						<td><?php echo esc_html( $row['name'] ); ?></td>
						<td>
							<?php
							if ( 'name' === $row['via'] ) {
								echo esc_html( sprintf( /* translators: %s: page title. */ __( 'Wird auf der Datenschutzseite „%s" genannt.', 'macs-cookie-banner' ), $status['page_title'] ) );
							} elseif ( 'shortcode' === $row['via'] ) {
								echo esc_html__( 'Wird über den Shortcode [lscc_privacy_services] ausgegeben.', 'macs-cookie-banner' );
							} elseif ( $row['sc_hidden'] ) {
								echo esc_html__( 'Shortcode vorhanden, der Dienst ist aber noch nicht für die Website freigegeben („Auf der Website anzeigen" in der Liste aktivieren).', 'macs-cookie-banner' );
							} elseif ( $status['page_id'] > 0 ) {
								echo esc_html( sprintf( /* translators: %s: page title. */ __( 'Nicht auf der Datenschutzseite „%s" genannt. Shortcode [lscc_privacy_services] einfügen oder Dienst im Text nennen.', 'macs-cookie-banner' ), $status['page_title'] ) );
							}
							if ( false === $row['detected'] ) {
								echo ' ' . esc_html__( '(Aktuell nicht mehr erkannt.)', 'macs-cookie-banner' );
							}
							?>
						</td>
					</tr>
				<?php endforeach; ?>
				<?php if ( empty( $status['rows'] ) && $status['page_id'] > 0 ) : ?>
					<tr><td><?php echo esc_html__( 'Info', 'macs-cookie-banner' ); ?></td><td>&mdash;</td><td><?php echo esc_html__( 'Keine Dienste ohne Einwilligung erkannt oder eingetragen.', 'macs-cookie-banner' ); ?></td></tr>
				<?php endif; ?>
				<?php if ( ! empty( $fetch['ok'] ) && Macs_Cookie_Banner_Infra_Services::external_google_fonts( $fetch['body'] ) ) : ?>
					<tr>
						<td><strong><?php echo esc_html__( 'PROBLEM', 'macs-cookie-banner' ); ?></strong></td>
						<td><?php echo esc_html__( 'Google Fonts', 'macs-cookie-banner' ); ?></td>
						<td><?php echo esc_html__( 'Schriften werden von Google-Servern geladen (fonts.googleapis.com / fonts.gstatic.com) – ohne Einwilligung. Das ist kein Offenlegungsfall: Schriften lokal laden (z. B. Avada → Global Options → Typography → Google Fonts Mode „Local").', 'macs-cookie-banner' ); ?></td>
					</tr>
				<?php endif; ?>
				<?php if ( Macs_Cookie_Banner_Infra_Services::avada_fonts_from_cdn() ) : ?>
					<tr>
						<td><strong><?php echo esc_html__( 'WARNUNG', 'macs-cookie-banner' ); ?></strong></td>
						<td><?php echo esc_html__( 'Avada Google Fonts', 'macs-cookie-banner' ); ?></td>
						<td><?php echo esc_html__( 'Avada ist auf „Google Fonts Mode: CDN" eingestellt. Empfehlung: auf „Local" umstellen, damit keine Schriften von Google-Servern geladen werden.', 'macs-cookie-banner' ); ?></td>
					</tr>
				<?php endif; ?>
			</tbody>
		</table>
		<?php
	}

	/**
	 * Resolve the URL to scan: a custom same-host URL (POST) or the homepage.
	 *
	 * @return array { url: string, notice: string }
	 */
	private static function resolve_scan_url() {
		$default = home_url( '/' );

		if ( ! isset( $_POST['mcb_scan_url'] ) ) {
			return array(
				'url'    => $default,
				'notice' => '',
			);
		}

		check_admin_referer( 'mcb_surface_scan', 'mcb_surface_nonce' );

		$candidate = esc_url_raw( trim( (string) wp_unslash( $_POST['mcb_scan_url'] ) ) );

		if ( '' === $candidate ) {
			return array(
				'url'    => $default,
				'notice' => '',
			);
		}

		$home_host = strtolower( (string) wp_parse_url( $default, PHP_URL_HOST ) );
		$cand_host = strtolower( (string) wp_parse_url( $candidate, PHP_URL_HOST ) );

		if ( '' === $cand_host || $cand_host !== $home_host ) {
			// Never let the admin page act as an SSRF proxy for foreign hosts.
			return array(
				'url'    => $default,
				'notice' => 'host_mismatch',
			);
		}

		return array(
			'url'    => $candidate,
			'notice' => '',
		);
	}

	/**
	 * Fetch a URL of this site once (server-side, no JS execution).
	 *
	 * @param string $url URL to fetch.
	 * @return array { ok: bool, body: string, error_problem: string, error_reco: string }
	 */
	private static function fetch_html( $url ) {
		$response = wp_remote_get(
			$url,
			array(
				'timeout'             => 5,
				'redirection'         => 2,
				'limit_response_size' => 500000,
				'user-agent'          => 'Mac\'s Cookie Banner Privacy Check/' . MCB_VERSION,
			)
		);

		if ( is_wp_error( $response ) ) {
			return array(
				'ok'            => false,
				'body'          => '',
				'headers'       => array(),
				'error_problem' => __( 'Die URL konnte nicht geprüft werden.', 'macs-cookie-banner' ),
				'error_reco'    => __( 'Bitte prüfen Sie die URL oder starten Sie den Check später erneut.', 'macs-cookie-banner' ),
			);
		}

		$status_code = (int) wp_remote_retrieve_response_code( $response );
		$body        = (string) wp_remote_retrieve_body( $response );

		// v1.1.0 (ADR-44): response headers of the same request (e.g. Cloudflare).
		$headers = array();
		foreach ( array( 'server', 'cf-ray' ) as $header_name ) {
			$header_value = wp_remote_retrieve_header( $response, $header_name );
			if ( '' !== $header_value && array() !== $header_value ) {
				$headers[ $header_name ] = $header_value;
			}
		}

		if ( 400 <= $status_code || '' === $body ) {
			return array(
				'ok'            => false,
				'body'          => '',
				'headers'       => $headers,
				'error_problem' => __( 'Die URL lieferte keine prüfbare Ausgabe.', 'macs-cookie-banner' ),
				'error_reco'    => __( 'Bitte prüfen Sie die eingebundenen externen Dienste manuell.', 'macs-cookie-banner' ),
			);
		}

		return array(
			'ok'            => true,
			'body'          => $body,
			'headers'       => $headers,
			'error_problem' => '',
			'error_reco'    => '',
		);
	}

	/**
	 * Detect known external services in a small static pattern list.
	 *
	 * @param string $body Rendered homepage output.
	 * @return array
	 */
	private static function detect_services( $body ) {
		$body    = strtolower( $body );
		$results = array();
		$checks  = self::get_checks();

		foreach ( $checks as $check ) {
			foreach ( $check['patterns'] as $pattern ) {
				if ( false === strpos( $body, $pattern ) ) {
					continue;
				}

				$results[] = array(
					'status'         => $check['status'],
					'problem'        => $check['problem'],
					'recommendation' => $check['recommendation'],
				);
				break;
			}
		}

		if ( empty( $results ) ) {
			$results[] = array(
				'status'         => 'info',
				'problem'        => __( 'Keine der einfachen Privacy-Check-Muster gefunden.', 'macs-cookie-banner' ),
				'recommendation' => __( 'Prüfen Sie externe Dienste trotzdem manuell, besonders eingebettete Medien, Tracking und Fonts.', 'macs-cookie-banner' ),
			);
		}

		return $results;
	}

	/**
	 * Return passive checks.
	 *
	 * @return array
	 */
	private static function get_checks() {
		return array(
			array(
				'status'         => 'kritisch',
				'patterns'       => array(
					'fonts.googleapis.com',
					'fonts.gstatic.com',
				),
				'problem'        => __( 'Externe Google Fonts erkannt.', 'macs-cookie-banner' ),
				'recommendation' => __( 'Fonts lokal hosten oder ohne externe Google-Requests einbinden.', 'macs-cookie-banner' ),
			),
			array(
				'status'         => 'kritisch',
				'patterns'       => array(
					'google-analytics.com',
					'googletagmanager.com',
				),
				'problem'        => __( 'Google Analytics oder Google Tag Manager erkannt.', 'macs-cookie-banner' ),
				'recommendation' => __( 'Nur nach Zustimmung laden und korrekt einer Consent-Kategorie zuordnen.', 'macs-cookie-banner' ),
			),
			array(
				'status'         => 'kritisch',
				'patterns'       => array(
					'googleadservices.com',
					'googleads.g.doubleclick.net',
					'google_conversion_id',
				),
				'problem'        => __( 'Google Ads (Conversion Tracking / Remarketing) erkannt.', 'macs-cookie-banner' ),
				'recommendation' => __( 'Nur nach Zustimmung laden und der Kategorie Marketing zuordnen.', 'macs-cookie-banner' ),
			),
			array(
				'status'         => 'kritisch',
				'patterns'       => array(
					'facebook.net',
					'connect.facebook.net',
				),
				'problem'        => __( 'Facebook-Script oder Meta-Dienst erkannt.', 'macs-cookie-banner' ),
				'recommendation' => __( 'Nur nach Zustimmung laden und Marketing-Scripts bewusst blockieren.', 'macs-cookie-banner' ),
			),
			array(
				'status'         => 'kritisch',
				'patterns'       => array(
					'chimpstatic.com',
					'list-manage.com',
				),
				'problem'        => __( 'Mailchimp erkannt.', 'macs-cookie-banner' ),
				'recommendation' => __( 'Nur nach Zustimmung laden und der Kategorie Marketing zuordnen.', 'macs-cookie-banner' ),
			),
			array(
				'status'         => 'wichtig',
				'patterns'       => array(
					'youtube.com',
					'youtu.be',
				),
				'problem'        => __( 'YouTube-Inhalte oder YouTube-Links erkannt.', 'macs-cookie-banner' ),
				'recommendation' => __( 'Externe Medien erst nach Zustimmung laden oder datenschutzfreundliche Einbettung prüfen.', 'macs-cookie-banner' ),
			),
			array(
				'status'         => 'wichtig',
				'patterns'       => array(
					'vimeo.com',
				),
				'problem'        => __( 'Vimeo-Inhalte oder Vimeo-Links erkannt.', 'macs-cookie-banner' ),
				'recommendation' => __( 'Externe Medien erst nach Zustimmung laden oder datenschutzfreundliche Einbettung prüfen.', 'macs-cookie-banner' ),
			),
		);
	}

	/**
	 * Return translated status label.
	 *
	 * @param string $status Status key.
	 * @return string
	 */
	private static function get_status_label( $status ) {
		$labels = array(
			'kritisch' => __( 'Kritisch', 'macs-cookie-banner' ),
			'wichtig'  => __( 'Wichtig', 'macs-cookie-banner' ),
			'info'     => __( 'Info', 'macs-cookie-banner' ),
		);

		return isset( $labels[ $status ] ) ? $labels[ $status ] : $labels['info'];
	}

	/* --------------------------------------------------------------------- */
	/* Third-party surface scan (ab v0.3.1)                                    */
	/* --------------------------------------------------------------------- */

	/**
	 * Build the third-party surface report from fetched HTML.
	 *
	 * @param string $body Fetched HTML.
	 * @return array List of per-service rows.
	 */
	private static function detect_surface( $body ) {
		$scripts = self::classify_scripts( $body );
		$embeds  = self::classify_embeds( $body );
		$fonts   = self::detect_fonts( $body );
		$managed = self::registered_vendors();
		$rows    = array();

		foreach ( self::get_surface_services() as $svc ) {
			$key = $svc['key'];

			if ( 'font' === $svc['kind'] ) {
				$rows[] = array(
					'label'              => $svc['label'],
					'status'             => $fonts ? 'fonts_found' : 'nicht_gefunden',
					'gated'              => 0,
					'ungated'            => 0,
					'managed'            => false,
					'managed_applicable' => false,
					'recommendation'     => $fonts
						? __( 'Empfehlung: lokal hosten. Consent ersetzt kein Local Hosting.', 'macs-cookie-banner' )
						: __( 'Keine externen Google Fonts auf dieser URL gefunden.', 'macs-cookie-banner' ),
					'note'               => '',
				);
				continue;
			}

			$counts = ( 'embed' === $svc['kind'] )
				? ( isset( $embeds[ $key ] ) ? $embeds[ $key ] : array( 'gated' => 0, 'ungated' => 0 ) )
				: ( isset( $scripts[ $key ] ) ? $scripts[ $key ] : array( 'gated' => 0, 'ungated' => 0 ) );

			$found = ( $counts['gated'] + $counts['ungated'] ) > 0;

			$rows[] = array(
				'label'              => $svc['label'],
				'status'             => self::surface_status( $svc, $found, $counts ),
				'gated'              => (int) $counts['gated'],
				'ungated'            => (int) $counts['ungated'],
				'managed'            => in_array( $key, $managed, true ),
				'managed_applicable' => ( 'script' === $svc['kind'] ),
				'recommendation'     => $svc['recommend'],
				'note'               => $svc['note'],
			);
		}

		return $rows;
	}

	/**
	 * Determine the surface status for a service.
	 *
	 * @param array $svc    Service definition.
	 * @param bool  $found  Whether any instance was found.
	 * @param array $counts gated/ungated counts.
	 * @return string
	 */
	private static function surface_status( $svc, $found, $counts ) {
		if ( $found && ! empty( $svc['opaque'] ) ) {
			return 'nicht_pruefbar';
		}
		if ( $found ) {
			if ( 0 === (int) $counts['ungated'] ) {
				return 'verwaltet';
			}
			if ( 0 === (int) $counts['gated'] ) {
				return 'ungegatet';
			}
			return 'teilweise';
		}

		return empty( $svc['server_visible'] ) ? 'nicht_pruefbar' : 'nicht_gefunden';
	}

	/**
	 * Classify every <script> by vendor and gated/ungated state.
	 *
	 * @param string $body HTML.
	 * @return array vendor => { gated:int, ungated:int }
	 */
	private static function classify_scripts( $body ) {
		$counts = array();

		if ( preg_match_all( '#<script\b([^>]*)>(.*?)</script>#is', $body, $matches, PREG_SET_ORDER ) ) {
			foreach ( $matches as $block ) {
				$vendor = Macs_Cookie_Banner_Codes::match_vendor( $block[1] . ' ' . $block[2] );

				if ( '' === $vendor || 'custom' === $vendor ) {
					continue;
				}

				$gated = self::tag_is_gated( $block[1] );

				if ( ! isset( $counts[ $vendor ] ) ) {
					$counts[ $vendor ] = array(
						'gated'   => 0,
						'ungated' => 0,
					);
				}

				$counts[ $vendor ][ $gated ? 'gated' : 'ungated' ]++;
			}
		}

		return $counts;
	}

	/**
	 * Is a <script> opening tag gated by the LSCC script blockade?
	 *
	 * @param string $attrs Tag attributes.
	 * @return bool
	 */
	private static function tag_is_gated( $attrs ) {
		return ( false !== stripos( $attrs, 'text/plain' ) ) && ( false !== stripos( $attrs, 'data-cookie-category' ) );
	}

	/**
	 * Classify YouTube/Vimeo/Maps embeds: raw iframe = ungated, LSCC placeholder = gated.
	 *
	 * @param string $body HTML.
	 * @return array
	 */
	private static function classify_embeds( $body ) {
		$counts = array(
			'youtube' => array( 'gated' => 0, 'ungated' => 0 ),
			'vimeo'   => array( 'gated' => 0, 'ungated' => 0 ),
			'maps'    => array( 'gated' => 0, 'ungated' => 0 ),
		);

		if ( preg_match_all( '#<iframe\b[^>]*\bsrc=("|\')([^"\']*)\1#i', $body, $iframes, PREG_SET_ORDER ) ) {
			foreach ( $iframes as $iframe ) {
				$src = strtolower( $iframe[2] );

				if ( false !== strpos( $src, 'youtube' ) || false !== strpos( $src, 'youtu.be' ) ) {
					$counts['youtube']['ungated']++;
				} elseif ( false !== strpos( $src, 'vimeo' ) ) {
					$counts['vimeo']['ungated']++;
				} elseif ( false !== strpos( $src, 'google.com/maps' ) || false !== strpos( $src, 'maps.google' ) ) {
					$counts['maps']['ungated']++;
				}
			}
		}

		if ( preg_match_all( '#data-lscc-service=("|\')([^"\']*)\1#i', $body, $placeholders, PREG_SET_ORDER ) ) {
			foreach ( $placeholders as $placeholder ) {
				$service = strtolower( $placeholder[2] );

				if ( 'youtube' === $service ) {
					$counts['youtube']['gated']++;
				} elseif ( 'vimeo' === $service ) {
					$counts['vimeo']['gated']++;
				} elseif ( 'google-map' === $service ) {
					$counts['maps']['gated']++;
				}
			}
		}

		return $counts;
	}

	/**
	 * Detect external Google Fonts.
	 *
	 * @param string $body HTML.
	 * @return bool
	 */
	private static function detect_fonts( $body ) {
		$lc = strtolower( $body );

		return ( false !== strpos( $lc, 'fonts.googleapis.com' ) || false !== strpos( $lc, 'fonts.gstatic.com' ) );
	}

	/**
	 * Distinct vendor keys currently registered in the Consent-Code-Manager.
	 *
	 * @return array
	 */
	private static function registered_vendors() {
		if ( ! class_exists( 'Macs_Cookie_Banner_Codes' ) ) {
			return array();
		}

		$vendors = array();
		foreach ( Macs_Cookie_Banner_Codes::get_codes() as $entry ) {
			if ( ! empty( $entry['vendor'] ) && 'custom' !== $entry['vendor'] ) {
				$vendors[] = $entry['vendor'];
			}
		}

		return array_values( array_unique( $vendors ) );
	}

	/**
	 * Service catalogue for the surface scan.
	 *
	 * @return array
	 */
	private static function get_surface_services() {
		return array(
			array( 'key' => 'ga4', 'label' => 'Google Analytics 4', 'kind' => 'script', 'server_visible' => true, 'opaque' => false, 'note' => '', 'recommend' => __( 'Über den Consent-Code-Manager (Kategorie Statistik) laden.', 'macs-cookie-banner' ) ),
			array( 'key' => 'gtm', 'label' => 'Google Tag Manager', 'kind' => 'script', 'server_visible' => true, 'opaque' => true, 'note' => __( 'Container erkannt; die von GTM gefeuerten Tags sind serverseitig nicht prüfbar.', 'macs-cookie-banner' ), 'recommend' => __( 'Über den Consent-Code-Manager laden und in GTM gefeuerte Tags separat prüfen.', 'macs-cookie-banner' ) ),
			array( 'key' => 'google_ads', 'label' => 'Google Ads', 'kind' => 'script', 'server_visible' => true, 'opaque' => false, 'note' => __( 'Conversion Tracking / Remarketing (AW-…).', 'macs-cookie-banner' ), 'recommend' => __( 'Über den Consent-Code-Manager (Kategorie Marketing) laden.', 'macs-cookie-banner' ) ),
			array( 'key' => 'meta_pixel', 'label' => 'Meta / Facebook Pixel', 'kind' => 'script', 'server_visible' => true, 'opaque' => false, 'note' => '', 'recommend' => __( 'Über den Consent-Code-Manager (Kategorie Marketing) laden.', 'macs-cookie-banner' ) ),
			array( 'key' => 'mailchimp', 'label' => 'Mailchimp', 'kind' => 'script', 'server_visible' => true, 'opaque' => false, 'note' => '', 'recommend' => __( 'Über den Consent-Code-Manager (Kategorie Marketing) laden.', 'macs-cookie-banner' ) ),
			array( 'key' => 'facebook_embed', 'label' => 'Facebook (Social Embed)', 'kind' => 'script', 'server_visible' => true, 'opaque' => false, 'note' => __( 'XFBML/Plugins rendern clientseitig; rohe plugins/*.php-iframes erscheinen im Content Scan.', 'macs-cookie-banner' ), 'recommend' => __( '„Facebook-/Instagram-Social-Embeds blockieren" aktivieren oder [lscc_facebook] verwenden (Kategorie Externe Medien). Nicht mit dem Meta Pixel verwechseln.', 'macs-cookie-banner' ) ),
			array( 'key' => 'instagram_embed', 'label' => 'Instagram', 'kind' => 'script', 'server_visible' => true, 'opaque' => false, 'note' => '', 'recommend' => __( '„Facebook-/Instagram-Social-Embeds blockieren" aktivieren oder [lscc_instagram] verwenden (Kategorie Externe Medien).', 'macs-cookie-banner' ) ),
			array( 'key' => 'brevo', 'label' => 'Brevo (Sendinblue)', 'kind' => 'script', 'server_visible' => true, 'opaque' => false, 'note' => '', 'recommend' => __( 'Über den Consent-Code-Manager (Kategorie Marketing) laden.', 'macs-cookie-banner' ) ),
			array( 'key' => 'hotjar', 'label' => 'Hotjar', 'kind' => 'script', 'server_visible' => true, 'opaque' => false, 'note' => '', 'recommend' => __( 'Über den Consent-Code-Manager (Kategorie Statistik) laden.', 'macs-cookie-banner' ) ),
			array( 'key' => 'recaptcha', 'label' => 'Google reCAPTCHA', 'kind' => 'script', 'server_visible' => true, 'opaque' => false, 'note' => __( 'Sicherheits-/Formular-Funktion mit Datentransfer an Google — consent-pflichtig, aber Vor-Consent-Blockade kann Formulare beschädigen.', 'macs-cookie-banner' ), 'recommend' => __( 'Nicht hart vor Consent blockieren (Formular-Bruch). Formular-/Plugin-eigene Consent-Lösung bzw. v2-on-submit prüfen; spätere MCB-Option: Consent-on-Interaction.', 'macs-cookie-banner' ) ),
			array( 'key' => 'calendly', 'label' => 'Calendly', 'kind' => 'script', 'server_visible' => false, 'opaque' => false, 'note' => __( 'Wird teils erst nach Interaktion geladen.', 'macs-cookie-banner' ), 'recommend' => __( 'Über den Consent-Code-Manager (Kategorie Externe Medien) bzw. als gegatetes Embed lösen.', 'macs-cookie-banner' ) ),
			array( 'key' => 'youtube', 'label' => 'YouTube', 'kind' => 'embed', 'server_visible' => true, 'opaque' => false, 'note' => '', 'recommend' => __( '[lscc_youtube] verwenden oder Avada-/YOTU-Gating aktivieren.', 'macs-cookie-banner' ) ),
			array( 'key' => 'vimeo', 'label' => 'Vimeo', 'kind' => 'embed', 'server_visible' => true, 'opaque' => false, 'note' => '', 'recommend' => __( '[lscc_vimeo] verwenden.', 'macs-cookie-banner' ) ),
			array( 'key' => 'maps', 'label' => 'Google Maps', 'kind' => 'embed', 'server_visible' => true, 'opaque' => false, 'note' => __( 'Maps-JS-API lädt teils clientseitig.', 'macs-cookie-banner' ), 'recommend' => __( '[lscc_google_map] verwenden; Maps-JS separat prüfen.', 'macs-cookie-banner' ) ),
			array( 'key' => 'google_fonts', 'label' => __( 'Externe Google Fonts', 'macs-cookie-banner' ), 'kind' => 'font', 'server_visible' => true, 'opaque' => false, 'note' => '', 'recommend' => '' ),
		);
	}

	/**
	 * Translated surface status label.
	 *
	 * @param string $status Status key.
	 * @return string
	 */
	private static function get_surface_status_label( $status ) {
		$labels = array(
			'nicht_gefunden' => __( 'Nicht gefunden', 'macs-cookie-banner' ),
			'verwaltet'      => __( 'Verwaltet', 'macs-cookie-banner' ),
			'teilweise'      => __( 'Teilweise verwaltet', 'macs-cookie-banner' ),
			'ungegatet'      => __( 'Ungegatet', 'macs-cookie-banner' ),
			'nicht_pruefbar' => __( 'Nicht prüfbar', 'macs-cookie-banner' ),
			'fonts_found'    => __( 'Externe Google Fonts erkannt', 'macs-cookie-banner' ),
		);

		return isset( $labels[ $status ] ) ? $labels[ $status ] : $status;
	}

	/**
	 * Render the third-party surface table.
	 *
	 * @param array $surface Surface rows.
	 * @return void
	 */
	private static function render_surface_section( $surface ) {
		$yes = __( 'Ja', 'macs-cookie-banner' );
		$no  = __( 'Nein', 'macs-cookie-banner' );
		?>
		<table class="widefat striped">
			<thead>
				<tr>
					<th scope="col"><?php echo esc_html__( 'Dienst', 'macs-cookie-banner' ); ?></th>
					<th scope="col"><?php echo esc_html__( 'Status', 'macs-cookie-banner' ); ?></th>
					<th scope="col" style="text-align:right;"><?php echo esc_html__( 'Gegated', 'macs-cookie-banner' ); ?></th>
					<th scope="col" style="text-align:right;"><?php echo esc_html__( 'Ungegatet', 'macs-cookie-banner' ); ?></th>
					<th scope="col"><?php echo esc_html__( 'Im Consent-Code-Manager', 'macs-cookie-banner' ); ?></th>
					<th scope="col"><?php echo esc_html__( 'Empfehlung / Hinweis', 'macs-cookie-banner' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $surface as $row ) : ?>
					<tr>
						<td><?php echo esc_html( $row['label'] ); ?></td>
						<td><strong><?php echo esc_html( self::get_surface_status_label( $row['status'] ) ); ?></strong></td>
						<td style="text-align:right;"><?php echo esc_html( (string) (int) $row['gated'] ); ?></td>
						<td style="text-align:right;"><?php echo esc_html( (string) (int) $row['ungated'] ); ?></td>
						<td><?php echo $row['managed_applicable'] ? esc_html( $row['managed'] ? $yes : $no ) : '&mdash;'; ?></td>
						<td><?php echo esc_html( trim( $row['recommendation'] . ( '' !== $row['note'] ? ' ' . $row['note'] : '' ) ) ); ?></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		<p class="description"><?php echo esc_html__( 'Hinweis: Server-Sicht ohne JavaScript. „Verwaltet" = auf dieser URL als LSCC-geblocktes Script/Platzhalter erkannt. „Nicht prüfbar" = serverseitig nicht sicher bestimmbar (z. B. GTM-gefeuerte Tags, klick-/JS-geladene Widgets). Externe Google Fonts lassen sich nicht per Consent lösen — lokal hosten.', 'macs-cookie-banner' ); ?></p>
		<?php
	}

	/**
	 * Render the content scan section incl. trigger button.
	 *
	 * @param array|null $results Scan results or null if not run yet.
	 * @return void
	 */
	private static function render_content_scan_section( $results ) {
		$action_url = admin_url( 'admin.php?page=macs-cookie-banner-privacy-check' );
		?>
		<h2><?php echo esc_html__( 'Content Scan', 'macs-cookie-banner' ); ?></h2>
		<p>
			<?php echo esc_html__( 'Lokale Suche in veröffentlichten Beiträgen, Seiten und öffentlichen Custom Post Types (maximal 200 Inhalte pro Scan) nach bekannten externen Diensten. Kein Crawl, keine externen Requests, kein automatischer Scan.', 'macs-cookie-banner' ); ?>
		</p>
		<form method="post" action="<?php echo esc_url( $action_url ); ?>">
			<?php wp_nonce_field( 'mcb_content_scan', 'mcb_content_scan_nonce' ); ?>
			<?php submit_button( esc_html__( 'Content Scan starten', 'macs-cookie-banner' ), 'primary', 'mcb_run_content_scan', false ); ?>
		</form>
		<?php if ( null !== $results ) : ?>
			<?php self::render_content_scan_results( $results ); ?>
		<?php endif; ?>
		<?php
	}

	/**
	 * Render the content scan results table.
	 *
	 * @param array $results Scan results.
	 * @return void
	 */
	private static function render_content_scan_results( $results ) {
		$findings = isset( $results['findings'] ) ? $results['findings'] : array();
		$scanned  = isset( $results['scanned'] ) ? (int) $results['scanned'] : 0;
		?>
		<p>
			<strong>
				<?php
				printf(
					/* translators: 1: Number of scanned posts, 2: Number of findings. */
					esc_html__( 'Geprüft: %1$d Inhalte. Treffer: %2$d.', 'macs-cookie-banner' ),
					$scanned,
					count( $findings )
				);
				?>
			</strong>
		</p>
		<?php if ( empty( $findings ) ) : ?>
			<p><?php echo esc_html__( 'Keine bekannten externen Embeds in den geprüften Inhalten gefunden.', 'macs-cookie-banner' ); ?></p>
		<?php else : ?>
			<table class="widefat striped">
				<thead>
					<tr>
						<th scope="col"><?php echo esc_html__( 'Risiko', 'macs-cookie-banner' ); ?></th>
						<th scope="col"><?php echo esc_html__( 'Dienst', 'macs-cookie-banner' ); ?></th>
						<th scope="col"><?php echo esc_html__( 'Inhaltstyp', 'macs-cookie-banner' ); ?></th>
						<th scope="col"><?php echo esc_html__( 'Titel', 'macs-cookie-banner' ); ?></th>
						<th scope="col"><?php echo esc_html__( 'Domain', 'macs-cookie-banner' ); ?></th>
						<th scope="col"><?php echo esc_html__( 'Empfehlung', 'macs-cookie-banner' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $findings as $f ) : ?>
						<tr>
							<td><?php echo esc_html( self::get_status_label( $f['risk'] ) ); ?></td>
							<td><?php echo esc_html( $f['service'] ); ?></td>
							<td><?php echo esc_html( $f['post_type'] ); ?></td>
							<td>
								<?php if ( ! empty( $f['edit_url'] ) ) : ?>
									<a href="<?php echo esc_url( $f['edit_url'] ); ?>"><?php echo esc_html( $f['title'] ); ?></a>
								<?php else : ?>
									<?php echo esc_html( $f['title'] ); ?>
								<?php endif; ?>
							</td>
							<td><code><?php echo esc_html( $f['domain'] ); ?></code></td>
							<td><?php echo esc_html( $f['recommendation'] ); ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		<?php endif; ?>
		<?php
	}

	/**
	 * Run a local content scan against published posts, pages and public CPTs.
	 *
	 * Reads only local WordPress content. Performs no external requests.
	 *
	 * @return array
	 */
	private static function run_content_scan() {
		$query = new WP_Query(
			array(
				'post_type'              => self::get_scannable_post_types(),
				'post_status'            => 'publish',
				'posts_per_page'         => 200,
				'no_found_rows'          => true,
				'orderby'                => 'modified',
				'order'                  => 'DESC',
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
			)
		);

		$patterns = self::get_content_scan_patterns();
		$findings = array();

		$code_map_active = ! empty( Macs_Cookie_Banner::get_options()['avada_code_maps_block'] );

		foreach ( $query->posts as $post ) {
			$content    = (string) $post->post_content;
			$content_lc = strtolower( $content );
			$type_label = self::get_post_type_label( $post->post_type );

			foreach ( $patterns as $pattern ) {
				foreach ( $pattern['needles'] as $needle ) {
					if ( false !== strpos( $content_lc, $needle ) ) {
						$findings[] = array(
							'risk'           => $pattern['risk'],
							'service'        => $pattern['service'],
							'post_type'      => $type_label,
							'title'          => get_the_title( $post->ID ),
							'edit_url'       => get_edit_post_link( $post->ID, 'raw' ),
							'domain'         => $needle,
							'recommendation' => $pattern['recommendation'],
						);
						break;
					}
				}
			}

			// Avada Code Block with a raw Google Maps embed iframe: base64-decoded,
			// so the plain needle scan above cannot see it. Report it clearly and let
			// the recommendation reflect whether the gating option is active.
			if (
				class_exists( 'Macs_Cookie_Banner_Avada_Code_Compat' )
				&& Macs_Cookie_Banner_Avada_Code_Compat::content_has_code_block_map( $content )
			) {
				$findings[] = array(
					'risk'           => $code_map_active ? 'info' : 'kritisch',
					'service'        => __( 'Google Maps (Avada Code Block)', 'macs-cookie-banner' ),
					'post_type'      => $type_label,
					'title'          => get_the_title( $post->ID ),
					'edit_url'       => get_edit_post_link( $post->ID, 'raw' ),
					'domain'         => 'google.com/maps/embed',
					'recommendation' => $code_map_active
						? __( 'Wird durch die aktive Option „Google Maps in Avada Code Blocks blockieren" vor Consent geblockt (Platzhalter, Kategorie Externe Medien).', 'macs-cookie-banner' )
						: __( 'Rohes Google-Maps-iframe in einem Avada Code Block lädt vor Consent. Option „Google Maps in Avada Code Blocks blockieren" aktivieren oder [lscc_google_map] verwenden.', 'macs-cookie-banner' ),
				);
			}
		}

		return array(
			'scanned'  => count( $query->posts ),
			'findings' => $findings,
		);
	}

	/**
	 * Return the post types eligible for the local content scan.
	 *
	 * @return array
	 */
	private static function get_scannable_post_types() {
		$defaults    = array( 'post', 'page' );
		$public_cpts = get_post_types(
			array(
				'public'   => true,
				'_builtin' => false,
			),
			'names'
		);

		return array_values( array_unique( array_merge( $defaults, array_values( (array) $public_cpts ) ) ) );
	}

	/**
	 * Translate a post type slug into a human label for display.
	 *
	 * @param string $post_type Post type slug.
	 * @return string
	 */
	private static function get_post_type_label( $post_type ) {
		if ( 'post' === $post_type ) {
			return __( 'Beitrag', 'macs-cookie-banner' );
		}
		if ( 'page' === $post_type ) {
			return __( 'Seite', 'macs-cookie-banner' );
		}
		$obj = get_post_type_object( $post_type );
		if ( $obj && isset( $obj->labels->singular_name ) && '' !== $obj->labels->singular_name ) {
			return (string) $obj->labels->singular_name;
		}
		return $post_type;
	}

	/**
	 * Return the content scan patterns.
	 *
	 * @return array
	 */
	private static function get_content_scan_patterns() {
		return array(
			array(
				'service'        => __( 'YouTube', 'macs-cookie-banner' ),
				'risk'           => 'wichtig',
				'needles'        => array( 'youtube-nocookie.com', 'youtube.com', 'youtu.be' ),
				'recommendation' => __( 'Normales WordPress-YouTube-Embed gefunden. Für consent-sichere Einbettung [lscc_youtube id="VIDEO_ID"] verwenden.', 'macs-cookie-banner' ),
			),
			array(
				'service'        => __( 'Vimeo', 'macs-cookie-banner' ),
				'risk'           => 'wichtig',
				'needles'        => array( 'player.vimeo.com', 'vimeo.com' ),
				'recommendation' => __( '[lscc_vimeo id="VIDEO_ID"] verwenden.', 'macs-cookie-banner' ),
			),
			array(
				'service'        => __( 'Google Maps', 'macs-cookie-banner' ),
				'risk'           => 'wichtig',
				'needles'        => array( 'google.com/maps', 'maps.google.' ),
				'recommendation' => __( '[lscc_google_map url="..."] verwenden.', 'macs-cookie-banner' ),
			),
			array(
				'service'        => __( 'Google Fonts', 'macs-cookie-banner' ),
				'risk'           => 'kritisch',
				'needles'        => array( 'fonts.googleapis.com', 'fonts.gstatic.com' ),
				'recommendation' => __( 'Fonts lokal hosten oder im Theme/Builder deaktivieren.', 'macs-cookie-banner' ),
			),
			array(
				'service'        => __( 'Google Tag Manager', 'macs-cookie-banner' ),
				'risk'           => 'kritisch',
				'needles'        => array( 'googletagmanager.com' ),
				'recommendation' => __( 'Vor Consent blockieren oder über kontrollierte Script-Kategorie einbinden.', 'macs-cookie-banner' ),
			),
			array(
				'service'        => __( 'Google Analytics', 'macs-cookie-banner' ),
				'risk'           => 'kritisch',
				'needles'        => array( 'google-analytics.com' ),
				'recommendation' => __( 'Vor Consent blockieren oder über kontrollierte Script-Kategorie einbinden.', 'macs-cookie-banner' ),
			),
			array(
				'service'        => __( 'Facebook / Meta', 'macs-cookie-banner' ),
				'risk'           => 'kritisch',
				'needles'        => array( 'connect.facebook.net', 'facebook.net' ),
				'recommendation' => __( 'Vor Consent blockieren oder über kontrollierte Script-Kategorie einbinden.', 'macs-cookie-banner' ),
			),
			array(
				'service'        => __( 'Facebook (Social Embed)', 'macs-cookie-banner' ),
				'risk'           => 'wichtig',
				'needles'        => array( 'facebook.com/plugins/', 'fb-page', 'fb-post', 'fb-video', 'fbasyncinit' ),
				'recommendation' => __( 'Facebook-Plugin/SDK-Einbettung. „Facebook-/Instagram-Social-Embeds blockieren" aktivieren oder [lscc_facebook] verwenden.', 'macs-cookie-banner' ),
			),
			array(
				'service'        => __( 'Instagram (Embed)', 'macs-cookie-banner' ),
				'risk'           => 'wichtig',
				'needles'        => array( 'instagram.com/embed', 'instagram-media', 'platform.instagram.com' ),
				'recommendation' => __( 'Instagram-Embed. „Facebook-/Instagram-Social-Embeds blockieren" aktivieren oder [lscc_instagram] verwenden.', 'macs-cookie-banner' ),
			),
			array(
				'service'        => __( 'Social-Media-Feed-Plugin', 'macs-cookie-banner' ),
				'risk'           => 'info',
				'needles'        => array( 'custom-facebook-feed', 'instagram-feed', 'sb_instagram', 'spotlight-instagram', 'embedsocial', 'elfsight-app', 'apps.elfsight.com' ),
				'recommendation' => __( 'Nur Hinweis: Feed-Plugin erkannt (Smash Balloon / Spotlight / EmbedSocial / Elfsight). Wird von MCB NICHT automatisch blockiert — eigene Consent-Funktion des Plugins prüfen oder [lscc_facebook]/[lscc_instagram] verwenden.', 'macs-cookie-banner' ),
			),
			array(
				'service'        => __( 'Brevo (Sendinblue)', 'macs-cookie-banner' ),
				'risk'           => 'wichtig',
				'needles'        => array( 'sibforms.com', 'sib-form', 'sibwp_form', 'sibautomation.com', 'brevo.com', 'sendinblue' ),
				'recommendation' => __( 'Brevo/Sendinblue (Marketing) erkannt. Über den Consent-Code-Manager (Kategorie Marketing) bzw. nur nach Zustimmung laden.', 'macs-cookie-banner' ),
			),
			array(
				'service'        => __( 'Google reCAPTCHA', 'macs-cookie-banner' ),
				'risk'           => 'wichtig',
				'needles'        => array( 'google.com/recaptcha', 'gstatic.com/recaptcha', 'recaptcha/api.js', 'recaptcha/enterprise.js', 'grecaptcha' ),
				'recommendation' => __( 'reCAPTCHA erkannt. Achtung: hartes Blockieren vor Consent kann Formulare beschädigen (Absenden schlägt fehl). MCB blockiert reCAPTCHA NICHT automatisch — Formular-/Plugin-eigene Consent-Lösung prüfen; spätere Option: Consent-on-Interaction.', 'macs-cookie-banner' ),
			),
		);
	}
}
