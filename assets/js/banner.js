(function () {
	'use strict';

	var settings = window.mcbSettings || {};
	var storageKey = settings.storageKey || 'lscc_consent';
	var cookieName = settings.cookieName || 'lscc_consent';
	var consentVersion = settings.consentVersion || 2;
	var lifetimeDays = (typeof settings.lifetimeDays === 'number' && settings.lifetimeDays > 0) ? settings.lifetimeDays : 180;
	var debugEnabled = Boolean(settings.debug);
	var currentLocale = typeof settings.locale === 'string' ? settings.locale : '';
	var localeKey = 'mcb_consent_locale';
	var seenLocalesKey = 'mcb_consent_locales_seen';
	var reopenDismissed = false;
	// v1.4.0 (ADR-48): controller of the "rest at the page end" behaviour, or null.
	var reopenRest = null;
	// v1.5.0 (ADR-49): banner shown without stored consent on this page view /
	// a decision was made (for the "closed without decision" counter).
	var bannerShownUndecided = false;
	var bannerDecided = false;
	var allowedCategories = ['necessary', 'statistics', 'marketing', 'external_media'];
	var categories = Array.isArray(settings.categories) ? settings.categories.filter(isAllowedCategory) : allowedCategories.slice();

	if (categories.indexOf('necessary') === -1) {
		categories.unshift('necessary');
	}

	// v1.0.8 (ADR-42): links/hash that open the consent settings (compatible
	// with the "#cookie-settings" convention of older site-level banners).
	var settingsHash = '#cookie-settings';

	// v1.0.8 (ADR-42): first-party cookies of the services this plugin itself
	// gates, removed when the visitor withdraws the matching category.
	// Deliberately a small, fixed list - not a vendor database. Third-party
	// cookies (e.g. "fr" on facebook.com) cannot be removed by any page script.
	var revokeCookiePatterns = {
		statistics: [/^_ga$/, /^_ga_/, /^_gid$/, /^_gat/],
		marketing: [/^_gcl_/, /^_fbp$/, /^_fbc$/, /^pys/, /^last_pys/, /^pbid$/, /^mailchimp/, /^_mcid$/]
	};

	function isAllowedCategory(category) {
		return allowedCategories.indexOf(category) !== -1;
	}

	function hasOwn(object, key) {
		return Object.prototype.hasOwnProperty.call(object, key);
	}

	function debugLog() {
		if (!debugEnabled || !window.console || typeof window.console.log !== 'function') {
			return;
		}

		window.console.log.apply(window.console, arguments);
	}

	function isValidConsent(consent) {
		if (!consent || typeof consent !== 'object') {
			return false;
		}
		if (String(consent.version) !== String(consentVersion)) {
			return false;
		}
		if (!consent.categories || typeof consent.categories !== 'object') {
			return false;
		}

		var now = Date.now();
		var ttlMs = lifetimeDays * 86400000;

		// Explicit expiresAt always wins when present.
		if (consent.expiresAt) {
			var exp = Date.parse(consent.expiresAt);
			if (!isNaN(exp) && exp < now) {
				return false;
			}
		}

		// Admin can shorten the lifetime later; createdAt + lifetimeDays catches that.
		if (consent.createdAt) {
			var created = Date.parse(consent.createdAt);
			if (!isNaN(created) && created + ttlMs < now) {
				return false;
			}
		}

		return true;
	}

	function parseStoredConsent(value) {
		var parsed = null;

		if (!value) {
			return null;
		}

		try {
			parsed = JSON.parse(value);
		} catch (error) {
			return null;
		}

		return isValidConsent(parsed) ? parsed : null;
	}

	function getDefaultConsent() {
		var now = new Date();
		var expires = new Date(now.getTime() + lifetimeDays * 86400000);
		return {
			version: consentVersion,
			createdAt: now.toISOString(),
			expiresAt: expires.toISOString(),
			categories: {
				necessary: true,
				statistics: false,
				marketing: false,
				external_media: false
			}
		};
	}

	function normalizeConsent(consent) {
		var normalized = getDefaultConsent();

		if (!consent || typeof consent !== 'object') {
			return normalized;
		}

		if (consent.version) {
			normalized.version = String(consent.version);
		}

		if (consent.createdAt) {
			normalized.createdAt = String(consent.createdAt);
		}

		if (consent.expiresAt) {
			normalized.expiresAt = String(consent.expiresAt);
		}

		if (consent.categories && typeof consent.categories === 'object') {
			categories.forEach(function (category) {
				normalized.categories[category] = category === 'necessary' ? true : Boolean(consent.categories[category]);
			});
		}

		return normalized;
	}

	function readCookie() {
		var name = cookieName + '=';
		var cookieList = document.cookie ? document.cookie.split(';') : [];
		var value = '';

		cookieList.some(function (cookie) {
			var current = cookie.trim();

			if (current.indexOf(name) === 0) {
				value = current.substring(name.length);
				return true;
			}

			return false;
		});

		if (!value) {
			return null;
		}

		try {
			return parseStoredConsent(decodeURIComponent(value));
		} catch (error) {
			return null;
		}
	}

	function getStoredConsent() {
		var localValue = null;

		try {
			localValue = window.localStorage.getItem(storageKey);
		} catch (error) {
			localValue = null;
		}

		if (localValue) {
			localValue = parseStoredConsent(localValue);

			if (localValue) {
				return normalizeConsent(localValue);
			}
		}

		return normalizeConsent(readCookie());
	}

	function hasStoredConsent() {
		var localValue = null;
		var cookieValue = readCookie();

		try {
			localValue = window.localStorage.getItem(storageKey);
		} catch (error) {
			localValue = null;
		}

		return Boolean(parseStoredConsent(localValue) || cookieValue);
	}

	function writeConsent(consent) {
		var normalized = normalizeConsent(consent);
		var encoded = encodeURIComponent(JSON.stringify(normalized));
		var maxAge = lifetimeDays * 86400;
		var secureFlag = window.location.protocol === 'https:' ? '; Secure' : '';

		try {
			window.localStorage.setItem(storageKey, JSON.stringify(normalized));
		} catch (error) {
			/* localStorage can be unavailable in hardened browser modes. */
		}

		document.cookie = cookieName + '=' + encoded + '; Max-Age=' + maxAge + '; Path=/; SameSite=Lax' + secureFlag;
		if (typeof window.CustomEvent === 'function') {
			window.dispatchEvent(new CustomEvent('lscc:consentChanged', { detail: normalized }));
		}

		debugLog('LSCC consent saved', normalized);

		return normalized;
	}

	function consentAllows(category) {
		var consent = getStoredConsent();

		if (!isAllowedCategory(category)) {
			return false;
		}

		if (category === 'necessary') {
			return true;
		}

		return hasOwn(consent.categories, category) && Boolean(consent.categories[category]);
	}

	// v1.5.0 (ADR-49): a gated script may need several categories at once
	// (data-cookie-category="statistics marketing", e.g. GTM set to "both").
	function consentAllowsAll(categoryList) {
		var list = String(categoryList).split(/\s+/).filter(Boolean);

		return list.length > 0 && list.every(consentAllows);
	}

	// v1.5.0 (ADR-49): Google Consent Mode v2 - the defaults are set in <head>
	// (render_consent_mode); every decision is sent as consent update BEFORE
	// any gated script is activated.
	function updateConsentMode(consent) {
		if (!settings.consentMode || typeof window.gtag !== 'function' || !consent || !consent.categories) {
			return;
		}

		var analytics = consent.categories.statistics ? 'granted' : 'denied';
		var ads = consent.categories.marketing ? 'granted' : 'denied';

		try {
			window.gtag('consent', 'update', {
				analytics_storage: analytics,
				ad_storage: ads,
				ad_user_data: ads,
				ad_personalization: ads
			});
		} catch (error) {
			/* ignore */
		}
	}

	// v1.5.0 (ADR-49): anonymous daily counters - only the kind of decision
	// (and which categories in a custom selection) is sent, nothing else.
	function sendConsentStat(choice, cats) {
		if (!settings.statsUrl || !window.navigator || typeof window.navigator.sendBeacon !== 'function' || typeof window.FormData !== 'function') {
			return;
		}

		try {
			var data = new window.FormData();
			data.append('action', 'mcb_consent_stat');
			data.append('choice', choice);
			data.append('cats', cats || '');
			window.navigator.sendBeacon(settings.statsUrl, data);
		} catch (error) {
			/* ignore */
		}
	}

	function reportDecision(consent) {
		var optional = categories.filter(function (category) {
			return category !== 'necessary';
		});
		var granted = optional.filter(function (category) {
			return Boolean(consent.categories[category]);
		});

		if (granted.length === optional.length) {
			sendConsentStat('all', '');
		} else if (granted.length === 0) {
			sendConsentStat('necessary', '');
		} else {
			sendConsentStat('custom', granted.join(','));
		}
	}

	function revokedCategories(previous, next) {
		return categories.filter(function (category) {
			return category !== 'necessary' && Boolean(previous.categories[category]) && !next.categories[category];
		});
	}

	function deniedCategories(consent) {
		return Object.keys(revokeCookiePatterns).filter(function (category) {
			return !consent.categories[category];
		});
	}

	function cookieDomainVariants() {
		// A cookie can only be removed with the same Domain attribute it was set
		// with (_ga lives on ".example.ch", others on the exact host). Try "no
		// domain" plus every parent domain down to the registrable level.
		var parts = window.location.hostname.split('.');
		var variants = [''];

		for (var i = 0; i < parts.length - 1; i++) {
			variants.push('.' + parts.slice(i).join('.'));
		}

		return variants;
	}

	function deleteCookie(name) {
		cookieDomainVariants().forEach(function (domain) {
			document.cookie = name + '=; Max-Age=0; Expires=Thu, 01 Jan 1970 00:00:00 GMT; Path=/' + (domain ? '; Domain=' + domain : '');
		});
	}

	function cleanupCategoryCookies(categoryList) {
		if (!categoryList.length || !document.cookie) {
			return;
		}

		var names = document.cookie.split(';').map(function (cookie) {
			return cookie.split('=')[0].trim();
		});
		var removed = [];

		categoryList.forEach(function (category) {
			var patterns = revokeCookiePatterns[category] || [];

			names.forEach(function (name) {
				if (!name || name === cookieName || removed.indexOf(name) !== -1) {
					return;
				}

				var matches = patterns.some(function (pattern) {
					return pattern.test(name);
				});

				if (matches) {
					deleteCookie(name);
					removed.push(name);
				}
			});
		});

		debugLog('LSCC removed cookies', removed);
	}

	function collectGoogleTagIds() {
		var ids = [];

		function add(id) {
			if (typeof id === 'string' && /^(G|UA|AW|GT|DC)-[A-Z0-9-]+$/i.test(id) && ids.indexOf(id) === -1) {
				ids.push(id);
			}
		}

		if (Array.isArray(window.dataLayer)) {
			window.dataLayer.forEach(function (entry) {
				if (entry && entry[0] === 'config') {
					add(entry[1]);
				}
			});
		}

		if (window.google_tag_manager && typeof window.google_tag_manager === 'object') {
			Object.keys(window.google_tag_manager).forEach(add);
		}

		return ids;
	}

	function stopRunningTrackers(revoked) {
		// Scripts that were already started on this page keep running until the
		// page is left. Stop what the vendors' own opt-out switches allow, so no
		// further hit (incl. the pagehide beacon GA sends on reload) goes out.
		var statistics = revoked.indexOf('statistics') !== -1;
		var marketing = revoked.indexOf('marketing') !== -1;

		if (statistics || marketing) {
			collectGoogleTagIds().forEach(function (id) {
				var isAdvertising = /^(AW|DC)-/i.test(id);

				if ((isAdvertising && marketing) || (!isAdvertising && statistics)) {
					window['ga-disable-' + id] = true;
				}
			});

			if (typeof window.gtag === 'function') {
				var update = {};

				if (statistics) {
					update.analytics_storage = 'denied';
				}

				if (marketing) {
					update.ad_storage = 'denied';
					update.ad_user_data = 'denied';
					update.ad_personalization = 'denied';
				}

				try {
					window.gtag('consent', 'update', update);
				} catch (error) {
					/* ignore */
				}
			}
		}

		if (marketing && typeof window.fbq === 'function') {
			try {
				window.fbq('consent', 'revoke');
			} catch (error) {
				/* ignore */
			}
		}
	}

	function isSettingsHash() {
		return window.location.hash === settingsHash;
	}

	function clearSettingsHash() {
		if (!isSettingsHash() || !window.history || typeof window.history.replaceState !== 'function') {
			return;
		}

		try {
			window.history.replaceState(null, document.title, window.location.pathname + window.location.search);
		} catch (error) {
			/* ignore */
		}
	}

	function bindSettingsHash(root, reopenButton) {
		// Any same-host link ending in #cookie-settings opens the settings on the
		// current page (delegated, so menu/footer links rendered later work too).
		document.addEventListener('click', function (event) {
			var target = event.target;
			var link = target && typeof target.closest === 'function' ? target.closest('a[href]') : null;

			if (!link) {
				return;
			}

			var href = link.getAttribute('href') || '';

			if (href.slice(-settingsHash.length) !== settingsHash) {
				return;
			}

			if (link.host && link.host !== window.location.host) {
				return;
			}

			event.preventDefault();
			setBannerVisible(root, reopenButton, true, true);
		});

		window.addEventListener('hashchange', function () {
			if (isSettingsHash()) {
				setBannerVisible(root, reopenButton, true, true);
			}
		});
	}

	function normalizeScriptType(type) {
		var allowedTypes = ['text/javascript', 'application/javascript', 'module'];
		var normalized = type ? String(type).toLowerCase() : '';

		return allowedTypes.indexOf(normalized) !== -1 ? normalized : 'text/javascript';
	}

	function shouldCopyScriptAttribute(attributeName) {
		var name = String(attributeName).toLowerCase();

		return name !== 'type' && name !== 'data-cookie-category' && name !== 'data-cookie-type' && name.indexOf('on') !== 0;
	}

	function buildActiveScript(script) {
		var activeScript = document.createElement('script');

		Array.prototype.forEach.call(script.attributes, function (attribute) {
			if (attribute.name === 'data-cookie-type') {
				activeScript.setAttribute('type', normalizeScriptType(attribute.value));
				return;
			}

			if (!shouldCopyScriptAttribute(attribute.name)) {
				return;
			}

			activeScript.setAttribute(attribute.name, attribute.value);
		});

		if (!activeScript.getAttribute('type')) {
			activeScript.setAttribute('type', normalizeScriptType(''));
		}

		return activeScript;
	}

	function activateBlockedScripts() {
		// Some gated integrations (e.g. an external library plus an inline init
		// that depends on it) require execution order. Activate sequentially and
		// wait for each external script to load before running the next node, so
		// a following inline script never runs before its dependency is ready.
		restoreExternalMediaThumbnails();

		var blockedScripts = Array.prototype.slice.call(
			document.querySelectorAll('script[type="text/plain"][data-cookie-category]')
		);
		var activatedCount = 0;

		function activateNext(index) {
			if (index >= blockedScripts.length) {
				debugLog('LSCC activated scripts', activatedCount);
				return;
			}

			var script = blockedScripts[index];
			var category = script.getAttribute('data-cookie-category');

			if (!category || !consentAllowsAll(category)) {
				activateNext(index + 1);
				return;
			}

			var activeScript = buildActiveScript(script);
			var hasSrc = Boolean(activeScript.src || activeScript.getAttribute('src'));
			activatedCount += 1;

			if (hasSrc) {
				// async=false keeps external scripts in insertion order; the
				// load/error callback gates the next (possibly inline) script.
				activeScript.async = false;
				activeScript.onload = activeScript.onerror = function () {
					activateNext(index + 1);
				};
				script.parentNode.replaceChild(activeScript, script);
			} else {
				activeScript.text = script.text || script.textContent || '';
				script.parentNode.replaceChild(activeScript, script);
				activateNext(index + 1);
			}
		}

		activateNext(0);
	}

	function restoreExternalMediaThumbnails() {
		// Server-side gating (e.g. the Yotu module) parks lazy thumbnail URLs in
		// data-lscc-orig-src so the theme lazy-load cannot fetch them before
		// consent. Restore them once external media is allowed and hide any
		// gated-gallery consent notice.
		if (!consentAllows('external_media')) {
			return;
		}

		var images = document.querySelectorAll('img[data-lscc-orig-src]');

		Array.prototype.forEach.call(images, function (img) {
			var url = img.getAttribute('data-lscc-orig-src');

			if (url) {
				img.setAttribute('src', url);
				img.setAttribute('data-orig-src', url);
			}

			img.removeAttribute('data-lscc-orig-src');

			if (img.classList) {
				img.classList.remove('lazyload');
				img.classList.remove('lscc-gated-thumb');
			}
		});

		var notices = document.querySelectorAll('[data-lscc-gated-notice]');

		Array.prototype.forEach.call(notices, function (notice) {
			notice.hidden = true;
		});
	}

	function createMediaIframe(component) {
		var iframe = document.createElement('iframe');
		var src = component.getAttribute('data-lscc-src');
		var title = component.getAttribute('data-lscc-title') || '';
		var service = component.getAttribute('data-lscc-service') || '';

		if (!src) {
			return null;
		}

		// Start playback right after consent when the visitor used the play button.
		if (component.getAttribute('data-lscc-autoplay-now') === '1' && (service === 'youtube' || service === 'vimeo')) {
			src += (src.indexOf('?') === -1 ? '?' : '&') + 'autoplay=1';
		}

		iframe.setAttribute('class', 'lscc-media__iframe');
		iframe.setAttribute('src', src);
		iframe.setAttribute('title', title);
		iframe.setAttribute('loading', 'lazy');
		iframe.setAttribute('referrerpolicy', 'strict-origin-when-cross-origin');
		iframe.setAttribute('allowfullscreen', '');

		if (service === 'youtube' || service === 'vimeo') {
			iframe.setAttribute('allow', 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share');
		}

		return iframe;
	}

	function setMediaComponentLoaded(component, loaded) {
		var placeholder = component.querySelector('.lscc-media__placeholder');
		var iframe = component.querySelector('.lscc-media__iframe');

		if (loaded && !iframe) {
			iframe = createMediaIframe(component);

			if (!iframe) {
				return;
			}

			component.appendChild(iframe);
		}

		if (!loaded && iframe) {
			iframe.parentNode.removeChild(iframe);
		}

		if (placeholder) {
			placeholder.hidden = Boolean(loaded);
		}

		component.classList.toggle('is-loaded', Boolean(loaded));
		component.setAttribute('data-lscc-loaded', loaded ? '1' : '0');
	}

	function syncMediaComponents() {
		var components = document.querySelectorAll('[data-lscc-media][data-lscc-category="external_media"]');
		var allowed = consentAllows('external_media');
		var loadedCount = 0;

		Array.prototype.forEach.call(components, function (component) {
			setMediaComponentLoaded(component, allowed);

			if (allowed) {
				loadedCount += 1;
			}
		});

		debugLog('LSCC media components synced', loadedCount);
	}

	function acceptExternalMedia(root, reopenButton) {
		var consent = getStoredConsent();

		consent.categories.external_media = true;
		writeConsent(consent);
		activateBlockedScripts();
		syncMediaComponents();

		if (root && reopenButton) {
			setBannerVisible(root, reopenButton, false, false);
		}
	}

	function bindMediaComponents(root, reopenButton) {
		var buttons = document.querySelectorAll('[data-lscc-accept-media]');

		Array.prototype.forEach.call(buttons, function (button) {
			if (button.getAttribute('data-lscc-media-bound') === '1') {
				return;
			}

			button.setAttribute('data-lscc-media-bound', '1');
			button.addEventListener('click', function (event) {
				event.preventDefault();

				if (button.hasAttribute('data-lscc-autoplay') && typeof button.closest === 'function') {
					var playComponent = button.closest('[data-lscc-media]');

					if (playComponent) {
						playComponent.setAttribute('data-lscc-autoplay-now', '1');
					}
				}

				acceptExternalMedia(root, reopenButton);
			});
		});
	}

	function createConsent(allowAll) {
		var consent = getDefaultConsent();

		categories.forEach(function (category) {
			consent.categories[category] = category === 'necessary' ? true : Boolean(allowAll);
		});

		return consent;
	}

	function collectConsent(root) {
		var consent = getDefaultConsent();
		var inputs = root.querySelectorAll('[data-lscc-category]');

		Array.prototype.forEach.call(inputs, function (input) {
			var category = input.getAttribute('data-lscc-category');

			if (!category) {
				return;
			}

			consent.categories[category] = category === 'necessary' ? true : Boolean(input.checked);
		});

		return consent;
	}

	function updateInputs(root, consent) {
		var normalized = normalizeConsent(consent);
		var inputs = root.querySelectorAll('[data-lscc-category]');

		Array.prototype.forEach.call(inputs, function (input) {
			var category = input.getAttribute('data-lscc-category');

			if (!category || !hasOwn(normalized.categories, category)) {
				return;
			}

			input.checked = Boolean(normalized.categories[category]);
		});
	}

	function setQuickButtonState(button, state) {
		// state: 'active' | 'inactive' | 'neutral'. Display only.
		if (!button) {
			return;
		}

		button.classList.toggle('is-active', state === 'active');
		button.classList.toggle('is-inactive', state === 'inactive');
		button.setAttribute('aria-pressed', state === 'active' ? 'true' : 'false');
	}

	function updateQuickButtons(root) {
		// Reflect the stored consent on the quick-choice buttons so the active
		// preset is visible on open. Pure presentation: reads getStoredConsent(),
		// never writes. Before any choice (no stored consent) both stay neutral so
		// "Accept all" and "Necessary only" remain equally prominent.
		var acceptAll = root.querySelector('[data-lscc-accept-all]');
		var necessary = root.querySelector('[data-lscc-necessary]');

		if (!hasStoredConsent()) {
			setQuickButtonState(acceptAll, 'neutral');
			setQuickButtonState(necessary, 'neutral');
			return;
		}

		var consent = getStoredConsent();
		var optional = categories.filter(function (category) {
			return category !== 'necessary';
		});
		var allOn = optional.length > 0 && optional.every(function (category) {
			return Boolean(consent.categories[category]);
		});
		var allOff = optional.every(function (category) {
			return !consent.categories[category];
		});

		// allOn -> Accept all active; allOff -> Necessary only active; mixed
		// (custom) -> neither active, both de-emphasised.
		setQuickButtonState(acceptAll, allOn ? 'active' : 'inactive');
		setQuickButtonState(necessary, allOff ? 'active' : 'inactive');
	}

	function setBannerVisible(root, reopenButton, visible, showSettings) {
		var settingsPanel = root.querySelector('[data-lscc-settings]');
		var mainActions = root.querySelector('[data-lscc-main-actions]');

		root.hidden = !visible;
		root.setAttribute('aria-hidden', visible ? 'false' : 'true');

		if (!visible) {
			// Closing must not leave #cookie-settings behind, otherwise a reload
			// (or the same link clicked again) would not behave as expected.
			clearSettingsHash();
		}
		// Position "hidden": the reopen button is never shown. The element stays in
		// the DOM (init requires it) but is kept hidden permanently; consent can
		// still be re-opened via the [simple_cookie_settings] shortcut.
		// "reopenDismissed": visitor temporarily hid the reopen button via its X
		// for this page view (no storage; reappears on the next reload).
		var positionHidden = reopenButton.getAttribute('data-position') === 'hidden';
		reopenButton.hidden = visible || !hasStoredConsent() || positionHidden || reopenDismissed;
		syncSettingsTriggers(visible);

		var overlay = document.querySelector('[data-lscc-overlay]');
		if (overlay) {
			overlay.hidden = !visible;
			overlay.setAttribute('aria-hidden', visible ? 'false' : 'true');
		}

		if (settingsPanel) {
			settingsPanel.hidden = !showSettings;
			settingsPanel.setAttribute('aria-hidden', showSettings ? 'false' : 'true');
		}

		if (mainActions) {
			mainActions.hidden = false;
		}

		var openSettingsBtn = root.querySelector('[data-lscc-open-settings]');
		if (openSettingsBtn) {
			openSettingsBtn.hidden = Boolean(showSettings);
		}

		if (visible) {
			updateInputs(root, getStoredConsent());
			updateQuickButtons(root);
		}

		if (visible && showSettings) {
			focusSettings(root);
		}

		// v1.4.0 (ADR-48): after the banner closes, the button must come back
		// visible (never stay resting) and the waiting time starts again.
		if (reopenRest) {
			reopenRest.wake();
		}
	}

	function syncSettingsTriggers(expanded) {
		var triggers = document.querySelectorAll('[data-lscc-open-consent-settings]');

		Array.prototype.forEach.call(triggers, function (trigger) {
			trigger.setAttribute('aria-expanded', expanded ? 'true' : 'false');
		});
	}

	function focusSettings(root) {
		var target = root.querySelector('[data-lscc-settings] input:not([disabled]), [data-lscc-settings] button');

		if (!target || typeof target.focus !== 'function') {
			return;
		}

		window.setTimeout(function () {
			target.focus();
		}, 0);
	}

	function bindSettingsTriggers(root, reopenButton) {
		var triggers = document.querySelectorAll('[data-lscc-open-consent-settings]');

		Array.prototype.forEach.call(triggers, function (trigger) {
			if (trigger.getAttribute('data-lscc-trigger-bound') === '1') {
				return;
			}

			trigger.setAttribute('data-lscc-trigger-bound', '1');
			trigger.setAttribute('aria-expanded', 'false');
			trigger.addEventListener('click', function (event) {
				event.preventDefault();
				setBannerVisible(root, reopenButton, true, true);
			});
		});
	}

	function getSeenLocales() {
		try {
			var raw = window.localStorage.getItem(seenLocalesKey);
			var list = raw ? JSON.parse(raw) : [];
			return Array.isArray(list) ? list : [];
		} catch (error) {
			return [];
		}
	}

	function setSeenLocales(list) {
		try {
			window.localStorage.setItem(seenLocalesKey, JSON.stringify(list));
		} catch (error) {
			/* localStorage can be unavailable in hardened browser modes. */
		}
	}

	function addSeenLocale(locale) {
		if (!locale) {
			return;
		}
		var list = getSeenLocales();
		if (list.indexOf(locale) === -1) {
			list.push(locale);
			setSeenLocales(list);
		}
	}

	function getLegacyLocale() {
		try {
			return window.localStorage.getItem(localeKey) || '';
		} catch (error) {
			return '';
		}
	}

	function saveAndClose(root, reopenButton, consent) {
		var previous = hasStoredConsent() ? getStoredConsent() : null;
		var saved = writeConsent(consent);
		var revoked = previous ? revokedCategories(previous, saved) : [];
		// Mark the current locale as "seen" so the banner is shown at most once
		// per language. Separate light key; lscc_consent is untouched.
		addSeenLocale(currentLocale);
		// Keep the visible checkboxes in lockstep with the saved consent, so the
		// quick actions ("Alle akzeptieren" / "Nur notwendige") and the settings
		// panel never drift apart.
		updateInputs(root, consent);
		updateQuickButtons(root);
		bannerDecided = true;
		reportDecision(saved);
		// v1.5.0 (ADR-49): consent update first, then (below) activate scripts.
		updateConsentMode(saved);

		if (revoked.length) {
			// v1.0.8 (ADR-42): withdrawal must take effect immediately. Stop the
			// already running trackers, remove their cookies and reload, so no
			// script started under the old consent keeps running on this page.
			// After the reload every gated script stays type="text/plain".
			stopRunningTrackers(revoked);
			cleanupCategoryCookies(revoked);
			setBannerVisible(root, reopenButton, false, false);
			debugLog('LSCC consent withdrawn, reloading', revoked);
			window.location.reload();
			return;
		}

		activateBlockedScripts();
		syncMediaComponents();
		setBannerVisible(root, reopenButton, false, false);
	}

	// v1.2.0 (ADR-46): the reopen button shrinks to a round icon once the visitor
	// scrolls (default 100 px, at the latest after the first screen, or after an
	// optional anchor element) and returns to full size at the top. Presentation
	// only - consent handling is not touched. Opt-in via data-compact="1".
	function prefersReducedMotion() {
		try {
			return Boolean(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);
		} catch (error) {
			return false;
		}
	}

	function canHover() {
		try {
			return Boolean(window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches);
		} catch (error) {
			return false;
		}
	}

	function isFocusVisible(element) {
		try {
			return element.matches(':focus-visible');
		} catch (error) {
			return true;
		}
	}

	function initReopenCompact(button) {
		if (button.getAttribute('data-compact') !== '1' || button.getAttribute('data-position') === 'hidden') {
			return;
		}

		var threshold = parseInt(button.getAttribute('data-compact-threshold'), 10);
		if (isNaN(threshold) || threshold < 0) {
			threshold = 100;
		}

		var selector = button.getAttribute('data-compact-selector') || '';
		var autoDetect = button.getAttribute('data-compact-auto') === '1';
		var anchor = resolveHero();

		// v1.3.0 (ADR-47): hero = the configured selector; otherwise (if enabled)
		// the first documented candidate that looks like a hero; otherwise none,
		// and the scroll distance applies (default 100 px, at the latest after
		// the first screen) - the 1.2.0 behaviour.
		function resolveHero() {
			if (selector) {
				try {
					var own = document.querySelector(selector);
					if (own) {
						return own;
					}
				} catch (error) {
					/* Invalid selector -> automatic detection / scroll distance. */
				}
			}

			return autoDetect ? detectHero() : null;
		}

		function detectHero() {
			var candidates = [
				'[data-mcb-hero]',
				'#hero',
				'.hero',
				'#sliders-container',
				'.fusion-page-title-bar',
				'.fusion-tb-page-title-bar',
				'#main .post-content > .fusion-fullwidth',
				'.wp-block-cover'
			];
			var viewport = window.innerHeight || document.documentElement.clientHeight || 0;
			var scrollY = window.pageYOffset || document.documentElement.scrollTop || 0;

			for (var i = 0; i < candidates.length; i++) {
				var element = document.querySelector(candidates[i]);
				if (!element) {
					continue;
				}
				var rect = element.getBoundingClientRect();
				var top = rect.top + scrollY;
				// A hero starts within the first screen and is neither tiny nor
				// a whole page section (e.g. an empty slider area or a long block).
				if (rect.height >= 120 && top < viewport * 0.75 && rect.height <= viewport * 1.5) {
					return element;
				}
			}

			return null;
		}

		var expandable = button.getAttribute('data-compact-expand') === '1';
		var compact = null;
		var peek = false;
		var ticking = false;
		var morphTimer = 0;

		function shouldCompact() {
			if (anchor && document.documentElement.contains(anchor)) {
				return anchor.getBoundingClientRect().bottom <= 0;
			}

			var y = window.pageYOffset || document.documentElement.scrollTop || 0;
			var viewport = window.innerHeight || document.documentElement.clientHeight || 0;
			var limit = viewport > 0 ? Math.min(threshold, viewport) : threshold;

			return y > limit;
		}

		function clearMorph() {
			button.classList.remove('lscc-reopen--morph');
			button.style.width = '';
			button.style.height = '';
			button.style.borderRadius = '';
		}

		// Animate between the current and the new size (FLIP-like): measure,
		// switch the classes, measure again, pin the START size without a
		// transition, then enable the transition and set the END size.
		function morph(change) {
			window.clearTimeout(morphTimer);
			clearMorph();

			var from = button.getBoundingClientRect();
			var fromRadius = window.getComputedStyle(button).borderTopLeftRadius;

			change();

			if (button.hidden || from.width === 0 || prefersReducedMotion()) {
				return;
			}

			var to = button.getBoundingClientRect();
			var toRadius = window.getComputedStyle(button).borderTopLeftRadius;
			if (Math.round(from.width) === Math.round(to.width) && Math.round(from.height) === Math.round(to.height)) {
				return;
			}

			button.style.width = from.width + 'px';
			button.style.height = from.height + 'px';
			button.style.borderRadius = fromRadius;
			void button.offsetWidth; // Commit the start state (no transition yet).

			button.classList.add('lscc-reopen--morph');
			button.style.width = to.width + 'px';
			button.style.height = to.height + 'px';
			button.style.borderRadius = toRadius;

			morphTimer = window.setTimeout(clearMorph, 220);
		}

		function setPeek(next, animate) {
			if (next === peek) {
				return;
			}
			peek = next;
			var change = function () {
				button.classList.toggle('lscc-reopen--peek', next);
				// v1.6.0 (ADR-50): while the icon is expanded (hover / keyboard
				// focus) the further floating elements of the rest list (default
				// Avada "#toTop") step aside, so the full label never lies under them.
				document.documentElement.classList.toggle('mcb-reopen-peek', next && compact);
			};
			if (animate && compact) {
				morph(change);
			} else {
				change();
			}
		}

		function update() {
			ticking = false;
			var next = shouldCompact();
			if (next === compact) {
				return;
			}
			var first = compact === null;
			compact = next;
			var change = function () {
				button.classList.toggle('lscc-reopen--compact', next);
				document.documentElement.classList.toggle('mcb-reopen-peek', peek && next);
			};
			if (first) {
				change(); // No animation on page load.
			} else {
				morph(change);
			}
		}

		function requestUpdate() {
			if (!ticking) {
				ticking = true;
				window.requestAnimationFrame(update);
			}
		}

		window.addEventListener('scroll', requestUpdate, { passive: true });
		window.addEventListener('resize', requestUpdate, { passive: true });
		update();

		// Heights can still change until images and fonts are loaded: detect the
		// hero once more on "load" (only relevant for the automatic detection).
		if (autoDetect && document.readyState !== 'complete') {
			window.addEventListener('load', function () {
				anchor = resolveHero();
				requestUpdate();
			});
		}

		if (expandable) {
			button.addEventListener('mouseenter', function () {
				if (canHover()) {
					setPeek(true, true);
				}
			});
			button.addEventListener('mouseleave', function () {
				setPeek(false, true);
			});
			button.addEventListener('focus', function () {
				if (isFocusVisible(button)) {
					setPeek(true, true);
				}
			});
			button.addEventListener('blur', function () {
				setPeek(false, true);
			});
		}

		// Opening the banner hides the button; it must come back collapsed.
		button.addEventListener('click', function () {
			setPeek(false, false);
		});
	}

	// v1.4.0 (ADR-48): at the end of the page the reopen button and the listed
	// further floating elements (default: Avada's "#toTop") rest - after the
	// waiting time without activity they fade out (class on <html>), so links
	// such as "Datenschutz" underneath are free. Scroll, wheel, touch move, any
	// key and a touch/mouse movement outside the edge band bring them back at
	// once. Never while hovered, focused or expanded. Presentation only.
	function initReopenRest(button) {
		if (button.getAttribute('data-rest') !== '1' || button.getAttribute('data-position') === 'hidden') {
			return null;
		}

		var html = document.documentElement;
		var delay = parseInt(button.getAttribute('data-rest-delay'), 10);
		delay = (isNaN(delay) ? 5 : Math.max(2, Math.min(30, delay))) * 1000;
		var band = 140;
		var bandAtTop = (button.getAttribute('data-position') || '').indexOf('top') === 0;
		var withSelector = button.getAttribute('data-rest-with') || '';
		var others = [];
		var viewportHeight = window.innerHeight || 0;
		var timer = null;
		var backTimer = null;
		var hovered = false;
		var lastMove = 0;

		// Further elements: the whole list first; if it is invalid, each part on
		// its own - invalid parts are ignored, never a script error. Marked with
		// an attribute (no inline style on foreign elements).
		function collectOthers() {
			var found = [];
			var add = function (list) {
				for (var i = 0; i < list.length; i++) {
					if (found.indexOf(list[i]) === -1 && list[i] !== button) {
						found.push(list[i]);
					}
				}
			};

			if (withSelector) {
				try {
					add(document.querySelectorAll(withSelector));
				} catch (error) {
					withSelector.split(',').forEach(function (part) {
						part = part.trim();
						if (!part) {
							return;
						}
						try {
							add(document.querySelectorAll(part));
						} catch (ignore) {
							/* Invalid selector part - ignored. */
						}
					});
				}
			}

			found.forEach(function (element) {
				element.setAttribute('data-mcb-rest-with', '');
			});
			others = found;
		}

		// Read only when the timer fires (once per waiting time), never in the
		// scroll path. A page shorter than the window counts as "at the end".
		function atEnd() {
			var root = document.documentElement;
			var height = Math.max(root.scrollHeight, document.body ? document.body.scrollHeight : 0);
			return window.innerHeight + (window.pageYOffset || 0) >= height - 2;
		}

		function isControl(node) {
			if (!node) {
				return false;
			}
			if (button.contains(node)) {
				return true;
			}
			for (var i = 0; i < others.length; i++) {
				if (others[i].contains(node)) {
					return true;
				}
			}
			return false;
		}

		function busy() {
			return hovered || isControl(document.activeElement) || button.classList.contains('lscc-reopen--peek');
		}

		function rest() {
			timer = null;
			// Not while the banner is open or the button is hidden (no consent
			// yet, dismissed with the x), never under a busy pointer/focus, and
			// only at the end of the page.
			if (button.hidden || busy() || !atEnd()) {
				return;
			}
			html.classList.add('mcb-reopen-rest');
		}

		// Every activity restarts the one timer; whether the page is at its end
		// is checked when it fires. The scroll path therefore reads nothing from
		// the layout (no forced style/layout recalculation).
		function arm() {
			window.clearTimeout(timer);
			timer = window.setTimeout(rest, delay);
		}

		function wake() {
			if (html.classList.contains('mcb-reopen-rest')) {
				html.classList.remove('mcb-reopen-rest');
				html.classList.add('mcb-reopen-back');
				window.clearTimeout(backTimer);
				backTimer = window.setTimeout(function () {
					html.classList.remove('mcb-reopen-back');
				}, 400);
			}
			arm();
		}

		// Edge band on the button's side (bottom-* / top-*), cached window height.
		function outsideBand(clientY) {
			return bandAtTop ? clientY > band : clientY < viewportHeight - band;
		}

		collectOthers();

		var passive = { passive: true };
		window.addEventListener('scroll', wake, passive);
		window.addEventListener('wheel', wake, passive);
		window.addEventListener('touchmove', wake, passive);
		window.addEventListener('keydown', wake, passive);
		window.addEventListener('touchstart', function (event) {
			var touch = event.touches && event.touches[0];
			if (touch && outsideBand(touch.clientY)) {
				wake();
			}
		}, passive);
		window.addEventListener('mousemove', function (event) {
			var now = Date.now();
			if (now - lastMove < 150) {
				return;
			}
			lastMove = now;
			if (outsideBand(event.clientY)) {
				wake();
			}
		}, passive);
		window.addEventListener('resize', function () {
			viewportHeight = window.innerHeight || viewportHeight;
		}, passive);
		window.addEventListener('load', collectOthers);
		document.addEventListener('pointerover', function (event) {
			var now = isControl(event.target);
			if (hovered && !now) {
				arm(); // Left a control: the waiting time starts again.
			}
			hovered = now;
		}, passive);
		document.addEventListener('focusout', function () {
			window.setTimeout(arm, 0);
		}, passive);

		arm();

		return { wake: wake };
	}

	function initBanner() {
		var root = document.querySelector('[data-lscc-root]');
		var reopenButton = document.querySelector('[data-lscc-reopen]');

		if (!root || !reopenButton) {
			bindMediaComponents(null, null);
			activateBlockedScripts();
			syncMediaComponents();
			return;
		}

		// Before the first setBannerVisible(): the button must already have its
		// correct state when it becomes visible (no full->compact flash).
		initReopenCompact(reopenButton);
		reopenRest = initReopenRest(reopenButton);

		root.querySelector('[data-lscc-accept-all]').addEventListener('click', function () {
			saveAndClose(root, reopenButton, createConsent(true));
		});

		root.querySelector('[data-lscc-necessary]').addEventListener('click', function () {
			saveAndClose(root, reopenButton, createConsent(false));
		});

		root.querySelector('[data-lscc-open-settings]').addEventListener('click', function () {
			setBannerVisible(root, reopenButton, true, true);
		});

		root.querySelector('[data-lscc-settings]').addEventListener('submit', function (event) {
			event.preventDefault();
			saveAndClose(root, reopenButton, collectConsent(root));
		});

		bindSettingsTriggers(root, reopenButton);
		bindSettingsHash(root, reopenButton);
		bindMediaComponents(root, reopenButton);

		var reopenDismiss = reopenButton.querySelector('[data-lscc-reopen-dismiss]');
		if (reopenDismiss) {
			reopenDismiss.addEventListener('click', function (event) {
				// Temporary, visitor-initiated hide of the reopen button. Does not
				// touch consent, cookie, localStorage or settings; the button
				// reappears after a normal page reload.
				event.preventDefault();
				event.stopPropagation();
				reopenDismissed = true;
				reopenButton.hidden = true;
			});
		}

		// Stored consent is the single source of truth for the checkboxes on every
		// load — independent of any browser form-state restoration after a reload.
		updateInputs(root, getStoredConsent());
		updateQuickButtons(root);

		if (hasStoredConsent()) {
			// v1.0.8 (ADR-42): follow-up cleanup after a withdrawal - a script may
			// have re-set a cookie while the previous page was unloading.
			cleanupCategoryCookies(deniedCategories(getStoredConsent()));
		}

		if (isSettingsHash()) {
			// Opened via a #cookie-settings link from another page.
			if (hasStoredConsent()) {
				activateBlockedScripts();
			}
			syncMediaComponents();
			setBannerVisible(root, reopenButton, true, true);
			return;
		}

		if (hasStoredConsent()) {
			activateBlockedScripts();
			syncMediaComponents();

			// Locale-aware display: show the banner at most ONCE per language by
			// tracking every locale it was already seen/confirmed in. Existing
			// consent, cookie, localStorage and the consent version stay
			// untouched; the checkboxes remain pre-filled from the stored consent.
			var seen = getSeenLocales();
			if (seen.length === 0) {
				// Migrate the v0.5.4 single-locale key, if present.
				var legacy = getLegacyLocale();
				if (legacy) {
					addSeenLocale(legacy);
					seen = getSeenLocales();
				}
			}
			if (seen.length === 0) {
				// Consent exists but no locale was ever recorded: adopt the current
				// one silently (no re-show for already-consented visitors).
				addSeenLocale(currentLocale);
			} else if (currentLocale !== '' && seen.indexOf(currentLocale) === -1) {
				// A language not seen before -> show the banner once.
				setBannerVisible(root, reopenButton, true, false);
				return;
			}

			setBannerVisible(root, reopenButton, false, false);
			return;
		}

		syncMediaComponents();
		setBannerVisible(root, reopenButton, true, false);

		// v1.5.0 (ADR-49): banner shown without any stored consent - if the page
		// is left without a decision, count one "closed without decision".
		bannerShownUndecided = true;
		window.addEventListener('pagehide', function () {
			if (bannerShownUndecided && !bannerDecided) {
				bannerShownUndecided = false;
				sendConsentStat('dismissed', '');
			}
		});
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initBanner);
	} else {
		initBanner();
	}
}());
