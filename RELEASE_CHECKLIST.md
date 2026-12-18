# Release Checklist

## ZIP-Inhalt gegen Positivliste prüfen (verbindlich bei JEDEM Release, ab v1.1.1, ADR-45)

Der Plugin-Ordner ist auf jeder Website öffentlich per URL abrufbar. Ins ZIP gehört nur, was das Plugin zur Laufzeit braucht.

- [ ] `tools/build-zip.ps1` meldet „Inhaltsprüfung (Positivliste + Sperrliste): BESTANDEN". Bricht der Build ab, wird **nichts** veröffentlicht; die Ursache wird behoben, nicht die Prüfung.
- [ ] **ZIP-Inhalt gegen Positivliste prüfen:** Dateiliste des ZIPs ansehen. Erlaubt sind nur `macs-cookie-banner.php`, `uninstall.php` und `readme.txt` (falls vorhanden), `includes/`, `assets/`, `languages/*.mo|*.po|*.pot`.
- [ ] Keine `.md`-Datei, keine Datei und kein Ordner mit Punkt am Anfang, kein `tools/`, `tests/`, `node_modules/`, `_BUILD_OUTPUT/`, `.claude/`, kein `composer.json`/`composer.lock`, kein `package.json`.
- [ ] Neue Laufzeit-Dateien ausserhalb von `includes/`/`assets/`/`languages/` sind bewusst in die Positivliste aufgenommen (sonst fehlen sie im ZIP).
- [ ] Nach der Veröffentlichung: Dateiliste des öffentlich heruntergeladenen Assets gleich wie die des Test-ZIPs.

**Status v1.1.1:** Release veröffentlicht und API-verifiziert (2026-11-10, Asset SHA-256 `0D187A59…4F165`, 148 Dateien, identisch mit dem Test-ZIP). Nach dem Update je Site prüfen: `/wp-content/plugins/macs-cookie-banner/DEV_LOG.md` liefert 404. Positivliste und harte Prüfung umgesetzt; Negativtest bestanden (Filter abgeschaltet → 24 Verstösse, ZIP gelöscht). Inhalt 1.1.1 = Inhalt 1.1.0 ohne die 24 Entwickler-Dateien.

## Korrektur Layout-Sprung bei Position links (v1.6.1, ADR-50 Nachtrag)

**Status: Phase 1 — Produktions-ZIP bereit zum Test. Kein Tag, kein Release.**

**Lokal verifiziert (Agent):**
- [x] CLS durch den Knopf 0 auf allen vier Positionen, je 6 Breiten.
- [x] Übrige Prüfungen aus 1.6.0 unverändert grün (siehe `TESTPROTOKOLL_1.6.0.md`, Abschnitt 9).

**Nach dem Update je Website:** wie 1.6.0.

## Knopf voll beim Laden, nach 100 px Keks-Symbol (ab v1.6.0, ADR-50)

**Status: Release 1.6.0 veröffentlicht und API-verifiziert (2026-12-19, Asset SHA-256 `1FE15F67…3BB430`, identisch mit dem Test-ZIP, `/releases/latest` = 1.6.0). Update-Test 1.4.0 → 1.6.0 auf lokaler Testseite bestanden; Befund CLS bei Position links → 1.6.1.** Testprotokoll: `TESTPROTOKOLL_1.6.0.md`. Enthält das nie veröffentlichte 1.5.0 (Abschnitt unten gilt mit).

**Lokal verifiziert (Agent):**
- [x] Umstellung mit vier Installationen («full», «icon», «hero», ohne): nur «full» → «hero», Stempel, zweiter Lauf ohne Änderung, spätere Wahl bleibt, Neuinstallation `hero`.
- [x] 6 Breiten (320–1920): oben voll, nach 100 px Keks 44 × 44, oben wieder voll, keine Überlappung (Sticky-Kopf, Chat, «Nach oben»), Ruhen am Seitenende, CLS durch den Knopf 0; Tastatur, Enter, Hover.
- [x] LCP: Banner und Knopf nie Kandidat (Desktop, Handy, CPU 1× und 4×).
- [x] Sprachen: Polylang und TranslatePress echt, WPML per Stub (Text, `aria-label`, Tooltip).
- [x] Einwilligung und Consent Mode v2 (eigener Test + `tools/consent-runtime-test.js` Desktop/Handy).

**Nach dem Update je Website (website-ops, Website für Website):**
- [ ] Oben voller Knopf, nach etwas Scrollen Keks-Symbol, ganz oben wieder voll; kein Überlappen mit «Nach oben», Chat, Sprachumschalter (sonst Position/Abstand anpassen).
- [ ] Einstellungsseite zeigt einmal «Neuer Standard (1.6.0)» (nur Websites mit «Immer vollständig» oder ohne gespeicherte Darstellung).
- [ ] WP Rocket mit «Remove Unused CSS»: einmal ins Backend einloggen (Neuberechnen), danach Knopf und Banner gestaltet.
- [ ] Consent-Test: vor Zustimmung keine Anfrage an Google/Meta.

## Cookie-Symbol, Consent Mode v2, GTM-Kategorie, Zählung, RUCSS (ab v1.5.0, ADR-49)

**Status: nie veröffentlicht; Bestandteil von 1.6.0.** Die Umstellung auf das reine Cookie-Symbol ist durch ADR-50 ersetzt. Testprotokoll: `TESTPROTOKOLL_1.5.0.md`.

**Nach dem Update je Website:**
- [ ] Cookie-Symbol sichtbar (unten, 44 px), Tooltip beim Darüberfahren, überdeckt weder «Nach oben» noch Chat/Menü; sonst Offset/Position anpassen.
- [ ] Fusszeilen-Link «Cookie-Einstellungen» vorhanden (Datenschutz-Check, Abschnitt «Widerruf und Google-Tags»).
- [ ] Datenschutz-Check: bei WARNUNG zu AW-/GT- die Einstellung «GTM und Google-Tag laden mit Zustimmung zu» auf «Statistik und Marketing» stellen (z. B. oswald-sorge.ch, digitale-eigentuemerversammlung.ch).
- [ ] WP Rocket mit «Remove Unused CSS»: einmal ins Backend einloggen (löst das Neuberechnen aus), Banner danach gestaltet.
- [ ] `wp mcb consent-stats --days=7` liefert Zahlen.

## Schwebende Bedienelemente ruhen am Seitenende (ab v1.4.0, ADR-48)

**Status: Release 1.4.0 veröffentlicht und API-verifiziert (2026-11-17, Asset SHA-256 `70CA03C6…F829`, identisch mit dem Test-ZIP, `/releases/latest` = 1.4.0). Update-Test 1.2.0 → 1.4.0 auf lokaler Testseite bestanden (gefunden, «jetzt aktualisieren», aktiv, Einstellungen erhalten, keine Fehler aus dem Plugin).**

**Lokal verifiziert (Agent):**
- [x] 26 PHP-Prüfungen + Regression 31/28/4.
- [x] 78 Browser-Abnahmeprüfungen, dreimal hintereinander grün (5 Viewports, Rückkehr-Ereignisse, Hover/Fokus, Varianten, Einstellungen, reduzierte Bewegung, Leistung mit CPU 4×, Option aus pixelgleich zu 1.3.0).
- [x] Regression 54 + 43 Browserprüfungen, Consent-Regression 8 Schritte Desktop + Mobil, WP-Rocket-Pipeline.

**Nach dem Update (Website-Projekt):**
- [ ] Ganz unten: Button und «Nach oben»-Pfeil blenden nach 5 s aus, «Datenschutz»/«Impressum» klickbar; Scrollen/Taste/Mausbewegung bringt sie zurück.
- [ ] WP Rocket mit «Unbenutztes CSS entfernen»: einmal «Used CSS leeren».
- [ ] Übergangslösungen im Website-Projekt entfernen (K+O: Teil 2 von `ko-cookie-compact.php`).

## Floating-Button: drei Darstellungsvarianten (ab v1.3.0, ADR-47)

**Status: nicht separat veröffentlicht; Bestandteil von Release 1.4.0.**

**Lokal verifiziert (Agent, 2026-11-14):**
- [x] 31 + 28 + 4 PHP-Prüfungen (Migrationsmatrix, Idempotenz, Formular, Markup, `aria-label`, Safelist).
- [x] 54 Browserprüfungen Desktop + Mobil (dreimal grün) + 43 aus 1.2.0; Bestand pixelgleich zu 1.1.1.
- [x] Consent-Regression 8 Schritte Desktop + Mobil (altes und neues Markup), WP-Rocket-Pipeline.
- [x] Nach der Umbenennung 1.2.1 → 1.3.0 (nur Versionsnummer und Kommentare) alle Prüfungen erneut grün: 63 PHP, 54 + 43 Browser, Consent-Regression 4 × 8 Schritte, WP-Rocket-Pipeline.

**Live (Staging, nach Installation):**
- [ ] Nach dem Update: Button unverändert; Hinweis nennt die bisherige Darstellung («Immer vollständig anzeigen» bzw. bei 1.2.0 mit Verkleinerung «Beim Verlassen des Hero-Bereichs verkleinern»).
- [ ] «Nur Cookie-Symbol»: Icon von Anfang an, Desktop + Handy, kein Aufklappen; Klick/Tippen/Tastatur öffnen die Einstellungen.
- [ ] «Beim Verlassen des Hero-Bereichs verkleinern»: Wechsel an der Hero-Unterkante (Avada: erster Container im Inhalt), zurück im Hero wieder voll.
- [ ] Kein Überlappen mit dem Avada-«Nach oben»-Pfeil (sonst Offset Y erhöhen, z. B. 58 px, oder Position unten links).
- [ ] WP Rocket mit «Unbenutztes CSS entfernen»: nach Variantenwechsel «Used CSS leeren».
- [ ] Consent-Test unverändert.

## Reopen-Button kompakt beim Scrollen (ab v1.2.0, ADR-46)

**Status: Release 1.2.0 veröffentlicht und API-verifiziert (2026-11-14, Asset SHA-256 `CCEE1F04…7E60`, byte-identisch zum freigegebenen Test-ZIP, `/releases/latest` = 1.2.0). Update-Test auf einer Testseite steht aus — kein Vollrollout vor bestandenem Test.**

**Lokal verifiziert (Agent, 2026-11-14):**
- [x] PHP-Lint; 28 PHP-Prüfungen + 4 RUCSS-Safelist-Prüfungen.
- [x] 43 Browserprüfungen Desktop + Mobil (dreimal grün), u. a. Funktion aus = pixelgleich zu 1.1.1.
- [x] Consent-Regression 8 Schritte Desktop + Mobil, WP-Rocket-Pipeline grün.

**Live (Staging, nach Installation):**
- [ ] Nach dem Update: Button unverändert (Funktion aus), Hinweis «Neue Funktion verfügbar» auf der Einstellungsseite.
- [ ] Einschalten → oben volle Version, nach ca. 100 px rundes Cookie-Icon, ganz oben wieder voll; Desktop und Handy.
- [ ] Desktop: Mauszeiger und Tab-Taste klappen den Button aus; Klick/Tippen öffnet die Einstellungen.
- [ ] Avada: Kein Überlappen mit dem «Nach oben»-Pfeil (sonst Offset Y z. B. 58 px oder Position unten links).
- [ ] WP Rocket mit «Unbenutztes CSS entfernen»: «Used CSS leeren», danach Kompaktzustand korrekt.
- [ ] Consent-Test unverändert (vor Zustimmung kein Tracking).

## Offenlegung Infrastruktur-Dienste (ab v1.1.0, ADR-44)

**Status: Release 1.1.0 veröffentlicht und API-verifiziert (2026-11-10, Asset SHA-256 `E5A5B905…19592`, identisch mit dem Test-ZIP). Live-Test auf der Staging-Site steht aus — kein Vollrollout vor bestandenem Test.**

**Lokal verifiziert (Agent, 2026-11-10):**
- [x] PHP-Lint; 46 Prüfungen (37 Modul + 9 Save-Handler) (Register, Erkennung, Datenmodell, Shortcode/Bannerzeile nur nach Bestätigung, Sprachen, Escaping, Offenlegungsstatus, Save-Handler).
- [x] Erkennung auf echten Antworten (Staging: Optimole; Cloudflare-Site: Optimole + Cloudflare via HTML/Header).
- [x] Bannerzeile Desktop + Mobil sichtgeprüft; Consent-Regression (4 Schritte) grün; Regression ADR-41/42/43 grün.

**Live (Staging-Site, nach Installation):**
- [ ] Offenlegung-Liste: Optimole + WP Rocket automatisch eingetragen, Admin-Notiz erschienen.
- [ ] Privacy Check: Abschnitt „Offenlegung" zeigt FEHLT, solange die Datenschutzseite die Dienste nicht nennt; keine Google-Fonts-Meldung (lokal).
- [ ] „Auf der Website anzeigen" aktivieren → Shortcode auf der Datenschutzseite (DE/EN/FR) zeigt die Abschnitte; Bannerzeile erscheint in den Einstellungen.
- [ ] Nach Go-live hinter Cloudflare: Privacy Check ausführen → Cloudflare wird eingetragen.

## Meta Pixel, PYS-Einmalmigration, Cache-Purge (ab v1.0.9, ADR-43)

**Status: Release 1.0.9 veröffentlicht und API-verifiziert (2026-11-09, Asset SHA-256 `28CF0242…FAA05`, byte-identisch zum Testartefakt). Update-Test und Live-Test stehen aus — kein Vollrollout vor bestandenem Test.**

**Lokal verifiziert (Agent, 2026-11-09):**
- [x] PHP-Lint aller Dateien; PHP-Prüfungen 23/23 (Meta Pixel inkl. echtem Live-Basiscode, 6 False Positives, GA/Mailchimp-Regression, PYS-Migration, Cache-Purge zwei Fälle); Regression ADR-41/42 grün.
- [x] Browser-E2E mit rohem Meta Pixel, WP-Rocket-Runtime, PixelYourSite — **Desktop und Mobil**: Schritte 1–2 ohne Requests an facebook.net/facebook.com/googletagmanager/google-analytics, ohne `_fbp`/`_ga`/`_gid`; 3 lädt alles; 4 Widerruf → 0 Cookies/Requests.
- [x] Widerruf/`#cookie-settings` 21/21.

**Live (nach Installation des Test-ZIPs, pro Site, Desktop + Mobil):**
- [ ] Update 1.0.8 → 1.0.9 fehlerfrei, Plugin aktiv, Einstellungen erhalten.
- [ ] Danach im Quelltext: `banner.js` (auch die minifizierte Kopie unter `wp-content/cache/min/`) enthält `stopRunningTrackers` → Cache wurde geleert.
- [ ] Bestandssite mit PixelYourSite: Schalter steht nach dem Update auf EIN.
- [ ] Schritte 1/2: keine Requests an facebook.net, facebook.com, googletagmanager.com, google-analytics.com; keine Cookies `_fbp`, `_ga`, `_gid`.
- [ ] Schritt 3: GA, Meta Pixel (beide IDs), Mailchimp laden.
- [ ] Schritt 4: Widerruf über „Cookie Einstellungen" → Reload, Tracking-Cookies weg.

## WP-Rocket-Delay-JS-Fix + PixelYourSite-Gating (ab v1.0.8, ADR-41) + Mailchimp/Widerruf/`#cookie-settings` (ADR-42)

**ADR-42 lokal verifiziert (Agent, 2026-11-09):**
- [x] Mailchimp-Inline-Loader (Avada-Feld / MC4WC) und externes `mcjs`-Tag → marketing; 5 False-Positive-Fälle (MC4WC-Lokalisierung, MC4WC-Asset, `mcPixel`, MC4WP, eingebettetes Formular) unberührt; GA-Regression grün.
- [x] 4-Schritte-Test inkl. Mailchimp: 1a–2b 0 Requests; 3a/3b GA, Meta Pixel, beide Mailchimp-Loader; 4a direkt nach Widerruf 0 Tracking-Cookies; 4b 0 Requests.
- [x] Widerruf unter echtem Hostnamen: 15 Tracking-Cookies (inkl. `.domain`-Cookies `_ga`, `_fbp`, `_mcid`) vorher vorhanden, danach nur `lscc_consent`; Reload erfolgt; `ga-disable-<ID>` beim Entladen gesetzt; keine JS-Fehler.
- [x] Teil-Widerruf (nur Marketing): Marketing-Cookies weg, `_ga`/`_gid` bleiben, GA läuft weiter, Meta Pixel nicht.
- [x] `#cookie-settings`: URL-Hash, relativer, absoluter und Link auf andere Seite desselben Hosts öffnen die Einstellungen auf der aktuellen Seite, Hash bleibt nicht in der URL.

**ADR-42 live (Marcel):**
- [ ] Mailchimp: vor Consent kein `chimpstatic.com`; nach „Alle akzeptieren" Mailchimp-Popups/-Tracking wie bisher.
- [ ] Widerruf über „Cookie-Einstellungen": Seite lädt neu, Tracking-Cookies im Browser weg.
- [ ] Bestehende Links „Cookie Einstellungen" (`#cookie-settings`) öffnen den neuen Banner.

**Status: Release 1.0.8 veröffentlicht und API-verifiziert (2026-11-09, Asset SHA-256 `72DD1F58…91A3`, byte-identisch zum Testartefakt). Auto-Update-Test und Live-Runtime-Test stehen aus — kein Vollrollout vor bestandenem Test.** (Ursprünglicher Phase-1-Stand:) Lokal validiert (PHP-Lint, Pipeline-Harness mit echter WP-Rocket-Delay-JS-Klasse, 18 PYS-Modulprüfungen, Headless-Chrome-E2E auf Fixture). Live-Runtime-Proof gemäss `TESTPLAN_CONSENT_RUNTIME.md` steht aus.

**Lokal bereits verifiziert (Agent, 2026-11-09):**
- [x] PHP-Lint aller PHP-Dateien (PHP 8.3) fehlerfrei.
- [x] v1.0.7-Shield + echte WP-Rocket-Delay-JS-Klasse reproduziert den Live-Bypass zeichengenau (`data-cookie-data-rocket-type=…`); v1.0.8 → alle Tracking-Tags bleiben `type="text/plain"`, kein `data-rocket-src`.
- [x] Jede der beiden Schutzmassnahmen (Attribut-Fix, `rocket_delay_js_exclusions`) schliesst die Lücke einzeln.
- [x] JSON-LD mit `gtag(` im Inhalt bleibt unangetastet (False-Positive-Schutz).
- [x] PYS-Modul: Handle `pys` → marketing, fremde Handles unverändert, idempotent, `-after`-Inline mitgegated, pbid-Prefetch + noscript entfernt, Serverlayer verschärft nur in AJAX/wc-ajax/REST/POST, lockert nie, Seiten-Render unverändert, Version/Ablauf/Typprüfung des Cookies.
- [x] E2E-Fixture (echte WP-Rocket-Runtime, echtes `banner.js`, echtes PYS `public.js` 11.4.5): Schritte 1a–2b 0 Tracking-Requests/-Cookies; 3a/3b GA + Meta Pixel + `pys_*` aktiv; 4b nach Widerruf 0 Requests; keine JS-Fehler beim späten PYS-Start.

**Live-Test auf Testseite (Marcel, nach Installation des Test-ZIPs):**
- [ ] Update von 1.0.7 auf 1.0.8 läuft fehlerfrei, Plugin bleibt aktiv, Einstellungen erhalten, keine PHP-/JS-Fehler.
- [ ] Site mit WP Rocket „Delay JS": Schritte 1a/1b/2a/2b ohne Request an `googletagmanager.com` (vorher: Request bei erster Interaktion).
- [ ] Site mit PixelYourSite: Schalter „PixelYourSite erst nach Zustimmung zu Marketing ausführen" aktivieren; 1a–2b ohne `facebook.net`/`facebook.com`, ohne `_fbp`/`fr`/`pys_*`/`pbid`.
- [ ] „Alle akzeptieren": GA und Meta Pixel laden, Events kommen im Meta Events Manager an.
- [ ] Widerruf → Reload: wieder blockiert.
- [ ] Cloudflare Rocket Loader aktiv: Verhalten unverändert (gegatete Tags bleiben `text/plain`).
- [ ] WooCommerce: Warenkorb-Entfernen ohne Marketing-Consent erzeugt kein CAPI-Event (Meta Events Manager → Test-Events).
- [ ] Fresh-Install: `pys_consent_gating` ist EIN; Bestand: AUS bis manuell aktiviert.

**Regression:**
- [ ] CCM-Snippets, Shield (GA4/GTM/Ads), YouTube/Maps-Platzhalter, Meta Social, Privacy Check unverändert.
- [ ] Ohne WP Rocket / ohne PixelYourSite: keinerlei Verhaltensänderung.

## Google Tracking Shield — kritischer Hotfix (ab v1.0.7, ADR-40)

**Status: Runtime-Proof durch Marcel am 2026-08-06 erfolgreich abgeschlossen; Release v1.0.7 veröffentlicht. v1.0.7 ist für den produktiven Rollout freigegeben. Auto-Updates über GitHub Release sind aktiv.**

Nachfolgend der ehrliche Stand — nur explizit bestätigte Punkte sind abgehakt, alle anderen bleiben als offene Nachtest-Punkte dokumentiert (kein automatisches Abhaken ohne tatsächliche Bestätigung).

**Primärer Regressionstest — realer gemeldeter Fall:**
- [x] Update auf v1.0.7 auf der Testseite erfolgreich (bestätigt 2026-08-06).
- [x] Seitenquelltext vor Consent geprüft: Google-Tracking-Scripts werden als `type="text/plain"` ausgeliefert (bestätigt).
- [x] Netzwerk-Test (Inkognito): vor Consent keine Requests zu Google (bestätigt).
- [x] Nach „Nur notwendige": weiterhin keine Requests zu Google (bestätigt).
- [x] Nach „Alle akzeptieren": `gtag.js`/Google Analytics laden korrekt (bestätigt).
- [ ] Genau eine Initialisierung explizit im Netzwerk-Tab gezählt (nicht separat rückgemeldet).
- [ ] Zusätzlich mit GTM-Container-Snippet (`gtm.js`-Bootstrap-IIFE) getestet.
- [ ] Zusätzlich mit Google-Ads-Conversion-Snippet (`AW-…`) getestet — Kategorie marketing.

**False-Positive-Schutz:**
- [ ] Rank-Math-/JSON-LD-Strukturdatenblock explizit getestet.
- [ ] Eigenes, nicht-Google-Tracking mit `dataLayer`/„analytics" im Namen explizit getestet.

**Migration / Safe-by-Default-Ausnahme (ADR-36-Ausnahme):**
- [ ] Fresh-Install-Fall explizit getestet.
- [x] Bestandsseiten-Update-Fall: Update auf 1.0.7 erfolgreich, Schutz aktiv (siehe oben).
- [ ] Manuelles Deaktivieren + erneutes Update-Szenario (bleibt AUS) explizit getestet.
- [ ] `MCB_DISABLE_GOOGLE_SHIELD`-Konstante explizit getestet.

**Page-Cache-Kompatibilität:**
- [ ] Mit aktivem Full-Page-Cache-Plugin explizit getestet.

**Performance:**
- [ ] Ladezeit/Peak-Memory Vorher/Nachher nicht dokumentiert.
- [ ] Kein Output-Buffer-Start bei Admin/REST/AJAX nicht separat verifiziert.

**Regression (bestehende Funktionen unverändert):**
- [ ] Kontaktformular, Brevo, reCAPTCHA, YouTube, Maps, Facebook/Instagram, Privacy Check, CCM-GA4/GTM — nicht einzeln rückgemeldet.
- [ ] PHP-Warnings/JS-Fehler — nicht separat rückgemeldet.

**Entscheidung:** Marcel hat den kritischen Pfad (der ursprünglich gemeldete Compliance-Fall) als reproduziert und behoben bestätigt und Phase 2 auf dieser Basis ausdrücklich freigegeben. Die oben offenen Punkte sind kein Blocker für den Hotfix-Release, sollten aber vor einem Vollrollout auf alle ~40 Websites nachgeholt werden (siehe MASTER_HANDBUCH „PFLICHT: VOLLROLLOUT ERST NACH ERFOLGREICHEM UPDATE-TEST" — der dort geforderte Auto-Update-Test ist mit dem bestätigten Update auf 1.0.7 erfüllt).
- [ ] Kein Eingriff ins WordPress-Backend feststellbar (wp-admin lädt normal, kein Output-Buffer-Overhead spürbar).

## WPML/Polylang: sprachabhängige Privacy-/Imprint-Links (ab v1.0.6, ADR-39)

**Mehrsprachig — Ziel-URL folgt der aktiven Sprache:**
- [ ] WPML aktiv, DE/EN/FR/IT angelegt + Datenschutz-/Impressumsseiten übersetzt und verknüpft: Banner zeigt je Sprache den **übersetzten Text** UND den **Link zur Seite derselben Sprache** (EN→EN, FR→FR, IT→IT).
- [ ] Gleicher Test mit **Polylang**.
- [ ] Test mit **`privacy_url_override`/`imprint_url_override`** gesetzt (auf die DE-Seite): Override wird ebenfalls in die aktive Sprache aufgelöst.
- [ ] Test mit **WordPress-Core-Privacy-Seite** (kein Override, `wp_page_for_privacy_policy` gesetzt): folgt der aktiven Sprache.
- [ ] Test über **Auto-Detektion** des Impressums (kein Override): folgt der aktiven Sprache.

**Fallback / Robustheit:**
- [ ] Sprache **ohne** Übersetzung der Seite: Link fällt sauber auf die Originalseite zurück (kein 404, kein leerer Link).
- [ ] Override mit **externer/nicht auflösbarer URL**: Link bleibt unverändert.
- [ ] Linktexte unverändert (Übersetzung wie bisher); Banner-Layout, Consent, Widerruf unverändert.

**Einsprachig — keine Regression:**
- [ ] Site ohne WPML/Polylang: Privacy-/Imprint-Link exakt wie in 1.0.5 (Override / Core-Privacy / Detektion); keine PHP-Warnungen.

## Brevo-Erkennung + reCAPTCHA-Feinschliff (ab v1.0.5, ADR-38)

**Brevo (Detektion only):**
- [ ] Brevo-/Sendinblue-Snippet im CCM (`sib-form`, `sibforms.com`, `cdn.brevo.com`, `window.sib`, `[sibwp_form]`) → Vendor-Badge **Brevo (Sendinblue)**; Default-Kategorie-Vorschlag **Marketing**.
- [ ] Privacy Check Surface-Scan zeigt Zeile **Brevo (Sendinblue)**; Content Scan meldet Brevo-Muster.
- [ ] **Kein** automatisches Blocking, **keine** Formular-/Script-Manipulation (Brevo lädt unverändert, bis es operator-seitig via CCM gegated wird).

**reCAPTCHA (nur Erkennung/Beratung):**
- [ ] v2/v3/Enterprise-Snippet (`recaptcha/api.js`, `recaptcha/enterprise.js`, `gstatic.com/recaptcha`, `grecaptcha`, `?render=`) → Vendor **Google reCAPTCHA**.
- [ ] Privacy Check Surface- **und** Content-Scan melden reCAPTCHA mit geschärftem Hinweis (Formular-Bruch-Warnung, „MCB blockiert nicht automatisch").
- [ ] **Kein** Script wird automatisch blockiert; **kein** Formular wird manipuliert; betroffene Form-Plugins (CF7/WPForms/Fluent/Gravity/Elementor/Avada) funktionieren unverändert.

**Regression:**
- [ ] GA4/Google Ads/GTM/Meta Pixel/Mailchimp/Facebook/Instagram/Maps/YouTube unverändert; Safe-by-Default/Restore (1.0.3) unverändert; keine PHP-Warnungen; keine JS-Fehler.

## Meta Social Embeds: Facebook / Instagram (ab v1.0.4, ADR-37)

**Vendor-Trennung (Scanner / CCM-Badge):**
- [ ] Facebook-SDK-Snippet (`connect.facebook.net/…/sdk.js` + `fb-page`) → Vendor **Facebook (Social Embed)**, **nicht** Meta Pixel.
- [ ] Reines Meta Pixel (`fbevents.js` / `fbq`) → weiterhin **Meta / Facebook Pixel**, Kategorie **marketing**.
- [ ] Facebook-Post/-Video/-Livestream (`plugins/post.php|video.php`) → Facebook (Social Embed).
- [ ] Instagram-Post/-Reel (`instagram.com/p|reel/…/embed`, `instagram-media`, `embeds.js`) → **Instagram**.

**Privacy Check:**
- [ ] Surface-Scan zeigt Zeilen „Facebook (Social Embed)" und „Instagram".
- [ ] Content Scan meldet FB/IG-Embeds; Social-Feed-Plugins (Smash Balloon/Spotlight/EmbedSocial/Elfsight) erscheinen als **Info/report-only** (nicht blockiert).

**SDK-Gating (`meta_social_block` AN):**
- [ ] Vor Consent / „Nur notwendige" (Netzwerk-Monitor): **kein** Request an `connect.facebook.net`, `facebook.com`, `instagram.com`, `cdninstagram.com`; `sdk.js`/`embed(s).js` tragen `type="text/plain" data-cookie-category="external_media"`.
- [ ] **`fbevents.js` (Pixel) wird NICHT** von diesem Schalter blockiert.
- [ ] Nach „Alle akzeptieren": SDK reaktiviert, XFBML-Widgets / Instagram-Blockquotes rendern; Reload behält Consent.
- [ ] Nach Widerruf „Nur notwendige" + Reload: keine FB/IG-Last.

**Safe-by-Default:**
- [ ] **Fresh Install:** `meta_social_block` ist **EIN** (geseedet) — Social-Embeds ab Werk geschützt.
- [ ] **Bestand/Update:** `meta_social_block` wird **nicht** still aktiviert (bleibt wie zuvor / AUS).
- [ ] **Restore-Button** setzt `meta_social_block` auf EIN (Teil des recommended-Sets).

**Shortcodes:**
- [ ] `[lscc_facebook url="…/plugins/page.php?href=…"]` / `[lscc_instagram url="…/p/<id>/embed"]`: Platzhalter vor Consent, Embed nach Consent; Geometrie (width/height) erhalten.

**Regression:**
- [ ] Banner/Consent/Widerruf, GA4/Google Ads/GTM/Meta Pixel/Mailchimp, Maps/YouTube/Avada-Module, Safe-by-Default-1.0.3 unverändert; keine PHP-Warnungen; keine JS-Fehler.

## Safe by Default + Restore + Maps-Geometrie (ab v1.0.3, ADR-36)

**Fresh Install (neue Site):**
- [ ] Plugin auf frischer Site (ohne `lscc_options`) aktivieren → `lscc_options` existiert danach mit recommended Defaults.
- [ ] `avada_code_maps_block` ist **EIN**; Google Maps in einem Avada Code Block wird sofort geschützt (Platzhalter vor Consent), ohne dass etwas eingeschaltet werden musste.
- [ ] `avada_youtube_block` EIN, `youtube_remote_thumbnails` AUS, `show_legal_links` EIN, `consent_lifetime_days` 180.

**Update / Bestand (nie ungefragt):**
- [ ] Bestandsseite mit gespeicherten `lscc_options` auf 1.0.3 updaten → gespeicherte Werte **unverändert**; `avada_code_maps_block` wird **nicht** still aktiviert (bleibt wie zuvor / AUS).
- [ ] Re-Aktivierung einer Bestandsseite überschreibt nichts (Werte bleiben).

**Restore-Button:**
- [ ] Oben auf der Einstellungsseite sichtbar: „Empfohlene Datenschutzeinstellungen wiederherstellen", mit Bestätigungsdialog.
- [ ] Klick setzt **nur** `avada_youtube_block`, `avada_code_maps_block`, `youtube_remote_thumbnails`, `show_legal_links`, `consent_lifetime_days`.
- [ ] **Unverändert** nach Restore: Texte, Farben, Design-Preset, Avada-Farbimport, Datenschutz-/Impressum-URLs, Reopen-Position/Offsets, Consent-Code-Snippets, Besucher-Consents, Avada-Auto-Sync-Entscheidung, `avada_maps_block`, `yotu_consent_gating`.
- [ ] Erfolg-Notice erscheint; ohne Klick passiert nichts (kein Auto-Run).

**Maps-Geometrie:**
- [ ] Code-Block-Karte `width="100%" height="450"`, Option AN: Platzhalter vor Consent ist ~450px hoch (nicht fullscreen/zu hoch).
- [ ] Nach „Alle akzeptieren": geladene Karte ebenfalls ~450px.
- [ ] Nach Widerruf „Nur notwendige" + Reload: Platzhalter wieder ~450px.
- [ ] `[lscc_google_map]` **ohne** width/height → unverändert 16:9 (keine Regression); `fusion_map`-Platzhalter unverändert 16:9.

**Regression:**
- [ ] Banner / Alle akzeptieren / Nur notwendige / Widerruf funktionieren; GA4/Google Ads/Mailchimp unverändert; keine PHP-Warnungen; keine JS-Fehler.

## Google Maps in Avada Code Blocks gaten (ab v1.0.2, ADR-35)

Voraussetzung: Avada-Seite mit einem **Code Block**, der ein rohes Google-Maps-Embed-iframe (`<iframe src="https://www.google.com/maps/embed?…">`) enthält.

**Option AUS (Default):**
- [ ] Verhalten unverändert: das rohe Maps-iframe bleibt im Quelltext, Karte lädt wie bisher; keine Bestands-/Inhaltsänderung.

**Option AN („Google Maps in Avada Code Blocks blockieren"):**
- [ ] **Vor Consent / „Nur notwendige" (Quelltext + Netzwerk, Hard-Reload):** **kein** `google.com/maps/embed`-iframe im HTML; stattdessen MCB-Platzhalter mit „Externe Medien akzeptieren".
- [ ] **„Alle akzeptieren":** Karte wird geladen.
- [ ] **Widerruf auf „Nur notwendige" + Reload:** Karte wird **nicht** mehr geladen, Platzhalter erscheint.

**Eng gescopt / kein Schaden:**
- [ ] Code Block mit Karte **plus** weiterem Inhalt (Text/zweites iframe/Script) → **unverändert** (Avada rendert; kein Inhaltsverlust).
- [ ] YouTube-/Vimeo-/Nicht-Maps-iframes in Code Blocks → **unverändert**.

**Scanner:**
- [ ] Privacy Check → Content Scan: Trefferzeile „Google Maps (Avada Code Block)" erscheint; Risiko **kritisch** bei Option AUS, **info/blockiert** bei Option AN; Edit-Link funktioniert.

**Regression:**
- [ ] `[lscc_google_map]` funktioniert weiterhin; `fusion_map`-Gating (`avada_maps_block`) funktioniert weiterhin.
- [ ] GA4 / Google Ads / Mailchimp / Meta / GTM unverändert; keine PHP-Warnungen; keine JS-Fehler in der Konsole.

## Vendor-Erkennung Google Ads + Mailchimp (ab v1.0.1)

**Google Ads (Conversion Tracking / Remarketing):**
- [ ] Conversion-Snippet (gtag `id=AW-…` + `gtag('event','conversion',{'send_to':'AW-…'})`) → Vendor-Badge „Erkannt: Google Ads" (**nicht** GA4).
- [ ] Remarketing-Tag (`google_conversion_id` / `googleadservices.com` / `googleads.g.doubleclick.net`) → „Erkannt: Google Ads".
- [ ] Privacy-Check „Drittanbieter-Oberfläche": Zeile **Google Ads** mit Status/Empfehlung „Kategorie Marketing".
- [ ] Privacy-Check „Muster-Schnellprüfung": kritische Zeile „Google Ads (Conversion Tracking / Remarketing) erkannt."
- [ ] Neu hinzugefügtes Google-Ads-Snippet → Default-Kategorie-Vorschlag **Marketing**.

**GA4-Regression (darf nicht brechen):**
- [ ] Reines GA4-Snippet (gtag `id=G-…`) → weiterhin „Erkannt: Google Analytics 4"; Default-Vorschlag Statistik.

**Mailchimp:**
- [ ] Snippet mit `chimpstatic.com` / `list-manage.com` → Vendor-Badge „Erkannt: Mailchimp".
- [ ] Privacy-Check-Oberfläche + Muster-Schnellprüfung zeigen Mailchimp.
- [ ] Neu hinzugefügtes Mailchimp-Snippet → Default-Kategorie-Vorschlag **Marketing**.

**Bestandsschutz:**
- [ ] Bestehendes Snippet (mit gespeicherter `id`) behält seine Kategorie auch nach erneutem Speichern (keine Auto-Umkategorisierung).
- [ ] Meta Pixel / GTM unverändert korrekt erkannt.

## Compliance vor DE/CH-Livegang (nächstes Arbeitspaket, ab 2026-06-22)

Vor dem Livegang müssen alle Tracking-/Consent-Integrationen erkannt, klassifiziert und consent-gesteuert sein (Scanner / Blockierung / Consent Mode / echte Live-Site-Validierung).

**Priorität 1 (Pflicht vor Livegang):**
- [ ] Google Analytics 4 erkannt + vor Consent blockiert
- [ ] Google Tag Manager erkannt + vor Consent blockiert
- [ ] Meta Pixel erkannt + vor Consent blockiert
- [ ] YouTube Embeds gegated
- [ ] Google Maps gegated
- [ ] Google Ads / Conversion Tracking / Remarketing erkannt + blockiert

**Priorität 2:**
- [ ] Hotjar
- [ ] Microsoft Clarity
- [ ] LinkedIn Insight
- [ ] TikTok Pixel

**Priorität 3:**
- [ ] HubSpot, Brevo/Sendinblue, Mailchimp, Calendly, Vimeo, Typeform, Trustpilot, weitere Drittanbieter

## Release-Artefakte / Ablageort für Test-ZIPs (verbindlich)

- [ ] Test-ZIP wird im **Überordner des Repositories** abgelegt: `G:\Cookie Banner Plugin\` — **nicht** im Repo-Ordner `macs-cookie-banner\`.
- [ ] Liegen ältere ZIPs bereits im Parent-Ordner, wird die neue ZIP **im selben Ordner** erstellt.
- [ ] Dateiname-Schema: `macs-cookie-banner-v<VERSION>-test.zip`.
- [ ] Top-Level-Ordner im ZIP: `macs-cookie-banner/` (WordPress-installierbar).
- [ ] ZIP-Inhalt gegen Positivliste prüfen (nur Laufzeit-Dateien, siehe Sektion „ZIP-Inhalt gegen Positivliste prüfen“, ab v1.1.1).
- [ ] Kein automatisches Ausweichen auf andere Orte; Ablageort nur per ausdrücklicher Auftraggeber-Anweisung änderbar. Details siehe `MASTER_HANDBUCH.md`, Sektion „Release-Artefakte / Ablageort für Test-ZIPs".

## Auto-Sync-Entscheidung erzwungen bei Aktivierung/Update (ab v0.5.13, ADR-33)

- [ ] **Aktivierung:** Plugin auf Avada-Site neu aktivieren → unmittelbar danach landet man auf der Einstellungsseite mit der Entscheidungsfrage (Ja/Nein).
- [ ] **Update:** Bestehende Installation (entschieden noch nicht/zurückgesetzt) auf 0.5.13 updaten → beim nächsten Admin-Aufruf erzwungener Redirect zur Frage.
- [ ] Frage ist **nicht** schließbar und bleibt auf jeder Admin-Seite sichtbar, bis entschieden.
- [ ] Kein Redirect-Loop; man kann weiterhin zur Plugins-Seite (Deaktivieren möglich).
- [ ] Kein Redirect bei AJAX, `admin-post.php`, POST oder Bulk-Aktivierung.
- [ ] „Ja"/„Nein" → Entscheidung gespeichert; Frage erscheint **nie wieder** (auch nach Reload/erneutem Update derselben Version).
- [ ] Nicht-Avada-Site: keine Frage, kein Redirect.
- [ ] Checkbox „… automatisch synchronisieren" und „Jetzt synchronisieren" unverändert vorhanden.

## Avada Auto-Sync (ab v0.5.12, ADR-32)

**Erstabfrage:**
- [ ] Frische Site mit aktivem Avada, noch keine Entscheidung → Admin-Notice „Avada wurde erkannt … automatisch synchronisieren?" mit Ja/Nein erscheint.
- [ ] „Ja" → Auto-Sync EIN, Banner-Farben sofort = Avada Primary Color; Notice verschwindet dauerhaft.
- [ ] „Nein" → Auto-Sync AUS, keine Farbänderung; Notice verschwindet dauerhaft.
- [ ] Nach Entscheidung erscheint die Erstabfrage nicht erneut (auch nach Reload/Update).

**Einstellung (Avada-Integration):**
- [ ] Checkbox „Banner-Farben automatisch mit Avada synchronisieren" spiegelt den gespeicherten Zustand; „Einstellung speichern" persistiert.
- [ ] „Jetzt synchronisieren" übernimmt die aktuelle Primary Color sofort (manuell, unabhängig vom Schalter).

**Verhalten:**
- [ ] Auto-Sync EIN: Avada Primary Color ändern → nächster Admin-Seitenaufruf übernimmt die neue Farbe automatisch (Cache-Reset greift).
- [ ] Auto-Sync AUS: Avada Primary Color ändern → Banner-Farben bleiben unverändert.
- [ ] **Regel:** Bei AUS überschreibt nichts (auch kein Update) die manuell gesetzten Bannerfarben.
- [ ] Primary als Global Color `var(--awb-colorX)` + Auto-Sync EIN: Status-Hinweis „… einmal Jetzt synchronisieren" (Server kann var nicht auflösen); manueller Button übernimmt sie.
- [ ] Keine Änderung an Consent/Locale/Scanner/CCM/Updater/Presets/Importlogik.

## Sichtbarer Button folgt Primary Color in allen Presets (ab v0.5.11, ADR-31)

- [ ] **Classic** (Default): nach „Avada-Farben übernehmen" trägt der **Reopen-Button** sichtbar die Primary Color (Füllung + Rahmen), Text lesbar (Auto-Kontrast).
- [ ] **Classic**: der Shortcode-Button `[simple_cookie_settings]` (`.lscc-settings-button`) trägt ebenfalls die Primary Color.
- [ ] **Modern** und **Premium**: unverändert korrekt (Primary-Füllung, Outline/Glow).
- [ ] Primary-Button im Banner-Panel (`.lscc__button--primary`) unverändert in Primary Color.
- [ ] Kein Frontend-Debug-Kasten sichtbar (0.5.10-debug3 entfernt); keine Admin-Debug-Notice (0.5.10-debug2 entfernt).
- [ ] Keine Änderung an Consent/Locale/Scanner/CCM/Updater/Avada-Import/Cache-Reset.

## Avada-Farbe: ausschließlich Primary Color (ab v0.5.10, ADR-30)

- [ ] Avada Primary Color = direkter Hex (z. B. `#2ecc4e`). Klick „Avada-Farben übernehmen" → Banner-Primärbutton + Rahmen = **`#2ecc4e`** (nicht der alte/Palette-Wert).
- [ ] Avada Primary Color = Global Color `var(--awb-colorX)` → übernommen wird **deren** aktueller Wert (Browser-Auflösung der **Primary**-Variable), nicht eine andere Palette-Position.
- [ ] `accent_color`/`link_color`/`button_gradient_top_color` zeigen **andere** Farben/Global Colors → werden **ignoriert**; nur `primary_color` zählt.
- [ ] Primary Color als `rgb()/rgba()` → wird zu Hex übernommen.
- [ ] Kein Debug-Notice mehr sichtbar (`0.5.9-debug` entfernt).
- [ ] Keine Änderung an Consent/Locale/Reopen/Presets/Frontend/Cache-Reset/Speicherung.

## Avada-Farbe: Fusion-Cache-Reset nach Import (ab v0.5.9, ADR-29)

- [ ] Avada aktiv, Markenfarbe ≠ Banner-Default. Klick „Avada-Farben übernehmen".
- [ ] Banner zeigt **sofort** die neue Farbe — **ohne** Ctrl+F5 / manuelles Avada-Cache-Leeren.
- [ ] Admin-Notice erscheint: „Avada-Farben übernommen. Fusion/Avada Cache wurde automatisch geleert."
- [ ] Debug-Notice (falls aktiv) zeigt `CACHE_RESET: geleert (Fusion/Avada API)`.
- [ ] Theme **ohne** Fusion-Cache-API (Nicht-Avada / fehlende Funktion): Import speichert Farbe, **kein** Fehler; Notice fällt auf Standardtext zurück (`mcb_cache=0`).
- [ ] Keine Änderung an Consent/Locale/Reopen/Presets/Frontend; Resolver-Logik unverändert.

## Locale „einmal pro Sprache" + sichtbare Outline + Position prominent (ab v0.5.5)

**Locale (Banner nur einmal pro Sprache):**
- [ ] Consent auf **DE** speichern → auf **EN** wechseln: Banner erscheint **einmal** auf Englisch.
- [ ] EN speichern/schliessen → zurück auf **DE**: Banner erscheint **nicht** erneut.
- [ ] Erneut auf **EN**: Banner erscheint **nicht** erneut.
- [ ] Neue Sprache **FR** (erstmals): Banner erscheint **einmal**.
- [ ] localStorage-Key `mcb_consent_locales_seen` enthält die bestätigten Locales (z. B. `["de_CH","en_US","fr_FR"]`); `lscc_consent`/`MCB_CONSENT_VERSION` unverändert.
- [ ] Bestehender 0.5.4-Consent (Key `mcb_consent_locale`) wird migriert → kein doppeltes Wiedererscheinen.

**Reopen-Button weiße Outline:**
- [ ] **Modern/Premium:** Primary-Hintergrund sichtbar **und** weiße 1px-Outline **klar erkennbar** (auch auf hellen/dunklen Markenfarben); Text lesbar; Hover dezent (Outline bleibt); Mobile ok. Classic unverändert.

**Position prominent:**
- [ ] Admin → „Einstellungen": in der Sektion **„Darstellung"** steht direkt ein Dropdown **„Cookie-Einstellungen-Button Position"** mit Hinweis Chat/WhatsApp → unten links.
- [ ] **Nur ein** Positions-Dropdown (kein doppeltes); „Floating-Button — Feinjustierung" enthält nur die Offsets.
- [ ] Alle Positionen funktionieren (bottom/top-right/-left, hidden); gespeicherte Position bleibt nach Update erhalten (keine Rücksetzung, ADR-27).

## Locale-aware Anzeige + Reopen-Markenfarbe + X-Dismiss (ab v0.5.4)

**Sprachwechsel (alle vorhandenen Locales: de_CH, en_US, fr_FR, it_IT, tr_TR, hu_HU):**
- [ ] Consent auf **Deutsch** speichern → auf **Englisch** wechseln: Banner erscheint **erneut auf Englisch**; gespeicherte Auswahl bleibt erhalten (Häkchen vorausgewählt).
- [ ] Speichern/Schliessen → **Reload (Sprache bleibt Englisch):** Banner erscheint **nicht** erneut.
- [ ] Erneuter Wechsel zurück auf Deutsch → Banner erscheint erneut auf Deutsch; Auswahl bleibt.
- [ ] **Kein** Re-Consent, **kein** gelöschter Consent/Cookie/localStorage, `MCB_CONSENT_VERSION` unverändert (`2`).
- [ ] Bestehender Consent ohne gespeicherte Locale (Erstkontakt nach Update) → **kein** erzwungenes Wiedererscheinen.

**Reopen-/Cookie-Einstellungs-Button Markenfarbe:**
- [ ] **Classic:** unverändert/dezent.
- [ ] **Modern/Premium:** Button trägt **sichtbar die Markenfarbe** (Primary-Hintergrund), Text lesbar (Auto-Kontrast), 1px-weisse Outline, dezenter Schatten + Hover; nach **Avada-Farbimport** tragen Haupt- und Reopen-Button dieselbe Farbe.
- [ ] Kein Glass/Transparenz/Blur/Neon/Animation; Popup-Hintergrund unverändert; Button bleibt lesbar; Mobile ok.

**Temporärer X-Dismiss:**
- [ ] „×" im Reopen-Button sichtbar (Desktop + Mobile); Klick blendet den Button **sofort** aus.
- [ ] Klick auf „×" öffnet **nicht** das Consent-Modal (Interception ok).
- [ ] **Kein** Consent-/Cookie-/Einstellungs-Eingriff; nach **Reload** erscheint der Button wieder.
- [ ] X-Dismiss ≠ `hidden`-Option (letztere bleibt dauerhaft über Plugin-Einstellung).

**reopen_position (Regressionsprüfung, ab v0.5.0 unverändert):**
- [ ] Alle Positionen funktionieren: bottom-right/-left, top-right/-left, hidden.
- [ ] Gespeicherte Position bleibt nach Update unverändert (keine Rücksetzung auf Default); ADR-27.

## Lokalisierung Banner-Texte + Premium-Reopen (ab v0.5.3)

- [ ] **DE-Seite:** Banner **vollständig Deutsch** — Titel „Cookie-Einstellungen", Beschreibung, „Alle akzeptieren"/„Nur notwendige"/„Auswahl speichern", Reopen-Button „Cookie-Einstellungen", Kategorien, Hinweise. **Kein** englischer Resttext.
- [ ] **EN/FR/IT/TR/HU-Seite:** jeweils vollständig in der Sprache; kein Mix, kein englischer Fallback (sofern Übersetzung existiert).
- [ ] **Reopen-Button** folgt der aktiven Sprache (DE „Cookie-Einstellungen", FR „Paramètres des cookies", IT „Impostazioni dei cookie", EN „Cookie settings").
- [ ] **Operator-Override bleibt:** ein im Admin individuell geänderter Text wird **nicht** überschrieben und erscheint wie eingegeben; WPML/Polylang-String-Translation hat weiterhin Vorrang.
- [ ] Frisch gespeicherte Einstellungen (Admin in Operator-Sprache) führen **nicht** mehr zu fixiertem Banner-Text.
- [ ] **Sprachdateien:** `languages/` enthält de_CH/en_US/fr_FR/it_IT/tr_TR/hu_HU (je .po+.mo) + .pot; `.mo` aus `.po` kompiliert (konsistent).
- [ ] **Premium-Preset:** Reopen-Button mit dezentem 1px-Markenrand, Radius und Glow passend zum Banner; Hover dezent; **kein** Glass/Transparenz/Blur; Popup-Hintergrund unverändert.
- [ ] Consent/Scanner/Privacy/CCM/Updater/Cookies/Storage/Shortcodes unverändert.

## Design-Presets (ab v0.5.2)

- [ ] Plugin aktiviert/aktualisiert ohne PHP-Fehler; Bestands-`lscc_options` unverändert (Default-Preset `classic`).
- [ ] Admin → „Einstellungen" zeigt Sektion „Darstellung" mit Dropdown „Design-Preset" (Classic/Modern/Premium) + Hinweis „Presets verändern keine Farben".
- [ ] **Classic (Default):** Banner sieht **identisch** zur bisherigen Version aus (keine optische Änderung) — Desktop **und** Mobile.
- [ ] **Modern:** größere Radien, mehr Luft, Pill-Buttons, weicherer Schatten; auf Mobile **kein** Overflow / kein abgeschnittener Text (kompaktes Basis-Padding bleibt < 761 px).
- [ ] **Premium:** stärkere Elevation, Glow am Hauptbutton in der **Markenfarbe** (folgt manueller Farbe bzw. Avada-Import); Titel kräftiger.
- [ ] Preset-Wechsel ändert **keine Farben** (Hintergrund/Text/Buttons/Border-Farbwerte unverändert; nur Form/Schatten/Abstände).
- [ ] Klasse `lscc--preset-<wert>` liegt an Root, Overlay, **Reopen-Button** und **Settings-Shortcode-Button** ([simple_cookie_settings] übernimmt den Preset-Look).
- [ ] Reopen-Button und `[simple_cookie_settings]` funktionieren in allen drei Presets (Öffnen/Schliessen/Widerruf).
- [ ] Cross-Browser (Chrome/Firefox/Safari) Desktop + Mobile; keine Regressionen am Consent-Verhalten.
- [ ] **ADR-27:** Update auf 0.5.2 ändert ohne Operator-Auswahl **nichts** optisch (Default `classic`).
- [ ] Consent, Scanner, Privacy Check, CCM, Auto-Update, Cookies/Storage, Shortcodes, Avada-Import unverändert.

## Avada-Farbimport (ab v0.5.1)

- [ ] Plugin aktiviert/aktualisiert ohne PHP-Fehler; Bestands-`lscc_options` unverändert (Farben/Consent bleiben).
- [ ] **Moderne Avada-Site:** in „Einstellungen → Farben" erscheint die Sektion „Avada-Farben" mit Button „Avada-Farben übernehmen".
- [ ] **Nicht-Avada-Theme:** Button/Sektion **nicht** sichtbar; keine Konsole-/PHP-Fehler.
- [ ] Klick auf „Avada-Farben übernehmen": Primärbutton **und** Rahmenfarbe = Avada-Markenfarbe; Erfolg-Notice erscheint.
- [ ] Button-Textfarbe (`primary_text_color`) ist automatisch lesbar (heller Markenton → dunkler Text, dunkler Markenton → weisser Text).
- [ ] **Prioritätskette:** `primary_color` gewinnt; bei leerem `primary_color` greift `accent_color`, dann `link_color`, zuletzt `button_gradient_top_color`.
- [ ] `var(--awb-colorN)`-Wert wird korrekt zu Hex aufgelöst (Avada Global Colors).
- [ ] **Sekundärbutton, Hintergrund, Text, Overlay bleiben unverändert** (kein Import).
- [ ] Keine auflösbare Markenfarbe → Warn-Notice „Keine Avada-Markenfarbe gefunden. Farben unverändert."; **keine** Änderung.
- [ ] **ADR-27:** Update auf 0.5.1 ändert ohne Klick **keine** Farben; kein Auto-Import, kein Live-Sync.
- [ ] Nach Import manuell anpassbar (Farbfelder editieren + „Auswahl speichern") und persistent.
- [ ] Banner-Frontend, Consent, Auto-Update, Scanner, Consent-Code-Manager unverändert.

## Reopen-Button-Position „Versteckt" (ab v0.5.0)

- [ ] Plugin aktiviert/aktualisiert ohne PHP-Fehler; Bestands-`lscc_options` unverändert (Einstellungen + Consent bleiben).
- [ ] Admin → „Floating-Button": Dropdown „Position" zeigt zusätzlich **Versteckt**.
- [ ] Positionen `Unten rechts/links`, `Oben rechts/links` verhalten sich unverändert (Reopen-Button erscheint nach Consent an der gewählten Ecke).
- [ ] **Versteckt gewählt + gespeichert:** Reopen-Button erscheint **nicht** — auch nicht nach „Alle akzeptieren"/„Nur notwendige", nicht nach Reload, nicht nach Hard-Reload.
- [ ] **DSGVO-Hinweis** erscheint in den Einstellungen, sobald `Versteckt` aktiv ist (Warnbox mit `[simple_cookie_settings]`-Empfehlung).
- [ ] Im Hidden-Modus öffnet `[simple_cookie_settings]` (z. B. im Footer) weiterhin die Consent-Einstellungen ohne Seitenreload.
- [ ] Banner-Erscheinen ohne gespeicherten Consent unverändert; Consent-Speicherung/-Gültigkeit unverändert (`lscc_consent`, `version: 2`).
- [ ] Umschalten Versteckt → eine Ecke (und zurück) funktioniert ohne Reststörung; bei unbekanntem/leerem Wert greift Default `bottom-right`.
- [ ] Kein Konsolenfehler in Chrome/Firefox; `initBanner()` läuft (Button bleibt im DOM, nur versteckt).

## Version 0.1.0

- [ ] Plugin in einer echten WordPress-Testinstallation aktivieren.
- [ ] PHP-Fehlerlog nach Aktivierung pruefen.
- [ ] Banner erscheint ohne gespeicherten Consent.
- [ ] Standardzustand ist nur notwendige Cookies.
- [ ] `type="text/plain"` mit `data-cookie-category="statistics"` bleibt vor Zustimmung blockiert.
- [ ] "Alle akzeptieren" aktiviert Statistik, Marketing und externe Medien.
- [ ] "Nur notwendige" blockiert Statistik, Marketing und externe Medien.
- [ ] Consent bleibt nach Reload erhalten.
- [ ] Widerruf ueber `[simple_cookie_settings]` funktioniert ohne Seitenreload.
- [ ] Fester Widerruf-Button oeffnet Einstellungen erneut.
- [ ] Buttons sind per Tastatur erreichbar und bedienbar.
- [ ] Fokuszustand ist sichtbar.
- [ ] ESC schliesst die Einstellungen nicht automatisch.
- [ ] Chrome testen.
- [ ] Firefox testen.
- [ ] Mobile Safari testen.
- [ ] Mobile Layout pruefen: keine abgeschnittenen Texte, kein horizontaler Overflow.
- [ ] HTTPS testen: Consent-Cookie enthaelt `Secure`.
- [ ] HTTP testen: Consent-Cookie wird ohne `Secure` gesetzt.
- [ ] Consent-Cookie enthaelt `SameSite=Lax`.
- [ ] `MCB_DEBUG` false: keine Console-Ausgaben.
- [ ] `MCB_DEBUG` true: minimale Console-Ausgaben sichtbar.
- [ ] WPML-String-Registrierung in Testumgebung pruefen.
- [ ] Polylang-String-Registrierung in Testumgebung pruefen.
- [ ] Sprachdateien bei Bedarf aus `.po` nach `.mo` kompilieren.
- [ ] Privacy Check im Admin oeffnen.
- [ ] Privacy Check mit Google Fonts auf einer Testseite pruefen.
- [ ] Privacy Check mit YouTube/Vimeo auf einer Testseite pruefen.
- [ ] Privacy Check mit Google Analytics oder Google Tag Manager auf einer Testseite pruefen.
- [ ] Privacy Check bestaetigt nur Hinweise und veraendert keine Inhalte.
- [ ] `[lscc_youtube id="..."]` zeigt vor Consent nur den Platzhalter.
- [ ] YouTube-Video laedt erst nach Zustimmung zu externen Medien.
- [ ] `[lscc_vimeo id="..."]` zeigt vor Consent nur den Platzhalter.
- [ ] Vimeo-Video laedt erst nach Zustimmung zu externen Medien.
- [ ] `[lscc_google_map url="..."]` zeigt vor Consent nur den Platzhalter.
- [ ] Google Maps laedt erst nach Zustimmung zu externen Medien.
- [ ] Consent fuer externe Medien bleibt nach Reload erhalten.
- [ ] Responsive Verhalten der Service-Komponenten pruefen.
- [ ] Settings-Modus im Banner zeigt unten nur den Button `Auswahl speichern`.
- [ ] Keine doppelten `Alle akzeptieren`- oder `Nur notwendige`-Buttons im Settings-Modus.
- [ ] Privacy Check: Button `Content Scan starten` startet einen lokalen Scan.
- [ ] Content Scan findet eine YouTube-URL in einem Testbeitrag.
- [ ] Content Scan zeigt einen funktionierenden Bearbeiten-Link auf den Beitrag.
- [ ] Content Scan veraendert keine Beitrags-Inhalte und blockiert nichts automatisch.
- [ ] Content Scan macht keine externen HTTP-Requests (Netzwerk-Monitor leer).
- [ ] Content Scan beruecksichtigt `post`, `page` und mindestens einen public Custom Post Type.
- [ ] Content Scan respektiert die Begrenzung auf 200 Inhalte.
- [ ] Overlay erscheint, wenn `Overlay aktivieren` an ist UND das Banner sichtbar ist.
- [ ] Overlay verschwindet sofort nach Consent.
- [ ] Overlay blockiert keine Klicks und keinen Scroll auf der Seite.
- [ ] `Blur aktivieren` aus: kein `backdrop-filter` aktiv; visueller Vergleich.
- [ ] `Blur-Stärke` Default 4 fühlt sich auf Mobile flüssig an (keine spürbaren Janks).
- [ ] Reopen-Button erscheint nach Consent an der gewählten Position (`bottom-right`, `bottom-left`, `top-right`, `top-left`).
- [ ] `Offset X` / `Offset Y` werden 1:1 als px angewendet.
- [ ] Auf Mobile (< 420 px) verkleinert sich der Offset automatisch auf 10 px.
- [ ] Privacy-URL = WordPress-Privacy-Policy, wenn Override leer.
- [ ] Manueller `Datenschutz-URL`-Override hat Vorrang.
- [ ] Auto-Erkennung Impressum findet typische Slugs (`impressum`, `datenschutz-und-impressum`, ...) im Admin.
- [ ] Auto-Erkennung Impressum schreibt das Ergebnis als Transient `lscc_detected_imprint_url`.
- [ ] Frontend führt keine eigenen Imprint-Lookups aus (Netzwerk- und SQL-Monitor prüfen).
- [ ] Bei identischer Datenschutz-/Impressum-URL erscheint nur ein Link „Datenschutz & Impressum".
- [ ] Keine leeren Links, wenn beide URLs fehlen.
- [ ] Im Settings-Modus sind oben `Alle akzeptieren` und `Nur notwendige` weiterhin sichtbar.
- [ ] Im Settings-Modus ist der `Einstellungen`-Button oben ausgeblendet.
- [ ] Lighthouse Performance ohne aktiviertes Plugin vs. mit aktiviertem Plugin: keine signifikante Verschlechterung auf einer leeren WordPress-Seite.
- [ ] **Fresh-Install-Test (Inkognito-Fenster, neu geöffnet):** Banner erscheint, Reopen-Button ist versteckt.
- [ ] **Upgrade-Test (Browser hatte v1-Consent aus v0.1.0 – v0.1.4):** Banner erscheint erneut, alter Consent wird durch `MCB_CONSENT_VERSION = 2` invalidiert.
- [ ] Nach „Alle akzeptieren": Banner verschwindet, Reopen-Button erscheint, `lscc_consent`-Cookie enthält `version: 2` und ein `expiresAt`.
- [ ] Ctrl+F5 / Hard-Reload löscht den gespeicherten Consent nicht.
- [ ] Plugin-Deinstallation löscht den Browser-Storage nicht (Cookie + localStorage bleiben).
- [ ] Admin-Wert `Consent-Gültigkeit (Tage)` ist clamped auf 1 – 365.
- [ ] Wenn der Admin die `Consent-Gültigkeit` von 180 auf z. B. 1 reduziert, gelten existierende Consents (älter als 1 Tag) sofort als ungültig und das Banner erscheint erneut.
- [ ] Reopen-Button ist nicht sichtbar, wenn kein gültiger Consent vorhanden ist (auch nicht bei Browser ohne JS-Init).
- [ ] Nach Aktivierung der neuen Version sind die Defaults `overlay_enabled`, `blur_enabled`, `show_legal_links` jeweils `true` — auch wenn vorher eine alte Plugin-Version installiert war.

## Avada-Google-Maps Gating (ab v0.3.2-test)

Voraussetzung: Avada-Seite mit `fusion_map`; Option „Avada-Karten … blockieren" EIN; **Avada-Privacy-Maps AUS** (nur eine Schicht).

- [ ] **Vor Consent (Netzwerk-Monitor, Hard-Reload):** kein Request an `maps.googleapis.com`. Statt der Avada-Karte erscheint der LSCC-Platzhalter mit Hinweis + „Externe Medien akzeptieren".
- [ ] Die Maps-JS-API-`<script>`-Tags tragen `type="text/plain" data-cookie-category="external_media"`.
- [ ] **Nach Zustimmung:** das Google-Maps-Embed lädt und zeigt den Standort; Reload behält den Consent.
- [ ] `fusion_map` mit `address` wird korrekt erkannt; mit `[fusion_map_marker address="…"]` wird die primäre Adresse genutzt.
- [ ] Nicht parsebare Adresse → Avada rendert die Karte normal (kein Layout-Bruch); API bleibt trotzdem via SRC-Gating geblockt (kein Pre-Consent-Google).
- [ ] `[lscc_google_map address="Bahnhofstrasse 1, Zürich"]` zeigt vor Consent Platzhalter, nach Consent die Embed-Karte.
- [ ] `[lscc_google_map url="…/maps/embed?…"]` weiterhin unverändert funktionsfähig.
- [ ] Option AUS → Avada rendert die Original-JS-Karte (reversibel).
- [ ] **Nur eine Consent-Schicht:** kein Doppel-Platzhalter mit Avada-Privacy (Avada-Privacy-Maps muss aus sein).
- [ ] Optimierungs-Plugin-Test (Delay/Combine JS) → `type="text/plain"`-Maps-API nicht umgeschrieben.

## Scanner: Drittanbieter-Oberfläche (ab v0.3.1-test)

- [ ] Privacy-Check-Seite zeigt die neue Sektion „Drittanbieter-Oberfläche" mit Tabelle (Dienst / Status / Gegated / Ungegatet / Im Consent-Code-Manager / Empfehlung).
- [ ] Ungegatetes GA-Snippet auf der Seite → Status **Ungegatet**.
- [ ] Dasselbe GA über Consent-Code-Manager gegated → Status **Verwaltet**; Cross-Ref „Im Consent-Code-Manager" = Ja.
- [ ] Gemischt (1× gegated + 1× ungegatet) → **Teilweise verwaltet**.
- [ ] GTM vorhanden → Status **Nicht prüfbar** mit Hinweis „gefeuerte Tags nicht prüfbar".
- [ ] Calendly nicht im statischen HTML → **Nicht prüfbar** (nicht fälschlich „Nicht gefunden").
- [ ] `[lscc_youtube]`-Platzhalter → YouTube **Verwaltet**; rohes YouTube-`<iframe>` → **Ungegatet**.
- [ ] Externe Google Fonts → Sonderzeile „Externe Google Fonts erkannt" + „Empfehlung: lokal hosten. Consent ersetzt kein Local Hosting."
- [ ] **Eigene Test-URL** (gleicher Host) wird geprüft; Fremd-Host wird abgelehnt (Warn-Notice, Startseite stattdessen).
- [ ] Nur ein `wp_remote_get` pro Seitenaufruf (Netzwerk/Server prüfen); kein Crawl.
- [ ] Hinweistext zur Server-Sicht-Grenze (kein JS, GTM-Tags/Unterseiten nicht erfasst) ist sichtbar.
- [ ] Muster-Schnellprüfung und Content Scan unverändert funktionsfähig.

## Consent-Code-Manager (ab v0.3.0-test)

- [ ] Admin-Submenu „Consent-Code-Manager" erscheint unter „Light Swiss Cookie Consent"; nur mit `manage_options` erreichbar.
- [ ] „+ Snippet hinzufügen" fügt per Admin-JS eine Zeile hinzu; ↑/↓/Löschen funktionieren; Speichern persistiert.
- [ ] GA4-Snippet (mit `<script>`) in Position „Head", Kategorie „Statistik" → im gerenderten `<head>` steht `<script type="text/plain" data-cookie-category="statistics" data-cookie-type="text/javascript">`.
- [ ] **Vor Statistik-Consent (Netzwerk-Monitor):** kein Request an `googletagmanager.com`/`google-analytics.com`; **nach** Zustimmung lädt gtag (externer `src` vor Inline-Config — Reihenfolge korrekt).
- [ ] GTM-Snippet: `<noscript>`-Teil ist im Output **entfernt**.
- [ ] Vendor-Badge zeigt korrekt „Erkannt: Google Analytics 4 / Google Tag Manager / Meta Pixel / Hotjar".
- [ ] Meta Pixel (Kategorie Marketing) lädt erst nach Marketing-Consent; Hotjar (Statistik) erst nach Statistik-Consent.
- [ ] Position „Body-Anfang" wird über `wp_body_open` ausgegeben; „Footer" über `wp_footer`.
- [ ] **Capability-Gate:** Nutzer ohne `unfiltered_html` (z. B. Nicht-Super-Admin im Multisite) kann keinen Roh-Code speichern → Feld verworfen + Warn-Notice.
- [ ] **Export** lädt ein JSON-Envelope (`lscc_export_version`, `data.consent_codes`); **Import** desselben Envelopes stellt die Snippets wieder her (Roundtrip).
- [ ] **Cache-Safety:** HTML mit/ohne Consent identisch (Full-Page-Cache stört nicht).
- [ ] **Optimierungs-Plugin-Test:** mit dem realen Stack (WP Rocket/Autoptimize/LiteSpeed „Delay/Combine JS") prüfen, dass `type="text/plain"`-Snippets nicht umgeschrieben/zusammengeführt werden; ggf. LSCC-Scripts ausschliessen.
- [ ] Migration: Snippet aus altem Ort (Avada Global Options) entfernt → kein Doppel-Laden (1× gegated + 1× ungegated).
- [ ] Bestehende Funktionen unverändert (Banner, Service-Komponenten, YOTU, Schnellbutton-State).

## Aktiver Consent an den Schnellbuttons (ab v0.2.4-test)

- [ ] **Erster Besuch (kein Consent):** „Alle akzeptieren" und „Nur notwendige" sind beide neutral/gleichwertig (kein Button hervorgehoben, kein „✓").
- [ ] Nach „Nur notwendige" → Dialog erneut öffnen: „Nur notwendige" ist **aktiv** (Ring + „✓"), „Alle akzeptieren" ist **inaktiv** (abgeschwächt).
- [ ] Nach „Alle akzeptieren" → erneut öffnen: „Alle akzeptieren" aktiv, „Nur notwendige" inaktiv.
- [ ] Nach individueller Auswahl (gemischt, via Checkboxen + Speichern) → beide Schnellbuttons inaktiv; Checkboxen zeigen die genaue Auswahl.
- [ ] Zustand ist **sofort beim Öffnen** sichtbar (nicht erst nach Interaktion).
- [ ] Nach Reload bleibt der aktive Zustand korrekt (aus gespeichertem Consent rekonstruiert).
- [ ] Screenreader: aktiver Button meldet `aria-pressed="true"`, inaktiver `="false"`.
- [ ] Keine Änderung an gespeichertem Consent/Verhalten durch die Anzeige (Videos/Scripts unverändert gegated).

## Consent-UI Synchronisation (ab v0.2.3-test)

Reproduktion des behobenen Bugs — in **Firefox UND Chrome** prüfen:

- [ ] „Alle akzeptieren" → „Cookie-Einstellungen" öffnen → „Nur notwendige" → speichern → **Reload** → Einstellungen erneut öffnen: alle optionalen Häkchen sind **leer** (Statistik/Marketing/Externe Medien), passend zum gespeicherten Consent.
- [ ] Umgekehrt: „Nur notwendige" → „Alle akzeptieren" → Reload → Einstellungen zeigen alle optionalen Häkchen **gesetzt**.
- [ ] Direkt nach „Alle akzeptieren" bzw. „Nur notwendige" (ohne Reload) entsprechen die Checkboxen beim nächsten Öffnen exakt der getroffenen Wahl.
- [ ] Häkchen-Zustand und tatsächliches Verhalten (Videos blockiert/frei, Scripts aktiv/inaktiv) stimmen immer überein.
- [ ] Checkboxen tragen `autocomplete="off"` (Browser stellt nach Reload keinen alten Zustand wieder her).
- [ ] „Notwendig" bleibt immer gesetzt und deaktiviert.

## YOTU Consent Gating (ab v0.2.2-test)

Test auf einer Seite mit dem Plugin „Yotuwp – Easy YouTube Embed" (Live-Referenz: `plugins.svogellisi.ch/de/`, „Podcast"-Galerie). Option „YOTU-YouTube-Galerie … blockieren" muss EIN sein.

- [ ] **Vor Consent (Netzwerk-Monitor, Hard-Reload):** kein Request an `youtube.com`, `youtube-nocookie.com`, `iframe_api`, `www-widgetapi.js` UND **kein** `i.ytimg.com`-Thumbnail.
- [ ] Über der YOTU-Galerie erscheint der Consent-Hinweis mit „Externe Medien akzeptieren"-Button.
- [ ] Die Yotu-`<script>`-Tags (`yotu-script-js`, `-extra`, `-after`) tragen `type="text/plain"` + `data-cookie-category="external_media"`.
- [ ] **Nach „Externe Medien akzeptieren" (Hinweis-Button ODER Banner):** Galerie-Thumbnails laden (jetzt von `i.ytimg.com`), Galerie wird interaktiv, Video startet beim Klick.
- [ ] Reihenfolge korrekt: keine `yotuwp is not defined`-Konsolenfehler nach Consent; Galerie vollständig funktionsfähig (Titel/Beschreibungen vorhanden).
- [ ] Reload nach Consent: Galerie funktioniert sofort, kein erneuter Hinweis.
- [ ] Mehrere Galerien auf einer Seite: jede erhält einen Hinweis und wird nach Consent aktiv.
- [ ] **Option AUS:** YOTU rendert wieder original (Thumbnails + Klick-Player ohne LSCC-Eingriff) — reversibel.
- [ ] Bestehende `[lscc_youtube]`/Avada-Gating-Videos unverändert (gleiche `external_media`-Kategorie).
- [ ] Andere gegatete Scripts (statistics/marketing `type="text/plain"`) aktivieren nach Consent weiterhin korrekt (sequenzielle Aktivierung ohne Regression).
- [ ] Coverage-Grenze prüfen: ist die Galerie per Shortcode eingebunden? (Block-/Widget-Einbindung wird von der Thumbnail-Neutralisierung nicht erfasst.)
- [ ] WordPress-Version ≥ 5.7 (Inline-Script-Gating); sonst Haupt-Script trotzdem geblockt, Inline-Teile laufen (kein Leak, evtl. Konsolen-Hinweis).

## WPML / Mehrsprachigkeit (ab v0.2.1-test)

Test auf einer echten WPML-Seite mit mindestens DE + EN (ideal zusätzlich FR/IT/TR/HU). Live-Referenz: `plugins.svogellisi.ch/de/` und `/en/`.

- [ ] **Kein Sprach-Mix mehr:** Auf der EN-Seite sind Einleitungstext UND alle Labels englisch; auf der DE-Seite alles deutsch.
- [ ] Banner-Labels folgen der aktiven Sprache: `Notwendig/Statistik/Marketing/Externe Medien` + die vier Beschreibungen.
- [ ] Die sieben editierbaren Strings folgen der aktiven Sprache (Titel, Einleitungstext, „Alle akzeptieren", „Nur notwendige", „Einstellungen", „Auswahl speichern").
- [ ] **„Cookie-Einstellungen"-Button unten rechts** (Reopen) erscheint in der aktiven Sprache (EN: „Cookie settings", FR: „Paramètres des cookies", …).
- [ ] Rechtslinks im Banner (`Datenschutz`, `Impressum`, `Datenschutz & Impressum`) sind übersetzt.
- [ ] Service-Komponenten-Platzhalter (YouTube/Vimeo/Maps Hinweistext, „Externe Medien akzeptieren") sind in der aktiven Sprache.
- [ ] **Frischer Install ohne gespeicherte Optionen:** Defaults erscheinen automatisch in der aktiven Sprache (keine deutschen Hardcodes auf EN/FR/IT/TR/HU).
- [ ] **Admin-Override greift:** Ein im Admin geänderter Text bzw. eine WPML-String-Translation-Übersetzung hat Vorrang vor dem Locale-Default.
- [ ] WPML-Sprachwechsel lädt das passende `.mo` (kategoriale Labels wechseln tatsächlich mit der Sprache — `switch_to_locale()`-Verhalten prüfen).
- [ ] Eine Sprache jenseits der sechs Bundle-Sprachen fällt sauber auf Englisch zurück (kein deutscher Resttext, kein Fatal).
- [ ] `.mo`-Dateien sind im ZIP/Install vorhanden (`languages/macs-cookie-banner-<locale>.mo`).
- [ ] Admin-Seiten (Einstellungen, Privacy Check, Avada-Inventar) erscheinen in der Operator-Sprache (deutsche Quelle) — bewusster Scope (ADR-19), kein Bug.

## Nativer LSCC-YouTube-Block (ab v0.2.0-test)

- [ ] `[lscc_youtube id="VIDEO_ID"]` zeigt vor Consent Platzhalter + Play-Button + Hinweistext + „Externe Medien akzeptieren"-Button (auch ohne Thumbnail).
- [ ] `[lscc_youtube id="https://www.youtube.com/watch?v=VIDEO_ID"]` und `id="https://youtu.be/VIDEO_ID"` werden korrekt erkannt.
- [ ] `title="..."` wird als iframe-/a11y-Titel übernommen.
- [ ] **Mit „Nur notwendige":** keine Requests an youtube.com / youtube-nocookie.com / `iframe_api` / `www-widgetapi.js`; keine youtube.com-Cookies.
- [ ] Option „YouTube-Thumbnails vor Consent laden" = AUS (Default): kein `i.ytimg.com`-Request vor Consent (lokaler Platzhalter).
- [ ] Option = AN: `i.ytimg.com`-Vorschaubild erscheint vor Consent, aber weiterhin **kein** iframe/iframe_api/youtube.com-Cookie. (Hinweis: ytimg-Bild überträgt IP an Google — bewusst.)
- [ ] `thumbnail_id` (lokal) hat Vorrang vor dem Remote-Thumbnail.
- [ ] **Mit external_media-Zustimmung:** Video lädt korrekt.
- [ ] Play-Button → Video startet nach Zustimmung automatisch (`autoplay=1`). Reiner Accept-Button → kein Autostart.
- [ ] Mehrere Videos auf einer Seite funktionieren unabhängig (eigene Autoplay-Markierung pro Komponente).
- [ ] Responsive 16:9 auf Desktop und Mobile; kein Overflow.
- [ ] Bestehende `[lscc_youtube id="..."]` / `[lscc_youtube ... thumbnail_id="..."]` weiterhin kompatibel (erhalten zusätzlich den Play-Button).
- [ ] v0.1.9-Avada-Kompatibilität unverändert (fusion_youtube weiterhin gegated, nutzt denselben Helper).

## Avada fusion_youtube Consent-Gating (ab v0.1.9-test)

- [ ] Auf Avada/Daniela-Baumann: nach „Nur notwendige" werden **keine** YouTube-Ressourcen geladen (Netzwerk-Monitor: kein `iframe_api`, kein `www-widgetapi.js`, keine youtube.com-Cookies).
- [ ] Vor Consent erscheint statt des Avada-iframes der LSCC-Platzhalter mit Hinweistext und Accept-Button.
- [ ] Kein `<iframe>` von YouTube im DOM vor Consent.
- [ ] Nach Zustimmung zu „Externe Medien" lädt das YouTube-Video; Reload behält den Consent.
- [ ] Option „Avada-YouTube … blockieren" aus → Avada rendert wieder sein Original-iframe (reversibel).
- [ ] Mehrere `fusion_youtube` auf einer Seite werden alle ersetzt.
- [ ] `fusion_youtube` mit voller URL als `id` (statt reiner ID) wird korrekt erkannt.
- [ ] Nicht parsebare/leere `id` → Avada rendert unverändert (kein Layout-Bruch, kein Fehler).
- [ ] Layout wird durch den 16:9-Platzhalter nicht sichtbar zerstört (visuelle Stichprobe Desktop + Mobile).
- [ ] Builder-Backend (Fusion Builder Bearbeitung) bleibt unverändert; Interception nur im Frontend.
- [ ] `[lscc_youtube]`-Shortcode-Videos verhalten sich unverändert (gleiche `external_media`-Kategorie).
- [ ] Kein Konflikt mit Avadas eigener Privacy-/Embed-Funktion (nur EINE Consent-Schicht aktiv).

## Avada Inventar-Scan (ab v0.1.8-test)

- [ ] Admin-Submenu „Avada Inventar-Scan" erscheint unter „Light Swiss Cookie Consent".
- [ ] Seite ist nur mit `manage_options` erreichbar; Scan startet nur per Button (Nonce-geschützt).
- [ ] **Netzwerk-Monitor während des Scans leer:** keine externen HTTP-Requests.
- [ ] **SQL/Content unverändert:** keine Schreibzugriffe, keine Beitrags-/Seitenänderung, keine Migration (vorher/nachher vergleichen).
- [ ] Verteilungstabelle zeigt Anzahl + Prozent je Typ; Summenzeile = 100 %.
- [ ] Abfangbarkeits-Matrix korrekt (YouTube/Vimeo/oEmbed = automatisch; Maps/Background/fusion_code/iframe = manuell).
- [ ] KPIs `Abdeckung_min` und `Abdeckung_max` werden berechnet (kein Division-by-zero bei 0 Embeds).
- [ ] Auf einer echten Avada-Seite werden `[fusion_youtube]` / `[fusion_vimeo]` korrekt gezählt.
- [ ] `fusion_code` mit eingebettetem YouTube/iframe wird via base64-Tiefpass als „mit Embed" erkannt.
- [ ] Background-Video (`video_url` mit YouTube/Vimeo) wird als Drittanbieter, `video_mp4/webm` als self-hosted gezählt.
- [ ] Rohe Drittanbieter-iframes werden gegen Same-Origin korrekt klassifiziert.
- [ ] Bei > 500 Inhalten erscheint der Truncation-Hinweis („Rest NICHT gemessen").
- [ ] Avada-CPTs (`fusion_tb_section` etc.) werden einbezogen, falls vorhanden; fehlende werden übersprungen.
- [ ] Bestehende Funktionen unverändert: Consent-Banner, Service-Komponenten, Privacy Check.

## Lokales Thumbnail Vimeo (ab v0.1.7-test)

- [ ] `[lscc_vimeo id="..."]` **ohne** `thumbnail_id` verhält sich exakt wie bisher (einfacher Platzhalter, kein Bild).
- [ ] `[lscc_vimeo id="..." thumbnail_id="<gültige Bild-ID>"]` zeigt vor Consent das Mediathek-Bild, grossen Play-Button, Hinweistext und „Externe Medien akzeptieren"-Button.
- [ ] **Netzwerk-Monitor vor Consent:** kein Request an `vimeo.com`, `player.vimeo.com`, `i.vimeocdn.com` oder andere externe Hosts. Thumbnail kommt nur von der eigenen Domain / Uploads.
- [ ] Klick auf Play-Button **und** Accept-Button lädt je das Vimeo-iframe; Video spielt.
- [ ] Nach Consent unverändertes iframe-Verhalten; Reload behält den Consent.
- [ ] `thumbnail_id` ungültig / kein Bild / `0` / leer → stiller Fallback auf den bisherigen Platzhalter.
- [ ] Bild füllt die 16:9-Fläche (`object-fit: cover`), kein CLS, Play-Button per Tastatur fokussierbar (`:focus-visible`).
- [ ] Mobile (< 420 px): kein Overflow, Tap-Target ausreichend.
- [ ] YouTube-Komponente weiterhin unverändert; Google Maps weiterhin ohne `thumbnail_id`.

## Lokales Thumbnail YouTube (ab v0.1.6-test)

- [ ] `[lscc_youtube id="..."]` **ohne** `thumbnail_id` verhält sich exakt wie bisher (einfacher Platzhalter, kein Bild).
- [ ] `[lscc_youtube id="..." thumbnail_id="<gültige Bild-ID>"]` zeigt vor Consent das Mediathek-Bild, einen grossen zentrierten Play-Button, den Hinweistext und den „Externe Medien akzeptieren"-Button.
- [ ] **Netzwerk-Monitor vor Consent leer in Richtung Drittanbieter:** kein Request an `youtube.com`, `youtube-nocookie.com`, `img.youtube.com`, `ytimg.com` oder Google. Das Thumbnail kommt ausschliesslich von der eigenen Domain / Uploads.
- [ ] Klick auf den **Play-Button** akzeptiert externe Medien und lädt das iframe (gleiches Verhalten wie der Accept-Button).
- [ ] Klick auf den **Accept-Button** funktioniert weiterhin.
- [ ] Nach Consent ist das iframe-Verhalten unverändert; Reload behält den Consent.
- [ ] `thumbnail_id` mit nicht existierender ID → stiller Fallback auf den bisherigen Platzhalter (kein Fehler, kein leeres Bild).
- [ ] `thumbnail_id` mit einer Attachment-ID, die **kein** Bild ist (z. B. PDF) → Fallback auf den Platzhalter.
- [ ] `thumbnail_id="0"` / leer / nicht-numerisch → Fallback auf den Platzhalter.
- [ ] Bild füllt die 16:9-Fläche (`object-fit: cover`), kein Verzerren, **kein CLS** (Dimensionen aus der Mediathek).
- [ ] Play-Button ist per Tastatur fokussierbar und hat einen sichtbaren `:focus-visible`-Outline.
- [ ] Mobile (< 420 px): Bild und Play-Button gut bedienbar, Tap-Target ausreichend gross, kein horizontaler Overflow.
- [ ] WPML/Polylang: bei übersetztem Attachment greift die sprachabhängige Mediathek-ID (sofern pro Sprache gesetzt).
- [ ] Vimeo- und Google-Maps-Komponenten sind unverändert (kein `thumbnail_id`-Support, kein visueller Regress).

## Performance / PageSpeed (ab v0.1.5-test)

Vergleichsmessung auf einer echten WordPress-Testseite. Jeder Lauf einmal **Mobile** und einmal **Desktop** in Chrome DevTools Lighthouse, Inkognito-Fenster, Cache geleert.

Szenarien:

- [ ] **A — Plugin deaktiviert** (Baseline): Werte notieren.
- [ ] **B — Plugin aktiviert, kein Consent** (Banner + ggf. Overlay sichtbar): Werte notieren.
- [ ] **C — Plugin aktiviert, Consent akzeptiert** (Banner weg, Reopen-Button sichtbar): Werte notieren.
- [ ] **D — Plugin aktiviert, Floating-Button sichtbar** (= Zustand nach Consent, Reopen-Button an gewaehlter Position): Werte notieren.

Zu notierende Kennzahlen je Szenario (Mobile + Desktop):

- [ ] Performance Score
- [ ] LCP (Largest Contentful Paint)
- [ ] CLS (Cumulative Layout Shift)
- [ ] INP bzw. TBT (Total Blocking Time)
- [ ] JS Execution Time
- [ ] Total Blocking Time
- [ ] Network Requests (Anzahl)
- [ ] Transfer Size (gesamt)

Akzeptanzkriterien (Vergleich A vs. B/C/D):

- [ ] **PageSpeed-Vergleich deaktiviert vs. aktiviert**: keine signifikante Verschlechterung des Performance Scores (Richtwert: < 3 Punkte Differenz auf leerer Seite).
- [ ] **Mobile Lighthouse** durchgefuehrt und dokumentiert.
- [ ] **Desktop Lighthouse** durchgefuehrt und dokumentiert.
- [ ] **CLS darf nicht deutlich steigen**: Banner/Overlay/Reopen-Button sind `position: fixed` und initial `hidden` → CLS-Delta soll praktisch 0 bleiben.
- [ ] **JS/TBT darf nicht relevant steigen**: banner.js laeuft im Footer, einmalige Initialisierung, keine Dauerlast nach Consent.
- [ ] **Overlay/Blur separat testen**: Szenario B einmal mit `blur_enabled = true` und einmal mit `blur_enabled = false` vergleichen; `backdrop-filter`-Blur ist nur bei sichtbarem Banner aktiv. Auf schwacher Mobile-Hardware auf Jank/Frame-Drops beim Erscheinen achten.
- [ ] Anzahl zusaetzlicher Frontend-Requests durch das Plugin bleibt bei 2 (banner.css + banner.js); Inline-CSS-Variablen und `wp_localize_script` erzeugen keine zusaetzlichen Requests.

## Nicht Teil von 0.1.0

- Auto-Scanner
- GeoIP
- Vendor-Listen
- IAB TCF
- Google-Cloud-Abhaengigkeiten
- Statistik-Dashboard
- Auto-Block-Engine
