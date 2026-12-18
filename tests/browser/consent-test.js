// Einwilligung + Google Consent Mode v2 (Regression 1.6.0).
// Testseite mit tests/wp/mu-plugins/mcb-test-env.php (GTM, gtag GT/G/AW, Meta-Pixel).
// Aufruf: NODE_PATH=... node tests/browser/consent-test.js <url> [<out-json>]
'use strict';
const { chromium } = require('playwright-core');
const fs = require('fs');
const url = process.argv[2];
const outJson = process.argv[3];
const TRACK = /googletagmanager\.com|google-analytics\.com|doubleclick\.net|googleadservices\.com|connect\.facebook\.net|facebook\.com\/tr/;
let fail = 0;
const log = [];
function check(ok, name, data) { if (!ok) fail++; const l = (ok ? 'OK   ' : 'FAIL ') + name + (data !== undefined ? '  ' + JSON.stringify(data) : ''); log.push(l); console.log(l); }
async function session(b) {
	const ctx = await b.newContext({ viewport: { width: 1366, height: 860 } });
	const req = [];
	await ctx.route(TRACK, r => { req.push(r.request().url()); r.fulfill({ status: 204, body: '' }); });
	const p = await ctx.newPage();
	const errors = [];
	p.on('pageerror', e => errors.push(e.message));
	await p.goto(url, { waitUntil: 'load' });
	await p.waitForTimeout(800);
	return { ctx, p, req, errors };
}
const consentCalls = p => p.evaluate(() => (window.dataLayer || []).filter(e => e && e[0] === 'consent').map(e => ({ cmd: e[1], v: JSON.parse(JSON.stringify(e[2])) })));
(async () => {
	const b = await chromium.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true });
	// 1. Erstbesuch, keine Entscheidung
	let s = await session(b);
	const head = await s.p.evaluate(() => { const all = [...document.querySelectorAll('script')]; const cm = document.getElementById('mcb-consent-mode'); const firstTag = all.findIndex(x => x.hasAttribute('data-cookie-category')); return { cmIndex: all.indexOf(cm), firstTag, cmInHead: !!(cm && cm.closest('head')), blocked: all.filter(x => x.hasAttribute('data-cookie-category')).map(x => x.type) }; });
	check(head.cmInHead && head.cmIndex >= 0 && head.cmIndex < head.firstTag, 'Consent-Mode-Skript im head, vor allen Tags', head);
	check(head.blocked.length >= 5 && head.blocked.every(t => t === 'text/plain'), 'Alle Statistik-/Marketing-Skripte gesperrt (text/plain)', head.blocked.length);
	check(s.req.length === 0, 'Vor Zustimmung: keine Anfrage an Google/Meta', s.req);
	let c = await consentCalls(s.p);
	const d = c[0] || {};
	check(d.cmd === 'default' && ['ad_storage', 'analytics_storage', 'ad_user_data', 'ad_personalization'].every(k => d.v[k] === 'denied'), 'Consent Mode v2: default denied (4 Signale) als erster Eintrag', d);
	check(s.errors.length === 0, 'Keine JS-Fehler (Erstbesuch)', s.errors);
	// 2. Nur notwendige
	await s.p.click('[data-lscc-necessary]');
	await s.p.waitForTimeout(800);
	c = await consentCalls(s.p);
	const u1 = c.find(x => x.cmd === 'update');
	check(s.req.length === 0, 'Nach «Nur notwendige»: keine Anfrage an Google/Meta', s.req);
	check(!u1 || ['ad_storage', 'analytics_storage', 'ad_user_data', 'ad_personalization'].every(k => u1.v[k] === 'denied'), 'Nach «Nur notwendige»: kein granted', u1);
	await s.p.reload({ waitUntil: 'load' }); await s.p.waitForTimeout(800);
	check(s.req.length === 0, 'Folgebesuch nach «Nur notwendige»: keine Anfrage an Google/Meta', s.req);
	check(await s.p.isVisible('[data-lscc-reopen]') && !(await s.p.isVisible('[data-lscc-root]')), 'Folgebesuch: Banner zu, Knopf «Cookie-Einstellungen» da');
	await s.ctx.close();
	// 3. Alle akzeptieren
	s = await session(b);
	check(s.req.length === 0, 'Neuer Besuch: keine Anfrage vor Zustimmung', s.req);
	await s.p.click('[data-lscc-accept-all]');
	await s.p.waitForTimeout(1500);
	c = await consentCalls(s.p);
	const u2 = c.filter(x => x.cmd === 'update').pop();
	check(u2 && ['ad_storage', 'analytics_storage', 'ad_user_data', 'ad_personalization'].every(k => u2.v[k] === 'granted'), 'Nach «Alle akzeptieren»: update granted', u2);
	check(s.req.some(u => /googletagmanager/.test(u)) && s.req.some(u => /facebook/.test(u)), 'Nach «Alle akzeptieren»: Google- und Meta-Skripte laden', s.req.map(u => u.slice(0, 80)));
	check(s.errors.length === 0, 'Keine JS-Fehler (Zustimmung)', s.errors);
	// 4. Widerruf über den Knopf: Einstellungen öffnen, alles ab, speichern
	await s.p.reload({ waitUntil: 'load' }); await s.p.waitForTimeout(800);
	await s.p.click('[data-lscc-reopen]');
	await s.p.waitForTimeout(300);
	check(await s.p.isVisible('[data-lscc-root]'), 'Knopf öffnet die Einstellungen (Widerruf möglich)');
	await s.p.click('[data-lscc-necessary]');
	await s.p.waitForTimeout(800);
	c = await consentCalls(s.p);
	const u3 = c.filter(x => x.cmd === 'update').pop();
	check(u3 && ['ad_storage', 'analytics_storage', 'ad_user_data', 'ad_personalization'].every(k => u3.v[k] === 'denied'), 'Widerruf: update denied', u3);
	await s.ctx.close();
	await b.close();
	if (outJson) fs.writeFileSync(outJson, JSON.stringify(log, null, 2));
	console.log(fail ? `${fail} FEHLER` : 'ALLE OK');
	process.exit(fail ? 1 : 0);
})();
