(function () {
  const DEFAULT_ENDPOINT =
    (window.MERCURIE_TRACKING_CONFIG && window.MERCURIE_TRACKING_CONFIG.submitEndpoint) || '/admin/submit.php';
  const DEFAULT_GO_ENDPOINT =
    (window.MERCURIE_TRACKING_CONFIG && window.MERCURIE_TRACKING_CONFIG.goEndpoint) || '/go.php';

  function getStatusNode(form) {
    const selector = form.dataset.statusSelector;
    if (selector) {
      return document.querySelector(selector);
    }
    return (
      form.querySelector('.form-status') ||
      form.parentElement?.querySelector('.signup-status') ||
      document.querySelector('.signup-status')
    );
  }

  function showError(form, message) {
    const errorBox = form.dataset.errorSelector
      ? document.querySelector(form.dataset.errorSelector)
      : null;

    if (errorBox) {
      errorBox.textContent = message;
      errorBox.classList.remove('hidden');
      return;
    }

    const statusNode = getStatusNode(form);
    if (statusNode) {
      statusNode.textContent = message;
    }
  }

  function hideError(form) {
    const errorBox = form.dataset.errorSelector
      ? document.querySelector(form.dataset.errorSelector)
      : null;
    if (errorBox) {
      errorBox.classList.add('hidden');
    }
  }

  function unlockBonusDrawer(form) {
    const panelSelector = form.dataset.panelSelector;
    const successSelector = form.dataset.successSelector;
    const panel = panelSelector ? document.querySelector(panelSelector) : null;
    const success = successSelector ? document.querySelector(successSelector) : null;
    if (panel) panel.classList.add('hidden');
    if (success) success.classList.remove('hidden');
  }

  function buildPayload(form) {
    const formData = new FormData(form);
    const payload = Object.fromEntries(formData.entries());

    const services = formData.getAll('service').filter(Boolean);
    if (services.length > 0) {
      payload.service = services;
    } else {
      delete payload.service;
    }

    if (form.dataset.category && !payload.category) {
      payload.category = form.dataset.category;
    }
    if (form.dataset.requestType && !payload.request_type) {
      payload.request_type = form.dataset.requestType;
    }
    if (form.dataset.source && !payload.source) {
      payload.source = form.dataset.source;
    }

    const firstName = String(payload.first_name || '').trim();
    if (firstName && (!payload.name || form.dataset.preferFirstName === 'true')) {
      payload.name = firstName;
    }

    const receipt = String(payload.receipt || '').trim();
    if (receipt && !payload.message) {
      payload.message = `Order receipt: ${receipt}`;
    }

    return payload;
  }

  async function handleLeadFormSubmit(form) {
    hideError(form);

    const emailValue = String(form.querySelector('input[type="email"]')?.value || '').trim();
    if (!emailValue || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailValue)) {
      showError(form, 'Please enter a valid email address.');
      return;
    }

    if (form.dataset.requireName === 'true') {
      const nameValue = String(form.querySelector('input[name="name"]')?.value || '').trim();
      if (!nameValue) {
        showError(form, 'Please fill in your name and email before submitting.');
        return;
      }
    }

    const payload = buildPayload(form);
    const tracking = window.MercurieTracking;
    const eventId = tracking ? tracking.generateEventId('lead') : '';
    if (tracking) {
      Object.assign(payload, tracking.getAttribution());
      if (eventId) payload.event_id = eventId;
    }

    const submitBtn = form.querySelector('button[type="submit"]');
    const originalBtnText = submitBtn ? submitBtn.textContent : '';
    const statusNode = getStatusNode(form);

    if (submitBtn) {
      submitBtn.disabled = true;
      if (form.dataset.loadingText) {
        submitBtn.textContent = form.dataset.loadingText;
      }
    }
    if (statusNode && !form.dataset.loadingText) {
      statusNode.textContent = 'Sending your request…';
    }

    try {
      const endpoint = form.getAttribute('action') || DEFAULT_ENDPOINT;
      const response = await fetch(endpoint, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
        },
        body: JSON.stringify(payload),
      });

      const data = await response.json().catch(() => ({}));
      if (!response.ok || !data.ok) {
        throw new Error(data.message || 'Request failed. Please try again.');
      }

      const firstName =
        String(payload.first_name || '').trim() ||
        String(payload.name || '').trim().split(' ')[0] ||
        '';

      const rawRedirect = form.dataset.redirectUrl || '';
      const resolvedRedirect = rawRedirect
        ? (tracking ? tracking.decorateOfferUrl(rawRedirect) : rawRedirect)
        : '';

      if (tracking) {
        tracking.trackLead({
          email: emailValue,
          firstName,
          source: payload.source || 'website',
          category: payload.category || 'enquiry',
          requestType: payload.request_type || 'lead_submission',
          eventId,
        });

        if (resolvedRedirect) {
          tracking.trackOutboundOffer({
            productName: form.dataset.redirectProduct || 'Offer',
            url: resolvedRedirect,
          });
        }
      }

      if (form.dataset.localEmailKey) {
        try {
          localStorage.setItem(form.dataset.localEmailKey, emailValue);
        } catch (_) {}
      }

      const mode = form.dataset.successMode || 'status';
      if (mode === 'drawer') {
        unlockBonusDrawer(form);
      } else if (mode === 'replace-offer') {
        const offerRaw = form.dataset.offerUrl || DEFAULT_GO_ENDPOINT;
        const offerUrl = tracking ? tracking.decorateOfferUrl(offerRaw) : offerRaw;
        const offerLabel = form.dataset.offerLabel || 'Continue to Offer →';
        form.innerHTML = `
          <div class="bonus-thank-you">
            <strong>Thank you! Your bonus kit request is confirmed.</strong>
            <a href="${offerUrl}" class="btn btn-primary" rel="noopener noreferrer" style="margin-top:10px;display:inline-flex;">${offerLabel}</a>
          </div>
        `;
        if (statusNode) {
          statusNode.textContent = 'Thanks — your request has been captured. Check your inbox shortly.';
        }
      } else {
        if (statusNode) {
          statusNode.textContent =
            form.dataset.successMessage ||
            'Thanks — your request has been captured. Check your inbox shortly.';
        }
        if (form.dataset.resetOnSuccess !== 'false') {
          form.reset();
        }
      }

      if (resolvedRedirect) {
        setTimeout(() => {
          window.location.assign(resolvedRedirect);
        }, 250);
      }
    } catch (error) {
      showError(form, error.message || 'Something went wrong. Please try again.');
    } finally {
      if (submitBtn) {
        submitBtn.disabled = false;
        if (originalBtnText) {
          submitBtn.textContent = originalBtnText;
        }
      }
    }
  }

  function initLeadForms() {
    const params = new URLSearchParams(window.location.search);
    const unlockedByRedirect = params.get('bonus_unlocked') === '1' || params.get('submitted') === '1';

    document.querySelectorAll('form[data-mercurie-form]').forEach((form) => {
      if (unlockedByRedirect && form.dataset.successMode === 'drawer') {
        unlockBonusDrawer(form);
      }

      form.addEventListener('submit', (event) => {
        event.preventDefault();
        handleLeadFormSubmit(form);
      });
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initLeadForms);
  } else {
    initLeadForms();
  }
})();
