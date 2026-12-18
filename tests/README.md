# Tests (Entwicklerwerkzeuge, nicht im Plugin-ZIP)

Der Ordner gehört nicht zur Auslieferung: `tools/build-zip.ps1` packt nur die Positivliste (ADR-45).
Alles läuft gegen eine **lokale** WordPress-Testseite, nie gegen eine Live-Website.

## Testumgebung (ausserhalb des Repos)

- PHP 8.3 mit `curl`, `fileinfo`, `mbstring`, `openssl`, `pdo_sqlite`, `sqlite3`, `zip`, `intl`.
- WordPress mit SQLite-Drop-in, Sprache `de_CH`, Plugin aus einem Build dieses Repos.
- `wp-cli.phar`, Node mit `playwright-core` (`NODE_PATH` auf dessen `node_modules`), Google Chrome.
- Server: im WordPress-Ordner `php -S 127.0.0.1:18810 -t .`
- `tests/wp/mu-plugins/mcb-test-env.php` nach `wp-content/mu-plugins/` kopieren: Test-Tags (GTM, gtag GT/G/AW, Meta-Pixel, alles Platzhalter-IDs), Sticky-Kopfzeile, Chat-Knopf unten links, Avada-ähnlicher «Nach oben»-Pfeil `#toTop`, langer Inhalt, Fusszeilen-Link «Cookie-Einstellungen».

## Skripte

| Skript | Prüft |
|---|---|
| `migration-160.sh <testumgebung>` | Umstellung 1.6.0 mit vier Installationen («full», «icon», «hero», ohne `reopen_style`), Stempel, zweiter Lauf, spätere Wahl bleibt, Neuinstallation. |
| `browser/hero160-test.js <out> [url]` | Knopf voll oben, Keks nach 100 px, wieder voll oben, 6 Breiten; Überlappung (Sticky, Chat, «Nach oben»), Ruhen am Seitenende, CLS des Knopfs, aria-label, Hover, Tastatur, Enter. Bildschirmfotos und `messwerte-hero.json`. |
| `browser/lcp-test.js <url> …` | Banner (Erstbesuch) und Knopf (Folgebesuch) sind nie LCP-Kandidat; Desktop und Mobil, mit und ohne 4-fache CPU-Drosselung. |
| `browser/consent-test.js <url> [json]` | Vor Zustimmung keine Anfrage an Google/Meta, Consent Mode v2 default denied zuerst, update bei «Nur notwendige», «Alle akzeptieren» und Widerruf über den Knopf. |
| `browser/lang-test.js <out> "name\|url\|text" …` | Knopftext, aria-label und Tooltip je Sprache. |
| `browser/admin-notice-test.js <base> <user> <pass> <out>` | Einmaliger Hinweis «Neuer Standard (1.6.0)», Auswahl-Beschriftungen, Hinweis weg nach dem Speichern. Vorher `wp option update mcb_reopen_hero_notice 1`. |
| `multilang/polylang-setup.php` | `wp eval-file`: Polylang mit de_CH/en_US/fr_FR, übersetzte Seite, eigener Knopftext mit Übersetzungen. |
| `multilang/wpml-stub.php` | Als mu-plugin: bedient die WPML-Filter, die das Plugin nutzt (WPML ist ein Bezahl-Plugin). Ersetzt keinen Test mit echtem WPML. |
| `browser/cls-*.js`, `browser/lcp-experiment*.js` | Diagnose-Versuche aus der Entwicklung von 1.6.0 (Messmethode für ADR-50). |

Weiterhin gültig: `tools/consent-runtime-test.js` (Consent-Ablauf inkl. WP Rocket «Delay JS», siehe `TESTPLAN_CONSENT_RUNTIME.md`).
