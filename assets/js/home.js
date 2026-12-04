const faqItems = document.querySelectorAll('.faq-item');
faqItems.forEach((item) => {
  item.addEventListener('toggle', () => {
    if (item.open) {
      faqItems.forEach((other) => {
        if (other !== item) {
          other.removeAttribute('open');
        }
      });
    }
  });
});

const pathwayButtons = document.querySelectorAll('.hm-tab-btn[data-pathway]');
const pathwayCards = document.querySelectorAll('.hm-pathway-card[data-pathway-card]');

const activatePathway = (pathwayKey) => {
  pathwayButtons.forEach((btn) => {
    const active = btn.dataset.pathway === pathwayKey;
    btn.classList.toggle('is-active', active);
    btn.setAttribute('aria-selected', active ? 'true' : 'false');
  });

  pathwayCards.forEach((card) => {
    card.classList.toggle('is-highlighted', card.dataset.pathwayCard === pathwayKey);
  });
};

pathwayButtons.forEach((btn) => {
  btn.addEventListener('click', () => {
    if (btn.dataset.pathway) {
      activatePathway(btn.dataset.pathway);
    }
  });
});

const serviceSelectButtons = document.querySelectorAll('.hm-pathway-cta[data-select-service]');
const contactSection = document.getElementById('contact');
const leadForm = document.getElementById('lead-form');

serviceSelectButtons.forEach((button) => {
  button.addEventListener('click', () => {
    const targetService = button.dataset.selectService || '';
    if (leadForm && targetService) {
      leadForm.querySelectorAll('input[name="service"]').forEach((checkbox) => {
        if (checkbox.value === targetService) {
          checkbox.checked = true;
        }
      });
    }
    if (contactSection) {
      contactSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
      const nameInput = leadForm?.querySelector('input[name="name"]');
      if (nameInput) {
        setTimeout(() => nameInput.focus({ preventScroll: true }), 350);
      }
    }
  });
});
