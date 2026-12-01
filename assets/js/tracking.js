(function () {
  const DEFAULT_CONFIG = {
    metaPixelId: '',
    ga4MeasurementId: '',
    googleAdsId: '',
    googleAdsLeadLabel: '',
    googleAdsCheckoutLabel: '',
    requireConsentBanner: false,
    privacyPolicyUrl: '/privacy-policy/',
    consentStorageKey: 'mercurie_cookie_consent_v1',
    attribStorageKey: 'mercurie_attrib_v1',
    attribCookieName: 'mercurie_attrib',
  };

  const CONFIG = Object.assign({}, DEFAULT_CONFIG, window.MERCURIE_TRACKING_CONFIG || {});

  const ATTRIB_KEYS = [
    'utm_source',
    'utm_medium',
    'utm_campaign',
    'utm_content',
    'utm_term',
    'gclid',
    'wbraid',
    'gbraid',
    'fbclid',
    'ttclid',
    'ref',
  ];

  // 1. Initialize Google Consent Mode v2 defaults before loading any tag
  window.dataLayer = window.dataLayer || [];
  function gtag() {
    window.dataLayer.push(arguments);
  }
  window.gtag = window.gtag || gtag;

  function readSavedConsent() {
    try {
      return localStorage.getItem(CONFIG.consentStorageKey);
    } catch (_) {
      return null;
    }
  }

  function saveConsent(value) {
    try {
      localStorage.setItem(CONFIG.consentStorageKey, value);
    } catch (_) {}
  }

  const savedConsent = readSavedConsent();
  const initialGranted = savedConsent === 'granted';

  gtag('consent', 'default', {
    ad_storage: initialGranted ? 'granted' : 'denied',
    ad_user_data: initialGranted ? 'granted' : 'denied',
    ad_personalization: initialGranted ? 'granted' : 'denied',
    analytics_storage: initialGranted ? 'granted' : 'denied',
    functionality_storage: 'granted',
    security_storage: 'granted',
    wait_for_update: 500,
  });
  gtag('set', 'ads_data_redaction', !initialGranted);
  gtag('set', 'url_passthrough', true);

  // 2. First-party UTM & Click-ID Attribution Capture
  function getCookie(name) {
    const escaped = name.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    const match = document.cookie.match(new RegExp('(?:^|; )' + escaped + '=([^;]*)'));
    return match ? decodeURIComponent(match[1]) : '';
  }

  function setCookie(name, value, days) {
    const expires = new Date(Date.now() + days * 864e5).toUTCString();
    const secure = location.protocol === 'https:' ? '; Secure' : '';
    document.cookie = `${name}=${encodeURIComponent(value)}; expires=${expires}; path=/; SameSite=Lax${secure}`;
  }

  function captureAttribution() {
    let existing = {};
    try {
      const raw = sessionStorage.getItem(CONFIG.attribStorageKey) || getCookie(CONFIG.attribCookieName);
      if (raw) existing = JSON.parse(raw) || {};
    } catch (_) {
      existing = {};
    }

    const params = new URLSearchParams(window.location.search);
    const fresh = {};
    ATTRIB_KEYS.forEach((key) => {
      const val = params.get(key);
      if (val && val.trim() !== '') {
        fresh[key] = val.trim().slice(0, 200);
      }
    });

    const fbp = getCookie('_fbp');
    let fbc = getCookie('_fbc');
    const fbclid = fresh.fbclid || existing.fbclid || '';
    if (!fbc && fbclid) {
      fbc = `fb.1.${Date.now()}.${fbclid}`;
    }

    const merged = Object.assign({}, existing, fresh, {
      landing_page: existing.landing_page || window.location.href.slice(0, 500),
      referrer: existing.referrer || (document.referrer || '').slice(0, 500),
      fbp: fbp || existing.fbp || '',
      fbc: fbc || existing.fbc || '',
    });

    try {
      const serialized = JSON.stringify(merged);
      sessionStorage.setItem(CONFIG.attribStorageKey, serialized);
      setCookie(CONFIG.attribCookieName, serialized, 30);
    } catch (_) {}

    return merged;
  }

  const attribution = captureAttribution();

  // 3. Google Tag (GA4 / Google Ads) & Meta Pixel Loaders
  let googleLoaded = false;
  let metaLoaded = false;

  function loadGoogleTags() {
    if (googleLoaded) return;
    const primaryId = CONFIG.ga4MeasurementId || CONFIG.googleAdsId;
    if (!primaryId) return;

    googleLoaded = true;
    const script = document.createElement('script');
    script.async = true;
    script.src = `https://www.googletagmanager.com/gtag/js?id=${encodeURIComponent(primaryId)}`;
    document.head.appendChild(script);

    gtag('js', new Date());
    if (CONFIG.ga4MeasurementId) {
      gtag('config', CONFIG.ga4MeasurementId, { anonymize_ip: true });
    }
    if (CONFIG.googleAdsId) {
      gtag('config', CONFIG.googleAdsId);
    }
  }

  function loadMetaPixel() {
    if (metaLoaded || !CONFIG.metaPixelId) return;
    if (readSavedConsent() === 'denied') return;
    if (CONFIG.requireConsentBanner && readSavedConsent() !== 'granted') return;

    metaLoaded = true;
    !(function (f, b, e, v, n, t, s) {
      if (f.fbq) return;
      n = f.fbq = function () {
        n.callMethod ? n.callMethod.apply(n, arguments) : n.queue.push(arguments);
      };
      if (!f._fbq) f._fbq = n;
      n.push = n;
      n.loaded = !0;
      n.version = '2.0';
      n.queue = [];
      t = b.createElement(e);
      t.async = !0;
      t.src = v;
      s = b.getElementsByTagName(e)[0];
      s.parentNode.insertBefore(t, s);
    })(window, document, 'script', 'https://connect.facebook.net/en_US/fbevents.js');

    window.fbq('init', CONFIG.metaPixelId);
    window.fbq('track', 'PageView');
  }

  function applyConsent(choice) {
    saveConsent(choice);
    const granted = choice === 'granted';
    gtag('consent', 'update', {
      ad_storage: granted ? 'granted' : 'denied',
      ad_user_data: granted ? 'granted' : 'denied',
      ad_personalization: granted ? 'granted' : 'denied',
      analytics_storage: granted ? 'granted' : 'denied',
    });
    gtag('set', 'ads_data_redaction', !granted);

    if (granted) {
      loadGoogleTags();
      loadMetaPixel();
    }
  }

  loadGoogleTags();
  if (initialGranted || !CONFIG.requireConsentBanner) {
    loadMetaPixel();
  }

  // 4. Outbound Affiliate / Offer Link Decoration & Click Tracking
  function buildJvZooTid(attrib) {
    const raw =
      attrib.utm_campaign ||
      attrib.utm_source ||
      (attrib.gclid ? 'g_' + attrib.gclid.slice(0, 16) : '') ||
      (attrib.fbclid ? 'fb_' + attrib.fbclid.slice(0, 16) : '');
    return String(raw || '').replace(/[^a-zA-Z0-9_-]/g, '').slice(0, 24);
  }

  function decorateOfferUrl(href) {
    if (!href) return href;
    try {
      const url = new URL(href, window.location.href);
      const isOfferLink =
        /(^|\.)jvz\d*\.com$/i.test(url.hostname) || url.pathname.endsWith('/go.php') || url.pathname === '/go.php';
      if (!isOfferLink) return href;

      if (url.pathname.endsWith('/go.php') || url.pathname === '/go.php') {
        ATTRIB_KEYS.forEach((key) => {
          if (attribution[key] && !url.searchParams.has(key)) {
            url.searchParams.set(key, attribution[key]);
          }
        });
      } else {
        const tid = buildJvZooTid(attribution);
        if (tid && !url.searchParams.has('tid')) {
          url.searchParams.set('tid', tid);
        }
      }
      return url.toString();
    } catch (_) {
      return href;
    }
  }

  function bindOfferLinks() {
    document.querySelectorAll('a[href]').forEach((anchor) => {
      const rawHref = anchor.getAttribute('href') || '';
      if (!/(jvz\d*\.com|go\.php)/i.test(rawHref)) return;

      const decorated = decorateOfferUrl(rawHref);
      if (decorated && decorated !== rawHref) {
        anchor.setAttribute('href', decorated);
      }

      if (!anchor.dataset.trackingBound) {
        anchor.dataset.trackingBound = '1';
        anchor.addEventListener('click', () => {
          window.MercurieTracking.trackOutboundOffer({
            productName: (anchor.textContent || 'Offer').trim().slice(0, 80),
            url: anchor.href,
          });
        });
      }
    });
  }

  // 5. Cookie Consent UI Banner
  function renderConsentBanner() {
    if (!CONFIG.requireConsentBanner || readSavedConsent() !== null) return;
    if (document.getElementById('mercurie-consent-banner')) return;

    const banner = document.createElement('aside');
    banner.id = 'mercurie-consent-banner';
    banner.setAttribute('role', 'dialog');
    banner.setAttribute('aria-label', 'Cookie preferences');
    banner.style.cssText = [
      'position:fixed',
      'bottom:16px',
      'right:16px',
      'left:16px',
      'max-width:440px',
      'margin-left:auto',
      'z-index:9999',
      'background:#0f172a',
      'color:#f8fafc',
      'border:1px solid rgba(148,163,184,0.35)',
      'border-radius:16px',
      'padding:16px 18px',
      'box-shadow:0 20px 50px rgba(15,23,42,0.35)',
      'font-family:Inter,system-ui,-apple-system,sans-serif',
      'font-size:13px',
      'line-height:1.5',
    ].join(';');

    banner.innerHTML = `
      <div style="font-weight:700;font-size:14px;margin-bottom:6px;color:#fff;">Cookie &amp; Measurement Preferences</div>
      <p style="margin:0 0 12px;color:#cbd5e1;">
        We use essential storage and optional analytics/advertising cookies (Google &amp; Meta) to measure campaign performance.
        See our <a href="${CONFIG.privacyPolicyUrl}" style="color:#93c5fd;text-decoration:underline;">Privacy Policy</a>.
      </p>
      <div style="display:flex;gap:8px;flex-wrap:wrap;justify-content:flex-end;">
        <button type="button" data-consent="denied" style="padding:8px 12px;border-radius:10px;border:1px solid #475569;background:transparent;color:#e2e8f0;font-weight:600;cursor:pointer;">Essential Only</button>
        <button type="button" data-consent="granted" style="padding:8px 14px;border-radius:10px;border:0;background:#4f46e5;color:#fff;font-weight:600;cursor:pointer;">Accept All</button>
      </div>
    `;

    banner.querySelectorAll('button[data-consent]').forEach((btn) => {
      btn.addEventListener('click', () => {
        applyConsent(btn.getAttribute('data-consent'));
        banner.remove();
      });
    });

    document.body.appendChild(banner);
  }

  // 6. Public Tracking API
  window.MercurieTracking = {
    getAttribution() {
      return Object.assign({}, attribution);
    },
    generateEventId(prefix = 'lead') {
      const rand = Math.random().toString(36).slice(2, 10);
      return `${prefix}_${Date.now()}_${rand}`;
    },
    decorateOfferUrl,
    trackLead({ email = '', firstName = '', source = '', category = 'enquiry', requestType = '', value = 0, currency = 'USD', eventId = '' } = {}) {
      const resolvedId = eventId || this.generateEventId('lead');

      if (typeof window.fbq === 'function' && CONFIG.metaPixelId) {
        if (email || firstName) {
          window.fbq('init', CONFIG.metaPixelId, {
            em: email ? String(email).trim().toLowerCase() : undefined,
            fn: firstName ? String(firstName).trim().toLowerCase() : undefined,
          });
        }
        window.fbq(
          'track',
          'Lead',
          {
            content_name: requestType || source || 'lead_form',
            content_category: category || 'enquiry',
            value: Number(value) || 0,
            currency,
          },
          { eventID: resolvedId }
        );
      }

      if (typeof window.gtag === 'function') {
        if (CONFIG.ga4MeasurementId) {
          window.gtag('event', 'generate_lead', {
            event_category: category || 'lead',
            event_label: source || requestType || 'website',
            value: Number(value) || 0,
            currency,
          });
        }
        if (CONFIG.googleAdsLeadLabel) {
          window.gtag('event', 'conversion', {
            send_to: CONFIG.googleAdsLeadLabel,
            value: Number(value) || 1.0,
            currency,
            transaction_id: resolvedId,
          });
        }
      }

      return resolvedId;
    },
    trackOutboundOffer({ productName = 'Offer', url = '', value = 0, currency = 'USD' } = {}) {
      const eventId = this.generateEventId('checkout');
      if (typeof window.fbq === 'function' && CONFIG.metaPixelId) {
        window.fbq(
          'track',
          'InitiateCheckout',
          {
            content_name: productName,
            value: Number(value) || 0,
            currency,
          },
          { eventID: eventId }
        );
      }
      if (typeof window.gtag === 'function') {
        if (CONFIG.ga4MeasurementId) {
          window.gtag('event', 'begin_checkout', {
            item_name: productName,
            outbound_url: url,
          });
        }
        if (CONFIG.googleAdsCheckoutLabel) {
          window.gtag('event', 'conversion', {
            send_to: CONFIG.googleAdsCheckoutLabel,
            transaction_id: eventId,
          });
        }
      }
    },
    resetConsent() {
      try {
        localStorage.removeItem(CONFIG.consentStorageKey);
      } catch (_) {}
      renderConsentBanner();
    },
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
      bindOfferLinks();
      renderConsentBanner();
    });
  } else {
    bindOfferLinks();
    renderConsentBanner();
  }
})();
