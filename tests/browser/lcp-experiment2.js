// Versuch 2: Dauer und Art der Einblendung (wie der echte Banner: hidden -> sichtbar per JS).
'use strict';
const { chromium } = require('playwright-core');
const TEXT = 'Wir verwenden notwendige Cookies für den Betrieb dieser Website. Mit Ihrer Zustimmung nutzen wir zusätzlich Statistik-, Marketing- und externe Medien-Dienste.';
const PAGE = css => `<!doctype html><html><head><meta name="viewport" content="width=device-width"><style>
body{margin:0;font:16px Arial} .page{padding:20px} .b{position:fixed;left:16px;right:16px;bottom:16px;background:#111827;color:#fff;padding:22px;border-radius:8px}
.b[hidden]{display:none} .b h2{margin:0 0 8px;font-size:19px} .b p{margin:0;font-size:14px;line-height:1.5} ${css}
</style></head><body><div class="page"><p>Hallo.</p></div><div class="b" id="lscc-root" hidden><h2>Datenschutz-Einstellungen</h2><p>${TEXT}</p></div>
<script>document.addEventListener('DOMContentLoaded',()=>{document.getElementById('lscc-root').hidden=false;});</script></body></html>`;
const V = {
	'ohne (heute)': '',
	'Animation 200 ms': '@keyframes f{from{opacity:0}to{opacity:1}} .b:not([hidden]){animation:f .2s ease both}',
	'Animation 100 ms': '@keyframes f{from{opacity:0}to{opacity:1}} .b:not([hidden]){animation:f .1s ease both}',
	'Animation 50 ms': '@keyframes f{from{opacity:0}to{opacity:1}} .b:not([hidden]){animation:f .05s linear both}',
	'Animation 1 ms': '@keyframes f{from{opacity:0}to{opacity:1}} .b:not([hidden]){animation:f .001s linear both}',
	'Animation 0.01->1, 50 ms': '@keyframes f{from{opacity:.01}to{opacity:1}} .b:not([hidden]){animation:f .05s linear both}',
};
(async () => {
	const b = await chromium.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true });
	for (const [name, css] of Object.entries(V)) {
		const res = [];
		for (let run = 0; run < 3; run++) for (const vp of [{ width: 390, height: 844 }, { width: 1366, height: 860 }]) {
			const p = await b.newPage({ viewport: vp });
			await p.addInitScript(() => { window.__l = []; new PerformanceObserver(l => l.getEntries().forEach(e => window.__l.push(!!(e.element && e.element.closest && e.element.closest('#lscc-root'))))).observe({ type: 'largest-contentful-paint', buffered: true }); });
			await p.route('http://lcp.test/', r => r.fulfill({ status: 200, contentType: 'text/html; charset=utf-8', body: PAGE(css) }));
			await p.goto('http://lcp.test/'); await p.waitForTimeout(900);
			res.push((await p.evaluate(() => window.__l)).some(Boolean));
			await p.close();
		}
		console.log(name.padEnd(28), 'Banner war LCP-Kandidat in', res.filter(Boolean).length, 'von', res.length, 'Laeufen');
	}
	await b.close();
})();
