// Mehrsprachigkeit (ADR-50): Knopftext, aria-label und Tooltip des Keks-Symbols je Sprache.
// Aufruf: NODE_PATH=... node tests/browser/lang-test.js <out-dir> "<name>|<url>|<erwarteter Knopftext>" ...
'use strict';
const { chromium } = require('playwright-core');
const fs = require('fs');
const path = require('path');
const out = process.argv[2];
fs.mkdirSync(out, { recursive: true });
const cases = process.argv.slice(3).map(s => s.split('|'));
let fail = 0;
(async () => {
	const b = await chromium.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true });
	const result = [];
	for (const [name, url, expected] of cases) {
		const ctx = await b.newContext({ viewport: { width: 390, height: 844 } });
		const p = await ctx.newPage();
		await p.goto(url, { waitUntil: 'load' });
		const banner = await p.evaluate(() => {
			const r = document.querySelector('[data-lscc-root]');
			const t = s => { const e = r && r.querySelector(s); return e ? e.textContent.trim() : null; };
			return { lang: document.documentElement.lang, title: t('h2'), accept: t('[data-lscc-accept-all]'), necessary: t('[data-lscc-necessary]') };
		});
		await p.click('[data-lscc-necessary]');
		await p.reload({ waitUntil: 'load' });
		await p.waitForTimeout(300);
		const full = await p.evaluate(() => { const k = document.querySelector('[data-lscc-reopen]'); const l = k.querySelector('.lscc-reopen__label'); return { label: l ? l.textContent.trim() : k.textContent.trim(), aria: k.getAttribute('aria-label') }; });
		await p.evaluate(() => window.scrollTo(0, 400));
		await p.waitForTimeout(500);
		const compact = await p.evaluate(() => { const k = document.querySelector('[data-lscc-reopen]'); return { compact: k.classList.contains('lscc-reopen--compact'), tooltip: getComputedStyle(k, '::after').content.replace(/^"|"$/g, '') }; });
		await p.screenshot({ path: path.join(out, `sprache-${name}.png`) });
		const ok = full.label === expected && full.aria === expected && (!compact.compact || compact.tooltip === expected);
		if (!ok) fail++;
		const row = { name, url, expected, ...banner, ...full, ...compact, ok };
		result.push(row);
		console.log((ok ? 'OK   ' : 'FAIL ') + JSON.stringify(row));
		await ctx.close();
	}
	fs.writeFileSync(path.join(out, 'messwerte-sprachen.json'), JSON.stringify(result, null, 2));
	await b.close();
	console.log(fail ? `${fail} FEHLER` : 'ALLE OK');
	process.exit(fail ? 1 : 0);
})();
