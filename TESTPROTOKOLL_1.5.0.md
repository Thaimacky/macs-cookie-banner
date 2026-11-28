# Testprotokoll Mac's Cookie Banner 1.5.0

Stand: 2026-11-29. Geprüft lokal, keine Live-Website verändert. Belege (Bildschirmfotos, Rohdaten): `_BUILD_OUTPUT/testprotokoll-1.5.0/` (nicht im Repository, nicht im ZIP).

## Umgebung

- Lokale WordPress-Testseite: WordPress 7.1.4, PHP 8.3, SQLite, Oberfläche de_CH. Ausgangsstand wie neue-webseite.ch: Plugin **1.1.1** aus dem GitHub-Release, keine Darstellung gespeichert.
- Test-Tags wie auf Kundenseiten hart im `<head>`: GTM (`GTM-TEST123`), Google-Tag (`GT-TESTABC1`, `G-TEST12345`), Google Ads (`AW-123456789`), Meta-Pixel. Fusszeilen-Link «Cookie-Einstellungen», «Nach oben»-Pfeil wie Avada (rechts 75 px, unten 30 px).
- WP Rocket «Delay JavaScript execution»: echte WordPress-Ausgabe durch die Originalklasse aus dem WP-Rocket-Quellcode geschickt, WP-Rocket-Laufzeit einer Live-Site eingesetzt.
- Headless-Chrome (Playwright), **frisches Profil je Fall**; Desktop 1366×860 und Handy 390×844 (Touch). Google/Meta-Skripte durch lokale Stellvertreter ersetzt, die wie die echten Cookies setzen; jede Anfrage an Google/Meta wird mitgeschnitten.

## Update 1.1.1 → 1.5.0

| Prüfung | Ergebnis |
|---|---|
| Update per ZIP («Ersetzen»), Plugin aktiv, Version 1.5.0 | OK |
| Darstellung einmalig auf Cookie-Symbol umgestellt, Titel und Position erhalten | OK |
| Hinweis «Umgestellt auf das Cookie-Symbol (1.5.0)», verschwindet nach Speichern | OK |
| Website mit gespeicherter Wahl ab 1.3.0 (voll / Hero) bleibt unverändert (PHP-Test) | OK |
| Consent-Mode-Skript im `<head>` vor GTM (Zeile 5 vor Zeile 12), nicht verzögert, nicht gesperrt | OK |
| PHP-Meldungen aus dem Plugin | keine |

## Ablauf je Fall (WP Rocket «Delay JS», Desktop und Handy)

GTM-Kategorie «Statistik» (Standard) und «Statistik und Marketing». Je Fall: Anfragen an Google/Meta und Cookies nach Wahl und nach Neuladen.

| Fall | GTM = Statistik | GTM = Statistik und Marketing |
|---|---|---|
| Erstbesuch (ohne Wahl) | 0 Anfragen, keine Tracking-Cookies; Consent Mode `default` denied als erster Google-Befehl | gleich |
| Nur notwendige | **0 Anfragen an Google/Meta**, keine Tracking-Cookies, Update alles denied | gleich |
| nur Statistik | GTM + Google-Tag geladen; **keine** Google-Ads-/Meta-/doubleclick-/rmkt-Anfrage, nur `_ga`-Cookies; Update analytics granted, ads denied | **nichts geladen** (beides nötig), keine Cookies |
| nur Marketing | Google Ads + Meta geladen, GTM/Google-Tag nicht; Update ads granted, analytics denied | gleich |
| Alle | GTM, Google-Tag, Google Ads, Meta geladen; Update alles granted | gleich |
| Widerruf über das Cookie-Symbol (nach «Alle») | danach 0 Anfragen, `_ga`, `_gcl_au`, `_fbp` gelöscht, nur `lscc_consent` | gleich |

65 Prüfungen, alle grün, Desktop und Handy. Rohdaten: `ablauf-protokoll.json`.

## Zählung (WP-CLI)

`wp mcb consent-stats` nach dem Ablauf: alle 4, nur notwendige 8 (inkl. Widerrufe), eigene Auswahl 8 (Statistik 4, Marketing 4), ohne Entscheid geschlossen 4 — entspricht genau den Testfällen. In der Tabelle stehen nur Tag, Kennzahl, Anzahl.

## Cookie-Symbol

| Prüfung | Ergebnis |
|---|---|
| Breiten 320, 375, 390, 768, 1024, 1366, 1920 px: 44×44 rund, ganz sichtbar, 24/24 px vom Rand, nicht über «Nach oben» | OK |
| `<button>` mit `aria-label` «Cookie-Einstellungen», per Tab erreichbar, Fokusrahmen 2 px | OK |
| Tooltip «Cookie-Einstellungen» bei Darüberfahren und bei Tastaturfokus, sonst unsichtbar | OK |
| Enter, Klick und Tippen öffnen die Einstellungen | OK |
| Chat-Fenster und Menü-Overlay liegen über dem Symbol (Ebene 9990) | OK |
| Kontrast (Standardfarbe): Symbol/hell 4,7:1, Symbol/dunkel 3,8:1, Cookie/Symbol 4,7:1 | OK |
| Seitenende: Symbol ruht, Fusszeilen-Link «Cookie-Einstellungen» öffnet trotzdem die Einstellungen | OK |

Fotos: `symbol-hell.png`, `symbol-dunkel.png`, `tooltip-hover.png`, `fokus.png`, `breite-*.png`.

## Admin, Datenschutz-Check, WP Rocket

| Prüfung | Ergebnis |
|---|---|
| Neue Felder (Consent Mode an, GTM-Kategorie Statistik, Zählung an) | OK |
| Datenschutz-Check auf der echten Startseite: Fusszeilen-Link OK; bei «Statistik» WARNUNG zu GT-/AW- mit Empfehlung, bei «Statistik und Marketing» OK | OK |
| Used CSS einmal neu berechnet (WP-Rocket-Stellvertreter mit derselben Rechteprüfung), danach nicht mehr | OK (1 Aufruf, Stempel 1.5.0) |
| RUCSS-Safelist: `banner.css`, `.lscc(.*)`, `.mcb-(.*)`; Delay-JS-Ausnahme `mcb-consent-mode` | OK (PHP-Test) |

## Regression

PHP 119 Prüfungen; Browser 54 (1.3.0) + 43 (1.2.0) + 78 (1.4.0); Consent-Regression 8 Schritte Desktop + Mobil mit altem und neuem Knopf — alles grün. Erwartete Abweichungen in älteren Tests angepasst: Standardgrösse 44 statt 48 px; Pixelvergleich mit 1.1.1 höchstens 1/255 (neue Ebene).

## Nicht lokal prüfbar

- WP Rocket selbst (kostenpflichtig): Delay JS mit der Originalklasse geprüft, «Clear Used CSS» mit einem Stellvertreter. Auf einer Website mit WP Rocket nach dem Update einmal ins Backend einloggen.
- Echte Google-/Meta-Server: durch Stellvertreter ersetzt.
