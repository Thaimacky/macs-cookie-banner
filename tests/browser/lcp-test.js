// LCP-Pruefung (ADR-50): Kein Element des Banners und kein Wiederoeffnen-Knopf ist je LCP-Kandidat.
// Faelle je URL: Erstbesuch (Banner sichtbar) und Folgebesuch nach "Nur notwendige" (Knopf sichtbar),
// je Desktop und Mobil, je ohne und mit 4-facher CPU-Drosselung.
// Aufruf: NODE_PATH=... node tests/browser/lcp-test.js <url> [<url> ...]
'use strict';
const { chromium } = require('playwright-core');
const urls = process.argv.slice(2);
let fail = 0;
const OBS = () => { window.__lcp = []; new PerformanceObserver(l => l.getEntries().forEach(e => { const el = e.element; window.__lcp.push({ t: Math.round(e.startTime), size: e.size, tag: el ? el.nodeName : '(entfernt)', banner: !!(el && el.closest && (el.closest('#lscc-root') || el.closest('.lscc-reopen') || el.closest('.lscc-overlay'))), text: el ? (el.textContent || '').trim().slice(0, 40) : '' }); })).observe({ type: 'largest-contentful-paint', buffered: true }); };
async function measure(ctx, url, cpu, sel) {
	const p = await ctx.newPage();
	if (cpu > 1) { const s = await ctx.newCDPSession(p); await s.send('Emulation.setCPUThrottlingRate', { rate: cpu }); }
	await p.goto(url, { waitUntil: 'load' });
	await p.waitForTimeout(2500); // ohne Eingabe: LCP-Beobachtung laeuft weiter
	const shown = await p.isVisible(sel);
	const l = await p.evaluate(() => window.__lcp);
	await p.close();
	return { shown, l };
}
(async () => {
	const b = await chromium.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true });
	for (const url of urls) {
		for (const [dev, opt] of [['desktop', { viewport: { width: 1366, height: 860 } }], ['mobil', { viewport: { width: 390, height: 844 }, isMobile: true, hasTouch: true, deviceScaleFactor: 2 }]]) {
			for (const cpu of [1, 4]) {
				const ctx = await b.newContext(opt);
				await ctx.route(/googletagmanager|facebook/, r => r.abort());
				await ctx.addInitScript(OBS);
				for (const [fall, sel] of [['Banner', '[data-lscc-root]'], ['Knopf ', '[data-lscc-reopen]']]) {
					if (fall === 'Knopf ') { // Zustimmung "Nur notwendige" geben, dann neu laden
						const p = await ctx.newPage(); await p.goto(url); await p.click('[data-lscc-necessary]'); await p.waitForTimeout(300); await p.close();
					}
					const { shown, l } = await measure(ctx, url, cpu, sel);
					const last = l[l.length - 1] || {};
					const anyBanner = l.some(e => e.banner);
					const ok = shown && !anyBanner;
					if (!ok) fail++;
					console.log((ok ? 'OK   ' : 'FAIL ') + `${fall} ${dev} CPU x${cpu} ${url}: sichtbar=${shown}, LCP=${last.tag} «${last.text}» (${last.size}px²), Plugin je LCP-Kandidat=${anyBanner}`);
				}
				await ctx.close();
			}
		}
	}
	await b.close();
	console.log(fail ? `${fail} FEHLER` : 'ALLE OK');
	process.exit(fail ? 1 : 0);
})();
