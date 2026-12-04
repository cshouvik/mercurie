const workflowTabs = document.querySelectorAll('.workflow-tab');
const workflowPanels = document.querySelectorAll('.tab-panel');
workflowTabs.forEach((tab) => {
  tab.addEventListener('click', () => {
    workflowTabs.forEach((item) => {
      item.classList.remove('active', 'border-indigo-200', 'bg-indigo-600', 'text-white');
      item.classList.add('border-slate-200', 'bg-white', 'text-slate-700');
    });

    workflowPanels.forEach((panel) => panel.classList.remove('active'));

    tab.classList.add('active', 'border-indigo-200', 'bg-indigo-600', 'text-white');
    tab.classList.remove('border-slate-200', 'bg-white', 'text-slate-700');

    const currentPanel = document.getElementById(tab.dataset.tab);
    if (currentPanel) currentPanel.classList.add('active');
  });
});

const videoCountSlider = document.getElementById('video-count');
const quoteSlider = document.getElementById('quote-value');
const videoCountLabel = document.getElementById('video-count-label');
const quoteValueLabel = document.getElementById('quote-value-label');
const freelanceTotal = document.getElementById('freelance-total');
const savingsTotal = document.getElementById('savings-total');

const calculateSavings = () => {
  if (!videoCountSlider || !quoteSlider || !videoCountLabel || !quoteValueLabel || !freelanceTotal || !savingsTotal) {
    return;
  }

  const videos = Number(videoCountSlider.value);
  const quote = Number(quoteSlider.value);
  const freelance = videos * quote;
  const savings = freelance - 37;

  videoCountLabel.textContent = videos;
  quoteValueLabel.textContent = `$${quote}`;
  freelanceTotal.textContent = `$${freelance.toLocaleString()}`;
  savingsTotal.textContent = `$${savings.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
};

if (videoCountSlider && quoteSlider) {
  videoCountSlider.addEventListener('input', calculateSavings);
  quoteSlider.addEventListener('input', calculateSavings);
  calculateSavings();
}

const mobileMenuButton = document.getElementById('mobile-menu-button');
const mobileMenu = document.getElementById('mobile-menu');
if (mobileMenuButton && mobileMenu) {
  mobileMenuButton.addEventListener('click', () => {
    mobileMenu.classList.toggle('hidden');
  });
  mobileMenu.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => {
      mobileMenu.classList.add('hidden');
    });
  });
}

const faqQuestions = document.querySelectorAll('.faq-question');
faqQuestions.forEach((button) => {
  button.addEventListener('click', () => {
    const answer = button.nextElementSibling;
    const icon = button.querySelector('.material-symbols');
    if (!answer) return;
    const isOpen = !answer.classList.contains('hidden');

    document.querySelectorAll('.faq-answer').forEach((item) => {
      item.classList.add('hidden');
    });

    document.querySelectorAll('.faq-question .material-symbols').forEach((item) => {
      item.textContent = 'expand_more';
    });

    if (!isOpen) {
      answer.classList.remove('hidden');
      if (icon) icon.textContent = 'expand_less';
    }
  });
});

document.querySelectorAll('.copy-prompt').forEach((button) => {
  button.addEventListener('click', async () => {
    const value = button.dataset.copy || '';
    try {
      await navigator.clipboard.writeText(value);
      const originalText = button.textContent;
      button.textContent = 'Copied';
      setTimeout(() => { button.textContent = originalText; }, 1200);
    } catch (error) {
      button.textContent = 'Copy failed';
      setTimeout(() => { button.textContent = 'Copy Prompt'; }, 1200);
    }
  });
});
