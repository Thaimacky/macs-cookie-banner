// Misst Bild fuer Bild die Lage des Keks-Symbols und des Knopfs waehrend der Verwandlung.
'use strict';
const { chromium } = require('playwright-core');
(async () => {
	const b = await chromium.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true });
	const ctx = await b.newContext({ viewport: { width: 320, height: 640 } });
	await ctx.route(/googletagmanager|facebook/, r => r.abort());
	const p = await ctx.newPage();
	await p.goto('http://127.0.0.1:18810/'); await p.mouse.move(10, 300);
	await p.waitForSelector('[data-lscc-necessary]', { state: 'visible' }); await p.click('[data-lscc-necessary]');
	await p.waitForTimeout(400);
	const frames = await p.evaluate(() => new Promise(res => {
		const btn = document.querySelector('[data-lscc-reopen]'); const svg = btn.querySelector('svg'); const out = [];
		const t0 = performance.now();
		function f() { const b = btn.getBoundingClientRect(), s = svg.getBoundingClientRect(), cs = getComputedStyle(btn);
			out.push([Math.round(performance.now() - t0), 'btn', Math.round(b.left), Math.round(b.right), Math.round(b.top), Math.round(b.height), 'svg', +s.left.toFixed(1), +s.right.toFixed(1), +s.top.toFixed(1), s.width, cs.direction, cs.justifyContent, cs.paddingRight, btn.className.replace(/lscc-reopen /, '')]);
			if (performance.now() - t0 < 400) requestAnimationFrame(f); else res(out); }
		window.scrollTo(0, 150); requestAnimationFrame(f);
	}));
	frames.forEach(r => console.log(r.join(' ')));
	await b.close();
})();
