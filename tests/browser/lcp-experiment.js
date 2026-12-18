// Versuch: Welche Darstellung des Bannertexts zaehlt Chrome NICHT als LCP-Kandidaten?
'use strict';
const { chromium } = require('playwright-core');
const TEXT = 'Wir verwenden notwendige Cookies für den Betrieb dieser Website. Mit Ihrer Zustimmung nutzen wir zusätzlich Statistik-, Marketing- und externe Medien-Dienste.';
const PAGE = body => `<!doctype html><html><head><meta name="viewport" content="width=device-width"><style>
body{margin:0;font:16px Arial} .page{padding:20px} .b{position:fixed;left:16px;right:16px;bottom:16px;background:#111827;color:#fff;padding:22px;border-radius:8px}
.b h2{margin:0 0 8px;font-size:19px} .b p{margin:0;font-size:14px;line-height:1.5}
</style></head><body><div class="page"><p>Hallo.</p></div>${body}</body></html>`;
const VARIANTS = {
	'heute (sofort sichtbar)': `<div class="b" id="lscc-root"><h2>Datenschutz-Einstellungen</h2><p>${TEXT}</p></div>`,
	'erst Deckkraft 0, dann 1': `<div class="b" id="lscc-root" style="opacity:0"><h2>Datenschutz-Einstellungen</h2><p>${TEXT}</p></div><script>requestAnimationFrame(()=>requestAnimationFrame(()=>{document.getElementById('lscc-root').style.opacity=1}))</script>`,
	'Deckkraft 0 -> 1 per Transition': `<style>#lscc-root{opacity:0;transition:opacity .2s}#lscc-root.in{opacity:1}</style><div class="b" id="lscc-root"><h2>Datenschutz-Einstellungen</h2><p>${TEXT}</p></div><script>requestAnimationFrame(()=>requestAnimationFrame(()=>document.getElementById('lscc-root').classList.add('in')))</script>`,
	'Text als ::before (CSS content)': `<style>.t::before{content:attr(data-t)}</style><div class="b" id="lscc-root"><h2>Datenschutz-Einstellungen</h2><p class="t" data-t="${TEXT}"></p></div>`,
	'Banner im Shadow DOM': `<div id="host"></div><script>const r=document.getElementById('host').attachShadow({mode:'open'});r.innerHTML='<style>.b{position:fixed;left:16px;right:16px;bottom:16px;background:#111827;color:#fff;padding:22px;font:14px/1.5 Arial}</style><div class="b" id="lscc-root"><h2>Datenschutz-Einstellungen</h2><p>${TEXT}</p></div>';</script>`,
};
(async () => {
	const b = await chromium.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true });
	for (const [name, body] of Object.entries(VARIANTS)) {
		for (const [dev, vp] of [['mobil', { width: 390, height: 844 }], ['desktop', { width: 1366, height: 860 }]]) {
			const p = await b.newPage({ viewport: vp });
			await p.addInitScript(() => { window.__l = []; new PerformanceObserver(l => l.getEntries().forEach(e => window.__l.push({ size: e.size, tag: e.element ? e.element.nodeName : '?', inBanner: !!(e.element && (e.element.closest && e.element.closest('#lscc-root') || e.element.id === 'host')), txt: e.element ? (e.element.textContent || '').slice(0, 20) : '' }))).observe({ type: 'largest-contentful-paint', buffered: true }); });
			await p.route('http://lcp.test/', r => r.fulfill({ status: 200, contentType: 'text/html; charset=utf-8', body: PAGE(body) }));
			await p.goto('http://lcp.test/'); await p.waitForTimeout(1200);
			const l = await p.evaluate(() => window.__l);
			const last = l[l.length - 1] || {};
			console.log(name.padEnd(34), dev.padEnd(8), 'LCP:', last.tag, '«' + last.txt + '»', last.size + 'px²', '| Banner je Kandidat:', l.some(e => e.inBanner));
			await p.close();
		}
	}
	await b.close();
})();
