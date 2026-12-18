# Architekturentscheidungen

Dieses Dokument haelt zentrale Entscheidungen fest, die die Form des Plugins erklaeren. Jede Entscheidung steht unter dem Vorbehalt, dass sich Anforderungen aendern koennen; eine Aenderung waere aber eine bewusste neue Entscheidung und kein "Bugfix".

**Vorrangs-Quelle:** Bei Konflikten zwischen Entscheidungen in diesem Dokument und der uebergeordneten AI-Handover-Datei `MASTER_HANDBUCH.md` (im selben Plugin-Ordner) gewinnt die Master-Datei. Sie definiert Projektphilosophie, absolute No-Gos, Scope-Grenzen und Sicherheitsregeln und darf nicht umbenannt, ueberschrieben oder gekuerzt werden. Erweiterungen erfolgen ausschliesslich additiv mit klarer Versionshistorie.

## ADR-1: Kein Auto-Scanner

**Entscheidung:** Light Swiss Cookie Consent enthaelt keinen automatischen Cookie-/Script-Scanner und keine automatische Klassifikation gefundener Dienste.

**Kontext:** Vergleichbare Consent-Suiten (z. B. Real Cookie Banner) liefern Scanner mit, die Seiten oder Datenbanken nach Cookies absuchen. Diese Scanner sind aufwendig, fehleranfaellig, und sie erfordern haeufig Vendor-Listen oder Cloud-Anbindungen.

**Gruende:**

- Die Zielgruppe (kleine bis mittlere Sites) hat einen ueberschaubaren Stack, der manuell besser beherrschbar ist.
- Scanner-Ergebnisse erzeugen Vertrauensilllusion. Eine falsche Klassifikation ist schlimmer als kein Scan.
- Crawler erzeugen Last und Wartungsaufwand.
- Kein Bedarf an Cloud-Diensten oder externen Vendor-Datenbanken.

**Folgen:** Der Betreiber muss seine Dienste selbst kennen oder den passiven Privacy Check und die Doku des verwendeten Tracking-Tools heranziehen. Akzeptierter Trade-off.

## ADR-2: Shortcodes statt iframe-Hijacking

**Entscheidung:** Externe Medien werden ueber dedizierte Shortcodes (`[lscc_youtube]`, `[lscc_vimeo]`, `[lscc_google_map]`) eingebunden. Das Plugin erkennt oder ersetzt keine bestehenden `<iframe>`-Tags automatisch.

**Kontext:** Viele Consent-Plugins scannen den DOM nach iframes von YouTube, Vimeo, Google Maps und ersetzen sie zur Laufzeit durch Platzhalter. Dieses Verhalten ist invasiv und schwer zu kontrollieren.

**Gruende:**

- Kein versehentliches Brechen bestehender Inhalte.
- Keine Race-Conditions zwischen Theme-/Plugin-Ausgaben und Consent-Layer.
- Keine MutationObserver, die staendig den DOM beobachten muessen.
- Vorhersehbares Verhalten: Wenn ein Editor einen Shortcode setzt, weiss er, was passiert.

**Folgen:** Bestehende iframes ausserhalb der Shortcodes bleiben unblockiert. Der Betreiber muss bewusst auf die Shortcodes umsteigen, wo Consent-Trennung erforderlich ist. Akzeptierter Trade-off.

## ADR-3: Clientseitiger Consent fuer v0.1.0

**Entscheidung:** Die Consent-Auswahl wird ausschliesslich clientseitig in `localStorage` und einem Cookie gespeichert. Es gibt keine serverseitige Consent-Datenbank.

**Kontext:** Manche Plugins speichern Consent-Logs serverseitig zur Nachweisfuehrung. Das ist nuetzlich, fuehrt aber zu DB-Tabellen, Migrations, Datenschutzfragen rund um den Speicher der Logs selbst und zur Komplexitaet bei Multi-Site / Caching.

**Gruende:**

- Caching-Plugins koennen den Footer ohne Sonderregeln ausliefern.
- Keine zusaetzliche Tabelle, keine Migrations.
- Kein Datenschutzpfad zweiter Ordnung (Speicher der Logs).
- Geringer Footprint, geringe Wartungslast.
- Consent wird versioniert (`version` 1) — bei Bedarf laesst sich ein Renewal triggern, indem die Versionszahl erhoeht wird.

**Folgen:** Es existiert kein zentrales Audit-Log. Falls spaeter ein Nachweis-/Logging-Feature benoetigt wird, ist das ein neues, optional aktivierbares Modul. Akzeptierter Trade-off fuer v0.1.x.

## ADR-4: Privacy Check ist passiv

**Entscheidung:** Der `Privacy Check` im Admin prueft genau eine URL (`home_url('/')`) via `wp_remote_get` mit Timeout 5 s und max. 500 KB Response gegen eine kurze statische Mustertabelle. Er aendert keine Inhalte und blockiert nichts automatisch.

**Kontext:** Ein einfacher Hinweis-Check hilft Betreibern, offensichtliche Probleme (z. B. Google Fonts im Theme, GA-Snippet ohne Consent-Gate) selbst zu erkennen.

**Gruende:**

- Ein Crawl waere ein eigenes Modul mit Hintergrund-Cron, Queueing, Robustheit, Permissions.
- Eine Pruefung der Startseite faengt die meisten typischen Funde ab, ohne Last zu erzeugen.
- Keine externen Services, keine Cloud-Datenbank.
- Hinweise sind klar als Empfehlungen formuliert; der Mensch entscheidet.

**Folgen:** Inhalte, die nur auf Unterseiten geladen werden, werden vom Privacy Check nicht erfasst. Akzeptierter Trade-off; eine Mehrseiten-Pruefung waere eine spaetere optionale Erweiterung.

## ADR-5: Keine externen Libraries

**Entscheidung:** Kein React, kein Vue, kein jQuery, kein Alpine, keine UI-Bibliothek, kein Color-Picker-Paket, kein npm, kein Composer, kein Build-Schritt, keine CDNs.

**Kontext:** Externe Libraries vereinfachen die Entwicklung, erzeugen aber Abhaengigkeiten, Build-Pipelines, Security-Updates, Supply-Chain-Risiken und Performance-Kosten.

**Gruende:**

- WordPress-Frontends sollen schnell, cachebar und stabil bleiben.
- Vanilla JS reicht fuer ein Banner mit klarer Logik.
- Hex-Farben lassen sich ueber ein Pattern-validiertes Text-Input pflegen — kein Color-Picker-Modul noetig.
- Kein Build heisst: kompilierte Plugin-Zips bestehen exakt aus dem, was im Repo liegt.
- WordPress-eigene i18n-Funktionen sind ausreichend; kein Tool-Chain-Aufbau.

**Folgen:** Die Entwickler-Ergonomie ist minimaler. Bestimmte Komfort-Features (z. B. Color-Picker im Admin) muessten manuell implementiert oder bewusst weggelassen werden. Akzeptiert.

## ADR-6: Script-Blocking nur fuer bewusst markierte Skripte

**Entscheidung:** Es werden ausschliesslich Skripte aktiviert, die `type="text/plain"` und `data-cookie-category` tragen. Beim Replace werden `on*`-Handler und unsichere Attribute nicht uebernommen.

**Kontext:** Ein automatisches Umschreiben bestehender `<script>`-Tags waere ein Auto-Rewrite und damit ADR-2-aequivalent invasiv.

**Gruende:**

- Vorhersehbares Verhalten.
- Keine Brechung bestehender Theme-/Plugin-Skripte.
- Klare, dokumentierbare Markup-Konvention fuer Redakteure und Entwickler.

**Folgen:** Drittanbieter-Snippets muessen einmalig auf die Markup-Konvention umgestellt werden. Das ist dokumentiert.

## ADR-7: Default "nur notwendige"

**Entscheidung:** Beim ersten Aufruf ohne gespeicherten Consent sind nur notwendige Cookies aktiv. "Nur notwendige" ist gleichwertig prominent zu "Alle akzeptieren" platziert.

**Gruende:**

- Aufsichtsbehoerden in DE / EU / CH lehnen vorausgewaehlte optionale Kategorien und versteckte Ablehnungs-Buttons ab.
- Eine klare gleichwertige Wahlmoeglichkeit reduziert Designdiskussionen pro Site.

## ADR-8: Cookie + localStorage statt nur einem

**Entscheidung:** Consent wird sowohl in `localStorage` als auch in einem Cookie (`lscc_consent`, 180 Tage, `SameSite=Lax`, `Secure` bei HTTPS) gespeichert.

**Gruende:**

- `localStorage` ist schnell auslesbar, aber in einigen Browser-Modi (z. B. Private Mode, Hardened Storage) blockiert.
- Cookies sind zuverlaessiger persistierbar, koennen aber durch Browser-Cleaner haeufiger entfernt werden.
- Die Kombination ist robust gegen beide Faelle. Bei Konflikt gewinnt `localStorage` (clientseitig naeher).

## ADR-9: Defensive WPML- und Polylang-Integration

**Entscheidung:** Texte werden via `do_action( 'wpml_register_single_string', ... )` und `pll_register_string()` registriert. Der Translator-Pfad ist via `apply_filters( 'wpml_translate_single_string', ... )` und `pll__()` (sofern `function_exists`).

**Gruende:**

- Funktioniert ohne WPML / Polylang ohne Fehler.
- Erzeugt keinen harten Linkage in den Code, der das Plugin von WPML abhaengig machen wuerde.
- Editierbare Texte aus dem Admin sind sofort uebersetzbar, sobald eine der Integrationen installiert ist.

## ADR-10: Hex-Farbpflege im Admin ohne JS-Picker

**Entscheidung:** Farben werden im Admin ueber Text-Inputs mit `pattern="^#([A-Fa-f0-9]{3}|[A-Fa-f0-9]{6})$"` gepflegt und serverseitig via `sanitize_hex_color` validiert.

**Gruende:**

- Kein Color-Picker-Asset, keine Library-Abhaengigkeit.
- WordPress-eigene Sanitization deckt den Wertebereich ab.
- Bei Bedarf laesst sich spaeter ein optionaler nativer Color-Picker andocken, ohne die bestehende Validation zu ersetzen.

## ADR-11: Neutraler Consent-Ton und Locale-Fallback

**Entscheidung:** Der Default-Banner-Text ist neutral formuliert (kein „Ihre Zustimmung" / „deine Zustimmung") und wird je nach Site-Locale dynamisch aus einer Tabelle aufgelöst. Die Locale-Lookup-Logik nutzt einen 2- bis 3-Buchstaben-Sprachpräfix und akzeptiert Varianten wie `de_CH`, `de-CH`, `de_DE`, `de_AT`, `en_GB`, `pt_BR`.

**Kontext:** Der bisherige deutsche Default war auf Sie formuliert („nach Ihrer Zustimmung geladen") und brach für Du-Sites und englischsprachige Besucher. Zugleich liefern Setups mit WPML, Polylang oder gemischten Locales häufig generische Codes wie `de` oder Varianten wie `de_AT` / `de-CH`, für die kein eigener `.mo`-Match existiert.

**Gründe:**

- Neutraler Wortlaut passt sowohl für Du- als auch Sie-Seiten und muss vom Admin in der Regel nicht angepasst werden.
- Sprachpräfix-Fallback macht die Logik robust gegen Locale-Varianten; keine eigene `.mo` pro Variante nötig.
- Englisch als finaler Fallback ist international verständlich.
- Schweizer Deutsch wird über den Sprachpräfix `de` automatisch mit-bedient; das ß bleibt explizit ausgespart, Umlaute werden voll genutzt.

**Folgen:** Die Default-Texte für die sechs Hauptsprachen liegen direkt als UTF-8-Strings im PHP-Code (`get_neutral_banner_text_table()`). Sie laufen nicht mehr durch `__()` und erscheinen nicht im POT-Template. Admins können den Banner-Text weiterhin über die Einstellungen frei ändern; WPML- und Polylang-Übersetzung des Admin-Wertes bleibt unverändert.

## ADR-12: Konfigurierbares Overlay und rechtliche Link-Erkennung ohne Footer-Scraping

**Entscheidung:** Das Banner kann optional ein Overlay mit Blur anzeigen. Rechtliche Links (Datenschutz, Impressum) werden im Banner angezeigt; ihre URLs werden im Admin per leichtgewichtigem Slug-/Titel-Lookup erkannt und als Transient gecached. Das Frontend führt selbst keine Erkennung und keine DOM-Scans aus, sondern liest ausschliesslich den Cache. Die Position des Widerrufsbuttons ist über vier feste Positionen plus Offsets konfigurierbar.

**Kontext:** Cookie-Banner-Plugins haben oft entweder gar kein Overlay (zu unauffällig) oder ein modales Overlay mit Body-Scroll-Lock (zerstört UX und Core Web Vitals). Ähnlich problematisch ist Auto-Erkennung von rechtlichen Links via Footer-DOM-Crawl im Frontend — das macht jeden Seitenaufruf teurer und kann Themes brechen.

**Gründe:**

- Overlay als `position: fixed` mit `pointer-events: none` blockiert weder Klicks noch Scrolling.
- Das Overlay-Element wird nur in den DOM geschrieben, wenn der Admin es aktiviert; initial ist es `hidden` (kein `backdrop-filter`-Rendering-Cost wenn ungenutzt).
- Reopen-Button: Position über vier feste Werte plus CSS-Variablen für Offset — kein JS-Reposition-Loop, keine Layout-Jumps.
- Legal-Link-Detection nutzt im Admin maximal acht `get_page_by_path()`-Lookups und sechs `WP_Query`-Lookups auf den Post-Title; cacht das Ergebnis im Transient mit `DAY_IN_SECONDS` TTL. Frontend liest nur den Transient.
- Manueller Override (`privacy_url_override`, `imprint_url_override`) hat Vorrang über die Auto-Erkennung — Editoren behalten die Kontrolle.

**Folgen:** Bei deaktiviertem Overlay fällt im Frontend kein zusätzliches DOM-Element an. Bei aktiviertem Overlay ist die einzige zusätzliche Render-Last das Blur — konservativ voreingestellt auf 4 px. Die Link-Auto-Erkennung hat einen Cold-Start-Cost im Admin (≤ 14 DB-Queries) und ist danach 24 Stunden lang ein einziger Transient-Read pro Seitenaufruf. Bei aktiviertem Persistent-Object-Cache (Redis/Memcached) ist auch dieser Read praktisch kostenlos. Editoren können den Cache jederzeit zurücksetzen, indem sie den manuellen Override entfernen und die Detection neu triggern.

## ADR-13: Separate Consent-Schema-Version (`LSCC_CONSENT_VERSION`)

**Entscheidung:** Die Schema-Version des clientseitig gespeicherten Consents wird in einer eigenen Konstante `LSCC_CONSENT_VERSION` gehalten und ist von der Plugin-Version (`LSCC_VERSION`) entkoppelt. Sie wird nur dann erhöht, wenn die Consent-Struktur sich semantisch ändert (neue Pflichtfelder, geänderte Bedeutung, neue Kategorien, etc.) — nicht bei jedem Patch. Ein Versions-Mismatch invalidiert bestehende Consents im Browser und führt zum erneuten Erscheinen des Banners. Zusätzlich wird die Gültigkeit über ein gespeichertes `expiresAt` und ein adminseitig konfigurierbares `consent_lifetime_days` (1 – 365 Tage, Default 180) zeitlich begrenzt.

**Kontext:** In v0.1.0 – v0.1.4 war `consentVersion` hartkodiert als `'1'` im JS-Localization-Block. Da diese Version mit jedem Plugin-Update unverändert blieb, akzeptierten neuere Plugin-Builds bestehende Browser-Consents älterer Builds weiterhin als gültig. Beim Wechsel auf v0.1.4 mit erweiterten Optionen (Overlay, Blur, Legal-Links) blieb das Banner im Browser des Testers daher unsichtbar — der „alte" v1-Consent galt unverändert. Das Problem wurde auch durch Plugin-Deinstallation und -Neuinstallation nicht behoben, weil der Browser-Storage clientseitig liegt.

**Gründe:**

- Plugin-Version und Consent-Schema-Version sollen unabhängig sein, damit kosmetische Patches keine sinnlosen Re-Consents auslösen und strukturelle Änderungen zuverlässig zu einem Re-Consent führen.
- `expiresAt` im gespeicherten Consent ist explizit (statt nur Cookie-Max-Age) und überlebt auch eine `localStorage`-Persistenz, in der Cookies bereits abgelaufen wären.
- Admin-konfigurierbare Lifetime (`consent_lifetime_days`) macht Verkürzungen sofort wirksam — auch retroaktiv für bestehende Consents über den `createdAt + lifetimeDays`-Check.

**Folgen:** Bei jedem strukturellen Schema-Change muss `LSCC_CONSENT_VERSION` manuell hochgezählt werden. Bei v0.1.5 wurde sie von `1` auf `2` erhöht, weil das Schema um `expiresAt` erweitert wurde und alte v1-Consents nicht verlässlich migrierbar sind. Der Reopen-Button erscheint nur dann, wenn `hasStoredConsent()` einen *gültigen* Consent zurückgibt — bei ungültigem oder fehlendem Consent zeigt sich das Banner und der Reopen-Button bleibt versteckt.

## ADR-14: Lokale Thumbnails für Service-Komponenten

**Entscheidung:** Die Service-Komponenten können vor Consent optional ein Vorschaubild zeigen. Als Bildquelle wird **ausschliesslich** eine numerische WordPress-Mediathek-ID über das Shortcode-Attribut `thumbnail_id` akzeptiert (zuerst umgesetzt für `[lscc_youtube]`). Das Bild wird serverseitig über `wp_get_attachment_image()` gerendert. Es gibt **keine** freie Bild-URL (`thumbnail="..."`), **keine** automatische URL-Erkennung, **keine** Ermittlung des Thumbnails aus der Video-ID und **keinen** Zugriff auf `img.youtube.com`, `ytimg.com`, Google oder andere externe Bildquellen.

**Kontext:** Der bisherige Platzhalter ist technisch korrekt, aber visuell schlicht. Ein Vorschaubild plus Play-Button hebt die wahrgenommene Qualität deutlich, besonders mobil. Die offensichtliche „Bequemlichkeitslösung" wäre, das offizielle YouTube-Thumbnail automatisch aus der Video-ID zu laden (`https://img.youtube.com/vi/ID/...`). Genau das ist aber ein Request an Google **vor** jeder Zustimmung und widerspricht der Kernphilosophie (`MASTER_HANDBUCH.md`: keine externen Requests, kein Consent-Bypass, kein Auto-Fetch).

**Gründe:**

- **Datenschutz vor Komfort.** Nur eine lokale Attachment-ID kann garantieren, dass vor Consent kein Drittanbieter-Request entsteht. Eine freie URL könnte (versehentlich) auf einen externen Host zeigen und die Garantie per Konstruktion brechen; sie wird daher bewusst nicht unterstützt.
- `wp_get_attachment_image()` liefert Dimensionen, `srcset` und alt-Text aus dem WordPress-Kern — responsive, barrierearm, CLS-sicher (Platz ist über `aspect-ratio: 16/9` ohnehin reserviert) und ohne externe Library.
- Das Feature ist rein serverseitig. Der Consent-Flow und das Frontend-JS (`createMediaIframe`, `syncMediaComponents`, `acceptExternalMedia`) bleiben unverändert; der Play-Button trägt lediglich dasselbe `data-lscc-accept-media`-Attribut wie der bestehende Accept-Button und wird vom vorhandenen `bindMediaComponents()` automatisch gebunden.
- Robuster Fallback: ungültige IDs oder Nicht-Bild-Attachments fallen still auf den bisherigen Platzhalter zurück — kein Fehler, keine kaputte Darstellung.

**Folgen:** Editoren müssen das Vorschaubild bewusst in die Mediathek laden und die ID setzen (kein Copy-Paste einer fremden URL). Das ist der akzeptierte Trade-off für die Datenschutz-Garantie. WPML-/Polylang-Media-Übersetzung greift über die Attachment-ID. Die Mechanik (gleicher Helper `get_local_thumbnail_html()`, gleiches Attribut, gleiche CSS-Klassen) wurde in v0.1.7 auf Vimeo ausgeweitet; Google Maps bleibt vorerst bewusst ausgenommen.

## ADR-15: Test-ZIPs liegen im Überordner des Repositories

**Entscheidung:** Installierbare Test-ZIPs werden ausschliesslich im **Parent-Verzeichnis des Git-Repositories** abgelegt (`G:\Cookie Banner Plugin\`), nicht im Repository-Ordner selbst (`...\light-swiss-cookie-consent\`). Der Ablageort ist fest definiert und wird vom Agent nicht gesucht, geraten oder interpretiert.

**Kontext:** Das Repository enthält ausschliesslich den installierbaren Plugin-Quellstand. ZIP-Build-Artefakte sind keine Repo-Inhalte (per `.gitignore` `*.zip` ohnehin nicht versioniert). Die etablierte Projektpraxis legt alle bisherigen Builds (`v0.1.0` … `v0.1.7-test`) bereits im Überordner ab. Ein versehentliches Ablegen im Repo-Ordner durch den Agent würde von dieser Praxis abweichen.

**Gründe:**

- Saubere Trennung zwischen Repository (Quellcode) und Build-Artefakten (ZIPs).
- Die ZIPs liegen gesammelt und versioniert nebeneinander im Parent — leicht auffindbar und vergleichbar.
- Eindeutiger, nicht zu interpretierender Zielpfad verhindert Streuung über mehrere Orte.

**Folgen:** Beim ZIP-Build (`git archive ... -o <Parent>\light-swiss-cookie-consent-v<VERSION>-test.zip HEAD`) ist der Zielpfad immer das Parent-Verzeichnis. Eine Änderung des Ablageorts erfordert eine ausdrückliche Anweisung des Auftraggebers. Bestehende Projektpraxis hat Vorrang vor Annahmen des Agents. Verbindliche Referenz: `MASTER_HANDBUCH.md`, Sektion „Release-Artefakte / Ablageort für Test-ZIPs".

## ADR-16: Avada-Massenkompatibilität via Render-Layer-Interception (Richtungsentscheidung, Umsetzung freigabepflichtig)

**Status:** Richtungsentscheidung dokumentiert; Implementierung steht unter ausdrücklichem Freigabevorbehalt (technischer Spike + Scope-Freigabe erforderlich).

**Entscheidung:** Für den geplanten Einsatz auf ≈40 bestehenden Avada-Websites ist der bevorzugte Weg, bestehende Avada-Video-Elemente über **serverseitige Render-Layer-Interception** consent-zu-gaten — als **opt-in Modul** über WordPress-Filter (`pre_do_shortcode_tag` für `fusion_youtube`/`fusion_vimeo`, `embed_oembed_html` für oEmbeds), das statt des Avada-iframes das bestehende LSCC-Platzhalter-Markup (Kategorie `external_media`) ausgibt. **Serverseitige Content-Migration** (`post_content`-Rewrite) wird verworfen.

**Kontext:** Shortcode-only (ADR-2/ADR-6) deckt Neuinhalte ab, aber nicht den Bestand von potenziell tausenden bereits gebauten Avada-Seiten. Eine manuelle Umstellung ist nicht zumutbar. Avada speichert Videos als Fusion-Shortcodes im `post_content` und rendert sie serverseitig — das bietet einen sauberen Interception-Punkt vor der iframe-Erzeugung.

**Gründe:**

- Skaliert automatisch über alle Seiten/Sites ohne manuelles Editieren; `post_content` bleibt unangetastet; vollständig reversibel (Modul deaktivieren).
- No-Go-konform: kein MutationObserver, kein DOM-Hijacking fertiger iframes, kein Frontend-Scanner, kein Crawler, kein `<script>`-Rewrite. Interception der eigenen Render-Pipeline ≠ DOM-Manipulation.
- Datenschutz: kein Drittanbieter-Request vor Consent (nur Platzhalter), gleiche Mechanik wie die bestehenden Service-Komponenten.
- Content-Migration verworfen wegen Fusion-Builder-Desync-Risiko, Destruktivität und schlechter Reversibilität über 40 Sites.

**Folgen / offene Punkte:** Abdeckungslücken (Hintergrundvideos, `fusion_code`-Roh-Embeds, handgepastete iframes) werden nicht automatisch erfasst und nur über den passiven Privacy-Check sichtbar gemacht. Vor Umsetzung: Spike an realer Avada-Seite (exakte, versionsabhängige Shortcode-Atts; Hintergrundvideo-Pfad; Konflikt mit Avadas eigener Privacy-/Embed-Funktion — nur EINE Consent-Schicht). Erst danach formelle Freigabe und Implementierung. Verbindliche Referenz: `MASTER_HANDBUCH.md`, Sektion „Avada-Massenkompatibilität (Strategie)".

## ADR-17: Avada-`fusion_youtube` Consent-Gating via `pre_do_shortcode_tag` (umgesetzt in v0.1.9)

**Status:** Umgesetzt (v0.1.9). Konkretisiert und aktiviert die in ADR-16 beschlossene Richtung für den ersten Dienst (YouTube). Freigabe durch den Auftraggeber erteilt nach Spike (v0.1.8) und realem Test (Avada/Daniela-Baumann).

**Entscheidung:** Avadas `fusion_youtube`-Shortcode wird im Frontend über den Filter `pre_do_shortcode_tag` abgefangen und durch das bestehende LSCC-Platzhalter-Markup ersetzt. Das gilt **gate über die Kategorie `external_media`** — identisch zu `[lscc_youtube]`/`[lscc_vimeo]` —, damit dieselbe Consent-Schaltfläche alle YouTube-Einbettungen unabhängig von der Herkunft steuert. Das Feature ist **opt-in** über die Admin-Option `avada_youtube_block` (Default `true`) und betrifft **nur YouTube**.

**Kontext:** Test auf einer echten Avada-Seite zeigte: Consent wurde korrekt gespeichert (`external_media`/`marketing` = false), aber Avada-YouTube-Elemente luden trotzdem `iframe_api`, `www-widgetapi.js` und YouTube-Cookies, weil `fusion_youtube` sein iframe ungated rendert. Der Inventar-Scan (v0.1.8) bestätigte 100 % automatische Erkennbarkeit der `fusion_youtube`-Elemente.

**Begründung der Kategorie-Wahl (`external_media` statt `marketing`):** Die bestehenden Video-Komponenten nutzen `external_media`. Würde Avada-YouTube an `marketing` hängen, steuerten herkunftsgleiche Videos je nach Quelle unterschiedliche Schalter — inkonsistent und für Betreiber/Besucher verwirrend. `external_media` hält das Verhalten einheitlich. (Auftraggeber-Entscheid.)

**Begründung des Mechanismus:** `pre_do_shortcode_tag` greift vor der iframe-Erzeugung → kein Drittanbieter-Request vor Consent, kein DOM-Hijacking, kein MutationObserver, kein Scanner, kein `<script>`-Rewrite, keine `post_content`-Migration. Wiederverwendung von `Service_Components::render_youtube()` vermeidet einen zweiten Platzhalter-/Consent-Pfad. Greift nur im Frontend; das Builder-Backend bleibt unberührt. Bei nicht parsebarer Video-ID wird die Original-Avada-Ausgabe durchgelassen (kein Layout-Bruch).

**Folgen / offene Punkte:** Das LSCC-Platzhalter-Layout (16:9) kann von der ursprünglichen Avada-Größe/-Ausrichtung leicht abweichen — visuell unkritisch, real zu prüfen. Vimeo (`fusion_vimeo`), Maps (`fusion_map`, zusätzlich Script-Gating nötig), Background-Videos, `fusion_code` und rohe iframes sind bewusst noch nicht abgedeckt und Kandidaten für Folgeversionen. Ein möglicher Konflikt mit Avadas eigener Privacy-/Embed-Funktion ist beim Einsatz zu prüfen (nur EINE Consent-Schicht aktiv).

## ADR-18: Nativer LSCC-YouTube-Block für neue Websites; optionales Remote-Thumbnail (schränkt ADR-14 ein)

**Status:** Umgesetzt (v0.2.0).

**Entscheidung:** `[lscc_youtube]` ist der empfohlene native Weg für neue Websites (statt Avada `fusion_youtube`). Erweiterungen in v0.2.0: `id` akzeptiert auch YouTube-URLs, neues `title`-Attribut, Play-Button immer sichtbar (auch ohne Thumbnail), Autostart nach Play-Klick. Zusätzlich gibt es eine **opt-in Admin-Option `youtube_remote_thumbnails` (Default AUS)**, die — und nur dann — ein Vorschaubild von `i.ytimg.com` aus der Video-ID vor Consent lädt.

**Kontext / Verhältnis zu ADR-14:** ADR-14 verbot externe Bildquellen und das Ableiten eines Thumbnails aus der Video-ID ausdrücklich („Datenschutz vor Komfort"). Der Auftraggeber verlangt für v0.2.0 explizit ein optionales YouTube-Vorschaubild und akzeptiert die Abwägung. ADR-14 gilt weiterhin als **Default** (lokales `thumbnail_id` bzw. reiner Platzhalter); ADR-18 fügt lediglich einen **bewusst aktivierbaren** Override hinzu.

**Begründung:**

- Default bleibt maximal datenschutzfreundlich (Option AUS → keine externe Bildanfrage). Lokales `thumbnail_id` hat immer Vorrang.
- Auch bei aktiviertem Remote-Thumbnail entsteht **vor Consent** kein iframe, kein `iframe_api`, kein `www-widgetapi.js` und keine youtube.com-Cookies. Es wird ausschliesslich ein statisches Bild von `i.ytimg.com` geladen.
- URL-Akzeptanz und `title` senken die Einstiegshürde für Redakteure; der zentrale Helper `extract_youtube_id()` wird auch von der Avada-Interception (ADR-17) genutzt (keine Code-Dublette).
- Autostart nach Play-Klick ist eine erwartbare UX und nutzt eine minimale, gekapselte `banner.js`-Ergänzung (`autoplay=1` nur für YouTube/Vimeo, nur wenn der Play-Button die Aktivierung auslöste).

**Folgen:** Betreiber, die `youtube_remote_thumbnails` aktivieren, müssen wissen, dass `i.ytimg.com` vor Consent die Besucher-IP an Google überträgt — je nach Rechtsraum (CH/EU/DE) ggf. selbst zustimmungspflichtig. Die Option ist daher bewusst per Default deaktiviert und im Admin klar beschriftet. Bestehende `[lscc_youtube]`-Nutzungen bleiben kompatibel.

## ADR-19: Zwei-Schichten-Mehrsprachigkeit — Locale-Default-Tabelle + kompilierte `.mo` (umgesetzt in v0.2.1)

**Status:** Umgesetzt (v0.2.1). Behebt den im Live-Test (v0.2.0) gefundenen Sprach-Mix (Befund 1 + 2).

**Entscheidung:** Die Banner-Mehrsprachigkeit wird über **zwei klar getrennte Schichten** gelöst, die beide der aktiven WPML-/Polylang-Sprache folgen:

1. **Editierbare Strings** (die sieben Admin-pflegbaren Texte: `banner_title`, `banner_text`, `accept_all_text`, `necessary_only_text`, `settings_text`, `save_settings_text`, `reopen_text`) erhalten ihre **Defaults aus einer Locale-Tabelle** `get_default_text_table()`, aufgelöst zur Render-Zeit über `determine_locale()` (Helper `get_neutral_text()`). Erweitert das bereits für `banner_text` etablierte Muster (ADR-11) auf alle sieben Strings.
2. **Fixe Textdomain-Strings** (Kategorie-Labels/-Beschreibungen, Rechtslinks, Service-Komponenten-Texte) werden über **kompilierte `.mo`-Dateien** übersetzt — die zuvor fehlten.

Die bestehende **WPML-/Polylang-String-Translation-Registrierung bleibt als Override** erhalten und hat Vorrang, sobald ein Admin einen Text anpasst oder eine Sprache jenseits der sechs Bundle-Sprachen pflegt.

**Kontext / Root Cause:** Im Plugin existierten zwei Übersetzungs-Mechanismen, die auseinanderliefen. Mechanismus B (Locale-Tabelle) bediente nur `banner_text` → folgte der Sprache und zeigte z. B. auf EN englisch. Mechanismus A (`__()`/`esc_html__()`) bediente alle übrigen Strings **und die Defaults der editierbaren Strings**, lieferte aber mangels kompilierter `.mo` immer den **deutschen Quelltext**. Ergebnis: englischer Einleitungstext neben deutschen Labels (Sprach-Mix). Die `.po` lagen nur als leere Skelette vor, `.mo` fehlten ganz.

**Begründung:**

- **Defaults via Locale-Tabelle** statt `__()` entkoppelt die editierbaren Strings von der `.mo`-Pflege und macht sie ab Werk (unsaved install) sprachrichtig — robust gegen beliebige WPML-Sprachen, die auf einen der Präfixe (`de`/`en`/`fr`/`it`/`tr`/`hu`) mappen; Fallback Englisch.
- **`.mo` für fixe Strings** ist der WordPress-Standardweg; WPML schaltet die Locale pro Frontend-Sprache und WordPress lädt das passende `.mo`. Damit folgen Kategorie-Labels etc. automatisch der Besuchersprache.
- **Scope-Entscheid Frontend vs. Admin:** Übersetzt werden in allen sechs Sprachen die **frontend-/besucherseitigen** Strings (das Banner, das der Besucher in seiner WPML-Sprache sieht — Gegenstand von Befund 1+2). **Admin-only-Strings** (Einstellungsseiten, Privacy Check, Avada-Inventar) bleiben deutsche Quelle: wp-admin rendert in der **Operator-Sprache**, nicht in der Besucher-WPML-Sprache. Das hält die Übersetzungsqualität dort hoch, wo sie sichtbar ist, und vermeidet riskante Teilübersetzungen langer technischer Admin-Texte.
- **POT-Audit:** Das `.pot` wird aus den realen Quelltext-Callsites generiert (158 msgids). Die vier editierbaren Strings ohne verbleibenden `__()`-Callsite (`Cookie-Einstellungen`, `Alle akzeptieren`, `Nur notwendige`, `Auswahl speichern`) entfallen dadurch korrekt aus dem Template.

**Folgen / offene Punkte:** Die `.mo`-Dateien sind kompilierte Artefakte im Repo (kein Build-System; erzeugt über ein einmaliges Generator-Skript ausserhalb des Repos, `.po` bleiben die lesbare Quelle). Eine **siebte** WPML-Sprache jenseits der sechs Bundle-Sprachen wird für die editierbaren Strings über WPML String Translation bedient (Override-Pfad) und für die fixen Strings über eine ergänzte `.po`/`.mo`. Das tatsächliche WPML-`switch_to_locale()`-Verhalten (lädt WP das `.mo` pro Frontend-Sprache nach) ist auf der Live-Seite gegenzuprüfen. Verbindliche Referenz: `MASTER_HANDBUCH.md`, Sektion „Sprachstrategie".

## ADR-20: YOTU (Yotuwp) YouTube-Galerie Consent-Gating via Script-Blockade + Thumbnail-Neutralisierung (umgesetzt in v0.2.2)

**Status:** Umgesetzt (v0.2.2). Behebt den im Live-Test gefundenen Befund 3 (oben klickbares YouTube trotz „Nur notwendige"). Freigabe nach Spike erteilt.

**Kontext / Root Cause:** Die „Podcast"-Galerie auf `plugins.svogellisi.ch` stammt vom Fremd-Plugin **Yotuwp – Easy YouTube Embed**, nicht von Avada. Spike-Evidenz (Roh-HTML + `frontend.min.js`): das Plugin-Script (`yotu-script` + Inline `-extra`/`-after`) injiziert beim Klick `https://www.youtube.com/iframe_api` und baut `YT.Player` — ausserhalb der LSCC-Consent-Schicht. Zusätzlich werden die Galerie-Thumbnails per `data-orig-src` von `i.ytimg.com` geladen; den Swap macht **Avadas Lazy-Load**, nicht Yotu. Die übrigen Videos sind `[lscc_youtube]` und korrekt gegated → der Mischzustand erzeugte die Inkonsistenz.

**Entscheidung:** Ein **opt-in Modul „YOTU Consent Gating"** (`includes/yotu-compat.php`, Option `yotu_consent_gating`, Default **AUS**) gated die Galerie über die **bestehenden** LSCC-Mechanismen — kein DOM-Hijacking, kein MutationObserver, kein Scanner:

- **Phase 1 (Scripts):** `yotu-script` und seine Inline-Teile `-extra`/`-after` werden über die offiziellen Filter `script_loader_tag` und `wp_inline_script_attributes` als `type="text/plain"` + `data-cookie-category="external_media"` markiert. Die vorhandene `banner.js::activateBlockedScripts()` reaktiviert sie erst nach Consent.
- **Phase 2 (Thumbnails + Hinweis):** Im Yotu-Shortcode-Output (`do_shortcode_tag`, nur wenn `yotu-video-thumb` enthalten) wird `data-orig-src` → `data-lscc-orig-src` umbenannt (Avada-Lazy-Load findet nichts zu laden) und ein Consent-Hinweis (`data-lscc-gated-notice`, `data-lscc-accept-media`) über der Galerie vorangestellt. `banner.js::restoreExternalMediaThumbnails()` stellt nach Consent `src`/`data-orig-src` wieder her und versteckt den Hinweis.

**Begründung:**

- **Wiederverwendung statt Sonderweg:** Phase 1 nutzt die dokumentierte `type="text/plain"`-Script-Blockade (ADR-6); Phase 2 nutzt das Consent-Event/`acceptExternalMedia` und denselben `data-lscc-accept-media`-Hook wie die Service-Komponenten. Reines serverseitiges Tag-/Output-Filtern über offizielle WP-Hooks — gleiche Familie wie Avada (ADR-17), No-Go-konform.
- **Abgrenzung zu ADR-17 (Avada):** Avada rendert ein iframe **serverseitig** → `pre_do_shortcode_tag`-Ersatz. Yotu lädt **clientseitig** per JS → Script-Gating ist der richtige Hebel. Daher ein eigenes Modul statt Erweiterung von avada-compat.
- **Default AUS** (anders als Avada AN): Yotu läuft nicht auf allen Sites; das Modul wird nur dort aktiviert, wo Yotu im Einsatz ist.
- **Reihenfolge-Korrektheit:** `-after` (`yotuwp.data.videos[...]`) hängt von `frontend.min.js` ab. Deshalb wurde `activateBlockedScripts()` auf **sequenzielle** Aktivierung umgestellt (externe Scripts `async=false`, nächster Knoten erst nach `load`) — eine generische, für alle gegateten Abhängigkeiten korrekte Verbesserung.
- **Datenschutz:** Vor Consent kein youtube.com / youtube-nocookie.com / `iframe_api` / `www-widgetapi` / `i.ytimg.com`. Nach Consent funktioniert Yotu normal.

**Folgen / offene Punkte:** Die Thumbnail-Neutralisierung greift bei **per Shortcode** gerenderten Galerien (`do_shortcode_tag`); reine **Block-/Widget**-Einbindungen sind eine bekannte Coverage-Grenze und separat zu prüfen. Das Inline-Script-Gating benötigt **WordPress ≥ 5.7** (`wp_inline_script_attributes`); auf älteren Cores bleibt das Haupt-Script trotzdem geblockt (kein Drittanbieter-Request), nur die harmlosen Inline-Teile liefen. Vollständig reversibel (Option AUS → alle Filter entfallen). Re-Test auf `plugins.svogellisi.ch` ausstehend (siehe RELEASE_CHECKLIST). Verbindliche Referenz: `MASTER_HANDBUCH.md`.

## ADR-21: Gespeicherter Consent ist die alleinige Quelle der Wahrheit für die Checkbox-Anzeige (umgesetzt in v0.2.3)

**Status:** Umgesetzt (v0.2.3). Behebt Bug 1 (Consent-UI lief auseinander).

**Entscheidung:** Die Anzeige der Consent-Checkboxen wird **ausschliesslich** aus dem gespeicherten Consent abgeleitet und an drei Punkten synchronisiert: (1) beim Laden in `initBanner()` via `updateInputs(getStoredConsent())`, (2) bei jedem Öffnen des Banners (`setBannerVisible(..., visible=true)`, bestehend), (3) nach jedem Speichern in `saveAndClose()`. Zusätzlich tragen die Checkboxen `autocomplete="off"`.

**Kontext / Root Cause:** Bislang lief `updateInputs` nur beim Öffnen des Banners. Bei vorhandenem Consent ist das Banner beim Laden versteckt → keine Sync. Ohne `autocomplete="off"` stellt der Browser (v. a. Firefox) den Checkbox-Zustand von vor dem Reload wieder her. Folge: korrekt gespeicherter Consent (Videos blockiert), aber falsch angezeigte Häkchen. Die Top-Buttons („Alle akzeptieren" / „Nur notwendige") schrieben den Consent zudem ohne Sync der sichtbaren Inputs.

**Begründung:**

- **Single Source of Truth:** Der persistierte Consent (`localStorage`/Cookie) ist die Wahrheit; das DOM-Formular ist nur eine Ansicht davon. Sync beim Laden + nach jedem Write schliesst jede Drift.
- **`autocomplete="off"`** verhindert die Browser-Formular-Wiederherstellung, die sonst die programmatische Sync überschreiben könnte.
- Minimal-invasiv: keine Schema-Änderung (`LSCC_CONSENT_VERSION` bleibt `2`), keine Änderung an der Persistenz, an `activateBlockedScripts` oder an den Service-/YOTU-Modulen.

**Folgen:** UI und gespeicherter Consent können nicht mehr auseinanderlaufen — weder über Reloads (Browser-Restore) noch innerhalb einer Sitzung (Top-Buttons). Re-Test in Firefox UND Chrome empfohlen (siehe RELEASE_CHECKLIST).

## ADR-22: Aktiver Consent-Zustand an den Schnellbuttons (umgesetzt in v0.2.4)

**Status:** Umgesetzt (v0.2.4). Schliesst den als UX-Thema dokumentierten Punkt ab; reine Darstellung.

**Kontext / Root Cause (bewiesen):** Speicher-, Sync- und Checkbox-Ebene sind korrekt (ADR-21). Die Schnellbuttons „Alle akzeptieren" / „Nur notwendige" trugen jedoch **statische** Präsentationsklassen (`--primary` rot / `--secondary` grau) aus dem Server-Markup; ihr Aktiv-Zustand wurde **nie** aus dem gespeicherten Consent abgeleitet (kein Codepfad in `banner.js` berührte die Button-Optik consent-abhängig). Die permanente rote Prominenz von „Alle akzeptieren" wurde als aktiver Zustand fehlinterpretiert.

**Entscheidung:** Eine neue, **rein darstellende** Funktion `updateQuickButtons()` leitet den aktiven Zustand der beiden Schnellbuttons aus `getStoredConsent()` ab und setzt `is-active`/`is-inactive` + `aria-pressed`. Drei Zustände: **neutral** (kein gespeicherter Consent → gleichwertige Prominenz vor der ersten Wahl), **aktiv** (Preset entspricht exakt allOn bzw. allOff), **inaktiv** (anderer/gemischter Zustand). Aufruf parallel zu `updateInputs()` beim Laden, Öffnen und nach jedem Speichern.

**Begründung:**

- **Single Source of Truth:** Auch die Button-Anzeige wird aus dem gespeicherten Consent rekonstruiert — konsistent mit ADR-21. Kein Schreibzugriff auf Consent/Storage/`writeConsent`.
- **Kein Dark Pattern:** Vor der ersten Wahl bleiben beide Buttons neutral und gleichwertig prominent (DE/EU/CH-konform); die Hervorhebung erscheint erst **nach** einer Entscheidung als Status.
- **Barrierearm:** `aria-pressed` kommuniziert den Zustand an Screenreader; `is-active` (Ring + „✓") und `is-inactive` (`opacity`) liefern die visuelle Unterscheidung.
- **Minimal-invasiv:** keine Schema-/Persistenz-Änderung (`LSCC_CONSENT_VERSION` bleibt `2`), keine neuen Features, kein Eingriff in Service-/YOTU-/Script-Mechanik.

**Folgen:** Der aktuelle Consent ist beim Öffnen sofort an den Schnellbuttons erkennbar. Gemischte (individuelle) Auswahl zeigt beide Buttons inaktiv; die genaue Auswahl bleibt über die Checkboxen sichtbar.

## ADR-23: Consent-Code-Manager — zentrale, gegatete Verwaltung von Tracking-Snippets (umgesetzt in v0.3.0)

**Status:** Umgesetzt (v0.3.0). Phase 1 der Produktiv-Roadmap (≈40 Avada-Sites). Freigabe erteilt.

**Entscheidung:** Tracking-/Marketing-Snippets (GA4, GTM, Meta Pixel, Hotjar, weitere) werden zentral in LSCC verwaltet (`includes/consent-codes.php`, Option `lscc_consent_codes`). Der Betreiber fügt komplette Vendor-Snippets ein („paste-as-is"), wählt **Kategorie** und **Position** (Head/Body-Anfang/Footer). Beim Rendern werden alle `<script>`-Tags in die bestehende LSCC-Script-Blockade umgeschrieben (`type="text/plain"` + `data-cookie-category`) und `<noscript>`-Teile **entfernt**. Aktivierung erst nach Consent über die vorhandene `activateBlockedScripts()`-Mechanik — **keine** neue Frontend-Logik. Konservativ blockend (kein Google Consent Mode v2).

**Begründung:**

- **Skalierung über 40 Sites:** Statt Snippets in Theme-/Avada-Dateien zu pflegen, eine zentrale, exportierbare Konfiguration. **Versioniertes Export/Import-Envelope** (`type:'lscc-config'`, `data.consent_codes`), bewusst erweiterbar auf die **gesamte** LSCC-Konfiguration (nicht nur Codes) für späteren Rollout.
- **Wiederverwendung statt Sonderweg:** Reuse der dokumentierten Script-Blockade (ADR-6) und der sequenziellen Aktivierung (v0.2.2); kein neues Frontend-JS. Tag-Transform verallgemeinert `yotu-compat::convert_tag_to_blocked`.
- **Cache-sicher:** serverseitig immer als `text/plain` ausgegeben, Consent clientseitig → identisches HTML mit/ohne Consent (Full-Page-Cache unkritisch).
- **Scannerfähiges Datenmodell** (`vendor/source/category/location`): `detect_vendor()` setzt den Vendor automatisch; der Phase-2-Scanner kann ungegatete Snippets erkennen und „→ in den Consent-Code-Manager verschieben" empfehlen.
- **Sicherheit:** Roh-`code` nur mit `unfiltered_html` (sonst verworfen + Notice), `manage_options` + Nonce, Enum-validierte Attribute. Entspricht dem WP-Muster für „Additional CSS"/Custom-HTML; Multisite: nur Super-Admins.

**Folgen / offene Punkte:** `<noscript>`-Strip bedeutet, dass No-JS-Besucher kein GTM-noscript erhalten (bewusst). Bei der Migration muss der Snippet aus dem alten Ort (z. B. Avada Global Options) **entfernt** werden (sonst Doppel-Laden). **Cache-/Optimierungs-Plugins** (Delay/Combine/Minify JS) können `type="text/plain"`-Inline-Scripts umschreiben/zusammenführen → vor dem 40-Site-Rollout auf dem realen Stack testen und LSCC-gegatete Scripts von der Optimierung ausschliessen. Kein Consent-Nachweis-Log (ADR-3). Drittland-Transfer nach Consent ist über Banner-Text/Datenschutzerklärung abzudecken. Google Consent Mode v2 bewusst nicht umgesetzt.

## ADR-24: Scanner-Ausbau „Drittanbieter-Oberfläche" mit Gating-Status (umgesetzt in v0.3.1)

**Status:** Umgesetzt (v0.3.1). Phase 2 der Produktiv-Roadmap. Freigabe erteilt.

**Entscheidung:** Die Startseiten-Prüfung (`privacy-check.php`) wird um eine Sektion „Drittanbieter-Oberfläche" erweitert, die pro Dienst nicht nur **ob** gefunden, sondern den **Gating-Status auf der gerenderten Seite** ausweist. Erfasst: GA4, GTM, Meta Pixel, Hotjar, reCAPTCHA, Calendly, YouTube, Vimeo, Google Maps, externe Google Fonts. **5-Status-Modell:** Nicht gefunden / Verwaltet / Teilweise verwaltet / Ungegatet / Nicht prüfbar. Zusätzlich eine Cross-Reference-Spalte „Im Consent-Code-Manager registriert" und eine **eigene Test-URL** (gleicher Host). Reine Lese-/Hinweisfunktion — keine Gating-Umsetzung für Maps/Vimeo.

**Begründung:**

- **Richtiger Aussichtspunkt:** Der bestehende `wp_remote_get` auf eine Seite sieht das gerenderte `<head>` → Scripts/Embeds/Fonts sind sichtbar. Ein Fetch, beide Sektionen.
- **Gating-Klassifizierung On-Page:** `<script>` mit `type="text/plain"`+`data-cookie-category` = verwaltet; rohes `<script>`/`<iframe>` = ungegatet; `data-lscc-service`-Platzhalter = verwaltetes Embed. „Verwaltet/ungegatet" ist damit am Live-Zustand belegt, nicht nur an der Konfiguration.
- **„Nicht prüfbar"** macht die Server-Sicht-Grenze ehrlich sichtbar (GTM-gefeuerte Tags, klick-/JS-geladene Widgets wie Calendly) statt falsche Entwarnung zu geben.
- **DRY:** Vendor-Muster zentral in `Light_Swiss_Cookie_Consent_Codes::match_vendor()` — eine Quelle für Manager-Badge und Scanner.
- **SSRF-Schutz:** eigene Test-URL nur für den **eigenen Host** (Fremd-Hosts → Fallback Startseite + Notice).
- **Google Fonts** sind nicht consent-gate-bar → eigener Status + klare Empfehlung „lokal hosten; Consent ersetzt kein Local Hosting".

**Folgen / offene Punkte:** Server-Sicht ohne JS → von GTM gefeuerte Tags, klick-/JS-geladene Widgets und Unterseiten werden nicht erfasst (ADR-4-Linie). Cache-/Minify-Plugins können Script-Tags verändern → Heuristik, bewusst konservativ. „Verwaltet" = auf der Seite gegated, nicht „korrekt kategorisiert" (bleibt Betreiber-Verantwortung). Maps/Vimeo-Gating sind Folgephasen.

## ADR-25: Avada-Google-Maps Consent-Gating via Embed-Umlenkung (umgesetzt in v0.3.2)

**Status:** Umgesetzt (v0.3.2). Phase 3A, Variante **3A-i**. Freigabe erteilt (kein weiterer Spike verlangt).

**Entscheidung:** Avadas `fusion_map` (JS-API-basiert) wird auf die **bestehende** LSCC-Architektur umgelenkt: `pre_do_shortcode_tag` ersetzt `fusion_map` durch den vorhandenen LSCC-Platzhalter, dessen `data-lscc-src` eine **keyless Google-Maps-Embed-URL** (`maps.google.com/maps?q=<adresse>&output=embed`) ist; das iframe wird von `banner.js::createMediaIframe()` erst nach `external_media`-Consent gebaut. Zusätzlich wird die **Google-Maps-JS-API** `maps.googleapis.com/maps/api/js` über `script_loader_tag` **SRC-basiert** (handle-agnostisch) als `type="text/plain"` blockiert. Opt-in Modul `avada_maps_block`, Default **AUS**, reversibel. `[lscc_google_map]` erhält ein `address`-Attribut (gleiche Embed-Mechanik).

**Begründung:**

- **Reine Wiederverwendung:** Render-Interception (ADR-17-Muster) + Script-Gating (ADR-20-Muster) + bestehender Platzhalter/`createMediaIframe`/Script-Blockade. **Keine** neue Consent-Logik, **kein** DOM-Hijack, **kein** MutationObserver, **kein** Avada-Reinit, **kein** JS-Lifecycle-Management.
- **Handle-agnostisches SRC-Gating** ist robust über Avada-Versionen/Drittplugins und macht den Spike-Punkt „exakter Script-Handle" überflüssig.
- **Kein Reinit nötig:** Der LSCC-Platzhalter trägt **keine** `.fusion-google-map`-Klasse → Avadas Karten-Init findet keine Container und no-op't; die gegatete JS-API lädt vor Consent nicht.
- **Nur eine Consent-Schicht:** Avada besitzt ein eigenes Privacy-Feature für Embeds. Das Modul ist Default AUS und im Admin mit fetter Warnung versehen, Avada-Privacy-Maps und LSCC-Maps **nicht** parallel zu aktivieren.

**Folgen / offene Punkte:** Nach Consent erscheint die Google-**Embed**-Karte (Standort-Pin), **nicht** Avadas voll gestylte JS-API-Karte (eigene Marker/Styles/Zoom-Config gehen verloren) — bewusster Trade-off. Multi-Marker → nur die **primäre** Adresse. Adress-Extraktion ist versionsabhängig → robuster Fallback (kein Ersatz, Avada rendert normal; API bleibt via SRC-Gating geblockt; Restposten via Scanner sichtbar, Empfehlung `[lscc_google_map]`). Keyless `output=embed` ist inoffiziell — beobachten. Cache-/Optimierungs-Plugins können das SRC-Gating stören → auf realem Stack testen. Verbindliche Referenz: `MASTER_HANDBUCH.md`.

## ADR-26: Validierung vor weiteren Features — 5-Site-Gate (Prozess-Entscheidung, ab v0.3.3)

**Status:** Aktiv ab v0.3.3 (2026-06-16). Prozess-/Priorisierungs-Entscheidung, keine Code-Änderung.

**Entscheidung:** Nach Fertigstellung der Infrastruktur (Consent-Code-Manager, Scanner/Drittanbieter-Oberfläche, YouTube-/YOTU-/Maps-Gating, GitHub-Auto-Updates) werden **keine neuen Dienst-Features** entwickelt, bevor LSCC auf **mindestens 5 echten Websites** produktiv analysiert wurde. Ablauf in drei Phasen, dokumentiert/erhoben in `VALIDIERUNG.md`:

- **Phase A — Live-Test:** Pro Site Banner-/Widerruf-Funktion, Auto-Update, Privacy Check, Drittanbieter-Oberfläche (Gating-Status) und **Netzwerk-Monitor vor Consent** (Leak-Prüfung) erfassen; Cache-/Optimierungs-Konflikte notieren.
- **Phase B — Inventur-Auswertung:** Aggregat-Matrix `Dienst | Prävalenz | Risiko | Aktuelle LSCC-Abdeckung | Priorität` über alle Sites. Diese Matrix — nicht Vermutung — bestimmt die nächste Entwicklungsphase.
- **Phase C — wahrscheinlichste nächste Entwicklung (Hypothese):** Vimeo/oEmbed, reCAPTCHA, Calendly, Google-Fonts-Report (Letzteres voraussichtlich nur Reporting). Reihenfolge wird durch Phase B bestätigt oder verworfen.

**Begründung:**

- **Risiko liegt jetzt in der Realität, nicht im Code:** Die offenen Fragen (echte Leaks vor Consent, Cache-/Minify-Konflikte, tatsächliche Dienst-Prävalenz) lassen sich nur auf echten Stacks beantworten — wiederkehrendes „Folgen/offene Punkte" in ADR-23/24/25.
- **Datengetriebene Priorisierung:** Weiterentwicklung an Diensten, die real selten vorkommen, wäre verschwendet. Die Matrix verhindert das.
- **Stand reicht aus:** v0.3.3 ist funktional vollständig genug, um produktiv Daten zu sammeln; kein weiteres Feature ist Voraussetzung für die Validierung.

**Folgen / offene Punkte:** Bekannte Abdeckungslücken vor der Erhebung: reCAPTCHA, Vimeo, Calendly (heute nur Scanner-Erkennung, kein Gating); Google Fonts ist nicht consent-gate-bar (nur Reporting/Local-Hosting-Empfehlung). Diese Lücken sind in `VALIDIERUNG.md` als Matrix-Vorbefüllung hinterlegt und beim Ausfüllen gegen die Realität zu bestätigen. Verbindliche Referenz: `MASTER_HANDBUCH.md`.

## ADR-27: „Bestehende Einstellungen beibehalten" als Default bei darstellungsverändernden Features (Architektur-/UX-Richtlinie, ab 2026-06-20)

**Status:** Aktiv ab 2026-06-20. Architektur-/UX-Richtlinie, **keine** Code-Änderung in v0.5.1. Verbindlich für **alle** künftigen UX-/Design-Features.

**Kontext:** Beim Rollout auf ≈40 Avada-Sites verliert der Betreiber später den Überblick, welche individuelle Darstellung (Farben, Reopen-Position, Design-Optionen) je Site bewusst gesetzt wurde. Ein Feature, das bestehende Darstellung automatisch ändert, übernimmt oder migriert, würde unbemerkt site-spezifische Konfigurationen überschreiben — bei 40 Sites nicht rekonstruierbar.

**Entscheidung:** Jedes Feature, das die bestehende Darstellung beeinflussen könnte (Farben, Position, Layout, Presets, Effekte), MUSS:

1. **Default = bestehende Einstellungen unverändert beibehalten.** Kein Auto-Apply, keine Auto-Migration, keine Auto-Übernahme bei Update oder Aktivierung.
2. **Opt-in nur auf ausdrückliche Operator-Aktion** (Button/Checkbox), nie automatisch, nie als Live-Sync, nie über einen permanenten Hook.
3. **Post-Update-Hinweis statt stiller Änderung** — Muster:
   - „Neue Funktion verfügbar: …"
   - ☑ **Bestehende Einstellungen beibehalten (empfohlen)** ← Vorauswahl/Default
   - ☐ Neue Funktion aktiv nutzen
4. **Fokus = bewusste Beibehaltung vs. bewusste Übernahme**, nicht das Feintuning selbst (z. B. nicht „links/rechts", sondern „aktuelle Konfiguration behalten oder neu setzen").
5. **Reversibel**; keine destruktive Überschreibung ohne expliziten Klick. Standardempfehlung ist **immer** „Bestehende Einstellungen beibehalten".

**Anwendung (Beispiele):**

- **Avada-Farbimport (v0.5.1):** Das Update ändert keine Farben. Nur der Button „Avada-Farben übernehmen" überträgt Werte — auf Wunsch, reversibel.
- **Reopen-Positionen inkl. „Versteckt" (v0.5.0):** Bestehende Position bleibt; neue Werte greifen nur bei aktiver Auswahl. Default `bottom-right`.
- **Design-Presets (geplant):** Default = `classic` (= bisheriges Aussehen); kein automatischer Wechsel.

**Begründung:** Bei 40 Sites ist „nichts ungewollt verändern" wertvoller als Automatik-Komfort. Stille Darstellungsänderungen erzeugen Support-Fälle und Vertrauensverlust; die sichere Beibehaltung ist die einzig vertretbare Vorauswahl. Konsistent mit den ABSOLUTEN NO-GOS (keine automatische Migration) und der Projektphilosophie.

**Folgen / offene Punkte:** Optional ein **wiederverwendbares Admin-Pattern** „Neue Funktion / Funktionsübernahme" (dismissible Notice mit den zwei Optionen, sichere Vorauswahl) als gemeinsame Komponente künftiger Features. **Nicht** Teil von v0.5.1 (dort nur der Avada-Import-Button gemäß dieser Richtlinie). Verbindliche Referenz: `MASTER_HANDBUCH.md`.

## ADR-28: Locale-aware Banner-Anzeige bei Sprachwechsel (umgesetzt in v0.5.4)

**Status:** Aktiv ab v0.5.4 (2026-06-20).

**Kontext:** Auf mehrsprachigen Sites (WPML/Polylang) blieb das Banner nach einem Sprachwechsel verschwunden, sobald ein gültiger Consent existierte — der Besucher sah die Cookie-Informationen nicht in der neu gewählten Sprache. Gleichzeitig darf ein Sprachwechsel **kein** Re-Consent erzwingen.

**Entscheidung:** Das Banner wird **erneut angezeigt**, wenn sich die aktive Front-End-Locale gegenüber der zuletzt angezeigten/bestätigten Locale geändert hat — **ohne** den Consent zu verändern:

- PHP übergibt `locale` (`determine_locale()`, Fallback `get_locale()`) an `mcbSettings`.
- `banner.js` persistiert die zuletzt bestätigte Locale in einem **separaten, leichten** localStorage-Key `mcb_consent_locale` (Metadaten). **`lscc_consent`, Cookie, localStorage-Consent und `MCB_CONSENT_VERSION` bleiben unverändert.**
- Bei gültigem Consent: `currentLocale !== mcb_consent_locale` → Banner erneut anzeigen (Auswahl bleibt vorausgewählt). Update der Locale in `saveAndClose()`. Bestehender Consent **ohne** gespeicherte Locale → aktuelle still übernehmen (kein erzwungenes Wiedererscheinen).

**Begründung:** Erfüllt die rechtliche/UX-Erwartung („Cookie-Infos in der aktuellen Sprache sichtbar") ohne Re-Consent-Welle und ohne Consent-Migration. Konsistent mit ADR-8 (Consent clientseitig) und ADR-27 (keine ungewollte automatische Änderung — der Consent selbst bleibt unangetastet).

**Folgen / offene Punkte:** Greift nur bei verfügbarem localStorage (Fallback: Feature inaktiv, kein Fehler). Locale-Granularität = `determine_locale()` (z. B. `de_CH` vs. `en_US`). Verbindliche Referenz: `MASTER_HANDBUCH.md`.

## ADR-29: Avada/Fusion-Cache nach Farbimport automatisch leeren (umgesetzt in v0.5.9)

**Status:** Aktiv ab v0.5.9 (2026-06-21).

**Kontext:** Der Avada-Farbimport (ADR-27, ab 0.5.8 inkl. Client-Resolver-Fallback) schreibt die Markenfarbe nachweislich korrekt in die DB (`PRIMARY_COLOR_RESOLVED = #1e4884`, `AFTER_UPDATE = #1e4884`). Trotzdem blieb das Banner in der alten Farbe (`#e11d48`), bis Avada-/Browser-Cache manuell geleert wurde. **Root Cause:** Avada/Fusion cacht das generierte Inline-CSS und lieferte die alte CSS-Variable `--lscc-primary:#e11d48` weiter aus. Nicht der Resolver, nicht die DB, nicht die Banner-Ausgabe waren betroffen.

**Entscheidung:** Nach erfolgreichem Import wird der Avada/Fusion-Cache **über Avadas eigene API** geleert — keine eigene Cache-Lösung. `Macs_Cookie_Banner_Avada_Colors::reset_caches()` ruft defensiv die bekannten Einstiegspunkte in Reihenfolge auf: (1) `fusion_reset_all_caches()`, (2) `Fusion_Cache::reset_all_caches()`. Erster vorhandener gewinnt; ist keiner verfügbar → `false`, kein Fehler. Aufruf in `import_avada_colors()` unmittelbar nach `update_option()`. Bei Erfolg Admin-Notice: „Avada-Farben übernommen. Fusion/Avada Cache wurde automatisch geleert."

**Begründung:** Behebt die letzte Lücke der Farbübernahme (kein Ctrl+F5 mehr nötig) mit minimalem, versionssicherem Eingriff. Kein Eingriff am Resolver, an Consent, Locale, Reopen, Presets oder Frontend.

**Folgen / offene Punkte:** Greift nur, wenn die Avada/Fusion-Cache-API existiert (sonst stille Degradation, Farbe ist gespeichert, ggf. weiterhin manueller Flush nötig). Verbindliche Referenz: `MASTER_HANDBUCH.md`.

## ADR-30: Farbimport ausschließlich an die Avada Primary Color binden (umgesetzt in v0.5.10)

**Status:** Aktiv ab v0.5.10 (2026-06-21). Verschärft/ersetzt die Farbquellen-Logik aus ADR-27 (Importauslösung bleibt unverändert: nur auf Klick).

**Kontext (bewiesen):** Der Import übernahm nicht die aktuell aktive Primary Color. `get_brand_color()` lief eine Prioritätskette `BRAND_KEYS = primary_color → accent_color → link_color → button_gradient_top_color` ab und löste `var(--awb-colorN)` **positionsbasiert** über die Palette auf. Nachdem die Avada Primary Color von `var(--awb-color5)` (= `#1e4884`) auf den direkten Hex `#2ecc4e` geändert wurde, übernahm das Banner weiterhin `#1e4884`: Sobald `primary_color` serverseitig nicht als direkter Hex auflöste, fiel die Kette auf `accent_color`/`link_color`/`button_gradient_top_color` zurück, die noch `var(--awb-color5)` → 5. Palette-Eintrag „Dark Blue" `#1e4884` lieferten. Der Client-Fallback scannte dieselben Sekundärschlüssel und lieferte ebenfalls `#1e4884`.

**Entscheidung (Fachregel):** Das Banner übernimmt **ausschließlich** die aktuell aktive Avada **Primary Color**. **Kein** `accent_color`/`link_color`/`button_gradient_top_color`, **kein** Palette-/`awb-colorN`-Matching, **keine** Brand-Key-Prioritätskette.

- `import_avada_colors()` nutzt `resolve_primary( read_raw('primary_color') )` statt `get_brand_color()`.
- `resolve_primary()` akzeptiert nur einen **direkten** Farbwert (`#hex` oder `rgb()/rgba()` via `color_value_to_hex()`); eine `var(--…)`-Referenz ergibt bewusst ''.
- Client-Fallback (`get_brand_css_vars()`) scannt **nur** `primary_color`. Greift ausschließlich, wenn `primary_color` selbst eine `var(--awb-colorX)` ist, die der Server nicht auflöst → der Browser löst genau diese Variable auf. Bei direktem Hex: kein Fallback.

**Begründung:** Direkte, vorhersagbare Bindung an die eine Farbe, die der Betreiber als Primary Color setzt. Beseitigt das positionsbasierte Palette-Matching als Fehlerquelle vollständig.

**Folgen / offene Punkte:** `get_brand_color()`, `resolve_color()`, `get_palette()`, `BRAND_KEYS` bleiben im Code vorhanden, werden vom Import aber **nicht mehr aufgerufen** (Legacy, später entfernbar). Cache-Reset (ADR-29), `map_to_banner`, Speicherung, Consent, Locale, Reopen, Presets, Frontend, Scanner, CCM, Updater unverändert. Verbindliche Referenz: `MASTER_HANDBUCH.md`.

## ADR-31: Sichtbarer Reopen-/Settings-Button folgt der Primary Color in ALLEN Presets (umgesetzt in v0.5.11)

**Status:** Aktiv ab v0.5.11 (2026-06-21).

**Kontext (bewiesen):** Import, Speicherung, DB und `get_options()` liefern die importierte Primary Color nachweislich korrekt (`#2ecc4e`). Der sichtbare Button blieb dennoch in der alten Farbe. CSS-/Render-Analyse: Im **Classic-Preset** (Default `design_preset = classic`) war die Button-**Füllung** nicht an `--lscc-primary` gebunden — `.lscc-reopen` nutzte `background: var(--lscc-bg)` (= `background_color`), `.lscc-settings-button` nutzte `background: var(--lscc-secondary)` (= `secondary_button_color`); nur Modern/Premium banden die Füllung an `var(--lscc-primary)`. Der Avada-Import schreibt aber `primary_button_color`/`border_color`/`primary_text_color`, also Variablen, die der sichtbare Classic-Button für die Füllung nicht verwendet → die importierte Farbe konnte im Default-Preset nicht sichtbar werden.

**Entscheidung:** Der sichtbare Cookie-Einstellungen-/Reopen-Button folgt in **allen** Presets der importierten Primary Color. Die Basis-Regeln `.lscc-reopen` und `.lscc-settings-button` in `assets/css/banner.css` nutzen jetzt `background: var(--lscc-primary)`, `border-color: var(--lscc-primary)`, `color: var(--lscc-primary-text)` (WCAG-Auto-Kontrast aus dem Import). Modern/Premium-Overrides bleiben unverändert (gleiche Füllvariable + ihr spezifisches Radius/Shadow).

**Begründung:** Erfüllt die Erwartung „Button trägt die Markenfarbe" unabhängig vom Preset. Rein CSS-seitig, keine Render-/Datenänderung.

**Folgen / offene Punkte:** Reine Darstellung; Consent, Locale, Scanner, CCM, Updater, Avada-Import, Cache-Reset unberührt. Mit v0.5.11 wurden zudem die temporären Runtime-Proofs `0.5.10-debug2` (Admin-Speicherkette) und `0.5.10-debug3` (Frontend-Box) wieder entfernt. Verbindliche Referenz: `MASTER_HANDBUCH.md`.

## ADR-32: Avada Auto-Sync — opt-in, der User entscheidet (umgesetzt in v0.5.12)

**Status:** Aktiv ab v0.5.12 (2026-06-21). Baut auf ADR-27 (Opt-in, „bestehende Einstellungen beibehalten"), ADR-29 (Cache-Reset), ADR-30 (nur `primary_color`) und ADR-31 (sichtbarer Button) auf.

**Kontext:** Bisher war die Avada-Farbübernahme rein manuell (Klick). Gewünscht ist, dass der Betreiber **selbst entscheidet**, ob das Banner dauerhaft der Avada Primary Color folgt (Auto-Sync) oder die Farben manuell verwaltet werden — ohne dass Updates jemals ungefragt manuelle Farben überschreiben.

**Entscheidung:**
- **Persistente Entscheidung** in zwei eigenständigen Optionen (außerhalb von `lscc_options`, damit die Farb-/Sanitize-Logik unberührt bleibt): `mcb_avada_autosync` (`on`/`off`, Default `off`) und `mcb_avada_sync_decided` (`1`, sobald entschieden).
- **Erstabfrage:** Solange Avada aktiv ist und noch keine Entscheidung getroffen wurde (erste Erkennung **oder** nach Update ohne frühere Entscheidung), erscheint eine Admin-Notice mit „Ja, automatisch synchronisieren" / „Nein, manuell verwalten". Antwort setzt beide Optionen; bei „Ja" wird sofort synchronisiert.
- **Einstellung** im Bereich *Avada-Integration*: Checkbox „Banner-Farben automatisch mit Avada synchronisieren" + Button „Jetzt synchronisieren" (= bestehender manueller Import, inkl. Client-Resolver-Fallback).
- **Auto-Sync EIN:** Bei jedem Admin-Load (`admin_init`, `manage_options`) gleicht `run_avada_sync()` die Avada Primary Color mit der Banner-Farbe ab und übernimmt Abweichungen automatisch (mit Cache-Reset, ADR-29). Server-seitig, read-only auf Avada.
- **Auto-Sync AUS:** Keine automatische Änderung — Farben bleiben vollständig manuell.

**Wichtige Regel:** `maybe_auto_sync()` läuft **ausschließlich**, wenn Auto-Sync aktiv ist. Bei AUS wird **nie** automatisch überschrieben — Updates lassen manuelle Bannerfarben unangetastet.

**Begründung:** Klares Opt-in, ein Schalter, keine fragilen Avada-Save-Hooks (Abgleich beim Admin-Besuch statt Event-Hook). Wiederverwendung der bestehenden Bausteine (`resolve_primary()`, `map_to_banner()`, `reset_caches()`); die manuelle Importfunktion `import_avada_colors()` bleibt **unverändert**.

**Folgen / offene Punkte:** `run_avada_sync()` ist serverseitig — eine Primary Color als `var(--awb-colorX)`, die nur im Browser auflöst, kann der Auto-Sync nicht still übernehmen (Status `unresolved`); der manuelle „Jetzt synchronisieren"-Button (mit Client-Fallback) deckt diesen Fall ab. Keine Änderung an Consent, Locale, Scanner, CCM, Updater, Presets oder der bestehenden Importlogik. Verbindliche Referenz: `MASTER_HANDBUCH.md`.

## ADR-33: Auto-Sync-Entscheidung bei Aktivierung/Update erzwingen (umgesetzt in v0.5.13)

**Status:** Aktiv ab v0.5.13 (2026-06-21). Korrigiert die UX-Auslösung aus ADR-32.

**Kontext (Bug v0.5.12):** Die Erstabfrage war als **passive** `admin_notices`-Notice implementiert, ohne Bindung an Aktivierung/Update. Der WordPress-Update-Flow rendert seine Ergebnisseite ohne `admin_notices`, und die Notice hing zusätzlich an einem Laufzeit-Gate — die Frage erschien nach dem Update faktisch nicht. Gefordert ist „Aktivierung ODER Update → sofortige, erforderliche Entscheidung", nicht abhängig vom zufälligen Besuch einer bestimmten Admin-Seite.

**Entscheidung:** Echte Trigger + erzwungene Anzeige:
- **Aktivierung:** `register_activation_hook` → `Macs_Cookie_Banner::on_activate()` setzt `mcb_avada_decision_pending = '1'` (wenn noch nicht entschieden).
- **Update:** Versions-Stamp `mcb_seen_version` in `maybe_force_avada_decision()` (`admin_init`, Prio 1). Weicht `MCB_VERSION` vom gespeicherten Stand ab und ist noch nicht entschieden → `pending = '1'`. Fängt Updater, ZIP-Upload und direkten Datei-Replace gleichermaßen.
- **Erzwungene Anzeige:** Bei gesetztem `pending` + nicht entschieden + Avada aktiv + `manage_options` wird der Operator beim nächsten regulären Admin-Load **einmal** auf die Einstellungsseite umgeleitet (Guards: nur GET, nicht AJAX/`admin-post.php`, nicht Bulk-Aktivierung, nicht auf der Zielseite selbst → kein Loop). `pending` wird beim Redirect auf `'0'` gesetzt → einmalige Umleitung, **keine Falle** (Plugins-Seite/Deaktivieren bleibt erreichbar).
- **Persistenter Prompt:** Solange nicht entschieden, zeigt die **nicht** schließbare Notice `maybe_render_sync_decision_notice()` die Frage auf jeder Admin-Seite (Backstop, damit die Entscheidung immer erreichbar ist) — nicht mehr „passiv/zufällig", sondern durch echten Trigger erzwungen.
- **Persistenz / nie wieder:** Antwort (Ja/Nein) setzt `mcb_avada_sync_decided = '1'` und `pending = '0'`; danach greifen alle Gates und es wird nie wieder gefragt.

**Begründung:** Garantierte Sofort-Abfrage nach Aktivierung **und** Update, ohne den Operator hart zu blockieren. Standard-WP-Muster (Flag + `admin_init`-Redirect).

**Folgen / offene Punkte:** Bestehende Checkbox „Banner-Farben automatisch mit Avada synchronisieren" und der Button „Jetzt synchronisieren" bleiben unverändert erhalten. Keine Änderung an Consent, Locale, Scanner, CCM, Updater, Presets, Importlogik. Verbindliche Referenz: `MASTER_HANDBUCH.md`.

## ADR-34: Arbeitsweise — Root-Cause-First, kein Debug bei Marcel, festes Lieferformat (Prozess, ab 2026-06-22)

**Status:** Aktiv ab 2026-06-22. Prozess-Entscheidung (kein Code), konsolidiert aus der v0.5.x-Avada-Phase.

**Kontext:** Die Avada-Farbphase brauchte mehrere Debug-Runden. Learnings sollen künftige Sessions schneller und ohne Last für den Auftraggeber machen.

**Entscheidung:**
- **Root-Cause-First:** Vor jedem Fix wird (1) der Runtime-Pfad bewiesen und (2) die verantwortliche Stelle bewiesen; (3) erst danach wird gepatcht. Verboten: Blindfixes, Vermutungen, mehrere Resolver-Versionen „auf Verdacht", zusätzliche Fallback-Ketten ohne fachliche Freigabe, Debug-Zyklen ohne klare Entscheidungsfrage.
- **Marcel ist nicht Debug-Operator:** keine FTP/SFTP/debug.log/wp-config/WP-CLI/DB/PHP-Inspektion/Server-Diagnose/manuelle Code-Suche/manuelle Prompt-Zusammenstellung. Runtime-Proofs bevorzugt als Admin-Notice/Debug-Panel/UI-Ausgabe/sichtbarer Diagnoseblock.
- **Lieferformat:** Antworten als „Problem · Ursache · Fix · Nächster Schritt"; bei „Prompt" ein vollständiger Copy/Paste-Prompt; ChatGPT-Berichte mit Pflicht-Kopiermarkierung.

**Begründung:** Verhindert Spekulations-Schleifen, hält die Debug-Last beim Agenten, liefert abnahmefähige Ergebnisse.

**Folgen / offene Punkte:** Gilt für alle künftigen Arbeitspakete. Verbindliche Referenz: `MASTER_HANDBUCH.md` (Abschnitt „Verbindliche Learnings & Arbeitsregeln").

## ADR-35: Raw-Google-Maps-iframe im Avada Code Block gaten — opt-in (umgesetzt in v1.0.2)

**Status:** Aktiv ab v1.0.2 (2026-06-23). Baut auf ADR-25 (Avada-Maps-Gating via Render-Interception) und ADR-27 (Opt-in, Default AUS, „bestehende Einstellungen beibehalten") auf.

**Kontext (bewiesen):** Ein rohes `<iframe src="https://www.google.com/maps/embed?…">`, das per Avada **Code Block** (`fusion_code`) eingefügt wurde, wird serverseitig **consent-unabhängig** ausgegeben und trägt **keine** MCB-Marker (`data-lscc-media`, `data-cookie-category`). `banner.js` gatet ausschließlich markierte Scripts und `[data-lscc-media]`-Platzhalter → das rohe iframe wird nie blockiert und lädt bei „Nur notwendige" wie auch nach einem Widerruf (Reload). Kein Defekt der Consent-/Widerruf-/`banner.js`-Logik — diese arbeiten beweisbar korrekt; das iframe stand nie unter Consent-Kontrolle. Avada speichert Code-Block-Inhalt base64-codiert, weshalb der textbasierte Content-Scan den Fall bisher nicht im Klartext sah.

**Entscheidung:** Neues, eng gescoptes opt-in-Modul `includes/avada-code-compat.php` (Option `avada_code_maps_block`, Default **false**):
- Filter `pre_do_shortcode_tag` **nur** auf `fusion_code`, **nur** im Frontend, **nur** bei aktiver Option.
- Eingriff **ausschließlich**, wenn der (ggf. base64-dekodierte) Inhalt **genau ein** Google-Maps-Embed-iframe (`google.`+`/maps/embed`) ist, **kein** `<script>` enthält und **kein** sonstiger sichtbarer Inhalt übrig bleibt. In **jedem** anderen Fall → Passthrough (Avada rendert unverändert, kein Inhaltsverlust).
- Ersatz durch die **bestehende** Platzhalterkomponente `Service_Components::render_google_map(['url'=>$src])` (Kategorie `external_media`; URL wird über die vorhandene Host/Pfad-Allowlist re-validiert). Danach durchläuft die Karte denselben Gate + Widerruf-Pfad wie verwaltete Komponenten.
- Privacy-Check-Content-Scan meldet den Fall base64-aware (`content_has_code_block_map()`); Risiko `kritisch` bei Option AUS, `info` (geblockt) bei Option AN.

**Abgrenzung (No-Go-konform):** **Kein** globaler iframe-Filter, **kein** MutationObserver, **kein** `the_content`-Rewrite, **kein** `post_content`-Umschreiben, **kein** neuer Frontend-Code/Placeholder. Reine Render-Interception von Avadas eigenem Shortcode, transient und reversibel (Schalter aus → Original). Ausschließlich Google Maps — nicht YouTube/Vimeo/andere iframes, nicht `fusion_code` allgemein.

**Begründung:** Schliesst die reale Consent-Lücke an der **Quelle**, nicht über eine (verbotene) Widerruf-Teardown-/DOM-Manipulation. Maximale Wiederverwendung, minimaler, reversibler Eingriff, ADR-27-konform (Default AUS).

**Folgen / offene Punkte:** Bekannte Grenze: gemischte Code Blocks (Karte **plus** weiterer Inhalt/zweites iframe/Script) bleiben bewusst ungegated (kein Inhaltsverlust) → Workaround `[lscc_google_map]`. base64-/Format-Annahme ist defensiv (strikt dekodiert, sonst Passthrough). Keine Änderung an `banner.js`, Consent/Widerruf, Vendor-Erkennung, Color Sync, `fusion_map`-Logik; `MCB_CONSENT_VERSION` unverändert. Verbindliche Referenz: `MASTER_HANDBUCH.md`.

## ADR-36: Safe by Default — Fresh-Install-Seeding, Default-Entkopplung, Restore-Aktion (umgesetzt in v1.0.3)

**Status:** Aktiv ab v1.0.3 (2026-06-23). Baut auf ADR-27 (Opt-in / „bestehende Einstellungen beibehalten") auf.

**Kontext (bewiesen):** `on_activate()` seedete `lscc_options` nicht; `get_options()`→`sanitize_options()` nutzte für **fehlende** Bool-Keys denselben `get_default_options()`-Wert wie der Fresh-Install. Fresh-Install-Default und Read-Time-Fallback waren damit **gekoppelt** → ein Default-Flip `false→true` hätte auch Bestandsinstallationen (nicht-persistierte Keys) beim Update still verändert. Gleichzeitig fehlte den vielen Bestandsseiten ein einfacher Weg, neue empfohlene Datenschutz-Defaults bewusst zu übernehmen.

**Entscheidung (Produktprinzip):** „Neuinstallation = maximal sicher; Bestand = nie ungefragt verändern."
- **`get_recommended_defaults()`** — sichere Werte (Schutz EIN, Lockerung AUS). **Single Source of Truth** für Fresh-Install-Seeding **und** Restore-Aktion. Aktuelles Set: `avada_youtube_block`, `avada_code_maps_block`, `show_legal_links` = true; `youtube_remote_thumbnails` = false; `consent_lifetime_days` = 180.
- **`get_baseline_fallback()`** — konservative Struktur-Defaults; **Read-Time-Fallback** für fehlende Keys auf Bestandsinstallationen. `sanitize_options()` nutzt diesen → ein Update aktiviert eine neu eingeführte Schutzoption **nie still**.
- **Fresh-Install-Seeding (A):** `on_activate()` schreibt `get_recommended_defaults()` via `add_option()` **nur**, wenn `lscc_options` nicht existiert. Bestand (Eintrag vorhanden) wird nicht überschrieben; ein reines Plugin-Update feuert die Aktivierung nicht → Bestand bleibt auf Baseline.
- **Restore-Aktion (B-komplementär):** Button „Empfohlene Datenschutzeinstellungen wiederherstellen" (oben auf der Einstellungsseite, eigener admin-post-Handler `mcb_restore_recommended`, Nonce, `manage_options`, JS-`confirm()`). Überschreibt **nur** `get_restore_recommended_keys()` (`avada_youtube_block`, `avada_code_maps_block`, `youtube_remote_thumbnails`, `show_legal_links`, `consent_lifetime_days`).

**Bewusst nicht im Safe-Set / nicht angefasst:** `avada_maps_block` (Konflikt „eine Consent-Schicht" mit Avada-Privacy-Maps) und `yotu_consent_gating` (noch nicht feldgetestet) bleiben Default AUS, manuell aktivierbar. Restore lässt Texte, Farben, Design-Preset, Avada-Farbimport, Datenschutz-/Impressum-URLs, Reopen-Position/Offsets, Consent-Code-Snippets (`lscc_consent_codes`), Besucher-Consents (`lscc_consent`) und die Avada-Auto-Sync-Entscheidung unverändert.

**Begründung:** Entkoppelt „neu = sicher" von „Bestand = unverändert" sauber über eine Quelle; Restore deckt neue Versionen automatisch ab (zieht aus `get_recommended_defaults()`), ohne dass der Betreiber Optionen einzeln suchen muss. ADR-27-konform (kein stiller Flip; Übernahme nur per Aktivierung-auf-Neuinstall oder bewusstem Klick).

**Folgen / offene Punkte:** Künftige sicherheitsrelevante Defaults werden in `get_recommended_defaults()` ergänzt (greifen automatisch für Fresh-Install + Restore); für Bestand optional zusätzlich eine Post-Update-Notice mit sicherer Vorauswahl (Variante B, später). Keine DB-Migration, `MCB_CONSENT_VERSION` unverändert. Verbindliche Referenz: `MASTER_HANDBUCH.md`.

## ADR-37: Meta Social Embeds (Facebook/Instagram) — external_media, strikte Pixel-Trennung, Safe-by-Default (umgesetzt in v1.0.4)

**Status:** Aktiv ab v1.0.4 (2026-06-23). Baut auf ADR-25 (Render-/Script-Gating), ADR-35 (Roh-iframe-Lücke), ADR-36 (Safe-by-Default) auf.

**Kontext (bewiesen):** Facebook-/Instagram-Social-Embeds (XFBML `fb-page/-post/-video` + `connect.facebook.net/sdk.js`, `instagram-media` + `embed.js`/`platform.instagram.com`, `facebook.com/plugins/*`) sind ungegated und kontaktieren Facebook/Instagram vor Consent. Zudem matchte `match_vendor()` **jedes** `connect.facebook.net` → `meta_pixel`, wodurch das Facebook-SDK fälschlich als Meta Pixel klassifiziert wurde.

**Entscheidung:**
- **Neue Vendoren** `facebook_embed` / `instagram_embed`, geprüft **vor** `meta_pixel`. Social-Marker: `facebook.com/plugins/`, `connect.facebook.net`+`sdk.js`, `fbAsyncInit`, `FB.init`, `fb-page/-post/-video`; `instagram.com/embed`, `platform.instagram.com`, `instagram-media`, `instgrm`. **Meta Pixel** (`fbevents.js`/`fbq`) bleibt `meta_pixel` / Kategorie marketing — strikt getrennt.
- **Kategorie** beider Social-Vendoren = `external_media` (keine neue Consent-Kategorie).
- **SDK-Gating** (`includes/meta-social-compat.php`, opt-in `meta_social_block`): SRC-basiertes `script_loader_tag`-Gating von `sdk.js`/`embed.js`/`embeds.js` → `external_media`; `fbevents.js` wird **nie** angefasst. Reaktivierung nach Consent über die bestehende `activateBlockedScripts()`-Mechanik (kein neuer Frontend-Code).
- **Kontrollierte Shortcodes** `[lscc_facebook]`/`[lscc_instagram]` (Reuse `render_component`, Host-Allowlist, Geometrie wie 1.0.3).
- **Scanner**: Surface-Scan-Zeilen + Content-Scan-Muster; Feed-Plugins (Smash Balloon/Spotlight/EmbedSocial/Elfsight) **report-only** (kein Gating/Hook/Rewrite).
- **Safe-by-Default (ADR-36):** `meta_social_block` ist im recommended-Set → Fresh-Install **EIN**; Bestand wird **nie** still aktiviert (Baseline AUS); Restore-Button übernimmt es.

**Bewusst NICHT:** kein iframe-Rewrite / Roh-iframe-Gating (nur Erkennung/Meldung), kein Feed-Plugin-Gating, keine Änderung an banner.js/Consent-Modell/Kategorien/GA4/Ads/GTM/Meta Pixel/Mailchimp/Maps/YouTube/Avada-Modulen/Safe-by-Default-1.0.3.

**Folgen / offene Punkte:** SDK-Gating greift bei enqueued Scripts; hartcodierte SDKs / rohe `plugins/*.php`-iframes werden erkannt/gemeldet, aber nicht auto-geblockt (über CCM bzw. Shortcodes führen) — Kandidat für eine spätere iframe-Interception-Phase. Keine DB-Migration, `MCB_CONSENT_VERSION` unverändert. Verbindliche Referenz: `MASTER_HANDBUCH.md`.

## ADR-38: Brevo-Erkennung jetzt, reCAPTCHA bewusst ohne aktives Gating — Consent-on-Interaction als Roadmap (umgesetzt/geplant in v1.0.5)

**Status:** Aktiv ab v1.0.5 (2026-06-23). Detektion umgesetzt; aktives reCAPTCHA-Gating **bewusst zurückgestellt** (Roadmap).

**Kontext (bewiesen):** Brevo (Sendinblue) wurde von `match_vendor()` nicht erkannt (fiel auf `custom`), war im Scanner unsichtbar. Google reCAPTCHA war bereits Vendor (`recaptcha`) und im Surface-Scan sichtbar, aber die Erkennung war schmal (`google.com/recaptcha`/`grecaptcha`) und der Content-Scan fehlte. Technische Analyse reCAPTCHA: es ist **Bestandteil der Formular-Funktion** und meist ein harter serverseitiger Gate — ein hartes Vor-Consent-Blockieren bricht das Absenden über CF7/WPForms/Fluent Forms/Gravity Forms/Elementor Forms/Avada Forms (Validierungsfehler bzw. `grecaptcha is not defined`).

**Entscheidung:**
- **Brevo (umgesetzt):** Vendor `brevo` (Label „Brevo (Sendinblue)"), Default-Kategorie `marketing`; Erkennung in `match_vendor()`; Sichtbarkeit im Privacy-Check (Surface + Content Scan). **Kein** aktives Gating, **keine** Formular-/Script-Manipulation (Blockade nur operator-seitig via CCM).
- **reCAPTCHA (umgesetzt, nur Feinschliff):** Erkennung erweitert (`gstatic.com/recaptcha`, `recaptcha/api.js`, `recaptcha/enterprise.js`; `?render=` via api.js); Content-Scan-Eintrag; Empfehlungstext geschärft („consent-pflichtig, aber nicht hart vor-blockieren — Formular-Bruch; Plugin-eigene Consent-Lösung / v2-on-submit"). Vendor/Label unverändert. **Kein** automatisches Gating in v1.0.5.
- **Einordnung reCAPTCHA:** consent-pflichtig (Datentransfer an Google), **nicht** „necessary"; am ehesten `external_media` — aber wegen Formular-Bruch **nicht** Medien-artig hart blockieren.

**Roadmap (geplant, eigenes späteres Paket):** **reCAPTCHA Consent-on-Interaction** — `api.js` erst bei Formular-Interaktion (Fokus/Klick) laden, sodass vor Interaktion kein Google-Kontakt entsteht, das Formular aber funktioniert. Pro Form-Plugin testen, opt-in, kein generischer Schnellschuss. Eigene ADR bei Umsetzung.

**Bewusst NICHT:** reCAPTCHA-Gating/-Placeholder, Formular-Hooking, Form-Plugin-Spezialmodule, Brevo-SRC-Gating, Brevo-Formular-Manipulation, neue Consent-Kategorie.

**Folgen:** Keine DB-/Architektur-Änderung; rein additive Erkennung. `MCB_CONSENT_VERSION` unverändert. Verbindliche Referenz: `MASTER_HANDBUCH.md`.

## ADR-39: Sprachabhängige Privacy-/Imprint-Links — Auflösung beim Rendern, keine Speicherung (umgesetzt in v1.0.6)

**Status:** Aktiv ab v1.0.6 (2026-06-28). Baut auf der bestehenden WPML/Polylang-Text-Übersetzung (`get_translated_option`, `register_wpml_strings`, `pll__`) auf.

**Kontext (bewiesen):** Auf mehrsprachigen Websites wurden die **Linktexte** der Rechtslinks korrekt übersetzt (WPML String Translation / Polylang), die **Ziel-URLs** zeigten jedoch konstant auf die deutsche Datenschutz-/Impressumsseite (DE→DE ✅, EN/FR/IT→DE ❌). Ursache: `get_privacy_url()` lieferte `privacy_url_override` bzw. `get_privacy_policy_url()` unverändert; `get_imprint_url()` lieferte `imprint_url_override` bzw. die Detektions-Transient-URL unverändert — alle ohne Bezug zur aktiven Sprache. Damit war die Internationalisierung unvollständig.

**Entscheidung:**
- **Auflösung statt Speicherung:** Die gespeicherte Seite wird **beim Rendern** in die aktuelle Sprache aufgelöst — kein zweites URL-Set, keine sprachabhängigen Optionen, keine Datenmodell-Änderung.
- **Keine URL-String-Manipulation:** Die URL wird über `url_to_postid()` auf eine Post-ID gemappt, die ID via Multilingual-API übersetzt und mit `get_permalink()` zur kanonischen Ziel-URL aufgelöst — kein Einsetzen von Sprach-Präfixen, kein Pfad-Rewrite.
- **WPML:** `apply_filters( 'wpml_object_id', $id, get_post_type($id), true )` (3. Param `true` = Original-Fallback). **Polylang:** `pll_get_post( $id )` (falsy → Original). **Ohne Plugin:** Original-ID.
- **Fallback:** Existiert keine Übersetzung, bleibt die Originalseite (kein 404). Externe/nicht auflösbare Override-URLs (`url_to_postid()` = 0) bleiben unverändert.
- **Core-Privacy-Seite:** Auf mehrsprachigen Sites direkt über `get_option('wp_page_for_privacy_policy')` → `translate_post_id()` → `get_permalink()` (robuster als URL-Round-Trip). Einsprachig bleibt der unveränderte `get_privacy_policy_url()`-Pfad (inkl. `the_privacy_policy_url`-Filter + Publish-Check).
- **Einsprachig = exakt unverändert:** `is_multilingual()`-Guard kurzschließt sämtliche neue Logik; `localize_url()` ist ein No-op.

**Bewusst NICHT:** keine URL-Manipulation/Präfix-Einsetzung, keine neue Option, kein sprachabhängiges Speichern, keine Änderung an Linktexten, Banner-Layout, Consent-Modell, Datenmodell oder Detektions-Transient-Format.

**Folgen:** Keine DB-/Architektur-Änderung; rein render-seitige Auflösung. `MCB_CONSENT_VERSION` unverändert. Verbindliche Referenz: `MASTER_HANDBUCH.md`.

## ADR-40: Google Tracking Shield — quellenunabhängiges Gating für GA4/GTM/Google Ads + einmalige Bestands-Migration als bewusste ADR-36-Ausnahme (umgesetzt in v1.0.7)

**Status:** Aktiv ab v1.0.7 (2026-08-06), Runtime-Proof durch Marcel bestätigt, GitHub-Release veröffentlicht und API-verifiziert (siehe DEV_LOG „1.0.7 - Release-Status"). Eng begrenzter Sicherheits-Hotfix, kein Teil der vollständigen „Universal Tracking Protection"-Architektur (separate Studie, nicht umgesetzt).

**Kontext (bewiesen):** Root-Cause-Analyse und Architekturstudie (dokumentiert, derselbe Tag) zeigten: `<script async src="…googletagmanager.com/gtag/js?id=…">` kann im ausgelieferten HTML erscheinen, unabhängig davon, ob Avada, Google Site Kit, Rank Math, ein Theme-Header-Feld oder Custom Code den Code einbindet. Ursache: alle bisherigen Gating-Module (`yotu-compat`, `avada-maps-compat`, `meta-social-compat`) hängen an `script_loader_tag`, das ausschliesslich über `wp_enqueue_script()` registrierte Assets sieht — roh geechote `<script>`-Tags (der typische Site-Kit-/Header-Feld-Weg) erreichen diesen Filter strukturell nie. Zusätzlich fehlte `Consent_Codes::match_vendor()` bislang die Erkennung des Legacy-Universal-Analytics-Loaders (`google-analytics.com/analytics.js`/`ga.js`).

**Entscheidung (eng begrenzter Hotfix, keine „Universal Tracking Protection"):**
- **Neues Modul `includes/google-tracking-shield.php`**, opt-in via Option `google_tracking_shield`. Registriert bei aktivierter Option einen Output-Buffer auf `template_redirect` (Layer, nicht Reichweite, siehe unten).
- **Guard vor dem Buffer-Start:** `is_admin()`, `wp_doing_ajax()`, `wp_doing_cron()`, `REST_REQUEST`, `XMLRPC_REQUEST`, `DOING_CRON`, `DOING_AJAX`, `wp_is_json_request()`, `is_feed()`, `is_robots()`, `is_trackback()` — alle führen zu keinem Buffer-Start. Zusätzlicher, unabhängiger zweiter Schutz im Buffer-Callback selbst: verarbeitet wird nur, wenn der Puffer plausibel mit `<!doctype`/`<html` beginnt (deckt z. B. XML-Sitemaps ab, die keinen der expliziten Guards treffen).
- **Layer A (primär, `gate_external_scripts()`):** `WP_HTML_Tag_Processor` (WP-Core seit 6.2) rein auf Attribut-Ebene — jedes `<script>`-Opening-Tag wird durchlaufen, `src` gegen `Consent_Codes::match_vendor()` geprüft; bei Treffer `ga4`/`gtm`/`google_ads` wird `type` auf `text/plain` + `data-cookie-category`/`data-cookie-type` umgeschrieben (identisches Format wie überall sonst im Plugin). Kein Rohtext-Parsing nötig — deckt den gemeldeten Fall direkt und vollständig ab.
- **Layer B (sekundär, eng begrenzt, `gate_inline_bootstraps()`):** reine Inline-`<script>`-Blöcke (kein `src`) werden nur gegated, wenn ihr **gesamter** getrimmter Inhalt über **dieselbe** `match_vendor()`-Engine eindeutig als `ga4`/`gtm`/`google_ads` klassifiziert wird — **keine** lose Volltext-Ersetzung, **keine** Blockade allein wegen der Wörter „google"/„dataLayer"/„analytics"/„collect". Tag-Grenzen-verankerte `preg_replace_callback` (`</script>` kann per HTML-Spec nicht im Script-Body vorkommen), dieselbe Technikklasse wie bereits `Consent_Codes::transform_snippet()`/`Avada_Code_Compat`. Rewrite läuft über das bestehende `transform_snippet()` — keine zweite Transform-Logik. Deckt zusätzlich den GTM-Container-Snippet-Fall ab (die IIFE, die `gtm.js` erst zur Laufzeit per `document.createElement` nachlädt, liegt selbst als Inline-Block vor und wird durch die Gating dieses Blocks vollständig verhindert, bevor sie je ausgeführt wird).
- **Harte False-Positive-Schutzschicht (beide Layer):** `<script>`-Tags mit einem expliziten, nicht-JS `type` (z. B. `application/ld+json` — Rank-Math-Strukturdaten) werden **nie** angefasst, unabhängig vom Inhalt.
- **`match_vendor()`-Erweiterung (`includes/consent-codes.php`):** zwei neue Needles im `ga4`-Zweig (`google-analytics.com/analytics.js`, `google-analytics.com/ga.js`) für Legacy Universal Analytics — kleine, präzise Ergänzung der bestehenden, bereits produktiv genutzten Engine, keine neue Vendor-Kategorie.
- **Reaktivierung:** ausschliesslich über die bestehende, unveränderte `banner.js::activateBlockedScripts()`-Sequenz — keine zweite Consent-Engine, keine neue Frontend-Logik.

**ADR-36-AUSNAHME (bewusst, einmalig, dokumentiert):** Anders als jede andere Safe-by-Default-Schutzoption in diesem Plugin wird `google_tracking_shield` bei bereits **bestehenden** Installationen beim Update auf 1.0.7 **einmalig automatisch** aktiviert (`Macs_Cookie_Banner::maybe_migrate_google_shield()`, läuft in jedem Request-Kontext, gate-checked über den dedizierten Versions-Stamp `mcb_google_shield_migrated`). Begründung: die Schutzoption schliesst eine **bewiesene, aktive Compliance-Lücke**; das sonst geltende „Bestand wird nie ungefragt verändert" (ADR-36) würde diese Lücke auf allen bestehenden Produktivinstallationen unbegrenzt offen lassen, bis ein Betreiber zufällig manuell opt-in geht — für einen Compliance-kritischen Hotfix nicht vertretbar. Migration läuft **genau einmal**, für immer (Versions-Stamp-Gate); ein Betreiber, der danach manuell deaktiviert und speichert, wird **nie wieder** automatisch überschrieben. Fresh-Installs erhalten den Schutz weiterhin über den regulären, unveränderten ADR-36-Pfad (`get_recommended_defaults()` → `on_activate()`).
- **Administrativer Not-Aus:** Checkbox in den Plugin-Einstellungen (immer erreichbar, da wp-admin nie gebuffert wird) + zusätzliche, unabhängige `wp-config.php`-Konstante `MCB_DISABLE_GOOGLE_SHIELD` als Verteidigung in der Tiefe.

**Bewusst NICHT:** keine generische Vendor-Liste über GA4/GTM/Ads hinaus, kein browserseitiger Netzwerk-Guard, kein CSP, keine Umgestaltung/Entfernung der fünf bestehenden Compat-Module (`avada-compat`, `avada-maps-compat`, `avada-code-compat`, `meta-social-compat`, `yotu-compat` — bleiben unverändert bestehen), keine zweite Consent-Engine, kein `MCB_CONSENT_VERSION`-Bump (Struktur des gespeicherten Consents ändert sich nicht).

**Bekannte, dokumentierte Grenze:** Tracking, das ausschliesslich zur Laufzeit im Browser dynamisch nachgeladen wird **ohne** dass der auslösende Code selbst als literaler `<script>`-Block im Server-Response vorliegt (z. B. via einer bereits erlaubten, unabhängigen Drittscript-Kette), sowie serverseitig/edge-seitig injiziertes Tracking ausserhalb von WordPress, bleiben unerfasst — deckungsgleich mit der bereits dokumentierten Restlücke der separaten „Universal Tracking Protection"-Architekturstudie. Erfasst wird jeder Fall, in dem der GA4-/GTM-/Ads-Ladecode selbst literal in der ausgelieferten HTML-Antwort steht (der ganz überwiegende Teil realer Integrationen, einschliesslich Google Site Kit, GTM-Plugins, Avada-Header-Feldern und des GTM-Container-Snippets samt dessen eigener Laufzeit-Nachladelogik).

**Folgen / offene Punkte:** `MCB_CONSENT_VERSION` unverändert. Runtime-Proof (Netzwerk-Traffic, Speicher, Page-Cache-Kompatibilität, Regressions-Matrix) erfolgt auf einer echten WordPress-Installation gemäss `RELEASE_CHECKLIST.md` — hier keine lokale PHP-/Browser-Ausführung möglich (Projektkonstante, siehe DEV_LOG). Verbindliche Referenz: `MASTER_HANDBUCH.md`.

## ADR-41: WP Rocket Delay JS darf Gating nicht aushebeln + PixelYourSite-Consent-Gating (umgesetzt in v1.0.8)

**Status:** Umgesetzt in v1.0.8 (2026-11-09), Phase 1 (Produktions-ZIP zum Test). Live-Runtime-Proof auf den Produktivsites steht aus (Freigabe Marcel).

**Kontext (bewiesen, Headless-Chrome-Messung 2026-11-08 auf drei Produktivsites, Details DEV_LOG „1.0.8"):**
1. **WP Rocket Delay JS hebelt das Shield-Gating aus.** Auf einer Avada-Site mit WP Rocket „Delay JavaScript execution" lud `googletagmanager.com/gtag/js` bei der ersten Maus-/Scroll-Bewegung — ohne Zustimmung und auch nach „Nur notwendige". Ausgeliefert wurde `<script type="text/rocketlazyloadscript" data-cookie-category="statistics" data-cookie-data-rocket-type="text/javascript" type="text/plain" async data-rocket-src="…gtag/js…">`. Ursache im WP-Rocket-Quellcode belegt (`inc/Engine/Optimization/DelayJS/HTML.php::replace_scripts()`): der JS-Typ wird über `/type\s*=\s*(["'])(?<type>.*)\1/iU` gelesen — **erstes** Vorkommen von `type=`, **ohne** Wortgrenze. Shield Layer A gab `data-cookie-type="text/javascript"` **vor** `type="text/plain"` aus, weil `WP_HTML_Tag_Processor` neu gesetzte Attribute alphabetisch serialisiert (lokal mit WP 7.1.4 nachgewiesen). WP Rocket hielt das Tag deshalb für JavaScript, verschob `type`/`src` in `data-rocket-*` und führte es bei Interaktion aus. Inline-Snippets (`transform_snippet()`: `type` zuerst) blieben korrekt unberührt — derselbe Mechanismus erklärt beide Beobachtungen. Offline zeichengenau reproduziert (echte WP-Rocket-Klasse, v1.0.7-Shield).
2. **PixelYourSite lädt das Meta Pixel ohne Zustimmung.** `fbevents.js`, `facebook.com/tr`-PageView, Cookies `_fbp`, `fr`, `pbid` und acht `pys_*` vor jeder Wahl und nach „Nur notwendige". PixelYourSite kennt nur eine feste CMP-Liste (Cookiebot, CookieYes, RCB, Cookie Notice, Consent Magic); seine Default-„Prior consent"-Werte feuern sofort. Das Pixel wird nicht als literaler Tag ausgegeben, sondern von `public.js` (Handle `pys`, regulär enqueued) zur Laufzeit geladen — für den Shield unsichtbar, für `script_loader_tag` sichtbar. Zusätzlich echot PYS roh einen pbid-Prefetch (`wp_head`, admin-ajax) und `<noscript>`-Pixelbilder. Serverseitige Conversions-API-Events laufen über `Consent()->checkConsent()`, gefiltert durch `pys_check_consent_by_gdpr` (die `pys_disable_*_by_gdpr`-Filter wirken serverseitig nur bei erkanntem Fremd-CMP).
3. **Cloudflare Rocket Loader ist kein Bypass.** Gemessen: Rocket Loader schreibt nur JS-Typen um (`<hash>-text/javascript`), `type="text/plain"` bleibt unangetastet; die Aktivierung nach Consent über `banner.js` funktioniert unter Rocket Loader (GA lädt erst nach „Alle akzeptieren").

**Entscheidung:**
- **Attribut-Fix an der Quelle (`google-tracking-shield.php`, Layer A):** `data-cookie-type` wird nur noch gesetzt, wenn der Originaltyp nicht leer und nicht `text/javascript` ist; sonst wird es entfernt. `banner.js::buildActiveScript()` fällt ohne `data-cookie-type` ohnehin auf `text/javascript` zurück — keine Frontend-Änderung.
- **`includes/wp-rocket-compat.php` (neu, immer aktiv):** `rocket_delay_js_exclusions` + Muster `data-cookie-category`. WP Rocket testet jedes Muster gegen den vollständigen Tag → jedes gegatete Script des Plugins bleibt von Delay JS unberührt, unabhängig von Attributreihenfolge und Modul. Bewusst ohne Option: reiner Bugfix, der das bestehende Gating wirksam hält; er blockiert, verzögert oder schreibt selbst nichts um. `banner.js` selbst wird bewusst **nicht** von Delay JS ausgenommen (Banner erscheint auf Delay-JS-Sites weiterhin erst bei der ersten Interaktion — UX-Frage, kein Compliance-Problem, da vorher nichts geladen wird).
- **`includes/pixelyoursite-compat.php` (neu, opt-in `pys_consent_gating`):** (1) `script_loader_tag` für Handle `pys` → `Consent_Codes::transform_snippet()` mit Kategorie `marketing` (alle PYS-Pixel unter Marketing; ein über PYS laufendes GA ist damit eine Kategorie strenger gegated). (2) `remove_action()` für `EventsManager::outputPbidPrefetch` und `outputNoScriptData` (versionstolerant über Klasse/Methode; ohne JS ist keine Zustimmung möglich; PYS fordert pbid nach Consent selbst an — lokal beobachtet). (3) `pys_check_consent_by_gdpr`: nur in nicht cachebaren Requests (admin-ajax, wc-ajax, REST, Nicht-GET) Verschärfung auf „nein", wenn `lscc_consent` die Kategorie nicht erlaubt; **lockert nie**, **wirkt nie im cachebaren Seiten-Render** (ein Page-Cache darf keinen Besucher-Consent einbacken). Cookie-Validierung wie `banner.js::isValidConsent()` (Version, `expiresAt`, `createdAt` + Lebensdauer, strikt boolesche Kategorie).
- **Safe by Default (ADR-36) unverändert:** `pys_consent_gating` recommended EIN für Neuinstallationen und im Restore-Set, strukturell AUS für Bestand. **Keine** ADR-40-artige Zwangsmigration — ADR-40 bleibt die einzige Ausnahme.

**Bewusst NICHT:** keine Erweiterung der Shield-Vendor-Liste (`GATED_VENDORS` bleibt `ga4`/`gtm`/`google_ads`; ADR-40 ist kein Präzedenzfall), keine generische Meta-Pixel-/Mailchimp-Auto-Blockade, kein Google Consent Mode v2 (das harte Blockieren ist strenger als „advanced"; „basic" entspricht faktisch dem bestehenden Verhalten), keine `banner.js`-Änderung, kein `MCB_CONSENT_VERSION`-Bump, keine Cookie-Löschung beim Widerruf.

**Bekannte Grenzen / offene Entscheidungen (Marcel):** *(Nachtrag 2026-11-09: Mailchimp, Widerruf und `#cookie-settings` sind durch ADR-42 entschieden und gelöst.)*
- **Mailchimp Site Tracking** (`chimpstatic.com/mcjs-connected/…`) wird auf einer gemessenen WooCommerce-Site ohne Consent geladen (roh geecho't, u. a. von „Mailchimp for WooCommerce", `add_inline_footer_script()`, abschaltbar per Plugin-Option bzw. Filter `mailchimp_add_inline_footer_script`). Nicht Teil dieses ADR — Konfiguration oder separates Modul.
- **Widerruf auf derselben Seite:** bereits gestartete Skripte laufen bis zum nächsten Seitenwechsel weiter (gemessen: ein GA-`collect`-Beacon beim Verlassen der Seite nach Widerruf); vor dem Widerruf gesetzte Cookies (`_ga`, `_fbp`, `pys_*`) bleiben bestehen, werden aber von keinem Skript mehr gelesen, da nach dem Reload alles blockiert ist. Härtung (Reload nach Consent-Reduktion, `ga-disable-<ID>`, Cookie-Bereinigung) wäre eine `banner.js`-Änderung mit Vendor-Bezug → eigene Entscheidung.
- Andere Seitenoptimierer mit ähnlicher „erstes type="-Logik (LiteSpeed, Perfmatters, Flying Scripts) sind durch den Attribut-Fix mitgeschützt, aber nicht einzeln live verifiziert.

**Folgen:** `MCB_CONSENT_VERSION` unverändert. Validierung: PHP-Lint, Pipeline-Harness mit echter WP-Rocket-Delay-JS-Klasse (v1.0.7 rot / v1.0.8 grün), 18 Einzelprüfungen für das PYS-Modul, Headless-Chrome-E2E auf lokaler Fixture (echte WP-Rocket-Runtime, echtes `banner.js`, echtes PYS `public.js`). Testplan: `TESTPLAN_CONSENT_RUNTIME.md`. Verbindliche Referenz: `MASTER_HANDBUCH.md`.

## ADR-42: Mailchimp quellenunabhängig gaten (zweite, ausdrücklich freigegebene Ausnahme von Regel 1) + Widerruf-Härtung + `#cookie-settings` (umgesetzt in v1.0.8)

**Status:** Umgesetzt in v1.0.8 (2026-11-09), Phase 1. Entscheidung Marcel am 2026-11-09 (Rückfrage gemäss CLAUDE.md, beide Optionen vorgelegt): „Mailchimp quellenunabhängig" und „Cookie-Löschung mit fester kleiner Liste". Ziel: v1.0.8 erst freigeben, wenn auch Mailchimp und der Widerruf zuverlässig sind.

**Kontext (bewiesen):**
- Mailchimp Site Tracking (`chimpstatic.com/mcjs-connected/…`, MC.js: Popups, Site-/Pixel-Tracking, `mailchimp_*`-/`_mcid`-Cookies) lud auf einer WooCommerce-Site aus **zwei** Quellen ohne Consent: (a) „Mailchimp for WooCommerce" `add_inline_footer_script()` (roh ausgegeben), (b) ein von Hand in ein Avada-Codefeld eingefügtes Snippet mit anderer Connected-Site-ID. Für (b) gibt es keinen Plugin-Hook — ein Handle-basiertes Modul wie bei PixelYourSite reicht nicht. Das Pixel-Skript von „Mailchimp for WooCommerce" arbeitet nur mit geladenem MC.js (`window.$mcSite.pixel`) und braucht kein eigenes Gating.
- Widerruf (ADR-41-Messung): bereits laufende Skripte sendeten auf derselben Seite weiter (Meta-Pixel-Hit nach Widerruf, GA-`collect`-Beacon beim Verlassen der Seite); vorher gesetzte Cookies blieben bestehen.
- Ältere seitenspezifische Banner verlinken „Cookie Einstellungen" als `href="#cookie-settings"`; das Plugin kannte diesen Hash nicht.

**Entscheidung:**
1. **Mailchimp im Google Tracking Shield** (`google-tracking-shield.php`, gleiche Option `google_tracking_shield`, beide Layer): **genau eine** enge Nadel `chimpstatic.com/mcjs-connected` (`MAILCHIMP_NEEDLE`, `classify()`), Kategorie `marketing`. **Nicht** die `match_vendor()`-Klassifikation `mailchimp`, die auch das lose Wort „mailchimp" akzeptiert (würde z. B. die Lokalisierungsdaten von „Mailchimp for WooCommerce" sperren). GA4/GTM/Ads-Klassifikation unverändert. Weil die Option bei Bestandsinstallationen seit 1.0.7 aktiv ist (ADR-40-Migration), wirkt der Mailchimp-Schutz nach dem Update auf allen Sites mit eingeschaltetem Shield — von Marcel ausdrücklich so gewählt. Abschaltbar wie der Shield (Checkbox, `MCB_DISABLE_GOOGLE_SHIELD`).
2. **Widerruf-Härtung in `banner.js`** (`saveAndClose()`): wird mindestens eine zuvor erteilte Kategorie entzogen → `stopRunningTrackers()` (`window['ga-disable-<ID>']` für alle in `dataLayer`-`config`/`google_tag_manager` gefundenen Google-IDs der entzogenen Kategorie — `AW-`/`DC-` = Marketing, sonst Statistik; `gtag('consent','update', …denied)`; `fbq('consent','revoke')`), dann `cleanupCategoryCookies()`, dann **Reload**. Nach dem Reload bleibt jedes gegatete Script `type="text/plain"`. Beim nächsten Seitenaufruf mit gespeichertem Consent werden die Cookies verweigerter Kategorien erneut bereinigt (falls ein Script beim Entladen noch schrieb).
3. **Feste, kleine Cookie-Liste** (`revokeCookiePatterns`, nur Dienste, die das Plugin selbst gated): Statistik `_ga`, `_ga_*`, `_gid`, `_gat*`; Marketing `_gcl_*`, `_fbp`, `_fbc`, `pys*`, `last_pys*`, `pbid`, `mailchimp*`, `_mcid`. Löschung mit `Path=/` über alle Domain-Varianten (ohne Domain + jede Elterndomain bis zur registrierbaren Ebene). `lscc_consent` wird nie angefasst.
4. **`#cookie-settings`** (`bindSettingsHash()`): Klick auf jeden Link desselben Hosts, der auf `#cookie-settings` endet, öffnet die Einstellungen auf der aktuellen Seite (delegiert, Navigation verhindert); Aufruf einer URL mit `#cookie-settings` und `hashchange` öffnen ebenfalls; beim Schliessen wird der Hash per `history.replaceState` entfernt.

**Bewusst NICHT:** keine weiteren Vendoren im Shield (diese Ausnahme ist wie ADR-40 kein Präzedenzfall — jede weitere quellenunabhängige Erweiterung braucht eine eigene, ausdrückliche Entscheidung), keine Cookie-Löschung für Dienste ausserhalb der Liste, kein Löschen von Drittanbieter-Cookies (z. B. `fr` auf facebook.com — technisch für keine Seite möglich), kein HttpOnly-Cookie-Handling, kein `MCB_CONSENT_VERSION`-Bump, keine Unterstützung für `?cookies=settings`.

**Folgen / Grenzen:** Mailchimp-Popups und das Mailchimp-Pixel erscheinen erst nach Marketing-Consent; eingebettete Mailchimp-Formulare und MC4WP bleiben unberührt. Ein Widerruf lädt die Seite neu (bewusster UX-Preis für sofortige Wirkung). Cookies mit einem anderen `Path` als `/` werden nicht erfasst. Validierung: PHP-Prüfungen (Mailchimp gated, 5 False-Positive-Fälle unberührt, GA-Regression), E2E-Fixture unter echtem Hostnamen mit `.domain`-Cookies (21 Prüfungen: Hash, drei Linkvarianten, Voll- und Teil-Widerruf, `ga-disable` beim Entladen, keine JS-Fehler), 4-Schritte-Test inkl. Mailchimp. Verbindliche Referenz: `MASTER_HANDBUCH.md`, `CLAUDE.md` Regel 1 und 6.

## ADR-43: Meta Pixel quellenunabhängig gaten (dritte Ausnahme von Regel 1), PixelYourSite-Schalter einmalig einschalten (zweite ADR-36-Ausnahme), Seiten-Cache nach Update/Änderung leeren (umgesetzt in v1.0.9)

**Status:** Umgesetzt in v1.0.9 (2026-11-09), Phase 1. Entscheidungen Marcel am 2026-11-09 (Rückfrage gemäss CLAUDE.md): Meta Pixel „quellenunabhängig", PYS-Schalter „einmalig automatisch", Banner-Skript „nicht von Delay JS / Rocket Loader ausnehmen".

**Kontext (bewiesen, Live-Messung nach dem Update auf 1.0.8, Desktop + Mobil):**
1. Auf einer WooCommerce-Site lud das Meta Pixel trotz 1.0.8 vor jeder Wahl. Zwei Ursachen: (a) der PixelYourSite-Schalter stand auf der Bestandsinstallation planmässig auf AUS (ADR-41: keine Zwangsmigration) — erkennbar daran, dass `pys-js` ungegated und der pbid-Prefetch noch ausgeliefert wurde; (b) **ein zweites, von Hand eingefügtes Meta Pixel** (Block „Meta Pixel Code" im `<head>`, eigener Basiscode mit `connect.facebook.net/en_US/fbevents.js`, `fbq('init')`, `fbq('track','PageView')`, `<noscript>`-Bild), unabhängig von PixelYourSite — weder vom PYS-Modul noch vom Shield erfasst.
2. **Veralteter Cache nach dem Update:** WP Rocket lieferte nach dem Update auf 1.0.8 zunächst noch unter 1.0.7 gecachtes HTML (reaktiviertes GA-Tag) aus; nach `rocket_clean_domain()` war das HTML korrekt, **aber** zwei Sites lieferten weiterhin ein minifiziertes `banner.js` von **vor** 1.0.8 aus `wp-content/cache/min/` aus (15'769 Bytes, ohne Widerruf-Logik und `#cookie-settings`; die Originaldatei im Plugin war aktuell). `rocket_clean_domain()` leert die Minify-Dateien nicht (`rocket_clean_minify()` ist eine eigene Funktion).
3. Geprüft und verworfen: `nowprocket` als Script-Attribut — in der aktuellen WP-Rocket-Codebasis nur ein URL-Parameter (`?nowprocket=1`, `inc/API/bypass.php`), wirkt nicht auf Delay JS; der dokumentierte Weg ist `rocket_delay_js_exclusions` (seit 1.0.8 aktiv). `data-cfasync="false"` auf gegateten Tags ist wirkungslos, weil Rocket Loader `type="text/plain"` ohnehin nicht anfasst (gemessen). `pys-version-script` ist nur `console.log()`.

**Entscheidung:**
1. **Meta Pixel im Shield** (gleiche Option `google_tracking_shield`): `classify()` erkennt den Pixel-Ladecode nur, wenn **beide** Nadeln vorkommen (`connect.facebook.net` + `fbevents.js`) → `meta_pixel` / Marketing, als externes Tag (Layer A) und als Inline-Basiscode (Layer B). Neuer Layer C `remove_noscript_pixels()`: `<noscript>`-Blöcke mit `facebook.com/tr` werden entfernt (ohne JavaScript ist keine Zustimmung möglich). Unberührt: Social-SDK `sdk.js` (ADR-37), reine `fbq(...)`-Event-Aufrufe ohne Loader, `pysOptions`, PixelYourSite `public.js` (eigener Schalter), fremde `<noscript>`-Inhalte. Dritte, ausdrücklich freigegebene Ausnahme von Architekturregel 1 — kein Präzedenzfall.
2. **PixelYourSite-Schalter einmalig EIN** (`Macs_Cookie_Banner::maybe_migrate_pys_gating()`, Stamp `mcb_pys_gating_migrated`), Mechanik identisch zu ADR-40: Bestandsinstallationen erhalten den Schalter beim Update genau einmal; ein späteres manuelles AUS wird nie wieder überschrieben; Neuinstallationen über `get_recommended_defaults()`. Ohne aktives PixelYourSite ohne Wirkung. Zweite, ausdrücklich freigegebene ADR-36-Ausnahme. Hebt die Festlegung „keine Zwangsmigration" aus ADR-41 auf.
3. **Neues Modul `includes/cache-purge.php`:** Seiten-Cache leeren beim ersten Request nach Update/Aktivierung (Versions-Stamp `mcb_cache_purged_version` — funktioniert bei Auto-Update, ZIP-Upload und Dateiersatz, weil der **neue** Code den Purge selbst auslöst) und bei jeder echten Änderung der Plugin-Einstellungen (`update_option_lscc_options`/`add_option_lscc_options` — Speichern, Restore, Migrationen, Avada-Sync). Ausgeführt auf `wp_loaded`, höchstens einmal pro Request. Aufgerufen werden nur vorhandene, öffentliche Funktionen: WP Rocket `rocket_clean_domain()` **und** `rocket_clean_minify()`, LiteSpeed `litespeed_purge_all`, W3 Total Cache `w3tc_flush_all()`, WP Super Cache `wp_cache_clear_cache()`, SiteGround `sg_cachepress_purge_cache()`, Autoptimize `autoptimizeCache::clearall()`; Erweiterungs-Hook `mcb_purge_page_cache`.
4. **`banner.js` bleibt im Delay JS / Rocket Loader** (keine Ausnahme): sonst liefe das Banner vor dem noch verzögerten jQuery und würde gegatete, jQuery-abhängige Skripte (z. B. PixelYourSite) zu früh starten. Vor der ersten Interaktion lädt nachweislich kein Tracking. Kein `nowprocket`, kein `data-cfasync`.

**Bewusst NICHT:** keine weiteren Vendoren im Shield, kein Gating reiner `fbq`-Event-Snippets (sie werfen ohne Basiscode höchstens einen `ReferenceError` in ihrem eigenen Block; Events vor Consent gehen dadurch bewusst verloren), keine Purge-Integration für Edge-Caches ausserhalb WordPress (Cloudflare APO / „Cache Everything" — manuell, siehe RELEASE_GUIDE), kein `MCB_CONSENT_VERSION`-Bump.

**Validierung (lokal):** PHP-Prüfungen 23/23 (Meta Pixel inkl. echtem Live-Basiscode, 6 False-Positive-Fälle, GA-/Mailchimp-Regression, Migration inkl. „manuelles AUS bleibt", Cache-Purge inkl. „einmal pro Request" und „keine Änderung → kein Purge"); Regression ADR-41/42 grün; Browser-E2E mit rohem Meta Pixel, Desktop **und** Mobil: Schritte 1–2 ohne Requests an facebook.net/facebook.com/googletagmanager/google-analytics und ohne `_fbp`/`_ga`/`_gid`; Widerruf-/Hash-Test 21/21. Live-Vorher-Messung (1.0.8) Desktop + Mobil dokumentiert (DEV_LOG).

## ADR-44: Infrastruktur-Dienste ohne Einwilligung erkennen, führen und offenlegen — Frontend erst nach Bestätigung (umgesetzt in v1.1.0)

**Status:** Umgesetzt in v1.1.0 (2026-11-10). Auftrag aus dem Relaunch-Projekt einer Avada-/WPML-Site (WP Rocket, Optimole, Cloudflare ab Go-live, Google Fonts lokal). Entscheidungen Marcel am 2026-11-10 (Rückfrage gemäss CLAUDE.md): (1) erkannte Dienste erscheinen im Frontend **erst nach Bestätigung** durch den Betreiber; (2) Bannerzeile „so, dass wir nicht angreifbar sind, aber die Websites nicht kaputt und langsam macht"; (3) Release direkt veröffentlichen.

**Kontext:** Dienste wie ein Bild-CDN (Optimole), ein vorgeschalteter Reverse Proxy/CDN (Cloudflare) oder ein Seiten-Cache (WP Rocket) verarbeiten Besucherdaten (mindestens die IP-Adresse) ohne Einwilligung, weil die Website ohne sie nicht ausgeliefert werden kann. Sie dürfen nicht blockiert werden, müssen aber in der Datenschutzerklärung genannt werden. Bisher gab es dafür keine Unterstützung; nach Plugin-Wechseln ging die Offenlegung leicht vergessen.

**Entscheidung:**
1. **Neues Modul `includes/infra-services.php`**, Option `lscc_infra_services` (nicht autoloaded).
2. **Erweiterbares Register** (`registry()`, Filter `mcb_infra_service_registry`, Slug → Dienst): Optimole (`optimole-wp`, HTML `.i.optimole.com`), Cloudflare (Plugin `cloudflare`, HTML `/cdn-cgi/`, Header `server: cloudflare`, `cf-ray`), WP Rocket (`wp-rocket`). Weitere (Jetpack Site Accelerator, Bunny CDN …) werden als Register-Eintrag ergänzt.
3. **Erkennung ohne neue Requests:** aktive Plugins (`active_plugins`, Multisite inkl. netzwerkweit) — in wp-admin gedrosselt (12 h, sofort nach Plugin-(De-)Aktivierung) und beim Öffnen der Liste; HTML + Response-Header aus **dem einen** Request, den der Privacy Check ohnehin macht (`fetch_html()` liefert dafür zusätzlich `server`/`cf-ray`). Google Fonts extern (`fonts.googleapis.com`/`fonts.gstatic.com`) = **PROBLEM** mit Empfehlung „Schriften lokal laden" (kein Offenlegungsfall); Avada `gfonts_load_method=cdn` = **WARNUNG**.
4. **Liste „Dienste ohne Einwilligung (offenlegungspflichtig)"** (Admin → Mac's Cookie Banner → Offenlegung): erkannte Dienste werden automatisch eingetragen (Kennzeichen „automatisch erkannt", Datum, Signale); manuelle Einträge werden von der Erkennung nie verändert oder gelöscht; ein nicht mehr erkannter Dienst wird nur markiert („nicht mehr erkannt – zuletzt erkannt am …"), nie entfernt. Erkennungsstand pro Scan-Typ (`plugin`/`page`): ein Eintrag gilt als aktuell erkannt, wenn ihn ein Scan-Typ in seinem letzten Lauf gesehen hat — so markiert ein Plugin-Scan einen reinen Header-Dienst (Cloudflare) nie fälschlich als verschwunden. Neu erkannte Dienste → Admin-Notiz bis zum Öffnen der Liste.
5. **Frontend nur nach Bestätigung** (Checkbox „Auf der Website anzeigen" pro Eintrag) — Architekturregel 3 („keine Auto-Hinweise im Frontend") bleibt damit unverändert gültig. Shortcode `[lscc_privacy_services heading="h3"]`: pro bestätigtem Dienst Anbieter (Firma, Sitz), Zweck, verarbeitete Daten, Rechtsgrundlage, Drittlandübermittlung, Link zur Datenschutzerklärung des Anbieters. Bannerzeile „Technisch notwendige Dienste (ohne Einwilligung): …" in den Banner-Einstellungen, ohne Schalter.
6. **Bannerzeile Standard AN — auch im Bestand.** Weil nur bestätigte Dienste erscheinen, ändert sich das Banner beim Update auf **keiner** Site (ADR-27/ADR-36 eingehalten): die Zeile erscheint erst, wenn der Betreiber einen Dienst bestätigt. Reines Server-HTML: kein Skript, kein Request, keine messbare Ladezeit.
7. **Texte DE/EN/FR** (Sprache = aktive Locale, also WPML/Polylang-Seitensprache; andere Sprachen → EN), Schweizer Rechtschreibung (kein „ß"), förmlich. Jeder Text (inkl. Kurzbezeichnung und Link) pro Sprache überschreibbar; leeres Feld = Vorlage. Die Einstellungsseite weist deutlich darauf hin, dass die Texte Vorlagen sind und rechtlich geprüft werden müssen. **Anbieterangaben ausschliesslich aus offiziellen Anbieterseiten**, Quellen mit Zitaten als Code-Kommentar je Register-Eintrag (abgerufen 2026-11-10): Cloudflare-Datenschutzerklärung (Cloudflare, Inc., 101 Townsend St., San Francisco; EU-U.S. DPF inkl. UK-Erweiterung und Swiss-U.S. DPF; IP-Adressen, Routingdaten) + Cloudflare-Cookie-Doku (`__cf_bm`, „strictly necessary", Empfehlung zur Offenlegung); Optimole-Datenschutzerklärung (Vertigo Studio SA, Bukarest) + Optimole-Doku (Amazon CloudFront; IP-Adresse und User-Agent pro Bildabruf) + AWS-DPF-Seite (EU-U.S. und Swiss-U.S. DPF); WP-Rocket-Mentions-légales (SAS WP MEDIA, Lyon).
8. **Privacy Check, neuer Abschnitt „Offenlegung":** pro Eintrag Status OK/FEHLT — OK, wenn die Datenschutzseite (`privacy_url_override` → `url_to_postid`, sonst WP-Datenschutzseite) den Dienstnamen enthält oder den Shortcode **und** der Dienst bestätigt ist (Shortcode vorhanden, Dienst unbestätigt → FEHLT mit Hinweis). Gelesen wird der Seiteninhalt aus der Datenbank — kein Request, keine Änderung.
9. **Cache:** Speichern der Liste fordert den Seiten-Cache-Purge an (ADR-43). Reine Erkennungs-Schreibvorgänge lösen bewusst **keinen** Purge aus (sonst täglicher Cache-Verlust).

**Bewusst NICHT:** kein Blockieren/Gaten dieser Dienste, keine Bearbeitung der Datenschutzseite, keine neuen externen Requests, kein Crawl, keine Änderung an Consent-Logik, Tracking-Schutz (ADR-40/42/43) oder WP-Rocket-Kompatibilität (ADR-41), kein `MCB_CONSENT_VERSION`-Bump, keine Uninstall-Routine (wie bei allen bestehenden Optionen).

**Validierung:** PHP-Lint; 46 Einzelprüfungen (37 Modul + 9 Save-Handler) (Register vollständig/ohne „ß"/Sie-Form, Erkennung Plugins/HTML/Header/Fonts/Avada, Datenmodell inkl. „manuell unverändert", „nicht mehr erkannt", „keine Löschung", Shortcode/Bannerzeile nur nach Bestätigung, DE/EN/FR/Fallback, Override + Escaping, Offenlegungsstatus, Save-Handler inkl. „Erkennungsdaten nie aus dem Formular", `javascript:`-URL verworfen, Purge); Erkennung auf echten Antworten (Staging-Site: Optimole; Cloudflare-Site: Optimole + Cloudflare über HTML und Header); Sichttest Bannerzeile Desktop + Mobil; Consent-Regression 4 Schritte grün.

## ADR-45: Plugin-ZIP nur mit Laufzeit-Dateien — Positivliste und harte Inhaltsprüfung im Build (umgesetzt in v1.1.1)

**Status:** Umgesetzt in v1.1.1 (2026-11-10). Auftrag Marcel nach einem Fund auf einer Live-Site: Dateien wie `DEV_LOG.md` und `CLAUDE.md` waren unter `/wp-content/plugins/macs-cookie-banner/` öffentlich abrufbar.

**Kontext:** Das Release-ZIP enthielt alle versionierten Dateien. Ab v1.0.5 (erstes Release im Repo `macs-cookie-banner`) waren es 16 Entwickler-Dateien (Projekt-Doku `*.md`, `.gitignore`, README/`composer.json` von plugin-update-checker). Seit v1.0.8 sind es 24: Mit der Multi-PC-Umstellung (2026-09-16) kamen `CLAUDE.md`, `MULTI_PC_SETUP.md`, `INVENTUR_VORLAGE.md`, `.gitattributes` und `tools/` ins Repo, `TESTPLAN_CONSENT_RUNTIME.md` mit v1.0.8. Darin standen eine Kunden-Domain, der Release-Ablauf und interne Entscheidungen. `tools/build-zip.ps1` nahm `git ls-files` ohne Ausschluss. RELEASE_GUIDE beschrieb das als Absicherung („Dateiliste strikt aus `git ls-files`"), weil es `.git/`, `.claude/` und `_BUILD_OUTPUT/` fernhält. Die Release-Prüfungen (zweiphasiger Workflow, RELEASE_CHECKLIST, Release-Verifikation) prüften Version, Struktur (Top-Level-Ordner, Hauptdatei, Forward-Slash), SHA-256 und Byte-Identität von Test- und Release-ZIP, aber nie den **Inhalt** gegen eine Liste dessen, was ins Plugin gehört. Die Byte-Identität bestätigte deshalb immer dasselbe zu grosse Artefakt.

**Entscheidung:**
1. **Positivliste in `tools/build-zip.ps1`** (Quelle bleibt `git ls-files`, also nur versionierte Dateien): `macs-cookie-banner.php`, `uninstall.php` und `readme.txt` (falls vorhanden), `includes/`, `assets/`, `languages/*.mo|*.po|*.pot`. Neue Laufzeit-Ordner oder Laufzeit-Dateien im Root müssen bewusst in die Positivliste aufgenommen werden.
2. **Sperrliste**, die auch innerhalb der Positivliste gilt: `*.md`, jede Datei und jeder Ordner mit Punkt am Anfang (damit auch `.claude/`, `.gitignore`, `.gitattributes`), `tools/`, `tests/`, `node_modules/`, `_BUILD_OUTPUT/`, `composer.json`, `composer.lock`, `package.json`, `package-lock.json`. Damit fallen README.md und `composer.json` von plugin-update-checker unter `includes/` weg; `license.txt` bleibt (Lizenzpflicht).
3. **Harte Prüfung des fertigen ZIPs:** Das geschriebene ZIP wird neu geöffnet. Jeder Eintrag muss unter `macs-cookie-banner/` liegen, auf der Positivliste stehen und darf keine Sperrregel verletzen; die Hauptdatei muss vorhanden sein. Sonst wird das ZIP gelöscht und der Build bricht ab. Die Prüfung ist bewusst unabhängig von der Filterung (Negativtest: Filter abgeschaltet → 24 Verstösse, ZIP gelöscht).
4. **`.gitattributes` `export-ignore`** für dieselben Pfade als zweite Absicherung (GitHub-Quell-ZIP, `git archive`).
5. **RELEASE_CHECKLIST:** verbindlicher Schritt „ZIP-Inhalt gegen Positivliste prüfen" bei jedem Release, zusätzlich zur Prüfung im Skript.

**Laufzeit-Prüfung:** plugin-update-checker liest lokal nur `readme.txt` (nicht vorhanden) und sucht `CHANGELOG.md` nur als Ersatz, wenn das GitHub-Release keine Notes hat. Die Changelog-Anzeige kommt aus den Release-Notes. Kein Laufzeit-Code liest eine der entfernten Dateien.

**Bewusst NICHT:** keine Änderung an Plugin-Funktionen oder Texten; keine Änderung an alten Release-Assets (1.0.5–1.1.0 enthalten die Dateien weiterhin); keine Umschreibung der Git-Historie. Das GitHub-Repo `macs-cookie-banner` ist öffentlich, die Entwickler-Dateien sind dort weiterhin einsehbar. Ob das Repo privat wird oder Inhalte entfernt werden, entscheidet Marcel separat (PUC braucht bei einem privaten Repo ein Token).

**Validierung:** Negativtest der Endprüfung (s. o.); Regelfälle für Positiv- und Sperrliste; Inhalt 1.1.1 = Inhalt 1.1.0 ohne die 24 Entwickler-Dateien (Dateiliste und Bytes aller Laufzeit-Dateien verglichen, einzige Abweichung `macs-cookie-banner.php` = Versionsnummer); PHP-Lint aller PHP-Dateien im ZIP; alle `require_once`-Ziele im ZIP vorhanden; `git archive` ohne Entwickler-Dateien.

## ADR-46: Reopen-Button wird beim Scrollen kompakt — Opt-in im Bestand, an bei Neuinstallation (umgesetzt in v1.2.0)

**Status:** Umgesetzt in v1.2.0 (2026-11-14). Auftrag Marcel: Der Button «Cookie-Einstellungen» (fixed unten rechts 24/24 px, 14 px fett, Padding 10/15 px, Radius 6 px, Schatten `0 10px 30px rgba(0,0,0,.22)`, mit ×) soll beim Scrollen weniger Platz einnehmen. Auslöser war u. a. eine Avada-Site, auf der der «Nach oben»-Pfeil (unten rechts 12 px, 34×34 px) unter dem Button lag.

**Kontext:** Der Button ist nach dem Consent dauerhaft sichtbar, weil er der Widerrufsweg ist. In voller Grösse überdeckt er auf Mobilgeräten Inhalte und kollidiert mit Theme-Elementen. ADR-27 verlangt für darstellungsverändernde Features: Bestand unverändert, Opt-in, Hinweis statt stiller Änderung.

**Entscheidung:**
1. **Kompaktzustand per Klasse `lscc-reopen--compact`**, gesetzt von `banner.js::initReopenCompact()`: passiver `scroll`/`resize`-Listener mit `requestAnimationFrame`. Kompakt, wenn `scrollY > min(Schwelle, Viewport-Höhe)`, also standardmässig ab 100 px und spätestens nach dem ersten Bildschirm. Mit Selektor: kompakt, sobald die Unterkante des Elements über dem oberen Bildrand liegt. Ungültiger oder fehlender Selektor → Scrollweite. Beim Laden wird der Zustand vor dem ersten Einblenden gesetzt (kein Aufblitzen der vollen Version).
2. **Darstellung:** 48×48 px rund (Option quadratisch, Radius 6 px; Grösse 44–64 px), Inline-SVG-Cookie (`currentColor`, `aria-hidden`), gleiche Farben und gleicher Schatten wie die volle Version (die Preset-Schatten bleiben). Die kompakten Regeln stehen hinter den Presets und gewinnen über deren Padding und Radius.
3. **Barrierefreiheit:** Label nur visuell versteckt (Clip-Technik), `aria-label` auf dem Button = übersetzte Beschriftung (immer, auch in der vollen Version, damit der zugängliche Name stabil ist und das × nicht mitliest), × im Kompaktzustand ausgeblendet, Klickfläche ≥ 44 px (`min-width`/`min-height`), Fokus-Outline unverändert.
4. **Ausklappen (Klasse `lscc-reopen--peek`):** nur bei echter Maus (`(hover: hover) and (pointer: fine)`) oder `:focus-visible`; abschaltbar. Im ausgeklappten Zustand ist der Button mindestens so hoch wie der kompakte, sonst verlöre ein Mauszeiger am oberen Rand den Button und er würde flackern.
5. **Übergang ca. 200 ms** (Klasse `lscc-reopen--morph`): Breite, Höhe und Radius werden vor dem Wechsel gemessen, ohne Transition festgesetzt und dann animiert (FLIP). Bei `prefers-reduced-motion` keine Animation (JS und CSS).
6. **Bestand AUS, Neuinstallation AN** (ADR-27/ADR-36): Struktur-Default `reopen_compact = false`, Fresh-Install-Seeding über `get_recommended_defaults()`. Die Restore-Aktion setzt die Option nicht zurück (Darstellung, nicht Datenschutz). Hinweis «Neue Funktion verfügbar» auf der Einstellungsseite, bis einmal mit der neuen Option gespeichert wurde.
7. **Öffentliche CSS-Variablen** (nie vom Plugin gesetzt, daher auf `:root`/`body` überschreibbar): `--mcb-reopen-offset-x`, `--mcb-reopen-offset-y`, `--mcb-reopen-size`, `--mcb-reopen-left` / `--mcb-reopen-right`. Ohne sie greifen die bisherigen Werte; die Seitenwahl bleibt zusätzlich die Admin-Option «Position».
8. **WP Rocket «Remove Unused CSS»:** Die drei Laufzeitklassen werden über `rocket_rucss_safelist` (WP Rocket ≥ 3.11, im Quellcode belegt: `inc/Engine/Optimization/RUCSS/Jobs/Manager.php`) mit der dokumentierten Wildcard-Syntax `(.*)` freigegeben. Der Filter wird auch im Admin-/Hintergrundkontext registriert, weil WP Rocket die Jobs über den Action Scheduler sendet. «Used CSS» leert WP Rocket bei einem Plugin-Update nicht; die Einstellungsseite weist darauf hin.

**Bewusst NICHT:** keine Änderung an Consent-Logik, Widerruf, Tracking-Schutz oder dem Delay-JS-Ausschluss; kein Framework; kein IntersectionObserver-Zweitpfad (ein Scroll-Pfad deckt Schwelle und Element ab); keine automatische Aktivierung im Bestand (dafür bräuchte es eine ausdrücklich freigegebene Ausnahme von ADR-27); kein eigenes Leeren von WP-Rocket-«Used CSS» (keine stabile öffentliche Funktion).

**Validierung:** 28 PHP-Prüfungen (Bestand AUS / Neuinstallation AN, Markup, Grenzen, Selektor-Sanitizing inkl. Attribut-Ausbruch, Formular ohne Häkchen, `aria-label` DE/EN/FR) + 4 Prüfungen RUCSS-Safelist; 43 Browserprüfungen mit Chrome (Desktop 1366×860 und Mobil 390×844 mit Touch), dreimal hintereinander grün: Funktion aus = pixelgleich zu 1.1.1, Schwelle (100 px noch voll, darüber kompakt), Übergang in beide Richtungen, 48×48/rund/gleiche Farbe und gleicher Schatten, × aus, Label versteckt, Hover und Tastatur klappen aus (kein Flackern), Enter/Klick/Tippen öffnet die Einstellungen, danach wieder kompakt, reduzierte Bewegung, Element-Modus, ungültiger/fehlender Selektor, Obergrenze erster Bildschirm, Position «Versteckt», Icon in voller Version, Ausklappen aus, CSS-Variablen, quadratisch, Presets Modern/Premium, Avada-Pfeil ohne Überlappung, keine JS-Fehler. Consent-Regression (8 Schritte, Desktop + Mobil, WP-Rocket-Fixture) und WP-Rocket-Pipeline-Prüfung grün.

## ADR-47: Floating-Button mit drei Darstellungsvarianten — Icon als Standard für Neuinstallationen, Migration beim Lesen (umgesetzt in v1.3.0)

**Status:** Umgesetzt in v1.3.0 (2026-11-14; Arbeitsnummer 1.2.1 vor der Veröffentlichung auf Entscheidung Marcel nach VERSIONING.md auf MINOR korrigiert). Auftrag Marcel: drei klar auswählbare Varianten statt getrennter Verkleinerungs-Optionen; «Nur Cookie-Symbol» als neuer Standard für Neuinstallationen; bestehende Websites dürfen sich nicht ungefragt verändern.

**Kontext:** v1.2.0 (ADR-46) kannte nur «beim Scrollen verkleinern» mit Schwelle oder Selektor. Gewünscht sind zusätzlich ein reines Icon von Anfang an und eine Verkleinerung, die sich am Hero orientiert. Auf echten Avada-Seiten (drei Kundensites) steckt `fusion-builder-row-1` teils in der **Header**-Zeile; der Hero ist der erste Container in `#main .post-content` (Zeilennummer wechselnd: row-1, row-2, row-4). `#sliders-container` ist dort leer.

**Entscheidung:**
1. **Option `reopen_style`** = `icon` | `full` | `hero`. Neuinstallation: `icon` (Seeding über `get_recommended_defaults()`, ADR-36). Nicht Teil der Restore-Keys.
2. **`icon`** wird serverseitig mit `lscc-reopen--compact` gerendert: kein JS, kein Scroll-Listener, kein Aufklappen (das Peek-Verhalten ist an `data-compact` gebunden, das nur `hero` trägt). Form/Grösse aus `reopen_compact_shape`/`reopen_compact_size`, Farben/Schatten/Position wie bisher.
3. **`full`** = Button wie bisher; `reopen_show_icon` gilt für `full` und `hero` (volle Version).
4. **`hero`** = Verhalten aus ADR-46 (Übergang, reduzierte Bewegung, Aufklappen abschaltbar) mit Hero-Auflösung in `banner.js::initReopenCompact()`: (1) `reopen_compact_selector`, (2) bei `reopen_hero_auto` die dokumentierte Kandidatenliste `[data-mcb-hero]`, `#hero`, `.hero`, `#sliders-container`, `.fusion-page-title-bar`, `.fusion-tb-page-title-bar`, `#main .post-content > .fusion-fullwidth`, `.wp-block-cover` – nur gültig, wenn das Element im ersten Bildschirm beginnt (Oberkante < 75 % Viewport) und 120 px bis 1,5 Viewport-Höhen hoch ist; einmal neu bestimmt bei `load` (Bilder/Schriften), (3) Ersatz: Scrollweite (Standard 100 px, höchstens erster Bildschirm).
5. **Migration ohne Schreibzugriff** in `sanitize_options()`: Fehlt `reopen_style`, wird es aus `reopen_compact` abgeleitet (an → `hero` mit `reopen_hero_auto = false`, aus/fehlend → `full`). Damit bleibt jede bestehende Website exakt wie vorher; erst Speichern persistiert die neue Option. Die Ableitung ist idempotent (getestet).

| Stand vor dem Update | Darstellung ab 1.3.0 | Verhalten |
|---|---|---|
| 1.1.x oder älter (Option nie gespeichert) | Immer vollständig | unverändert, pixelgleich zu 1.1.1 |
| 1.2.0, Verkleinerung aus | Immer vollständig | unverändert |
| 1.2.0, Verkleinerung an | Beim Verlassen des Hero-Bereichs verkleinern | wie 1.2.0: Selektor, Scrollweite, Form, Grösse, Ausklappen und Icon übernommen; automatische Hero-Erkennung **aus** (gab es in 1.2.0 nicht) |
| Neuinstallation 1.2.0 (Verkleinerung an geseedet) | Beim Verlassen des Hero-Bereichs verkleinern | wie 1.2.0 (s. o.) |
| Neuinstallation ab 1.3.0 | Nur Cookie-Symbol | neuer Standard |

6. **`reopen_compact` wird mitgeführt** (= `reopen_style` ≠ `full`), damit ein Rückweg auf 1.2.0 eine ähnliche Darstellung zeigt.
7. **Einstellungsseite:** Auswahl «Darstellung des Floating-Buttons» mit «Nur Cookie-Symbol (Standard)», «Immer vollständig anzeigen», «Beim Verlassen des Hero-Bereichs verkleinern»; Zeilen tragen `data-mcb-style`, ein kleines Inline-Skript blendet nur die passenden ein (ausgeblendete Felder werden trotzdem gespeichert, ohne JS bleiben alle sichtbar). Hinweis nach dem Update (ADR-27 Punkt 3) nennt die unveränderte Darstellung, bis gespeichert wurde.
8. **WP Rocket RUCSS:** Safelist zusätzlich `(.*).lscc-reopen--square(.*)` und `(.*).lscc-reopen--with-icon(.*)` (serverseitige Klassen, die nach einem Variantenwechsel in einem älteren «Used CSS» fehlen würden).

**Bewusst NICHT:** keine automatische Ausweichlogik für Floating-Elemente anderer Themes/Plugins. Die Lage des Avada-«Nach oben»-Pfeils ist je Website verschieden (z. B. rechts 75 px/unten 30 px auf einer Kundensite, 12 px auf der Staging-Site); Konflikte werden über Offset, Position oder die CSS-Variablen `--mcb-reopen-*` gelöst. Keine Änderung an Consent-Logik, Widerruf, Tracking-Schutz, Delay-JS-Ausschluss. Kein Datenbank-Schreibzugriff beim Update.

**Validierung:** 31 PHP-Prüfungen (Migrationsmatrix, Idempotenz, Formular-Speichern inkl. ungültiger Variante, Markup je Variante, `aria-label` DE/EN/FR × 3 Varianten) + 28 PHP-Prüfungen aus 1.2.0 + 4 Safelist-Prüfungen; 54 Browserprüfungen (Chrome, Desktop 1366×860 und Mobil 390×844 mit Touch, dreimal grün): Neuinstallation Icon von Anfang an, kein Aufklappen bei Hover/Fokus, Fokus sichtbar; Bestand pixelgleich zu 1.1.1; «Immer vollständig» behält den Text; Hero verlassen/betreten mit Übergang; Avada-Struktur erkennt den Inhalts-Hero und nicht die Header-Zeile; ohne Hero und bei zu hohem Block greift die Scrollweite; migrierte 1.2.0-Site verhält sich wie 1.2.0; Öffnen per Klick, Tippen und Tastatur in allen Varianten; Einstellungsseite zeigt je Variante nur die passenden Felder, Hinweis und Übernahme der 1.2.0-Werte; keine JS-Fehler. Regression: 43 Browserprüfungen aus 1.2.0 grün; Consent-Regression 8 Schritte Desktop + Mobil mit altem und neuem Button-Markup grün; WP-Rocket-Pipeline grün.

**Nachtrag zu ADR-47 (2026-11-17):** Der Punkt «Bewusst NICHT: keine automatische Ausweichlogik» und der Entscheid vom 2026-11-14 («keine Automatik für den Avada-Pfeil») sind durch **ADR-48** abgelöst. Es gibt weiterhin kein Ausweichen, sondern ein Ruhen am Seitenende; der Avada-Pfeil ist über die konfigurierbare Selektorliste einbezogen.

## ADR-48: Schwebende Bedienelemente ruhen am Seitenende — Standard an, auch im Bestand (umgesetzt in v1.4.0)

**Status:** Umgesetzt in v1.4.0 (2026-11-17). Entscheid Marcel vom 2026-11-17 nach einer Zwischenlösung mit erhöhter Fussleiste: «Wenn man unten ankommt, dann verschwinden diese Symbole … nach 5 Sekunden … Und bei Action, Maus-Action, irgendwas-Action kommen sie wieder hervor … im Plugin … wir haben ja fast nur Avada-Seiten.» Referenz: Übergangslösung der Staging-Site (mu-plugin `ko-cookie-compact.php` 1.1.0, Teil 2), dort mit Playwright gemessen.

**Kontext:** Am Seitenende deckte der runde Floating-Button (48 px, 24 px vom Rand) auf Tablets und Laptops (768–1280 px) das Ende des Footer-Links «Datenschutz» ab; auf Avada-Websites lag zusätzlich `#toTop` über der Mitte desselben Links. Lokal nachgestellt (Testseite A): Treffertest Anfang/Mitte/Ende von «Datenschutz» = Link / `#toTop` / `.lscc-reopen`.

**Entscheidung:**
1. **`banner.js::initReopenRest()`**, nur bei `data-rest="1"` (nie bei Position «hidden»). Zustand als Klasse `mcb-reopen-rest` auf `<html>`, beim Zurückkommen 0,4 s `mcb-reopen-back`. Weitere Elemente werden mit dem Attribut `data-mcb-rest-with` markiert (kein Inline-Stil auf fremden Elementen).
2. **Timer-Modell:** Jede Aktivität (scroll, wheel, touchmove, keydown; touchstart/mousemove ausserhalb des 140-px-Randbandes auf der Button-Seite, mousemove gedrosselt auf 150 ms; Verlassen eines Elements mit Zeiger oder Fokus; Schliessen des Banners) startet **den einen** Timer neu. Erst wenn er abläuft, wird geprüft, ob die Seite am Ende ist (Dokumenthöhe − 2 px; kurze Seite zählt), ob nichts beschäftigt ist (Hover, Fokus, aufgeklappt) und ob der Button sichtbar ist. **Abweichung vom Auftrag 4.3 (bewusst):** statt «im Scroll-Pfad Arithmetik mit zwischengespeicherter Dokumenthöhe (ResizeObserver)» liest der Scroll-Pfad gar nichts mehr aus dem Layout. Grund: Auch das Lesen von `scrollY` erzwingt eine Stil-/Layout-Neuberechnung, wenn zuvor ein Hover oder der eigene Klassenwechsel den Stil verändert hat (im Trace gemessen: 2–4 erzwungene Neuberechnungen à 0,2–0,4 ms). Mit dem Timer-Modell: 0 im Trace, kein ResizeObserver, keine zwischengespeicherte Höhe nötig; die Fensterhöhe für das Randband wird bei `resize` zwischengespeichert.
3. **CSS:** im Ruhezustand `opacity:0`, `visibility:hidden` (verzögert um 0,7 s), `pointer-events:none`, Übergang `opacity 0.7s` — mit `!important` **nur im Ruhezustand**, damit Theme-Regeln wie `#toTop.fusion-to-top-active { opacity: .9 }` nicht gewinnen. Einblenden als Animation 0,35 s. Bei `prefers-reduced-motion` kein Übergang und keine Animation. Keine `transition`-Kurzschreibweise auf `.lscc-reopen` ausserhalb des Ruhezustands (Verwandlung aus ADR-46 unberührt).
4. **Optionen:** `reopen_rest` (bool, Standard **true**), `reopen_rest_delay` (2–30 s, Standard 5), `reopen_rest_with` (Selektoren, Standard `#toTop`, Zeichen-Allowlist von `sanitize_css_selector()`, max. 300 Zeichen; fehlender Key → Standard, geleertes Feld bleibt leer). Nicht in den Restore-Keys. Markup `data-rest`, `data-rest-delay`, `data-rest-with` (escaped).
5. **Ausnahme von ADR-27 (einmalig, Entscheid Marcel vom 2026-11-17, «das muss auf allen Websites okay sein»):** Der Struktur-Default `true` greift auch als Read-Time-Fallback auf bestehenden Installationen. Kein Datenbank-Schreibzugriff beim Update; die Checkbox ist der Not-Aus. Option aus = keine Listener, pixelgleich zu 1.3.0.
6. **Ungültige Selektoren:** erst die ganze Liste, bei Fehler jeder Teil einzeln; ungültige Teile werden ignoriert (kein JS-Fehler).
7. **WP Rocket RUCSS:** Safelist zusätzlich `(.*).mcb-reopen-rest(.*)`, `(.*).mcb-reopen-back(.*)`, `(.*)data-mcb-rest-with(.*)`. Delay-JS-Ausnahme unverändert.
8. **README:** «Die Positionierung läuft rein über CSS» bleibt richtig; das Ruhen ist eine Klasse, keine Positionsänderung.

**Bewusst NICHT:** kein Ausweichen und kein Verschieben des Buttons, kein `padding-bottom` auf `body`, kein MutationObserver, kein Polling, keine Intervalle; keine Änderung an Consent-Logik, Widerruf, Tracking-Schutz, Delay-JS-Ausschluss oder `MCB_CONSENT_VERSION`.

**Nebenbefund (gemeldet, nicht geändert):** `@media (max-width: 420px) { .lscc-reopen { --lscc-reopen-ox: 10px; --lscc-reopen-oy: 10px } }` in `banner.css` greift nie, weil der Button dieselben Variablen inline setzt (gemessen 24/24 px auf 360–412 px).

**Validierung:** 26 PHP-Prüfungen (Defaults, Fallback im Bestand, Formular/Not-Aus, Grenzen, Selektor-Sanitizing, Markup je Variante, Position «hidden», Restore-Keys) + Regression 31/28/4. 78 Browser-Abnahmeprüfungen (Chrome), dreimal hintereinander grün: Viewports 768×1024, 800×1280 (Touch), 1280×800, 1440×900, 390×844 (Touch) — unten zuerst sichtbar, nach 6 s Button und `#toTop` `visibility:hidden`, Treffertest an Anfang/Mitte/Ende von «Impressum» und «Datenschutz» = Link; Rückkehr bei wheel, scroll, Tab, mousemove oberhalb des Bandes, touchmove und touchstart oberhalb des Bandes in 1–31 ms, nicht bei Bewegung oder Tippen im Band; danach erneut Ruhe; Hover, Fokus und aufgeklappter Button verhindern das Ruhen; Klick, Enter und Tippen öffnen die Einstellungen; Seitenmitte nach 30 s kein Ruhen; kurze Seite; Varianten Icon/voll/Hero (inkl. K+O-Marker, Verwandlung unverändert); Wartezeit 2 und 30 s; Liste leer, zwei Selektoren, ungültiger Selektor; Position «hidden» ohne zusätzliche Listener; reduzierte Bewegung; Position oben rechts mit Header-Links; Option aus pixelgleich zu 1.3.0 ohne zusätzliche Listener; Bestand ohne Option aktiv. Leistung mit 4-facher CPU-Drosselung: keine Long Tasks, längster Aufruf aus `banner.js` ≤ 1 ms (Icon) bzw. ≤ 4,8 ms (Hero), 0 erzwungene Layouts aus dem Ruhen, kein Layout-Shift. Regression: 54 + 43 Browserprüfungen aus 1.2.0/1.3.0, Consent-Regression 8 Schritte Desktop + Mobil (altes und neues Markup), WP-Rocket-Pipeline.

## ADR-49: Cookie-Symbol für alle, Google Consent Mode v2, GTM-Kategorie, anonyme Zustimmungsrate, RUCSS-Korrektur (umgesetzt in v1.5.0)

**Status:** Umgesetzt in v1.5.0 (2026-11-29). Auftrag Marcel vom 2026-11-28 (inkl. Auftrag A-2026-037). Rückfragen beantwortet: Ruhen am Seitenende behalten, «wenn Ausblenden gesetzlich erlaubt ist in der EU und in der Schweiz»; Migration nur ohne gespeicherte Wahl ab 1.3.0; GTM/Google-Tag im Bestand weiter mit «Statistik».

**Rechtliche Einordnung des Ruhens (geprüft, keine Rechtsberatung):** Schweiz — EDÖB-Leitfaden Cookies (Fassung Oktober 2025), Ziff. 3.12.7: «Die Einwilligung zur Verwendung nicht notwendiger Cookies muss jederzeit formlos und ohne Begründung widerrufen werden können. Der verantwortliche Webseiteninhaber hat den Seitenbesuchenden einfache Möglichkeiten anzubieten …»; unzulässig sind «administrative Schikanen». Eine dauernd sichtbare Schaltfläche wird nicht verlangt. EU — Art. 7 Abs. 3 DSGVO: Der Widerruf muss so einfach sein wie die Erteilung. Folgerung: Das kurze Ruhen ganz unten (Rückkehr bei jeder Aktivität) ist zulässig, solange zusätzlich ein jederzeit erreichbarer Link «Cookie-Einstellungen» besteht — darum prüft der Datenschutz-Check diesen Link.

**Entscheidung:**
1. **Cookie-Symbol:** `maybe_migrate_reopen_icon()` setzt einmalig (Stempel `mcb_reopen_icon_migrated`) `reopen_style = icon` für jede bestehende Installation ohne gespeicherten `reopen_style`; gespeicherte Wahl ab 1.3.0 bleibt. Einmaliger Hinweis (`mcb_reopen_icon_notice`) bis zum nächsten Speichern. **Ausdrückliche Ausnahme von ADR-27** (Datenbank-Schreibzugriff beim Update). Standardgrösse 44 px (Mindest-Klickfläche). Tooltip als `::after` mit `data-lscc-tooltip` bei `:hover` und `:focus-visible` (nur visuell; zugänglicher Name bleibt `aria-label`). `z-index` des Knopfs 9990 statt 99998: unter Theme-Overlays (Menüs, Chat, Avada `#toTop` 10000), über normalem Inhalt; Banner unverändert 99999.
2. **RUCSS:** Safelist zusätzlich `.lscc(.*)`, `.mcb-(.*)`, `(.*).lscc(.*)`, `(.*).mcb-(.*)` und `banner.css` (Pfad und URL). Einmal pro Version `apply_filters( 'rocket_saas_clean_all', array() )` auf `admin_init` (WP Rockets eigener «Clear Used CSS»-Weg, im Quellcode `inc/Engine/Saas/Admin/Clean.php` und `RUCSS/Admin/Subscriber::truncate()` belegt; braucht das Recht `rocket_remove_unused_css`, sonst nächster Versuch). Stempel `mcb_rucss_cleaned_version`. Keine WP-Rocket-Einstellung gespeichert.
3. **Consent Mode v2:** `render_consent_mode()` auf `wp_head` Priorität −1000; Standard denied (4 Signale, `wait_for_update` 500), danach Update aus gespeicherter, gültiger Wahl (gleiche Prüfung wie `banner.js`: Version, Ablauf, Lebensdauer). Markiert mit `data-mcb-consent-mode`, `data-cfasync="false"`, `data-no-defer`, `data-no-optimize`, `data-no-minify`; WP-Rocket-Delay-Ausnahme `mcb-consent-mode`; Tracking-Schutz überspringt es. `banner.js::updateConsentMode()` vor `activateBlockedScripts()`. Option `google_consent_mode` (Standard an, auch im Bestand: nur Signal, ändert kein Laden).
4. **GTM-Kategorie:** Option `google_tag_category` (`statistics` | `marketing` | `both`) gilt im Tracking-Schutz für die Vendoren `ga4` (G-, GT-, gtag.js) und `gtm`; `both` → `data-cookie-category="statistics marketing"`, `banner.js::consentAllowsAll()` verlangt beide. AW- bleibt Marketing. Datenschutz-Check warnt bei AW-/GT- mit `statistics`.
5. **Zählung:** `includes/consent-stats.php`, Tabelle `{prefix}mcb_consent_stats (day, metric, count)`, atomarer Zähler (`INSERT … ON DUPLICATE KEY UPDATE`), Endpunkt `admin-ajax` `mcb_consent_stat` per `navigator.sendBeacon` (kein Nonce: gecachte Seiten; nur feste Kennzahlen). «Ohne Entscheid geschlossen» = Banner ohne gespeicherte Wahl gezeigt und Seite ohne Wahl verlassen (`pagehide`), je Seitenaufruf. Löschung nach 396 Tagen (einmal täglich). WP-CLI `wp mcb consent-stats`. Option `consent_stats` (Standard an).

**Bewusst NICHT:** keine automatische Positionsänderung des Symbols; keine IP, kein Cookie, keine Kennung bei der Zählung; keine WP-Rocket-Einstellung gespeichert; keine Änderung an Consent-Speicherung, Widerruf-Logik oder `MCB_CONSENT_VERSION`.

**Validierung:** 30 neue PHP-Prüfungen + 89 bestehende; 65 Ablaufprüfungen (Headless-Chrome, frisches Profil je Fall, Desktop + Handy, WP Rocket «Delay JS» mit der Originalklasse, echte WordPress-Ausgabe, GTM-Kategorie «Statistik» und «beides»): Erstbesuch, Nur notwendige, nur Statistik, nur Marketing, Alle, Widerruf über das Cookie-Symbol — bei «Nur notwendige» keine Anfrage an Google/Meta; Zählung per WP-CLI nachgezählt; 16 Symbolprüfungen (7 Bildschirmbreiten, Tooltip, Tastatur, Überdeckung, Kontrast); Admin (Hinweis, Felder, einmaliges Used-CSS-Neuberechnen mit WP-Rocket-Stellvertreter, Datenschutz-Check); Update 1.1.1 → 1.5.0 auf lokaler WordPress-Seite; Regression 54 + 43 + 78 Browserprüfungen und Consent-Regression 8 Schritte Desktop + Mobil.

## ADR-50: Knopf «Cookie-Einstellungen» beim Laden voll, nach 100 px Keks-Symbol: Standard für alle Websites (umgesetzt in v1.6.0)

**Status:** Umgesetzt in v1.6.0 (2026-12-19). Entscheid Marcel vom 2026-12-18: «Der volle Knopf «Cookie-Einstellungen» unten ist auf vielen Websites zu dominant und stört.» Rückfrage vom 2026-12-19 beantwortet: Wechsel **immer nach 100 px**, Hero-Erkennung standardmässig aus. Ersetzt die nie veröffentlichte Symbol-Umstellung aus ADR-49 Punkt 1; die übrigen Teile von ADR-49 gelten weiter und werden mit 1.6.0 erstmals ausgeliefert.

**Entscheidung:**
1. **Standardwerte** (`get_default_options()`, `get_recommended_defaults()`, Neuinstallation): `reopen_style = hero`, `reopen_hero_auto = false`, `reopen_compact_threshold = 100`, `reopen_compact_expand = true`, `reopen_compact_size = 44`. Fehlt `reopen_style` (oder ist ungültig), liest `sanitize_options()` `hero` mit `reopen_hero_auto = false` (vorher aus `reopen_compact` abgeleitet: `full` oder `hero`). «full» bleibt wählbar.
2. **Hero-Erkennung aus** (Abweichung vom Auftragstext «reopen_hero_auto = true», Entscheid Marcel 2026-12-19): Mit Erkennung bliebe der volle Knopf auf Avada-Seiten mit Titelbild bis unter den Hero stehen; Avadas `#toTop` erscheint aber schon ab 200 px Scrollweite (`avada-to-top.js`, Klasse `fusion-to-top-active`) und läge dann neben bzw. unter dem vollen Knopf.
3. **Einmalige Umstellung im Bestand:** `maybe_migrate_reopen_hero()` (auf `init`, Stempel `mcb_reopen_hero_migrated` = Version) setzt jede gespeicherte `reopen_style = full` auf `hero` (mit `reopen_hero_auto = false`, `reopen_compact = true`), **auch wenn «full» ausdrücklich gespeichert wurde**. Ausdrückliche, einmalige **Ausnahme von ADR-27** nach Marcels Entscheid. `icon`, `hero` und alle übrigen Einstellungen (Farben, Position, Text, Abstände, Scrollweite, `reopen_rest`) bleiben. Installationen ohne `reopen_style` werden nicht geschrieben (Punkt 1 liest sie als `hero`). Hinweis `mcb_reopen_hero_notice` für «full» und «ohne» bis zum nächsten Speichern (ADR-27 Punkt 3). Nach dem Stempel läuft nichts mehr: eine spätere Wahl bleibt. Die 1.5.0-Funktion `maybe_migrate_reopen_icon()` ist entfernt; ihr Hinweis `mcb_reopen_icon_notice` wird nur noch auf Testinstallationen angezeigt, die 1.5.0 hatten.
4. **CLS 0 beim Wechsel voll ↔ Keks.** Layout Instability misst die Verschiebung an der Startecke einer Box (in Schreibrichtung). Bei rechts verankerten Knöpfen wechselt die Breite und damit die linke Kante. Lösung in `banner.css` für `[data-compact="1"]`: gleiche Höhe in beiden Zuständen (`--mcb-reopen-size`), Inhalt an der verankerten Seite, eine Zeile; bei Positionen `*-right` `direction: rtl` (Startecke = rechte Kante, die fest bleibt; das Label mit `direction: ltr; unicode-bidi: isolate`); im Keks-Zustand liegt das Symbol absolut an der verankerten Kante. Endbild unverändert (zentriert durch Breite = Inhalt). Gemessen pro Knoten mit `PerformanceObserver('layout-shift')` und `sources[].node.closest('.lscc-reopen')`.
5. **Aufgeklappter Keks und «Nach oben».** Beim Aufklappen (Hover/Fokus) setzt `banner.js` `html.mcb-reopen-peek`; die Ruhen-Mitläufer (`[data-mcb-rest-with]`, Standard `#toTop`) blenden dann kurz aus. Kein Positionswechsel, keine Herstellerliste.
6. **Nie das LCP-Element.** Chrome zählt ein Element nicht als LCP-Kandidat, wenn es zuerst mit Deckkraft 0 gemalt und dann eingeblendet wird. `.lscc:not([hidden])` und `.lscc-reopen:not([hidden])` laufen `animation: mcb-reopen-in 10ms linear backwards` (0 → 1). Versuche (`tests/browser/lcp-experiment*.js`): Sofort sichtbar, Inline-Wechsel ohne Übergang, Text als `::before`, Start bei 0,01 und Shadow DOM bleiben Kandidat; Animation ab 0 mit 1, 50, 100 und 200 ms nicht. 10 ms sind nicht wahrnehmbar; Füllmodus `backwards`, damit danach wieder die normalen Regeln gelten (z. B. Ruhen am Seitenende mit `!important`). Bei reduzierter Bewegung nicht abgeschaltet (keine Bewegung).
7. **Tooltip aus `aria-label`** (`content: attr(aria-label)`) statt `data-lscc-tooltip`: TranslatePress übersetzt `aria-label`, ein eigenes Datenattribut nicht. Zugänglicher Name, sichtbarer Text und Tooltip sind damit in jeder Sprache gleich.

**Bewusst NICHT:** Kein Ändern des Zustimmungsfensters; keine automatische Positionsänderung; keine Hersteller- oder Theme-Liste für Überlappungen; kein Überschreiben weiterer Einstellungen bei der Umstellung; keine Änderung an Consent-Speicherung, Widerruf-Logik oder `MCB_CONSENT_VERSION`.

**Bekannte Grenzen:** (a) Option «Cookie-Icon auch in der vollen Version zeigen» (Standard aus): Das Symbol wechselt beim Übergang die Seite, CLS höchstens 0,0011. (b) TranslatePress-Sprachumschalter unten rechts überdeckt den Knopf (Einstellung der Website, nicht neu in 1.6.0). (c) WPML nur mit einem Stub geprüft, der die vom Plugin genutzten Filter bedient (WPML ist kostenpflichtig); Polylang und TranslatePress echt.

**Validierung:** `TESTPROTOKOLL_1.6.0.md`, Skripte in `tests/`.

**Nachtrag 2026-12-19 (v1.6.1):** Der Update-Test von 1.6.0 (Position unten links) zeigte CLS bis 0,0004 durch `.lscc-reopen-dismiss`: Das «×» sitzt mit `right: -7px` an der rechten oberen Ecke und wandert bei links verankerten Knöpfen während der Verwandlung mit. `.lscc-reopen--morph .lscc-reopen-dismiss { display: none; }` nimmt es für die Dauer der Verwandlung aus dem Layout; ein danach erscheinendes Element zählt nicht als Verschiebung. Geprüft auf allen vier Positionen (je 6 Breiten): CLS durch den Knopf 0. **Learning:** Die CLS-Prüfung gehört auf jede Position, nicht nur auf die Standardposition.
