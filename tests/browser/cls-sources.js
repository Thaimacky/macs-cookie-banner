// Listet alle Layout-Shift-Quellen (inkl. Kindknoten des Knopfs) waehrend Zustimmung + Scrollen.
'use strict';
const { chromium } = require('playwright-core');
(async () => {
	const b = await chromium.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true });
	const ctx = await b.newContext({ viewport: { width: 320, height: 640 }, isMobile: true, hasTouch: true });
	await ctx.route(/googletagmanager|facebook/, r => r.abort());
	const p = await ctx.newPage();
	await p.addInitScript(() => { window.__s = []; new PerformanceObserver(l => l.getEntries().forEach(e => window.__s.push({ v: +e.value.toFixed(5), t: Math.round(e.startTime), input: e.hadRecentInput, src: (e.sources || []).map(s => { const n = s.node; if (!n) return '(entfernt)'; const el = n.nodeType === 1 ? n : n.parentElement; const inBtn = el && el.closest && el.closest('.lscc-reopen') ? ' [IM KNOPF]' : ''; const inBanner = el && el.closest && el.closest('#lscc-root') ? ' [BANNER]' : ''; return (n.nodeName + (el && el.id ? '#' + el.id : '') + (el && typeof el.className === 'string' && el.className ? '.' + el.className.split(' ')[0] : '') + inBtn + inBanner); }) }))).observe({ type: 'layout-shift', buffered: true }); });
	await p.goto('http://127.0.0.1:18810/'); await p.mouse.move(10, 300);
	await p.waitForSelector('[data-lscc-necessary]', { state: 'visible' }); await p.click('[data-lscc-necessary]');
	await p.waitForTimeout(400);
	for (const y of [99, 150, 600, 0, 150, 0]) { await p.evaluate(v => window.scrollTo(0, v), y); await p.waitForTimeout(450); }
	const s = await p.evaluate(() => window.__s);
	s.forEach(e => console.log(e.v, 't=' + e.t, e.input ? 'nach Eingabe' : '', e.src.join(', ')));
	console.log('Quellen im Knopf:', s.filter(e => e.src.some(x => x.includes('[IM KNOPF]'))).length);
	await b.close();
})();
