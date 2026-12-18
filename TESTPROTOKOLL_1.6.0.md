# Testprotokoll Mac's Cookie Banner 1.6.0

Stand: 2026-12-19. Geprüft lokal, keine Live-Website verändert. Geprüft wurde das gebaute Plugin-ZIP (per `wp plugin install … --force` installiert, `assets/` byte-gleich mit dem Repository), nicht der Arbeitsstand. Belege (Bildschirmfotos, Rohdaten): `_BUILD_OUTPUT/testprotokoll-1.6.0/` (nicht im Repository, nicht im ZIP). Skripte: `tests/` (siehe `tests/README.md`).

## Umgebung

- Lokale WordPress-Testseite: WordPress 7.2, PHP 8.3.38, SQLite, Sprache de_CH, Theme «Ipsum» 1.0.
- Test-mu-plugin `tests/wp/mu-plugins/mcb-test-env.php`: Test-Tags im `<head>` (GTM `GTM-TEST123`, Google-Tag `GT-TESTABC1`/`G-TEST12345`, Google Ads `AW-123456789`, Meta-Pixel), Sticky-Kopfzeile (56 px), Chat-Knopf unten links, «Nach oben»-Pfeil wie Avada (`#toTop`, rechts 75 px, unten 30 px, 48 × 35 px, sichtbar ab 200 px Scrollweite), langer Inhalt, Fusszeilen-Link «Cookie-Einstellungen».
- Google Chrome 159 headless (Playwright), frisches Profil je Fall. Anfragen an Google/Meta werden mitgeschnitten und lokal beantwortet.
- Plugin-Einstellungen: Standardwerte 1.6.0 (Darstellung «Beim Scrollen verkleinern», 100 px, Aufklappen an, 44 px, Hero-Erkennung aus, Ruhen am Seitenende an, Position unten rechts).

## 1. Umstellung im Bestand (`tests/migration-160.sh`)

Je Installation: Optionen wie vor dem Update gesetzt (Titel, Position unten links, Abstand Y 40, Ruhen aus, Scrollweite 250), Stempel gelöscht, dann Plugin geladen (erster Lauf) und noch einmal geladen (zweiter Lauf).

| Ausgangslage | Nach dem Update | Hinweis | Zweiter Lauf | Übrige Einstellungen |
|---|---|---|---|---|
| «full» gespeichert | **hero** | ja | unverändert | unverändert |
| «icon» | icon | nein | unverändert | unverändert |
| «hero» | hero | nein | unverändert | unverändert |
| ohne `reopen_style` | nicht geschrieben, gelesen als hero (Hero-Erkennung aus) | ja | unverändert | unverändert |

- Stempel `mcb_reopen_hero_migrated` = `1.6.0` in allen Fällen.
- Danach ausdrücklich «full» gespeichert: bleibt «full» (keine zweite Umstellung).
- Neuinstallation: `hero | false | 100 | true | 44` (Darstellung, Hero-Erkennung, Scrollweite, Aufklappen, Grösse).

## 2. Knopf auf sechs Breiten (`tests/browser/hero160-test.js`, 49 Prüfungen, alle OK)

| Breite | Oben | Bei 99 px | Nach 100 px | Bei 600 px («Nach oben» sichtbar) | Zurück oben | Seitenende | CLS durch den Knopf (gesamt) |
|---|---|---|---|---|---|---|---|
| 320 | voll 179 × 44 | voll | Keks 44 × 44 | keine Überlappung | voll 179 × 44 | ruht | 0 (0) |
| 375 | voll 179 × 44 | voll | Keks 44 × 44 | keine Überlappung | voll | ruht | 0 (0) |
| 768 | voll 179 × 44 | voll | Keks 44 × 44 | keine Überlappung | voll | ruht | 0 (0) |
| 1024 | voll 179 × 44 | voll | Keks 44 × 44 | keine Überlappung | voll | ruht | 0 (0,00009) |
| 1366 | voll 179 × 44 | voll | Keks 44 × 44 | keine Überlappung | voll | ruht | 0 (0,00005) |
| 1920 | voll 179 × 44 | voll | Keks 44 × 44 | keine Überlappung | voll | ruht | 0 (0,00002) |

- Je Zustand ganz im Bild, keine Überlappung mit Sticky-Kopfzeile, Chat-Knopf und «Nach oben»-Pfeil. Die kleine Gesamtsumme bei 1024 px und mehr stammt von Absätzen des Themes, nicht vom Knopf (Prüfung je Knoten).
- Keks: `aria-label` «Cookie-Einstellungen», 44 × 44 px.
- Darüberfahren: Text «Cookie-Einstellungen» klappt auf; «Nach oben» tritt solange zur Seite, keine sichtbare Überlappung.
- Tastatur: Knopf per Tab erreichbar, Fokusrahmen sichtbar, Text klappt auf; Enter öffnet die Einstellungen.
- Der Tooltip (`::after`) liest seinen Text aus dem `aria-label` (in allen Sprachen geprüft, Abschnitt 4); mit eingeschaltetem Aufklappen ersetzt der aufgeklappte Text den Tooltip.
- Keine JS-Fehler.
- Gegenprobe mit «Cookie-Icon auch in der vollen Version zeigen» (Option, Standard aus): CLS durch den Knopf 0,00004 bis 0,0011 (bekannte Grenze, ADR-50).

## 3. LCP (`tests/browser/lcp-test.js`, 16 Fälle, alle OK)

Fälle: Erstbesuch mit Banner und Folgebesuch mit Knopf, Desktop 1366 × 860 und Handy 390 × 844, CPU normal und 4-fach gedrosselt, Startseite und kurze Seite («Hallo.»).

| Seite | Vorher (1.5.0-Stand) | 1.6.0 |
|---|---|---|
| Kurze Seite, Handy | LCP = Bannertext «Wir verwenden notwendige Cookies…» | LCP = Seitentext, Banner und Knopf nie Kandidat |
| Kurze Seite, Desktop | LCP = Bannertext (25'498 px²) | LCP = Seitentext |
| Startseite, Handy | LCP = Bannertext (19'520 px²) | LCP = «Welcome to WordPress…» (16'950 px²) |
| Startseite, Desktop | wechselnd | LCP = «Welcome to WordPress…» |

Technikversuche (`tests/browser/lcp-experiment*.js`, je 6 Läufe): sofort sichtbar 6/6 Kandidat; Inline-Wechsel ohne Übergang Kandidat; Text als `::before` Kandidat; Shadow DOM Kandidat; Start bei Deckkraft 0,01 6/6 Kandidat; CSS-Animation ab 0 mit 1, 50, 100, 200 ms 0/6.

## 4. Mehrsprachig (`tests/browser/lang-test.js`)

Je Sprache: Banner-Texte, sichtbarer Knopftext, `aria-label` und Tooltip des Keks (berechneter Inhalt von `::after`).

| Plugin | Fall | de | en | fr |
|---|---|---|---|---|
| Polylang 3.9.3 (echt) | eigener Text mit String-Übersetzung | Datenschutz-Optionen | Privacy options | Options de confidentialité |
| Polylang | Standardtext | Cookie-Einstellungen | Cookie settings | Paramètres des cookies |
| TranslatePress 3.4.3 (echt) | eigener Text, übersetzt im Wörterbuch | Datenschutz-Optionen | Privacy options | Options de confidentialité |
| TranslatePress | Standardtext | Cookie-Einstellungen | Cookie settings | Paramètres des cookies |
| WPML (Stub, `tests/multilang/wpml-stub.php`) | eigener Text über `wpml_translate_single_string` | Datenschutz-Optionen | Privacy options | Options de confidentialité |

Text, `aria-label` und Tooltip sind in allen Fällen gleich; Bannertitel und Knöpfe in der jeweiligen Sprache. WPML ist kostenpflichtig und wurde mit einem Stub geprüft, der genau die Schnittstellen bedient, die das Plugin nutzt; ein Test mit echtem WPML auf einer WPML-Website bleibt Teil der Prüfung durch website-ops.

**Befund (nicht neu in 1.6.0):** Der schwebende Sprachumschalter von TranslatePress liegt standardmässig unten rechts und überdeckt dort den Knopf (Bildschirmfoto `sprachen/translatepress/sprache-trp-fr.png`). Abhilfe pro Website: Umschalter oder Knopf nach links, oder Abstand Y erhöhen.

## 5. Einwilligung und Consent Mode v2

`tests/browser/consent-test.js` (15 Prüfungen, alle OK) und `tools/consent-runtime-test.js` (Desktop und Handy, je 8 Schritte):

| Schritt | Anfragen an Google/Meta | Consent Mode |
|---|---|---|
| Erstbesuch ohne Wahl, auch nach Maus/Scroll | 0 | `default` denied (4 Signale, `wait_for_update` 500) als erster Eintrag, Skript im `<head>` vor allen Tags; 6 Tags gesperrt (`text/plain`) |
| Nur notwendige, auch nach Neuladen | 0 | `update` denied |
| Alle akzeptieren, auch nach Neuladen | GTM, gtag (GT, AW), Meta | `update` granted |
| Widerruf über den Knopf, auch nach Neuladen | 0 | `update` denied |

Der Delay-JS-Fall von WP Rocket wurde für 1.6.0 nicht neu durchgespielt: Consent-Code, Sperrlogik und WP-Rocket-Ausnahmen sind gegenüber 1.5.0 unverändert (`TESTPROTOKOLL_1.5.0.md`, 65 Ablaufprüfungen mit der Originalklasse).

## 6. Einstellungsseite (`tests/browser/admin-notice-test.js`, alle OK)

- Hinweis «Neuer Standard (1.6.0): Der Knopf «Cookie-Einstellungen» steht beim Laden in voller Grösse und wird nach 100 px Scrollen zum kleinen Keks-Symbol; ganz oben erscheint er wieder voll. …» mit Link zur Einstellung.
- Auswahl: «Nur Cookie-Symbol», «Immer vollständig anzeigen», «Beim Scrollen verkleinern (Standard)»; ausgewählt «Beim Scrollen verkleinern».
- Nach dem Speichern ohne Änderung: Hinweis weg, Darstellung bleibt, alle Optionen byte-gleich.

## 7. Build

- `tools/build-zip.ps1`: 149 Dateien, Inhaltsprüfung (Positivliste + Sperrliste) bestanden, `tests/` nicht enthalten.
- `php -l` ohne Fehler, `node --check assets/js/banner.js` ohne Fehler.

## 8. Update-Test nach der Veröffentlichung von 1.6.0 (2026-12-19)

Lokale Testseite (keine Kunden- oder Live-Website). 1.4.0 aus dem GitHub-Release installiert, Darstellung «full» ausdrücklich gespeichert, eigener Titel, Position unten links, Abstand Y 40, eigene Farbe.

| Prüfung | Ergebnis |
|---|---|
| Update unter «Aktualisierungen» gefunden («Aktualisieren Sie auf Version 1.6.0») | OK |
| Plugin-Seite «jetzt aktualisieren» → «Aktualisiert!», Plugin aktiv, Version 1.6.0 | OK |
| Nur `reopen_style` full → hero (+ `reopen_compact`), alle übrigen Optionen gleich | OK |
| Stempel `mcb_reopen_hero_migrated` = 1.6.0, Hinweis «Neuer Standard (1.6.0)» | OK |
| Frontend `banner.js?ver=1.6.0`, `data-style="hero"`; Consent-Test 15/15 | OK |
| PHP-Meldungen aus dem Plugin, JS-Fehler im Admin | keine |
| `DEV_LOG.md` im Plugin-Ordner per URL | 404 |
| **CLS durch den Knopf bei Position unten links** | **bis 0,0004** (Quelle: das «×» während der Verwandlung) → 1.6.1 |

## 9. Nachtrag 1.6.1

Geprüft mit dem gebauten ZIP 1.6.1 (installiert per `wp plugin install … --force`).

| Prüfung | Ergebnis |
|---|---|
| CLS durch den Knopf, je 6 Breiten: unten rechts / oben rechts / oben links / unten links | 0 / 0 / 0 / 0 |
| Knopf-Test Standardposition (unten rechts), 49 Prüfungen | alle OK |
| LCP, 16 Fälle | alle OK |
| Einwilligung und Consent Mode v2, 15 Prüfungen | alle OK |
| Umstellung, vier Installationen + spätere Wahl + Neuinstallation (Stempel = installierte Version) | alle OK |
| Website mit 1.6.0 und danach ausdrücklich gewähltem «full» → 1.6.1 | bleibt «full», keine zweite Umstellung |

Bei den Positionen oben und unten links meldet der Knopf-Test zusätzlich Überlappungen mit der Sticky-Kopfzeile bzw. dem Chat-Knopf der Testseite. Das ist eine Folge der gewählten Position auf dieser Testseite, nicht des Plugins.
