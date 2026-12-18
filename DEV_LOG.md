# DEV LOG

## 1.6.1 - 2026-12-19 (Korrektur Layout-Sprung bei Position links)

**Auslöser:** Befund im Update-Test von 1.6.0 (siehe unten): Bei Position «unten links» meldete die Prüfung CLS durch den Knopf bis 0,0004. Quelle laut `tests/browser/cls-sources.js`: `SPAN.lscc-reopen-dismiss` während der Verwandlung. Korrektur in `banner.css` (siehe ADR-50, Nachtrag), Version 1.6.1 als eigener Commit. Geprüft: CLS durch den Knopf 0 auf unten rechts, oben rechts, oben links, unten links (je 6 Breiten), Update-Test-Website.

## 1.6.0 - Release-Status und Update-Test (2026-12-19)

**Phase 2 nach Freigabe Marcel** (über die Sitzung WEBSITE OPS weitergeleitet und hier direkt bestätigt). Produktions-ZIP (`-Kind release`) aus `b0338af` byte-identisch mit `macs-cookie-banner-v1.6.0-test.zip`. Tag `1.6.0` (annotiert) auf `b0338af`, gepusht auf den Remote mit URL `macs-cookie-banner.git`. GitHub-Release `1.6.0` veröffentlicht (kein Draft, kein Pre-Release), genau ein Asset `macs-cookie-banner.zip`, 336'154 Bytes, SHA-256 laut API `1FE15F673BC22F0CC80B087116E4132FC1FF4932B1B847221E2C68036D3BB430`, identisch mit dem öffentlich heruntergeladenen Asset. `/releases/latest` = `1.6.0`. Das Release enthält das nie separat veröffentlichte 1.5.0.

**Update-Test** auf der lokalen Testseite (WordPress 7.2, PHP 8.3, SQLite, de_CH; keine Kunden- oder Live-Website): 1.4.0 aus dem GitHub-Release installiert, Darstellung «full» ausdrücklich gespeichert, eigener Titel, Position unten links, Abstand Y 40, eigene Farbe. Ergebnis: Update unter «Aktualisierungen» gefunden; «jetzt aktualisieren» → «Aktualisiert!»; Plugin aktiv, 1.6.0; nur `reopen_style` full → hero (und `reopen_compact` mitgeführt), alle übrigen Optionen gleich; Stempel `mcb_reopen_hero_migrated` = 1.6.0; Hinweis «Neuer Standard (1.6.0)» sichtbar; Frontend `banner.js?ver=1.6.0`, `data-style="hero"`; Consent-Test 15/15; keine PHP-Meldung aus dem Plugin, keine JS-Fehler; `DEV_LOG.md` im Plugin-Ordner 404. **Befund:** CLS durch den Knopf bis 0,0004 bei Position links → 1.6.1.

## 1.6.0 - 2026-12-19 (Knopf voll beim Laden, nach 100 px Keks-Symbol, ADR-50)

**Auslöser:** Auftrag Marcel vom 2026-12-18. Stand vor Beginn: `main` = `688fced` = Remote, sauber, `latest` = 1.4.0, 1.5.0 nie veröffentlicht → 1.6.0 enthält 1.5.0.

**Rückfrage:** Wechsel immer nach 100 px oder erst nach dem Hero? → «Immer nach 100 px» (Avada `#toTop` erscheint ab 200 px Scrollweite, siehe ADR-50 Punkt 2).

**Befunde während der Arbeit:**
- Der Wechsel voll ↔ Keks erzeugte CLS 0,002–0,059 (Knopf rechts verankert, Breite ändert die linke Startecke). Lösung `direction: rtl` + gleiche Höhe; die letzte Verschiebung kam vom SVG (0,0012), erst die absolute Lage des Symbols an der verankerten Kante ergab 0. Messung pro Knoten mit `closest('.lscc-reopen')`, nicht nur über die Gesamtsumme.
- Aufgeklappter Keks überlappte Avadas `#toTop` (Bildschirmfoto) → `html.mcb-reopen-peek` blendet die Ruhen-Mitläufer kurz aus.
- Der Bannertext war auf dem Handy und auf textarmen Seiten das LCP-Element. Nur ein Einblenden ab Deckkraft exakt 0 per CSS-Animation/-Übergang nimmt ihn aus der Wertung; 10 ms genügen, auch mit 4-facher CPU-Drosselung.
- TranslatePress übersetzt `aria-label`, aber kein eigenes Datenattribut → Tooltip liest jetzt `aria-label`.
- TranslatePress legt die Wörterbuchtabellen erst beim Speichern der Einstellungen im Admin an; im Test per `check_table()` nachgeholt.
- Das Temp-Verzeichnis (frühere Testumgebung) wurde von Windows geleert; die Testumgebung liegt jetzt dauerhaft ausserhalb des Repos, die Testskripte sind in `tests/` versioniert.

**Validierung:** siehe ADR-50 und `TESTPROTOKOLL_1.6.0.md`.

## 1.5.0 - 2026-11-29 (Cookie-Symbol für alle, Consent Mode v2, GTM-Kategorie, Zählung, RUCSS, ADR-49)

**Auslöser:** Auftrag Marcel vom 2026-11-28 (neue-webseite.ch noch auf 1.1.1; RUCSS-Fehler auf neue-webseite.ch und v-smi; Werbeaufrufe bei «nur Statistik» auf zwei Kundensites, Auftrag A-2026-037). Stand vor Beginn: `main` = `13ab125` = Remote, sauber, `latest` = 1.4.0.

**Rückfragen:** siehe ADR-49 (Ruhen behalten, falls rechtlich zulässig — EDÖB-Leitfaden Ziff. 3.12.7 und Art. 7 Abs. 3 DSGVO gelesen: zulässig mit Fusszeilen-Link; Migration nur ohne gespeicherte Wahl ab 1.3.0; GTM-Kategorie im Bestand «Statistik»).

**Befunde während der Arbeit:**
- `rocket_saas_clean_all` ist ein Filter, dessen Handler `current_user_can( 'rocket_remove_unused_css' )` prüft — darum im Admin-Kontext eines Administrators, mit Stempel erst nach Erfolg.
- Die Inline-Regel des Tracking-Schutzes hätte das eigene Consent-Mode-Skript (enthält `gtag(`) gesperrt → Ausnahme per `data-mcb-consent-mode`.
- Der eingebaute PHP-Server bedient nur eine Anfrage gleichzeitig; der Datenschutz-Check (holt die eigene Startseite) wurde deshalb per WP-CLI auf der echten Startseite geprüft.
- Testanpassungen in älteren Suiten: Standardgrösse 48 → 44 px; der Pixelvergleich mit 1.1.1 weicht wegen der neuen Ebene (z-index 9990) um höchstens 1/255 in der Schattenkante ab.

**Validierung:** siehe ADR-49 und `TESTPROTOKOLL_1.5.0.md`.

## 1.4.0 - Release-Status und Update-Test (2026-11-17)

**Phase 2 laut Auftrag nach vollständig grüner Phase 1 ohne weitere Rückfrage.** Produktions-ZIP (`-Kind release`) aus `9189d78` byte-identisch mit `macs-cookie-banner-v1.4.0-test.zip` (Inhaltsprüfung bestanden, 148 Dateien). Tag `1.4.0` (annotiert, Objekt `73b13f8`) auf `9189d78`, gepusht auf den Remote mit URL `macs-cookie-banner.git`. GitHub-Release `1.4.0` veröffentlicht (kein Draft, kein Pre-Release), genau ein Asset `macs-cookie-banner.zip`, 325'800 Bytes, SHA-256 `70CA03C6CEC74666C4CB3C70D16D7BAC313923F067AD4A456FA73F685D56F829` — identisch mit dem öffentlich heruntergeladenen Asset. `/releases/latest` = `1.4.0`. Das Release enthält das nie separat veröffentlichte 1.3.0.

**Update-Test (MASTER_HANDBUCH «Vollrollout erst nach erfolgreichem Update-Test»)** auf einer lokalen Wegwerf-Testseite (WordPress 7.1.4, PHP 8.3, SQLite-Datenbank, Oberfläche de_CH; keine Kunden- oder Staging-Website): Vorversion 1.2.0 aus dem GitHub-Release installiert, eigene Einstellungen gesetzt (Titel, Position unten links, Offset Y 40, Preset Modern, Farbe). Ergebnis: Update unter «Aktualisierungen» gefunden; auf der Plugin-Seite «jetzt aktualisieren» → «Aktualisiert!»; Plugin bleibt aktiv, Version 1.4.0; Optionszeile in der Datenbank byte-gleich wie vor dem Update (kein Schreibzugriff); Einstellungsseite zeigt den Hinweis mit unveränderter Darstellung («Beim Verlassen des Hero-Bereichs verkleinern», weil 1.2.0 die Verkleinerung bei Neuinstallation geseedet hatte) und «Am Seitenende ausblenden» an; Frontend lädt `banner.js?ver=1.4.0`, eigener Titel und Position erhalten, Button ruht am Seitenende und kommt bei Mausbewegung zurück. Keine JS-Fehler aus dem Plugin, keine PHP-Meldung aus dem Plugin. Umgebungsmeldungen ohne Plugin-Bezug: 404 der automatischen `favicon.ico`-Anfrage auf der Login-Seite (lokaler PHP-Server), drei PHP-Deprecated-Hinweise aus dem RSS-Widget des WordPress-Kerns (`wp-includes/widgets.php`).

**Offen:** Installation auf Websites übernimmt das jeweilige Website-Projekt (K+O: danach Teil 2 von `ko-cookie-compact.php` löschen). WP Rocket mit «Unbenutztes CSS entfernen»: einmal «Used CSS leeren».

## 1.4.0 - 2026-11-17 (Ruhen am Seitenende, ADR-48)

**Auslöser:** Auftrag Marcel (ersetzt den nie umgesetzten Prompt «Bedienelemente nicht überdecken» vom 2026-11-16). Ausgangsstand geprüft: `main` = `bf966f8` = Remote (0/0), sauber, 1.3.0 nicht getaggt, `/releases/latest` = 1.2.0. Referenz gelesen: `ko-cookie-compact.php` 1.1.0 (Teil 2) im K+O-Repository.

**Umgesetzt:** siehe ADR-48 (`initReopenRest()`, CSS-Ruhezustand, drei Optionen, Admin-Felder, Safelist, Version 1.4.0 als eigener Commit).

**Befunde während der Tests:**
- Erste Fassung (zwischengespeicherte Dokumenthöhe, `scrollY` im Scroll-Pfad) erzeugte im Performance-Trace 2–4 erzwungene Stil-Neuberechnungen aus `atEnd()` (0,2–0,4 ms), ausgelöst im `scroll`-Ereignis, wenn zuvor Hover oder der eigene Klassenwechsel den Stil verändert hatten. Lesen-vor-Schreiben allein reichte nicht. Lösung: Timer-Modell (jede Aktivität startet den Timer neu, die Endprüfung erfolgt erst beim Ablauf) → 0 erzwungene Layouts, kein ResizeObserver nötig.
- Testskript-Korrekturen: Chrome unterdrückt sehr kleine Wischbewegungen (Test wischt jetzt 80 px); auf dem Fenster hängen auch ohne Plugin-Funktion `mousemove`/`touchstart`-Listener aus der Testumgebung (Vergleich jetzt gegen dieselbe Seite mit 1.3.0); Erwartungswert beim Sanitizing eines Tag-Versuchs korrigiert.
- Hero-Variante: erzwungene Layouts aus `morph`/`shouldCompact` stammen aus ADR-46 und treten in 1.3.0 gleich auf (gemessen), nicht aus dem Ruhen.
- Ports 8765/8766 weiterhin von fremden lokalen Python-Servern belegt (nicht angefasst); Tests auf eigenen Ports.

**Nebenbefund (nur gemeldet):** Die 10-px-Mobilregel für den Button-Abstand in `banner.css` greift nie, weil die Variablen inline gesetzt sind (24/24 px auf 360–412 px).

**Validierung:** siehe ADR-48 (26 PHP + Regression, 78 Abnahmeprüfungen dreimal grün, Leistung CPU 4×, Regression 54 + 43, Consent-Regression, WP-Rocket-Pipeline).

## 1.3.0 - 2026-11-14 (Versionsnummer korrigiert)

**Entscheidung Marcel nach Phase 1:** Die drei Darstellungsvarianten (ADR-47) erscheinen als **1.3.0** statt 1.2.1, weil eine neue Einstellung nach VERSIONING.md eine MINOR-Version ist. Ebenfalls entschieden: keine Automatik für den Avada-«Nach oben»-Pfeil (Abstände bleiben individuell einstellbar); der Hinweis zum Leeren des «Used CSS» genügt. Geändert wurden nur Versionsheader, `MCB_VERSION` und Code-Kommentare (17 Zeilen, automatisch geprüft: jede Zeile unterscheidet sich nur durch die Nummer). 1.2.1 wurde nie getaggt oder veröffentlicht; das alte Test-ZIP `macs-cookie-banner-v1.2.1-test.zip` ist ungültig. Danach alle Prüfungen erneut: 63 PHP, 54 + 43 Browser, Consent-Regression 4 × 8 Schritte, WP-Rocket-Pipeline – grün.

## 1.3.0 (Arbeitsnummer 1.2.1) - 2026-11-14 (drei Darstellungsvarianten Floating-Button, ADR-47)

**Auslöser:** Auftrag Marcel: «Nur Cookie-Symbol» (neuer Standard für Neuinstallationen), «Immer vollständig», «Beim Verlassen des Hero-Bereichs verkleinern»; bestehende Websites unverändert. Stand vor Beginn: lokal = GitHub (`0e02772`, 0/0), Release 1.2.0 aktuell.

**Analyse echter Avada-Seiten (drei Kundensites, gespeicherte HTML-Proben):** `fusion-builder-row-1` steckt teils in der Header-Zeile → als Hero-Merkmal ungeeignet; Hero = erster Container in `#main .post-content` (row-1/row-2/row-4); `#sliders-container` leer; «Nach oben»-Pfeil je Site anders positioniert (`--totop_spacing_side:75px`, `--totop_spacing_bottom:30px` auf einer Site, 12 px auf der Staging-Site) → keine automatische Ausweichlogik.

**Umgesetzt:** siehe ADR-47 (`reopen_style`, `reopen_hero_auto`, Ableitung in `sanitize_options()`, Icon serverseitig, `resolveHero()`/`detectHero()`, Admin-Auswahl mit `data-mcb-style`, Hinweis nach Update, Safelist-Ergänzung, Version 1.2.1).

**Befunde während der Tests:** keine Fehler im Plugin. Testskript-Korrekturen: 1.1.1-Vergleichsseite hat kein Label-Element (Abfrage robust gemacht), Screenshot-Ausschnitt der Einstellungsseite ausserhalb des Viewports (ganzseitig), Safelist-Test zählte fest 4 Einträge. Info: Avada-Pfeil 12 px/34×34 überlappt das Icon bei Standardabstand 24/24; mit Offset Y 58 frei.

**Validierung:** 31 + 28 + 4 PHP-Prüfungen, 54 + 43 Browserprüfungen, Consent-Regression 8 Schritte Desktop + Mobil (altes und neues Markup), WP-Rocket-Pipeline – alles grün.

## 1.2.0 - Release-Status (2026-11-14)

**Phase 2 auf ausdrückliche Freigabe von Marcel** («RELEASE-FREIGABE – v1.2.0», Test-ZIP-SHA `CCEE1F04…7E60`). Vorab geprüft: Arbeitsbaum sauber, `main` = Remote mit URL `macs-cookie-banner.git` = `b3763bb` (0/0), kein Tag 1.2.0 vorhanden, keine Änderung seit dem Test-Build. Produktions-ZIP (`-Kind release`) aus `b3763bb` byte-identisch mit `macs-cookie-banner-v1.2.0-test.zip` (Inhaltsprüfung bestanden, 148 Dateien, Header und `MCB_VERSION` = 1.2.0). Tag `1.2.0` (annotiert, Objekt `ac535da`) auf `b3763bb`, gepusht. GitHub-Release `1.2.0` veröffentlicht (kein Draft, kein Pre-Release, 2026-11-13T23:03:27Z), genau ein Asset `macs-cookie-banner.zip`, 320'612 Bytes, SHA-256 `CCEE1F0416A3CAE83C02DC9FC83BD41F373CF30889BC878B7EB3742A7F2C7E60` — identisch mit dem öffentlich heruntergeladenen Asset. `/releases/latest` = `1.2.0`. PUC 5.6: liest `/releases/latest`, Version aus `tag_name` (1.2.0 > 1.1.1), `enableReleaseAssets()` ohne Filter → einziges Asset per `browser_download_url` (öffentliches Repo) → Update wird angeboten.

**Offen (Pflicht-Gate vor Vollrollout):** Update-Test auf einer Testseite mit der Vorversion (Update gefunden, läuft fehlerfrei, Plugin aktiv, Einstellungen erhalten, keine PHP-/JS-Fehler, Button unverändert, Hinweis «Neue Funktion verfügbar»). Die Funktion bleibt im Bestand aus (ADR-27). Keine Live-Website aktualisiert.

## 1.2.0 - 2026-11-14 (Reopen-Button kompakt beim Scrollen, ADR-46)

**Auslöser:** Auftrag Marcel; auf einer Avada-Site lag der «Nach oben»-Pfeil unter dem Button «Cookie-Einstellungen». Desktop-Stand vor Beginn geprüft: lokal = GitHub (`cb5d986`, 0/0), Arbeitsbaum sauber, neuestes Release 1.1.1.

**Regelprüfung (CLAUDE.md):** ADR-27 verlangt für Darstellungsänderungen Bestand unverändert + Opt-in + Hinweis → `reopen_compact` im Bestand aus, bei Neuinstallation an, Hinweis auf der Einstellungsseite. Zwei-Phasen-Release: Phase 1, kein Tag/Release ohne Freigabe.

**Umgesetzt:** siehe ADR-46 (`banner.js::initReopenCompact()`, CSS-Kompaktzustand + öffentliche Variablen, Icon/Label/`aria-label` im Markup, sieben Optionen, Admin-Abschnitt + Hinweis, RUCSS-Safelist in `wp-rocket-compat.php`, Version 1.2.0).

**Befunde während der Tests:**
- Erster Übergang lief nicht: Der Startwert wurde gesetzt, nachdem der Browser den Kompaktzustand schon berechnet hatte (48 → 175 → 48 in einem Frame). Korrigiert: Startgrösse ohne Transition festsetzen, dann Transition einschalten (FLIP); Radius mit animiert. Test prüft jetzt Zwischengrössen in beide Richtungen.
- Mögliches Flackern beim Hover (voller Button 42 px, kompakter 48 px hoch): Im ausgeklappten Zustand Mindesthöhe = Kompaktgrösse.
- WP Rocket «Unbenutztes CSS entfernen» behält nur Klassen aus dem HTML → Safelist-Filter (im Quellcode belegt). «Used CSS» wird bei Plugin-Updates nicht geleert (WP-Rocket-Doku) → Hinweis in den Einstellungen.
- Testumgebung: Port 8765/8766 waren von fremden lokalen Python-Servern belegt (nicht angefasst); Tests auf eigenen Ports.

**Validierung:** 28 + 4 PHP-Prüfungen, 43 Browserprüfungen (dreimal grün, Desktop + Mobil), Pixelvergleich Funktion aus vs. 1.1.1 = 0 abweichende Pixel, Consent-Regression 8 Schritte Desktop + Mobil, WP-Rocket-Pipeline grün.

## 1.1.1 - Release-Status (2026-11-10)

**Auf ausdrücklichen Auftrag von Marcel direkt veröffentlicht** („Release wie gewohnt als GitHub-Release“). Tag `1.1.1` (annotiert, Objekt `a782e8f`) auf Commit `3eb6b53`, Remote mit URL `macs-cookie-banner.git`, ahead/behind 0/0. GitHub-Release `1.1.1` veröffentlicht (kein Draft, kein Pre-Release, 2026-11-09T23:54:39Z), genau ein Asset `macs-cookie-banner.zip`, 315'772 Bytes, 148 Dateien, SHA-256 `0D187A59275DDB4B418D642BA723C165A5C0ECA971A060C989282DC99434F165`. Identisch mit `macs-cookie-banner-v1.1.1-test.zip` und dem öffentlich heruntergeladenen Asset. `/releases/latest` = `1.1.1`. Inhalt = Inhalt 1.1.0 ohne die 24 Entwickler-Dateien; einzige geänderte Laufzeit-Datei ist `macs-cookie-banner.php` (Versionsnummer).

**Offen:** Update auf den Websites über WordPress (nicht automatisch). Danach je Site prüfen, dass z. B. `/wp-content/plugins/macs-cookie-banner/DEV_LOG.md` 404 liefert.

## 1.1.1 - 2026-11-10 (Plugin-ZIP nur mit Laufzeit-Dateien, ADR-45)

**Auslöser:** Marcel fand auf einer Live-Site `DEV_LOG.md`, `CLAUDE.md` und weitere Entwickler-Dateien öffentlich abrufbar im Plugin-Ordner (24 Dateien, rund 570 KB, darunter eine Kunden-Domain und der Release-Ablauf).

**Ursache:** `tools/build-zip.ps1` packte alle Dateien aus `git ls-files`; `.gitattributes` hatte keine `export-ignore`-Regeln. Nachgeprüft an den heruntergeladenen Release-Assets: 1.0.5–1.0.7 je 16–17 Entwickler-Dateien, 1.0.8–1.1.0 je 24 (seit der Multi-PC-Umstellung vom 2026-09-16 inkl. `CLAUDE.md`, `MULTI_PC_SETUP.md`, `INVENTUR_VORLAGE.md`, `tools/`). Die Kunden-Domain stand schon ab 1.0.5 im ZIP (DECISIONS/DEV_LOG/RELEASE_CHECKLIST). Keine Prüfung verglich den ZIP-Inhalt mit dem, was ins Plugin gehört; der Vergleich mit `git archive` (1.1.0) bestätigte dieselbe zu grosse Dateiliste.

**Umgesetzt:** Positivliste + Sperrliste + harte Endprüfung im Build, `export-ignore` in `.gitattributes`, Version 1.1.1 (siehe ADR-45). Doku: CHANGELOG, ADR-45, RELEASE_CHECKLIST (verbindlicher Schritt), RELEASE_GUIDE (Beschreibung korrigiert, zwei kaputte Pfade `tools\build-zip.ps1` repariert), CLAUDE.md Regel 5.

**Offen, bewusst nicht in 1.1.1 (nur Build-Fix beauftragt):** Befund aus dem Staging-Test der WPML-Site (1.1.0): `disclosure_status()` prüft nur die Seite aus `privacy_page_id()`. Die EN/FR-Übersetzungen werden nie gelesen, ein OK gilt nur für die Standardsprache. Ausserdem zählt `get_post()` auch einen unveröffentlichten Entwurf als Datenschutzseite. Vorschlag: alle Sprachversionen über `wpml_element_trid`/`wpml_get_element_translations` prüfen, Status pro Sprache ausgeben, nur `publish` zählen oder einen Hinweis zeigen. Kandidat für die nächste Version, nach Entscheidung von Marcel.

## 1.1.0 - Release-Status (2026-11-10)

**Phase 1 + 2 in einem Zug auf ausdrückliche Entscheidung von Marcel ("Direkt veröffentlichen").** Tag `1.1.0` (annotiert, Objekt `49cd39b`) auf Commit `5d4e460`, Remote mit URL `macs-cookie-banner.git`. GitHub-Release `1.1.0` veröffentlicht (kein Draft, kein Pre-Release, 2026-11-09T21:50:48Z), genau ein Asset `macs-cookie-banner.zip`, 537'196 Bytes, SHA-256 `E5A5B905411767DE29F256DF50B594805572D9A51F0600372586FA6418119592` — identisch mit `macs-cookie-banner-v1.1.0-test.zip` und dem öffentlich heruntergeladenen Asset; Inhalt byte-identisch zu `git archive 5d4e460`. `/releases/latest` = `1.1.0`. Rückweg-Kopie 1.0.9 lokal als `_BUILD_OUTPUT\macs-cookie-banner-v1.0.9-release.zip` (bzw. GitHub-Release 1.0.9).

**Offen (Pflicht-Gate vor Vollrollout):** Update-/Live-Test zuerst auf der Staging-Site (Installation durch Claude Code im Kundenprojekt). Kein Vollrollout vor bestandenem Test.

## 1.1.0 - 2026-11-10 (Offenlegung Infrastruktur-Dienste, ADR-44)

**Auslöser:** Relaunch einer Avada-/WPML-Site (Staging): WP Rocket, Optimole (Bild-CDN, IP-Adresse an Optimole), Cloudflare beim Go-live, Avada-Fonts inzwischen lokal. Die Datenschutzerklärung nannte weder Optimole noch Cloudflare. Ziel: Dienste ohne Einwilligung erkennen, führen und offenlegen.

**Rückfragen (CLAUDE.md):** Konflikt mit Regel 3 (Auto-Hinweise im Frontend), ADR-27/36 (Bestand nicht ungefragt ändern) und Zwei-Phasen-Release. Entscheidungen Marcel: Frontend erst nach Bestätigung; Bannerzeile „nicht angreifbar, nicht kaputt/langsam" → Standard AN, aber ohne Wirkung bis zur Bestätigung; Release direkt.

**Recherche (offizielle Quellen, 2026-11-10):** Cloudflare-Datenschutzerklärung + Cookie-Doku; Optimole-Datenschutzerklärung + Doku (CDN = Amazon CloudFront; IP + User-Agent pro Bildabruf); AWS-DPF-Seite; WP-Rocket-Mentions-légales. Nicht verwendet: Drittverzeichnisse (WP-Media-Adresse zunächst nur über Firmenverzeichnis gefunden, dann auf wp-rocket.me bestätigt). Quellen als Kommentar im Register.

**Umgesetzt:** siehe ADR-44 (`includes/infra-services.php`, Privacy-Check-Abschnitt „Offenlegung", Header aus dem bestehenden Request, Admin-Seite „Offenlegung", Shortcode, Bannerzeile + CSS `.lscc__infra`, Version 1.1.0). Doku: ADR-44, CLAUDE.md (Regel 3 präzisiert), CODE_MAP, CHANGELOG, RELEASE_CHECKLIST, TESTPLAN, README, MASTER_HANDBUCH (additiv).

**Validierung:** 46 Prüfungen grün (37 Modul + 9 Save-Handler) (ein Testfehler beim Fall „Plugin deaktiviert" war ein falscher Erwartungswert — die Seite hatte den Dienst im letzten Seiten-Scan noch gesehen; Test präzisiert, Verhalten wie entworfen). Erkennung auf echten Antworten (Staging: `server: nginx`, 20× `.i.optimole.com`, keine Google Fonts → Optimole; Cloudflare-Site → Optimole + Cloudflare). Bannerzeile Desktop/Mobil sichtgeprüft (Abstand zum Button nachgebessert). Regression ADR-41/42/43 + Consent-Test grün.

## 1.0.9 - Release-Status (2026-11-09)

**Phase 2 auf ausdrückliche Freigabe von Marcel durchgeführt.** Tag `1.0.9` (annotiert, Objekt `8dc5668`) auf Commit `efc4bbc`, gepusht auf den Remote mit URL `macs-cookie-banner.git`. GitHub-Release `1.0.9` veröffentlicht (kein Draft, kein Pre-Release, 2026-11-08T22:12:17Z), genau ein Asset `macs-cookie-banner.zip`, 516’099 Bytes, SHA-256 `28CF0242E30B26CE2583BF2002BA47DEC6BC90CA577848119E0EC828C18FAA05` — byte-identisch zum freigegebenen Testartefakt `macs-cookie-banner-v1.0.9-test.zip` (reproduzierbares `-Kind release`-Build und öffentlich heruntergeladenes Asset geprüft). Öffentliche API: `/releases/tags/1.0.9` draft=false, `/releases/latest` = `1.0.9`. PUC: Version aus `tag_name`, Drafts/Pre-Releases übersprungen, einziges ZIP-Asset → Update 1.0.8 → 1.0.9 wird angeboten. Rückweg-Kopie 1.0.8 lokal als `_BUILD_OUTPUT\macs-cookie-banner-v1.0.8-release.zip` gesichert (bzw. Release-Asset 1.0.8 auf GitHub).

**Offen (Pflicht-Gate vor Vollrollout):** Update-Test und Live-Runtime-Test zuerst auf der WooCommerce-Site (Meta Pixel, PixelYourSite, Mailchimp, GA, Cache-Bereinigung, Widerruf), Desktop + Mobil. Kein Vollrollout vor bestandenem Test.

## 1.0.9 - 2026-11-09 (Meta Pixel, PYS-Einmalmigration, Cache-Purge, ADR-43)

**Auslöser:** Live-Test eines separaten Agenten nach dem Update auf 1.0.8: zwei Sites in Ordnung, die WooCommerce-Site nicht (Meta Pixel `fbevents.js`, `signals/config` für zwei Pixel-IDs, `_fbp` vor Consent). Auftrag u. a.: PYS zuverlässig blockieren, `nowprocket` + `data-cfasync="false"` auf gegateten Skripten und Banner, Cache-Leeren bei Aktivierung/Update, Desktop- + Mobil-Test.

**Root Cause (Live-HTML + eigene Live-Messung, Desktop + Mobil):**
1. PYS-Schalter auf der Bestandsinstallation AUS (planmässig nach ADR-41) → `pys-js` ungegated, pbid-Prefetch ausgeliefert.
2. Zweites Meta Pixel als von Hand eingefügter Block „Meta Pixel Code" im `<head>` (eigene ID, eigener Basiscode + `<noscript>`-Bild) — von PYS unabhängig.
3. Zwei Sites lieferten nach dem Update ein minifiziertes `banner.js` von vor 1.0.8 aus `wp-content/cache/min/` aus (Widerruf ohne Reload/Cookie-Löschung gemessen); `rocket_clean_domain()` leert Minify-Dateien nicht.
4. Geprüft und verworfen: `nowprocket` (in WP Rocket nur URL-Parameter), `data-cfasync` auf gegateten Tags (Rocket Loader lässt `text/plain` nachweislich unberührt), Ausnahme von `banner.js` aus Delay JS/Rocket Loader (Reihenfolgerisiko jQuery → Entscheidung Marcel: nicht ausnehmen). `pys-version-script` = nur `console.log`.

**Live-Vorher-Messung 1.0.8 (Desktop und Mobil identisch):**

| Site | 1 Erstbesuch / 2 „Nur notwendige" | 3 „Alle akzeptieren" | 4 Widerruf |
|---|---|---|---|
| WooCommerce-Site | `fbevents.js`, `signals/config` ×2, `facebook.com/tr`, admin-ajax pbid; Cookies `_fbp`, `fr`, `pbid`, 8× `pys_*` — **Fehler** | + `gtag/js`, `g/collect`, `_ga`, `_ga_<ID>` | kein Reload, Cookies bleiben (alter minifizierter `banner.js`) — **Fehler** |
| Site A (frisch installiert) | 0 Requests, 0 Cookies ✔ | `gtag/js`, `g/collect`, `_ga`, `_ga_<ID>` ✔ | Reload, Cookies weg, 0 Requests ✔ |
| Site C | 0 Requests, 0 Cookies ✔ | `gtag/js`, `g/collect`, `_ga`, `_ga_<ID>` ✔ | kein Reload, `_ga` bleibt (alter minifizierter `banner.js`) — **Fehler** |

**Umgesetzt:** siehe ADR-43 (Shield Meta Pixel + Layer C, `maybe_migrate_pys_gating()`, `includes/cache-purge.php` inkl. `rocket_clean_minify()`, Admin-Texte, Testwerkzeug Mobil-Modus). Version 1.0.9. Doku: ADR-43, CLAUDE.md (dritte Ausnahme Regel 1, neue Regel 7), CODE_MAP, CHANGELOG, RELEASE_CHECKLIST, RELEASE_GUIDE (Abschnitt 7 Cache), TESTPLAN, MASTER_HANDBUCH (additiv).

**Validierung (lokal):** siehe ADR-43 — PHP 23/23, Regression grün, E2E Desktop + Mobil grün, Widerruf/Hash 21/21.

## 1.0.8 - Release-Status (2026-11-09)

**Phase 2 auf ausdrückliche Freigabe von Marcel durchgeführt.** Tag `1.0.8` (annotiert, Objekt `08f45d1`) auf Commit `4716da1`, gepusht auf den Remote mit URL `macs-cookie-banner.git`. GitHub-Release `1.0.8` veröffentlicht (kein Draft, kein Pre-Release, 2026-11-08T21:07:59Z), genau ein Asset `macs-cookie-banner.zip`, 506’847 Bytes, SHA-256 `72DD1F589396D81745BFDFF4A454A15E0FC29BFBFCCDEB9CB173F36B21CC91A3` — byte-identisch zum freigegebenen Testartefakt `macs-cookie-banner-v1.0.8-test.zip` (das reproduzierbare `-Kind release`-Build ergab denselben Hash; zusätzlich das öffentlich heruntergeladene Asset geprüft). ZIP-Inhalt byte-identisch zu `git archive 4716da1`, 170 Einträge, Top-Level `macs-cookie-banner/`, keine Secrets. Öffentliche API: `/releases/tags/1.0.8` draft=false, `/releases/latest` = `1.0.8`. PUC: kein Asset-Namensfilter, Drafts/Pre-Releases werden übersprungen, Version aus `tag_name` → Update 1.0.7 → 1.0.8 wird angeboten.

**Offen (Pflicht-Gate vor Vollrollout):** Auto-Update-Test auf den ersten Sites und Live-Runtime-Test gemäss `TESTPLAN_CONSENT_RUNTIME.md` (wird von einem separaten Agenten nach den Updates durchgeführt). Kein Vollrollout vor bestandenem Test.

## 1.0.8 (Fortsetzung) - 2026-11-09 (Mailchimp, Widerruf-Härtung, `#cookie-settings`, ADR-42)

**Auslöser:** Prüfung des ersten 1.0.8-Stands durch Marcel/ChatGPT: v1.0.8 erst freigeben, wenn auch Mailchimp blockiert ist, der Widerruf zuverlässig wirkt und `#cookie-settings` im Plugin unterstützt wird (statt seitenspezifischer JS-Brücke). Architekturfragen gemäss CLAUDE.md zurückgefragt; Entscheidung Marcel: Mailchimp **quellenunabhängig**, Cookie-Löschung mit **fester kleiner Liste**.

**Quellenanalyse Mailchimp (Live-HTML):** Footer-Loader direkt nach dem Banner im `wp_footer` = „Mailchimp for WooCommerce" `add_inline_footer_script()`; Head-Loader mit **anderer** Connected-Site-ID direkt nach Avadas Custom-CSS = von Hand eingefügtes Theme-Codefeld. Das Pixel-Skript von MC4WC trackt nur bei geladenem MC.js → kein eigenes Gating nötig.

**Umgesetzt:** Shield `classify()` + `MAILCHIMP_NEEDLE`; Admin-Abschnitt „Tracking-Schutz (GA4 / GTM / Google Ads / Mailchimp)"; `banner.js`: `stopRunningTrackers()`, `cleanupCategoryCookies()`, Reload bei Widerruf, Nachbereinigung beim Init, `bindSettingsHash()`/`isSettingsHash()`/`clearSettingsHash()`. Doku: ADR-42 (+ Nachtrag ADR-41), CLAUDE.md Regel 1 (zweite Ausnahme) + neue Regel 6, CODE_MAP, CHANGELOG, RELEASE_CHECKLIST, TESTPLAN (4a–4d), MASTER_HANDBUCH (additiv).

**Validierung (lokal):** PHP-Lint grün; Mailchimp-PHP-Prüfungen 8/8 (inkl. 5 False Positives); Pipeline-/PYS-Regression grün; E2E unter echtem Hostnamen `www.mcb.test` (Chrome `--host-resolver-rules`) mit `.domain`-Cookies: 21/21 (Hash beim Aufruf, drei Linkvarianten, Voll-Widerruf: 15 Tracking-Cookies → 0, Reload, `ga-disable-G-…` beim Entladen, keine Requests danach, keine JS-Fehler; Teil-Widerruf korrekt); 4-Schritte-Test mit Mailchimp: 1a–2b 0 Requests, 4a nach Widerruf 0 Cookies, 4b 0 Requests. Ein eigener Testfehler (Cookie-Muster gegen `name@domain` mit `$`-Anker → mögliche Falsch-Positive) wurde gefunden, korrigiert und der Lauf wiederholt.

## 1.0.8 - 2026-11-09 (WP-Rocket-Delay-JS-Fix + PixelYourSite-Gating, ADR-41)

**Phase 1 (Produktions-ZIP zum Test). Kein Tag, kein Release.** Auslöser: Meldung „GA lädt ohne Zustimmung (WPCode-Header) / Meta Pixel über PixelYourSite ohne Zustimmung / Rocket Loader darf Blockierung nicht aushebeln".

**Ist-Messung (Headless Chrome, 2026-11-08, drei Produktivsites, 4-Schritte-Plan inkl. Interaktionsschritt, Domains nur im Bericht):**

| Site | Befund vor Consent / nach „Nur notwendige" | Ursache |
|---|---|---|
| A — Avada, WP Rocket Delay JS, **altes functions.php-Banner** (nicht dieses Plugin) | `gtag/js` + `g/collect`, Cookies `_ga`, `_ga_<ID>` ab erster Interaktion — unabhängig von jeder Wahl | WPCode-Header-Tag wird vom Alt-Banner nicht erfasst; WP Rocket verzögert ihn nur bis zur Interaktion |
| B — WooCommerce, Cloudflare Rocket Loader, MCB 1.0.7 | GA korrekt blockiert. **Meta Pixel aktiv:** `fbevents.js`, `facebook.com/tr`, `_fbp`, `fr`, `pbid`, 8× `pys_*`, admin-ajax pbid. **Mailchimp** `chimpstatic.com` ×2 | PixelYourSite kennt MCB nicht; Mailchimp roh geechot |
| C — Avada, WP Rocket Delay JS, MCB 1.0.7 | `googletagmanager.com/gtag/js` ab erster Interaktion (kein `collect`, da Inline-Config korrekt gegated blieb) | WP-Rocket-Typerkennung (siehe unten) |

Rocket Loader (Site B): gegatete Tags bleiben `type="text/plain"`, Aktivierung nach „Alle akzeptieren" funktioniert (`gtag/js`, `g/collect`, `_ga`). **Kein Bypass.**

**Root Cause Site C (bewiesen):** WP Rocket `DelayJS\HTML::replace_scripts()` liest den Typ mit `/type\s*=\s*(["'])(?<type>.*)/iU` = erstes `type=` ohne Wortgrenze. Shield Layer A erzeugte `<script data-cookie-category="statistics" data-cookie-type="text/javascript" type="text/plain" …>` (WP_HTML_Tag_Processor serialisiert neue Attribute alphabetisch — lokal mit WP 7.1.4 nachgewiesen, Reihenfolge der `set_attribute()`-Aufrufe irrelevant). WP Rocket las `text/javascript`, machte daraus `type="text/rocketlazyloadscript" … data-cookie-data-rocket-type=… data-rocket-src=…` und führte das Tag bei Interaktion aus. Offline mit der echten WP-Rocket-Klasse zeichengenau reproduziert.

**Umgesetzt:** Shield Layer A ohne `data-cookie-type` bei Standardtyp; `includes/wp-rocket-compat.php` (neu, immer aktiv); `includes/pixelyoursite-compat.php` (neu, opt-in `pys_consent_gating`); Option in Defaults (AUS) / Recommended (EIN) / Bool-Keys / Restore-Set; Admin-Abschnitt „PixelYourSite (Meta Pixel u. a.)"; Version 1.0.8. Doku: ADR-41, CODE_MAP, CHANGELOG, RELEASE_CHECKLIST, MASTER_HANDBUCH (additiv), neu `TESTPLAN_CONSENT_RUNTIME.md` + `tools/consent-runtime-test.js`.

**Validierung (lokal, erstmals mit echter PHP-/Browser-Ausführung — portables PHP 8.3 + WP-Core-HTML-API 7.1.4 + Chrome 156 im Scratch-Verzeichnis, nicht im Repo):**
- PHP-Lint aller PHP-Dateien: fehlerfrei.
- Pipeline-Harness (Plugin-Gating → echte WP-Rocket-`delay_js()`): v1.0.7 → 2 Tracking-Tags reaktiviert (= Live-Befund C); v1.0.8 nur Attribut-Fix → 0; v1.0.7 nur Exclusion → 0; v1.0.8 komplett → 0. JSON-LD mit `gtag(`-Inhalt unberührt.
- PYS-Modul: 18/18 Prüfungen (Browser-, Raw-Output-, Server-Layer inkl. Version/Ablauf/Typ des Cookies, „lockert nie", Seiten-Render unverändert).
- E2E-Fixture (echte WP-Rocket-Runtime 2.0.5, echtes `banner.js`, echtes Banner-Markup, echtes PYS `public.js` 11.4.5, Tracking-Requests protokolliert und abgebrochen): v1.0.7 reproduziert beide Live-Fehler; v1.0.8 → 1a/1b/2a/2b 0 Requests/0 Cookies, 3a/3b GA + Meta Pixel + `pys_*` aktiv, 4b nach Widerruf 0 Requests, keine JS-Fehler.

**Offen / Entscheidung Marcel:** Mailchimp Site Tracking (Site B), Widerruf-Härtung (Reload, `ga-disable-<ID>`, Cookie-Bereinigung), Umstellung Site A auf dieses Plugin, Live-Runtime-Proof nach Installation.

## Entwicklungsinfrastruktur — Multi-PC-Faehigkeit (2026-09-16)

**Kein Plugin-Release, keine Fachlogik-Aenderung, keine Versionsanhebung.** Plugin-Version
bleibt unveraendert 1.0.7 (Header + `MCB_VERSION`). Kein Tag, kein GitHub-Release.
Betroffen ist ausschliesslich die Entwicklungsinfrastruktur.

**Ausgangslage (Audit auf dem Desktop):**

- Der Branch `main` war **39 Commits ahead** gegenueber seinem Upstream `origin/main` —
  `origin` zeigt jedoch auf das **veraltete** Repo `light-swiss-cookie-consent.git`.
  Gegenueber dem tatsaechlich aktuellen Remote `macs`
  (`macs-cookie-banner.git`) war der Stand bereits synchron (`0 0`).
  Der Tracking-Branch wurde deshalb auf den tatsaechlich gueltigen Remote umgestellt;
  das veraltete Repo wird nicht mehr beliefert. **Kein Code ging verloren.**
- Es existierte **kein** Build-/ZIP-Skript. ZIPs wurden ad hoc aus einem Snippet mit
  **fest verdrahteten `G:\`-Pfaden** im `RELEASE_GUIDE.md` erzeugt — auf einem zweiten
  Rechner nicht lauffaehig.
- Dauerhafte Claude-Projektregeln existierten **ausschliesslich** im lokalen
  Claude-Memory dieses Desktops und waeren auf einem frischen Clone komplett gefehlt.
- Die Validierungs-Erfassungsvorlage lag nur im Projekt-Root **ausserhalb** des Repositorys.

**Umgesetzt:**

- **`CLAUDE.md` (neu, versioniert):** dauerhafte Claude-Projektregeln — Vorrangs-Quelle
  und Pflicht-Lese-Reihenfolge, die fuenf bewussten Architekturregeln, Projektlayout,
  Arbeits-/Lieferregeln, Build-Regeln. Inhaltlich aus den bisherigen lokalen Memories
  uebernommen und dabei **gegen den echten v1.0.7-Code korrigiert**: Architekturregel 1
  ("keine Auto-Rewrites") benennt jetzt die bewusste, option-gesteuerte ADR-40-Ausnahme
  `google-tracking-shield.php`; die Memory-Aussage "PROJECT_BRIEF/ACTIVE_CODE_MAP/
  DECISIONS fehlen" war seit Monaten veraltet und entfaellt.
- **`MULTI_PC_SETUP.md` (neu):** verbindlicher Desktop-<->-Laptop-Ablauf, kanonisches
  Repository, Einrichtung eines neuen Rechners, Dropbox-Entscheid, Liste der bewusst
  lokal bleibenden Pfade.
- **`tools/build-zip.ps1` (neu):** rechnerunabhaengiges Verpackungsskript. Ermittelt den
  Repo-Pfad selbst (**keine** festen Laufwerksbuchstaben), liest die Version aus
  `MCB_VERSION` und **bricht bei Mismatch zum Plugin-Header ab**, nimmt strikt
  `git ls-files`, erzwingt Top-Level `macs-cookie-banner/` und Forward-Slash-Pfade
  (kein `Compress-Archive`), warnt bei unsauberem Arbeitsbaum und gibt den
  Pflichtblock **ZIP-DATEI** (absoluter Pfad, Name, Groesse, SHA-256) aus.
  Bewusst rein ASCII: Windows PowerShell 5.1 liest BOM-lose Dateien als ANSI.
  Verifiziert: 161 Dateien, 0 Backslash-Pfade, 0 Fremd-Top-Level, kein `.git/`, kein `.claude/`.
- **`INVENTUR_VORLAGE.md` (neu im Repo):** bisher nur lokal. Auf Kundendaten geprueft —
  **leere Vorlage ohne Site-Namen/URLs**, daher unbedenklich. Warnhinweis ergaenzt, dass
  **ausgefuellte** Inventuren nie ins Repository gehoeren.
- **`RELEASE_GUIDE.md`:** Schritt 4 auf das Skript umgestellt, **alle `G:\`-Pfade entfernt**;
  Klon-Befehl auf den bewusst abweichenden Zielordnernamen praezisiert.
- **`MASTER_HANDBUCH.md`:** rein additiv erweitert (Sektionen „PFLICHT: BUILD-AUSGABE
  `_BUILD_OUTPUT\`" und „PFLICHT: MULTI-PC-ENTWICKLUNG") plus Eintrag in der
  Aenderungshistorie. Die Sektion „Release-Artefakte / Ablageort fuer Test-ZIPs" (2026-06-03)
  bleibt **unveraendert** erhalten und ist lediglich als ueberholt markiert — die dortige
  Klausel erlaubt eine Aenderung des Ablageorts ausdruecklich bei Anweisung des Auftraggebers.
- **`.gitignore`:** `_BUILD_OUTPUT/` und `.claude/` ergaenzt (beide bewusst lokal).

**Beim Gegentest mit einem frischen Clone gefunden und behoben (zwei echte Multi-PC-Blocker):**

1. **Zeilenenden.** Der Desktop-Arbeitsbaum lag in LF, ein frischer Clone erhielt wegen
   `core.autocrlf=true` jedoch CRLF — jede Textdatei war im Clone groesser. Ein auf dem
   Laptop gebautes ZIP waere damit nie byte-identisch mit dem Desktop-ZIP gewesen.
   Behoben mit neuer **`.gitattributes`** (`* text=auto eol=lf`, `.mo`/Binaerformate
   explizit `binary`). Keine Renormalisierung noetig — der Index speicherte bereits LF,
   es aendert sich ausschliesslich das Checkout-Verhalten. Der Desktop-Arbeitsbaum
   enthielt zusaetzlich 14 Dateien mit CRLF und wurde einmalig neu ausgecheckt.
2. **ZIP-Zeitstempel.** Auch nach (1) unterschieden sich die ZIPs weiterhin im SHA-256:
   `CreateEntryFromFile` uebernimmt die Mtime der Arbeitskopie in jeden Eintrag, und die
   ist auf jedem Rechner anders. `tools/build-zip.ps1` setzt jetzt fuer **alle** Eintraege
   den **Commit-Zeitstempel von HEAD**. Derselbe Commit ergibt dadurch auf jedem Rechner
   dasselbe ZIP.

Ohne diese beiden Korrekturen waere die Pflichtregel „getestetes ZIP muss byte-identisch
mit dem Release-ZIP sein" (MASTER_HANDBUCH, „PFLICHT: ZWEIPHASIGER RELEASE-WORKFLOW")
ueber zwei Rechner hinweg grundsaetzlich nicht erfuellbar gewesen — und der Unterschied
waere auf dem Laptop praktisch nicht aufgefallen.

**Verifikation (durchgefuehrt, nicht angenommen):** Frischer Clone von
`macs-cookie-banner.git` in einen komplett anderen Pfad auf Laufwerk `C:`.
Ergebnis: alle Pflichtdateien vorhanden; alle 166 versionierten Dateien byte-identisch
zum Desktop; `toolsuild-zip.ps1` laeuft dort ohne Pfadanpassung; die ZIPs beider
Rechner haben denselben SHA-256 (`95CDD719A711ECC52A8C11F23BC04B61F06500800054F84E2C122D01579EFD95`).
ZIP-Struktur geprueft: 166 Eintraege, 0 Backslash-Pfade, Top-Level durchgaengig
`macs-cookie-banner/`, Hauptdatei vorhanden, kein `.git/`, kein `.claude/`,
kein `_BUILD_OUTPUT/`.

**Secret-Check:** Tracked Files gegen PAT-/OAuth-/AWS-/Slack-/OpenAI-Muster und
Private-Key-Header geprueft — keine Treffer. Keine `.env`, keine Credentials im Projekt.

**Dropbox:** nicht erforderlich — Begruendung in `MULTI_PC_SETUP.md`, Abschnitt 5.


## 1.0.7 - Release-Status (2026-08-06)

- **Runtime-Proof durch Marcel:** Update auf 1.0.7 erfolgreich; HTML-Quelltext bestätigt Google-Tracking-Scripts vor Consent als `type="text/plain"`; Netzwerk-Test (Inkognito) bestätigt keine Google-Requests vor Consent und nach „Nur notwendige"; nach „Alle akzeptieren" laden gtag.js/GA korrekt. Der ursprünglich gemeldete Compliance-Fall gilt damit als reproduziert und behoben.
- **Nicht separat rückgemeldet** (siehe `RELEASE_CHECKLIST.md` für den ehrlichen Einzelstand): GTM-Container-Test, Google-Ads-Kategorisierung, JSON-LD-False-Positive-Test, Page-Cache-Test, Performance-Zahlen, vollständige Regressionsliste (Formulare/Brevo/reCAPTCHA/YouTube/Maps/FB-IG/Privacy Check), PHP-/JS-Fehlerfreiheit. Kein Blocker für den Hotfix laut ausdrücklicher Freigabe durch Marcel; vor Vollrollout auf alle ~40 Websites nachzuholen.
- **Phase 2 durchgeführt:** Tag `1.0.7` erstellt und auf `macs` gepusht. GitHub-Release `1.0.7` veröffentlicht (nicht Draft) mit genau einem Asset `macs-cookie-banner.zip` (458'858 Bytes, SHA-256 `dbfb83507e8baa643c912480c76da0397bb59413cf79bfa07241459285498c2d`), byte-identisch mit dem in Phase 1 bereitgestellten Test-ZIP.
- **Release-Verifikation (API, PFLICHT):** `GET /releases/tags/1.0.7` → `draft: false`, `prerelease: false`, genau 1 Asset. `GET /releases/latest` → `1.0.7`. Beide Prüfungen bestanden.
- **Release-URL:** https://github.com/Thaimacky/macs-cookie-banner/releases/tag/1.0.7
- **Rollout-Freigabe durch Marcel (2026-08-06):** Runtime-Proof erfolgreich abgeschlossen. **v1.0.7 ist für den produktiven Rollout freigegeben.** **Auto-Updates über GitHub Release sind aktiv.**

## 1.0.7 - 2026-08-06 (Google Tracking Shield — kritischer Hotfix, ADR-40)

- **Ausgangslage (bewiesen, gleicher Tag dokumentiert):** Root-Cause-Analyse + Architekturstudie „Universal Tracking Protection" zeigten: `<script async src="…googletagmanager.com/gtag/js?id=…">` kann im ausgelieferten HTML erscheinen, unabhängig davon, ob Avada, Google Site Kit, Rank Math, ein Theme-Header-Feld oder Custom Code den Code einbindet. Ursache: alle bisherigen Gating-Module (`yotu-compat`, `avada-maps-compat`, `meta-social-compat`) hängen an `script_loader_tag`, das ausschliesslich über `wp_enqueue_script()` registrierte Assets sieht.
- **Scope (bewusst eng, KEIN „Universal Tracking Protection"-Rollout):** ausschliesslich eindeutig erkennbares GA4/GTM/Google Ads. Kein neues Compat-Modul entfernt/umgebaut (`avada-compat`, `avada-maps-compat`, `avada-code-compat`, `meta-social-compat`, `yotu-compat` unverändert).
- **Neues Modul `includes/google-tracking-shield.php`** (Klasse `Macs_Cookie_Banner_Google_Tracking_Shield`), opt-in via `google_tracking_shield`:
  - Output-Buffer auf `template_redirect`, nur wenn Option aktiv und `MCB_DISABLE_GOOGLE_SHIELD` nicht gesetzt. Kein Buffer-Start bei `is_admin()`/AJAX/Cron/`REST_REQUEST`/`XMLRPC_REQUEST`/`DOING_CRON`/`DOING_AJAX`/`wp_is_json_request()`/Feed/Robots/Trackback. Zusätzlicher, unabhängiger Content-Sniff im Callback (`<!doctype`/`<html`) als zweite Schutzschicht (deckt z. B. XML-Sitemaps ab).
  - **Layer A `gate_external_scripts()`** (primär): `WP_HTML_Tag_Processor` (WP-Core seit 6.2), reine Attribut-Ebene — jedes `<script>`-Opening-Tag, `src` gegen `Consent_Codes::match_vendor()` geprüft, bei `ga4`/`gtm`/`google_ads` → `type="text/plain"` + `data-cookie-category`/`data-cookie-type`. Deckt den gemeldeten Fall direkt und vollständig ab.
  - **Layer B `gate_inline_bootstraps()`** (sekundär, eng begrenzt): Tag-Grenzen-verankerte `preg_replace_callback` für reine Inline-`<script>`-Blöcke (kein `src`); gated nur, wenn der **gesamte** getrimmte Inhalt über `match_vendor()` eindeutig als `ga4`/`gtm`/`google_ads` klassifiziert — keine Blockade allein wegen „google"/„dataLayer"/„analytics"/„collect". Rewrite über das bestehende `Consent_Codes::transform_snippet()` (keine zweite Transform-Logik). Deckt zusätzlich den GTM-Container-Snippet-Fall ab (die selbstnachladende IIFE liegt als Inline-Block vor und wird komplett verhindert, bevor sie ausgeführt wird — nicht nur das dynamisch nachgeladene `gtm.js`).
  - **False-Positive-Schutz (beide Layer):** `<script>`-Tags mit explizitem, nicht-JS `type` (z. B. `application/ld+json` — Rank-Math-Strukturdaten) werden nie angefasst.
  - Reaktivierung ausschliesslich über die bestehende, unveränderte `banner.js::activateBlockedScripts()` — kein neuer Frontend-Code.
- **`includes/consent-codes.php`:** `match_vendor()`-`ga4`-Zweig um Legacy Universal Analytics erweitert (`google-analytics.com/analytics.js`, `google-analytics.com/ga.js` — war zuvor unerkannt, nötig für den im Auftrag geforderten Scope). Kategorie weiterhin `statistics`.
- **`macs-cookie-banner.php`:** neue Option `google_tracking_shield` (bool) in `get_default_options()`/`get_bool_option_keys()`; in `get_recommended_defaults()`/`get_restore_recommended_keys()` aufgenommen (Fresh-Install + Restore-Button = EIN, wie jede andere Safe-by-Default-Option). Neue Konstante `MCB_DISABLE_GOOGLE_SHIELD` (Default false, wp-config-überschreibbar, Not-Aus unabhängig von der Admin-UI). `require_once` + `init()` des neuen Moduls (nach `consent-codes.php`, da abhängig von `match_vendor()`/`transform_snippet()`/`vendor_default_category()`).
  - **ADR-36-AUSNAHME (bewusst, dokumentiert):** neue private Methode `maybe_migrate_google_shield()`, aufgerufen am Anfang von `init()` (jeder Request-Kontext, Frontend **und** Admin). Aktiviert `google_tracking_shield` bei **bestehenden** Installationen **einmalig automatisch** — anders als jede andere Safe-by-Default-Option in diesem Plugin, wo Bestand nie ungefragt verändert wird. Begründung: bewiesene, aktive Compliance-Lücke; das sonstige „nie ungefragt" würde sie auf allen Bestandsinstallationen unbegrenzt offen lassen. Gate über dedizierten Versions-Stamp `mcb_google_shield_migrated` (String-Option, einmal gesetzt → Methode läuft nie wieder). Ein Betreiber, der danach manuell deaktiviert und speichert, wird nie wieder überschrieben. Fresh-Installs unverändert über den regulären `on_activate()`-Pfad.
- **`includes/admin-page.php`:** neue Sektion „Google-Tracking-Schutz (GA4 / GTM / Google Ads)" mit Checkbox `google_tracking_shield` (Reuse `render_checkbox_field`) + Beschreibung inkl. explizitem ADR-40-Hinweis auf die einmalige Migration. „Sichere Standardwerte"-Infobox und Restore-Erfolgsmeldung um den neuen Schalter ergänzt.
- `macs-cookie-banner.php`: Version 1.0.6 → **1.0.7** (Header + `MCB_VERSION`). `MCB_CONSENT_VERSION` unverändert (Consent-Datenstruktur ändert sich nicht).
- **Validierung (kein lokaler PHP-Runtime — dokumentierte Projektkonstante):**
  - Klammer-/Klammerpaar-Balance aller vier geänderten/neuen Dateien per Skript geprüft (`{}`/`[]` exakt balanciert; die rohe `()`-Zählung zeigt in `admin-page.php`/`consent-codes.php` dieselbe Differenz wie bereits VOR dieser Änderung — bestätigt Prosa-Klammern in Doku-/UI-Text, kein neuer Fehler).
  - Logik-Trace: 1:1-Python-Port der neuen Klassifikations-/Rewrite-Regeln (`match_vendor`, `vendor_default_category`, `transform_snippet`, Layer A/B) gegen 7 Fixtures — reales Bug-Beispiel (GA4/gtag.js), GTM-Container-Snippet, Google-Ads-Snippet, JSON-LD-Negativtest, „dataLayer"-Keyword-Negativtest, Legacy-UA, Meta-Pixel/Brevo/reCAPTCHA-Negativtest. Alle 7 bestanden. **Wichtiger Vorbehalt:** Layer A nutzt in PHP real `WP_HTML_Tag_Processor` (WP-Core-Parser); der Python-Trace bildet dessen erwartetes Attribut-Rewrite-Verhalten nach, ersetzt aber keinen echten WP-Lauf.
  - Echter Browser-/Netzwerk-/Speicher-/Page-Cache-Test **nicht in dieser Umgebung möglich** (kein lokales PHP/WordPress/Browser verfügbar) — Runtime-Proof erfolgt auf echter WP-Installation gemäss `RELEASE_CHECKLIST.md`, wie bei jeder vorherigen Version dieses Projekts.
- **Nicht angefasst:** `banner.js`, Consent-Modell/-Kategorien, `MCB_CONSENT_VERSION`, Avada-Module, Meta-Social-Modul, YOTU-Modul, Consent-Code-Manager-UI/-Speicherlogik, Privacy Check, Scanner-Architektur.
- **Hinweis zur Versionierung:** ursprünglich als v1.0.6 begonnen; beim Push wurde festgestellt, dass v1.0.6 auf dem Remote bereits durch ein anderes, unabhängiges Feature (WPML/Polylang-Rechtslinks, siehe unten) belegt ist. Sauber auf v1.0.7 rebased, ADR-Nummer von 39 auf 40 verschoben; inhaltlich sonst unverändert.

## 1.0.6 - 2026-06-28 (WPML/Polylang: sprachabhängige Privacy-/Imprint-Links, ADR-39)

- **Bug (bewiesen):** Auf mehrsprachigen Sites wurden die Linktexte übersetzt (WPML String Translation / `pll__`), die **Ziel-URLs** blieben aber die deutsche Datenschutz-/Impressumsseite. Root Cause: `get_privacy_url()` gab den gespeicherten `privacy_url_override` bzw. `get_privacy_policy_url()` 1:1 aus; `get_imprint_url()` gab den `imprint_url_override` bzw. die Detektions-Transient-URL 1:1 aus — beide ohne Bezug zur aktiven Sprache. Kein Consent-/Banner-/Layout-Defekt.
- **Fix-Architektur (Auflösung beim Rendern, keine Speicherung), `macs-cookie-banner.php`:**
  - `localize_url( $url )` (privat): no-op wenn nicht mehrsprachig; sonst `url_to_postid()` → Post-ID; ID ≤ 0 (extern/nicht auflösbar) → URL unverändert; `translate_post_id()`; wenn ID unverändert → Original-URL behalten; sonst `get_permalink( $translated_id )` (Fallback Original-URL). **Keine** String-Manipulation der URL.
  - `translate_post_id( $post_id )` (privat): WPML via `apply_filters( 'wpml_object_id', $id, get_post_type($id), true )` (3. Param `true` = Original-Fallback); Polylang via `pll_get_post( $id )` (falsy → Original); ohne Plugin → Original-ID.
  - `is_multilingual()` (privat): `has_filter('wpml_object_id') || function_exists('pll_get_post')`.
  - `get_privacy_url()`: Override → `localize_url()`. **Nur wenn mehrsprachig**: Core-Privacy-Seite direkt über `get_option('wp_page_for_privacy_policy')` → `translate_post_id()` → `get_permalink()`. Einsprachig: unveränderter `get_privacy_policy_url()`-Pfad (Filter `the_privacy_policy_url` + Publish-Check bleiben erhalten).
  - `get_imprint_url()`: Override → `localize_url()`; sonst Detektions-Transient (nicht leer) → `localize_url()`.
- **Datenmodell unverändert:** keine neue Option, kein sprachabhängiges Speichern; Detektion (`lscc_detected_imprint_url`) speichert weiterhin die Original-URL, Übersetzung passiert erst beim Rendern (Frontend, `wp_footer` — Sprache zu diesem Zeitpunkt gesetzt).
- `macs-cookie-banner.php`: Version 1.0.5 → 1.0.6. `MCB_CONSENT_VERSION` unverändert. **Keine** Modul-/Hook-/Option-Änderung; Banner-Markup (Zeilen ~970–977) und Linktexte unberührt.
- **Nicht angefasst:** banner.js, Consent/Widerruf, Vendoren/Scanner, Gating-Module, Avada/GA4/Ads/GTM/Meta Pixel/FB/IG/Maps/YouTube/Safe-by-Default-1.0.3.
- **Validierung (Logik-Trace, kein lokaler PHP-Runtime):**
  - Einsprachig (`is_multilingual()` = false): `localize_url()` gibt Eingabe sofort zurück; `get_privacy_url()` nimmt unveränderten Core-Pfad → **keine Regression**.
  - WPML, EN aktiv, Override = DE-Datenschutzseite: `url_to_postid()` → DE-ID → `wpml_object_id` → EN-ID → `get_permalink()` = EN-URL. Text bleibt „Privacy Policy".
  - Polylang, FR aktiv, Core-Privacy-Seite gesetzt: `wp_page_for_privacy_policy` → `pll_get_post()` → FR-ID → FR-URL.
  - Keine Übersetzung vorhanden (z. B. IT fehlt): WPML-Filter/`pll_get_post` → Original-ID → Original-URL (sauberer Fallback, kein 404).
  - Externe/abweichende Override-URL (nicht auflösbar): `url_to_postid()` = 0 → URL unverändert.

## 1.0.5 - 2026-06-23 (Brevo-Erkennung + reCAPTCHA-Feinschliff, ADR-38)

- **Reine Detektion/Scanner — kein Gating, keine neue Option/Kategorie.**
- `includes/consent-codes.php`: `match_vendor()` neuer `brevo`-Zweig (brevo.com/sendinblue/sibautomation.com/sibforms.com/window.sib/window.brevo/sib-tracker/sib-form/sib-container/sibwp_form); `recaptcha`-Zweig erweitert (gstatic.com/recaptcha, recaptcha/api.js, recaptcha/enterprise.js; `?render=` via api.js). `vendor_labels()` „Brevo (Sendinblue)"; `vendor_default_category()` brevo→marketing.
- `includes/privacy-check.php`: Surface-Scan-Zeile `brevo` (kind script, marketing); reCAPTCHA-Surface-Note/Recommend geschärft (Formular-Bruch-Warnung, kein Auto-Block). Content-Scan-Einträge Brevo + reCAPTCHA.
- `macs-cookie-banner.php`: Version 1.0.4 → 1.0.5. `MCB_CONSENT_VERSION` unverändert. **Keine** Modul-/Option-/Hook-Änderung.
- **Nicht angefasst:** banner.js, Consent/Widerruf, Gating-Module, Form-Plugins, GA4/Ads/GTM/Meta Pixel/FB/IG/Maps/YouTube/Safe-by-Default-1.0.3.
- **Roadmap ADR-38:** reCAPTCHA Consent-on-Interaction (api.js bei Formular-Interaktion, per-Plugin, opt-in) — geplant, nicht umgesetzt.
- **Validierung (Logik-Trace, kein lokaler PHP-Runtime):** Brevo-Snippet → brevo/marketing; reCAPTCHA-Varianten (api.js/enterprise.js/gstatic/grecaptcha) → recaptcha; Content-Scan meldet beide; kein Script wird automatisch geblockt, kein Formular angefasst.

## 1.0.4 - 2026-06-23 (Meta Social Embeds: Facebook/Instagram, ADR-37)

- **Vendor-Trennung, `includes/consent-codes.php`:** `match_vendor()` → `facebook_embed` + `instagram_embed` **vor** `meta_pixel`. Social-Marker: `facebook.com/plugins/`, `connect.facebook.net`+`sdk.js`, `fbasyncinit`, `fb.init`, `\bfb-(page|post|video)\b`; `instagram.com/embed`, `platform.instagram.com`, `instagram-media`, `instgrm`. Pixel-Pfad (`fbevents.js`/`fbq`) unverändert → kein Doppelgriff. `vendor_labels()` + `vendor_default_category()` (beide → external_media) ergänzt.
- **SDK-Gating, `includes/meta-social-compat.php` (neu):** `script_loader_tag` SRC-basiert; `is_social_sdk()` = `connect.facebook.net`+`sdk.js` / `instagram.com/embed.js` / `platform.instagram.com`+`embed`. Früher Guard: `fbevents.js` wird **nie** angefasst. Rewrite auf `text/plain` + `external_media`. Reaktivierung via bestehender `activateBlockedScripts()` (kein banner.js-Eingriff). Opt-in `meta_social_block`.
- **Shortcodes, `includes/service-components.php`:** `[lscc_facebook]`/`[lscc_instagram]` (Reuse `render_component`, Geometrie-Params 1.0.3); `sanitize_facebook_url()`/`sanitize_instagram_url()` (Host-Allowlist `*.facebook.com`/`*.instagram.com`).
- **Scanner, `includes/privacy-check.php`:** `get_surface_services()` Zeilen `facebook_embed`/`instagram_embed` (kind script, SDK-Gating-Status); `get_content_scan_patterns()` FB-Social / Instagram / **Social-Feed-Plugins report-only** (Smash Balloon/Spotlight/EmbedSocial/Elfsight, risk info).
- **Safe-by-Default, `macs-cookie-banner.php`:** Option `meta_social_block` in Defaults (false=Baseline) + `get_bool_option_keys()` + **`get_recommended_defaults()`=true** + `get_restore_recommended_keys()`. `require_once`+`init()` des Moduls. Version 1.0.3 → 1.0.4. `MCB_CONSENT_VERSION` unverändert.
- **Admin, `includes/admin-page.php`:** Abschnitt „Social-Media-Embeds (Facebook / Instagram)" mit Checkbox + Hinweis (Pixel nicht betroffen; enqueued-Grenze; Feed-Plugins report-only). Restore-Beschreibung um Social-Embeds ergänzt.
- **Nicht angefasst:** banner.js, Consent-Modell, Kategorien, GA4/Ads/GTM/Meta Pixel/Mailchimp/Maps/YouTube/Avada-Module/Safe-by-Default-1.0.3. Kein iframe-Rewrite, kein Feed-Plugin-Gating.
- **Validierung (Logik-Trace, kein lokaler PHP-Runtime):** FB-SDK → facebook_embed (nicht meta_pixel); fbevents.js/fbq → meta_pixel; instagram embed/embeds.js/instagram-media → instagram_embed; SDK-Gating rewritet sdk.js/embed(s).js, nicht fbevents.js; Fresh-Install seedet meta_social_block=true, Bestand bleibt AUS.

## 1.0.3 - 2026-06-23 (Safe by Default + Restore-Button + Maps-Geometrie, ADR-36)

- **Safe-by-Default-Mechanismus (A+B), `macs-cookie-banner.php`:**
  - `get_recommended_defaults()` (sichere Werte: avada_youtube_block/avada_code_maps_block/show_legal_links=true, youtube_remote_thumbnails=false, consent_lifetime_days=180; avada_maps_block/yotu_consent_gating bewusst nicht im Set).
  - `get_baseline_fallback()` (= konservative Struktur-Defaults) → `sanitize_options()` nutzt **diesen** für fehlende Keys statt der recommended-Werte ⇒ Update kippt nichts still.
  - `on_activate()`: `add_option('lscc_options', get_recommended_defaults())` **nur** wenn Eintrag fehlt (Fresh-Install). Bestand unberührt. Aktivierung feuert nicht bei reinem Update → Bestand bleibt baseline.
  - `get_restore_recommended_keys()` (die 5 Datenschutz-/Blockier-Keys).
- **Restore-Button, `includes/admin-page.php`:** admin-post `mcb_restore_recommended` → `restore_recommended()` (manage_options + Nonce; überschreibt nur die 5 Keys mit recommended, `sanitize_options`+`update_option`, Redirect `mcb_restored=1`). Button oben auf der Seite (notice-info-Box) mit `confirm()`; Erfolg-Notice. Verändert keine Texte/Farben/URLs/Snippets/Avada-Sync.
- **Maps-Geometrie, `includes/service-components.php` + `includes/avada-code-compat.php`:**
  - Modul: `extract_single_maps_embed_src()` → `extract_maps_embed()` liefert {src,width,height,title} (+ `tag_attr()`); `intercept()` reicht width/height/title an `render_google_map()`; `content_has_code_block_map()` auf null-Check umgestellt.
  - `render_google_map()`: optionale atts `width`/`height`/`title`; `render_component()` 6. Param `$dimensions`; `build_geometry_style()`+`sanitize_css_dimension()` legen `width/max-width/height/min-height:0/aspect-ratio:auto` als Inline-Style auf `.lscc-media`. Ohne Dimensionen unverändert 16:9. Post-Consent-iframe (CSS `inset:0`) füllt Container ⇒ Originalhöhe erhalten, **kein** banner.js-Eingriff.
- `macs-cookie-banner.php`: Version 1.0.2 → 1.0.3. `MCB_CONSENT_VERSION` unverändert.
- **Validierung (Logik-Trace, kein lokaler PHP-Runtime):** Fresh → seeded recommended (code-maps EIN); Update/Bestand → baseline, kein stiller Flip; Restore → nur 5 Keys; `height="450"` → Container 450px (Platzhalter + Karte). Regression: ohne Dimensionen 16:9 unverändert; banner.js/Consent/Widerruf/Vendoren unberührt.

## 1.0.2 - 2026-06-23 (Raw-Maps-iframe im Avada Code Block gaten, ADR-35)

- **Lücke (bewiesen):** rohes `<iframe …maps/embed…>` im Avada Code Block (`fusion_code`) ist serverseitig consent-unabhängig, trägt keine MCB-Marker → `banner.js` gatet es nie (lädt bei „Nur notwendige" und nach Widerruf). Kein `banner.js`-/Consent-/Widerruf-Defekt.
- **Fix (opt-in, Default AUS, reversibel):** neues Modul `includes/avada-code-compat.php`.
  - `init()` (nur Frontend, nur bei `avada_code_maps_block`): Filter `pre_do_shortcode_tag`.
  - `intercept()` reagiert nur auf `fusion_code`; `decode_fusion_code()` (base64 oder raw HTML → nur wenn iframe enthalten); `extract_single_maps_embed_src()` gibt src **nur** zurück bei **genau einem** iframe, `google.`+`/maps/embed`, **kein** `<script>`, **kein** Rest-Inhalt (sonst ''). Ersatz via bestehender `Service_Components::render_google_map(['url'=>$src])` (re-sanitisiert URL über vorhandene Allowlist). In jedem Zweifelsfall → `$output` (Avada rendert, kein Inhaltsverlust).
  - `content_has_code_block_map()` = base64-aware Detektion für den Scanner.
- `macs-cookie-banner.php`: `require_once` + `init()` nach `avada-maps-compat`; Option `avada_code_maps_block` (Default false) in `get_default_options()` + `get_bool_option_keys()`. Version 1.0.1 → 1.0.2.
- `includes/admin-page.php`: Checkbox „Google Maps in Avada Code Blocks blockieren" + Beschreibung im Avada-Google-Maps-Block (bestehender Single-Save-Pfad über `lscc_options`/bool-keys, keine neue Save-Logik).
- `includes/privacy-check.php`: `run_content_scan()` ergänzt eigene Trefferzeile „Google Maps (Avada Code Block)" via `Avada_Code_Compat::content_has_code_block_map()` (base64-aware); Risiko/Empfehlung abhängig vom Schalter.
- **Reuse, unverändert:** `service-components.php` (`render_google_map`/`sanitize_google_maps_url`). **Nicht angefasst:** `banner.js`, Consent/Widerruf, GA4/Ads/Mailchimp/Meta/GTM, Color Sync, `fusion_map`-Logik, generische iframe-Blockade.
- **Validierung (Logik-Trace, kein lokaler PHP-Runtime):** base64-Code-Block mit Maps-iframe → Platzhalter (kein Maps-iframe im Vor-Consent-HTML); gemischter Block/Script/zweites iframe → Passthrough; Option AUS → Verhalten unverändert; verwaltete Pipeline ⇒ Widerruf+Reload entfernt Karte automatisch.

## 1.0.1 - 2026-06-22 (Vendor-Abdeckung: Google Ads + Mailchimp)

- **Scope:** drei beschlossene Punkte — Google Ads, Mailchimp, Vendor-/Scanner-Abdeckung. Additiv, RC2 (1.0.0) bleibt eingefroren.
- `includes/consent-codes.php`:
  - `match_vendor()`: neuer `google_ads`-Zweig **vor** dem GA4-Zweig (sonst Fehlklassifikation als GA4, da Ads ebenfalls `gtag()`/`gtag/js` nutzt). Erkennung: `\baw-[0-9]{6,}\b`, `google_conversion_id`, `googleadservices.com`, `googleads.g.doubleclick.net`. Plus neuer `mailchimp`-Zweig (`chimpstatic.com`/`list-manage.com`/`mailchimp`) nach Meta Pixel.
  - `vendor_labels()`: „Google Ads" + „Mailchimp" ergänzt.
  - Neuer Helfer `vendor_default_category()` (ga4/gtm→statistics, meta_pixel/google_ads/mailchimp→marketing).
  - `build_entries()`: Auto-Vorschlag der Kategorie **nur** für neu hinzugefügte Rows (leere `id`) eines erkannten Vendors, solange noch der generische Default `statistics` gesetzt ist. Bestehende Snippets (mit `id`) werden nie umkategorisiert.
- `includes/privacy-check.php`:
  - `get_surface_services()`: Zeilen `google_ads` + `mailchimp` (kind `script`, Empfehlung Kategorie Marketing). Counts laufen über das bestehende `classify_scripts()`/`match_vendor()` — keine Scanner-Architektur-Änderung.
  - `get_checks()` (Muster-Schnellprüfung): kritische Zeilen Google Ads (`googleadservices.com`/`googleads.g.doubleclick.net`/`google_conversion_id`) und Mailchimp (`chimpstatic.com`/`list-manage.com`).
- `macs-cookie-banner.php`: Version 1.0.0 → 1.0.1 (Header + `MCB_VERSION`). `MCB_CONSENT_VERSION` unverändert.
- **Nicht angefasst:** Consent Mode v2, Governance, GTM-Granularität, LinkedIn, TikTok, Clarity, HubSpot, Brevo, YouTube/Maps-oEmbed, Banner, Consent-Logik, Avada, Scanner-Architektur.
- **Validierung (Logik-Trace, kein lokaler PHP-Runtime):** Google-Ads-Conversion-/Remarketing-Snippets → `google_ads` (nicht GA4); reines GA4 (`G-…`) → `ga4`; GTM-Container → `gtm`; Meta-Pixel-Snippet → `meta_pixel`; Mailchimp-Embed/`mcjs` → `mailchimp`. `\baw-`-Wortgrenze verhindert Treffer in `raw-`/`saw-`.

## 1.0.0-rc2 - 2026-06-22 (UX-Fix Speicherweg)

- **Bug:** Auto-Sync-Checkbox nicht über „Einstellungen speichern" deaktivierbar — sie lag in eigenem Formular (`mcb_save_avada_sync`); der Haupt-Button (`mcb_save_settings`) ignorierte `mcb_avada_autosync` → Wert blieb auf altem `'on'`.
- **Fix (einheitlicher Speicherweg):**
  - `includes/admin-page.php`: separates Autosync-Formular entfernt; Checkbox als „Avada-Synchronisierung"-Zeile **ins Haupt-Formular** verschoben; `save_settings()` persistiert `mcb_avada_autosync` (gated auf `is_active()`, setzt zusätzlich `mcb_avada_sync_decided='1'`).
  - **Speichern-Button oben + unten** im Haupt-Formular (`mcb_save_top` + bestehender Bottom-Button); beide POSTen identisch an `mcb_save_settings`.
  - „Jetzt synchronisieren" (Import) bleibt eigenes Aktions-Formular.
- Auto-Sync-Logik/`maybe_auto_sync`/Aktivierungs-Trigger/Cache-Reset/Consent/Scanner unverändert. Handler `save_avada_sync()` bleibt (ungenutzt, harmlos). Version bleibt 1.0.0 (unveröffentlicht); RC2-Build.

## 1.0.0 - 2026-06-22 (Release-Kandidat)

- Umsetzung der drei beschlossenen 1.0-Restpunkte (keine neuen Features):
  - `includes/consent-codes.php`: Routing-Hinweis (notice-info) auf der CCM-Seite — Tracking über CCM, YouTube/Maps über MCB-Komponenten/Shortcodes/Avada führen.
  - `includes/privacy-check.php`: Disclaimer (notice-info) unter der Überschrift — „Risiko-Indikator, kein Compliance-Beweis"; JS/GTM/dynamisch nicht vollständig prüfbar.
  - `macs-cookie-banner.php`: Version 0.5.13 → 1.0.0 (Header + `MCB_VERSION`).
- Reine Hinweistexte, keine Logik-/Scanner-/Architekturänderung; `MCB_CONSENT_VERSION` unverändert.
- Offen als reines QA (kein Code-Blocker): Avada-Auto-Sync-Live-Bestätigung; danach Pilot-Livegang.

## Phasenabschluss Avada/Auto-Sync - 2026-06-22 (Doku)

- Abschluss der Avada-Farb-/Auto-Sync-/Debugging-Phase (v0.5.8 → v0.5.13). Debug-Residue-Scan: **keine** Reste (`mcb_primary_proof`, `mcb-fe-proof`, Runtime-Proof, MCB-AVADA-PROOF, TEMP DEBUG, debug.log/FTP/WP-CLI) im produktiven Code; verbleibende Treffer sind legitime Sync-Variablen (`$raw_primary`/`$brand`) und die gebündelte PUC-Library (Drittcode).
- Verbindliche Learnings dokumentiert (A–I) in `MASTER_HANDBUCH.md`; Prozessregeln als **ADR-34** (Root-Cause-First, kein Debug bei Marcel, Lieferformat); Compliance-Roadmap in `RELEASE_CHECKLIST.md`.
- Offizieller fachlicher Stand: Avada `primary_color` = einzige Farbquelle (ADR-30); sichtbarer Button primary-color-basiert in allen Presets (ADR-31); Auto-Sync opt-in (ADR-32) mit erzwungener Entscheidung bei Aktivierung/Update (ADR-33); Cache-Reset über Avada-API (ADR-29).
- Kein Code geändert. Nächster Fokus: DE/CH-Livegang — Tracking-/Consent-Blockierung (GA4, GTM, Meta Pixel, YouTube, Google Maps, Google Ads).

## 0.5.13-test - 2026-06-22

- **UX-Fix ADR-33:** Auto-Sync-Frage erscheint jetzt erzwungen bei Aktivierung UND Update statt passiv.
- `macs-cookie-banner.php`: `register_activation_hook(MCB_PLUGIN_FILE, [Macs_Cookie_Banner,'on_activate'])`; `on_activate()` setzt `mcb_avada_decision_pending=1`, wenn nicht entschieden.
- `includes/admin-page.php`:
  - Neue Optionen `mcb_avada_decision_pending`, `mcb_seen_version`.
  - `maybe_force_avada_decision()` (`admin_init`, Prio 1): Versions-Stamp → Upgrade-Erkennung setzt pending; bei pending+undecided+Avada einmaliger `wp_safe_redirect` auf `?page=macs-cookie-banner`, pending danach `0`. Guards: nur GET, kein AJAX/admin-post, kein `activate-multi`, nicht auf Zielseite (kein Loop), `manage_options`.
  - `save_avada_sync_decision()` + `save_avada_sync()` leeren `pending` zusätzlich.
  - Persistenter, nicht schließbarer Prompt `maybe_render_sync_decision_notice()` bleibt als Backstop.
- Checkbox + „Jetzt synchronisieren" unverändert. Version 0.5.12 → 0.5.13.
- Scope: nur Auslösung der Auto-Sync-Entscheidung. Consent/Locale/Scanner/CCM/Updater/Presets/Importlogik unberührt.

## 0.5.12-test - 2026-06-21

- **Feature Avada Auto-Sync (ADR-32).** Opt-in-Entscheidung des Betreibers; nie ungefragtes Überschreiben manueller Farben.
- `includes/admin-page.php`:
  - Optionen `mcb_avada_autosync` (`on`/`off`, Default off) + `mcb_avada_sync_decided` (`1`); Helfer `is_avada_autosync_enabled()`, `is_avada_sync_decided()`.
  - `run_avada_sync()`: server-seitig `resolve_primary(read_raw('primary_color'))`; bei Abweichung zu `primary_button_color` → `map_to_banner()` + `update_option()` + `reset_caches()`. Status synced/nochange/unresolved/inactive. **Nutzt** die bestehenden Helfer, ändert `import_avada_colors()` nicht.
  - `maybe_auto_sync()` auf `admin_init` (nur `manage_options`, nur wenn autosync on) → garantiert: AUS = nie automatische Änderung.
  - Erstabfrage `maybe_render_sync_decision_notice()` (`admin_notices`, wenn aktiv & nicht entschieden) mit Ja/Nein-Form; Handler `save_avada_sync_decision()` + Checkbox-Handler `save_avada_sync()` (admin-post), beide setzen `decided=1`, bei „on" sofort `run_avada_sync()`.
  - UI im Abschnitt „Avada-Integration": Checkbox + „Einstellung speichern" + „Jetzt synchronisieren" (= bestehender Import, Label geändert). Ergebnis-Notices über `?mcb_sync=`.
- Version 0.5.11 → 0.5.12 (Header + `MCB_VERSION`).
- Scope: nur Admin-Avada-Integration. Consent, Locale, Scanner, CCM, Updater, Presets, Frontend, Importlogik, `map_to_banner`, Speicherung unberührt.

## 0.5.11-test - 2026-06-21

- **Root Cause bestätigt (ADR-31):** Classic-Preset band die sichtbare Button-Füllung nicht an `--lscc-primary`. `.lscc-reopen` = `var(--lscc-bg)`, `.lscc-settings-button` = `var(--lscc-secondary)`; nur Modern/Premium = `var(--lscc-primary)`. Import schreibt `primary_button_color` → im Default unsichtbar.
- **Fix:** `assets/css/banner.css` Basisregeln `.lscc-reopen` (vormals :206-213) und `.lscc-settings-button` (vormals :269-276) → `background: var(--lscc-primary)`, `border-color: var(--lscc-primary)`, `color: var(--lscc-primary-text)`. Modern/Premium-Overrides unberührt (gleiche Füllvariable).
- **Debug entfernt:** `0.5.10-debug2` (Admin `mcb_primary_proof` + Speicherketten-Notice) und `0.5.10-debug3` (Frontend-Proof-Box in `render_banner()`). `import_avada_colors()` wieder schlank.
- Version 0.5.10 → 0.5.11 (Header + `MCB_VERSION`). `MCB_CONSENT_VERSION` unverändert.
- Scope: nur CSS-Button-Bindung + Debug-Rückbau. Consent, Locale, Scanner, CCM, Updater, Avada-Import, Cache-Reset, `map_to_banner`, Speicherung unberührt.

## 0.5.10-debug3 - 2026-06-21

- **Importpfad komplett sauber:** RAW/RESOLVED/FINAL/BEFORE/AFTER/FORM = `#2ecc4e`. Avada, Mapping, sanitize_options, update_option, DB, get_options() ausgeschlossen. Verbleibt: Frontend-Auslieferung/Render.
- **Frontend-Proof.** `macs-cookie-banner.php` → `render_banner()`: nach dem Banner-Markup eine admin-only (`manage_options`) fixierte Box mit `ROOT_PRIMARY`/`ROOT_BORDER` (getComputedStyle an `#lscc-root`), `REOPEN_PRIMARY` (an `.lscc-reopen`) und `RENDER_SOURCE` = `$style` (`get_css_variables(get_options())`, exakt der ausgegebene Inline-Style). JS liest die Computed-Werte via `getComputedStyle().getPropertyValue()`.
- **Keine** Änderung an Markup/Render/Import/Resolver/Cache/Speicherung. Besucher sehen nichts (nur eingeloggte Admins). `MCB_VERSION` unverändert 0.5.10. Temporär.
- Ziel: Steht im Frontend `#2ecc4e` → Cache/Auslieferung. Steht `#1e4884` → Render nutzt andere Daten als der bewiesene `get_options()`.

## 0.5.10-debug2 - 2026-06-21

- **Avada bewiesen sauber:** RAW_PRIMARY = RESOLVED_PRIMARY = FINAL_BRAND = `#2ecc4e`. Fehler liegt im Banner-Speicherpfad.
- **Kette als Proof.** `includes/admin-page.php`: `$proof` sammelt jetzt zusätzlich `BEFORE_UPDATE` (drei Keys aus `$merged` direkt vor `update_option()`) und `AFTER_UPDATE` (Re-Read via `get_option()` direkt danach); `set_transient` am Ende des is_active-Blocks. `render_settings_page()` zeigt `FINAL_BRAND → BEFORE_UPDATE → AFTER_UPDATE → FORM_VALUES`, wobei FORM_VALUES = `$options` (`get_options()`) für `primary_button_color`/`border_color`/`primary_text_color`.
- **Keine** Änderung an Import-Logik, Resolver, `map_to_banner`, Cache, Speicherung. `MCB_VERSION` unverändert 0.5.10. Temporär.
- Ziel: an welcher Station `#2ecc4e` zu `#1e4884` wird (sanitize_options? update_option? get_options/Defaults?).

## 0.5.10-debug - 2026-06-21

- **Neuer Beweis vom User:** v0.5.10 (primary-only) behebt es nicht — Avada Primary `#2ecc4e`, Banner nach Import weiter `#1e4884`. Damit ist die Brand-Key-/Fallback-Theorie nicht ausreichend. Erst echten Runtime-Wert sehen, dann fixen.
- **Runtime-Proof, nur Admin-Notice.** `includes/admin-page.php`: direkt vor `map_to_banner()` `set_transient('mcb_primary_proof_<uid>', [RAW_PRIMARY, RESOLVED_PRIMARY, FINAL_BRAND], 120)`. `render_settings_page()` zeigt die drei Werte einmalig und löscht das Transient. Werte: `RAW_PRIMARY = read_raw('primary_color')`, `RESOLVED_PRIMARY = resolve_primary($raw_primary)`, `FINAL_BRAND = $brand`.
- **Keine** Änderung an Import-Logik, Resolver, Cache, Speicherung, Consent, Locale, Frontend. `MCB_VERSION` unverändert 0.5.10. Temporär — Entfernung nach Diagnose.
- Ziel: beweisen, was `read_raw('primary_color')` real liefert, was `resolve_primary()` daraus macht und welcher Wert in `$brand` landet.

## 0.5.10-test - 2026-06-21

- **Root Cause bestätigt (ADR-30):** Import war nicht an `primary_color` gebunden. `get_brand_color()` lief `BRAND_KEYS` (primary→accent→link→gradient) und löste `var(--awb-colorN)` positionsbasiert über `get_palette()` auf. Direktes `primary_color = #2ecc4e` wurde übersprungen, sobald die Kette auf einen Sekundärschlüssel mit `var(--awb-color5)` (= Palette-Position 5 „Dark Blue" = `#1e4884`) zurückfiel; der Client-Fallback scannte dieselben Sekundärschlüssel und lieferte ebenfalls `#1e4884`.
- **Fix (genau nach Vorgabe):**
  - `includes/admin-page.php` → `import_avada_colors()`: `$brand = resolve_primary( read_raw('primary_color') )` statt `get_brand_color()`. Client-Fallback nur noch, wenn Server `''` liefert (d. h. `primary_color` ist selbst ein `var(--…)`).
  - `includes/avada-colors.php`: neuer Helfer `resolve_primary()` (direktes `#hex`/`rgb()/rgba()` via `color_value_to_hex()`; `var(--…)` → ''). `get_brand_css_vars()` scannt nur noch `primary_color` statt alle `BRAND_KEYS`.
  - **Debug entfernt:** `0.5.9-debug`-Beweis-Notice (`$debug`-Array, `SRC_*`, `IMPORT_*`, set_transient + Info-Notice-Block in `render_settings_page()`).
- **Legacy belassen** (vom Import nicht mehr aufgerufen): `get_brand_color()`, `resolve_color()`, `get_palette()`, `BRAND_KEYS`. Spätere Entfernung möglich.
- Version 0.5.9 → 0.5.10 (Header + `MCB_VERSION`). `MCB_CONSENT_VERSION` unverändert.
- Scope: nur Avada-Farbquelle + zugehörige Admin-UI/JS-Var-Liste. Consent, Locale, Reopen, Presets, Frontend, Cache-Reset (ADR-29), `map_to_banner`, Speicherung, Scanner, CCM, Updater unberührt.

## 0.5.9-debug - 2026-06-21

- **Neuer Beweis vom User:** Avada Primary Color auf Grün (`#2ecc4e`, direkter Hex, **keine** Global Color/Palette) gestellt, „Avada-Farben übernehmen" geklickt → Plugin-Feld „Primärbutton" bleibt `#1e4884`. Cache/Frontend/Rendering/`update_option` ausgeschlossen → Problem liegt **vor** dem Speichern, beim Lesen des Werts.
- **Minimal-Debug (read-only), nur Admin-Notice.** `includes/admin-page.php` → `import_avada_colors()`: vor dem bisherigen Ablauf werden die drei Quellen separat abgefragt und in `$debug` gelegt: `SRC_fusion_get_option(primary_color)`, `SRC_Avada()->settings->get(primary_color)`, `SRC_fusion_options['primary_color']`. Zusätzlich `IMPORT_FINAL_VALUE` (tatsächlich verwendeter `$brand`) und `IMPORT_RESOLVED_HEX` (`resolve_color()` des aktuellen primary). Formatierung via lokalem `$fmt`-Closure (string/null/scalar/json). Anzeige über die bereits vorhandene einmalige Debug-Notice.
- **Keine** Änderung an Resolver, Cache-Logik, Import-Speicherung, Consent, Locale, Reopen, Presets, Frontend. `MCB_VERSION` unverändert 0.5.9. Temporär — Entfernung nach Diagnose.
- Ziel: beweisen, ob der Import die aktuelle Primary Color (`#2ecc4e`) liest oder einen alten Wert.

## 0.5.9-test - 2026-06-21

- **Root Cause Avada-Farbe „kommt nicht an": Fusion-Cache, nicht der Import.** Beweis aus 0.5.8: `PRIMARY_COLOR_RESOLVED = #1e4884`, `AFTER_UPDATE = #1e4884` (DB korrekt). Banner blieb dennoch `#e11d48`, bis Avada-/Browser-Cache geleert wurde → Avada/Fusion lieferte das gecachte Inline-CSS mit `--lscc-primary:#e11d48`.
- **Fix:** Cache-Reset über Avadas eigene API direkt nach dem Speichern.
  - `includes/avada-colors.php`: neuer Helfer `reset_caches()` — defensiv `fusion_reset_all_caches()` → sonst `Fusion_Cache::reset_all_caches()`; keiner vorhanden → `false`, kein Fehler. Keine eigene Cache-Logik.
  - `includes/admin-page.php`: `import_avada_colors()` ruft `reset_caches()` nach `update_option()`, hängt `mcb_cache=1|0` an den Redirect, `$debug['CACHE_RESET']` als Proof. `render_settings_page()`: Notice „Avada-Farben übernommen. Fusion/Avada Cache wurde automatisch geleert." bei `mcb_cache=1`.
- Version 0.5.8 → 0.5.9 (Header + `MCB_VERSION`). `MCB_CONSENT_VERSION` unverändert.
- Scope: nur Avada-Cache-Reset + zugehörige Admin-Notice. Resolver/Import-Logik, Consent, Locale, Reopen, Presets, Frontend, Scanner, CCM, Auto-Update unberührt (ADR-29).

## 0.5.8-test - 2026-06-21

- **Avada-Farbimport: Client-Resolver-Fallback.** 0.5.7 (serverseitige Palette-Auflösung) griff auf den Kundensites nicht — `read_palette_raw()`/`get_palette()` liefern dort keine brauchbare Palette, daher `resolve_color('var(--awb-color5)')` = leer → `map_to_banner()` `[]` → `update_option()` nie → Backend-Feld blieb `#e11d48`.
- Pragmatische Lösung statt weiterem Palette-Raten: der Browser kennt den Wert (`getComputedStyle('--awb-color5') = #1e4884`). Dieser wird im Admin-Import-Formular aufgelöst und als Hidden-Feld `mcb_avada_client_color` mitgesendet.
- `includes/avada-colors.php`: neuer Helfer `get_brand_css_vars()` (referenzierte `--awb-colorX` in Prioritätsreihenfolge; Regex `--[a-z0-9_-]+`, beliebige Nummer/Anzahl). Resolver/`get_palette()` aus 0.5.7 unverändert als Server-Pfad erhalten.
- `includes/admin-page.php`:
  - `import_avada_colors()`: Server-Pfad zuerst (`get_brand_color()`); bei leer Fallback auf `$_POST['mcb_avada_client_color']` → `sanitize_hex_color()` → nur gültiges Hex wird zu `$brand`. Nonce + `manage_options` wie gehabt; ungültig → keine Änderung + bestehende Notice.
  - Import-Formular: Hidden-Feld + Inline-JS. JS liest die CSS-Variablen via `getComputedStyle(document.documentElement)`, Fallback gleich-origin Frontend-iframe (Avada gibt `:root`-Global-Colors dort sicher aus), `rgb()/rgba()`→Hex, füllt das Hidden-Feld.
- Version 0.5.7 → 0.5.8.
- Scope: nur Avada-Import + zugehörige Admin-UI. Consent/Locale/Presets/Reopen/Scanner/CCM/Auto-Update unberührt.

## 0.5.7-test - 2026-06-21

- **Root-Cause-Fix Avada-Farbimport.** Bruchstelle war der Lookup `isset( $palette['awb-color5'] )` in `resolve_color()` gegen eine `get_palette()`-Map, die nach `entry['id']`/`['slug']` indexierte — Avada legt die `--awb-colorN`-Identität nicht verbatim als id ab, sie ergibt sich aus der **Position** im `color_palette`-Array. Lookup verfehlte → `resolve_color()` leer → `get_brand_color()` leer → `map_to_banner()` `[]` → `update_option()` nie → Banner `#e11d48`.
- `includes/avada-colors.php`: `resolve_color()` + `get_palette()` ersetzt; neue private Helfer `read_palette_raw()`, `normalize_token()`, `color_value_to_hex()`. Auflösung jetzt positions- **und** id-basiert (normalisiert), beliebige `awb-colorN`/`awb-custom_color_N`, rgba→Hex. Keine feste Anzahl/Nummer.
- `includes/admin-page.php`: TEMP-Debug-Aufruf aus `import_avada_colors()` entfernt.
- `includes/avada-colors.php`: `debug_runtime_proof()` entfernt (war 0.5.6-debug).
- Version 0.5.6 → 0.5.7.
- Scope strikt: nur Resolver. Consent/Locale/Presets/Reopen/Admin-UI/Scanner/CCM/Auto-Update unberührt.

## 0.5.6-debug - 2026-06-21

- **Temporärer Avada-Palette Runtime-Proof (Debug-Build).** Ziel: auf einer Live-Site beweisen, dass `fusion_options['primary_color'] == var(--awb-colorX)` UND `awb-colorX == #RRGGBB`, bevor der Resolver geändert wird.
- `includes/avada-colors.php`: neue, rein lesende Methode `debug_runtime_proof()` am Klassenende (loggt color_palette komplett + Keys, primary_color roh, Regex-Token, gefundenen Map-Eintrag, finale Hex, map_to_banner). **Resolver unverändert** (0.5.5-Baseline; `/--awb-color\d+/` + slug-basierte `get_palette()`).
- `includes/admin-page.php`: eine TEMP-Zeile in `import_avada_colors()` ruft `debug_runtime_proof()` nach dem Nonce-Check auf — vor der bestehenden Logik, ohne deren Verhalten/Ausgabe zu ändern.
- Version 0.5.5 → 0.5.6 (Header + `MCB_VERSION`).
- **Hinweis:** Voraussetzung `WP_DEBUG`/`WP_DEBUG_LOG=true`. Methode + Aufruf werden nach der Diagnose wieder entfernt (kein Bestandteil des finalen Fixes).
- **Bewusst zurückgenommen:** ein in derselben Sitzung begonnener Resolver-Umbau wurde verworfen (`git checkout`), um erst den Ist-Zustand zu beweisen.

## 0.5.5-test - 2026-06-20

- Patch-Bump 0.5.4 → 0.5.5. Header + `MCB_VERSION` auf `0.5.5`. `MCB_CONSENT_VERSION` bleibt `2`.
- **Problem 1 — Locale pro Sprache nur einmal.** Root Cause: 0.5.4 verglich gegen **eine** zuletzt gesehene Locale (`mcb_consent_locale`) → jeder Wechsel zeigte das Banner. Fix: Liste gesehener Locales `mcb_consent_locales_seen` (JSON-Array). `banner.js`: `getSeenLocales()/addSeenLocale()/setSeenLocales()` + `getLegacyLocale()` (Migration des 0.5.4-Keys). `initBanner()`-Logik: seen leer → ggf. Legacy migrieren; weiterhin leer → currentLocale still aufnehmen (kein Re-Show); `currentLocale` nicht in seen → einmal zeigen. `saveAndClose()` ruft `addSeenLocale(currentLocale)`. Kein Eingriff in `lscc_consent`/Cookie/`CONSENT_VERSION`.
- **Problem 2 — weiße Outline sichtbar.** `banner.css` Modern/Premium `.lscc-reopen`+`.lscc-settings-button`: `border: 1px solid rgba(255,255,255,0.95)` + `box-shadow: inset 0 0 0 1px rgba(255,255,255,0.85), …` (Inset-Ring auch in `:hover`, da box-shadow im Hover ersetzt wird). Primary-BG + `--lscc-primary-text` bleiben. Classic unverändert.
- **Problem 3 — Position prominent.** `includes/admin-page.php`: Positions-Select aus „Floating-Button" **in die Sektion „Darstellung"** verschoben (genau **ein** Select, kein doppeltes `lscc_options[reopen_position]`-Feld), Label „Cookie-Einstellungen-Button Position", Hinweis Chat/WhatsApp → unten links; DSGVO-Hidden-Hinweis mitgezogen. „Floating-Button" → „Floating-Button — Feinjustierung" (nur Offsets). Umsetzung deterministisch per Marker-Splice (Einrückung irrelevant für Korrektheit). **Keine** Sanitize-/Enum-/Render-Änderung an `reopen_position` → ADR-27, keine Rücksetzung.
- Validierung: Klammerbalance (php 339/339·69/69; admin 285/285·24/24; js 412/412·150/150; css 82/82); `<?php`/`?>` 127/126 (Datei endet im PHP-Modus, normal); genau 1 `reopen_position`-Select; 0 verwaiste alte Locale-Helper; reopen_position-Enum/CSS/JS regressionsfrei. Kein PHP-CLI lokal → WP-Test in RELEASE_CHECKLIST.

## 0.5.4-test - 2026-06-20

- Minor-Bump 0.5.3 → 0.5.4. Header + `MCB_VERSION` auf `0.5.4`. `MCB_CONSENT_VERSION` bleibt `2`.
- **Problem 1 — Locale-aware Re-Display (ADR-28).** Root Cause: bei gültigem gespeichertem Consent zeigt `initBanner()` das Banner nie wieder; bei Sprachwechsel sieht der Besucher die Cookie-Infos nicht in der neuen Sprache.
  - **Locale-Herkunft:** PHP `enqueue_assets()` übergibt `'locale' => determine_locale()` (Fallback `get_locale()`) an `wp_localize_script('mcb-banner','mcbSettings', …)`.
  - **JS-Vergleich:** `currentLocale = settings.locale`; gespeicherte Locale aus separatem localStorage-Key `mcb_consent_locale` (`getStoredLocale()`); im `hasStoredConsent()`-Zweig: leere gespeicherte Locale → still übernehmen (kein Re-Show); `currentLocale !== storedLocale` → `setBannerVisible(true)` (Consent bleibt, Inputs vorbefüllt via bestehendes `updateInputs`).
  - **Locale-Update:** in `saveAndClose()` nach `writeConsent()` → `setStoredLocale(currentLocale)`.
  - **Kein** Eingriff in `lscc_consent`/Cookie/`writeConsent`/`CONSENT_VERSION`; rein additiver leichter Key.
- **Problem 2 — Reopen-Button Markenfarbe.** `banner.css`: `.lscc--preset-modern`/`.lscc--preset-premium` für `.lscc-reopen` **und** `.lscc-settings-button`: `background: var(--lscc-primary)`, `color: var(--lscc-primary-text)`, 1px weisse Outline, markenfarbener Schatten + `:hover`, Radius je Preset (Modern Pill, Premium 8px). Classic unverändert. Kein Glass/Blur/Transparenz/Animation.
- **Zusatz 1 — reopen_position verifiziert (keine Regression).** Enum (5 Werte) + `data-position`-Render + 4 CSS-Positionsregeln + JS-`positionHidden`-Guard unverändert; in 0.5.4 **nicht** angefasst. Werte bleiben nach Update erhalten (sanitize_options), Default `bottom-right`, ADR-27.
- **Zusatz 2 — temporärer X-Dismiss.** `render_banner()`: `<span class="lscc-reopen-dismiss" data-lscc-reopen-dismiss role="button" tabindex="-1" aria-label="…ausblenden">×</span>` im Reopen-`<button>` (absolut positioniert, Button ist `position:fixed`). `banner.js`: Klick-Listener mit `preventDefault()/stopPropagation()` (verhindert das Öffnen via `bindSettingsTriggers`) setzt In-Memory-Flag `reopenDismissed=true` + `reopenButton.hidden=true`; `setBannerVisible()` berücksichtigt `reopenDismissed`. **Keine** Speicherung → nach Reload wieder sichtbar. Kein Consent-/Cookie-/Settings-Eingriff. Ersetzt **nicht** die `hidden`-Option.
- **i18n:** neuer aria-label-String in alle 6 `.po` + `.pot`; `.mo` neu kompiliert (Python-msgfmt, Round-Trip 0 Mismatch); kein Sprach-Mix.
- Validierung: Klammerbalance (php 339/339·69/69; js 395/395·143/143; css 82/82); `lscc_consent` unberührt; KEEP-Tokens intakt. Kein PHP-CLI lokal → WP-Test in RELEASE_CHECKLIST.

## 0.5.3-test - 2026-06-20

- Patch-Bump 0.5.2 → 0.5.3. Header + `MCB_VERSION` auf `0.5.3`. `MCB_CONSENT_VERSION` bleibt `2`.
- **Bugfix Sprach-Mix (Problem 1, kritisch).** Root Cause: die 7 editierbaren Texte (`banner_title`, `banner_text`, `accept_all_text`, `necessary_only_text`, `settings_text`, `save_settings_text`, `reopen_text`) sind **option-basiert** (`get_translated_option()` → gespeicherter Wert aus `lscc_options`), **nicht** `__()`-basiert. Nach einem Admin-Speichern war der Wert in der Admin-Sprache (hier Englisch) fixiert und folgte der Front-End-Locale nicht mehr; die `__()`-basierten Kategorien/Hinweise folgten dagegen via `.mo` → sichtbarer Mix.
  - Fix in `get_translated_option()`: wenn der gespeicherte Wert leer ist **oder** exakt einem mitgelieferten Default-Text (irgendeiner Sprache) entspricht (`is_shipped_default_text()` über `get_default_text_table()`), wird `get_neutral_text( $key )` (aktive Locale via `determine_locale()`) genutzt. Operator-Custom-Text und WPML-/Polylang-Übersetzung behalten Vorrang (Filter/`pll__` danach unverändert).
  - Deckt alle 6 Bundle-Sprachen ab (de/en/fr/it/tr/hu); **kein** `.mo`-Eintrag nötig (Defaults kommen aus PHP-Tabelle).
- **Sprachinventur** (einzige Wahrheit `languages/`): 6 Locales de_CH/en_US/fr_FR/it_IT/tr_TR/hu_HU (je .po+.mo) + .pot. Keine formellen/weiteren Varianten. Frontend-Strings in allen 6 vollständig; 204 leere msgstr je Nicht-DE = Admin-Strings (ADR-19, deutsche Quelle).
- **`.mo` neu kompiliert** aus den `.po` (Python-msgfmt, kanonischer Algorithmus; po hat keine msgctxt/Plural/fuzzy). Round-Trip mit `gettext.GNUTranslations` verifiziert: de_CH 222/222, en/fr/it/tr/hu je 19/19, **0 Mismatch**. Behebt die einzige po/mo-Divergenz (Admin-Hilfetext `MCB_CONSENT_VERSION` + Header-Slug aus dem 0.4.0-Rebrand). Frontend-Übersetzungen unverändert.
- **Premium-Reopen-Button (Problem 2).** `.lscc--preset-premium.lscc-reopen`: 1px-Rand `var(--lscc-primary)`, `border-radius: 8px`, markenfarbener Glow + `:hover`. Kein Glass/Transparenz/Blur/Neon/Animation; kein Popup-Hintergrund-Eingriff.
- **Bewusst NICHT:** keine Consent-/Scanner-/Privacy-/CCM-/Updater-Änderung; keine neue Option/Preset; keine Datenstruktur-/Cookie-/Storage-/Shortcode-Änderung.
- Validierung: Klammerbalance geprüft; KEEP-Tokens unberührt. Kein PHP-CLI lokal → Sprach-/Sichttest auf WP in RELEASE_CHECKLIST.

## 0.5.2-test - 2026-06-20

- Minor-Bump 0.5.1 → 0.5.2. Plugin-Header und `MCB_VERSION` auf `0.5.2`. `MCB_CONSENT_VERSION` bleibt `2`.
- **Feature: Design-Presets (Phase 4 / Feature 2).** Classic/Modern/Premium; **Glass bewusst verschoben**. Rein additiv, CSS-only, ADR-27-konform.
- **`macs-cookie-banner.php`:**
  - Neue Enum-Option `design_preset` (`classic|modern|premium`, Default `classic`) in `get_default_options()` + `get_enum_option_keys()`. `sanitize_options()` akzeptiert den Wert automatisch; fehlend/ungültig → Default `classic` (= heutiges Aussehen, kein Visual-Change bei Bestands-Sites).
  - `render_banner()`: `$preset_class = 'lscc--preset-' . $options['design_preset']` an `#lscc-root`, `.lscc-overlay` und `.lscc-reopen` angehängt (esc_attr).
  - `render_settings_shortcode()`: gleiche Klasse an `.lscc-settings-button` (sprintf-`%3$s`).
  - `get_css_variables()` unverändert (Presets sind class-basiert, keine neuen Variablen).
- **`assets/css/banner.css`:** additive Blöcke `.lscc--preset-modern` (Radius 16px, Pill-Buttons, weicherer Schatten, Kategorie-Radius) und `.lscc--preset-premium` (tiefere Elevation, Glow am Primärbutton via `var(--lscc-primary)`, kräftigerer Titel). Größere Paddings/Gaps **nur** unter `@media (min-width: 761px)` → **kein** Mobile-Regress; Classic = Baseline (keine Regeln).
- **`includes/admin-page.php`:** Select „Design-Preset" (Sektion „Darstellung") via bestehendem `render_select_field` + Hinweis „Presets verändern keine Farben".
- **Bewusst NICHT:** keine Farbänderung durch Presets; kein Glass; kein neuer Render-Pfad/JS; keine Migration; kein Eingriff in Consent/Scanner/CCM/Privacy/Updater/Cookies/Storage/Shortcodes/Avada-Import/Reopen-Logik.
- Validierung: Klammerbalance der geänderten Dateien geprüft; KEEP-Tokens unberührt; CSS additiv (Default-Pfad unverändert). Kein PHP-CLI lokal → Desktop-/Mobile-Sichttest auf WP in RELEASE_CHECKLIST.

## 0.5.1-test - 2026-06-20

- Minor-Bump 0.5.0 → 0.5.1. Plugin-Header und `MCB_VERSION` auf `0.5.1`. `MCB_CONSENT_VERSION` bleibt `2`.
- **Feature: Avada-Farbimport (Phase 4 / Feature 1, ADR-27-konform).** Ein-Klick-Übernahme **einer** Markenfarbe; Ziel „Banner wirkt wie die Website", nicht „alle Avada-Farben kopieren".
- **Neue Datei `includes/avada-colors.php`, Klasse `Macs_Cookie_Banner_Avada_Colors`** (read-only, registriert **keine** Hooks):
  - `is_active()` — Avada erkannt (`function_exists('Avada') || class_exists('Avada') || defined('AVADA_VERSION')`), **kein** Versions-Gating.
  - `get_brand_color()` — Prioritätskette `primary_color → accent_color → link_color → button_gradient_top_color`, erster gültiger Hex gewinnt.
  - `read_raw()` — `fusion_get_option()` → `Avada()->settings->get()` → Roh-Fallback `get_option('fusion_options')`, defensiv.
  - `resolve_color()` — Hex via `sanitize_hex_color()`; einzelne `var(--awb-colorN)`-Referenz gegen Palette aufgelöst.
  - `map_to_banner()` — Markenfarbe → `primary_button_color` + `border_color`; `primary_text_color` = `contrast_color()`.
  - `contrast_color()` — WCAG-Kontrastvergleich Weiss vs. `#111827` → lesbarer Button-Text.
- **`includes/admin-page.php`:** `admin_post_mcb_import_avada_colors` → `import_avada_colors()` (Cap + Nonce `mcb_import_avada_colors` + `is_active()`-Recheck; Merge nur der gemappten Farbschlüssel in `lscc_options` via `sanitize_options` + `update_option`; Redirect `mcb_avada=imported|empty`). Button „Avada-Farben übernehmen" nur bei `is_active()`; Erfolg-/Warn-Notice.
- **`macs-cookie-banner.php`:** `require_once includes/avada-colors.php` nur im `is_admin()`-Zweig.
- **Bewusst NICHT:** kein Auto-Import/Live-Sync/Hook/Wizard/Popup (ADR-27); kein BG-/Text-/Overlay-Import; `secondary_button_color` unverändert; kein neuer Options-Key; keine Migration; kein Avada-Schreibzugriff; keine Legacy-/6.x-Pfade.
- Validierung: Klammer-/Brace-Balance der geänderten Dateien geprüft; KEEP-Tokens unberührt. Kein PHP-CLI lokal → Aktivierungs-/Avada-Test auf realer moderner Avada-Site in RELEASE_CHECKLIST.

## 0.5.0-test - 2026-06-20

- Minor-Bump 0.4.0 → 0.5.0. Plugin-Header und `MCB_VERSION` auf `0.5.0`. `MCB_CONSENT_VERSION` bleibt `2`.
- **Feature: Reopen-Button-Position „Versteckt" (Phase 4 / Feature 3).** Bewusst minimal-invasiv auf bestehender `reopen_position`-Infrastruktur, keine neue Architektur.
- **Root Cause / betroffene Stellen** (Analyse vor Umsetzung):
  - `reopen_position` ist bereits ein Enum (`get_enum_option_keys()`); der Reopen-Button rendert mit `data-position` (Render-Zeile in `render_banner()`).
  - Sichtbarkeit wird **ausschliesslich** in `assets/js/banner.js::setBannerVisible()` gesetzt (`reopenButton.hidden = …`); `initBanner()` bricht ab, wenn kein `[data-lscc-reopen]` existiert (`if (!root || !reopenButton) return;`) → Button **muss** im DOM bleiben.
- **Umsetzung:**
  - `macs-cookie-banner.php`: `hidden` in die `reopen_position`-Allowlist (`get_enum_option_keys()`) aufgenommen. `sanitize_options()` akzeptiert den Wert dadurch automatisch; unbekannte/fehlende Werte fallen weiterhin auf Default `bottom-right`.
  - `assets/js/banner.js`: in `setBannerVisible()` ein `positionHidden = data-position === 'hidden'`-Guard ergänzt → Button bleibt bei `hidden` permanent versteckt; kein Wiedererscheinen nach Consent/Reload.
  - `includes/admin-page.php`: Select-Option „Versteckt"; bedingter DSGVO-Warnhinweis (nur bei aktivem `hidden`).
- **Bewusst NICHT:** keine Consent-Logik-, DB-, Shortcode-Änderung; keine neue Option, keine neue CSS-Klasse, kein neuer Render-Pfad. `[simple_cookie_settings]` bleibt der Widerrufsweg im Hidden-Modus.
- Validierung: Klammer-/Brace-Balance der drei geänderten Dateien geprüft; KEEP-Tokens (`lscc_*`/`data-lscc`/Shortcodes) unberührt. Kein PHP-CLI lokal → Aktivierungstest auf WP-Instanz in RELEASE_CHECKLIST.

## 0.3.2-test - 2026-06-12

- Patch-Bump 0.3.1 → 0.3.2. Plugin-Header und `LSCC_VERSION` auf `0.3.2`. `LSCC_CONSENT_VERSION` bleibt `2`.
- **Feature: Avada-Google-Maps Consent-Gating (Phase 3A, Variante 3A-i, ADR-25).** `fusion_map` → LSCC-Platzhalter → Google-Maps-**Embed** → Laden erst nach `external_media`-Consent. Kein Avada-Reinit, keine JS-Lifecycle-Lösung, kein Observer, kein DOM-Hijack.
- Neue Datei `includes/avada-maps-compat.php`, Klasse `Light_Swiss_Cookie_Consent_Avada_Maps_Compat` (opt-in, Default AUS, reversibel):
  - `pre_do_shortcode_tag` für `fusion_map`: erste Adresse aus `address`-Att bzw. erstem `[fusion_map_marker]` (`$m[5]`) → Embed-URL → `Service_Components::render_google_map( ['url'=>…] )` (Reuse der Platzhalter-/Consent-Mechanik). Fallback bei nicht parsebarer Adresse: Avada rendert normal.
  - `block_maps_api()` via `script_loader_tag` **SRC-basiert** (handle-agnostisch): jedes `maps.googleapis.com/maps/api/js`-Script wird `type="text/plain" data-cookie-category="external_media"` → vor Consent kein Google-Maps-JS.
- `includes/service-components.php`: `render_google_map()` akzeptiert zusätzlich `address`; neuer **public** Helper `build_maps_embed_url()` (keyless `maps.google.com/maps?q=…&output=embed`, durch bestehende Host-/Pfad-Allowlist). Beispiel: `[lscc_google_map address="Bahnhofstrasse 1, Zürich"]`. Reuse durch das Avada-Modul.
- `light-swiss-cookie-consent.php`: Bool-Option `avada_maps_block` (Default `false`) in `get_default_options()` + `get_bool_option_keys()`; Modul-Laden in `init()`.
- `includes/admin-page.php`: Sektion „Avada-Google-Maps" mit Checkbox + Beschreibung inkl. **fetter Avada-Privacy-Warnung** („Nur eine Consent-Schicht verwenden. Avada Privacy Maps und LSCC Maps nicht parallel aktivieren.").
- `languages/`: neue Admin-Strings (deutsch/Quelle, ADR-19); `.pot`/`.po`/`.mo` neu generiert (222 msgids).
- **Bewusster Trade-off:** nach Consent Google-Embed-Karte (Ortspin), nicht Avadas voll gestylte JS-Karte; Multi-Marker → nur primäre Adresse. Dokumentiert.
- **Bewusst NICHT:** kein Avada-Reinit, kein JS-Lifecycle, kein Observer, kein Frontend-Code, keine Maps-JS-API-Reaktivierung nötig (Platzhalter trägt keine `.fusion-google-map`-Klasse → Avada-Init no-op).
- Validierung: PHP-Struktur per Zustandsautomat balanciert (`avada-maps-compat.php` 45/45 Parens, 15/15 Braces; übrige geänderte Dateien balanciert). Kein PHP-CLI lokal. Funktionaler Test an echter Avada-Karte ausstehend (siehe RELEASE_CHECKLIST).

## 0.3.1-test - 2026-06-12

- Patch-Bump 0.3.0 → 0.3.1. Plugin-Header und `LSCC_VERSION` auf `0.3.1`. `LSCC_CONSENT_VERSION` bleibt `2`.
- **Feature: Scanner-Ausbau „Drittanbieter-Oberfläche"** (Phase 2, ADR-24). Erweitert die Startseiten-Prüfung in `includes/privacy-check.php`: pro Dienst wird der **Gating-Status** auf der gerenderten Seite bestimmt (statt nur „gefunden").
  - Erfasst: GA4, GTM, Meta Pixel, Hotjar, reCAPTCHA, Calendly, YouTube, Vimeo, Google Maps, externe Google Fonts.
  - **5-Status-Modell:** Nicht gefunden / Verwaltet / Teilweise verwaltet / Ungegatet / **Nicht prüfbar** (für GTM-gefeuerte Tags, klick-/JS-geladene Widgets wie Calendly, serverseitig nicht sichtbar).
  - **Cross-Reference-Spalte „Im Consent-Code-Manager"** (ja/nein) zusätzlich zum On-Page-Status (aus `lscc_consent_codes`-Vendors).
  - **Google Fonts separat:** „Externe Google Fonts erkannt" + „Empfehlung: lokal hosten. Consent ersetzt kein Local Hosting."
  - **Eigene Test-URL:** Formular zum Prüfen einer beliebigen **gleicher-Host**-URL (SSRF-Schutz: Fremd-Hosts werden abgelehnt, Fallback Startseite + Notice); ein Fetch, kein Crawl.
- `includes/privacy-check.php`: neue Methoden `resolve_scan_url()`, `fetch_html()`, `detect_surface()`, `classify_scripts()`, `tag_is_gated()`, `classify_embeds()`, `detect_fonts()`, `registered_vendors()`, `get_surface_services()`, `surface_status()`, `get_surface_status_label()`, `render_surface_section()`. `run_check()` durch `fetch_html()` ersetzt (ein Fetch für beide Sektionen). Klassifizierung: `<script>` → Vendor + gegated (`type="text/plain"`+`data-cookie-category`); `<iframe>` = ungegatet, `data-lscc-service` = gegated.
- `includes/consent-codes.php`: Vendor-Erkennung zu öffentlichem `match_vendor()` refaktoriert (eine Musterquelle für Manager-Badge **und** Scanner), Calendly ergänzt (`vendor_labels` + Muster). `detect_vendor()` delegiert.
- `languages/`: neue **Admin/Scanner-Strings** (deutsch/Quelle, ADR-19); `.pot`/`.po`/`.mo` neu generiert (219 msgids).
- **Bewusst NICHT:** keine Maps/Vimeo-**Umsetzung** (nur Erkennung), kein Crawl/Mehrseiten, keine JS-Ausführung, kein Frontend-Code.
- **Grenzen (dokumentiert):** Server-Sicht ohne JS → GTM-gefeuerte Tags, klick-/JS-geladene Widgets und Unterseiten werden nicht erfasst; Cache-/Minify-Plugins können Script-Tags verändern (Heuristik).
- Validierung: PHP-Struktur per Zeichen-Zustandsautomat balanciert (`privacy-check.php` 375/375 Parens, 67/67 Braces; `consent-codes.php` 300/300, 60/60). Kein PHP-CLI lokal. Funktionaler Test (siehe RELEASE_CHECKLIST) ausstehend.

## 0.3.0-test - 2026-06-11

- MINOR-Bump 0.2.4 → 0.3.0 (neues Feature). Plugin-Header und `LSCC_VERSION` auf `0.3.0`. `LSCC_CONSENT_VERSION` bleibt `2`.
- **Feature: Consent-Code-Manager** (Phase 1 der Produktiv-Roadmap, ADR-23). Zentrale, consent-gegatete Verwaltung von Tracking-/Marketing-Snippets (GA4, GTM, Meta Pixel, Hotjar, weitere) für ≈40 Avada-Sites.
- Neue Datei `includes/consent-codes.php`, Klasse `Light_Swiss_Cookie_Consent_Codes`:
  - Eigene Option `lscc_consent_codes` (getrennt von `lscc_options`, da `code` nicht durch `sanitize_text_field` darf). **Scannerfähiges Datenmodell**: `{ id, label, vendor, source, category, location, enabled, order, code }`.
  - Frontend: `wp_head`(99)/`wp_body_open`/`wp_footer`(5) → `render_location()`; `transform_snippet()` entfernt `<noscript>` und schreibt jeden `<script>` auf `type="text/plain" data-cookie-category=… data-cookie-type=…` um. **Reuse** der sequenziellen `activateBlockedScripts()` (v0.2.2) — **kein** neuer Frontend-Code.
  - Admin: Repeater-UI (`render_page`/`render_row`/Template), Speichern (`save()` mit `manage_options`+Nonce, Roh-`code` nur mit `unfiltered_html`, sonst verworfen + Notice), Vendor-Detektion (`detect_vendor()` → Badge), Export/Import als versioniertes Envelope (`export()`/`parse_import()`, erweiterbar auf gesamte LSCC-Konfiguration).
- Neue Datei `assets/js/admin-consent-codes.js` (admin-only, dependency-frei): Repeater add/remove/↑/↓; No-JS-Fallback (bestehende Zeilen bleiben editierbar).
- `light-swiss-cookie-consent.php`: Modul-Laden in `init()`. `includes/admin-page.php`: `add_submenu_page` „Consent-Code-Manager".
- `languages/`: neue **Admin**-Strings (deutsche Quelle, Operator-Sprache gem. ADR-19); `.pot`/`.po`/`.mo` neu generiert (188 msgids; Generator scannt jetzt auch `consent-codes.php`).
- **Bewusst NICHT:** kein Google Consent Mode v2, kein Scanner-Ausbau (Phase 2), kein Maps/Vimeo, keine neue Frontend-Logik, keine Änderung an Consent-Schema/`banner.js`.
- Validierung: `node --check admin-consent-codes.js` OK; PHP-Struktur balanciert (nach String-/Kommentar-Strip 278/278 Parens, 58/58 Braces, 76/76 Brackets in `consent-codes.php`); Verdrahtung geprüft. Funktionaler Test (siehe RELEASE_CHECKLIST) ausstehend, inkl. Verhalten mit Cache-/Optimierungs-Stack.

## 0.2.4-test - 2026-06-11

- Patch-Bump 0.2.3 → 0.2.4. Plugin-Header und `LSCC_VERSION` auf `0.2.4`. `LSCC_CONSENT_VERSION` bleibt `2` (reiner Darstellungs-Fix).
- **UX-Fix: aktiver Consent an den Schnellbuttons sichtbar.** Root Cause war bewiesen: Speicher/Sync/Checkboxen korrekt, aber die Schnellbuttons „Alle akzeptieren" / „Nur notwendige" hatten eine **statische** Optik (`--primary` rot / `--secondary` grau) und ihr Aktiv-Zustand wurde **nie** aus dem gespeicherten Consent abgeleitet → der rote „Alle akzeptieren"-Button wurde als aktiver Zustand fehlgedeutet. (Setzt das zuvor zurückgestellte UX-Thema um.)
- `assets/js/banner.js` (nur Darstellung, kein Consent-Modell-Eingriff):
  - Neue Anzeige-Funktion `updateQuickButtons(root)`: liest `getStoredConsent()` und setzt den Zustand der beiden Schnellbuttons. Logik: kein gespeicherter Consent → beide **neutral** (gleichwertige Prominenz vor der ersten Wahl); alle optionalen `true` → „Alle akzeptieren" **aktiv**, „Nur notwendige" inaktiv; alle optionalen `false` → „Nur notwendige" **aktiv**, „Alle akzeptieren" inaktiv; gemischt → beide inaktiv (individuelle Auswahl).
  - Helfer `setQuickButtonState(button, state)` setzt `is-active`/`is-inactive`-Klasse + `aria-pressed`.
  - Aufruf an denselben drei Stellen wie `updateInputs`: beim Laden (`initBanner`), beim Öffnen (`setBannerVisible`, `visible=true`) und nach jedem Speichern (`saveAndClose`). **Kein** Schreibzugriff auf localStorage/Cookie/`writeConsent`.
  - `node --check` grün.
- `light-swiss-cookie-consent.php`: `aria-pressed="false"` als Baseline an den zwei Schnellbuttons in `render_banner()`.
- `assets/css/banner.css`: `.lscc__button.is-active` (Ring via `box-shadow` + „✓"-Präfix) und `.lscc__button.is-inactive` (`opacity: 0.6`). Neutralzustand = keine Klasse → unveränderte, gleichwertige Optik beider Buttons vor der ersten Wahl (keine Dark-Pattern-Verschiebung).
- **Bewusst NICHT:** keine neuen Features, kein Scanner, kein Maps/Vimeo, keine Änderung an Consent-Schema/Speicherung/`writeConsent`/Checkbox-Sync.
- Dokumentation: `ACTIVE_CODE_MAP.md`, `DECISIONS.md` (ADR-22), `CHANGELOG.md`, `MASTER_HANDBUCH.md` (Versionshistorie), `RELEASE_CHECKLIST.md`.
- Validierung: `node --check banner.js` OK; PHP-Struktur balanciert; `aria-pressed` 2×. Funktionaler Re-Test (siehe RELEASE_CHECKLIST): nach „Nur notwendige" ist „Nur notwendige" optisch aktiv und „Alle akzeptieren" inaktiv — beim Öffnen sofort sichtbar.

## 0.2.3-test - 2026-06-11

- Patch-Bump 0.2.2 → 0.2.3. Plugin-Header und `LSCC_VERSION` auf `0.2.3`. `LSCC_CONSENT_VERSION` bleibt `2` (kein Consent-Schema-Wechsel, reiner UI-Fix).
- **Bugfix (Befund Bug 1): Consent-UI lief auseinander.** Reproduktion: „Alle akzeptieren" → Einstellungen öffnen → „Nur notwendige" → Speichern → Reload → Videos korrekt blockiert und Consent gespeichert, aber die Cookie-Einstellungen zeigten weiterhin den falschen Häkchen-Zustand. **Root Cause:** Die Checkboxen wurden nur beim *Öffnen* des Banners aus dem gespeicherten Consent synchronisiert (`updateInputs` in `setBannerVisible(..., visible=true)`); beim Laden mit vorhandenem Consent ist das Banner versteckt → keine Sync. Ohne `autocomplete="off"` stellt der Browser (v. a. Firefox) den Checkbox-Zustand von vor dem Reload wieder her → Anzeige inkonsistent zum gespeicherten Consent. Zusätzlich aktualisierten die Top-Buttons den Consent ohne die sichtbaren Checkboxen.
- `assets/js/banner.js` (nur Consent-UI):
  - `initBanner()` ruft jetzt **beim Laden** `updateInputs(root, getStoredConsent())` auf (vor der `hasStoredConsent()`-Verzweigung) → gespeicherter Consent ist die alleinige Quelle der Wahrheit, unabhängig von Browser-Formular-Wiederherstellung.
  - `saveAndClose()` ruft nach `writeConsent()` zusätzlich `updateInputs(root, consent)` → „Alle akzeptieren" / „Nur notwendige" / „Auswahl speichern" halten die Checkboxen sofort synchron.
  - `node --check` grün. Keine Änderung am Consent-Schema, an `activateBlockedScripts`, YOTU, Vimeo, Maps oder am Scanner.
- `light-swiss-cookie-consent.php`: `autocomplete="off"` an allen vier Consent-Checkboxen (`necessary`/`statistics`/`marketing`/`external_media`) in `render_banner()` → verhindert die Browser-Formular-Wiederherstellung.
- **Scope-Disziplin:** keine Änderungen an YOTU/Vimeo/Maps/Scanner, keine i18n-/Sprachänderung, kein neues Modul.
- Dokumentation: `ACTIVE_CODE_MAP.md`, `DECISIONS.md` (ADR-21), `RELEASE_CHECKLIST.md`, `CHANGELOG.md`, `MASTER_HANDBUCH.md` (Versionshistorie/Regel-Check).
- Validierung: `node --check banner.js` OK; PHP-Struktur (Braces/Parens) balanciert; `autocomplete="off"` 4×. Funktionaler Re-Test (Firefox + Chrome): nach Reload + Öffnen müssen die Häkchen exakt dem gespeicherten Consent entsprechen (siehe RELEASE_CHECKLIST).

## 0.2.2-test - 2026-06-11

- Patch-Bump 0.2.1 → 0.2.2. Plugin-Header und `LSCC_VERSION` auf `0.2.2`. `LSCC_CONSENT_VERSION` bleibt `2`.
- **Feature: YOTU Consent Gating (Befund 3, Phase 1 + 2).** Behebt das im Live-Test gefundene „oben klickbare YouTube trotz Nur notwendige". Root Cause per Spike bestätigt: die „Podcast"-Galerie stammt vom Fremd-Plugin **Yotuwp – Easy YouTube Embed** (nicht Avada); dessen `frontend.min.js` injiziert `youtube.com/iframe_api` beim Klick, die Thumbnails lädt Avadas Lazy-Load von `i.ytimg.com`. Umsetzung gemäss neuem ADR-20.
- Neue Datei `includes/yotu-compat.php`, Klasse `Light_Swiss_Cookie_Consent_Yotu_Compat`:
  - `init()` registriert nur im Frontend + bei aktivierter Option die Filter `script_loader_tag`, `wp_inline_script_attributes`, `do_shortcode_tag`.
  - **Phase 1:** `block_script_tag()` (Handle `yotu-script`) + `block_inline_attributes()` (Inline `-extra`/`-after`) markieren die drei Script-Teile als `type="text/plain" data-cookie-category="external_media"` → werden von der bestehenden `activateBlockedScripts()` erst nach Consent reaktiviert.
  - **Phase 2:** `gate_shortcode_output()` benennt im Yotu-Output `data-orig-src` → `data-lscc-orig-src` (stoppt den `i.ytimg.com`-Vorab-Abruf) und stellt `render_consent_notice()` über die Galerie.
- `light-swiss-cookie-consent.php`: neue Bool-Option `yotu_consent_gating` (Default `false`) in `get_default_options()` + `get_bool_option_keys()`; Modul-Laden in `init()`.
- `includes/admin-page.php`: neue Sektion „YOTU-Kompatibilität" mit Checkbox + ausführlicher Datenschutz-Beschreibung (inkl. Shortcode-Coverage-Grenze und WP-5.7+-Hinweis).
- `assets/js/banner.js` (deliberater, generischer Eingriff):
  - `activateBlockedScripts()` auf **sequenzielle** Aktivierung umgestellt (`activateNext`, externe Scripts `async=false`, nächster Knoten erst nach `load`/`error`) → garantiert die Reihenfolge `-extra` → `frontend.min.js` → `-after`. Element-Aufbau in neuen Helfer `buildActiveScript()` ausgelagert.
  - neue Funktion `restoreExternalMediaThumbnails()`: stellt bei `external_media`-Consent `img[data-lscc-orig-src]` wieder her und versteckt `[data-lscc-gated-notice]`. Wird zu Beginn von `activateBlockedScripts()` aufgerufen → Thumbnails sind vor der Yotu-Aktivierung wieder da. `node --check` grün.
- `assets/css/banner.css`: Styles `.lscc-yotu-consent` / `__text` / `__button` (nutzt die bestehenden `--lscc-*`-Variablen, `:focus-visible`).
- `languages/`: neuer Frontend-String „Diese YouTube-Galerie wird erst nach Zustimmung zu externen Medien geladen." in allen sechs Sprachen ergänzt; `.po`/`.mo`/`.pot` neu generiert (Generator scannt jetzt auch `yotu-compat.php`). Admin-Strings der neuen Sektion bleiben deutsche Quelle (Operator-Sprache, ADR-19).
- **Datenschutz-Ziel erfüllt (statisch):** vor Consent kein youtube.com / youtube-nocookie.com / `iframe_api` / `www-widgetapi` / `i.ytimg.com`. Nach Consent: Yotu/Galerie/Videos normal.
- **Bewusst NICHT:** keine `post_content`-Migration, kein DOM-Hijacking/Observer/Scanner, keine Avada-Lazy-Load-Deaktivierung (würde alle Bilder treffen), kein Block-/Widget-Pfad (dokumentierte Coverage-Grenze).
- Dokumentation: `ACTIVE_CODE_MAP.md` (Datei/Klasse + JS-Abschnitt), `DECISIONS.md` (ADR-20), `MASTER_HANDBUCH.md`, `RELEASE_CHECKLIST.md`, `CHANGELOG.md`. (Zudem in v0.2.1/diesem Schritt: MASTER_HANDBUCH-Regel „PFLICHT: AKTION USER / PROMPT-BLÖCKE" ergänzt.)
- Validierung: `node --check banner.js` OK; PHP-Lint lokal nicht ausführbar (kein PHP CLI) → manuelle Brace-/Paren-Prüfung; `.mo` mit Pythons `gettext` gegengeparst. Funktionaler Re-Test auf `plugins.svogellisi.ch` ausstehend (siehe RELEASE_CHECKLIST).

## 0.2.1-test - 2026-06-10

- Patch-Bump 0.2.0 → 0.2.1. Plugin-Header und `LSCC_VERSION` auf `0.2.1`. `LSCC_CONSENT_VERSION` bleibt `2` (kein Consent-Schema-Wechsel).
- **Bugfix WPML / Sprach-Mix (Live-Test-Befund 1 + 2).** Auf der EN-Seite erschienen Banner-Labels deutsch, während der Einleitungstext englisch war. **Root Cause bestätigt:** zwei auseinanderlaufende Übersetzungs-Mechanismen — die Locale-Tabelle bediente nur `banner_text` (folgte der Sprache), alle übrigen Strings und die Defaults der editierbaren Strings liefen über `__()`/`esc_html__()` und gaben mangels kompilierter `.mo` immer den deutschen Quelltext zurück. `.po` lagen nur als leere Skelette vor, `.mo` fehlten ganz. Umsetzung gemäss neuem ADR-19.
- `light-swiss-cookie-consent.php`:
  - **Alle sieben Text-Defaults** in `get_default_options()` kommen jetzt aus der Locale-Tabelle (vorher nur `banner_text`): `banner_title`, `banner_text`, `accept_all_text`, `necessary_only_text`, `settings_text`, `save_settings_text`, `reopen_text`.
  - Neuer Helper `get_neutral_text( $key, $locale = null )` (key-basiert, Fallback Englisch → leerer String). Neue Tabelle `get_default_text_table()` (pro Sprache `de/en/fr/it/tr/hu` eine Map aller sieben Keys). Ersetzt `resolve_neutral_banner_text_for_locale()` und `get_neutral_banner_text_table()`; `get_neutral_banner_text()` bleibt als dünner Backwards-Compat-Wrapper. `extract_language_prefix()` unverändert.
  - WPML-/Polylang-String-Translation-Registrierung (`register_wpml_strings`) und `get_translated_option()` **unverändert** — bleiben als Override vorrangig.
- `languages/`:
  - Alle sechs `.po` befüllt und sechs `.mo` **kompiliert** (vorher nur leere Skelette, keine `.mo`). Frontend-/besucherseitige Strings (Kategorie-Labels/-Beschreibungen, Rechtslinks `Datenschutz`/`Impressum`/`Datenschutz & Impressum`, Service-Komponenten-Texte inkl. „Externe Medien akzeptieren") in allen sechs Sprachen übersetzt; Admin-only-Strings bleiben deutsche Quelle (Operator-Sprache, bewusster Scope-Entscheid — siehe ADR-19).
  - `.pot` neu aus den realen Quelltext-Callsites auditiert (158 msgids). Vier editierbare Strings ohne verbleibenden `__()`-Callsite entfielen korrekt (`Cookie-Einstellungen`, `Alle akzeptieren`, `Nur notwendige`, `Auswahl speichern`); v0.1.9/v0.2.0-Admin-Strings (Avada-/Externe-Medien-Sektion, Inventar-Scan) ergänzt.
  - `.mo`-Erzeugung über ein einmaliges Python-Generator-Skript **ausserhalb** des Repos (kein Build-System im Repo; `.po` bleiben die lesbare Quelle). Standard-GNU-`.mo`-Format, nach msgid sortiert; nur Einträge mit echter Übersetzung, fehlende fallen auf die deutsche Quelle zurück.
- **Bewusst NICHT angefasst:** Befund 3 (YouTube-Konsistenz), Befund 4 (Modal-Design), banner.js, CSS, Consent-Schema, Avada-Interception.
- Dokumentation aktualisiert: `MASTER_HANDBUCH.md` (Versionshistorie + neue Sektion „Dokumentationspflicht (Definition of Done)"), `ACTIVE_CODE_MAP.md` (neue Helfer/Tabelle, Languages-Dateien), `DECISIONS.md` (ADR-19), `RELEASE_CHECKLIST.md` (WPML/i18n-Testpunkte), `CHANGELOG.md` (0.2.1-test).
- Validierung: PHP-Lint lokal nicht ausführbar (kein PHP CLI); manuelle Syntax-/Brace-Prüfung der geänderten Methoden. Alle sechs `.mo` mit Pythons `gettext.GNUTranslations` gegengeparst — Übersetzungen lösen korrekt auf (de_CH identisch, en/fr/it/tr/hu Frontend übersetzt, Admin-Fallback liefert deutsche Quelle). Funktionaler Re-Test auf `plugins.svogellisi.ch/de|en` steht aus (siehe RELEASE_CHECKLIST): kein Sprach-Mix mehr, „Cookie-Einstellungen"-Button unten rechts in der aktiven Sprache.

## 0.2.0-test - 2026-06-03

- MINOR-Bump 0.1.9 → 0.2.0 (Feature-Set rund um den nativen LSCC-YouTube-Block). Plugin-Header und `LSCC_VERSION` auf `0.2.0`. `LSCC_CONSENT_VERSION` bleibt `2`.
- **Feature: nativer LSCC-YouTube-Block** als empfohlener Weg für neue Sites. Umsetzung gemäss neuem ADR-18 (schränkt ADR-14 für ein opt-in Remote-Thumbnail ein).
- `includes/service-components.php`:
  - `render_youtube()` akzeptiert `title` und (über neuen public Helper `extract_youtube_id()`) auch YouTube-URLs in `id`.
  - Neuer privater Helper `resolve_youtube_thumbnail_html()`: lokales `thumbnail_id` hat Vorrang; sonst nur bei aktivierter Option `youtube_remote_thumbnails` ein `i.ytimg.com`-Bild; sonst Platzhalter.
  - `render_component()` zeigt den Play-Button jetzt immer für YouTube/Vimeo (vorher nur mit Thumbnail) und markiert ihn mit `data-lscc-autoplay`.
- `assets/js/banner.js` (minimal, gekapselt): `bindMediaComponents()` setzt `data-lscc-autoplay-now` auf der Komponente, wenn der Play-Button geklickt wurde; `createMediaIframe()` hängt dann `autoplay=1` an (nur YouTube/Vimeo). `node --check` grün. Consent-Schema unverändert.
- `light-swiss-cookie-consent.php`: neue Bool-Option `youtube_remote_thumbnails` (Default `false`) in `get_default_options()` + `get_bool_option_keys()`.
- `includes/admin-page.php`: neue Sektion „Externe Medien" mit Checkbox + deutlicher Datenschutz-Beschreibung (i.ytimg.com lädt vor Consent → IP an Google).
- `includes/avada-compat.php`: nutzt jetzt den zentralen `Service_Components::extract_youtube_id()` statt eigener Kopie (DRY); v0.1.9-Verhalten unverändert.
- **Datenschutz:** Default-Verhalten bleibt ADR-14-konform (kein externes Bild). Remote-Thumbnail ist opt-in/Default-AUS; auch dann kein iframe/iframe_api/www-widgetapi/youtube.com-Cookie vor Consent.
- **Bewusst NICHT:** Vimeo-Remote-Thumbnail (bräuchte Vimeo-API), kein DOM-Hijacking/Observer, keine Consent-Schema-Änderung, kein Content-Rewrite.
- Dokumentation: `CHANGELOG.md` (0.2.0-test), `ACTIVE_CODE_MAP.md`, `DECISIONS.md` (ADR-18), `RELEASE_CHECKLIST.md`.
- Validierung: `node --check banner.js` OK; PHP-Lint lokal nicht ausführbar (kein PHP CLI), manuelle Prüfung + Brace/Paren-Balance grün. Funktionaler Test (siehe RELEASE_CHECKLIST) ausstehend: „Nur notwendige" → keine youtube/ytimg/iframe_api-Requests (bei Thumbnail AUS auch kein ytimg).

## 0.1.9-test - 2026-06-03

- Patch-Bump 0.1.8 → 0.1.9. Plugin-Header und `LSCC_VERSION` auf `0.1.9`. `LSCC_CONSENT_VERSION` bleibt `2`.
- **Feature: Avada-`fusion_youtube` Consent-Gating** (Umsetzung der ADR-16-Richtung für YouTube; siehe neuer ADR-17). Auslöser: realer Test (Avada/Daniela-Baumann) zeigte, dass Avada-YouTube trotz `external_media=false` lud (iframe_api, www-widgetapi.js, YouTube-Cookies).
- **Geklärt vor Umsetzung (Stop wegen Consent-/Architektur-Konflikt):** Consent-Kategorie. Auftraggeber-Entscheid = `external_media` (konsistent mit `[lscc_youtube]`), nicht `marketing`.
- Neue Datei `includes/avada-compat.php`, Klasse `Light_Swiss_Cookie_Consent_Avada_Compat`:
  - `init()` registriert nur im Frontend + bei aktivierter Option `pre_do_shortcode_tag`.
  - `intercept()` ersetzt `fusion_youtube` durch `Service_Components::render_youtube( array('id'=>$id) )` (Kurzschluss vor iframe-Erzeugung). Fallback: bei nicht parsebarer ID rendert Avada normal weiter.
  - `extract_video_id()` akzeptiert rohe IDs und YouTube-URLs.
- `light-swiss-cookie-consent.php`: neue Bool-Option `avada_youtube_block` (Default `true`) in `get_default_options()` + `get_bool_option_keys()`; Modul-Laden in `init()`.
- `includes/admin-page.php`: neue Sektion „Avada-Kompatibilität" mit Checkbox `avada_youtube_block` + Beschreibung.
- **Bewusst NICHT umgesetzt:** Vimeo, Maps, Background-Videos, `fusion_code`, rohe iframes; keine `post_content`-Migration; kein DOM-Hijacking/Observer/Scanner; kein neuer Consent-Code; banner.js/CSS unverändert.
- Reuse: bestehende Platzhalter-/JS-Mechanik (`syncMediaComponents`/`createMediaIframe`) baut das iframe erst nach `external_media`-Consent — kein JS-Change nötig.
- Dokumentation aktualisiert: `CHANGELOG.md` (0.1.9-test), `ACTIVE_CODE_MAP.md` (neue Datei/Klasse/Tabelle), `DECISIONS.md` (ADR-17), `RELEASE_CHECKLIST.md` (Testpunkte).
- Validierung: PHP-Lint lokal nicht ausführbar (kein PHP CLI). Manuelle Syntax-/Logikprüfung; statisch keine externen Requests/Schreibzugriffe im neuen Modul. Funktionaler Re-Test auf Avada/Daniela-Baumann steht aus (siehe RELEASE_CHECKLIST): „Nur notwendige" darf keine YouTube-Requests/Cookies mehr erzeugen.

## 0.1.8-test - 2026-06-03

- Patch-Bump 0.1.7 → 0.1.8. Plugin-Header und `LSCC_VERSION` auf `0.1.8`. `LSCC_CONSENT_VERSION` bleibt `2`.
- **Feature: Read-only „Avada Inventar-Scan"** (Admin-Submenu). Misst die Verteilung von Video-/Map-/Embed-Typen in bestehenden Inhalten, um die realistisch automatisch abdeckbare Quote (Ziel 80–95 %) vor dem Bau eines Avada-Kompatibilitätsmoduls zu beziffern. Umsetzung der zuvor freigegebenen Inventar-Scan-Spezifikation.
- Neue Datei `includes/avada-inventory.php`, Klasse `Light_Swiss_Cookie_Consent_Avada_Inventory`:
  - `render_page()` (admin-only, Nonce `lscc_avada_inventory`), `run_inventory_scan()` (`WP_Query`, `posts_per_page=500`, Truncation-Hinweis bei `found_posts > 500`), `analyze_content()` (Element-Klassifizierung + Diagnostik), `get_inventory_post_types()` (post/page/public CPTs + Avada-CPTs sofern vorhanden), `render_results()`, `percent()`.
  - Erfasst: `[fusion_youtube`, `[fusion_vimeo`, `[fusion_map` (minus `[fusion_map_marker`), Background-Video via `video_url="..."` (YT/Vimeo vs. self-hosted), rohe `<iframe>` mit Same-Origin-Klassifizierung, `[fusion_code]` inkl. base64-Tiefpass, oEmbed (nackte URL als eigene Zeile), Diagnostik-Rohtreffer.
  - KPIs: `Abdeckung_min` (YT+Vimeo+oEmbed), `Abdeckung_max` (+ fusion_map mit Script-Gating).
- `includes/admin-page.php`: `require_once` für `avada-inventory.php` + neues `add_submenu_page` „Avada Inventar-Scan" (Slug `light-swiss-cookie-consent-avada-inventory`).
- **Strikt read-only, ADR-4-konform:** keine externen Requests, keine Schreibzugriffe, keine Inhaltsänderung, keine Migration, kein Blocking/Consent. Bestehende Funktionen (Consent, Service-Komponenten, Privacy Check) unverändert. Es wurde **kein** Avada-Interception- oder Block-Mechanismus gebaut — nur Messung.
- Dokumentation aktualisiert: `CHANGELOG.md` (0.1.8-test), `ACTIVE_CODE_MAP.md` (neue Datei, Klasse, Menü), `RELEASE_CHECKLIST.md` (Testpunkte).
- Validierung: PHP-Lint lokal nicht ausführbar (kein PHP CLI). Manuelle Syntax-/Logikprüfung; statisch keine externen Requests/Schreibzugriffe im Modul. Funktionaler Test in echter Avada-WP-Installation steht aus (siehe RELEASE_CHECKLIST).

## 0.1.7-test - 2026-06-03

- Versionsbump 0.1.6 → 0.1.7. Plugin-Header und `LSCC_VERSION` auf `0.1.7`. `LSCC_CONSENT_VERSION` bleibt `2` (kein Consent-Schema-Wechsel).
- **Feature: Lokales Thumbnail für `[lscc_vimeo]`** — konsistente Ausweitung des YouTube-Musters aus v0.1.6 auf Vimeo. Neues Shortcode-Attribut `thumbnail_id`.
- `includes/service-components.php`: nur `render_vimeo()` geändert — `shortcode_atts` um `thumbnail_id` (Default `''`) erweitert und `self::get_local_thumbnail_html( $atts['thumbnail_id'] )` als 5. Argument an `render_component()` durchgereicht. **Kein** neuer Helper, **keine** neuen CSS-Klassen, **keine** JS-Änderung, **kein** Consent-Umbau — `get_local_thumbnail_html()`, `render_component()`, `.lscc-media__thumb` und `.lscc-media__play` werden 1:1 wiederverwendet.
- **Bewusst NICHT umgesetzt** (Scope-Disziplin): kein `thumbnail="URL"`, kein Auto-Fetch, keine Vimeo-API, keine externen Bildquellen, kein Maps-Thumbnail, kein Accessibility-Thema. Google Maps bleibt ohne `thumbnail_id`.
- ADR-14 „Folgen"-Abschnitt aktualisiert (Vimeo nun einbezogen); keine neue ADR nötig, da die Architekturentscheidung unverändert gilt.
- Dokumentation aktualisiert: `CHANGELOG.md` (0.1.7-test), `ACTIVE_CODE_MAP.md` (render_vimeo + Shortcode-Beispiel), `DECISIONS.md` (ADR-14-Folgen), `RELEASE_CHECKLIST.md` (Vimeo-Thumbnail-Testpunkte).
- Validierung: PHP-Lint lokal weiterhin nicht ausführbar (kein PHP CLI); Änderung ist strukturell identisch zur bereits validierten YouTube-Variante. Funktionaler Test in echter WP-Installation steht aus (siehe RELEASE_CHECKLIST).

## 0.1.6-test - 2026-06-03

- Versionsbump 0.1.5 → 0.1.6 (neues Feature, MINOR-würdig). Plugin-Header und `LSCC_VERSION` auf `0.1.6` gesetzt. `LSCC_CONSENT_VERSION` bleibt `2` — das Consent-Schema ist unverändert, daher kein erzwungenes Re-Consent.
- **Feature: Lokales Thumbnail für `[lscc_youtube]`.** Neues Shortcode-Attribut `thumbnail_id`. Vor Consent wird das WordPress-Mediathek-Bild + grosser Play-Button gezeigt; Hinweistext und Accept-Button bleiben sichtbar. Nach Consent unverändertes iframe-Verhalten. Umsetzung gemäss neuem ADR-14.
- `includes/service-components.php`:
  - `render_youtube()` akzeptiert zusätzlich `thumbnail_id` (Default `''`).
  - Neuer privater Helper `get_local_thumbnail_html()`: `absint()` + `get_post_type() === 'attachment'` + `wp_attachment_is_image()`; rendert via `wp_get_attachment_image( $id, 'large', false, [class, loading=lazy] )`. Liefert `''` bei ungültiger ID → stiller Fallback auf den bisherigen Platzhalter.
  - `render_component()` erhält optionalen 5. Parameter `$thumbnail_html`. Bei vorhandenem Thumbnail: Container-Klasse `lscc-media--has-thumb`, `<img>` als Hintergrundebene plus zentrierter `.lscc-media__play`-Button (trägt `data-lscc-accept-media`, wird vom bestehenden `bindMediaComponents()` gebunden — **kein** JS-Change).
- `assets/css/banner.css`: neue Klassen `.lscc-media__thumb` (absolut, `object-fit: cover`), `.lscc-media--has-thumb .lscc-media__placeholder` (Scrim `rgba(0,0,0,0.45)` für Lesbarkeit), `.lscc-media__play` (72×72 runder Button, CSS-Dreieck via `::before`, `:focus-visible`-Outline). Keine Animationen, keine Libraries.
- **Bewusst NICHT umgesetzt** (Scope-Disziplin): kein `thumbnail="URL"`, keine URL-Erkennung, kein Auto-Fetch aus der Video-ID, kein `img.youtube.com`/`ytimg.com`, keine externen Bildquellen, keine Änderung am Consent-System oder an `createMediaIframe`/`syncMediaComponents`/`acceptExternalMedia`. Vimeo/Maps unverändert.
- Dokumentation aktualisiert: `CHANGELOG.md` (0.1.6-test), `ACTIVE_CODE_MAP.md` (Helper, Attribut, CSS-Klassen, Shortcode-Beispiel), `DECISIONS.md` (ADR-14), `RELEASE_CHECKLIST.md` (Testpunkte Thumbnail).
- Validierung: PHP-Lint lokal nicht ausführbar (kein PHP CLI auf dem Dev-Rechner); `sprintf`-Platzhalter und Escaping manuell geprüft; statische Suche bestätigt keine externen Bild-Hosts/Fetch-Funktionen im Code. Funktionaler Test in echter WP-Installation steht noch aus (siehe RELEASE_CHECKLIST).

## Performance-Pruefplan - 2026-06-03

- Performance-/PageSpeed-Pruefplan fuer v0.1.5-test vorbereitet. **Keine Codeaenderungen durchgefuehrt** (kein Commit, kein Push, keine neuen Features) — ausschliesslich statische Analyse plus Dokumentation.
- Statische Asset-Messung (lokal): `assets/js/banner.js` 14.0 KB roh / ~3.4 KB gzip; `assets/css/banner.css` 6.5 KB roh / ~1.6 KB gzip. Zwei zusaetzliche Frontend-Requests (CSS + JS); Inline-CSS-Variablen und `wp_localize_script` erzeugen keine weiteren Requests.
- JS-Analyse: Script via `wp_enqueue_script(..., true)` im Footer (nicht render-blocking), einmalige Init bei `DOMContentLoaded`, kein MutationObserver, kein Polling, kein `setInterval`, nur ein `setTimeout(0)` fuer Fokus-Handling, keine Scroll-/Resize-/Mousemove-Listener. Keine Dauer-Runtime-Kosten nach Consent.
- CSS-Analyse: Banner-Root, Overlay und Reopen-Button sind `position: fixed` und initial `hidden` → kein CLS-Risiko. `backdrop-filter: blur()` nur auf `.lscc-overlay--blur` und nur bei sichtbarem Overlay (Default 4 px, konservativ). Einziger identifizierter Beobachtungspunkt: Blur-Repaint auf schwacher Mobile-Hardware → in Lighthouse-Szenario B separat zu pruefen.
- `RELEASE_CHECKLIST.md` um Sektion „Performance / PageSpeed (ab v0.1.5-test)" ergaenzt (Szenarien A–D, Mobile/Desktop, CLS- und TBT-Kriterien, Overlay/Blur-Separattest).
- Ergebnis der statischen Pruefung: keine Codeaenderung erforderlich. Das Plugin verschlechtert PageSpeed/CWV nach statischer Analyse nicht unnoetig. Optionale, nicht beauftragte Mikro-Optimierungen unten nur dokumentiert, nicht umgesetzt.

## 0.1.5-test - 2026-05-28

- Patch-Bump von 0.1.4 auf 0.1.5. Begründung: über reinen Bugfix hinaus wurde eine neue Konstante (`LSCC_CONSENT_VERSION`), eine neue Admin-Option (`consent_lifetime_days`), ein erweitertes Consent-Schema (`expiresAt`) und ein Defaults-Merge-Fix in `sanitize_options()` eingeführt; zusätzlich Master-Datei umbenannt. Eine saubere Patch-Iteration macht den Versionssprung im WP-Admin nachvollziehbar.
- **Root Cause für „Banner erscheint nach Plugin-Update nicht":** `consentVersion` war in `enqueue_assets()` hartkodiert als `'1'` — derselbe Wert wie in v0.1.0 – v0.1.4. Browser mit einem v1-Consent akzeptierten den neuen Build weiterhin als gültig. Plugin-Deinstallation hat den Browser-Storage nicht angefasst.
- Neue Konstante `LSCC_CONSENT_VERSION` (Default `2` für v0.1.5) eingeführt; getrennt von `LSCC_VERSION`. `enqueue_assets()` übergibt sie an `lsccSettings.consentVersion`. Alle v1-Browser-Consents werden dadurch invalidiert.
- Neue Admin-Option `consent_lifetime_days` (Default 180, Range 1 – 365) in `get_default_options()` und `get_int_option_keys()`. Sichtbar in neuer Admin-Sektion „Consent-Speicherung".
- `assets/js/banner.js`:
  - `consentVersion`-Default auf `2`, `lifetimeDays`-Default auf `180`, beide aus `lsccSettings` lesbar.
  - `isValidConsent()` prüft jetzt zusätzlich `expiresAt` (wenn vorhanden) und `createdAt + lifetimeDays * 86400000`. Damit lässt sich die Lifetime auch retroaktiv durch Admin-Änderung verkürzen.
  - `getDefaultConsent()` schreibt `expiresAt = now + lifetimeDays * 86400000` als ISO-String.
  - `normalizeConsent()` übernimmt ein vorhandenes `expiresAt` aus dem Eingangs-Consent.
  - `writeConsent()` setzt `Max-Age = lifetimeDays * 86400` statt fixer 180-Tage.
- `Light_Swiss_Cookie_Consent::sanitize_options()`:
  - Bool-Block prüft jetzt `array_key_exists()` und fällt bei fehlendem Key auf den Default zurück (Fix gegen ungewolltes `false` bei Migrationen alter Optionen).
- `Light_Swiss_Cookie_Consent_Admin::save_settings()`:
  - Vor `sanitize_options()` werden fehlende Bool-Keys explizit als leere Strings im POST eingefügt, damit unchecked Checkboxen verlässlich als `false` interpretiert werden.
- Master-Datei umbenannt: `CLAUDE_CONTINUITY_MASTER.md` → `MASTER_HANDBUCH.md`. Inhalt 1:1 erhalten, Versionshistorie um den Rename-Eintrag erweitert. Referenzen in `PROJECT_BRIEF.md`, `DECISIONS.md` und in dieser DEV_LOG-Datei aktualisiert.
- Dokumentation aktualisiert: `README.md` (Sektion „Consent-Speicherung" inkl. Hinweise zu Ctrl+F5 und Plugin-Deinstallation), `ACTIVE_CODE_MAP.md` (Konstanten-Abschnitt), `DECISIONS.md` (neuer ADR-13), `CHANGELOG.md` (Fixed + Added + Changed), `RELEASE_CHECKLIST.md` (Testpunkte für Consent-Reset, Lifetime, Inkognito).
- Installierbare Test-ZIP `light-swiss-cookie-consent-v0.1.5-test.zip` aus dem aktuellen Stand neu erzeugt.

## 0.1.4-test - 2026-05-28

- Testversion 0.1.4 vorbereitet.
- Plugin-Header `Version` und Konstante `LSCC_VERSION` auf `0.1.4` gesetzt.
- **Task A — Overlay/Blur:** Banner kann optional die Seite leicht abdunkeln und blurren. Konfigurierbar via fünf neue Admin-Optionen (`overlay_enabled`, `overlay_color`, `overlay_opacity`, `blur_enabled`, `blur_strength`). Overlay-Element wird im Markup nur ausgegeben, wenn aktiviert; initial `hidden`. `.lscc-overlay` ist `position: fixed; inset: 0; pointer-events: none;` und löst weder Scroll-Lock noch Klick-Blocking aus. `backdrop-filter: blur(var(--lscc-blur))` wird nur auf `.lscc-overlay--blur`-Variante angewendet — und auch nur wenn das Element sichtbar ist (display:none wenn hidden).
- **Task B — Floating-Button-Position:** Vier feste Positionen (`bottom-right` / `bottom-left` / `top-right` / `top-left`) plus `reopen_offset_x` und `reopen_offset_y` (clamp 0–200). Im Markup ist `data-position` am Reopen-Button gesetzt; `.lscc-reopen[data-position="..."]` definiert pro Position die richtigen `top`/`bottom`/`left`/`right`-Werte aus den CSS-Variablen `--lscc-reopen-ox` / `--lscc-reopen-oy`. Keine JS-Repositionierung.
- **Task C — Legal Links:** Neue Optionen `show_legal_links`, `privacy_url_override`, `imprint_url_override`. Privacy-URL nutzt zuerst den Override, sonst `get_privacy_policy_url()`. Imprint-URL nutzt zuerst den Override, sonst den Transient `lscc_detected_imprint_url`. Erkennung läuft ausschliesslich im Admin via `admin_init`-Hook → `maybe_refresh_imprint_detection()` → `scan_imprint_pages()` mit acht `get_page_by_path()`-Lookups und sechs Title-`WP_Query`-Lookups. Cache TTL `DAY_IN_SECONDS`. Anzeige-Logik: identische URLs → ein Link „Datenschutz & Impressum"; sonst je nach Verfügbarkeit ein oder zwei Links; nichts wenn keine URL vorhanden.
- **Task D — Settings-Button-UX:** In `assets/js/banner.js` setzt `setBannerVisible()` jetzt `mainActions.hidden = false` (statt Boolean(showSettings)) und blendet stattdessen gezielt `[data-lscc-open-settings]` aus, wenn das Settings-Panel geöffnet ist.
- Neue zentrale Sanitization in `Light_Swiss_Cookie_Consent::sanitize_options()`: zusätzlich zu Text und Color jetzt auch Bool, Int (mit min/max-Clamp), Float (mit min/max-Clamp), URL (`esc_url_raw`) und Enum.
- Neuer Helper `hex_with_opacity_to_rgba()` baut für das Overlay `rgba(r, g, b, a)` aus Hex + Float.
- `get_css_variables()` schreibt zusätzlich `--lscc-overlay-bg`, `--lscc-blur`, `--lscc-reopen-ox`, `--lscc-reopen-oy` in den Inline-Style.
- `assets/css/banner.css` um Overlay-, Position- und Legal-Link-Styles ergänzt (≤ 60 zusätzliche Zeilen). Mobile-Media-Query setzt jetzt die Reopen-Offsets via CSS-Variable auf 10 px.
- `includes/admin-page.php` um vier neue Render-Helper erweitert (`render_checkbox_field`, `render_number_field`, `render_select_field`, `render_url_field`). Drei neue Settings-Sektionen: `Overlay & Blur`, `Floating-Button`, `Rechtliche Links`.
- POT-Datei um 23 neue i18n-Strings erweitert.
- Dokumentation aktualisiert: `README.md` (zwei neue Sektionen), `ACTIVE_CODE_MAP.md` (neue Methoden + Optionstabelle), `DECISIONS.md` (neuer ADR-12), `RELEASE_CHECKLIST.md` (Testpunkte für die neuen Features).
- Performance-Vorgaben eingehalten: keine zusätzlichen Event-Listener, keine MutationObserver, kein Polling, kein Frontend-Scan; Overlay nur sichtbar wenn Banner sichtbar; Blur konservativ voreingestellt (4 px); Reopen-Position via CSS-Selektor; Imprint-Detection nur im Admin mit Cache.

## 0.1.3-test - 2026-05-28

- Testversion 0.1.3 vorbereitet.
- Plugin-Header `Version` und Konstante `LSCC_VERSION` auf `0.1.3` gesetzt.
- UX-Bugfix Banner-Settings: doppelte `Alle akzeptieren` / `Nur notwendige` Buttons im Settings-Modus entfernt. Im Markup (`light-swiss-cookie-consent.php`) bleibt im `.lscc__actions--settings`-Block nur der `Auswahl speichern`-Submit-Button; in `assets/js/banner.js` sind die zugehoerigen `data-lscc-settings-accept-all` / `data-lscc-settings-necessary` Event-Listener entfernt.
- Privacy Check Content Scan v0.2 in `includes/privacy-check.php` ergaenzt: neue private Methoden `render_content_scan_section`, `render_content_scan_results`, `run_content_scan`, `get_scannable_post_types`, `get_post_type_label`, `get_content_scan_patterns`. Button-getriggert ueber `lscc_run_content_scan` POST mit Nonce `lscc_content_scan` und `current_user_can('manage_options')`.
- Content Scan arbeitet ausschliesslich lokal: ein `WP_Query` ueber `post`, `page` und alle public Custom Post Types, `post_status=publish`, `posts_per_page=200`. Keine externen Requests, kein Crawler, kein Auto-Block.
- POT-Datei um 23 neue i18n-Strings fuer Content-Scan-UI, Post-Type-Labels, Service-Namen und Empfehlungen erweitert.
- `README.md` um Sektion `Privacy Check` ergaenzt (Startseiten-Pruefung + Content Scan).
- `RELEASE_CHECKLIST.md` um Content-Scan- und UX-Bugfix-Checkpunkte ergaenzt.
- `ACTIVE_CODE_MAP.md` im Abschnitt `includes/privacy-check.php` um die neuen Methoden erweitert.
- `CHANGELOG.md` um Eintrag `0.1.3-test` erweitert.
- Installierbare Test-ZIP `light-swiss-cookie-consent-v0.1.3-test.zip` aus dem aktuellen `main`-Stand neu erzeugt.
- i18n- / Locale-Task umgesetzt (immer noch v0.1.3, kein Versionsbump):
  - Neue Locale-Tabelle `Light_Swiss_Cookie_Consent::get_neutral_banner_text_table()` mit neutralen Default-Banner-Texten für `de`, `en`, `fr`, `it`, `tr`, `hu`.
  - Neue Helper `get_neutral_banner_text()`, `resolve_neutral_banner_text_for_locale()` und `extract_language_prefix()`. Akzeptieren Locale-Varianten wie `de_CH`, `de-CH`, `de_DE`, `de_AT`, `en_GB`, `pt_BR`; mappen auf 2- bis 3-Buchstaben-Sprachpräfix; Fallback auf Englisch bei unbekannten Sprachen.
  - `get_default_options()` ruft beim Plugin-Default `get_neutral_banner_text()` statt des hartcodierten Sie-Texts.
  - Alter Sie-Text aus PHP-Default entfernt; entsprechende msgid aus POT entfernt (verwaiste Übersetzung vermieden).
  - Bestehende ASCII-Workarounds in deutschen UI-Texten umgestellt: `Pruefen` -> `Prüfen`, `Sicherheitspruefung` -> `Sicherheitsprüfung`, `Primaerbutton` -> `Primärbutton`, `Sekundaerbutton` -> `Sekundärbutton`, `Laedt` -> `Lädt`, `Fuer` -> `Für`, `ueber` -> `über`, `veroeffentlichten` -> `veröffentlichten`, `Beitraegen` -> `Beiträgen`, `oeffentlichen` -> `öffentlichen`, `spaeter` -> `später`, `Ungueltige` -> `Ungültige`. POT-msgids synchron geändert.
  - Schweizer Schreibweise eingehalten: alle deutschen Texte mit echten Umlauten, kein ß.
  - `README.md`, `ACTIVE_CODE_MAP.md`, `DECISIONS.md` (neuer ADR-11), `CHANGELOG.md` ergänzt.

## 0.1.1-test - 2026-05-28

- Testversion 0.1.1 vorbereitet.
- Plugin-Header `Version` und Konstante `LSCC_VERSION` auf `0.1.1` gesetzt.
- `CHANGELOG.md` um Eintrag `0.1.1-test` erweitert.
- Installierbare Test-ZIP `light-swiss-cookie-consent-v0.1.1-test.zip` aus dem aktuellen `main`-Stand neu erzeugt (ohne `.git`, `.vscode`, andere ZIPs, temporaere Dateien).

## 0.1.0 - 2026-05-28

- Dokumentationsstruktur konsolidiert:
  - `PROJECT_BRIEF.md` im Plugin-Ordner angelegt.
  - `ACTIVE_CODE_MAP.md` im Plugin-Ordner angelegt.
  - `DECISIONS.md` im Plugin-Ordner angelegt.
- Root-Stubs bereinigt: leere RTF-Stubs (`PROJECT_BRIEF.md`, `ACTIVE_CODE_MAP.md`, `DECISIONS.md`, `DEV_LOG.md`, `RELEASE_CHECKLIST.md`) im Projekt-Root geloescht. Die echten Markdown-Dateien liegen ausschliesslich im Plugin-Ordner.
- `light-swiss-cookie-consent-v0.1.0.zip` im Root unveraendert belassen.
- `MASTER_HANDBUCH.md` von RTF nach echtes UTF-8-Markdown migriert. Inhalt unveraendert; RTF-Steuerzeichen entfernt, deutsche Umlaute und typografische Anfuehrungszeichen hergestellt; Versionssektion am Anfang ergaenzt.
- Master-Datei in `PROJECT_BRIEF.md` und `DECISIONS.md` als verpflichtende Lektuere referenziert.
- Hinweis: `MASTER_HANDBUCH.md` gilt ab jetzt als verpflichtende Vorrangs- und Kontinuitaetsquelle bei Architektur-, Scope- und Philosophie-Entscheidungen.

## 0.1.0 - 2026-05-27

- Sicherheits- und Architekturpruefung durchgefuehrt.
- Erste Haertungen umgesetzt:
  - zentrale Options-Sanitization
  - strengere Consent-Strukturpruefung
  - strengere Kategoriepruefung
  - sichereres Script-Attribut-Handling
  - `SameSite=Lax` und `Secure` bei HTTPS fuer Consent-Cookie
- Version `0.1.0` vorbereitet.
- `LSCC_DEBUG` vorbereitet.
- Shortcode `[simple_cookie_settings]` fuer Widerruf/Einstellungen vorbereitet.
- Sprachstruktur fuer `de_CH`, `en_US`, `fr_FR`, `it_IT`, `tr_TR` und `hu_HU` vorbereitet.
- Git-/Release-Grundlagen vorbereitet.
- Privacy Check v0.1 vorbereitet.
- Service-Komponenten v0.1 vorbereitet.
