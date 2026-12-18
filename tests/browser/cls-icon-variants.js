// Prueft Varianten, das Keks-Symbol ohne Layout-Shift-Meldung darzustellen (Testseite, 320 px).
'use strict';
const { chromium } = require('playwright-core');
const VARIANTS = {
	'heute (Flex)': '',
	'SVG absolut an der Kante': '.lscc-reopen[data-compact="1"].lscc-reopen--compact:not(.lscc-reopen--peek) .lscc-reopen__icon{position:absolute;top:50%;margin-top:-12px;right:10px}',
	'SVG ohne Overflow-Clip': '.lscc-reopen--morph{overflow:visible!important}',
	'SVG contain:paint': '.lscc-reopen[data-compact="1"] .lscc-reopen__icon{contain:paint}',
};
(async () => {
	const b = await chromium.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true });
	for (const [name, css] of Object.entries(VARIANTS)) {
		const ctx = await b.newContext({ viewport: { width: 320, height: 640 } });
		await ctx.route(/googletagmanager|facebook/, r => r.abort());
		const p = await ctx.newPage();
		await p.addInitScript(c => { window.__s = []; new PerformanceObserver(l => l.getEntries().forEach(e => window.__s.push({ v: e.value, src: (e.sources || []).map(s => s.node ? s.node.nodeName : '?') }))).observe({ type: 'layout-shift', buffered: true }); if (c) document.addEventListener('DOMContentLoaded', () => { const s = document.createElement('style'); s.textContent = c; document.head.appendChild(s); }); }, css);
		await p.goto('http://127.0.0.1:18810/'); await p.mouse.move(10, 300);
		await p.waitForSelector('[data-lscc-necessary]', { state: 'visible' }); await p.click('[data-lscc-necessary]');
		await p.waitForTimeout(500);
		await p.evaluate(() => { window.__s = []; });
		for (const y of [150, 0, 150, 0]) { await p.evaluate(v => window.scrollTo(0, v), y); await p.waitForTimeout(450); }
		const s = await p.evaluate(() => window.__s);
		const btn = s.filter(e => e.src.some(x => x === 'svg' || x === 'BUTTON' || x === 'SPAN'));
		console.log(name.padEnd(28), 'Meldungen:', s.length, 'Summe:', s.reduce((a, e) => a + e.v, 0).toFixed(5), 'Quellen:', [...new Set(s.flatMap(e => e.src))].join(','));
		await ctx.close();
	}
	await b.close();
})();
