// Versuch: Zaehlt Chrome die Breitenaenderung eines rechts verankerten Knopfs als Layout-Shift,
// und aendert direction:rtl (Anfangsecke oben rechts) daran etwas? Aufruf mit NODE_PATH auf playwright-core.
'use strict';
const { chromium } = require('playwright-core');
(async () => {
	const b = await chromium.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true });
	for (const [name, css] of [['ltr, Hoehe wechselt', ''], ['ltr, gleiche Hoehe', 'height:44px;'], ['rtl, gleiche Hoehe', 'height:44px;direction:rtl;'], ['rtl, Hoehe wechselt', 'direction:rtl;'], ['rtl, Text rechtsbuendig', 'height:44px;direction:rtl;text-align:start;white-space:nowrap;overflow:hidden;padding:0 15px;'], ['ltr, Text rechtsbuendig', 'height:44px;text-align:right;white-space:nowrap;overflow:hidden;padding:0 15px;']]) {
		const p = await b.newPage({ viewport: { width: 375, height: 667 } });
		await p.setContent(`<!doctype html><body style="margin:0;height:3000px"><button id="k" style="position:fixed;right:24px;bottom:24px;width:179px;height:42px;${css}transition:width .2s,height .2s">Cookie-Einstellungen</button></body>`);
		await p.evaluate(() => { window.__s = 0; new PerformanceObserver(l => l.getEntries().forEach(e => { if (!e.hadRecentInput) window.__s += e.value; })).observe({ type: 'layout-shift', buffered: true }); });
		await p.waitForTimeout(300);
		await p.evaluate(h => { const k = document.getElementById('k'); k.style.width = '44px'; if (!h) k.style.height = '44px'; }, css.includes('height:44px'));
		await p.waitForTimeout(500);
		await p.evaluate(() => { const k = document.getElementById('k'); k.style.width = '179px'; });
		await p.waitForTimeout(500);
		console.log(name.padEnd(22), 'CLS =', (await p.evaluate(() => window.__s)).toFixed(4));
		await p.close();
	}
	await b.close();
})();
