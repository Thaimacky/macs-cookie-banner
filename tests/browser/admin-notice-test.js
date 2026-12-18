// Einstellungsseite 1.6.0: einmaliger Hinweis «Neuer Standard», Auswahl-Beschriftungen,
// Hinweis verschwindet nach dem ersten Speichern. Vorher per WP-CLI: mcb_reopen_hero_notice = 1.
// Aufruf: NODE_PATH=... node tests/browser/admin-notice-test.js <base-url> <user> <pass> <out-dir>
'use strict';
const { chromium } = require('playwright-core');
const fs = require('fs');
const path = require('path');
const [base, user, pass, out] = process.argv.slice(2);
fs.mkdirSync(out, { recursive: true });
let fail = 0;
function check(ok, name, data) { if (!ok) fail++; console.log((ok ? 'OK   ' : 'FAIL ') + name + (data !== undefined ? '  ' + JSON.stringify(data) : '')); }
(async () => {
	const b = await chromium.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true });
	const p = await b.newPage({ viewport: { width: 1366, height: 900 } });
	await p.goto(base + '/wp-login.php');
	await p.fill('#user_login', user); await p.fill('#user_pass', pass);
	await Promise.all([p.waitForNavigation(), p.click('#wp-submit')]);
	await p.goto(base + '/wp-admin/admin.php?page=macs-cookie-banner');
	const notice = await p.evaluate(() => { const n = [...document.querySelectorAll('.notice')].find(x => /Neuer Standard \(1\.6\.0\)/.test(x.textContent)); return n ? n.textContent.replace(/\s+/g, ' ').trim() : null; });
	check(!!notice && /100 px/.test(notice) && /Keks-Symbol/.test(notice), 'Hinweis «Neuer Standard (1.6.0)» sichtbar', notice);
	const sel = await p.evaluate(() => { const s = document.getElementById('lscc-reopen_style'); return s ? { value: s.value, options: [...s.options].map(o => o.value + '=' + o.textContent.trim()) } : null; });
	check(sel && sel.value === 'hero' && sel.options.some(o => o.startsWith('full=')), 'Auswahl steht auf hero, «full» weiter waehlbar', sel);
	const n = await p.$('.notice >> text=Neuer Standard (1.6.0):');
	if (n) { await n.scrollIntoViewIfNeeded(); }
	await p.screenshot({ path: path.join(out, 'admin-hinweis.png') });
	await p.locator('#mcb-reopen-style').scrollIntoViewIfNeeded();
	await p.screenshot({ path: path.join(out, 'admin-darstellung.png') });
	// Speichern ohne Aenderung -> Hinweis weg
	const submit = p.locator('form:has(#lscc-reopen_style) [type=submit]').first();
	await Promise.all([p.waitForNavigation(), submit.click()]);
	await p.goto(base + '/wp-admin/admin.php?page=macs-cookie-banner');
	const after = await p.evaluate(() => [...document.querySelectorAll('.notice')].some(x => /Neuer Standard \(1\.6\.0\)/.test(x.textContent)));
	check(!after, 'Nach dem Speichern: Hinweis nicht mehr da');
	const val = await p.evaluate(() => document.getElementById('lscc-reopen_style').value);
	check(val === 'hero', 'Nach dem Speichern: Darstellung bleibt hero', val);
	await b.close();
	console.log(fail ? `${fail} FEHLER` : 'ALLE OK');
	process.exit(fail ? 1 : 0);
})();
