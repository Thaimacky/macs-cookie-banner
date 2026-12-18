# MASTER_HANDBUCH.md

## Versionshistorie

- 2026-05-28 — Datei erstellt (initial in WordPad, gespeichert als RTF mit `.md`-Endung).
- 2026-05-28 — Format-Migration: RTF in echtes UTF-8 Markdown konvertiert. Inhalt unverändert; nur RTF-Steuerzeichen entfernt, Unicode-Umlaute hergestellt, typografische Anführungszeichen normalisiert.
- 2026-05-28 — Datei umbenannt von `CLAUDE_CONTINUITY_MASTER.md` zu `MASTER_HANDBUCH.md`. Inhalt vollständig erhalten. Referenzen in `PROJECT_BRIEF.md`, `DECISIONS.md` und `DEV_LOG.md` aktualisiert.
- 2026-06-03 — Additive Erweiterung: verbindliche Regel zum Ablageort von Test-ZIPs ergänzt (Sektion „Release-Artefakte / Ablageort für Test-ZIPs"). Inhalt sonst unverändert.
- 2026-06-03 — Additive Erweiterung: Sektion „Avada-Massenkompatibilität (Strategie)" ergänzt. Hält das Einsatzziel (≈40 Avada-Sites) und die empfohlene, No-Go-konforme Richtung fest. Reine Strategie-Dokumentation, keine Umsetzung.
- 2026-06-10 — Additive Erweiterung: Sektion „Dokumentationspflicht (Definition of Done)" ergänzt — Doku-Dateien müssen nach jeder Plugin-Änderung sofort aktualisiert werden. Inhalt sonst unverändert.
- 2026-06-11 — Additive Erweiterung: Sektion „PFLICHT: AKTION USER / PROMPT-BLÖCKE" ergänzt (jeder handlungsrelevante Bericht endet mit einem klar gekennzeichneten Block). Zusätzlich Sektion „Fremd-Plugin-Kompatibilität (YOTU, ab v0.2.2)" ergänzt. Inhalt sonst unverändert.
- 2026-06-11 — Regel-Check (v0.2.3, Consent-UI-Bugfix): Sektionen „PFLICHT: AKTION USER / PROMPT-BLÖCKE" und „Dokumentationspflicht (Definition of Done)" sind vorhanden und unverändert gültig; keine inhaltliche Handbuch-Änderung für diesen Bugfix nötig.
- 2026-06-11 — Regel-Check (v0.2.4, UX-Fix Schnellbuttons): aktiver Consent-Zustand an den Schnellbuttons (ADR-22), reine Darstellung; keine inhaltliche Handbuch-Änderung nötig. Versionshistorie hier ergänzt (Definition of Done).
- 2026-06-11 — v0.3.0: Consent-Code-Manager (Phase 1 der Produktiv-Roadmap, ADR-23) — zentrale, consent-gegatete Verwaltung von Tracking-Snippets (GA4/GTM/Pixel/Hotjar). Nutzt die bestehende Script-Blockade (kein neues Frontend-JS). Versioniertes Export/Import-Envelope, scannerfähiges Datenmodell. Versionshistorie ergänzt; keine Änderung an Philosophie/No-Gos.
- 2026-06-12 — v0.3.1: Scanner-Ausbau „Drittanbieter-Oberfläche" (Phase 2, ADR-24) — Gating-Status pro Dienst (5-Status-Modell inkl. „Nicht prüfbar"), Cross-Reference zum Consent-Code-Manager, eigene gleicher-Host-Test-URL, Google-Fonts-Sonderhinweis. Reine Lese-/Hinweisfunktion, ADR-4-konform; keine Maps/Vimeo-Umsetzung. Versionshistorie ergänzt; keine Änderung an Philosophie/No-Gos.
- 2026-06-16 — v0.3.3: GitHub-Auto-Updates via Plugin-Update-Checker (PUC v5.6), Updates aus Release-ZIP-Asset (`enableReleaseAssets`); `.gitignore`-Härtung (verankerte Dev-Ignores, damit gebündeltes PUC-`vendor/` tracked bleibt). Versionshistorie ergänzt; keine Änderung an Philosophie/No-Gos.
- 2026-06-21 — Additive Erweiterung: Sektion „PFLICHT: DEBUGGING / RUNTIME-PROOFS — KEINE ARBEITSVERLAGERUNG AUF DEN USER" ergänzt. Marcel ist Entscheider/Tester, nie Debug-Operator: keine FTP/SFTP/Server-/debug.log-/wp-config-/DB-/Quellcode-Suche, keine WP-CLI/mu-plugins. Runtime-Werte primär per Admin-Notice/UI sichtbar machen; Server-Logs nur als letztes Mittel. Antwortformat bei Problemen: Problem/Ursache/Fix/Nächster Schritt. Priorität HOCH, verbindlich. Inhalt sonst unverändert.
- 2026-06-16 — Prozess-Entscheidung ADR-26: „Validierung vor weiteren Features — 5-Site-Gate". Vor neuen Dienst-Features wird LSCC auf mind. 5 echten Websites produktiv analysiert (Phase A Live-Test → Phase B Aggregat-Matrix → Phase C nächste Entwicklung). Erhebungsinstrument `VALIDIERUNG.md` angelegt. Keine Code-/Philosophie-/No-Go-Änderung; reine Priorisierung.
- 2026-06-16 — Additive Erweiterung/Verschärfung: Sektion „PFLICHT: KOPIERMARKIERUNG FÜR BERICHTE" auf harte Pflichtregel angehoben — exakter Markertext (🚨 KOPIEREN AB/BIS HIER FÜR CHATGPT 🚨), Konsequenzen bei Fehlen (unvollständig/nicht abnahmefähig/nicht freigegeben/erneut erstellen) und expliziter Geltungsbereich (Analysen, Abschlussberichte, Patches, Releases, Inventuren, Roadmaps, ADR-Berichte, Debug-Reports, Validierungsberichte). Inhalt sonst unverändert.
- 2026-06-12 — v0.3.2: Avada-Google-Maps Consent-Gating (Phase 3A, Variante 3A-i, ADR-25) — `fusion_map` → LSCC-Platzhalter → Google-Maps-Embed nach Consent; Maps-JS-API SRC-basiert gegated; `[lscc_google_map address="…"]`. Opt-in, Default AUS. Reuse bestehender Muster (Render-Interception + Script-Gating), kein Avada-Reinit/Observer/DOM-Hijack. Avada-Privacy-Maps und LSCC-Maps nicht parallel (eine Consent-Schicht). Versionshistorie ergänzt; keine Änderung an Philosophie/No-Gos.
- 2026-06-20 — v0.5.4 / ADR-28: Locale-aware Banner-Anzeige bei Sprachwechsel — Banner erscheint in der neuen Sprache erneut, ohne Re-Consent (Consent/Cookie/`lscc_consent`/`MCB_CONSENT_VERSION` unverändert; Locale-Metadaten im separaten Key `mcb_consent_locale`). Zusätzlich: Reopen-/Cookie-Einstellungs-Button trägt in Modern/Premium sichtbar die Markenfarbe; temporärer X-Dismiss des Reopen-Buttons (session-only, kein Storage, ersetzt nicht die `hidden`-Option). Keine Consent-/Scanner-/CCM-/Updater-/Datenstruktur-Änderung.
- 2026-06-20 — Architektur-/UX-Richtlinie ADR-27: „Bestehende Einstellungen beibehalten" als Default bei darstellungsverändernden Features. Features, die Farben/Position/Layout/Presets beeinflussen könnten, ändern bei Update/Aktivierung nichts automatisch; Übernahme nur per ausdrücklicher Operator-Aktion (Opt-in), Post-Update-Hinweis mit sicherer Vorauswahl „Bestehende Einstellungen beibehalten (empfohlen)". Verbindlich für künftige UX-/Design-Features (Avada-Farbimport v0.5.1, Design-Presets geplant). Reine Richtlinie, keine Code-/No-Go-Änderung.
- 2026-06-21 — v0.5.9 / ADR-29: Avada/Fusion-Cache nach „Avada-Farben übernehmen" automatisch über Avadas eigene API leeren (`fusion_reset_all_caches()` → `Fusion_Cache::reset_all_caches()`). Root Cause der „Farbe kommt nicht an"-Meldung war ausschließlich der Fusion-Cache (DB/Resolver/Banner-Ausgabe korrekt), der das alte Inline-CSS `--lscc-primary:#e11d48` weiter auslieferte. Admin-Notice bei Erfolg, kein Ctrl+F5 mehr nötig. Keine eigene Cache-Lösung; keine Änderung an Resolver/Consent/Locale/Reopen/Presets/Frontend.
- 2026-08-06 — **v1.0.7 (Google Tracking Shield — kritischer Hotfix, ADR-40).** Schliesst die bewiesene Lücke, dass GA4/GTM/Google-Ads-Scripts unabhängig von der Einbindungsquelle (Avada, Google Site Kit, Rank Math, Theme-Header-Feld, Custom Code) vor Consent laden konnten, weil die bisherigen Gating-Module (`script_loader_tag`) nur `wp_enqueue_script()`-registrierte Assets sehen. Neues opt-in Modul `includes/google-tracking-shield.php`: Output-Buffer auf `template_redirect` (nur echte HTML-Frontend-Responses; kein Eingriff in Admin/REST/AJAX/Cron/Feeds/Robots/Trackbacks), zwei Ebenen — `WP_HTML_Tag_Processor` (WP-Core seit 6.2) für externe `<script src>`-Tags (primär), eng auf Tag-Grenzen begrenzte Erkennung für zugehörigen Inline-Bootstrap-Code (sekundär, nur bei vollständiger, eindeutiger Klassifikation, keine breite Wort-Blockade). Reaktivierung über die unveränderte `banner.js`-Mechanik. `match_vendor()` zusätzlich um Legacy Universal Analytics erweitert. **ADR-36-AUSNAHME (bewusst, einmalig, dokumentiert):** anders als jede sonstige Safe-by-Default-Option wird der Schutz bei bestehenden Installationen beim Update einmalig automatisch aktiviert (bewiesene aktive Compliance-Lücke rechtfertigt die Ausnahme von „Bestand nie ungefragt ändern"); danach nie wieder überschrieben, administrativer Not-Aus vorhanden (Checkbox + `MCB_DISABLE_GOOGLE_SHIELD`). Bestehende Compat-Module unverändert. Kein Teil der vollständigen „Universal Tracking Protection"-Architektur (separate Studie, nicht umgesetzt).
- 2026-06-23 — **v1.0.5 (Brevo-Erkennung + reCAPTCHA-Feinschliff, ADR-38).** Brevo (Sendinblue) als Vendor `brevo` erkannt/benannt, Default-Kategorie marketing, im Privacy-Check sichtbar (Surface + Content Scan). Google reCAPTCHA: Erkennung erweitert (`gstatic.com/recaptcha`, `recaptcha/api.js`, `recaptcha/enterprise.js`), Empfehlungstext geschärft. **Bewusst kein aktives reCAPTCHA-Gating** (hartes Vor-Consent-Blockieren bricht Formulare über CF7/WPForms/Fluent/Gravity/Elementor/Avada) — nur Erkennung/Beratung; aktives „Consent-on-Interaction"-Gating als spätere Roadmap (ADR-38). Reine additive Detektion: kein Modul/Hook/Option, keine Formular-Manipulation, keine neue Consent-Kategorie. `MCB_CONSENT_VERSION` unverändert.
- 2026-06-23 — **v1.0.4 (Meta Social Embeds: Facebook/Instagram, ADR-37).** Facebook-/Instagram-Social-Embeds in die `external_media`-Architektur integriert: neue Vendoren `facebook_embed`/`instagram_embed` (geprüft **vor** `meta_pixel` → strikte Trennung Social↔Pixel; `fbevents.js`/`fbq` bleiben `meta_pixel`/marketing). SDK-Gating-Modul `includes/meta-social-compat.php` (SRC-basiert: `sdk.js`/`embed.js`/`embeds.js` → `external_media`, **nie** `fbevents.js`), Reaktivierung über bestehende `banner.js`-Mechanik. Kontrollierte Shortcodes `[lscc_facebook]`/`[lscc_instagram]`. Privacy Check meldet FB/IG + Feed-Plugins (Smash Balloon/Spotlight/EmbedSocial/Elfsight) **report-only**. Safe-by-Default (ADR-36): `meta_social_block` recommended EIN (Neuinstallation), Bestand unverändert, Restore übernimmt es. **Kein** iframe-Rewrite, **kein** Feed-Plugin-Gating, keine neue Consent-Kategorie. `MCB_CONSENT_VERSION` unverändert.
- 2026-06-23 — **v1.0.3 (Safe by Default + Restore-Button + Maps-Geometrie, ADR-36).** Produktprinzip „Neuinstallation = maximal sicher, Bestand = nie ungefragt". Fresh-Install-Seeding (`on_activate` → `add_option` mit `get_recommended_defaults()`, nur wenn Options-Eintrag fehlt) + Entkopplung von Fresh-Default und Read-Time-Fallback (`get_baseline_fallback()` für fehlende Keys ⇒ Updates aktivieren neue Schutzoptionen nie still). Empfohlener Neuinstall-Default u. a. `avada_code_maps_block=true`. Zentraler Button „Empfohlene Datenschutzeinstellungen wiederherstellen" (oben, opt-in, Nonce, `confirm()`) setzt nur die 5 Datenschutz-/Blockier-Keys; Texte/Farben/URLs/Snippets/Avada-Sync bleiben unverändert. `avada_maps_block`/`yotu_consent_gating` bewusst nicht im Safe-Set. Zusätzlich: Maps-Code-Block-Fix erhält Original-Geometrie (`width`/`height`/`title` → Inline-Style auf `.lscc-media`; ohne Dimensionen 16:9 unverändert; kein banner.js-Eingriff). `MCB_CONSENT_VERSION` unverändert.
- 2026-06-23 — **v1.0.2 (Raw-Maps-iframe im Avada Code Block, ADR-35).** Schliesst die bewiesene Consent-Lücke: ein rohes `<iframe …maps/embed…>` in einem Avada Code Block (`fusion_code`) lud consent-unabhängig (auch nach Widerruf), weil es keine MCB-Marker trägt. Neues opt-in-Modul `includes/avada-code-compat.php` (Default AUS) fängt `fusion_code` via `pre_do_shortcode_tag` ab und ersetzt **nur** den reinen Google-Maps-Embed-Fall durch den bestehenden `render_google_map()`-Platzhalter (`external_media`); alle anderen Inhalte bleiben unangetastet (Passthrough, kein Inhaltsverlust). Reuse der vorhandenen Komponente + Widerruf-Pipeline; Privacy-Check-Content-Scan meldet den Fall base64-aware. **Nicht** angefasst: `banner.js`, Consent/Widerruf, Vendor-Erkennung, Color Sync, `fusion_map`. Keine generische iframe-Blockade, keine DB-Migration, `MCB_CONSENT_VERSION` unverändert. Bekannte Grenze: gemischte Code Blocks (Karte + weiterer Inhalt) bleiben bewusst ungegated → `[lscc_google_map]` nutzen.
- 2026-06-22 — **v1.0.1 (Vendor-Abdeckung).** Additiv auf eingefrorenem 1.0.0 RC2: Google Ads (Conversion Tracking / Remarketing) und Mailchimp werden erkannt, klassifiziert und im Privacy-Check ausgegeben. Google-Ads-Prüfung läuft **vor** GA4 (Ads nutzt ebenfalls `gtag()` → bisher GA4-Fehlklassifikation); reines GA4 (`G-…`) bleibt GA4. Default-Kategorie nicht mehr pauschal `statistics`: GA4/GTM→statistics, Meta Pixel/Google Ads/Mailchimp→marketing, als Auto-Vorschlag **nur** für neu erkannte Vendoren (bestehende Snippets unverändert). Nicht angefasst: Consent Mode v2, Governance, GTM-Granularität, LinkedIn/TikTok/Clarity/HubSpot/Brevo, YouTube/Maps-oEmbed, Banner, Consent-Logik, Avada, Scanner-Architektur. Keine Migration, `MCB_CONSENT_VERSION` unverändert.
- 2026-06-22 — **v1.0.0 (erste offizielle Stable-Freigabe / Release-Kandidat).** Nach abgeschlossener Compliance-/Governance-/Freigabe-Bewertung umgesetzt: Routing-Hinweis im Consent-Code-Manager (Tracking über CCM, YouTube/Maps über MCB-Komponenten/Shortcodes/Avada) und Disclaimer im Privacy-Check („Risiko-Indikator, kein Compliance-Beweis"). Reine Hinweistexte, keine neue Logik/Architektur. Version 0.5.13 → 1.0.0. Bekannte dokumentierte Grenze: rohe iframes/oEmbed/Avada-Vimeo/Background/fusion_code nicht auto-geblockt. Offen als QA: Avada-Auto-Sync-Live-Bestätigung + Pilot-Livegang.
- 2026-06-22 — v0.5.13 / ADR-33: **Auto-Sync-Entscheidung bei Aktivierung/Update erzwungen.** Fix des UX-Bugs aus 0.5.12 (passive Notice erschien nach Update nicht). Echte Trigger: `register_activation_hook` (`on_activate()`) + Versions-Stamp `mcb_seen_version` (Upgrade-Erkennung in `maybe_force_avada_decision()`, `admin_init`). Bei `mcb_avada_decision_pending` + nicht entschieden + Avada: einmaliger Redirect auf die Einstellungsseite + nicht schließbarer Prompt bis zur Entscheidung; danach dauerhaft gespeichert, nie wieder. Keine Falle (Deaktivieren bleibt möglich). Checkbox + „Jetzt synchronisieren" unverändert; Consent/Locale/Scanner/CCM/Updater/Presets/Importlogik unberührt.
- 2026-06-21 — v0.5.12 / ADR-32: **Avada Auto-Sync (opt-in).** Der Betreiber entscheidet per Erstabfrage (Admin-Notice „Avada erkannt … automatisch synchronisieren?") und per Checkbox im Bereich „Avada-Integration", ob das Banner dauerhaft der Avada Primary Color folgt. EIN: Abgleich bei jedem Admin-Load (`admin_init`) inkl. Cache-Reset. AUS: keine automatische Änderung. Harte Regel: Updates überschreiben **nie ungefragt** manuelle Bannerfarben; automatische Übernahme nur bei aktivem Auto-Sync. Eigene Optionen `mcb_avada_autosync`/`mcb_avada_sync_decided`; bestehende Importfunktion + „Jetzt synchronisieren"-Button unverändert. Consent/Locale/Scanner/CCM/Updater/Presets unberührt.
- 2026-06-21 — v0.5.11 / ADR-31: Der sichtbare Reopen-/Settings-Button folgt der importierten **Primary Color in allen Presets**. Root Cause (CSS): im Default-Preset *Classic* füllte `.lscc-reopen` mit `var(--lscc-bg)` und `.lscc-settings-button` mit `var(--lscc-secondary)` — nur Modern/Premium nutzten `var(--lscc-primary)`; der Import schreibt aber `primary_button_color`, daher im Default unsichtbar. Fix: Basisregeln in `banner.css` auf `var(--lscc-primary)`/`var(--lscc-primary-text)`. Temporäre Runtime-Proofs 0.5.10-debug2/-debug3 wieder entfernt. Rein Darstellung; Consent/Locale/Scanner/CCM/Updater/Avada-Import/Cache-Reset unberührt.
- 2026-06-21 — v0.5.10 / ADR-30: Avada-Farbimport bindet **ausschließlich** an die aktuell aktive **Primary Color**. Bewiesener Root Cause: die bisherige Brand-Key-Prioritätskette (`primary_color → accent_color → link_color → button_gradient_top_color`) mit positionsbasiertem Palette-Matching übernahm nach Wechsel der Primary Color auf direktes `#2ecc4e` weiterhin den alten `var(--awb-color5)`-Wert `#1e4884` (5. Palette-Eintrag) aus den Sekundärschlüsseln. Neu: `resolve_primary(read_raw('primary_color'))`, kein accent/link/gradient, kein Palette-/`awb-colorN`-Matching; Client-Fallback nur für `primary_color`. Temporäre `0.5.9-debug`-Notice entfernt. Keine Änderung an Consent/Locale/Reopen/Presets/Frontend/Cache-Reset/Speicherung/Scanner/CCM/Updater.

- 2026-06-28 — Additive Erweiterung (Workflow-Regeln, keine Plugin-Änderung): Sektion „PFLICHT: KOPIERMARKIERUNG FÜR PROMPTS (für Claude Code)" ergänzt (zum Kopieren bestimmte Prompts immer mit `🚨🚨🚨 KOPIEREN AB HIER FÜR CLAUDE CODE 🚨🚨🚨` / `🚨🚨🚨 HIER ENDET DER PROMPT 🚨🚨🚨` umschließen). Sektion „PFLICHT: GIT-REMOTE NIEMALS HARTCODIEREN" ergänzt (vor jedem Push/Pull/Tag erst `git remote -v`, nie `origin`/`macs` annehmen). Sektion „PFLICHT: RELEASE-VERIFIKATION (verbindlicher Workflow)" ergänzt (Release erst abgeschlossen, wenn öffentlich veröffentlicht + genau ein Produktions-ZIP-Asset + API liefert es als `latest`; Tag ≠ Release; Draft = für PUC nicht existent; Pflichtprüfung vor jeder Rollout-Freigabe). Sektion „PFLICHT: ZWEIPHASIGER RELEASE-WORKFLOW" ergänzt (Phase 1 = Implementierung→Commit→Push→Produktions-ZIP zum Test, **kein** Tag/Release/Asset; endet mit „Produktions-ZIP bereit zum Test"; Phase 2 = Tag/Release/Asset/Verifikation **erst nach ausdrücklicher User-Freigabe**; Test-ZIP muss byte-identisch mit Release-ZIP sein, sonst Phase 1 neu). Sektion „PFLICHT: VOLLROLLOUT ERST NACH ERFOLGREICHEM UPDATE-TEST" ergänzt (nach Veröffentlichung immer zuerst Auto-Update-Test auf Testseite: Update gefunden, fehlerfrei, Plugin aktiv, Einstellungen erhalten, keine PHP-/JS-Fehler; „bereit für 40 Websites" niemals vor bestandenem Update-Test). Sektion „PFLICHT: KOPIERMARKIERUNG FÜR PROMPTS" verschärft (höchste Priorität; Auslöser-Begriffe „Prompt"/„für Claude/Codex/ChatGPT"; verboten: keine Marker, Markdown-Codeblock statt Marker, „Hier ist der Prompt"/„Prompt:", Mischformen, Erklärung innerhalb der Marker). Sektion „PFLICHT: DOKU-ÄNDERUNGEN STANDARDMÄSSIG ABSCHLIESSEN" ergänzt (reine Doku-Änderungen = regulärer Auftrag: Validierung→Commit→`git remote -v`→Push; „nicht committet, da nicht angefragt" unzulässig; Ausnahme nur bei ausdrücklichem „nicht committen"/„nicht pushen"). Sektion „PFLICHT: KOPIERMARKIERUNG FÜR BERICHTE" verschärft (gilt für Abschluss-/Release-/Analyse-/Root-Cause-/Rollout-/Übergabe-/Status-/Dokumentationsberichte; neues End-Format `🚨🚨🚨 HIER ENDET DER BERICHT 🚨🚨🚨`; nur Bericht innerhalb der Marker; Verstoß = Workflowfehler). Inhalt sonst unverändert.
- 2026-09-16 — Additive Erweiterung (Entwicklungsinfrastruktur, keine Plugin-Aenderung): Sektion „PFLICHT: MULTI-PC-ENTWICKLUNG (DESKTOP <-> LAPTOP)" ergaenzt (GitHub ist einzige Uebertragungsstrecke; keine manuelle Kopie von Code/Regeln/Doku/Werkzeugen; kanonisches Repo ist `macs-cookie-banner.git`, `light-swiss-cookie-consent.git` ist veralteter Altstand; Wechsel erst freigegeben bei sauberem Arbeitsbaum und ahead/behind 0/0). Sektion „PFLICHT: BUILD-AUSGABE `_BUILD_OUTPUT\`" ergaenzt (ZIPs ausschliesslich via `tools/build-zip.ps1`; Ausgabeordner immer `_BUILD_OUTPUT\` relativ zum Repository, gitignored; Test-ZIPs immer mit Version im Dateinamen; keine festen Laufwerkspfade `G:`/`D:`/`F:` in Skripten oder Anleitungen) — **ersetzt fuer Neubauten die Ablageregel der Sektion „Release-Artefakte / Ablageort fuer Test-ZIPs" (2026-06-03) auf ausdrueckliche Anweisung des Auftraggebers**; die historische Sektion bleibt zur Nachvollziehbarkeit unveraendert bestehen. Neue versionierte Dateien: `CLAUDE.md` (dauerhafte Claude-Projektregeln, vormals nur lokales Desktop-Memory), `MULTI_PC_SETUP.md`, `tools/build-zip.ps1`, `INVENTUR_VORLAGE.md`. Inhalt sonst unveraendert.
- 2026-11-09 — **v1.0.8 (WP-Rocket-Delay-JS-Fix + PixelYourSite-Gating, ADR-41).** Bewiesene Lücke: WP Rocket „Delay JS" liest das erste `type=` eines Tags ohne Wortgrenze und reaktivierte dadurch vom Shield gegatete Google-Tags (`data-cookie-type="text/javascript"` stand wegen der alphabetischen Attribut-Serialisierung von `WP_HTML_Tag_Processor` vor `type="text/plain"`) — GA lud bei erster Interaktion ohne Consent. Fix an der Quelle (Shield setzt `data-cookie-type` nur noch bei Nicht-Standardtyp) + neues, immer aktives `includes/wp-rocket-compat.php` (`rocket_delay_js_exclusions` += `data-cookie-category`). Neues opt-in-Modul `includes/pixelyoursite-compat.php` (`pys_consent_gating`, Safe-by-Default ADR-36, keine Zwangsmigration): Handle `pys` → marketing über `transform_snippet()`, pbid-Prefetch/noscript entfernt, `pys_check_consent_by_gdpr` verschärft nur in nicht cachebaren Requests. **Regel bestätigt:** Interaktionsschritt (Maus/Scroll ohne Banner-Klick) ist Pflichtbestandteil jedes Consent-Runtime-Tests (`TESTPLAN_CONSENT_RUNTIME.md`). Shield-Vendor-Liste unverändert; ADR-40 bleibt kein Präzedenzfall. `MCB_CONSENT_VERSION` unverändert.
- 2026-11-09 — **v1.0.8 Fortsetzung (ADR-42), Entscheidung Marcel.** Mailchimp Site Tracking wird im Shield über **eine** enge Nadel (`chimpstatic.com/mcjs-connected`, Marketing) quellenunabhängig gegated — zweite, ausdrücklich freigegebene Ausnahme von Architekturregel 1 (kein Präzedenzfall, siehe `CLAUDE.md`). Widerruf wirkt sofort: laufende Tracker stoppen (`ga-disable-<ID>`, `gtag consent update`, `fbq consent revoke`), Cookies der vom Plugin gegateten Dienste per fester kleiner Liste löschen, Reload. `#cookie-settings`-Links/-Hash öffnen die Einstellungen (ersetzt seitenspezifische Brücken alter Banner).
- 2026-11-09 — **v1.0.9 (ADR-43), Entscheidungen Marcel.** Meta-Pixel-Ladecode (`connect.facebook.net` + `fbevents.js`) wird im Shield quellenunabhängig gegated, `<noscript>`-Pixelbilder entfernt (dritte Ausnahme von Regel 1). PixelYourSite-Schalter wird beim Update einmalig eingeschaltet (zweite ADR-36-Ausnahme, Mechanik wie ADR-40). Neues `includes/cache-purge.php` leert nach Update/Einstellungsänderung den Seiten-Cache inkl. WP-Rocket-Minify. **Learning:** Ein Fix gilt erst als ausgeliefert, wenn HTML **und** minifizierte Assets neu erzeugt sind — `rocket_clean_domain()` allein reicht nicht; im Live-Test immer die ausgelieferte (minifizierte) `banner.js` prüfen. `banner.js` bleibt bewusst im Delay JS / Rocket Loader (jQuery-Reihenfolge).
- 2026-11-10 — **v1.1.0 (ADR-44), Entscheidungen Marcel.** Neues Modul `includes/infra-services.php`: Infrastruktur-Dienste ohne Einwilligung (Optimole, Cloudflare, WP Rocket; erweiterbares Register) werden erkannt (aktive Plugins + HTML/Header der ohnehin geprüften Privacy-Check-Seite, kein neuer Request), in der Liste „Offenlegung" geführt und **erst nach Bestätigung** im Frontend ausgegeben (Shortcode `[lscc_privacy_services]`, Bannerzeile). Regel 3 bleibt gültig. Texte DE/EN/FR als Vorlagen mit Pflichthinweis auf rechtliche Prüfung; Anbieterangaben nur aus offiziellen Quellen, im Code belegt. Diese Dienste werden nie blockiert.
- 2026-11-10 — **v1.1.1 (ADR-45), Sicherheitskorrektur Build.** Das Plugin-ZIP enthält nur noch Laufzeit-Dateien: Positivliste + harte Inhaltsprüfung in `tools/build-zip.ps1`, `export-ignore` in `.gitattributes`, Pflichtschritt «ZIP-Inhalt gegen Positivliste prüfen» in der RELEASE_CHECKLIST, Regel in CLAUDE.md Abschnitt 5. Keine Änderung an Plugin-Funktionen.
- 2026-11-14 — **v1.2.0 (ADR-46).** Reopen-Button wird beim Scrollen zum runden Cookie-Icon (Schwelle 100 px / spätestens erster Bildschirm / optional nach Element), Übergang 200 ms ohne Animation bei reduzierter Bewegung, `aria-label` immer gesetzt, Ausklappen bei Maus/Tastaturfokus, öffentliche CSS-Variablen `--mcb-reopen-*`, RUCSS-Safelist für WP Rocket. **ADR-27 angewendet:** Bestand aus (Hinweis auf der Einstellungsseite), Neuinstallation an. Funktion aus = pixelgleich zu 1.1.1. Consent-Logik unverändert.
- 2026-11-14 — **v1.2.1 (ADR-47).** Floating-Button mit drei Varianten («Nur Cookie-Symbol» = Standard für Neuinstallationen, «Immer vollständig», «Beim Verlassen des Hero-Bereichs verkleinern» mit Selektor → automatischer Erkennung → Scrollweite). **Migration beim Lesen ohne Datenbank-Schreibzugriff:** 1.1.x/1.2.0 ohne Verkleinerung → «Immer vollständig» (pixelgleich), 1.2.0 mit Verkleinerung → Hero-Variante mit 1.2.0-Verhalten. **Learning:** Avada `fusion-builder-row-1` kann die Header-Zeile sein; Hero = erster Container in `#main .post-content`.
- 2026-11-14 — **Versionsnummer korrigiert (Entscheidung Marcel):** Die Arbeitsnummer v1.2.1 (ADR-47) wird als **v1.3.0** veröffentlicht, weil eine neue Einstellung nach VERSIONING.md eine MINOR-Version ist. 1.2.1 wurde nie getaggt oder veröffentlicht. **Regel bestätigt:** Versionsnummer vor Phase 1 gegen VERSIONING.md prüfen, auch wenn der Auftrag eine Nummer nennt; Abweichung als Rückfrage melden.
- 2026-11-17 — **v1.4.0 (ADR-48), Entscheid Marcel.** Schwebende Bedienelemente (Cookie-Button + konfigurierbare weitere, Standard Avada `#toTop`) ruhen am Seitenende nach 5 s ohne Aktivität und kommen bei jeder Aktivität sofort zurück; kein Ausweichen. **Einmalige, ausdrückliche Ausnahme von ADR-27:** Standard an auch im Bestand (Read-Time-Fallback, kein DB-Schreibzugriff, Checkbox = Not-Aus). Release 1.4.0 enthält das nie separat veröffentlichte 1.3.0. **Learning:** Auch `scrollY`/`innerHeight` erzwingen eine Neuberechnung, wenn der Stil zuvor verändert wurde — im Scroll-Pfad am besten gar nichts lesen (Timer-Modell); im Performance-Trace prüfen.
- 2026-11-29 — **v1.5.0 (ADR-49), Entscheide Marcel.** Cookie-Symbol als Standard und **einmalige Migration im Bestand** (Ausnahme von ADR-27; gespeicherte Wahl ab 1.3.0 bleibt), Google Consent Mode v2 im `<head>` (nicht verzögerbar), Kategorie für GTM/Google-Tag (Statistik | Marketing | beides), anonyme Tageszählung der Entscheide (WP-CLI), RUCSS-Safelist mit ganzer `banner.css` und einmaligem Used-CSS-Neuberechnen. **Rechtlich geprüft:** Ruhen am Seitenende ist zulässig, wenn der Widerruf jederzeit einfach bleibt (EDÖB-Leitfaden Ziff. 3.12.7, Art. 7 Abs. 3 DSGVO) — Fusszeilen-Link «Cookie-Einstellungen» wird im Datenschutz-Check geprüft.
- 2026-12-19 — **v1.6.0 (ADR-50), Entscheide Marcel 2026-12-18/19.** Standard für alle Websites: Knopf «Cookie-Einstellungen» beim Laden voll, nach 100 px Keks-Symbol (44 px), ganz oben wieder voll; Hero-Erkennung standardmässig aus (Avada `#toTop` ab 200 px). **Einmalige Umstellung `full` → `hero` im Bestand, auch bei ausdrücklich gespeichertem «full»** (Ausnahme von ADR-27, Stempel `mcb_reopen_hero_migrated`); ersetzt die nie veröffentlichte Symbol-Umstellung aus 1.5.0, 1.6.0 enthält sonst ganz 1.5.0. **Learnings:** Layout-Verschiebung wird an der Startecke einer Box gemessen; ein rechts verankerter Knopf, der seine Breite ändert, braucht `direction: rtl`, gleiche Höhe und ein absolut verankertes Symbol, sonst CLS. Pro Knoten messen (`sources[].node`), nicht nur die Summe. Ein Banner ist kein LCP-Kandidat, wenn es ab Deckkraft exakt 0 per CSS-Animation eingeblendet wird (10 ms genügen); Inline-Umschalten, `::before` oder Start bei 0,01 helfen nicht. TranslatePress übersetzt `aria-label`, keine eigenen Datenattribute. Testskripte liegen versioniert in `tests/`, die Testumgebung dauerhaft ausserhalb von Temp.
- 2026-12-19 — **v1.6.0 veröffentlicht, v1.6.1 (Korrektur).** Release 1.6.0 nach Freigabe Marcel (über WEBSITE OPS weitergeleitet, hier direkt bestätigt), Asset-Hash laut API = freigegebener Hash, Update-Test 1.4.0 → 1.6.0 bestanden. Der Update-Test mit Position unten links fand CLS bis 0,0004 durch das «×» am Knopf → 1.6.1 blendet es während der Verwandlung aus. **Learning:** Layout- und Überlappungsprüfungen auf jeder Position laufen lassen, nicht nur auf der Standardposition; der Update-Test mit abweichenden Einstellungen findet, was der Standardtest nicht sieht.

## Verbindliche Learnings & Arbeitsregeln (Stand v0.5.13, 2026-06-22)

Konsolidierter, verbindlicher Stand aus der Avada-/Auto-Sync-/Debugging-Phase. Details in den jeweiligen ADRs (DECISIONS.md).

### A) Avada Primary Color ist die einzige Farbquelle (ADR-30)
- Das Banner folgt **ausschließlich** der aktuell aktiven Avada `primary_color`.
- **Keine** Ableitung über `accent_color`, `link_color`, `button_gradient_top_color`.
- **Kein** Palette-Matching, **keine** positionsbasierte `color1/color5/colorN`-Logik, **keine** Heuristik, **keine** Fallback-Farbkette.

### B) Sichtbarer Button nutzt die Primary Color (ADR-31)
- Der sichtbare Reopen-/Cookie-Einstellungen-Button verwendet in **allen** Presets die importierte Primary Color.
- Classic fällt **nicht** mehr auf `background_color`/`secondary_button_color` zurück; Modern/Premium bleiben optisch erweitert, aber primary-color-basiert.
- Wenn Backend-Wert korrekt, Frontend aber falsch: Prüfreihenfolge **Quelle → Speicherung → get_options → Render → sichtbares Element → Cache**.

### C) Avada Auto-Sync (ADR-32)
- Opt-in, Default **AUS**. Bestehende Kundenfarben werden **nie ungefragt** überschrieben.
- Bei aktivem Auto-Sync darf automatisch aktualisiert werden; im manuellen Modus niemals.
- Entscheidung bleibt gespeichert, ist später jederzeit änderbar; „Jetzt synchronisieren" bleibt dauerhaft verfügbar.

### D) Aktivierungs-/Update-UX (ADR-33)
- Zwingende Betreiberentscheidungen dürfen **nicht** nur über passive `admin_notices` laufen.
- Aktivierung **und** Update müssen die Entscheidung zuverlässig auslösen; Update-Flow, ZIP-Upload und direkter Datei-Replace sind zu berücksichtigen.
- Passive Hinweise gelten **nicht** als ausreichende UX.

### E) Avada/Fusion Cache (ADR-29)
- Nach erfolgreichem Import/Auto-Sync wird der Avada/Fusion-Cache über die **vorhandene** Avada/Fusion-API defensiv geleert. **Keine** eigene Cache-Lösung.
- Kein Cache-Reset verfügbar → **kein Fatal**, nur Degradation/Hinweis.
- DB-Wert, Render-Wert und sichtbarer Frontend-Wert sind **getrennte Ebenen**.

### F) Marcel ist Entscheider/Tester, NICHT Debug-Operator (verbindlich)
Marcel macht **keine**: FTP-/SFTP-Analysen, debug.log-Auswertungen, wp-config-Änderungen, WP-CLI-Aufrufe, DB-Abfragen, PHP-Codeinspektionen, Server-Diagnosen, manuelle Code-Suchen, manuelle Prompt-Zusammenstellungen.
Runtime-Proofs werden bevorzugt über **Admin-Notice / Debug-Panel / UI-Ausgabe / sichtbaren Diagnoseblock** bereitgestellt. Debugging wird **nicht** auf Marcel ausgelagert.

### G) Antwort- und Lieferformat (verbindlich)
- Standardformat für Antworten: **Problem · Ursache · Fix · Nächster Schritt**. Keine langen Analyseblöcke.
- Sagt Marcel „Prompt": **vollständigen Copy/Paste-Prompt** liefern — keine Fragmente, keine zusammenzusetzenden Zusatzteile.
- Berichte zur ChatGPT-Weitergabe enden in der Pflicht-Kopiermarkierung (siehe Lieferregeln unten).

### H) Root-Cause-First (verbindlich)
Vor jedem Fix: **1) Runtime-Pfad beweisen, 2) verantwortliche Stelle beweisen, 3) erst dann patchen.**
Verboten: Blindfixes, Vermutungen, mehrere Resolver-Versionen „auf Verdacht", zusätzliche Fallback-Ketten ohne fachliche Freigabe, Debug-Zyklen ohne klare Entscheidungsfrage.

### I) Nächste Phase — Compliance DE/CH-Livegang (Arbeitspaket)
Vor Livegang müssen Tracking-/Consent-Integrationen vollständig erkannt, klassifiziert und consent-gesteuert sein.
- **Priorität 1:** Google Analytics 4, Google Tag Manager, Meta Pixel, YouTube Embeds, Google Maps, Google Ads / Conversion / Remarketing.
  - **GA4 / GTM / Google Ads — ab v1.0.7 quellenunabhängig gegated** (`google-tracking-shield.php`, ADR-40), unabhängig davon, welches Plugin/Theme/Builder den Code einbindet. Meta Pixel läuft weiterhin über den Consent-Code-Manager (manuell); YouTube/Maps über die bestehenden MCB-Komponenten/Shortcodes/Avada-Module.
  - **Ab v1.0.8 (ADR-41):** gegatete Skripte sind gegen WP Rocket „Delay JS" abgesichert; Meta Pixel über **PixelYourSite** wird per opt-in-Modul `pixelyoursite-compat.php` erst nach Marketing-Consent ausgeführt (andere Pixel-Einbindungen weiterhin über den CCM).
- **Priorität 2:** Hotjar, Microsoft Clarity, LinkedIn Insight, TikTok Pixel.
- **Priorität 3:** HubSpot, Brevo/Sendinblue, Mailchimp, Calendly, Vimeo, Typeform, Trustpilot, weitere Drittanbieter.
- Technischer Fokus: Scanner / Blockierung / Consent Mode / echte Live-Site-Validierung.
- **Separate Architekturstudie „Universal Tracking Protection"** (2026-08-06, nicht umgesetzt) bewertet alle WordPress-/Browser-Ebenen für eine vollständig quellenunabhängige Lösung über GA4/GTM/Ads hinaus; v1.0.7 setzt daraus bewusst nur den eng begrenzten, dringenden Ausschnitt um.

## Zweck dieser Datei

Diese Datei dient als dauerhafte Übergabe-/Kontinuitätsdatei für zukünftige Claude-/Codex-/AI-Sessions.

Ziel:
Das Projekt soll langfristig konsistent bleiben, ohne dass Architektur, Philosophie oder Sicherheitsentscheidungen vergessen werden.

Diese Datei ist NICHT für Endkunden gedacht.
Sie ist nur für Entwickler-/AI-Kontinuität gedacht.

---

# Projekt

Name (Arbeitsname):
Light Swiss Cookie Consent

Status:
Aktive Entwicklung

Aktuelle Basis:
v0.1.0

Technologie:

* WordPress Plugin
* PHP
* Vanilla JavaScript
* CSS
* keine Frameworks
* keine externen Libraries
* kein Build-System

Git:
Vorhanden

GitHub:
Privates Repository vorhanden

---

# Hauptziel des Projekts

Sehr leichtes, schnelles, kontrollierbares Cookie-/Consent-Plugin als pragmatische Alternative zu überladenen Consent-Suiten wie:

* Real Cookie Banner
* Cookiebot
* Complianz
* ähnliche „Monster“-Plugins

Primäre Zielmärkte:

* Schweiz
* Deutschland
* EU

Wichtig:
Deutschland-konservative technische Architektur, aber ohne overengineerte Abmahn-Hysterie.

---

# WICHTIGSTE PROJEKTPHILOSOPHIE

Dieses Plugin soll bewusst:

* klein bleiben
* schnell bleiben
* kontrollierbar bleiben
* verständlich bleiben
* cachefreundlich bleiben
* WPML-freundlich bleiben
* PolyLang-freundlich bleiben
* updatebar bleiben

NICHT:

* automatisiert alles „hijacken“
* Themes kaputtmachen
* DOM aggressiv umschreiben
* Scanner-Hölle werden
* Monster-Vendor-System werden
* Performance zerstören

---

# ABSOLUTE NO-GOS

NIEMALS automatisch:

* iframes umschreiben
* fremde DOM-Strukturen manipulieren
* komplette Seiten scannen/crawlen
* Themes automatisch modifizieren
* aggressive MutationObserver einsetzen
* bestehende Inhalte „smart ersetzen“
* riesige Vendor-Listen einbauen
* IAB-TCF-Monster bauen
* unnötige Frameworks einführen

KEIN:

* React
* Vue
* Angular
* jQuery-Abhängigkeit
* npm
* Composer-Zwang
* Cloud-System
* Tracking-System
* externe JS-Libraries

---

# Consent-Philosophie

Default:
Nur notwendige Cookies aktiv.

Keine vorausgewählten optionalen Kategorien.

„Nur notwendige“ muss gleichwertig erreichbar sein.

Consent-Kategorien aktuell:

* necessary
* statistics
* marketing
* external_media

Script-Blocking bewusst nur kontrolliert über:
type="text/plain"
plus:
data-cookie-category

Normale <script>-Tags werden ABSICHTLICH NICHT automatisch umgeschrieben.

Das ist KEIN Bug.
Das ist eine Architekturentscheidung.

---

# Privacy-Check-Philosophie

Privacy Check ist:

* passiv
* leicht
* hinweisbasiert

NICHT:

* aggressiv
* automatisch blockierend
* umschreibend
* crawlerbasiert

Aktuelle Checks:

* Google Fonts
* Google Analytics
* GTM
* Facebook
* YouTube
* Vimeo

Wichtig:
Privacy Check soll helfen, aber NICHT Websites zerstören.

---

# Service-Komponenten-Philosophie

Externe Medien werden bewusst über kontrollierte Shortcodes gelöst.

Aktuell:

* [lscc_youtube]
* [lscc_vimeo]
* [lscc_google_map]

WARUM:
Shortcodes sind stabiler als aggressive iframe-Rewrites.

Die Architekturentscheidung lautet:
freiwillige kontrollierte Einbindung statt automatischer DOM-Magie.

---

# WPML / PolyLang

WICHTIG:
WPML-Kompatibilität ist Kernziel.

Das ursprüngliche Problem mit Real Cookie Banner war:

* WPML-Konflikte
* Überkomplexität
* langsame Performance
* aggressive Auto-Systeme

Dieses Projekt darf NIEMALS dieselben Fehler machen.

**Rechtslinks sprachabhängig (ab v1.0.6, ADR-39):** Datenschutz- und Impressumslink werden beim Rendern in die aktive Sprache aufgelöst (WPML `wpml_object_id` / Polylang `pll_get_post`, jeweils mit Original-Fallback) — über `url_to_postid()` → übersetzte Post-ID → `get_permalink()`. **Keine** URL-String-Manipulation, **keine** sprachabhängigen Optionen, **keine** Datenmodell-Änderung. Einsprachige Sites: No-op (unverändert). Linktexte werden wie bisher über die String-Übersetzung gepflegt.

---

# Sprachstrategie

Aktuell vorbereitet:

* de_CH
* en_US
* fr_FR
* it_IT
* tr_TR
* hu_HU

Deutschregel:

* Schweizer Schreibweise
* KEIN ß
* Umlaute sind erlaubt

---

# Sicherheitsphilosophie

Wichtig:
Dieses Plugin soll konservativ und sauber entwickelt werden.

Immer verwenden:

* esc_html()
* esc_attr()
* sanitize_text_field()
* sanitize_hex_color()
* wp_nonce_field()
* current_user_can()
* wp_safe_redirect()
* ABSPATH-Checks
* WordPress i18n

Vermeiden:

* innerHTML
* eval
* unnötige globale Side-Effects
* aggressive DOM-Manipulation

---

# Aktuelle Architektur

## Hauptdateien

light-swiss-cookie-consent.php
Plugin-Bootstrap / Optionen / Banner / i18n

includes/admin-page.php
Admin-Oberfläche / Einstellungen

includes/privacy-check.php
Privacy-Check-System

includes/service-components.php
YouTube / Vimeo / Maps Komponenten

assets/js/banner.js
Consent-Logik / Speicherung / Script-Freigabe

assets/css/banner.css
Banner- und Komponenten-Styles

---

# Wichtige Entwicklungsregel

Vor Änderungen IMMER:

1. PROJECT_BRIEF.md lesen
2. ACTIVE_CODE_MAP.md lesen
3. DECISIONS.md lesen
4. DEV_LOG.md lesen

Danach erst implementieren.

---

# Dokumentationspflicht (Definition of Done)

VERBINDLICH (ab 2026-06-10):

Nach jeder Änderung am Plugin müssen MASTER_HANDBUCH.md, ACTIVE_CODE_MAP.md, DECISIONS.md, DEV_LOG.md und RELEASE_CHECKLIST.md sofort auf den aktuellen Stand gebracht werden. Dokumentation ist Teil der Definition von fertig.

Eine Änderung gilt erst dann als abgeschlossen, wenn der zugehörige Code UND die betroffene Dokumentation konsistent sind. Reine Code-Änderungen ohne synchrone Doku-Aktualisierung sind nicht zulässig.

---

# PFLICHT: AKTION USER / PROMPT-BLÖCKE

VERBINDLICH (ab 2026-06-11):

Wenn ein Bericht eine Aktion des Users erfordert, muss am Ende des Berichts immer ein klar gekennzeichneter Block stehen.

Verpflichtende Form:

```
==================================================
AKTION USER
===========
```

oder

```
==================================================
PROMPT FÜR CHATGPT
==================
```

oder

```
==================================================
PROMPT FÜR CLAUDE CODE
======================
```

Danach folgt ausschliesslich der relevante kopierbare Inhalt.

Der User darf niemals suchen müssen, wo der relevante Teil beginnt.

Analysen, Root Cause, Risiken, Validierung und Kommentare dürfen niemals mit dem kopierbaren Teil vermischt werden.

Diese Regel gilt für:

* Analysen
* Abschlussberichte
* Testberichte
* Freigaben
* Umsetzungspläne
* Release-Berichte

Definition of Done:
Ein Bericht ist erst fertig, wenn der User sofort erkennt, was er kopieren oder ausführen muss.

---

# PFLICHT: KOPIERMARKIERUNG FÜR BERICHTE (HARTE PFLICHTREGEL)

VERBINDLICH (ab 2026-06-12, verschärft 2026-06-16, erneut verschärft 2026-06-28):

Die Kopiermarkierung ist **kein UX-Wunsch, sondern Bestandteil des Lieferformats.**

**Auslöser:** Sobald ein Bericht entsteht, den der User ganz oder teilweise in einen anderen Chat oder in eine Dokumentation kopieren könnte, MUSS er **vollständig** von den offiziellen Kopiermarkierungen umschlossen werden. Das gilt insbesondere für: **Abschlussberichte, Releaseberichte, Analyseberichte, Root-Cause-Berichte, Rollout-Berichte, Übergabeberichte, Statusberichte, Dokumentationsberichte** (sowie Patches, Inventuren, Roadmaps, ADR-Berichte, Debug-/Validierungsberichte).

Pflichtformat (exakter, unveränderlicher Wortlaut):

```
🚨🚨🚨 KOPIEREN AB HIER FÜR CHATGPT 🚨🚨🚨

<gesamter Bericht (inkl. etwaigem AKTION-USER-Block)>

🚨🚨🚨 HIER ENDET DER BERICHT 🚨🚨🚨
```

Regeln:
* **Innerhalb** der Markierungen darf **ausschließlich** der Bericht stehen.
* **Außerhalb** der Markierungen dürfen kurze Hinweise/Erklärungen stehen (vor dem Start- bzw. nach dem End-Marker).
* Die Markierung beginnt direkt vor dem kopierbaren Bereich — der User darf nie suchen müssen, wo der Kopierbereich startet; nach dem End-Marker folgt KEIN weiterer Berichtsinhalt.

Es ist **nicht zulässig**, Abschlussberichte ohne diese Markierungen auszugeben. Fehlt einer der beiden Marker, gilt der Bericht als unvollständig / nicht abnahmefähig / nicht freigegeben und ist erneut zu erstellen. **Ein Verstoß gilt als Workflowfehler.**

Diese Regel gilt zusätzlich zur Regel „PFLICHT: AKTION USER / PROMPT-BLÖCKE".

---

# PFLICHT: KOPIERMARKIERUNG FÜR PROMPTS (für Claude Code, HARTE PFLICHTREGEL — HÖCHSTE PRIORITÄT)

VERBINDLICH (ab 2026-06-28, verschärft 2026-06-28). **Diese Regel hat höchste Priorität.**

**Auslöser:** Sobald der User einen Prompt verlangt — z. B. „Prompt", „prompt bitte", „Prompt erstellen", „für Claude", „für Codex", „für ChatGPT" oder sinngemäß — MUSS der Prompt **immer** mit den offiziellen Kopiermarkierungen ausgegeben werden. **Ohne Ausnahme.**

Pflichtformat (exakter, unveränderlicher Wortlaut):

```
🚨🚨🚨 KOPIEREN AB HIER FÜR CLAUDE CODE 🚨🚨🚨

<Prompt>

🚨🚨🚨 HIER ENDET DER PROMPT 🚨🚨🚨
```

**Verboten** (insbesondere):

* Prompt **ohne** Kopiermarkierungen.
* **Markdown-Codeblöcke** (``` ``` ```) anstelle der Kopiermarkierungen.
* Einleitungen wie „Hier ist der Prompt", „Prompt:" o. ä.
* Mischformen (Marker teilweise, Codeblock + Marker gemischt usw.).
* Jegliche Erklärung **innerhalb** der Kopiermarkierungen.

Regeln:

* Erklärungen, Analysen, Meta-Hinweise dürfen **nur außerhalb** der Kopiermarkierungen stehen (vor dem Start- bzw. nach dem End-Marker).
* **Innerhalb** der Marker steht **ausschließlich** der eigentliche Prompt.
* Der Start-Marker steht direkt vor dem Prompt, der End-Marker direkt danach — der User darf nie nach Anfang oder Ende suchen müssen.

Fehlt einer der Marker oder wird das Format verletzt, gilt dies als **Workflowfehler**; der Prompt ist nicht abnahmefähig und muss erneut korrekt ausgegeben werden.

Grund: Der User arbeitet häufig mit sehr langen Chats und muss einen Prompt sofort vollständig markieren können, ohne Anfang oder Ende suchen zu müssen.

Diese Regel gilt zusätzlich zu „PFLICHT: AKTION USER / PROMPT-BLÖCKE" und „PFLICHT: KOPIERMARKIERUNG FÜR BERICHTE".

---

# PFLICHT: DEBUGGING / RUNTIME-PROOFS — KEINE ARBEITSVERLAGERUNG AUF DEN USER

VERBINDLICH (ab 2026-06-21). Priorität HOCH. Gilt für ChatGPT, Claude, Codex, Claude Code und alle zukünftigen Entwickler-Agenten.

**Grundsatz:** Marcel ist **Entscheider und Tester, nicht Debug-Operator.** Der technische Agent trägt die Verantwortung für Ursachenanalyse, Runtime-Proofs, Debugging, Eingrenzung, Dokumentation und Beweisführung. Der User übernimmt **niemals** technische Ermittlungsarbeit.

**Marcel wird NIEMALS geschickt auf:** FTP, SFTP, Server-Dateisuche, `debug.log`-Suche, `wp-config`-Suche/-Änderung, manuelle Log-Auswertung, Quellcode-Suche, Datenbank-Suche, WP-CLI, mu-plugins.

**Wenn Runtime-Werte für eine Fehleranalyse nötig sind — in dieser Reihenfolge:**
1. Werte direkt im WordPress-Admin anzeigen.
2. Werte direkt im sichtbaren UI anzeigen.
3. Werte über temporäre Admin-Notices ausgeben.
4. Werte über temporäre Diagnose-Dialoge ausgeben.
5. Erst wenn technisch absolut unmöglich, auf Server-Logs ausweichen.

Temporärer Diagnose-Code wird nach dem Test wieder vollständig entfernt.

**Antwortformat bei Problemen (knapp):**
1. Problem
2. Ursache
3. Fix
4. Nächster Schritt

Keine langen Analysen. Keine mehrseitigen Berichte. Keine Server-Schnitzeljagden. Keine Arbeitsverlagerung auf den User.

---

# Commit-Philosophie

Keine riesigen Misch-Commits.

Bevorzugt:

* 1 Feature = 1 Commit
* Doku separat
* Architektur separat
* UI separat

Saubere Git-Historie ist wichtig.

---

# PFLICHT: DOKU-ÄNDERUNGEN STANDARDMÄSSIG ABSCHLIESSEN (HARTE PFLICHTREGEL)

VERBINDLICH (ab 2026-06-28).

Werden **ausschließlich** Dokumentationen geändert (MASTER_HANDBUCH, RELEASE_GUIDE, CHANGELOG, DEV_LOG, ACTIVE_CODE_MAP, DECISIONS/ADRs, README oder andere Projektdokumente), gelten **dieselben Abschlussregeln wie für Code**.

Standardmäßig nach jeder Doku-Änderung auszuführen:

1. Validierung der Änderungen.
2. Commit.
3. `git remote -v`.
4. Push auf den **tatsächlichen** Remote (siehe „PFLICHT: GIT-REMOTE NIEMALS HARTCODIEREN").

**Nicht zulässig** sind Abschlussformulierungen wie „Nicht committet, da nicht angefragt." oder „Sag Bescheid, dann committe ich."

Commit/Push entfallen **nur**, wenn der User ausdrücklich „nicht committen" oder „nicht pushen" schreibt.

Doku-Änderungen gelten ansonsten als regulärer Entwicklungsauftrag und sind **vollständig abzuschließen**.

---

# PFLICHT: GIT-REMOTE NIEMALS HARTCODIEREN (HARTE PFLICHTREGEL)

VERBINDLICH (ab 2026-06-28). Gilt für alle Prompts, Anleitungen, Release-Guides und Git-Befehle.

Es darf **niemals** angenommen werden, dass der Remote `origin` oder `macs` heißt. Der Remote-Name ist projekt-/rechnerspezifisch und wird **nie** hartcodiert.

Pflichtablauf vor **jedem** Push, Pull, Fetch oder Tag-Push:

1. Tatsächlichen Remote ermitteln:

```
git remote -v
```

2. Alle Git-Befehle mit dem **tatsächlich vorhandenen** Remote-Namen ausführen, z. B.:

```
git push origin main
```

oder

```
git push macs main
```

— je nachdem, wie das Repository eingerichtet ist.

Grund: Der User arbeitet auf mehreren Rechnern, klont Repositories unterschiedlich und verwendet je nach Projekt unterschiedliche Remote-Namen. Falsch angenommene Remote-Namen führen zu unnötigen Fehlern und Rückfragen.

---

# PFLICHT: RELEASE-VERIFIKATION (verbindlicher Workflow, HARTE PFLICHTREGEL)

VERBINDLICH (ab 2026-06-28). Gilt für alle Abschluss-, Release- und Freigabeberichte.

## Ein Release ist erst abgeschlossen, wenn die öffentliche Kette verifiziert ist

Push und Tag erfolgreich = **nicht** ausreichend. Nach **jedem** GitHub-Release sind zwingend zu prüfen:

1. Tag existiert auf GitHub.
2. Das GitHub-Release ist **veröffentlicht** (nicht Draft).
3. **Genau ein** ZIP-Asset ist angehängt.
4. Das Asset ist das **Produktions-ZIP** (kein Test-/Source-ZIP).
5. Die GitHub-API liefert das neue Release bereits als **`latest`**.
6. Erst danach gilt das Release als abgeschlossen.

Prüfbar z. B. über die öffentliche API (read-only, ohne Token):
`GET /repos/<owner>/<repo>/releases/tags/<version>` (muss das Release liefern, `draft=false`) und
`GET /repos/<owner>/<repo>/releases/latest` (muss `<version>` liefern).

## Niemals annehmen, dass ein Release veröffentlicht ist

Ein vorhandener Git-Tag bedeutet **nicht**, dass ein veröffentlichtes GitHub-Release existiert. Ein **Draft** verhält sich aus Sicht des Plugin Update Checkers (PUC) wie ein **nicht existierendes** Release. Deshalb darf aufgrund eines Tags **niemals** angenommen werden, dass Auto-Updates funktionieren.

## Pflichtprüfung vor jeder Rollout-Freigabe

Vor jeder Rollout-Freigabe ist explizit zu prüfen:

* Ist das Release öffentlich?
* Ist das ZIP sichtbar?
* Liefert GitHub das neue Release als `latest`?

Erst danach dürfen Aussagen wie „Auto-Update bereit", „Rollout bereit" oder „Produktionsfreigabe" getroffen werden.

## Regel für Abschlussberichte

Kein Abschlussbericht darf ein Release als abgeschlossen bezeichnen, solange die öffentliche Veröffentlichung nicht verifiziert wurde. Push, Tag und ZIP sind notwendige Voraussetzungen, ersetzen jedoch **niemals** die Release-Verifikation.

---

# PFLICHT: VOLLSTÄNDIGER ZIP-DATEIPFAD IN BERICHTEN (HARTE PFLICHTREGEL)

VERBINDLICH (ab 2026-08-06). Gilt für ChatGPT, Claude, Codex, Claude Code und alle zukünftigen Entwickler-Agenten.

Jedes Mal, wenn ein Test- oder Release-ZIP erzeugt wird, MUSS der zugehörige Abschluss-/Statusbericht einen eigenen Abschnitt in exakt diesem Format enthalten:

```
================================================================================
ZIP-DATEI
================================================================================

Vollständiger Dateipfad:
...

Dateiname:
...

Größe:
...

SHA-256:
...
```

**Der vollständige, absolute Dateipfad ist zwingend** (z. B. `G:\Cookie Banner Plugin\macs-cookie-banner.zip`). **Nicht zulässig** sind relative oder gekürzte Angaben wie `...\scratchpad\...` oder „im Überordner". Marcel muss die Datei sofort öffnen können, ohne suchen zu müssen.

Grund: Marcel arbeitet mit mehreren Laufwerken/Rechnern; ein gekürzter oder relativer Pfad zwingt ihn zur Suche — das widerspricht dem Grundsatz „Marcel ist Entscheider/Tester, nicht Debug-Operator" (siehe Abschnitt „PFLICHT: DEBUGGING / RUNTIME-PROOFS").

Der Ablageort selbst bleibt unverändert geregelt (Abschnitt „Release-Artefakte / Ablageort für Test-ZIPs" — Überordner des Repositories).

---

# PFLICHT: ZWEIPHASIGER RELEASE-WORKFLOW (HARTE PFLICHTREGEL)

VERBINDLICH (ab 2026-06-28). Gilt für **alle** Plugin-Releases. Der Release-Prozess ist in zwei **strikt getrennte** Phasen geteilt.

## PHASE 1 — Entwicklung & Testpaket

Nach Abschluss einer neuen Version IMMER in dieser Reihenfolge:

1. Implementierung
2. Validierung
3. Dokumentation aktualisieren
4. Commit erstellen
5. **Vor jedem Push: `git remote -v`** und den tatsächlichen Remote-Namen verwenden (siehe „PFLICHT: GIT-REMOTE NIEMALS HARTCODIEREN").
6. Push auf GitHub
7. Git-Status prüfen (Working Tree clean, Branch synchron)
8. Produktions-ZIP erstellen
9. ZIP vollständig verifizieren
10. ZIP dem User zum Download/Test bereitstellen

**In Phase 1 wird NICHTS veröffentlicht:** KEIN GitHub-Release, KEIN Tag, KEIN Release, KEIN Asset-Upload.

Der Auftrag endet ausdrücklich mit: **„Produktions-ZIP bereit zum Test."**

Der User testet anschließend **genau dieses ZIP** auf einer Testinstallation.

## PHASE 2 — Veröffentlichung

Beginnt **erst** nach ausdrücklicher Freigabe des Users — z. B. „Release freigegeben", „GitHub Release erstellen", „Jetzt veröffentlichen" oder sinngemäß. **Ohne diese Freigabe niemals starten.**

Erst dann:

1. Produktions-ZIP erneut verifizieren.
2. Git-Status kontrollieren.
3. Tag erstellen (falls noch nicht vorhanden).
4. Tag pushen (Remote vorher mit `git remote -v` ermitteln).
5. GitHub-Release veröffentlichen.
6. Genau **EIN** Produktions-ZIP als Asset hochladen.
7. Release über die GitHub-API verifizieren (siehe „PFLICHT: RELEASE-VERIFIKATION").
8. Erst danach gilt das Release als abgeschlossen.

## GRUNDSATZ (Identität von Test- und Release-ZIP)

Das ZIP, das der User **testet**, MUSS **identisch** mit dem ZIP sein, das später als GitHub-Release veröffentlicht wird (Byte-/Hash-Identität).

Zwischen Test und Veröffentlichung dürfen **keinerlei** Codeänderungen mehr erfolgen. Wird nach dem Test auch nur **eine einzige Datei** geändert, beginnt **Phase 1 erneut** mit einem **neuen** Produktions-ZIP.

---

# PFLICHT: VOLLROLLOUT ERST NACH ERFOLGREICHEM UPDATE-TEST (HARTE PFLICHTREGEL)

VERBINDLICH (ab 2026-06-28). Gilt für **alle** Plugin-Releases.

Ein veröffentlichtes GitHub-Release gilt **NICHT** automatisch als produktionsreif. Nach der Veröffentlichung ist **IMMER zuerst** ein Auto-Update-Test auf einer Testseite durchzuführen.

## Ablauf

1. Release veröffentlichen (Phase 2, siehe „PFLICHT: ZWEIPHASIGER RELEASE-WORKFLOW" + „PFLICHT: RELEASE-VERIFIKATION").
2. Testseite mit der **Vorversion** aktualisieren.
3. Prüfen:
   - Update wird gefunden.
   - Update läuft fehlerfrei.
   - Plugin bleibt aktiv.
   - Einstellungen bleiben erhalten.
   - Keine PHP-/JS-Fehler.

## Regel für Rollout-Aussagen

Erst **nach erfolgreichem Update-Test** darf ein Vollrollout empfohlen werden.

Vorher **niemals** Formulierungen wie „bereit für 40 Websites", „Vollrollout bereit" oder „produktionsreif für alle" verwenden — auch dann nicht, wenn Release-Verifikation und ZIP-Prüfung grün sind. Verifiziertes Release + verifiziertes ZIP sind **notwendige, aber nicht hinreichende** Bedingungen; der bestandene Update-Test ist die zusätzliche Pflichtbedingung.

---

# Bekannte bewusste Grenzen

Das Plugin:

* blockiert keine normalen <script>-Tags automatisch
* scannt keine gesamte Website aggressiv
* ersetzt keine bestehenden iframes automatisch
* ist kein vollständiges Rechtsberatungsprodukt
* führt keine vollständigen DSGVO-Audits durch

Das ist ABSICHTLICH so.

---

# Wichtig für zukünftige AI-Sessions

Nicht kreativ „verbessern“.

Nicht plötzlich:

* React einführen
* Scanner bauen
* Auto-Rewrite-Systeme bauen
* Performance zerstören
* Architektur neu erfinden

Das Projekt lebt von:

* Kontrolle
* Einfachheit
* Stabilität
* Nachvollziehbarkeit

---

# Status Ende dieser Session

Vorhanden:

* Consent-System
* Privacy Check v0.1
* Service Components v0.1
* GitHub
* Git
* Release-Struktur
* PHP-Linting lokal
* WPML-/i18n-Basis
* Dokumentationsstruktur

Nächste sinnvolle Schritte:

* echte WPML-Tests
* PolyLang-Tests
* Mobile-UX
* Consent-Mode-v2-Basis
* bessere Privacy-Hinweise
* Script-Registry
* echte Release-Strategie

---

# Letzter wichtiger Hinweis

Dieses Plugin soll NICHT der nächste überladene Cookiebot-/Real-Cookie-Banner-Klon werden.

Lieber:

* kleiner
* stabiler
* kontrollierter
* verständlicher
* schneller

als:

* „100% automatisch“
* aber kaputt/unwartbar/langsam.

---

# Release-Artefakte / Ablageort für Test-ZIPs

VERBINDLICH (ab 2026-06-03):

Alle Test-ZIPs werden im **ÜBERORDNER (Parent-Verzeichnis) des Git-Repositories** abgelegt — NIEMALS im Repository selbst.

Repository:
`G:\Cookie Banner Plugin\light-swiss-cookie-consent\`

ZIP-Ziel (fest):
`G:\Cookie Banner Plugin\`

Korrekt:

```
G:\Cookie Banner Plugin
├─ light-swiss-cookie-consent\          (Repository)
├─ light-swiss-cookie-consent-v0.1.6-test.zip
├─ light-swiss-cookie-consent-v0.1.7-test.zip
└─ light-swiss-cookie-consent-v0.1.8-test.zip
```

Nicht zulässig:

```
G:\Cookie Banner Plugin\light-swiss-cookie-consent\
└─ light-swiss-cookie-consent-v0.1.8-test.zip   ← FALSCH
```

Regeln für den Agent:

* nicht suchen
* nicht raten
* nicht interpretieren
* keine alternativen Orte wählen

> **UEBERHOLT ab 2026-09-16 (nur fuer neu erzeugte ZIPs):** Der Ablageort ist auf ausdrueckliche
> Anweisung des Auftraggebers auf `_BUILD_OUTPUT\` **relativ zum Repository** geaendert worden —
> siehe Sektion „PFLICHT: BUILD-AUSGABE `_BUILD_OUTPUT\`". Die nachstehende Regel bleibt als
> historische Dokumentation des Zustands bis v1.0.7 erhalten. Die bereits im Parent-Verzeichnis
> liegenden Alt-ZIPs werden nicht verschoben.

Standard-Ziel ist IMMER das Parent-Verzeichnis des Repositories. Liegen dort bereits ältere ZIPs, wird jede neue ZIP ebenfalls dort erstellt. Eine Änderung des Ablageorts ist nur mit ausdrücklicher Anweisung des Auftraggebers zulässig. Bestehende Projektpraxis hat Vorrang vor Annahmen des Agents.

---

# PFLICHT: BUILD-AUSGABE `_BUILD_OUTPUT\` (HARTE PFLICHTREGEL)

VERBINDLICH (ab 2026-09-16). Ersetzt fuer **neu erzeugte** ZIPs die Ablageregel der Sektion
„Release-Artefakte / Ablageort fuer Test-ZIPs" (2026-06-03). Aenderung erfolgt auf
**ausdrueckliche Anweisung des Auftraggebers** (dort ausdruecklich vorgesehen).

## Ablageort

Jedes Test-, Debug- und Release-ZIP wird **ausschliesslich** hier erzeugt:

```
<Repository-Root>\_BUILD_OUTPUT```

* **Relativ zum Repository** — nie im Parent-Verzeichnis, nie auf dem Desktop, nie in `tmp`.
* Der Ordner ist **gitignored** und wird nie versioniert.
* Der Ordner wird vom Build-Skript automatisch angelegt.

Grund: Der Auftraggeber arbeitet auf mehreren Rechnern mit **unterschiedlichen
Laufwerksbuchstaben**. Ein repo-relativer Ausgabeordner ist auf jedem Rechner identisch,
ein fester Parent-Pfad nicht. ZIPs muessen nie mehr gesucht werden.

## Erzeugung

ZIPs werden **ausschliesslich** mit dem versionierten Skript erzeugt — nie von Hand,
nie mit `Compress-Archive` (verletzt die Forward-Slash-Pflicht):

```
powershell -ExecutionPolicy Bypass -File toolsuild-zip.ps1                 # Test
powershell -ExecutionPolicy Bypass -File toolsuild-zip.ps1 -Kind release   # Release
```

## Dateinamen

| Typ | Pflicht-Dateiname |
|---|---|
| Test | `macs-cookie-banner-vX.Y.Z-test.zip` |
| Debug | `macs-cookie-banner-vX.Y.Z-debug.zip` |
| Release-Asset | `macs-cookie-banner.zip` |

**Test-ZIPs muessen IMMER die Version im Dateinamen tragen.** Lose abgelegte,
versionslose Test-ZIPs sind **unzulaessig**.

## Keine festen Laufwerkspfade

In Build-Skripten, Release-Anleitungen, Prompts und Berichten duerfen **keine festen
Projektpfade** wie `G:\...`, `D:\...` oder `F:\...` als Arbeitsgrundlage stehen.
Skripte ermitteln den Repository-Pfad selbst.

**Davon unberuehrt** bleibt die Sektion „PFLICHT: VOLLSTAENDIGER ZIP-DATEIPFAD IN BERICHTEN":
im **Bericht** ist der vollstaendige absolute Pfad der erzeugten Datei weiterhin zwingend —
zusammen mit Dateiname, Groesse und SHA-256. Das Build-Skript gibt diesen Block fertig aus.

---

# PFLICHT: MULTI-PC-ENTWICKLUNG (DESKTOP <-> LAPTOP) (HARTE PFLICHTREGEL)

VERBINDLICH (ab 2026-09-16). Gilt fuer ChatGPT, Claude, Codex, Claude Code und alle
zukuenftigen Entwickler-Agenten. Details und Rechner-Einrichtung: `MULTI_PC_SETUP.md`.

## Grundsatz

**GitHub ist die einzige Uebertragungsstrecke zwischen Rechnern.**

Es wird **niemals** manuell kopiert: Sourcecode, Claude-Projektregeln, Dokumentation,
Tests/Validierungsvorlagen, Build-/Release-Werkzeuge.

Entsteht ein dauerhafter, nicht geheimer Entwicklungsbestandteil, gehoert er nach
Sicherheitspruefung **in Git**. **Dauerhafte Claude-Projektregeln duerfen niemals
ausschliesslich im lokalen Claude-Memory eines einzelnen Rechners liegen** — sie
gehoeren in die versionierte `CLAUDE.md`.

Nicht committet werden: Secrets, Tokens, Passwoerter, personenbezogene Kundendaten.
Solche Dateien gehoeren — falls sie je entstehen — in den Dropbox-Ordner, nie in Git.

## Kanonisches Repository

| Repository | Status |
|---|---|
| `Thaimacky/macs-cookie-banner.git` | **AKTUELL — einzige gueltige Quelle** |
| `Thaimacky/light-swiss-cookie-consent.git` | **VERALTET** (alter Produktname, eingefrorener Altstand) |

Die Regel „PFLICHT: GIT-REMOTE NIEMALS HARTCODIEREN" gilt unveraendert weiter: vor jedem
Push/Pull/Fetch/Tag zuerst `git remote -v`. Entscheidend ist nicht der Remote-**Name**,
sondern die Remote-**URL** — sie muss auf `macs-cookie-banner.git` zeigen.

## Ablauf beim Rechnerwechsel

**Abgebender Rechner** — der Wechsel ist erst freigegeben, wenn *alle* Punkte erfuellt sind:

1. Arbeit abschliessen, `git status` sauber
2. Secret-Check
3. Commit
4. `git remote -v` — tatsaechlichen Remote ermitteln
5. Push auf den tatsaechlichen Remote
6. `git fetch`
7. `git rev-list --left-right --count <REMOTE>/main...HEAD` muss **`0   0`** liefern

**Uebernehmender Rechner:**

1. Repository klonen bzw. synchronisieren
2. `git remote -v` — tatsaechlichen Remote und **URL** pruefen
3. richtigen Branch pruefen
4. `git fetch` / `git pull`
5. lokale Voraussetzungen einmalig einrichten (Git-Auth, PHP-CLI)
6. Claude Code oeffnen — `CLAUDE.md` wird automatisch geladen
7. weiterarbeiten

Der Ablauf gilt **in beide Richtungen**: Desktop -> Laptop und Laptop -> Desktop.

---

# Avada-Massenkompatibilität (Strategie)

Stand 2026-06-03 — dokumentierte Strategie, noch keine Umsetzung.

## Einsatzziel

Das Plugin soll auf ca. **40 bestehenden Avada-Websites** bestehende Cookie-Banner ersetzen. Bestehende Avada-Video-Elemente (YouTube/Vimeo) müssen vor Consent geblockt werden, **ohne** dass hunderte/tausende Seiten manuell geprüft oder umgebaut werden. Shortcode-only reicht für diesen Bestand nicht.

## Empfohlene Richtung

**Render-Layer-Interception als opt-in Avada-Kompatibilitäts-Modul.** Avada (Fusion Builder) speichert Videos als Shortcodes im `post_content` und rendert sie serverseitig zu iframes. WordPress-Filter erlauben das Abfangen **vor** der iframe-Erzeugung:

- `pre_do_shortcode_tag` für `fusion_youtube` / `fusion_vimeo` → statt Avada-iframe das bestehende LSCC-Platzhalter-Markup (Kategorie `external_media`) ausgeben.
- `embed_oembed_html` für nackte oEmbed-Video-URLs.

Das iframe entsteht erst nach Consent über die **vorhandene** JS-Mechanik. Vorteile: skaliert automatisch über alle Seiten, `post_content` bleibt unangetastet, vollständig reversibel (Modul aus), cachebar.

## No-Go-Konformität

Dieser Ansatz verletzt KEINE der absoluten No-Gos: kein MutationObserver, kein DOM-Hijacking fertiger iframes, kein Frontend-Scanner, kein Crawler, kein automatisches Umschreiben von `<script>`-Tags. Es ist Interception der *eigenen Render-Pipeline*, nicht nachträgliche DOM-Manipulation.

## Ausdrücklich verworfen

**Serverseitige Content-Migration** (`post_content` umschreiben: `fusion_youtube` → `lscc_youtube`) wird NICHT empfohlen: Risiko des Fusion-Builder-Desyncs (Avada hält eigene Builder-Repräsentation/Meta), destruktiv, über 40 Sites schlecht reversibel — widerspricht „keine Inhalte/Themes kaputtmachen".

## Bekannte Abdeckungslücken

Hintergrundvideos (Container/Section), `fusion_code`-Roh-Embeds und handgepastete `<iframe>` werden von der Shortcode-Interception NICHT erfasst. Diese bleiben Restposten und werden über den passiven Privacy-Check nur sichtbar gemacht, nicht automatisch umgebaut.

## Vorbedingungen vor Umsetzung

1. Technischer Spike an einer echten Avada-Seite: exakte Fusion-Shortcode-Tags/Attribute (versionsabhängig!), Hintergrundvideo-Pfad, und Prüfung auf Konflikt mit Avadas eigener Privacy-/Embed-Funktion (es darf nur EINE Consent-Schicht aktiv sein).
2. Formelle Scope-Freigabe + neue ADR, da dies bewusst über „Shortcode-only" hinausgeht.

---

# Fremd-Plugin-Kompatibilität (YOTU, ab v0.2.2)

Stand 2026-06-11 — umgesetzt (ADR-20).

## Einsatzziel

Fremde YouTube-Plugins, die ihre Player **clientseitig per JS** laden (statt serverseitig ein iframe zu rendern), entziehen sich der Avada-Render-Interception (ADR-17). Beispiel: **Yotuwp – Easy YouTube Embed** lädt `youtube.com/iframe_api` per `frontend.min.js`; die Thumbnails kommen per Lazy-Load von `i.ytimg.com`.

## Richtung (No-Go-konform)

Für solche Plugins ist der korrekte Hebel das **Script-Gating über die bestehende `type="text/plain"`-Script-Blockade** (ADR-6), nicht eine Shortcode-Ersetzung: der registrierte Script-Handle wird via `script_loader_tag`/`wp_inline_script_attributes` an `external_media` gekoppelt; lazy-geladene Drittanbieter-Thumbnails werden im Shortcode-Output neutralisiert (`data-orig-src` → `data-lscc-orig-src`, Restore nach Consent durch `banner.js`). Kein DOM-Hijacking, kein MutationObserver, kein Scanner, keine `post_content`-Migration.

## Vorbedingungen vor Umsetzung (pro Plugin)

1. Spike: exakter Script-Handle, Inline-Abhängigkeiten (Localize/`after`), wer den Thumbnail-Abruf auslöst (Plugin-JS vs. Theme-Lazy-Load), Block-/Widget- vs. Shortcode-Rendering.
2. Opt-in (Default AUS), reversibel, eigene ADR. Nur EINE Consent-Schicht aktiv (Plugin-eigene Consent-Funktion prüfen).
