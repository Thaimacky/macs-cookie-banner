# Changelog

Alle nennenswerten Aenderungen an Mac's Cookie Banner (vormals Light Swiss Cookie Consent) werden in dieser Datei dokumentiert.

Das Format orientiert sich an "Keep a Changelog". Die Versionierung folgt semantischer Versionierung:

- `PATCH` fuer Bugfixes und Sicherheitskorrekturen
- `MINOR` fuer neue Features
- `MAJOR` fuer Architektur- oder Kompatibilitaetsaenderungen

## 1.6.1 - 2026-12-19

**Korrektur zu 1.6.0: kein Layout-Sprung bei Knopf-Position links (ADR-50, Nachtrag).**

- Bei «unten links» und «oben links» wanderte das kleine «×» zum Ausblenden während der Verwandlung voll ↔ Keks-Symbol mit der rechten Kante des Knopfs mit (Layoutverschiebung bis 0,0004, nicht sichtbar). Es ist jetzt während der rund 200 ms ausgeblendet und erscheint danach wieder. CLS durch den Knopf 0 auf allen vier Positionen. Gefunden beim Update-Test von 1.6.0.
- Sonst keine Änderung. Version 1.6.0 → **1.6.1** (Bugfix → PATCH).
- Rückweg: Release 1.6.0 installieren.

## 1.6.0 - 2026-12-19

**Knopf «Cookie-Einstellungen» beim Laden voll, beim Scrollen das Keks-Symbol: neuer Standard für alle Websites (ADR-50).** 1.5.0 wurde nie veröffentlicht; 1.6.0 enthält alles aus 1.5.0 (Consent Mode v2, GTM-Kategorie, Zustimmungsrate, WP-Rocket-Korrektur, siehe unten), ausser der 1.5.0-Umstellung auf das reine Symbol.

### Neuer Standard für den Knopf «Cookie-Einstellungen»

- Entscheid Marcel vom 2026-12-18: Der volle Knopf unten ist auf vielen Websites zu dominant. Neu steht er beim Laden in voller Grösse; nach 100 px Scrollen wird er zum kleinen Keks-Symbol (44 × 44 px), ganz oben wieder voll. Beim Darüberfahren und bei Tastaturfokus klappt der Text auf.
- Der Wechsel passiert **immer nach 100 px**, auch auf Seiten mit grossem Titelbild (Entscheid Marcel vom 2026-12-19). Grund: Bei «Hero automatisch erkennen» bliebe der volle Knopf auf Avada-Seiten bis unter das Titelbild stehen und träfe dort auf den «Nach oben»-Pfeil. Die automatische Erkennung und der Hero-Selektor bleiben als Option.
- **Bestehende Websites:** beim Update einmalig umgestellt: Jede Website mit der Darstellung «Immer vollständig anzeigen» bekommt die neue Darstellung, auch wenn «vollständig» ausdrücklich gespeichert war. Ausdrückliche, einmalige Ausnahme von ADR-27 (Entscheid Marcel vom 2026-12-18). «Nur Cookie-Symbol» und «Beim Scrollen verkleinern» bleiben unverändert, ebenso Farben, Position, Text, Abstände und «Am Seitenende ausblenden». Websites ohne gespeicherte Darstellung zeigen den neuen Standard ohne Datenbank-Schreibzugriff. Die Einstellungsseite meldet die Umstellung einmal, bis zum nächsten Speichern. Danach wird eine Änderung in den Einstellungen nie mehr überschrieben.
- «Immer vollständig anzeigen» bleibt wählbar.
- Das Zustimmungsfenster beim ersten Besuch ist unverändert.

### Ruhig und schnell

- **Kein Layout-Sprung:** Der Wechsel zwischen vollem Knopf und Keks-Symbol verursacht keine Layoutverschiebung (CLS durch den Knopf 0 auf 320 bis 1920 px). Der Knopf hat in beiden Zuständen dieselbe Höhe und bleibt an seiner Ecke verankert.
- **Nie das LCP-Element:** Banner und Knopf werden in 10 ms eingeblendet (nicht wahrnehmbar). Chrome zählt sie damit nicht mehr als grösstes Element; vorher war der Bannertext auf Handys und auf textarmen Seiten oft das LCP-Element.
- Aufgeklappt (Darüberfahren, Tastaturfokus) tritt der «Nach oben»-Pfeil kurz zur Seite, damit sich nichts überlappt.
- Der Tooltip liest seinen Text aus dem `aria-label`. Damit übersetzen WPML, Polylang und TranslatePress Text, `aria-label` und Tooltip gleich.

### Aus 1.5.0 (nie separat veröffentlicht)

- Google Consent Mode v2 im `<head>` vor allen Google-Tags (Standard denied, Update bei jeder Wahl), von WP Rocket nicht verzögert.
- Einstellung «GTM und Google-Tag (GTM-, GT-, G-) laden mit Zustimmung zu»: Statistik (Standard) | Marketing | Statistik und Marketing; Datenschutz-Check warnt bei AW-/GT- mit «Statistik».
- Anonyme Zustimmungsrate als Tagessumme, Abruf `wp mcb consent-stats`.
- WP Rocket «Remove Unused CSS»: ganze `banner.css` in der Safelist, einmaliges Neuberechnen beim nächsten Admin-Aufruf eines Administrators.
- Knopf auf Ebene 9990 (unter Theme-Menüs, Chat-Fenstern, «Nach oben»-Pfeil), Datenschutz-Check prüft den Fusszeilen-Link «Cookie-Einstellungen».
- Details: Abschnitt 1.5.0 unten und ADR-49. Die dort beschriebene Umstellung auf das reine Cookie-Symbol entfällt; sie ist durch die Umstellung oben ersetzt.

### Unverändert

- Consent-Speicherung, Widerruf-Logik, `MCB_CONSENT_VERSION`, Delay-JS-Ausschluss der gesperrten Skripte, Zustimmungsfenster.
- Version 1.5.0 → **1.6.0** (neuer Standard → MINOR).

### Bekannte Grenzen

- Mit der Option «Cookie-Icon auch in der vollen Version zeigen» (Standard aus) verschiebt sich das Symbol beim Wechsel minimal (CLS höchstens 0,0011, weit unter dem Google-Grenzwert 0,1).
- Ein Sprachumschalter von TranslatePress unten rechts (eigene Einstellung von TranslatePress) liegt über dem Knopf. Abhilfe pro Website: Umschalter oder Knopf nach links, oder Abstand Y erhöhen.

### Rückweg

- Release-ZIP 1.4.0 installieren (Hochladen, «Ersetzen») und Cache leeren. Umgestellte Websites behalten in 1.4.0 die Darstellung «Beim Scrollen verkleinern» (nach der eingestellten Scrollweite, Standard 100 px); wer den vollen Knopf zurück will, wählt «Immer vollständig anzeigen» und speichert. Die 1.5.0-Optionen und die Zähltabelle bleiben gespeichert und werden von 1.4.0 ignoriert.

## 1.5.0 - 2026-11-29 (nie veröffentlicht, enthalten in 1.6.0)

**Cookie-Symbol auf allen Websites, Google Consent Mode v2, Kategorie für GTM/Google-Tags, anonyme Zustimmungsrate, WP-Rocket-Korrektur (ADR-49).**

### 1. Wiederöffnen-Knopf als Cookie-Symbol

- Der Knopf «Cookie-Einstellungen» ist jetzt standardmässig ein kleines, rundes Cookie-Symbol (44 × 44 px, Position links/rechts wie bisher einstellbar).
- **Bestehende Websites:** beim Update einmalig auf das Symbol umgestellt — ausser die Darstellung wurde seit 1.3.0 ausdrücklich gespeichert (diese Wahl bleibt). Ausdrückliche, einmalige Ausnahme von ADR-27 (Entscheid Marcel vom 2026-11-28). Die Einstellungsseite meldet die Umstellung einmal.
- Barrierefrei: `aria-label` «Cookie-Einstellungen» (DE/EN/FR), per Tastatur erreichbar, sichtbarer Fokus, Tooltip «Cookie-Einstellungen» beim Darüberfahren und bei Tastaturfokus. Kontrast mit der Standardfarbe: Symbol zu hellem Hintergrund 4,7:1, zu dunklem 3,8:1, Cookie zu Symbol 4,7:1.
- Liegt jetzt unter typischen Theme-Overlays (Ebene 9990): Handy-Menüs, Chat-Fenster und Avadas «Nach oben»-Pfeil decken das Symbol ab, nicht umgekehrt.
- Das Ruhen am Seitenende (1.4.0) bleibt: zulässig, weil der Widerruf jederzeit einfach möglich bleibt (Symbol kommt bei jeder Aktivität zurück, dazu der Fusszeilen-Link). Der Datenschutz-Check prüft neu, ob ein Link «Cookie-Einstellungen» vorhanden ist.

### 2. WP Rocket «Remove Unused CSS»

- Safelist enthält jetzt die ganze Datei `banner.css` sowie `.lscc(.*)` und `.mcb-(.*)` (behebt ungestaltete Banner und fehlende Zustände wie `.lscc-media`, `.lscc-yotu-consent`, `html.mcb-reopen-…`).
- Beim Update einmal das Used CSS von WP Rocket neu berechnen lassen (WP Rockets eigener Weg «Clear Used CSS», Filter `rocket_saas_clean_all`; läuft beim nächsten Admin-Aufruf eines Administrators). Es wird keine WP-Rocket-Einstellung gespeichert.

### 3. Google Consent Mode v2 und Kategorie für GTM/Google-Tags

- Im `<head>` vor allen Google-Tags: `gtag('consent','default')` mit `ad_storage`, `ad_user_data`, `ad_personalization`, `analytics_storage` = denied, `wait_for_update` 500. Bei gespeicherter Wahl sofort `consent update`; bei jeder Zustimmung zuerst `consent update`, dann werden die gesperrten Skripte aktiviert. Das Skript wird von WP Rocket nicht verzögert (eigene Ausnahme) und vom Tracking-Schutz nie gesperrt. Abschaltbar.
- Neue Einstellung «GTM und Google-Tag (GTM-, GT-, G-) laden mit Zustimmung zu»: Statistik (Standard, wie bisher) | Marketing | Statistik und Marketing (beides nötig). Google Ads (AW-) lädt weiterhin nur mit Marketing.
- Datenschutz-Check: Warnung, wenn AW- oder GT- vorkommt und GTM/Google-Tag nur «Statistik» brauchen, mit Empfehlung «Statistik und Marketing».

### 4. Zustimmungsrate zählen

- Nur Tagessummen: alle akzeptiert / nur notwendige / eigene Auswahl (je Kategorie) / ohne Entscheid geschlossen. Keine IP-Adresse, kein Cookie, keine Kennung, keine URL. 13 Monate aufbewahrt, danach gelöscht. Abruf: `wp mcb consent-stats` (Tage, Zeitraum, Summe, Tabelle/CSV/JSON). Abschaltbar.

### Unverändert

- Consent-Speicherung, Widerruf-Logik, `MCB_CONSENT_VERSION`, Delay-JS-Ausschluss der gesperrten Skripte.
- Version 1.4.0 → **1.5.0** (neue Funktionen → MINOR).

### Rückweg

- Release-ZIP 1.4.0 installieren (Hochladen, «Ersetzen») und Cache leeren. Die neuen Optionen und die Zähltabelle bleiben gespeichert und werden von 1.4.0 ignoriert; die auf «icon» umgestellte Darstellung zeigt 1.4.0 ebenfalls als Symbol.

## 1.4.0 - 2026-11-17

**Neu: Schwebende Bedienelemente ruhen am Seitenende (ADR-48).** Ganz unten auf der Seite verdeckten der Cookie-Button und Avadas «Nach oben»-Pfeil auf Tablets und Laptops die Footer-Links «Datenschutz» und «Impressum». Ab 1.4.0 blenden sie dort nach einer Wartezeit ohne Aktivität aus, damit die Links frei sind, und erscheinen bei jeder Aktivität sofort wieder.

**Release-Hinweis:** 1.3.0 (drei Darstellungsvarianten, ADR-47) wurde nicht separat veröffentlicht. Das Release 1.4.0 enthält 1.3.0 vollständig; der Abschnitt 1.3.0 unten gilt mit.

### Verhalten

- **Ruhen:** Ist die Seite bis zum Ende gescrollt (höchstens 2 px Abstand; eine Seite kürzer als das Fenster gilt als «am Ende»), blenden der Cookie-Button und die eingestellten weiteren Elemente nach der Wartezeit (Standard 5 s) ohne Aktivität aus: Deckkraft in 0,7 s auf 0, danach `visibility:hidden` und `pointer-events:none`. Links darunter sind klickbar.
- **Nicht ruhen**, solange der Mauszeiger über dem Button oder einem weiteren Element liegt, eines davon den Tastaturfokus hat oder der Button aufgeklappt ist. Danach beginnt die Wartezeit neu.
- **Zurück, sofort** (Einblenden 0,35 s): bei Scrollen, Mausrad, Wischen, jeder Taste sowie bei Tippen oder Mausbewegung ausserhalb des 140-px-Randbandes auf der Seite des Buttons (unten bzw. oben). Eine Bewegung im Band holt nichts zurück, damit der Weg zum Footer-Link frei bleibt. Nach dem Schliessen des Banners ist der Button wieder sichtbar.
- **Weitere Elemente:** Einstellung mit CSS-Selektoren, Standard `#toTop` (Avadas «Nach oben»-Pfeil). Ohne passendes Element keine Wirkung; ungültige Selektoren werden ignoriert.
- **Bewegung reduzieren:** ohne Übergang, die Elemente verschwinden und erscheinen direkt.
- Gilt für alle drei Darstellungsvarianten; bei Position «Versteckt» läuft nichts.

### Einstellungen (Abschnitt «Floating-Button — Feinjustierung»)

- «Am Seitenende ausblenden (empfohlen)» (Standard an), «Wartezeit am Seitenende» (2–30 s, Standard 5), «Weitere schwebende Elemente mit ausblenden» (Standard `#toTop`).
- Empfehlung: im Footer zusätzlich einen Link «Cookie-Einstellungen» mit `data-lscc-open-consent-settings` (oder `[simple_cookie_settings]`).

### Bestehende Websites

- Die Funktion ist **auch auf bestehenden Websites nach dem Update aktiv** (Standard an, auch ohne gespeicherte Option). Das ist eine ausdrückliche, einmalige Ausnahme von ADR-27 (Entscheid Marcel vom 2026-11-17). Beim Update wird nichts in die Datenbank geschrieben; die Checkbox ist der Not-Aus.
- Mit ausgeschalteter Option: keine Listener, Darstellung pixelgleich zu 1.3.0.
- WP Rocket «Unbenutztes CSS entfernen»: neue Klassen stehen in der Safelist; nach dem Update einmal «Used CSS leeren».

### Unverändert

- Consent-Logik, Widerruf, Tracking-Schutz, Delay-JS-Ausschluss, `MCB_CONSENT_VERSION`. Kein Ausweichen oder Verschieben des Buttons, kein `padding-bottom` auf `body`.
- Version 1.3.0 → **1.4.0** (neue Einstellung → MINOR).

### Rückweg

- Release-ZIP 1.2.0 installieren (Hochladen, «Ersetzen») und Cache leeren. 1.3.0 wurde nicht veröffentlicht.

## 1.3.0 - 2026-11-14

**Drei Darstellungsvarianten für den Floating-Button (ADR-47).** Statt der einzelnen Verkleinerungs-Optionen aus 1.2.0 gibt es eine Auswahl «Darstellung des Floating-Buttons»:

- **Nur Cookie-Symbol (Standard für Neuinstallationen):** von Anfang an ein rundes Cookie-Icon (48×48 px) ohne Text, unabhängig von der Scrollposition. Klappt bei Mauszeiger oder Tastaturfokus nicht auf. Form, Grösse, Farben, Position und Schatten wie eingestellt.
- **Immer vollständig anzeigen:** der bisherige Button mit Beschriftung, ohne Verkleinerung.
- **Beim Verlassen des Hero-Bereichs verkleinern:** zu Beginn voll, nach dem Hero als Icon, beim Zurückscrollen wieder voll (Übergang wie 1.2.0, Aufklappen bei Maus/Tastatur abschaltbar). Der Hero wird so bestimmt: 1. Hero-Selektor aus den Einstellungen, 2. automatische Erkennung (`[data-mcb-hero]`, `#hero`, `.hero`, Avada-Slider, Avada-Seitentitel, erster Avada-Container im Inhalt `#main .post-content > .fusion-fullwidth`, Gutenberg-Cover), nur wenn das Element im ersten Bildschirm beginnt und 120 px bis 1,5 Bildschirme hoch ist, 3. ohne Hero: Scrollweite (Standard 100 px, spätestens nach dem ersten Bildschirm).

Die Einstellungsseite zeigt unter der Auswahl nur die Zusatzoptionen der gewählten Variante. Barrierefreiheit in allen Varianten über `aria-label` (DE «Cookie-Einstellungen», EN «Cookie settings», FR «Paramètres des cookies»).

### Bestehende Websites (Migration)

Beim Update wird nichts in die Datenbank geschrieben; die Darstellung wird beim Lesen aus den bisherigen Einstellungen abgeleitet. Erst Speichern legt die neue Option ab.

| Stand vor dem Update | Darstellung ab 1.3.0 | Verhalten |
|---|---|---|
| 1.1.x oder älter (Option nie gespeichert) | Immer vollständig | unverändert, pixelgleich zu 1.1.1 |
| 1.2.0, Verkleinerung aus | Immer vollständig | unverändert |
| 1.2.0, Verkleinerung an | Beim Verlassen des Hero-Bereichs verkleinern | wie 1.2.0: Selektor, Scrollweite, Form, Grösse, Ausklappen und Icon übernommen; automatische Hero-Erkennung **aus** (gab es in 1.2.0 nicht) |
| Neuinstallation 1.2.0 (Verkleinerung an geseedet) | Beim Verlassen des Hero-Bereichs verkleinern | wie 1.2.0 (s. o.) |
| Neuinstallation ab 1.3.0 | Nur Cookie-Symbol | neuer Standard |

Die Einstellungsseite zeigt einen Hinweis mit der unveränderten Darstellung, bis einmal gespeichert wurde.

### Weitere Änderungen

- WP Rocket «Unbenutztes CSS entfernen»: zusätzlich `lscc-reopen--square` und `lscc-reopen--with-icon` in der Safelist. Nach einem Wechsel der Darstellung einmal «Used CSS leeren» (Hinweis in den Einstellungen).
- Version 1.2.0 → **1.3.0** (neue Einstellung → MINOR gemäss VERSIONING.md, Entscheidung Marcel). Die Arbeitsnummer 1.2.1 wurde nie veröffentlicht.

### Unverändert

- Consent-Logik, Tracking-Schutz, Widerruf, `MCB_CONSENT_VERSION`, Delay-JS-Ausschluss.

### Rückweg

- Release-ZIP 1.2.0 installieren (Hochladen, «Ersetzen»). Die Option `reopen_compact` wird mitgeführt: «Nur Cookie-Symbol» und «Hero» erscheinen in 1.2.0 als «beim Scrollen verkleinern», «Immer vollständig» als volle Version.

## 1.2.0 - 2026-11-14

**Neu: Der Button «Cookie-Einstellungen» wird beim Scrollen zum kleinen Cookie-Icon (ADR-46).** Oben auf der Seite zeigt er wie bisher die volle Beschriftung. Sobald gescrollt wird, wird er zu einem runden Icon-Button und nimmt kaum noch Platz ein; ganz oben erscheint wieder die volle Version.

### Added

- **Kompaktmodus:** ab 100 px Scrollweite (einstellbar, spätestens nach dem ersten Bildschirm) oder erst nachdem ein bestimmtes Element (CSS-Selektor, z. B. der Hero-Container) ganz aus dem Bild gescrollt ist. Kompakt: 48×48 px rund (wahlweise quadratisch mit Radius 6 px, Grösse 44–64 px), Cookie-Icon als Inline-SVG in der Textfarbe, gleiche Farben und gleicher Schatten wie die volle Version.
- **Barrierefreiheit:** Die Beschriftung ist im kompakten Zustand nur visuell versteckt; der Button trägt immer das `aria-label` mit der übersetzten Beschriftung (DE «Cookie-Einstellungen», EN «Cookie settings», FR «Paramètres des cookies»). Das × ist im kompakten Zustand ausgeblendet. Klickfläche mindestens 44×44 px, Fokus sichtbar. Mit der Maus (Desktop) oder per Tastaturfokus klappt der Button wieder zur vollen Beschriftung auf (abschaltbar).
- **Übergang** ca. 200 ms; bei «Bewegung reduzieren» im Betriebssystem ohne Animation. Passiver Scroll-Listener mit `requestAnimationFrame`, kein Framework.
- **Option «Cookie-Icon auch in der vollen Version zeigen».**
- **CSS-Variablen fürs Theme-CSS**, z. B. gegen Konflikte mit einem «Nach oben»-Pfeil: `--mcb-reopen-offset-x`, `--mcb-reopen-offset-y`, `--mcb-reopen-size`, `--mcb-reopen-left` / `--mcb-reopen-right` (Seite wechseln, die andere auf `auto`). Beispiel Avada (Pfeil unten rechts 12 px, 34×34 px): Offset Y 58 px.
- **WP Rocket «Unbenutztes CSS entfernen»:** Die Zustandsklassen, die erst das JavaScript setzt, stehen in der Safelist (`rocket_rucss_safelist`).

### Wichtig

- **Bestehende Websites:** Die Funktion bleibt nach dem Update **aus** (ADR-27). Die Einstellungsseite zeigt «Neue Funktion verfügbar»; einschalten unter «Floating-Button — beim Scrollen verkleinern». **Neuinstallationen:** an.
- Mit ausgeschalteter Funktion ist der Button pixelgleich zu 1.1.1. Neu ist nur das `aria-label`.
- Auf Websites mit WP Rocket «Unbenutztes CSS entfernen» nach dem Einschalten einmal «Used CSS leeren», sonst bleibt der Button bis zur nächsten Neuberechnung in voller Grösse.
- Update und Speichern leeren den Seiten-Cache wie bisher (ADR-43).

### Unverändert

- Consent-Logik, Tracking-Schutz, Widerruf, `MCB_CONSENT_VERSION`, Delay-JS-Ausschluss (ADR-41).
- Version 1.1.1 → **1.2.0** (neues Feature → MINOR).

### Rückweg

- Release-ZIP 1.1.1 installieren (Hochladen, «Ersetzen») und Cache leeren. Die neuen Optionen bleiben gespeichert und werden von 1.1.1 ignoriert.

## 1.1.1 - 2026-11-10

**Sicherheitskorrektur: Das Plugin-ZIP enthält nur noch Dateien, die das Plugin zur Laufzeit braucht (ADR-45).** Bis einschliesslich 1.1.0 enthielt das ZIP auch die Entwickler-Dateien des Projekts (Projekt-Doku `*.md`, `.gitignore`/`.gitattributes`, `tools/`, `composer.json` von plugin-update-checker). Diese lagen auf den Websites öffentlich abrufbar im Plugin-Ordner. WordPress ersetzt beim Update den ganzen Plugin-Ordner, deshalb verschwinden die Dateien mit dem Update auf 1.1.1 von den Servern.

### Fixed

- **`tools/build-zip.ps1` arbeitet mit einer Positivliste.** Ins ZIP kommen nur die Hauptdatei, `uninstall.php` und `readme.txt` (falls vorhanden), `includes/`, `assets/` und `languages/*.mo|*.po|*.pot`. Die Lizenzdatei von plugin-update-checker (`license.txt`) bleibt drin.
- **Harte Prüfung am Ende des Builds:** Das fertige ZIP wird neu geöffnet. Enthält es eine `.md`-Datei, eine Datei oder einen Ordner mit Punkt am Anfang, `tools/`, `tests/`, `node_modules/`, `_BUILD_OUTPUT/`, `.claude/`, `composer.json`/`composer.lock` oder `package.json`, wird das ZIP gelöscht und der Build bricht ab.
- **`.gitattributes`:** `export-ignore` für dieselben Dateien, damit auch eine GitHub-Quell-ZIP (`git archive`) keine Entwickler-Dateien enthält.

### Unverändert

- Keine Änderung an Funktionen, Texten, Einstellungen, Consent-Logik oder `MCB_CONSENT_VERSION`. Im Plugin-Code ändert sich nur die Versionsnummer.
- Version 1.1.0 → **1.1.1** (Sicherheitskorrektur → PATCH).

### Rückweg

- Nur im Notfall: Release-ZIP 1.1.0 installieren (Hochladen, „Ersetzen"). **Achtung:** 1.1.0 und alle älteren Release-ZIPs bringen die Entwickler-Dateien zurück auf den Server. Danach so bald wie möglich wieder 1.1.1 installieren.

## 1.1.0 - 2026-11-10

**Neu: Offenlegung von Diensten ohne Einwilligung (ADR-44).** Das Plugin erkennt Infrastruktur-Dienste wie Optimole (Bild-CDN), Cloudflare und WP Rocket selbst, führt sie in einer Liste und liefert fertige Abschnitte für die Datenschutzerklärung — damit nach einem Plugin-Wechsel oder -Update nichts vergessen geht. Diese Dienste werden nie blockiert.

### Added

- **Admin → Mac's Cookie Banner → Offenlegung:** Liste „Dienste ohne Einwilligung (offenlegungspflichtig)". Erkannte Dienste werden automatisch eingetragen (mit Kennzeichen und Datum), manuelle Einträge bleiben unangetastet, nicht mehr erkannte Dienste werden markiert statt gelöscht. Admin-Notiz bei neu erkannten Diensten.
- **Erkennung** ohne zusätzliche Requests: aktive Plugins (Optimole, WP Rocket, Cloudflare-Plugin) sowie HTML und Server-Header der vom Privacy Check geprüften Seite (`*.i.optimole.com`, `/cdn-cgi/`, `server: cloudflare`, `cf-ray`). Erweiterbares Register (Filter `mcb_infra_service_registry`).
- **Shortcode `[lscc_privacy_services]`** für die Datenschutzerklärung: pro Dienst Anbieter mit Firmenname und Sitz, Zweck, verarbeitete Daten, Rechtsgrundlage, Drittlandübermittlung und Link zur Datenschutzerklärung des Anbieters — Deutsch, Englisch, Französisch (folgt der WPML-Sprache), jeder Text überschreibbar. Anbieterangaben aus den offiziellen Anbieterseiten, mit Quellen im Code. **Die Texte sind Vorlagen und müssen rechtlich geprüft werden.**
- **Bannerzeile „Technisch notwendige Dienste"** in den Banner-Einstellungen (Standard AN).
- **Privacy Check, Abschnitt „Offenlegung":** prüft, ob die Datenschutzseite jeden Dienst nennt (OK / FEHLT); meldet extern geladene Google Fonts als PROBLEM und Avada „Google Fonts Mode: CDN" als WARNUNG.

### Wichtig

- Erkannte Dienste erscheinen auf der Website **erst nach Bestätigung** („Auf der Website anzeigen"). Das Banner bestehender Websites ändert sich durch das Update daher nicht.
- Speichern der Liste leert den Seiten-Cache (wie andere Einstellungen seit 1.0.9).

### Unverändert

- Consent-Logik, Tracking-Schutz, WP-Rocket-Kompatibilität, `MCB_CONSENT_VERSION`.
- Version 1.0.9 → **1.1.0** (neues Feature → MINOR).

### Rückweg

- Release-ZIP 1.0.9 installieren (Hochladen, „Ersetzen") und Cache leeren. Die Liste bleibt als Option gespeichert und wird von 1.0.9 ignoriert.

## 1.0.9 - 2026-11-09

**Meta Pixel quellenunabhängig blockiert, PixelYourSite-Schutz automatisch aktiv, Seiten-Cache wird nach Updates geleert (ADR-43).** Behebt, dass auf einer Live-Site das Meta Pixel trotz 1.0.8 ohne Zustimmung lud und zwei Sites nach dem Update noch ein veraltetes `banner.js` aus dem WP-Rocket-Cache auslieferten.

### Fixed

- **Meta Pixel ohne Zustimmung:** Der Meta-Pixel-Basiscode (`connect.facebook.net/…/fbevents.js`), z. B. von Hand in ein Header-Feld oder WPCode eingefügt, wird jetzt vom Tracking-Schutz bis zur Zustimmung zu „Marketing" blockiert; das zugehörige `<noscript>`-Pixelbild wird entfernt. Facebook-/Instagram-Embeds bleiben davon getrennt.
- **PixelYourSite lief auf Bestandsseiten weiter**, weil der Schalter seit 1.0.8 auf AUS stand: er wird beim Update auf 1.0.9 **einmalig automatisch eingeschaltet** (ein späteres manuelles Ausschalten bleibt bestehen).
- **Veralteter Cache nach Updates:** neues Modul `includes/cache-purge.php` leert nach jedem Plugin-Update/-Aktivieren und nach jeder Einstellungsänderung den Seiten-Cache — bei WP Rocket inkl. der minifizierten JS/CSS-Dateien (`rocket_clean_minify()`), zusätzlich LiteSpeed, W3 Total Cache, WP Super Cache, SiteGround Optimizer, Autoptimize (jeweils nur, wenn installiert).

### Added

- Testwerkzeug: Mobil-Modus (`MOBILE=1`) und zusätzliche Chrome-Argumente (`CHROME_ARGS`).

### Unverändert

- Banner-Skript wird bewusst **nicht** von WP Rocket Delay JS / Cloudflare Rocket Loader ausgenommen (sonst Reihenfolgeprobleme mit jQuery-abhängigen Skripten). Kein `nowprocket`-Attribut (wirkt in WP Rocket nicht).
- `MCB_CONSENT_VERSION`, Consent-Speicherung, Widerruf, `#cookie-settings`.
- Version 1.0.8 → **1.0.9**.

### Rückweg

- Release-ZIP 1.0.8 installieren (Plugins → Installieren → Hochladen, „Ersetzen") und Cache leeren. Einstellungen bleiben erhalten.

## 1.0.8 - 2026-11-09

**Sicherheits-Bugfix, PixelYourSite, Mailchimp, Widerruf (ADR-41, ADR-42).** Seitenoptimierer wie WP Rocket „Delay JavaScript execution" können blockierte Tracking-Skripte nicht mehr reaktivieren. PixelYourSite (Meta Pixel u. a.) läuft auf Wunsch erst nach Zustimmung zu „Marketing". Mailchimp Site Tracking wird quellenunabhängig blockiert. Ein Widerruf wirkt sofort.

### Fixed

- **Google Tracking Shield + WP Rocket Delay JS:** Auf Sites mit WP Rocket „Delay JS" wurde ein vom Shield blockiertes Google-Analytics-Tag bei der ersten Maus-/Scroll-Bewegung trotzdem geladen — ohne Zustimmung und auch nach „Nur notwendige". Ursache: WP Rocket liest das erste `type=` im Tag und hielt das Hilfsattribut `data-cookie-type="text/javascript"` für den echten Typ. Der Shield schreibt dieses Hilfsattribut jetzt nur noch bei nicht-standardmässigen Script-Typen.
- **Neu `includes/wp-rocket-compat.php`:** alle vom Plugin blockierten Skripte (`data-cookie-category`) werden zusätzlich über WP Rockets eigenen Filter `rocket_delay_js_exclusions` von Delay JS ausgenommen — unabhängig von Modul und Attributreihenfolge. Ohne WP Rocket ohne Wirkung.

### Added

- **PixelYourSite-Gating** (`includes/pixelyoursite-compat.php`, Schalter „PixelYourSite erst nach Zustimmung zu Marketing ausführen", opt-in): PixelYourSite-Frontend-Skript erst nach Marketing-Consent; pbid-Vorabruf und `<noscript>`-Pixel abgeschaltet; serverseitige Conversions-API-Events aus AJAX-/REST-Anfragen nur mit Zustimmung. Kein Eingriff in cachebare Seiten-Renders.
- Safe by Default: für Neuinstallationen empfohlen EIN und Teil von „Empfohlene Datenschutzeinstellungen wiederherstellen"; bestehende Installationen bleiben unverändert, bis der Schalter aktiviert wird.
- **Mailchimp Site Tracking** (`chimpstatic.com/mcjs-connected`) wird vom Tracking-Schutz (bisher „Google-Tracking-Schutz") bis zur Zustimmung zu „Marketing" blockiert — unabhängig davon, ob „Mailchimp for WooCommerce" oder ein von Hand eingefügtes Theme-Snippet es ausgibt (ADR-42). Wirkt auf allen Installationen mit eingeschaltetem Tracking-Schutz.
- **Widerruf wirkt sofort:** wird eine Kategorie entzogen, stoppt das Banner laufende Google-/Meta-Tracker, löscht deren Cookies (`_ga*`, `_gid`, `_gat*`, `_gcl_*`, `_fbp`, `_fbc`, `pys*`, `pbid`, `mailchimp*`, `_mcid`) und lädt die Seite neu (ADR-42).
- **`#cookie-settings`:** Links auf `#cookie-settings` (auch absolut oder auf andere Seiten derselben Website) und Aufrufe mit diesem Hash öffnen die Cookie-Einstellungen — ersetzt die Hash-Logik älterer, seitenspezifischer Banner (ADR-42).
- `TESTPLAN_CONSENT_RUNTIME.md` + Entwicklerwerkzeug `tools/consent-runtime-test.js` (Headless-Chrome-Besuchersimulation inkl. Interaktionsschritt).

### Unverändert

- Consent-Speicherung, `MCB_CONSENT_VERSION`, Script-Aktivierung in `banner.js`, alle bestehenden Compat-Module.
- Version 1.0.7 → **1.0.8** (Header + `MCB_VERSION`).

### Bekannte Grenzen

- Andere roh ausgegebene Drittanbieter-Skripte ausserhalb von GA4/GTM/Google Ads/Mailchimp werden weiterhin nicht automatisch blockiert (Consent-Code-Manager bzw. Plugin-Konfiguration).
- Drittanbieter-Cookies (z. B. `fr` auf facebook.com) kann kein Banner löschen. Ein Widerruf lädt die Seite neu.

## 1.0.7 - 2026-08-06

**Kritischer Sicherheits-Hotfix.** Google Analytics 4 / Universal Analytics / Google Tag Manager / Google Ads werden jetzt **unabhängig von der Einbindungsquelle** vor Consent blockiert — auch wenn sie nicht als LSCC-Snippet, sondern direkt von Avada, Google Site Kit, Rank Math, einem Theme-Header-Feld oder Custom Code eingebunden werden (ADR-40).

### Added

- **Neues Modul `includes/google-tracking-shield.php`** (opt-in `google_tracking_shield`): serverseitiger Output-Buffer auf dem finalen Frontend-HTML, ausschliesslich echte HTML-Seiten (kein Eingriff in wp-admin, REST, AJAX, Cron, Feeds, robots.txt, Trackbacks). Zwei Ebenen:
  - **Externe `<script src="...">`-Tags** (z. B. `googletagmanager.com/gtag/js`, `gtm.js`, legacy `google-analytics.com/analytics.js`/`ga.js`): über `WP_HTML_Tag_Processor` (WordPress Core seit 6.2) erkannt und in das bestehende LSCC-Blockierformat umgeschrieben.
  - **Zugehöriger Inline-Code** (`gtag('config', ...)`, GTM-Bootstrap): nur blockiert, wenn der **gesamte** Script-Block eindeutig als Google-Tracking-Code erkennbar ist — keine breite Blockade allein wegen Wörtern wie „google"/„dataLayer".
  - Reaktivierung nach Zustimmung über die bestehende `banner.js`-Mechanik — keine neue Consent-Logik.
- **Erkennung erweitert:** `match_vendor()` erkennt jetzt zusätzlich Legacy Universal Analytics (`google-analytics.com/analytics.js`, `.../ga.js`).
- **Not-Aus:** Admin-Checkbox „Google Analytics / GTM / Google Ads unabhängig von der Einbindungsquelle vor Consent blockieren" + unabhängige `wp-config.php`-Konstante `MCB_DISABLE_GOOGLE_SHIELD`.

### Changed — Ausnahme von der Safe-by-Default-Regel (ADR-36-Ausnahme, ADR-40)

- Anders als jede andere Schutzoption in diesem Plugin wird `google_tracking_shield` bei **bestehenden** Installationen beim Update auf 1.0.7 **einmalig automatisch aktiviert** — sonst gilt strikt „Bestand wird nie ungefragt verändert". Grund: eine nachweislich aktive Compliance-Lücke (Tracking vor Einwilligung), die andernfalls auf allen Bestandsseiten unbegrenzt offen bliebe. Nach dieser einmaligen Aktivierung wird die Einstellung **nie wieder** automatisch überschrieben — eine spätere manuelle Deaktivierung bleibt dauerhaft bestehen. Fresh-Installs erhalten den Schutz wie gewohnt über den Safe-by-Default-Mechanismus.
- Version 1.0.6 → **1.0.7** (Header + `MCB_VERSION`). `MCB_CONSENT_VERSION` unverändert.

### Bewusst NICHT umgesetzt

- **Keine** vollständige „Universal Tracking Protection" (separate Architekturstudie, nicht Teil dieses Hotfixes). Keine generische Vendor-Liste über GA4/GTM/Ads hinaus, kein browserseitiger Netzwerk-Guard, keine CSP. Bestehende Compat-Module (Avada YouTube/Maps/Code-Block, Meta Social, YOTU) **unverändert**, nicht entfernt, nicht umgebaut.

### Bekannte Grenze

- Tracking, das ausschliesslich zur Laufzeit dynamisch nachgeladen wird, ohne dass der auslösende Code selbst als `<script>`-Block im Server-Response steht, sowie serverseitig/edge-seitig injiziertes Tracking ausserhalb von WordPress, bleiben unerfasst. Erfasst wird jeder Fall, in dem der GA4-/GTM-/Ads-Ladecode literal in der ausgelieferten HTML-Antwort steht — der ganz überwiegende Teil realer Integrationen, einschliesslich Google Site Kit und des GTM-Container-Snippets samt eigener Laufzeit-Nachladelogik.

## 1.0.6 - 2026-06-28

Datenschutz- und Impressumslink im Banner zeigen auf mehrsprachigen Websites (WPML/Polylang) jetzt auf die Seite der **aktuell aktiven Sprache**. Reine Ziel-URL-Auflösung beim Rendern — **keine** URL-Manipulation, **keine** neuen Optionen, **keine** sprachabhängige Speicherung, Linktexte unverändert (ADR-39).

### Fixed

- **Sprachabhängige Rechtslinks.** Bisher wurden die Linktexte korrekt übersetzt, die Ziel-URLs zeigten jedoch immer auf die deutsche Datenschutz-/Impressumsseite. Ursache: `get_privacy_url()`/`get_imprint_url()` lieferten die gespeicherte Original-URL bzw. die Core-Privacy-URL (`get_privacy_policy_url()`) unverändert aus, ohne Bezug zur aktiven WPML-/Polylang-Sprache. Jetzt wird die **gespeicherte Seite** beim Rendern in die aktuelle Sprache aufgelöst (WPML `wpml_object_id` mit Original-Fallback, Polylang `pll_get_post`); existiert keine Übersetzung, fällt die Auflösung sauber auf die Originalseite zurück.

### Changed

- **Auflösung statt Speicherung.** Neue private Helfer in `macs-cookie-banner.php`: `localize_url()` (URL → Post-ID via `url_to_postid()` → übersetzte ID → `get_permalink()`), `translate_post_id()` (WPML/Polylang-Übersetzung mit Original-Fallback), `is_multilingual()` (Aktiv-Erkennung). Die WordPress-Core-Privacy-Seite wird auf mehrsprachigen Sites direkt über ihre Post-ID (`wp_page_for_privacy_policy`) aufgelöst.

### Bewusst NICHT umgesetzt

- **Keine** URL-String-Manipulation (kein `/en/`-Präfix-Einsetzen), **keine** neue Option, **keine** sprachabhängige Speicherung, **keine** Änderung am Datenmodell, am Consent, am Banner-Layout oder an den Linktexten. Auf einsprachigen Websites bleibt das Verhalten exakt unverändert (kein Code-Pfad aktiv).

## 1.0.5 - 2026-06-23

Brevo (Sendinblue) als Vendor erkannt/klassifiziert; Google-reCAPTCHA-Erkennung verbessert und klar eingeordnet. **Reine Erkennung/Scanner — kein aktives Gating, keine Formular-Manipulation, keine neue Option/Kategorie** (ADR-38).

### Added

- **Brevo (Sendinblue) erkannt.** Neuer Vendor `brevo` in `match_vendor()` (`brevo.com`, `sendinblue`, `sibautomation.com`, `sibforms.com`, `window.sib`, `window.Brevo`, `sib-tracker`, `sib-form`, `sib-container`, `sibwp_form`). Label „Brevo (Sendinblue)", Default-Kategorie (Auto-Vorschlag) = **marketing**. Privacy-Check Surface-Scan-Zeile + Content-Scan-Muster.
- **Google reCAPTCHA — Erkennung verbessert.** `match_vendor()` zusätzlich `gstatic.com/recaptcha`, `recaptcha/api.js`, `recaptcha/enterprise.js` (deckt v2/v3/Enterprise; `?render=<sitekey>` via `api.js`); bestehend `google.com/recaptcha`, `grecaptcha`. Neuer Content-Scan-Eintrag. Vendor/Label unverändert (`recaptcha` / „Google reCAPTCHA").

### Changed

- **reCAPTCHA-Empfehlung geschärft (Surface + Content Scan):** „Sicherheits-/Formular-Funktion mit Datentransfer an Google — consent-pflichtig, **aber** hartes Vor-Consent-Blockieren kann Formulare beschädigen (Absenden schlägt fehl). MCB blockiert reCAPTCHA **nicht** automatisch. Formular-/Plugin-eigene Consent-Lösung bzw. v2-on-submit prüfen; spätere Option: Consent-on-Interaction."
- Version 1.0.4 → **1.0.5** (Header + `MCB_VERSION`). `MCB_CONSENT_VERSION` unverändert.

### Bewusst NICHT umgesetzt

- Kein reCAPTCHA-Gating/-Placeholder, kein Formular-Hooking, keine Form-Plugin-Spezialmodule (CF7/WPForms/Fluent/Gravity/Elementor/Avada). Kein Brevo-SRC-Gating, keine Brevo-Formular-Manipulation. Keine neue Consent-Kategorie. GA4/Ads/GTM/Meta Pixel/Facebook/Instagram/Maps/YouTube/Safe-by-Default-1.0.3 unverändert.

### Roadmap (ADR-38)

- **reCAPTCHA Consent-on-Interaction** dokumentiert: `api.js` erst bei Formular-Interaktion laden, per Form-Plugin getestet, opt-in — eigenes späteres Paket, kein generischer Schnellschuss.

## 1.0.4 - 2026-06-23

Facebook- und Instagram-**Social-Embeds** in die bestehende `external_media`-Architektur integriert (ADR-37). Strikte Trennung von Meta Pixel. Safe-by-Default (ADR-36): Neuinstallation gatet ab Werk, Bestand bleibt unverändert.

### Added

- **Neue Vendoren** `facebook_embed` („Facebook (Social Embed)") und `instagram_embed` („Instagram") in `match_vendor()` — **vor** `meta_pixel` geprüft. Default-Kategorie (Auto-Vorschlag) = **external_media**.
  - **Strikte Pixel/Social-Trennung:** Social = `facebook.com/plugins/`, `connect.facebook.net`+`sdk.js`, `fbAsyncInit`, `FB.init`, Klassen `fb-page/-post/-video`, `instagram.com/embed`, `platform.instagram.com`, `instagram-media`, `instgrm`. Meta Pixel (`fbevents.js`/`fbq`) bleibt **unverändert** `meta_pixel` / Kategorie marketing.
- **SDK-Gating-Modul `includes/meta-social-compat.php`** (opt-in `meta_social_block`): SRC-basiertes `script_loader_tag`-Gating für `connect.facebook.net …/sdk.js`, `instagram.com/embed.js`, `platform.instagram.com …/embeds.js` → `type="text/plain" data-cookie-category="external_media"`. Nach `external_media`-Consent reaktiviert die bestehende `banner.js`-Mechanik die SDKs (XFBML/Blockquotes rendern nach). **`fbevents.js`/`fbq` werden nie angefasst.**
- **Neue Shortcodes** `[lscc_facebook]` / `[lscc_instagram]` (Reuse `render_component`, Kategorie `external_media`, Host-Allowlist `facebook.com`/`instagram.com`, Geometrie-Verhalten wie 1.0.3). Facebook-Livestreams (`plugins/video.php`) laufen automatisch mit.
- **Privacy Check** erweitert: Surface-Scan-Zeilen „Facebook (Social Embed)" + „Instagram"; Content-Scan meldet FB/IG-Embeds **und** Social-Feed-Plugins (Smash Balloon / Spotlight / EmbedSocial / Elfsight) **report-only**.

### Changed

- **Safe-by-Default (ADR-36/37):** `meta_social_block` ist im recommended-Set → Neuinstallation **EIN**; Bestandsinstallation **nie** still aktiviert (Baseline AUS); der Restore-Button übernimmt es. Version 1.0.3 → **1.0.4**. `MCB_CONSENT_VERSION` unverändert.

### Bewusst NICHT umgesetzt

- **Kein** iframe-Rewrite / Roh-iframe-Gating für Facebook/Instagram (nur Erkennung/Meldung). **Kein** Gating der Feed-Plugins (Smash Balloon/Spotlight/EmbedSocial/Elfsight) — nur Scanner-Report. Keine neue Consent-Kategorie. Banner/Consent-Modell/GA4/Ads/GTM/Meta Pixel/Mailchimp/Maps/YouTube/Avada-Module/Safe-by-Default-1.0.3 unverändert.

### Bekannte Grenze

- SDK-Gating greift bei korrekt registrierten (enqueued) SDK-Scripts. Hartcodierte SDKs bzw. rohe `plugins/*.php`-iframes werden erkannt/gemeldet, aber nicht auto-geblockt → über CCM bzw. `[lscc_facebook]`/`[lscc_instagram]` führen.

## 1.0.3 - 2026-06-23

Produktprinzip **Safe by Default** (ADR-36): Neuinstallationen starten datenschutzsicher; Bestandsinstallationen werden **nie** still verändert; ein zentraler Restore-Button bringt bestehende Seiten bewusst auf die empfohlenen Werte. Zusätzlich behält der Maps-Code-Block-Fix jetzt die Original-Geometrie.

### Added

- **Fresh-Install-Seeding (A).** `on_activate()` schreibt die empfohlenen sicheren Defaults **einmalig** in `lscc_options` — **nur**, wenn noch kein Options-Eintrag existiert (`add_option`). Bestehende Installationen werden nicht überschrieben.
- **Default-Entkopplung.** Neue `get_recommended_defaults()` (sichere Werte, Quelle für Seeding + Restore) und `get_baseline_fallback()` (konservativer Read-Time-Fallback für fehlende Keys). `sanitize_options()` nutzt für fehlende Keys den **Baseline**-Fallback → ein Update aktiviert eine neu eingeführte Schutzoption **nicht** still.
- **Button „Empfohlene Datenschutzeinstellungen wiederherstellen".** Oben auf der Einstellungsseite (eigener admin-post-Handler `mcb_restore_recommended`, Nonce, `manage_options`, JS-Bestätigung). Setzt **nur** `avada_youtube_block`, `avada_code_maps_block`, `youtube_remote_thumbnails`, `show_legal_links`, `consent_lifetime_days` auf die empfohlenen Werte.
- **Empfohlener Neuinstallations-Default:** `avada_code_maps_block = true` (Google-Maps-Code-Block-Gating ab Werk aktiv). `avada_youtube_block = true`, `youtube_remote_thumbnails = false`, `show_legal_links = true`, `consent_lifetime_days = 180`.

### Changed

- **Maps-Code-Block-Fix erhält die Original-Geometrie.** Beim Ersetzen werden `width`/`height`/`title` des Original-iframes übernommen und als Inline-Style auf den `.lscc-media`-Container gelegt (Platzhalter **und** Karte nach Consent behalten z. B. `height="450"`). `[lscc_google_map]` nimmt jetzt optional `width`/`height`/`title`. Ohne Dimensionen unverändert 16:9 (kein banner.js-Eingriff, keine globale CSS-Änderung).
- Version 1.0.2 → **1.0.3** (Header + `MCB_VERSION`). `MCB_CONSENT_VERSION` unverändert.

### Bewusst NICHT im Safe-Set / nicht zurückgesetzt

- `avada_maps_block` und `yotu_consent_gating` bleiben Default **AUS** (Konflikt „eine Consent-Schicht" bzw. noch nicht feldgetestet) — manuell aktivierbar, nicht Teil von Seeding/Restore.
- Restore lässt Texte, Farben, Design-Preset, Avada-Farbimport, Datenschutz-/Impressum-URLs, Reopen-Position/Offsets, Consent-Code-Snippets, Besucher-Consents und die Avada-Auto-Sync-Entscheidung unverändert.

## 1.0.2 - 2026-06-23

Schliesst die bestätigte Google-Maps-Consent-Lücke „rohes iframe im Avada Code Block". Opt-in, Default AUS, reversibel, ADR-27-konform. Kein Eingriff in Banner/Consent/Widerruf/Vendor-Erkennung/`fusion_map`.

### Added

- **Neues opt-in-Modul `includes/avada-code-compat.php` (ADR-35).** Fängt **ausschliesslich** den Avada Code Block (`fusion_code`) ab, der **genau ein** Google-Maps-Embed-iframe (`google.com/maps/embed`) enthält, und ersetzt ihn serverseitig durch den **bestehenden** MCB-Platzhalter (`Service_Components::render_google_map()`, Kategorie `external_media`). Vor Consent kein rohes Maps-iframe im HTML; nach „Alle akzeptieren" lädt die Karte; nach Widerruf auf „Nur notwendige" + Reload verschwindet sie wieder (gleicher Pfad wie verwaltete Komponenten).
  - **Eng gescopt:** nur `fusion_code`, nur der reine Maps-Fall. Andere Inhalte, `<script>`, weitere/andere iframes, YouTube/Vimeo, gemischte Blöcke → **unverändert** (Avada rendert normal, kein Inhaltsverlust). Avada speichert Code-Block-Inhalt base64-codiert → wird sicher dekodiert, sonst Passthrough.
  - **Kein** globaler iframe-Filter, **kein** MutationObserver, **kein** `the_content`-Rewrite, **kein** neuer Frontend-Code/Placeholder.
- **Admin-Option** „Google Maps in Avada Code Blocks blockieren" (`avada_code_maps_block`, Default **false**) im Bereich Avada-Integration/Avada-Google-Maps, inkl. Kurztext und Scope-Hinweis.
- **Privacy Check / Content Scan** meldet den Fall jetzt **eindeutig**: eigene Trefferzeile „Google Maps (Avada Code Block)" (base64-aware via Modul-Helfer). Empfehlung/Risiko abhängig vom Schalter — `kritisch`, wenn AUS; `info` („wird geblockt"), wenn AN.

### Changed

- Version 1.0.1 → **1.0.2** (Header + `MCB_VERSION`). `MCB_CONSENT_VERSION` unverändert.

### Bewusst unverändert

- `banner.js`, Consent-Speicherung, Widerruf-Logik, GA4/Google Ads/Mailchimp/Meta Pixel/GTM, Avada Color Sync, bestehende `fusion_map`-Logik (`avada-maps-compat.php`). Keine generische iframe-Blockade, keine DB-Migration.

### Bekannte Grenze

- Enthält ein Code Block **neben** der Karte weiteren Inhalt (Text/zweites iframe/Script), bleibt er bewusst unangetastet (kein Inhaltsverlust) → diese Karte bleibt ungegated. Workaround: `[lscc_google_map]` verwenden.

## 1.0.1 - 2026-06-22

Vendor-Abdeckung erweitert (DE/CH-Livegang, Priorität 1/3). 1.0.0 RC2 bleibt eingefroren; reine additive Erkennung, keine Änderung an Consent, Banner, Avada, Scanner-Architektur oder bestehenden Snippets.

### Added

- **Google Ads erkannt (Conversion Tracking / Remarketing).** Neuer Vendor `google_ads` in `Macs_Cookie_Banner_Codes::match_vendor()`. Erkennung über `AW-` (gtag `id=AW-…` + `send_to: 'AW-…'`), `google_conversion_id`, `googleadservices.com`, `googleads.g.doubleclick.net`. Vendor-Label „Google Ads", eigene Zeile in der Privacy-Check-Oberfläche und in der Muster-Schnellprüfung. Default-Kategorie (Auto-Vorschlag) = **marketing**.
  - **Wichtig:** Die Google-Ads-Prüfung läuft **vor** der GA4-Erkennung. Google-Ads-Tags nutzen ebenfalls `gtag()`/`gtag/js`, wurden bisher aber als GA4 klassifiziert. Mit `AW-…`-Konto-ID werden sie jetzt korrekt als Google Ads erkannt; reine GA4-Tags (`G-…`) bleiben GA4.
- **Mailchimp erkannt.** Neuer Vendor `mailchimp` (`chimpstatic.com`, `list-manage.com`, `mailchimp`). Vendor-Label „Mailchimp", eigene Zeile in Privacy-Check-Oberfläche und Muster-Schnellprüfung. Default-Kategorie (Auto-Vorschlag) = **marketing**.

### Changed

- **Default-Kategorie nicht mehr pauschal `statistics`.** Neuer Auto-Vorschlag pro neu erkanntem Vendor (`vendor_default_category()`): GA4 → statistics, GTM → statistics, Meta Pixel → marketing, Google Ads → marketing, Mailchimp → marketing. Greift **nur** für **neu hinzugefügte** Snippets (ohne gespeicherte `id`) eines erkannten Vendors, solange das Formular noch den generischen Default `statistics` trägt. **Bestehende Snippets werden nie umkategorisiert.**
- Version 1.0.0 → **1.0.1** (Header + `MCB_VERSION`). `MCB_CONSENT_VERSION` unverändert.

### Bewusst unverändert

- Keine Änderung an Consent-Mode v2, Governance, GTM-Granularität, LinkedIn, TikTok, Clarity, HubSpot, Brevo, YouTube/Maps-oEmbed, Banner, Consent-Logik, Avada, Scanner-Architektur. Keine DB-Migration; `lscc_consent`/`lscc_options`/`lscc_consent_codes`-Struktur unangetastet.

## 1.0.0 - 2026-06-22

Erste offizielle Stable-Freigabe (Release-Kandidat) nach abgeschlossener Compliance-/Governance-/Freigabe-Bewertung. Kein neues Feature, keine Architekturänderung — nur die beschlossenen Restpunkte vor 1.0.

### Added

- **Routing-Hinweis im Consent-Code-Manager:** empfiehlt, Tracking-Snippets (GA4/GTM/Meta Pixel) über den CCM und YouTube/Maps über die MCB-Komponenten/Shortcodes (`[lscc_youtube]`, `[lscc_google_map]`) bzw. die Avada-Integration zu führen, damit sie zuverlässig vor Consent blockiert werden. Reiner Hinweistext, keine neue Logik.
- **Disclaimer im Privacy-Check:** „Risiko-Indikator, kein Compliance-Beweis"; JS-Runtime, GTM-Inhalte und dynamisch nachgeladene Ressourcen sind nicht vollständig prüfbar. Reiner Hinweistext, keine neue Scanner-Logik.

### Changed

- Version 0.5.13 → **1.0.0** (Header + `MCB_VERSION`). `MCB_CONSENT_VERSION` unverändert.

### Fixed (RC2)

- **Einheitlicher Speicherweg auf der Einstellungsseite.** Die Auto-Sync-Checkbox „Banner-Farben automatisch mit Avada synchronisieren" lag bisher in einem eigenen Formular mit eigenem Button und wurde vom Haupt-Button „Einstellungen speichern" nicht persistiert (deaktivieren wirkungslos). Neu: die Checkbox ist Teil des Haupt-Formulars und wird in `save_settings()` gespeichert (Avada-gated; nur die separate Option `mcb_avada_autosync`, kein Eingriff in `lscc_options`). Das separate Autosync-Formular entfällt.
- **Speichern-Button oben und unten:** „Einstellungen speichern" steht jetzt am Anfang und am Ende der Seite; beide lösen exakt dieselbe Aktion aus. „Jetzt synchronisieren" bleibt als eigener Aktions-Button bestehen.
- Keine Änderung an Auto-Sync-Logik, Avada-Import, Cache-Reset, Consent, Banner, Scanner oder Aktivierungs-/Update-Workflow.

### Hinweise

- Bekannte, dokumentierte Architekturgrenze: rohe `<iframe>`/oEmbed-Einbindungen sowie Avada-Vimeo/Background-Video/`fusion_code` werden nicht automatisch geblockt (über CCM/Shortcodes führen; Scanner macht ungated sichtbar).
- Offen als Test (kein Code-Blocker): Avada-Auto-Sync-Live-Bestätigung auf einer echten Avada-Site.

## Dokumentation - 2026-06-22

### Documentation (kein Code)

- Konsolidierte, verbindliche Learnings der Avada-/Auto-Sync-/Debugging-Phase dokumentiert: Avada `primary_color` als einzige Farbquelle (kein accent/link/gradient, kein Palette-Matching), sichtbarer Button in allen Presets primary-color-basiert, Auto-Sync opt-in mit erzwungener Entscheidung bei Aktivierung/Update, Avada/Fusion-Cache über vorhandene API, Marcel ist nicht Debug-Operator, Root-Cause-First, Lieferformat „Problem/Ursache/Fix/Nächster Schritt".
- Neuer **ADR-34** (Arbeitsweise/Prozess). Erweiterte Abschnitte in `MASTER_HANDBUCH.md` („Verbindliche Learnings & Arbeitsregeln") und `RELEASE_CHECKLIST.md` (Compliance vor DE/CH-Livegang).
- Kein Code geändert; keine Versionsänderung.

## 0.5.13-test - 2026-06-22

### Fixed

- **Avada Auto-Sync-Entscheidung wird jetzt bei Aktivierung UND Update erzwungen (ADR-33).** Bisher (0.5.12) war die Erstabfrage eine passive `admin_notices`-Notice ohne Aktivierungs-/Update-Bindung → erschien nach dem Update faktisch nicht.
- Echte Trigger: `register_activation_hook` → `Macs_Cookie_Banner::on_activate()` und Versions-Stamp `mcb_seen_version` (Upgrade-Erkennung in `maybe_force_avada_decision()` auf `admin_init`, Prio 1) setzen `mcb_avada_decision_pending`.
- Erzwungene Anzeige: einmaliger Redirect auf die Einstellungsseite beim nächsten Admin-Load (Guards: nur GET, kein AJAX/`admin-post.php`, keine Bulk-Aktivierung, kein Loop) + nicht schließbarer, persistenter Prompt bis zur Entscheidung. `pending` wird beim Redirect geleert → keine Falle (Deaktivieren bleibt möglich).
- Entscheidung wird dauerhaft gespeichert (`mcb_avada_sync_decided`), `pending` in beiden Handlern geleert → danach nie wieder gefragt.
- Bestehende Checkbox „Banner-Farben automatisch mit Avada synchronisieren" und Button „Jetzt synchronisieren" bleiben unverändert erhalten.
- Version 0.5.12 → 0.5.13 (Header + `MCB_VERSION`). Keine Änderung an Consent, Locale, Scanner, CCM, Updater, Presets, Importlogik.

## 0.5.12-test - 2026-06-21

### Added

- **Avada Auto-Sync (ADR-32) — opt-in, der Betreiber entscheidet.** Neue Wahl, ob das Banner dauerhaft der Avada Primary Color folgt oder die Farben manuell verwaltet werden.
  - **Erstabfrage:** Bei aktiver Avada-Erkennung ohne bisherige Entscheidung (erste Erkennung oder nach Update) erscheint eine Admin-Notice „Avada wurde erkannt … automatisch synchronisieren?" mit „Ja"/„Nein".
  - **Einstellung** im Bereich *Avada-Integration*: Checkbox „Banner-Farben automatisch mit Avada synchronisieren" + Button „Jetzt synchronisieren".
  - **Auto-Sync EIN:** Abgleich bei jedem Admin-Load (`admin_init`); Abweichungen der Primary Color werden automatisch übernommen (inkl. Cache-Reset, ADR-29).
  - **Auto-Sync AUS:** keine automatische Änderung; Farben bleiben manuell.
- **Wichtige Regel:** Updates überschreiben **niemals ungefragt** manuelle Bannerfarben — automatische Übernahme nur bei aktivem Auto-Sync.
- Persistenz in eigenständigen Optionen `mcb_avada_autosync` / `mcb_avada_sync_decided` (außerhalb von `lscc_options`). Neue Methoden in `Macs_Cookie_Banner_Admin`: `run_avada_sync()`, `maybe_auto_sync()`, `save_avada_sync_decision()`, `save_avada_sync()`, `maybe_render_sync_decision_notice()`. Wiederverwendung von `resolve_primary()`/`map_to_banner()`/`reset_caches()`; **bestehende** `import_avada_colors()` unverändert.
- Version 0.5.11 → 0.5.12 (Header + `MCB_VERSION`). Keine Änderung an Consent, Locale, Scanner, CCM, Updater, Presets, Importlogik.

## 0.5.11-test - 2026-06-21

### Fixed

- **Sichtbarer Cookie-Einstellungen-/Reopen-Button folgt jetzt in ALLEN Presets der importierten Primary Color (ADR-31).** Root Cause (CSS-/Render-Analyse, bewiesen): Import/Speicherung/DB/`get_options()` lieferten korrekt `#2ecc4e`, aber im **Classic-Preset** (Default) war die Button-Füllung nicht an `--lscc-primary` gebunden — `.lscc-reopen` nutzte `var(--lscc-bg)` (`background_color`), `.lscc-settings-button` `var(--lscc-secondary)` (`secondary_button_color`). Nur Modern/Premium nutzten `var(--lscc-primary)`. Der Import schreibt aber `primary_button_color` → im Default-Preset nicht sichtbar.
- `assets/css/banner.css`: Basisregeln `.lscc-reopen` und `.lscc-settings-button` auf `background: var(--lscc-primary)`, `border-color: var(--lscc-primary)`, `color: var(--lscc-primary-text)` umgestellt. Modern/Premium-Overrides unverändert.
- **Entfernt:** die temporären Runtime-Proofs `0.5.10-debug2` (Admin-Speicherkette) und `0.5.10-debug3` (Frontend-Box).
- Version 0.5.10 → 0.5.11 (Header + `MCB_VERSION`). `MCB_CONSENT_VERSION` unverändert. Keine Änderung an Consent, Locale, Scanner, CCM, Updater, Avada-Import, Cache-Reset.

## 0.5.10-debug3 - 2026-06-21

### Debug (temporär — nicht für Produktion)

- **Frontend-Runtime-Proof (admin-only, read-only).** Importpfad inkl. `get_options()` ist bewiesen `#2ecc4e`. Diese Stufe zeigt direkt im gerenderten Frontend eine fixierte Box (nur für eingeloggte Admins, `manage_options`; Besucher sehen sie nie) mit: `ROOT_PRIMARY` (getComputedStyle `--lscc-primary` an `#lscc-root`), `ROOT_BORDER` (`--lscc-border`), `REOPEN_PRIMARY` (`--lscc-primary` an `.lscc-reopen`) sowie `RENDER_SOURCE` (der exakt ausgegebene Inline-Style `$style` aus `get_css_variables(get_options())`).
- **Keine** Änderung an Banner-Markup, Render-Logik, Import, Resolver, Cache oder Speicherung. `MCB_VERSION` bleibt 0.5.10. Wird nach der Diagnose entfernt.

## 0.5.10-debug2 - 2026-06-21

### Debug (temporär — nicht für Produktion)

- **Speicherkette als Runtime-Proof (Admin-Notice).** Avada ist bewiesen sauber (RAW/RESOLVED/FINAL = `#2ecc4e`); der Fehler liegt im Banner. Die einmalige Notice zeigt jetzt die Kette: `FINAL_BRAND` → `BEFORE_UPDATE` (Werte in `$merged` direkt vor `update_option()`) → `AFTER_UPDATE` (Re-Read via `get_option()` direkt danach) → `FORM_VALUES` (`get_options()` auf der Zielseite nach Redirect), je für `primary_button_color`, `border_color`, `primary_text_color`. Kontextzeilen RAW/RESOLVED bleiben.
- **Keine** Code-/Logik-Änderung an Import, Resolver, `map_to_banner`, Cache oder Speicherung. `MCB_VERSION` bleibt 0.5.10. Wird nach der Diagnose entfernt.

## 0.5.10-debug - 2026-06-21

### Debug (temporär — nicht für Produktion)

- **Runtime-Proof der Avada-Primärfarbe als einmalige Admin-Notice.** Direkt vor `map_to_banner()` in `import_avada_colors()` werden drei Laufzeitwerte erfasst und nach dem Redirect **einmal** als Admin-Notice angezeigt: `RAW_PRIMARY` (= `read_raw('primary_color')`), `RESOLVED_PRIMARY` (= `resolve_primary(read_raw('primary_color'))`), `FINAL_BRAND` (= tatsächlich verwendeter `$brand`). Kein `debug.log`, kein FTP/WP-CLI, keine Debug-Datei.
- **Keine** Code-/Logik-Änderung am Import, Resolver, Cache oder an der Speicherung. `MCB_VERSION` bleibt 0.5.10. Wird nach der Diagnose wieder entfernt.

## 0.5.10-test - 2026-06-21

### Fixed

- **Avada-Farbimport übernimmt jetzt ausschließlich die aktive Primary Color (Root Cause behoben, ADR-30).** Bisher lief `get_brand_color()` die Prioritätskette `primary_color → accent_color → link_color → button_gradient_top_color` ab und löste `var(--awb-colorN)` positionsbasiert über die Palette auf. Nach Umstellung der Avada Primary Color von `var(--awb-color5)` (`#1e4884`) auf direktes `#2ecc4e` übernahm das Banner weiterhin `#1e4884`, weil die Kette auf Sekundärschlüssel zurückfiel, die noch `var(--awb-color5)` (= 5. Palette-Eintrag „Dark Blue") enthielten.
- Neu bindet der Import **strikt** an `primary_color`: `import_avada_colors()` nutzt `resolve_primary( read_raw('primary_color') )` statt `get_brand_color()`. **Kein** accent/link/gradient, **kein** Palette-/`awb-colorN`-Matching, **keine** Brand-Key-Kette.
- Neuer Helfer `Macs_Cookie_Banner_Avada_Colors::resolve_primary()` — übernimmt direkte `#hex`- und `rgb()/rgba()`-Werte (via vorhandenem `color_value_to_hex()`); eine `var(--…)`-Referenz ergibt bewusst leer.
- Client-Fallback nur noch für `primary_color`: `get_brand_css_vars()` scannt ausschließlich `primary_color`. Greift nur, wenn `primary_color` selbst eine `var(--awb-colorX)` ist (dann löst der Browser genau diese auf); bei direktem Hex kein Fallback.
- **Entfernt:** die temporäre `0.5.9-debug`-Beweis-Notice samt `$debug`-Instrumentierung in `import_avada_colors()`/`render_settings_page()`.
- Version 0.5.9 → 0.5.10 (Header + `MCB_VERSION`). `MCB_CONSENT_VERSION` unverändert. Keine Änderung an Consent, Locale, Reopen, Presets, Frontend, Cache-Reset (ADR-29), `map_to_banner`, Speicherung, Scanner, CCM, Updater.

## 0.5.9-debug - 2026-06-21

### Debug (temporär — nicht für Produktion)

- **Beweis-Build: welchen `primary_color`-Wert liest der Import wirklich?** Reine, lesende Admin-Notice nach Klick auf „Avada-Farben übernehmen". Zeigt nebeneinander: `fusion_get_option('primary_color')`, `Avada()->settings->get('primary_color')`, `fusion_options['primary_color']`, den tatsächlich verwendeten Import-Wert (`IMPORT_FINAL_VALUE`) und den aufgelösten Hex (`IMPORT_RESOLVED_HEX`). Kein `debug.log`, kein FTP/WP-CLI.
- **Keine** Änderung an Resolver, Cache-Logik, Import-Speicherung, Consent, Locale, Reopen, Presets oder Frontend. `MCB_VERSION` bleibt 0.5.9. Wird nach der Diagnose wieder entfernt.

## 0.5.9-test - 2026-06-21

### Fixed

- **Avada-Farbimport: Cache-Variable hielt die alte Farbe fest (Root Cause behoben).** Der Import schrieb die Markenfarbe nachweislich korrekt (`PRIMARY_COLOR_RESOLVED = #1e4884`, `AFTER_UPDATE = #1e4884`), aber Avada/Fusion lieferte das gecachte Inline-CSS mit der alten Variable `--lscc-primary:#e11d48` weiter aus → Banner blieb rot, bis Avada-/Browser-Cache manuell geleert wurde. Nicht Resolver, nicht DB, nicht Banner-Ausgabe.
- Neu wird nach erfolgreichem „Avada-Farben übernehmen" der Avada/Fusion-Cache **automatisch über Avadas eigene API** geleert: `Macs_Cookie_Banner_Avada_Colors::reset_caches()` ruft defensiv `fusion_reset_all_caches()`, sonst `Fusion_Cache::reset_all_caches()` (erster vorhandener gewinnt; keiner → kein Fehler). Aufruf in `import_avada_colors()` direkt nach `update_option()`. Kein Ctrl+F5 mehr nötig.
- Admin-Notice bei erfolgreichem Cache-Reset: „Avada-Farben übernommen. Fusion/Avada Cache wurde automatisch geleert." (ADR-29).
- Keine eigene Cache-Lösung. Keine Änderungen am Import-Resolver, an Consent, Locale, Reopen, Presets oder Frontend.
- Version 0.5.8 → 0.5.9 (Header + `MCB_VERSION`). `MCB_CONSENT_VERSION` unverändert.

## 0.5.8-test - 2026-06-21

### Fixed

- **Avada-Farbimport übernimmt jetzt zuverlässig die aktive Primary Color (Client-Resolver-Fallback).** Server-Pfad bleibt (direktes Hex + Palette-Auflösung). Wenn PHP `var(--awb-colorX)` nicht serverseitig auflösen kann (Avada-Palette serverseitig nicht zuverlässig lesbar), endet der Import nicht mehr still mit „keine gefunden": Der Browser löst die **tatsächlich aktive** CSS-Variable per `getComputedStyle(document.documentElement).getPropertyValue('--awb-colorX')` auf (mit verstecktem, gleich-origin Frontend-iframe als Fallback, wo Avada die `:root`-Global-Colors garantiert ausgibt), normalisiert `rgb()/rgba()` zu Hex und sendet den Wert als Hidden-Feld mit. PHP akzeptiert ihn **nur** nach `manage_options` + Nonce und **nur** als gültiges `sanitize_hex_color()`; dann werden `primary_button_color`, `border_color`, `primary_text_color` geschrieben.
- Greift für beliebige `var(--awb-colorX)` (color1/5/12/27 …), keine feste Nummer, keine feste Anzahl, **kein** Raten über `color_palette`. Bei ungültigem/leerem Wert: keine Änderung + bestehende Warnung. Keine Frontend-Auswirkung, reiner Admin-Import.
- Neuer Helfer `Macs_Cookie_Banner_Avada_Colors::get_brand_css_vars()` (liefert die referenzierten CSS-Variablen in Prioritätsreihenfolge).
- Keine Änderungen an Consent, Locale, Presets, Reopen, Scanner, Consent-Code-Manager oder Auto-Update.
- Version 0.5.7 → 0.5.8 (Header + `MCB_VERSION`).

## 0.5.7-test - 2026-06-21

### Fixed

- **Avada-Farbimport übernahm nichts (Root Cause behoben).** Der Palette-Resolver in `includes/avada-colors.php` suchte die Farbe per `isset( $palette['awb-color5'] )`, baute die Map aber nach dem `id`/`slug`-Feld der Avada-Einträge — das verbatim-Token `awb-colorN` existierte dort nie, daher lieferte `resolve_color()` leer, `map_to_banner()` blieb `[]` und `update_option()` lief nie → Banner behielt den Default `#e11d48`. Neu wird `--awb-colorN` **positionsbasiert** (N-ter Palette-Eintrag, exakt wie Avada die `:root`-Variablen erzeugt) plus normalisierte `id`/`slug`-Treffer aufgelöst. Greift für beliebige Nummern (`--awb-color1/5/12/27…`), beliebig viele Global Colors und `--awb-custom_color_N`; `rgb()/rgba()`-Globals werden zu Hex konvertiert. Keine feste Farbanzahl, kein hartcodiertes Token.
- Neue private Helfer: `read_palette_raw()`, `normalize_token()`, `color_value_to_hex()`. `resolve_color()`/`get_palette()` ersetzt.
- **Entfernt:** der temporäre `0.5.6-debug`-Runtime-Proof (`debug_runtime_proof()` + TEMP-Aufruf in `import_avada_colors()`).
- Nur der Avada-Resolver wurde angefasst — keine Änderung an Consent, Locale, Presets, Reopen, Admin-UI, Scanner, Consent-Code-Manager, Auto-Update, Brand-Keys, `map_to_banner` oder Importlogik.
- Version 0.5.6 → 0.5.7 (Header + `MCB_VERSION`).

## 0.5.6-debug - 2026-06-21

### Debug (temporär — nicht für Produktion)

- **Avada-Palette Runtime-Proof.** Temporäre, rein lesende Diagnose `Macs_Cookie_Banner_Avada_Colors::debug_runtime_proof()`, ausgelöst beim Klick auf „Avada-Farben übernehmen". Loggt nach `wp-content/debug.log` (Präfix `MCB-AVADA-PROOF`): (1) vollständiger `color_palette`-Inhalt, (2) alle Palette-Keys + je Eintrag dessen Keys/Wert, (3) roher `primary_color`, (4) Regex-Auflösung `var(--awb-colorX)` → `awb-colorX`, (5) der vom aktuellen Resolver gefundene Palette-Eintrag, (6) finale Hex-Farbe (`resolve_color`/`get_brand_color`), (7) `map_to_banner()`-Ergebnis. **Keine** Änderung an Consent/Locale/Presets/Reopen/Admin-UI/Importlogik; Resolver-Logik unverändert (0.5.5-Baseline). Voraussetzung: `WP_DEBUG_LOG=true`. Wird nach der Diagnose wieder entfernt.

## 0.5.5-test - 2026-06-20

### Fixed

- **Locale-Re-Display zu aggressiv (Problem 1).** Bisher löste **jeder** Sprachwechsel ein erneutes Banner aus (Vergleich gegen *eine* zuletzt gesehene Locale). Jetzt wird je Sprache **nur einmal** erneut angezeigt: `banner.js` führt eine **Liste gesehener Locales** im separaten Key `mcb_consent_locales_seen` (z. B. `["de_CH","en_US"]`). Bei `currentLocale` **nicht** in der Liste → Banner einmal zeigen; nach Speichern/Schliessen wird die Locale aufgenommen. Rückwechsel auf bereits gesehene Sprachen zeigt das Banner **nicht** erneut. Der 0.5.4-Einzelkey `mcb_consent_locale` wird einmalig migriert. `lscc_consent`/Cookie/localStorage-Consent/`MCB_CONSENT_VERSION` unverändert, kein Re-Consent.
- **Weiße 1px-Outline am Reopen-/Cookie-Einstellungs-Button (Problem 2).** Für **Modern/Premium** jetzt **klar sichtbar**: `border: 1px solid rgba(255,255,255,0.95)` **plus** `box-shadow: inset 0 0 0 1px rgba(255,255,255,0.85)` (auch im Hover erhalten) — wirkt auf jeder Markenfarbe deutlich. Primary-Hintergrund + Auto-Kontrast-Text bleiben; dezenter Schatten/Hover; Radius je Preset. Classic unverändert.

### Changed

- **Position des Cookie-Einstellungen-Buttons leichter auffindbar (Problem 3).** Das Positions-Dropdown ist jetzt **prominent in der Sektion „Darstellung"** (statt unten unter „Floating-Button") mit klarer Beschriftung **„Cookie-Einstellungen-Button Position"** (Unten rechts/links, Oben rechts/links, Versteckt) und Hinweis: „Für Websites mit Chat-Buttons oder WhatsApp-Buttons kann unten links sinnvoll sein." Die Feinjustierung (Offsets) bleibt in der umbenannten Sektion „Floating-Button — Feinjustierung". **Nur eine** Positions-Option (kein Duplikat). **Keine automatische Positionsänderung, keine Rücksetzung** — bestehende Werte bleiben (ADR-27).
- Plugin-Header und `MCB_VERSION` auf `0.5.5`. `MCB_CONSENT_VERSION` bleibt `2`.

### Bewusst unverändert

- `reopen_position`-Werte/-Logik (bottom/top-right/-left, hidden) inhaltlich unverändert — nur prominenter platziert; alle Positionen funktionieren weiter, Werte bleiben nach Update erhalten.
- Keine neuen Presets/Features; keine Consent-Logik-Änderung; kein Eingriff in Scanner/CCM/Privacy/Updater; keine DB-Migration; `lscc_consent` unangetastet.

## 0.5.4-test - 2026-06-20

### Added

- **Locale-aware Banner-Anzeige bei Sprachwechsel (ADR-28).** Wechselt der Besucher die Front-End-Sprache (z. B. de_CH → en_US), erscheint das Banner **erneut in der neuen Sprache** — **ohne** Re-Consent: bestehende Auswahl bleibt erhalten und vorausgewählt, `lscc_consent`/Cookie/localStorage und `MCB_CONSENT_VERSION` werden **nicht** verändert. Umsetzung: PHP übergibt `locale` (`determine_locale()`) an `mcbSettings`; `banner.js` merkt sich in einem **separaten, leichten** localStorage-Key `mcb_consent_locale`, in welcher Locale der Consent zuletzt angezeigt/bestätigt wurde, und zeigt das Banner erneut, wenn aktuelle ≠ gespeicherte Locale. Nach Speichern/Schliessen wird die Locale aktualisiert. Bestehende Consents ohne gespeicherte Locale übernehmen die aktuelle **still** (kein erzwungenes Wiedererscheinen).
- **Temporäres Ausblenden des Reopen-Buttons (X).** Kleines „×" im Reopen-Button; Klick blendet den Button **für diese Seitenansicht** aus (reine Komfortfunktion). **Keine** Speicherung, kein Consent-/Cookie-/Einstellungs-Eingriff — nach einem normalen Reload erscheint der Button wieder. Ersetzt **nicht** die `hidden`-Position (dauerhaft über Plugin-Einstellung).

### Changed

- **Reopen-/Cookie-Einstellungs-Button trägt jetzt sichtbar die Markenfarbe** in den Presets **Modern** und **Premium**: Primary als Hintergrund, Auto-Kontrast-Textfarbe (`--lscc-primary-text`), dezente 1px-weisse Outline, markenfarbener Schatten + dezenter Hover, Radius passend zum Preset. **Classic** bleibt unverändert (dezent/dunkel). Nach Avada-Farbimport tragen Haupt- **und** Reopen-Button sichtbar dieselbe Markenfarbe. Kein Glass/Transparenz/Blur/Neon/Animation; Popup-Hintergrund unverändert.
- Plugin-Header und `MCB_VERSION` auf `0.5.4`. `MCB_CONSENT_VERSION` bleibt `2`.
- Neuer i18n-String „Cookie-Einstellungen-Button ausblenden" (aria-label des X) in **allen 6 Locales** ergänzt (de_CH/en_US/fr_FR/it_IT/tr_TR/hu_HU) + `.pot`; `.mo` neu kompiliert (Round-Trip verifiziert, kein Sprach-Mix).

### Bewusst unverändert

- `reopen_position` (bottom-right/-left, top-right/-left, hidden) **unverändert** — alle Positionen funktionieren weiter, Werte bleiben nach Update erhalten, Default `bottom-right`, ADR-27 (keine automatische Positionsänderung/Rücksetzung). Kein neuer Positionsmodus.
- Keine Consent-Logik-/Kategorie-Änderung; keine DB-Migration; kein Eingriff in Scanner/CCM/Auto-Updater/Privacy Check; `lscc_consent` unangetastet (Locale-Metadaten in separatem Key `mcb_consent_locale`).

## 0.5.3-test - 2026-06-20

### Fixed

- **Sprach-Mix im Banner behoben (kritisch).** Auf mehrsprachigen Sites erschienen Titel, Beschreibung, die Buttons „Accept all/Necessary only/Save selection" und der Reopen-Button „Cookie settings" weiter auf Englisch, während die Kategorien bereits lokalisiert waren. Ursache: die **sieben editierbaren Texte** sind option-basiert (`get_translated_option()`) und lieferten den **gespeicherten** Wert (einmal in der Admin-Sprache gespeichert), statt der aktiven Front-End-Sprache zu folgen. `get_translated_option()` erkennt jetzt, ob der gespeicherte Wert nur einem mitgelieferten **Default-Text (in irgendeiner Sprache)** entspricht; falls ja (oder leer), folgt er der aktiven Locale über `get_default_text_table()` (de/en/fr/it/tr/hu). Echte, vom Operator angepasste Texte sowie WPML/Polylang-String-Translation behalten weiterhin Vorrang.
- **Folge:** auf einer DE-Seite vollständig Deutsch, FR vollständig Französisch, IT/EN/TR/HU analog — kein gemischtes Banner mehr.

### Changed

- **Sprachdateien `.mo` neu kompiliert** (alle 6 Locales: de_CH, en_US, fr_FR, it_IT, tr_TR, hu_HU) aus den `.po`, damit `.po`/`.mo` wieder konsistent sind (der beim 0.4.0-Rebrand in den `.po` aktualisierte Admin-Hilfetext `MCB_CONSENT_VERSION` war noch nicht in die `.mo` übernommen). Round-Trip-verifiziert, 0 Mismatches; Frontend-Übersetzungen unverändert.
- **Premium-Preset, Reopen-Button:** optisch an den Premium-Look angeglichen — dezenter 1px-Rand in der Markenfarbe, passender Radius (8px), markenfarbener Glow, minimal hochwertigerer Hover. Kein Glass/Transparenz/Blur/Neon/Animation; Popup-Hintergrund unverändert.
- Plugin-Header und `MCB_VERSION` auf `0.5.3`. `MCB_CONSENT_VERSION` bleibt `2`.

### Sprachinventur (Stand 0.5.3)

- Vorhandene Locales (einzige Quelle der Wahrheit = `languages/`): **de_CH, en_US, fr_FR, it_IT, tr_TR, hu_HU** (je `.po` + `.mo`) + `macs-cookie-banner.pot`. **Keine** weiteren Varianten (kein de_DE, de_*_formal, fr_CH, es_ES, th_TH).
- Besucherseitige Frontend-Strings (Kategorien, Beschreibungen, Rechtslinks, Service-Hinweise) sind in **allen 6** Locales vollständig übersetzt → kein englischer Fallback. Die übrigen msgids sind **Admin-/Operator-Strings** und bewusst deutsche Quelle (ADR-19), nicht besucherseitig.

### Bewusst unverändert

- Keine Consent-Logik-, Scanner-, Privacy-Check-, CCM-, Updater-Änderung; keine Datenstruktur-/Cookie-/Storage-/Shortcode-Änderung; kein neues Feature/Preset; Popup-Hintergrund unverändert (kein Glass).

## 0.5.2-test - 2026-06-20

### Added

- **Design-Presets (1-Dropdown-UX).** Neue Admin-Option „Design-Preset" mit drei Werten: **Classic** (Default = bisheriges Banner, keine optische Änderung), **Modern** (größere Radien, mehr Luft, weichere Schatten, Pill-Buttons), **Premium** (stärkere Elevation, hochwertige Schatten, dezenter Glow mit der Markenfarbe am Hauptbutton). Auswählen → speichern → Banner sieht sofort anders aus, **ohne** Farb-/CSS-Kenntnisse.
- Presets verändern **ausschliesslich** Form/Radius/Schatten/Glow/Abstände/Button-Stil. **Farben bleiben** aus den manuellen Farbfeldern bzw. dem Avada-Farbimport (v0.5.1); Premium-Glow nutzt `var(--lscc-primary)`.

### Changed

- Plugin-Header und `MCB_VERSION` auf `0.5.2`. `MCB_CONSENT_VERSION` bleibt `2`.

### Technisch / Architektur (additiv, ADR-27-konform)

- `macs-cookie-banner.php`: neue Enum-Option `design_preset` (`classic|modern|premium`, Default `classic`) über die bestehende typisierte Options-Mechanik (`get_default_options()` + `get_enum_option_keys()`); `render_banner()` und `render_settings_shortcode()` hängen die Klasse `lscc--preset-<wert>` an Root, Overlay, Reopen-Button und Settings-Shortcode-Button. `get_css_variables()` unverändert.
- `assets/css/banner.css`: **additive**, class-gescopte Blöcke `.lscc--preset-modern` / `.lscc--preset-premium` (Classic = Baseline). Größere Paddings nur ab Tablet (`min-width: 761px`) → Mobile behält das kompakte Basis-Layout.
- `includes/admin-page.php`: Select-Feld „Design-Preset" (Sektion „Darstellung") + Hinweis, dass Presets keine Farben ändern.

### Bewusst unverändert / nicht enthalten

- **Glass-Preset bewusst verschoben** (späterer Release).
- **Keine** Farbänderung durch Presets; Default `classic` → kein Auto-Visual-Change beim Update (ADR-27).
- Kein Eingriff in Consent, Scanner, Privacy Check, Consent-Code-Manager, Auto-Update, Cookies/Storage, Shortcodes, Avada-Import, Reopen-Button-Logik. Keine Migration, keine Änderung der Consent-/Storage-Datenstruktur.

## 0.5.1-test - 2026-06-20

### Added

- **Avada-Farbimport (1-Klick, Agentur-UX).** Neuer Admin-Button „Avada-Farben übernehmen" (Sektion Farben) — **nur sichtbar, wenn Avada aktiv ist**. Übernimmt **eine** Markenfarbe aus den Avada-Theme-Optionen in den **Primärbutton** und die **Rahmenfarbe** des Banners; die **Button-Textfarbe** wird automatisch per WCAG-Kontrast lesbar gesetzt. Ziel: „Banner wirkt sofort wie die Website".
- **Markenfarb-Prioritätskette** (erster gültiger Treffer gewinnt): `primary_color` → `accent_color` → `link_color` → `button_gradient_top_color` (nur Notnagel). `var(--awb-colorN)`-Referenzen werden gegen die Avada-Palette aufgelöst.

### Changed

- Plugin-Header und `MCB_VERSION` auf `0.5.1`. `MCB_CONSENT_VERSION` bleibt `2`.

### Technisch / Architektur (ADR-27-konform)

- Neue read-only-Klasse `includes/avada-colors.php` (`Macs_Cookie_Banner_Avada_Colors`): `is_active()`, `get_brand_color()`, `read_raw()`, `resolve_color()`, `map_to_banner()`, `contrast_color()`. **Keine** Frontend-Hooks, **kein** Avada-Schreibzugriff, **kein** Versions-Gating, **kein** Legacy-Pfad.
- `includes/admin-page.php`: admin-post-Action `mcb_import_avada_colors` (+ Nonce `mcb_import_avada_colors`), Button + Erfolg-/Warn-Notice. Import schreibt **nur** auf bewussten Klick (Modell A: Klick → sofort speichern → Meldung).
- `macs-cookie-banner.php`: `require_once includes/avada-colors.php` **nur im Admin**.

### Bewusst unverändert

- **Kein** Auto-Import, Live-Sync, Hook, Wizard, Popup oder Post-Update-Dialog (ADR-27): Farben ändern sich **ausschliesslich** auf Klick.
- Importiert werden nur Primärbutton-/Rahmenfarbe (+ berechneter Button-Text). **Nicht** importiert: `secondary_button_color`, `background_color`, `text_color`, `overlay_color`, komplette Palette.
- Kein neuer Options-Key, keine Migration. Consent, Scanner, Privacy Check, Consent-Code-Manager, GitHub-Updater, Shortcodes, Cookies/Storage, Reopen-Button, Maps/YouTube unverändert.

## 0.5.0-test - 2026-06-20

### Added

- **Reopen-Button: neue Position „Versteckt" + frei wählbare Ecken.** Die bestehende Option `reopen_position` (Enum) wird um den Wert `hidden` erweitert (zusätzlich zu `bottom-right`/`bottom-left`/`top-right`/`top-left`). Bei `hidden` wird der „Cookie-Einstellungen"-Button **nie** angezeigt — kein automatisches Wiedererscheinen, kein „nach Reload anzeigen". Der Consent-Widerruf erfolgt dann ausschliesslich über den Shortcode `[simple_cookie_settings]`.
- **DSGVO-Admin-Hinweis:** Ist `Versteckt` aktiv, erscheint in den Einstellungen ein Warnhinweis: „Bei verstecktem Cookie-Einstellungs-Button muss ein alternativer Widerrufsweg vorhanden sein (z. B. `[simple_cookie_settings]` im Footer)."

### Changed

- Plugin-Header und `MCB_VERSION` auf `0.5.0`. `MCB_CONSENT_VERSION` bleibt `2`.

### Technisch (minimal-invasiv, bestehende Mechanik wiederverwendet)

- `macs-cookie-banner.php`: `get_enum_option_keys()` um `hidden` ergänzt. Render unverändert — der Button trägt weiterhin `data-position`.
- `assets/js/banner.js`: `setBannerVisible()` hält den Button bei `data-position="hidden"` dauerhaft versteckt (`reopenButton` bleibt im DOM, da `initBanner` ihn voraussetzt).
- `includes/admin-page.php`: Select-Option „Versteckt" + bedingter DSGVO-Warnhinweis.

### Bewusst unverändert

- Keine Consent-Logik-Änderung, keine DB-Migration, keine Shortcode-Änderung. `lscc_options`/`lscc_consent`/`CONSENT_VERSION` unberührt. Bestehende Installationen erhalten `hidden` als zusätzliche Wahlmöglichkeit; Default bleibt `bottom-right`.

## 0.4.0-test - 2026-06-20

### Changed (Vollständiger Rebrand — Variante B-minus)

Vollständiger sichtbarer **und** struktureller Rebrand auf **Mac's Cookie Banner**. Umbenannt wurden ausschliesslich **Code-Identifier**; alle persistenten Daten-/Content-/Consent-Identitäten bleiben als String-Literal erhalten → **kein Migrator, keine DB-/Consent-/Cookie-/localStorage-Migration**.

**Umbenannt:**
- Plugin-Ordner/Slug + Hauptdatei → `macs-cookie-banner` / `macs-cookie-banner.php`
- Textdomain → `macs-cookie-banner`; Sprachdateien → `languages/macs-cookie-banner-*.{po,mo,pot}`
- PHP-Klassen `Light_Swiss_Cookie_Consent*` → `Macs_Cookie_Banner*`
- Konstanten `LSCC_*` → `MCB_*` (`MCB_CONSENT_VERSION`-**Wert bleibt 2**)
- Admin-Menü-Slugs → `macs-cookie-banner*`
- Nonces/Actions → `mcb_*`; Script-/Style-Handles `lscc-banner`→`mcb-banner`, `lscc-admin-consent-codes`→`mcb-admin-consent-codes`; JS-Global `lsccSettings`→`mcbSettings`
- PUC-`SLUG` → `macs-cookie-banner`; `REPOSITORY_URL` = `Thaimacky/macs-cookie-banner`
- Version → `0.4.0`

**Bewusst unverändert (keine Migration, keine Brüche):**
- DB-Optionen `lscc_options`, `lscc_consent_codes`; Transient `lscc_detected_imprint_url`
- Consent-Cookie + localStorage `lscc_consent`; `CONSENT_VERSION`-Wert `2`
- Export-Envelope `lscc_export_version` / `type:'lscc-config'` (Alt-Exporte importierbar)
- WPML-/Polylang-Kontext `Light Swiss Cookie Consent`
- CSS-Klassen `.lscc*`, `data-lscc-*`-Attribute, `--lscc-*`-Variablen
- Shortcodes `[lscc_youtube]`/`[lscc_vimeo]`/`[lscc_google_map]`/`[simple_cookie_settings]`
- Event `lscc:consentChanged`

→ Bestehende Websites, Einstellungen, Consents, Shortcodes, WPML-Übersetzungen und CSS-Anpassungen funktionieren unverändert. Bestands-Installationen ziehen 0.4.0 in-place (alter Ordner bleibt cosmetisch); der neue Ordner `macs-cookie-banner` entsteht bei Neuinstallation.

## 0.3.4-test - 2026-06-19

### Changed (Rebranding — nur sichtbare Bezeichnung)

- **Produktname umgestellt: „Light Swiss Cookie Consent" → „Mac's Cookie Banner".** Betroffen ausschliesslich sichtbare Stellen im WordPress-Backend und in der Doku:
  - Plugin-Header `Plugin Name`, `Author`, `Plugin URI`.
  - Admin-Hauptmenue und Seitentitel (`<h1>`) der Einstellungsseite.
  - Plugin-Liste in WordPress zeigt jetzt **Mac's Cookie Banner**.
  - `README.md` und dieser Changelog.
  - HTTP-User-Agent des Privacy-Check-Scanners.
- **Auto-Update-Ziel umgestellt:** `includes/updater.php` `REPOSITORY_URL` → `https://github.com/Thaimacky/macs-cookie-banner/`.
- Plugin-Header und `LSCC_VERSION` auf `0.3.4`. `LSCC_CONSENT_VERSION` bleibt `2`.

### Bridge-Release-Hinweis

- **0.3.4 ist ein Bruecken-Release.** Es wird einmalig zusaetzlich im alten Repo `Thaimacky/light-swiss-cookie-consent` veroeffentlicht. Bestehende Installationen (auf 0.3.3) sehen das Update dort, ziehen es automatisch und pollen ab dann das neue Repo `Thaimacky/macs-cookie-banner`. Ab 0.3.5 erscheinen Releases nur noch im neuen Repo.

### Explizit unveraendert (keine Migration, kein Datenverlust)

- Slug/Ordnername `light-swiss-cookie-consent`, Hauptdateiname, PUC-`SLUG`, Textdomain `light-swiss-cookie-consent`.
- DB-Keys `lscc_options`, `lscc_consent_codes`, Transient `lscc_detected_imprint_url`.
- Cookie-/Storage-Name `lscc_consent`, `LSCC_CONSENT_VERSION = 2`.
- Konstanten-/Hook-/CSS-Praefix `LSCC_`/`lscc_`, PHP-Klassennamen `Light_Swiss_Cookie_Consent*`, WPML/Polylang-String-Kontext `Light Swiss Cookie Consent`.
- Folge: bestehende Einstellungen und Consents bleiben vollstaendig erhalten; die DB wird durch das Update nicht veraendert.

## 0.3.3-test - 2026-06-16

### Added

- **GitHub-basierte Auto-Updates** — neues Modul `includes/updater.php`. Bindet die mitgelieferte Plugin-Update-Checker-Library (PUC v5.6, `includes/plugin-update-checker/`) an das GitHub-Repo `Thaimacky/light-swiss-cookie-consent`. Updates werden aus dem **ZIP-Asset** des jeweiligen GitHub-Releases gezogen (`enableReleaseAssets()`), damit das installierte Paket frei von Build-/Dev-Cruft bleibt. Das Plugin meldet neue Versionen kuenftig direkt im WordPress-Update-Screen.

### Changed

- Plugin-Header und `LSCC_VERSION` auf `0.3.3`. `LSCC_CONSENT_VERSION` bleibt `2`.
- `.gitignore`: Dev-Ignores `vendor/`/`node_modules/` auf Repo-Root verankert (`/vendor/`, `/node_modules/`), damit das gebuendelte `plugin-update-checker/vendor/` (u.a. `PucReadmeParser.php`, zur Laufzeit benoetigt) tracked bleibt.

### Hinweis zum Release-Workflow

- Damit Auto-Updates greifen, muss pro Version ein **GitHub-Release mit angehaengtem Plugin-ZIP-Asset** veroeffentlicht werden (Tag = Versionsnummer). Ohne Release-Asset zeigt PUC kein Update an.

## 0.3.2-test - 2026-06-12

### Added

- **Avada-Google-Maps Consent-Gating** (opt-in, Default AUS) — neues Modul `includes/avada-maps-compat.php`. `fusion_map` wird serverseitig durch einen LSCC-Platzhalter ersetzt; nach „Externe Medien"-Consent lädt die Karte als Google-Maps-Embed. Die Google-Maps-JS-API (`maps.googleapis.com/maps/api/js`) wird SRC-basiert (handle-agnostisch) vor Consent blockiert. Kein Avada-Reinit, kein Observer, kein DOM-Hijack.
- **`[lscc_google_map address="…"]`** — Adress-Eingabe; intern keyless Embed (`maps.google.com/maps?q=…&output=embed`). `url=` bleibt unverändert nutzbar.
- Admin-Sektion „Avada-Google-Maps" inkl. deutlicher Warnung: nur eine Consent-Schicht (Avada Privacy Maps und LSCC Maps nicht parallel).

### Changed

- `service-components.php`: neuer public Helper `build_maps_embed_url()` (auch vom Avada-Modul genutzt).
- Plugin-Header und `LSCC_VERSION` auf `0.3.2`. `LSCC_CONSENT_VERSION` bleibt `2`.

### Bekannte Trade-offs

- Nach Consent erscheint die Google-Embed-Karte (Standort), nicht Avadas voll gestylte JS-Karte; Multi-Marker → nur primäre Adresse. Bei nicht parsebarer Adresse rendert Avada normal (API bleibt via SRC-Gating geblockt).

## 0.3.1-test - 2026-06-12

### Added

- **Scanner-Ausbau „Drittanbieter-Oberfläche"** (Phase 2) in der Privacy-Check-Seite: zeigt pro Dienst den **Gating-Status** auf der gerenderten Seite.
  - Dienste: GA4, GTM, Meta Pixel, Hotjar, reCAPTCHA, Calendly, YouTube, Vimeo, Google Maps, externe Google Fonts.
  - **5-Status-Modell:** Nicht gefunden / Verwaltet / Teilweise verwaltet / Ungegatet / **Nicht prüfbar** (GTM-Tags, klick-/JS-geladene Widgets).
  - **Cross-Reference-Spalte „Im Consent-Code-Manager"** zusätzlich zum On-Page-Status.
  - **Eigene Test-URL** (gleicher Host; SSRF-Schutz) statt nur Startseite.
  - **Google Fonts** separat: „Externe Google Fonts erkannt – Empfehlung: lokal hosten – Consent ersetzt kein Local Hosting."

### Changed

- `consent-codes.php`: Vendor-Erkennung als geteiltes `match_vendor()` (Manager-Badge + Scanner), Calendly ergänzt.
- Plugin-Header und `LSCC_VERSION` auf `0.3.1`. `LSCC_CONSENT_VERSION` bleibt `2`.

### Bewusst nicht enthalten

- Keine Maps/Vimeo-Umsetzung (nur Erkennung), kein Crawl, keine JS-Ausführung, kein Frontend-Code.

## 0.3.0-test - 2026-06-11

### Added

- **Consent-Code-Manager** (`includes/consent-codes.php`) — zentrale, consent-gegatete Verwaltung von Tracking-/Marketing-Snippets (GA4, GTM, Meta Pixel, Hotjar, weitere). Phase 1 der Produktiv-Roadmap.
  - „Paste-as-is": kompletter Vendor-Snippet einfügen, **Kategorie** + **Position** (Head/Body-Anfang/Footer) wählen. Beim Rendern werden `<script>`-Tags geblockt (`type="text/plain"` + `data-cookie-category`), `<noscript>` entfernt; Aktivierung nach Consent über die bestehende `banner.js`-Mechanik (kein neues Frontend-JS).
  - **Scannerfähiges Datenmodell** (`vendor/source/category/location`) mit automatischer Vendor-Erkennung + Badge.
  - **Repeater-Admin-UI** (minimales, dependency-freies Admin-JS) mit add/remove/↑/↓.
  - **Export/Import** als versioniertes JSON-Envelope (erweiterbar auf die gesamte LSCC-Konfiguration) für den Rollout über mehrere Websites.
- Neue Admin-Option-Quelle `lscc_consent_codes` (getrennt von `lscc_options`).

### Security / Datenschutz

- Roh-Code nur mit `unfiltered_html` speicherbar (sonst verworfen + Hinweis), `manage_options` + Nonce, Enum-validierte Attribute. Cache-sicher (serverseitig immer `text/plain`, Consent clientseitig). Konservativ blockend, **kein** Google Consent Mode v2.

### Changed

- Plugin-Header und `LSCC_VERSION` auf `0.3.0`. `LSCC_CONSENT_VERSION` bleibt `2`.

### Bewusst nicht enthalten

- Kein Scanner-Ausbau (Phase 2), kein Maps/Vimeo, keine neue Frontend-Logik, keine Änderung am Consent-Schema oder an `banner.js`.

## 0.2.4-test - 2026-06-11

### Added / UX

- **Aktiver Consent an den Schnellbuttons sichtbar.** Beim Öffnen des Dialogs zeigen „Alle akzeptieren" / „Nur notwendige" jetzt den aktuell gespeicherten Zustand: aktiver Button hervorgehoben (Ring + „✓"), inaktiver abgeschwächt. Vor der ersten Wahl bleiben beide neutral/gleichwertig.
  - `banner.js`: neue Anzeige-Funktion `updateQuickButtons()` (liest `getStoredConsent()`, rein darstellend; kein Schreibzugriff). Aufruf beim Laden, Öffnen und nach jedem Speichern.
  - `light-swiss-cookie-consent.php`: `aria-pressed` an den zwei Schnellbuttons.
  - `banner.css`: `.is-active` / `.is-inactive`.

### Changed

- Plugin-Header und `LSCC_VERSION` auf `0.2.4`. `LSCC_CONSENT_VERSION` bleibt `2`.

### Bewusst nicht enthalten

- Keine Änderung am Consent-Modell, an localStorage/Cookies, an `writeConsent()` oder an der Checkbox-Synchronisation. Kein Scanner, kein Maps/Vimeo.

## 0.2.3-test - 2026-06-11

### Fixed

- **Consent-UI lief auseinander (Bug 1).** Nach „Alle akzeptieren" → „Nur notwendige" → Speichern → Reload zeigten die Cookie-Einstellungen den falschen Häkchen-Zustand, obwohl der Consent korrekt gespeichert war. Ursache: Die Checkboxen wurden nur beim Öffnen des Banners synchronisiert; ohne `autocomplete="off"` stellte der Browser den alten Zustand nach dem Reload wieder her.
  - `banner.js`: `updateInputs(getStoredConsent())` läuft jetzt **beim Laden** und zusätzlich nach **jedem** Speichern (`saveAndClose`) → gespeicherter Consent ist die alleinige Quelle der Wahrheit; Top-Buttons und Checkboxen bleiben synchron.
  - `light-swiss-cookie-consent.php`: `autocomplete="off"` an allen vier Consent-Checkboxen.

### Changed

- Plugin-Header und `LSCC_VERSION` auf `0.2.3`. `LSCC_CONSENT_VERSION` bleibt `2`.

### Bewusst nicht enthalten

- Keine Änderungen an YOTU, Vimeo, Maps, Scanner oder i18n.

## 0.2.2-test - 2026-06-11

### Added

- **YOTU Consent Gating** (opt-in, Default AUS) — neues Modul `includes/yotu-compat.php` für das Plugin „Yotuwp – Easy YouTube Embed". Behebt Befund 3 (oben klickbares YouTube trotz „Nur notwendige").
  - **Phase 1:** Das Yotu-Frontend-Script (`yotu-script` + Inline `-extra`/`-after`) wird über `script_loader_tag` / `wp_inline_script_attributes` an die bestehende LSCC-Script-Blockade (`external_media`) gekoppelt.
  - **Phase 2:** Die Galerie-Thumbnails werden im Shortcode-Output neutralisiert (`data-orig-src` → `data-lscc-orig-src`), ein Consent-Hinweis wird über der Galerie angezeigt; `banner.js` stellt beides nach Consent wieder her.
- Neue Admin-Option **„YOTU-YouTube-Galerie (Yotuwp) vor Consent blockieren"** (`yotu_consent_gating`, Default **AUS**) in neuer Sektion „YOTU-Kompatibilität".
- Neuer Frontend-i18n-String „Diese YouTube-Galerie wird erst nach Zustimmung zu externen Medien geladen." in allen sechs Sprachen.

### Changed

- `assets/js/banner.js`: `activateBlockedScripts()` aktiviert gegatete Scripts jetzt **sequenziell** (externe Scripts `async=false`, nächster Knoten erst nach `load`) → korrekte Ausführungsreihenfolge bei Abhängigkeiten. Neue Funktion `restoreExternalMediaThumbnails()` (Thumbnail-Wiederherstellung + Hinweis ausblenden). Kein Consent-Schema-Wechsel.
- Plugin-Header und `LSCC_VERSION` auf `0.2.2`. `LSCC_CONSENT_VERSION` bleibt `2`.

### Security / Datenschutz

- Vor `external_media`-Consent entsteht bei aktiviertem Modul **kein** Request an youtube.com, youtube-nocookie.com, `iframe_api`, `www-widgetapi` oder `i.ytimg.com`. Nach Consent funktioniert YOTU normal.
- Kein DOM-Hijacking, kein MutationObserver, kein Scanner, keine `post_content`-Migration. Vollständig reversibel.

### Bekannte Grenzen

- Die Thumbnail-Neutralisierung greift bei per Shortcode gerenderten Galerien; reine Block-/Widget-Einbindungen sind separat zu prüfen. Inline-Script-Gating benötigt WordPress 5.7+.

## 0.2.1-test - 2026-06-10

### Fixed

- **WPML / Sprach-Mix behoben (Live-Test-Befund 1 + 2).** Auf anderssprachigen Seiten erschienen Banner-Labels deutsch, während der Einleitungstext der aktiven Sprache folgte. Ursache: nur `banner_text` nutzte die Locale-Tabelle; alle übrigen Strings liefen über `__()`/`esc_html__()` und gaben mangels kompilierter `.mo` immer den deutschen Quelltext zurück. Jetzt folgen **alle** Banner-Texte der aktiven WPML-/Polylang-Sprache.

### Changed

- Die Defaults **aller sieben** editierbaren Texte (`banner_title`, `banner_text`, `accept_all_text`, `necessary_only_text`, `settings_text`, `save_settings_text`, `reopen_text`) kommen jetzt aus der Locale-Tabelle `get_default_text_table()` (Helper `get_neutral_text()`), aufgelöst über `determine_locale()`. Vorher nur `banner_text`.
- WPML-/Polylang-String-Translation bleibt unverändert als **Override** vorrangig.
- Plugin-Header und `LSCC_VERSION` auf `0.2.1`. `LSCC_CONSENT_VERSION` bleibt `2`.

### i18n

- Alle sechs `.po` befüllt und sechs `.mo` **kompiliert** (vorher leere Skelette, keine `.mo`). Frontend-/besucherseitige Strings in `de_CH`, `en_US`, `fr_FR`, `it_IT`, `tr_TR`, `hu_HU` übersetzt; Admin-only-Strings bleiben deutsche Quelle (Operator-Sprache).
- `.pot` aus den realen Quelltext-Callsites neu auditiert (158 msgids); obsolete editierbare Strings entfernt, fehlende Admin-Strings (v0.1.9/v0.2.0) ergänzt.

### Bewusst nicht enthalten

- Befund 3 (YouTube-Konsistenz) und Befund 4 (Modal-Design) — separat. Keine Änderung an `banner.js`, CSS, Consent-Schema oder Avada-Interception.

## 0.2.0-test - 2026-06-03

### Added

- **Nativer LSCC-YouTube-Block ausgebaut** als empfohlener Weg für neue Websites: `[lscc_youtube id="VIDEO_ID" title="Optionaler Titel"]`.
  - `id` akzeptiert jetzt zusätzlich **YouTube-URLs** (`youtube.com/watch?v=…`, `youtu.be/…`, `/embed/…`, `/v/…`) — neuer öffentlicher Helper `Service_Components::extract_youtube_id()`.
  - Neues optionales Attribut `title` (wird als iframe-/a11y-Titel verwendet).
  - Play-Button erscheint jetzt **immer** bei YouTube/Vimeo (auch ohne Thumbnail), zusammen mit Hinweistext und „Externe Medien akzeptieren"-Button. Responsive 16:9.
  - **Autoplay nach Play-Klick:** Wird das Video über den Play-Button freigegeben, startet es nach Zustimmung automatisch (`autoplay=1` für YouTube/Vimeo). Über den reinen Accept-Button: kein Autostart.
- Neue Admin-Option **„YouTube-Thumbnails vor Consent laden"** (`youtube_remote_thumbnails`, Default **AUS**) in neuer Sektion „Externe Medien".
  - AUS (Default): lokaler Platzhalter, keine externe Bildanfrage.
  - AN: YouTube-Vorschaubild von `i.ytimg.com`. Ein per `thumbnail_id` gesetztes lokales Bild hat immer Vorrang.

### Security / Datenschutz

- Vor Consent entsteht **kein** iframe, **kein** `iframe_api`, **kein** `www-widgetapi.js` und **keine** youtube.com-Cookies — unabhängig von der Thumbnail-Option.
- **Hinweis (ADR-18, schränkt ADR-14 ein):** Bei aktivierter Option „YouTube-Thumbnails vor Consent laden" wird bereits vor Consent ein Bild von `i.ytimg.com` geladen (überträgt die Besucher-IP an Google). Das ist eine bewusste, per Default deaktivierte Opt-in-Abwägung des Betreibers.
- Kein DOM-Hijacking, kein MutationObserver. Die v0.1.9-Avada-Kompatibilität bleibt unverändert und nutzt denselben (jetzt URL-fähigen) Helper.

### Changed

- `assets/js/banner.js`: `createMediaIframe()` hängt `autoplay=1` an, wenn die Aktivierung über den Play-Button kam; `bindMediaComponents()` markiert die zugehörige Komponente. Keine Änderung am Consent-Schema.
- `render_component()` zeigt den Play-Button für YouTube/Vimeo immer (vorher nur mit Thumbnail).
- Plugin-Header und `LSCC_VERSION` auf `0.2.0` gesetzt. `LSCC_CONSENT_VERSION` bleibt `2`.

### Migration

- Bestehende `[lscc_youtube id="VIDEO_ID"]`- und `[lscc_youtube id="VIDEO_ID" thumbnail_id="123"]`-Shortcodes bleiben voll kompatibel (gleiche Attribute, gleiche Kategorie `external_media`); sie erhalten zusätzlich den Play-Button. Keine Inhaltsmigration nötig.

## 0.1.9-test - 2026-06-03

### Added

- **Avada-Kompatibilität: `fusion_youtube` wird vor Consent blockiert.** Neues Modul `includes/avada-compat.php` fängt Avadas `fusion_youtube`-Shortcode serverseitig über den WordPress-Filter `pre_do_shortcode_tag` ab (bevor das iframe erzeugt wird) und gibt stattdessen das bestehende LSCC-Platzhalter-Markup (Kategorie `external_media`) aus. Das YouTube-iframe wird erst nach Zustimmung über die vorhandene `banner.js`-Mechanik gebaut. Bei „Nur notwendige" entsteht kein YouTube-Request und kein YouTube-Cookie.
- Neue Admin-Option **„Avada-YouTube (fusion_youtube) vor Consent blockieren"** (`avada_youtube_block`, Default `true`) in neuer Sektion „Avada-Kompatibilität".
- Video-ID-Erkennung aus `id` (rohe ID oder YouTube-URL: `youtu.be/…`, `watch?v=…`, `/embed/…`, `/v/…`).

### Security / Datenschutz

- Render-Layer-Interception, **kein** DOM-Hijacking, **kein** MutationObserver, **kein** Frontend-Scanner, **kein** `<script>`-Rewrite. `post_content` bleibt unverändert (keine Migration). Vollständig reversibel über den Admin-Schalter. Kein neuer Consent-Code; Consent-Flow unverändert. Scope bewusst nur YouTube — Vimeo, Maps, Background-Videos, `fusion_code` und rohe iframes werden nicht behandelt. Greift nur im Frontend (nicht im Admin/Builder-Backend). Bei nicht parsebarer Video-ID rendert Avada unverändert weiter (kein Layout-Bruch).

### Changed

- Plugin-Header und `LSCC_VERSION` auf `0.1.9` gesetzt. `LSCC_CONSENT_VERSION` bleibt `2`.

## 0.1.8-test - 2026-06-03

### Added

- Neue Admin-Seite **„Avada Inventar-Scan"** (Submenu unter Light Swiss Cookie Consent). Rein lesende, lokale Messung der Verteilung von Video-/Map-/Embed-Typen über `post`, `page`, öffentliche CPTs und vorhandene Avada-CPTs (`fusion_tb_section`, `fusion_tb_layout`, `fusion_template`, `slide`, `fusion_element`). Zählt `fusion_youtube`, `fusion_vimeo`, `fusion_map`, `fusion_code` (inkl. base64-Tiefpass), Background-Videos (`video_url`), rohe iframes (mit Same-Origin-Klassifizierung), oEmbed-Fälle (nackte URL) und Diagnostik-Rohtreffer. Ausgabe: Verteilungstabelle, Abfangbarkeits-Matrix, KPIs `Abdeckung_min`/`Abdeckung_max`, Top-Sonderfälle.
- Zweck: Abschätzung der realistisch automatisch abdeckbaren Quote (Ziel 80–95 %) vor dem Bau eines Avada-Kompatibilitätsmoduls.

### Security / Datenschutz

- Der Scan ist strikt passiv: nur `WP_Query`-Lesezugriffe und String-/Regex-Auswertung, **keine** externen Requests, **keine** Schreibzugriffe, **keine** Inhaltsänderung, **keine** Migration, **kein** Blocking/Consent. `manage_options` + Nonce. Begrenzung auf 500 Inhalte pro Lauf mit transparentem Truncation-Hinweis. Keine Änderung an bestehenden Funktionen (Consent, Service-Komponenten, Privacy Check unberührt).

### Changed

- Plugin-Header und `LSCC_VERSION` auf `0.1.8` gesetzt. `LSCC_CONSENT_VERSION` bleibt `2`.

## 0.1.7-test - 2026-06-03

### Added

- Optionales lokales Thumbnail jetzt auch für die Vimeo-Service-Komponente: `[lscc_vimeo id="VIDEO_ID" thumbnail_id="123"]`. Verhalten identisch zu YouTube (v0.1.6) — Mediathek-Bild plus grosser Play-Button vor Consent, iframe erst nach Zustimmung zu `external_media`. Ohne `thumbnail_id` bleibt das Verhalten exakt wie bisher.

### Security / Datenschutz

- Vimeo nutzt denselben Mechanismus wie YouTube: ausschliesslich `thumbnail_id` (numerische Attachment-ID), **keine** Bild-URL, **kein** Auto-Fetch, **keine** Vimeo-API, **keine** externe Bildquelle. Kein zweiter Thumbnail-Mechanismus; `get_local_thumbnail_html()` und die CSS-Klassen `.lscc-media__thumb` / `.lscc-media__play` werden wiederverwendet. JS und Consent-Flow unverändert.

### Changed

- Plugin-Header und `LSCC_VERSION` auf `0.1.7` gesetzt. `LSCC_CONSENT_VERSION` bleibt `2` (kein Consent-Schema-Wechsel).

## 0.1.6-test - 2026-06-03

### Added

- Optionales lokales Thumbnail für die YouTube-Service-Komponente. Neues Shortcode-Attribut `thumbnail_id`: `[lscc_youtube id="VIDEO_ID" thumbnail_id="123"]`. Vor Zustimmung wird das WordPress-Mediathek-Bild mit Dimensionen, `srcset` und alt-Text über `wp_get_attachment_image()` angezeigt, darüber ein grosser zentrierter Play-Button. Hinweistext und „Externe Medien akzeptieren"-Button bleiben sichtbar. Das iframe wird weiterhin erst nach Consent zu `external_media` geladen.
- Neue CSS-Klassen `.lscc-media__thumb` (füllt die 16:9-Fläche, `object-fit: cover`) und `.lscc-media__play` (grosser runder Play-Button, `:focus-visible`, keine Animationen).

### Security / Datenschutz

- Es wird ausschliesslich `thumbnail_id` (numerische Attachment-ID) unterstützt. **Keine** freie Bild-URL, **kein** Auto-Fetch aus der Video-ID, **keine** Anfrage an `img.youtube.com`, `ytimg.com`, Google oder andere externe Bildquellen. Ungültige oder nicht-Bild-Attachments fallen still auf den bisherigen Platzhalter zurück. Der Consent-Flow und das JS (`createMediaIframe`, `syncMediaComponents`, `acceptExternalMedia`) sind unverändert.

### Changed

- Plugin-Header und `LSCC_VERSION` auf `0.1.6` gesetzt. `LSCC_CONSENT_VERSION` bleibt `2` (keine Änderung am Consent-Schema → kein erzwungenes Re-Consent).

## 0.1.5-test - 2026-05-28

### Fixed

- **Banner erschien nach Plugin-Update nicht erneut.** Root Cause: die `consentVersion` war in `enqueue_assets()` hartkodiert als `'1'` — identisch zu jedem älteren Build. Browser mit einem v1-Consent (aus v0.1.0 – v0.1.4) zeigten daher nach Update auf v0.1.4 weiterhin nur den Floating-Reopen-Button statt des Banners. Plugin-Deinstallation und -Neuinstallation halfen nicht, weil der Browser-Storage clientseitig liegt.
- **Bool-Defaults wurden überschrieben.** `sanitize_options()` setzte für jeden Bool-Key `! empty( $options[ $key ] )` ohne zu prüfen, ob der Key überhaupt im Input vorhanden war. Bei einer Migration alter gespeicherter Optionen (ohne die neuen Bool-Keys) wurden Overlay/Blur/Legal-Links daher fälschlich auf `false` gekippt statt auf den dokumentierten Default `true`.

### Added

- Neue Konstante `LSCC_CONSENT_VERSION` (ab v0.1.5: `2`), getrennt von `LSCC_VERSION`. Sie wird nur bei strukturellen Änderungen am Consent-Schema erhöht; alte Consents im Browser werden dadurch ungültig und das Banner erscheint erneut.
- Neue Admin-Option `consent_lifetime_days` (Default 180, Range 1 – 365) zur Konfiguration der Consent-Gültigkeit. Wird im Banner-JS sowohl in `Max-Age` des Cookies als auch über `createdAt + lifetimeDays` strikt durchgesetzt — auch retroaktiv, wenn der Admin den Wert verkürzt.
- Neues Consent-Feld `expiresAt` als ISO-Timestamp; wird in `isValidConsent()` zusätzlich zum Versions- und Createdat-Check geprüft.

### Changed

- `Light_Swiss_Cookie_Consent_Admin::save_settings()` füllt fehlende Bool-Keys vor dem Sanitize explizit als leeren String, damit unchecked Checkboxen sicher als `false` interpretiert werden, während fehlende Keys bei Migrationen weiterhin auf die Defaults fallen.
- `enqueue_assets()` übergibt jetzt `consentVersion = LSCC_CONSENT_VERSION` und `lifetimeDays` an `lsccSettings`.
- Reopen-Button-Visibility präzisiert: erscheint nur dann, wenn ein *gültiger* Consent gespeichert ist (Versions-, expiresAt- und Lifetime-Check). Bei Inkognito ohne gespeicherten Consent ist der Button versteckt und das Banner erscheint.
- Master-Datei `CLAUDE_CONTINUITY_MASTER.md` umbenannt zu `MASTER_HANDBUCH.md`. Inhalt vollständig erhalten, Versionshistorie ergänzt, Referenzen in `PROJECT_BRIEF.md`, `DECISIONS.md` und `DEV_LOG.md` aktualisiert.
- Plugin-Header und `LSCC_VERSION` auf `0.1.5` gesetzt.
- POT um Strings für „Consent-Speicherung" und „Consent-Gültigkeit (Tage)" sowie die Beschreibung erweitert.

## 0.1.4-test - 2026-05-28

### Added

- Konfigurierbares Overlay mit optionalem Blur. Neue Admin-Optionen `Overlay aktivieren`, `Overlay-Farbe`, `Overlay-Deckkraft`, `Blur aktivieren`, `Blur-Stärke`. Overlay-Element wird nur ausgegeben, wenn aktiviert; initial `hidden`, ohne `backdrop-filter`-Render-Cost. `pointer-events: none`, kein Body-Scroll-Lock.
- Konfigurierbare Position für den Floating-Widerrufsbutton („Cookie-Einstellungen") nach Consent. Vier Positionen (`bottom-right`, `bottom-left`, `top-right`, `top-left`) plus Offsets `Offset X` / `Offset Y` (0 – 200 px). Reine CSS-/Daten-Attribut-Lösung, kein JS-Reposition-Loop.
- Rechtliche Links im Banner: dezente Links zu Datenschutz und Impressum unten im Banner. Neue Admin-Optionen `Rechtliche Links im Banner anzeigen`, `Datenschutz-URL (manuell, überschreibt Auto-Erkennung)`, `Impressum-URL (manuell, überschreibt Auto-Erkennung)`.
- Auto-Erkennung der Impressum-URL über typische Seiten-Slugs (`impressum`, `datenschutz-und-impressum`, `legal`, `legal-notice`, `mentions-legales`, `note-legali`, ...) und Seiten-Titel. Lokale DB-Lookups; läuft ausschliesslich im Admin (`admin_init`), Cache via Transient `lscc_detected_imprint_url` mit `DAY_IN_SECONDS` TTL. Datenschutz-URL nutzt `get_privacy_policy_url()` aus dem WordPress-Core.
- Neue Sanitization-Typen (`get_bool_option_keys`, `get_int_option_keys`, `get_float_option_keys`, `get_url_option_keys`, `get_enum_option_keys`) im zentralen `sanitize_options()`. Werte werden clamp'd auf ihre erlaubten Bereiche (Opacity 0–1, Blur 0–20 px, Offsets 0–200 px).

### Changed

- UX-Fix Settings-Modus: Im geöffneten Einstellungszustand bleibt der obere Action-Block sichtbar (Alle akzeptieren / Nur notwendige), aber der `Einstellungen`-Button wird gezielt ausgeblendet. Unten gibt es weiterhin nur `Auswahl speichern`.
- Plugin-Header und `LSCC_VERSION` auf `0.1.4` gesetzt.
- POT-Datei um 23 neue i18n-Strings (Sektionsüberschriften, Position-Labels, Legal-Links) erweitert.

## 0.1.3-test - 2026-05-28

### Added

- Privacy Check Content Scan v0.2: neuer Abschnitt auf der Privacy-Check-Admin-Seite. Lokale Suche in maximal 200 veroeffentlichten Beitraegen, Seiten und oeffentlichen Custom Post Types nach bekannten Drittanbieter-Domains (YouTube, Vimeo, Google Maps, Google Fonts, GTM, GA, Facebook). Button-getriggert, Nonce-geschuetzt, ausschliesslich lokale Datenbankzugriffe, keine externen Requests.
- Treffer-Tabelle mit Risiko, Dienst, Inhaltstyp, Titel mit Bearbeiten-Link, Domain und Empfehlung.

### Changed

- UX-Bugfix Banner-Settings: im geoeffneten Einstellungszustand stand der untere Button-Block doppelt mit `Alle akzeptieren` / `Nur notwendige`. Diese Duplikate sind entfernt; im Settings-Block bleibt nur noch der primaere `Auswahl speichern`-Button.
- Plugin-Header und `LSCC_VERSION` auf `0.1.3` gesetzt.
- POT um neue Content-Scan-i18n-Strings erweitert.
- Neutraler Default-Consent-Text mit Locale-Fallback: Banner-Default ist nicht mehr per Sie / per Du formuliert, sondern neutral („nach Zustimmung geladen") und je nach Site-Locale für `de`, `en`, `fr`, `it`, `tr`, `hu` automatisch passend ausgewählt. Sprachpräfix-Fallback (z. B. `de_AT` -> `de`, `en_GB` -> `en`) und Englisch als Fallback bei unbekannten Sprachen.
- Bestehende ASCII-Workarounds in deutschen UI-Texten (`Prüfung`, `Für`, `Lädt`, `Über`, `Primärbutton`, `Sekundärbutton`, `veröffentlichten`, `Beiträgen`, `öffentlichen`, `später`, `geprüft`, `prüfen`, ...) auf echte Umlaute umgestellt. POT-Strings synchron aktualisiert. Schweizer Schreibweise weiterhin ohne ß.

## 0.1.1-test - 2026-05-28

### Added

- Privacy Check v0.1: passive Admin-Seite mit statischer Mustererkennung fuer Google Fonts, Google Analytics, Google Tag Manager, Facebook, YouTube und Vimeo. Kein Crawl, keine automatische Blockierung.
- Service Components v0.1: kontrollierte Shortcodes `[lscc_youtube]`, `[lscc_vimeo]`, `[lscc_google_map]` mit Placeholder-Mechanik vor Zustimmung zur Kategorie `external_media`.
- Admin-Menue als Top-Level-Eintrag mit Submenues `Einstellungen` und `Privacy Check`.

### Changed

- Doku- und Continuity-Struktur konsolidiert: `PROJECT_BRIEF.md`, `ACTIVE_CODE_MAP.md` und `DECISIONS.md` im Plugin-Ordner angelegt.
- `CLAUDE_CONTINUITY_MASTER.md` als verpflichtende Vorrangs- und Kontinuitaetsquelle eingefuehrt und von RTF nach echtes UTF-8-Markdown migriert.
- Plugin-Header und `LSCC_VERSION` auf `0.1.1` gesetzt.

## 0.1.0 - 2026-05-27

### Added

- Erste installierbare Testversion des Plugins vorbereitet.
- Leichtes Cookie-Consent-Banner ohne externe Libraries.
- Kategorien: notwendig, Statistik, Marketing, externe Medien.
- Script-Blocking fuer bewusst markierte Skripte mit `type="text/plain"` und `data-cookie-category`.
- Admin-Seite fuer Texte und Farben.
- Consent-Speicherung in `localStorage` und Cookie.
- Shortcode `[simple_cookie_settings]` zum erneuten Oeffnen der Einstellungen.
- Sprachstruktur fuer `de_CH`, `en_US`, `fr_FR`, `it_IT`, `tr_TR` und `hu_HU`.
- Release- und Sicherheitsdokumentation vorbereitet.

### Security

- Basis-Haertung fuer Sanitizing, Escaping, Nonce-Pruefung und Consent-Struktur umgesetzt.
- Consent-Cookie mit `SameSite=Lax` und `Secure` bei HTTPS.
