// 1.6.0 (ADR-50): Knopf «Cookie-Einstellungen» oben voll, nach 100 px Keks, oben wieder voll.
// Lokale WordPress-Testseite mit tests/wp/mu-plugins/mcb-test-env.php.
// Aufruf: NODE_PATH=<_testumgebung>/node_modules node tests/browser/hero160-test.js <out-dir> [base-url]
'use strict';
const { chromium } = require('playwright-core');
const fs = require('fs'); const path = require('path');
const out = process.argv[2]; fs.mkdirSync(out, { recursive: true });
const URL = process.argv[3] || 'http://127.0.0.1:18810/';
let fail = 0; const errors = []; const report = { breiten: {} };
const check = (l, c, x) => { if (!c) fail++; console.log((c ? 'OK   ' : 'FAIL ') + l + (x !== undefined ? '  ' + JSON.stringify(x) : '')); };
const sleep = ms => new Promise(r => setTimeout(r, ms));

async function open(browser, vp, touch) {
	const ctx = await browser.newContext({ viewport: vp, hasTouch: touch, isMobile: touch, deviceScaleFactor: 2 });
	await ctx.route(/googletagmanager|facebook|doubleclick|google-analytics/, r => r.abort());
	const p = await ctx.newPage();
	p.on('pageerror', e => errors.push(e.message));
	await p.addInitScript(() => {
		window.__shifts = [];
		// Quelle zaehlt als «Knopf», wenn der Knoten der Knopf selbst oder ein Kind davon ist (z. B. das SVG).
		new PerformanceObserver(l => l.getEntries().forEach(e => window.__shifts.push({ v: e.value, input: e.hadRecentInput, src: (e.sources || []).map(s => { const n = s.node; const el = n && (n.nodeType === 1 ? n : n.parentElement); return el && el.closest && el.closest('.lscc-reopen') ? 'lscc-reopen' : (el ? el.nodeName : ''); }) }))).observe({ type: 'layout-shift', buffered: true });
	});
	await p.goto(URL);
	await p.mouse.move(10, 300);
	await p.waitForSelector('[data-lscc-necessary]', { state: 'visible' });
	await p.click('[data-lscc-necessary]');
	await p.waitForSelector('[data-lscc-reopen]', { state: 'visible' });
	await p.mouse.move(vp.width / 2, Math.round(vp.height / 2)); await sleep(300);
	return { ctx, p };
}
const scrollTo = async (p, y) => { await p.evaluate(v => window.scrollTo(0, v), y); await sleep(450); };
const st = p => p.evaluate(() => {
	const b = document.querySelector('[data-lscc-reopen]'); const r = b.getBoundingClientRect();
	const rect = el => { if (!el) return null; const q = el.getBoundingClientRect(); return { l: q.left, t: q.top, r: q.right, b: q.bottom }; };
	const hit = (q) => q && !(r.right <= q.l || r.left >= q.r || r.bottom <= q.t || r.top >= q.b);
	const toTop = document.getElementById('toTop'); const topOn = toTop && toTop.classList.contains('fusion-to-top-active');
	const label = b.querySelector('.lscc-reopen__label');
	return {
		compact: b.classList.contains('lscc-reopen--compact'), w: Math.round(r.width), h: Math.round(r.height),
		inView: r.left >= 0 && r.top >= 0 && r.right <= innerWidth && r.bottom <= innerHeight,
		overToTop: topOn ? hit(rect(toTop)) : false, toTopActive: !!topOn,
		overSticky: hit(rect(document.getElementById('mcb-test-sticky'))), overChat: hit(rect(document.getElementById('mcb-test-chat'))),
		labelVisible: label ? label.getBoundingClientRect().width > 20 : false, aria: b.getAttribute('aria-label'),
		rest: document.documentElement.classList.contains('mcb-reopen-rest'),
	};
});

(async () => {
	const browser = await chromium.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true });
	for (const [n, vp, touch] of [['320', { width: 320, height: 640 }, true], ['375', { width: 375, height: 667 }, true], ['768', { width: 768, height: 1024 }, true], ['1024', { width: 1024, height: 768 }, false], ['1366', { width: 1366, height: 860 }, false], ['1920', { width: 1920, height: 1080 }, false]]) {
		const { ctx, p } = await open(browser, vp, touch);
		const top = await st(p);
		await p.screenshot({ path: path.join(out, `b${n}-oben.png`), clip: { x: Math.max(0, vp.width - 260), y: vp.height - 110, width: Math.min(260, vp.width), height: 110 } });
		await scrollTo(p, 99); const at99 = await st(p);
		await scrollTo(p, 150); const s150 = await st(p);
		await p.screenshot({ path: path.join(out, `b${n}-keks.png`), clip: { x: Math.max(0, vp.width - 260), y: vp.height - 110, width: Math.min(260, vp.width), height: 110 } });
		await scrollTo(p, 600); const s600 = await st(p);
		await scrollTo(p, 0); const back = await st(p);
		report.breiten[n] = { oben: top, bei99: at99, bei150: s150, bei600: s600, zurueck: back };
		check(`${n}px oben: voller Knopf mit Text, ganz sichtbar, keine Ueberlappung`, !top.compact && top.labelVisible && top.inView && !top.overSticky && !top.overChat && !top.overToTop, top);
		check(`${n}px bei 99 px noch voll`, !at99.compact);
		check(`${n}px nach 100 px: Keks 44x44, ganz sichtbar, keine Ueberlappung`, s150.compact && s150.w === 44 && s150.h === 44 && s150.inView && !s150.overSticky && !s150.overChat && !s150.overToTop, s150);
		check(`${n}px bei 600 px («Nach oben» sichtbar): keine Ueberlappung`, s600.compact && s600.toTopActive && !s600.overToTop && !s600.overChat, s600);
		check(`${n}px zurueck oben: wieder voller Knopf`, !back.compact && back.labelVisible && back.w === top.w, back);
		// Ruhen am Seitenende
		await p.evaluate(() => window.scrollTo(0, document.documentElement.scrollHeight));
		await p.mouse.move(vp.width / 2, vp.height - 20);
		const rested = await p.waitForFunction(() => document.documentElement.classList.contains('mcb-reopen-rest'), null, { timeout: 8000 }).then(() => true).catch(() => false);
		check(`${n}px Ruhen am Seitenende funktioniert weiter`, rested);
		const cls = await p.evaluate(() => window.__shifts);
		const fromButton = cls.filter(s => s.src.some(x => /lscc-reopen/.test(String(x))));
		report.breiten[n].cls = { gesamt: cls.reduce((a, s) => a + (s.input ? 0 : s.v), 0), vomKnopf: fromButton.reduce((a, s) => a + s.v, 0) };
		check(`${n}px CLS durch den Knopf = 0`, fromButton.length === 0, report.breiten[n].cls);
		await ctx.close();
	}
	// Tastatur, aria-label, Text beim Darueberfahren, Enter (Desktop)
	{
		const { ctx, p } = await open(browser, { width: 1366, height: 860 }, false);
		await scrollTo(p, 300);
		const s = await st(p);
		check('Keks: aria-label «Cookie-Einstellungen», 44x44', s.aria === 'Cookie-Einstellungen' && s.w >= 44 && s.h >= 44, s);
		const b = await p.$eval('[data-lscc-reopen]', e => { const r = e.getBoundingClientRect(); return { x: r.left + r.width / 2, y: r.top + r.height / 2 }; });
		await p.mouse.move(b.x, b.y); await sleep(450);
		const hov = await p.$eval('[data-lscc-reopen]', e => ({ peek: e.classList.contains('lscc-reopen--peek'), text: e.querySelector('.lscc-reopen__label').getBoundingClientRect().width > 20 ? e.querySelector('.lscc-reopen__label').textContent.trim() : '' }));
		check('Darueberfahren: «Cookie-Einstellungen» wird angezeigt (Tooltip-Funktion durch Aufklappen)', hov.peek && hov.text === 'Cookie-Einstellungen', hov);
		const ov = await p.evaluate(() => { const t = document.getElementById('toTop'); const a = document.querySelector('[data-lscc-reopen]').getBoundingClientRect(); const r = t.getBoundingClientRect(); const vis = getComputedStyle(t).visibility === 'visible' && parseFloat(getComputedStyle(t).opacity) > 0; return { toTopSichtbar: vis, ueberlappt: vis && !(a.right <= r.left || a.left >= r.right || a.bottom <= r.top || a.top >= r.bottom) }; });
		check('Aufgeklappt: «Nach oben» tritt zur Seite (keine sichtbare Ueberlappung)', !ov.ueberlappt, ov);
		await p.screenshot({ path: path.join(out, 'hover.png'), clip: { x: 1366 - 300, y: 860 - 120, width: 300, height: 120 } });
		await p.mouse.move(600, 300); await sleep(400);
		let focused = false;
		for (let i = 0; i < 80 && !focused; i++) { await p.keyboard.press('Tab'); focused = await p.evaluate(() => document.activeElement === document.querySelector('[data-lscc-reopen]')); }
		await sleep(400);
		const f = await p.$eval('[data-lscc-reopen]', e => ({ outline: getComputedStyle(e).outlineStyle, peek: e.classList.contains('lscc-reopen--peek') }));
		check('Per Tastatur erreichbar, Fokus sichtbar, Text sichtbar', focused && f.outline === 'solid' && f.peek, { focused, ...f });
		const tv = await p.evaluate(() => getComputedStyle(document.getElementById('toTop')).visibility);
		check('Fokus: «Nach oben» ausgeblendet, solange aufgeklappt', tv === 'hidden', tv);
		await p.screenshot({ path: path.join(out, 'fokus.png'), clip: { x: 1366 - 300, y: 860 - 120, width: 300, height: 120 } });
		await p.keyboard.press('Enter'); await sleep(350);
		check('Enter oeffnet die Einstellungen', await p.isVisible('[data-lscc-settings]'));
		await ctx.close();
	}
	check('Keine JS-Fehler', errors.length === 0, errors);
	fs.writeFileSync(path.join(out, 'messwerte-hero.json'), JSON.stringify(report, null, 1));
	await browser.close();
	console.log(fail ? `\n${fail} FEHLER` : '\nalle Pruefungen OK');
	process.exit(fail ? 1 : 0);
})().catch(e => { console.error(e); process.exit(2); });
