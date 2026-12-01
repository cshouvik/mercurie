const tabs = document.querySelectorAll('.tab');
const panels = document.querySelectorAll('.tab-panel');

for (const tab of tabs) {
  tab.addEventListener('click', () => {
    const target = tab.dataset.tab;

    tabs.forEach((item) => {
      item.classList.toggle('active', item === tab);
      item.setAttribute('aria-selected', String(item === tab));
    });

    panels.forEach((panel) => {
      const isActive = panel.id === `panel-${target}`;
      panel.classList.toggle('active', isActive);
    });
  });
}

const customersRange = document.getElementById('customers');
const aovRange = document.getElementById('aov');
const conversionRange = document.getElementById('conversion');

const customersValue = document.getElementById('customers-value');
const aovValue = document.getElementById('aov-value');
const conversionValue = document.getElementById('conversion-value');
const newCustomersValue = document.getElementById('new-customers');
const monthlyRevenueValue = document.getElementById('monthly-revenue');
const savedAdsValue = document.getElementById('saved-ads');

const formatCurrency = (value) =>
  new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: 'USD',
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  }).format(value);

function updateRangeFill(range) {
  const min = Number(range.min) || 0;
  const max = Number(range.max) || 100;
  const value = Number(range.value);
  const percent = ((value - min) / (max - min)) * 100;
  range.style.setProperty('--progress', `${percent}%`);
}

function renderCalculator() {
  if (!customersRange || !aovRange || !conversionRange) return;

  const customers = Number(customersRange.value);
  const aov = Number(aovRange.value);
  const conversion = Number(conversionRange.value) / 100;

  const referredCustomers = Math.round(customers * conversion);
  const revenue = referredCustomers * aov * 0.75;
  const savedAds = referredCustomers * 66.69;

  customersValue.textContent = customers.toString();
  aovValue.textContent = formatCurrency(aov);
  conversionValue.textContent = `${(conversion * 100).toFixed(0)}%`;
  newCustomersValue.textContent = referredCustomers.toString();
  monthlyRevenueValue.textContent = `+$${revenue.toFixed(2)}`;
  savedAdsValue.textContent = formatCurrency(savedAds);
}

[customersRange, aovRange, conversionRange].forEach((range) => {
  if (!range) return;

  updateRangeFill(range);
  range.addEventListener('input', () => {
    updateRangeFill(range);
    renderCalculator();
  });
});

renderCalculator();
