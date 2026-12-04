<?php
declare(strict_types=1);

$site = site_config();
$partner = site_find_partner('refnow') ?? [];
$offerUrl = (string) ($partner['default_offer_url'] ?? site_url('/go.php?page=refnow&product=referralnow-mega-bundle'));

$pageMeta = [
    'title' => 'ReferralNow | Automated Word-of-Mouth Referral Engine — Mercurie',
    'description' => 'Turn customers into a measurable referral channel across storefronts, funnels, and local counters with ReferralNow.',
    'canonical' => $site['url'] . '/?page=refnow',
    'og_title' => 'ReferralNow | Automated Word-of-Mouth Referral Engine',
    'og_description' => 'Turn customers into a measurable referral channel across storefronts, funnels, and local counters with ReferralNow.',
    'include_twitter' => true,
    'fonts_url' => 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap',
    'icon_fonts' => [
        'https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200',
    ],
    'stylesheets' => ['assets/css/refnow.css'],
];

require SITE_ROOT . '/includes/head.php';
?>
    <header class="site-header">
      <div class="container header-inner">
        <a href="<?= e(site_url('/')) ?>" class="brand-wrap" style="text-decoration:none;color:inherit;">
          <div class="brand-mark">M</div>
          <div class="brand-text">Mercurie</div>
        </a>

        <nav class="main-nav" aria-label="Main navigation">
          <a href="#roi-calculator">ROI Calculator</a>
          <a href="#comparison">Comparison</a>
          <a href="#automation">Automation</a>
          <a href="#pricing">Pricing</a>
          <a href="#bonus">Free Bonus</a>
          <a href="#faq">FAQ</a>
        </nav>

        <div class="header-actions">
          <a href="#pricing" class="btn btn-primary">Activate Offer</a>
        </div>
      </div>
    </header>

    <main>
      <section class="hero">
        <div class="container hero-grid">
          <div class="hero-copy">
            <div class="eyebrow badge-soft">
              <span class="material-symbols-outlined">query_stats</span>
              2026 CAC &amp; Word-of-Mouth Audit Benchmark
            </div>

            <h1>
              Stop Paying $42+ Per Click.<br />
              Pay Only for Real Revenue.
            </h1>

            <p class="lead">
              Replace ad-heavy acquisition with a referral engine built for operators,
              growth teams, and brand-led businesses that want trust, speed, and a
              clear margin story.
            </p>

            <div class="hero-checklist">
              <div class="check-item">
                <span class="check-badge material-symbols-outlined">check</span>
                <span><strong>Works everywhere:</strong> Shopify, custom funnels, or in-store counters</span>
              </div>
              <div class="check-item">
                <span class="check-badge material-symbols-outlined">check</span>
                <span><strong>Zero commission tax:</strong> No percentage take-rate on your sales</span>
              </div>
              <div class="check-item">
                <span class="check-badge material-symbols-outlined">check</span>
                <span><strong>Built for trust:</strong> Transparent rewards and real-time fraud controls</span>
              </div>
            </div>

            <div class="cta-row">
              <a href="#cta" class="btn btn-primary large">Try ReferralNow + Unlock Free Bonus Kit</a>
              <div class="trust-inline">
                <span class="material-symbols-outlined verified">verified</span>
                <span>Includes $441 turnkey collateral vault</span>
              </div>
            </div>
          </div>

          <div class="hero-visual">
            <div class="metric-card">
              <div class="window-bar">
                <div class="dots">
                  <span class="dot red"></span>
                  <span class="dot yellow"></span>
                  <span class="dot green"></span>
                </div>
                <span class="panel-label">Ledger Benchmark: CAC Disparity</span>
                <span class="tag">Q1 2026 Audit</span>
              </div>

              <div class="panel-body">
                <div class="expense-row expense-row-negative">
                  <div class="row-top">
                    <div class="row-title">
                      <span class="material-symbols-outlined">trending_down</span>
                      Cold Paid Ads (Meta &amp; Google)
                    </div>
                    <span class="chip chip-rose">Volatile</span>
                  </div>
                  <div class="row-value">
                    <span class="amount amount-rose">$42.80</span>
                    <small>Avg. CAC before the sale closes</small>
                  </div>
                  <p>Usually burns budget long before demand quality is proven.</p>
                </div>

                <div class="expense-row expense-row-positive">
                  <div class="row-top">
                    <div class="row-title">
                      <span class="material-symbols-outlined">verified</span>
                      ReferralNow Tracked Engine
                    </div>
                    <span class="chip chip-green">Performance-Tracked</span>
                  </div>
                  <div class="row-value">
                    <span class="amount amount-green">$15 – $19</span>
                    <small>Illustrative reward cost after confirmed purchase</small>
                  </div>
                  <p>Measured against verified orders rather than unverified clicks.</p>
                </div>

                <div class="security-strip">
                  <div>
                    <span class="material-symbols-outlined">verified_user</span>
                    Fraud Score: <strong>08 / 100</strong> (Safe)
                  </div>
                  <div class="trust-mark">
                    <span class="material-symbols-outlined">check_circle</span>
                    Zero Platform Cut
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="brand-strip">
        <div class="container brand-strip-inner">
          <div class="brand-strip-copy">
            <span class="mini-label">Independent ad &amp; trust benchmarks</span>
            <h2>Trusted by high-performing local businesses</h2>
          </div>

          <div class="brand-metrics">
            <div class="mini-stat">
              <strong>83%</strong>
              <span>Consumers trust peer referrals over traditional ads.</span>
            </div>
            <div class="mini-stat">
              <strong>$66.69</strong>
              <span>Average search ad spend before a single raw lead is won.</span>
            </div>
            <div class="mini-stat">
              <strong>$4.10</strong>
              <span>Average confirmed customer acquisition cost using ReferralNow.</span>
            </div>
          </div>
        </div>
      </section>

      <section id="comparison" class="comparison-section">
        <div class="container">
          <div class="section-header narrow">
            <span class="section-kicker">Tailored architecture</span>
            <h2>Select your business model</h2>
            <p>
              Built for in-person referral loops, online storefronts, and agency white-label operations.
            </p>
          </div>

          <div class="tab-bar" role="tablist" aria-label="Business model selector">
            <button class="tab active" data-tab="local" role="tab" aria-selected="true">
              <span class="material-symbols-outlined">storefront</span>
              Local / Counter
            </button>
            <button class="tab" data-tab="online" role="tab" aria-selected="false">
              <span class="material-symbols-outlined">shopping_cart</span>
              Online / Funnels
            </button>
            <button class="tab" data-tab="agency" role="tab" aria-selected="false">
              <span class="material-symbols-outlined">corporate_fare</span>
              Agency White-Label
            </button>
          </div>

          <div class="tab-panels">
            <div class="tab-panel active" id="panel-local">
              <div class="workflow-grid">
                <article class="workflow-card">
                  <div class="meta-row">
                    <span class="step-badge">STEP 01</span>
                    <span class="workflow-icon material-symbols-outlined">qr_code_2</span>
                  </div>
                  <h3>Deploy 1-click QR posters</h3>
                  <p>Turn every visit into a shareable, trackable referral moment without hiring extra staff.</p>
                  <div class="mini-note"><span class="material-symbols-outlined">check_circle</span>Zero designer or coding needed</div>
                </article>

                <article class="workflow-card">
                  <div class="meta-row">
                    <span class="step-badge">STEP 02</span>
                    <span class="workflow-icon material-symbols-outlined">contactless</span>
                  </div>
                  <h3>Frictionless scan &amp; share</h3>
                  <p>Customers tap once, reach a simple mobile page, and redeem in seconds.</p>
                  <div class="mini-note"><span class="material-symbols-outlined">check_circle</span>Instant universal web pass</div>
                </article>

                <article class="workflow-card">
                  <div class="meta-row">
                    <span class="step-badge">STEP 03</span>
                    <span class="workflow-icon material-symbols-outlined">pin</span>
                  </div>
                  <h3>3-tap 4-digit staff PIN</h3>
                  <p>Verify the purchase and send the referral reward instantly with full audit trail.</p>
                  <div class="mini-note"><span class="material-symbols-outlined">check_circle</span>Full audit trail per staff member</div>
                </article>
              </div>

              <div class="highlight-banner">
                <div class="banner-icon material-symbols-outlined">store</div>
                <div>
                  <strong>Counter benchmark metric</strong>
                  <p>Physical venues experience 42% higher redemption completion because customers are not forced to install an app.</p>
                </div>
                <span class="banner-tag">Zero hardware upgrades</span>
              </div>
            </div>

            <div class="tab-panel" id="panel-online">
              <div class="workflow-grid">
                <article class="workflow-card">
                  <div class="meta-row">
                    <span class="step-badge">STEP 01</span>
                    <span class="workflow-icon material-symbols-outlined">code</span>
                  </div>
                  <h3>Embed 1 universal script</h3>
                  <p>Drop one script into your storefront and activate referral logic across every channel.</p>
                  <div class="mini-note"><span class="material-symbols-outlined">check_circle</span>Sub-5ms async script load</div>
                </article>

                <article class="workflow-card">
                  <div class="meta-row">
                    <span class="step-badge">STEP 02</span>
                    <span class="workflow-icon material-symbols-outlined">smart_toy</span>
                  </div>
                  <h3>Autonomous nudge engine</h3>
                  <p>Deliver perfectly timed prompts after a completed sale, review, or visit.</p>
                  <div class="mini-note"><span class="material-symbols-outlined">check_circle</span>Native Twilio &amp; Klaviyo sync</div>
                </article>

                <article class="workflow-card">
                  <div class="meta-row">
                    <span class="step-badge">STEP 03</span>
                    <span class="workflow-icon material-symbols-outlined">savings</span>
                  </div>
                  <h3>Retain 100% of margins</h3>
                  <p>Keep the sale and reward logic in your own stack with zero commission drag.</p>
                  <div class="mini-note"><span class="material-symbols-outlined">check_circle</span>0% commission take-rate</div>
                </article>
              </div>

              <div class="highlight-banner">
                <div class="banner-icon material-symbols-outlined">shopping_bag</div>
                <div>
                  <strong>E-commerce margin protection</strong>
                  <p>On $50,000 in monthly referred GMV, zero-commission logic saves up to $1,750/month versus percentage-based tools.</p>
                </div>
                <span class="banner-tag">Zero revenue tax</span>
              </div>
            </div>

            <div class="tab-panel" id="panel-agency">
              <div class="workflow-grid">
                <article class="workflow-card">
                  <div class="meta-row">
                    <span class="step-badge">STEP 01</span>
                    <span class="workflow-icon material-symbols-outlined">layers</span>
                  </div>
                  <h3>Brand the referral engine</h3>
                  <p>White-label the flow, copy, dashboards, and portal for each client account.</p>
                  <div class="mini-note"><span class="material-symbols-outlined">check_circle</span>Built for agencies and resellers</div>
                </article>

                <article class="workflow-card">
                  <div class="meta-row">
                    <span class="step-badge">STEP 02</span>
                    <span class="workflow-icon material-symbols-outlined">handshake</span>
                  </div>
                  <h3>Launch under client brand</h3>
                  <p>Run all acquisition loops with clean client-facing reports and tailored offers.</p>
                  <div class="mini-note"><span class="material-symbols-outlined">check_circle</span>Custom vertical packs and automated messaging</div>
                </article>

                <article class="workflow-card">
                  <div class="meta-row">
                    <span class="step-badge">STEP 03</span>
                    <span class="workflow-icon material-symbols-outlined">bar_chart</span>
                  </div>
                  <h3>Package recurring revenue</h3>
                  <p>Deliver monthly ROI reports and package the service as a recurring retainer.</p>
                  <div class="mini-note"><span class="material-symbols-outlined">check_circle</span>Client retention becomes operationally simple</div>
                </article>
              </div>

              <div class="highlight-banner">
                <div class="banner-icon material-symbols-outlined">group</div>
                <div>
                  <strong>Agency profit engine</strong>
                  <p>Automate client onboarding, fraud logic, and redeems while preserving your margin and brand authority.</p>
                </div>
                <span class="banner-tag">White-label ready</span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section id="automation" class="automation-section">
        <div class="container">
          <div class="section-header narrow">
            <span class="section-kicker">Workflow engine</span>
            <h2>What executives automate with this stack</h2>
          </div>

          <div class="feature-grid">
            <article class="feature-card">
              <div class="feature-icon material-symbols-outlined">person_search</div>
              <div class="feature-copy">
                <h3>Recruiter Agent</h3>
                <p>Detects advocates from your customer list, reviews, and channel signals.</p>
              </div>
            </article>

            <article class="feature-card">
              <div class="feature-icon material-symbols-outlined">schedule_send</div>
              <div class="feature-copy">
                <h3>Nudge Agent</h3>
                <p>Triggers share prompts based on timing, product value, and customer intent.</p>
              </div>
            </article>

            <article class="feature-card">
              <div class="feature-icon material-symbols-outlined">point_of_sale</div>
              <div class="feature-copy">
                <h3>Verifier Agent</h3>
                <p>Validates real orders online or at a physical till before issuing payouts.</p>
              </div>
            </article>

            <article class="feature-card">
              <div class="feature-icon material-symbols-outlined">policy</div>
              <div class="feature-copy">
                <h3>Fraud Agent</h3>
                <p>Scans patterns, blocks self-referrals, and holds suspicious payouts safely.</p>
              </div>
            </article>

            <article class="feature-card">
              <div class="feature-icon material-symbols-outlined">account_balance_wallet</div>
              <div class="feature-copy">
                <h3>Payout Agent</h3>
                <p>Disburses store credit, digital gifts, or direct cash after approval.</p>
              </div>
            </article>

            <article class="feature-card">
              <div class="feature-icon material-symbols-outlined">analytics</div>
              <div class="feature-copy">
                <h3>Report Agent</h3>
                <p>Generates branded summaries and proves exact ROI every month.</p>
              </div>
            </article>
          </div>
        </div>
      </section>

      <section class="calculator-section" id="roi-calculator">
        <div class="container">
          <div class="section-header narrow">
            <span class="section-kicker">Dynamic revenue model</span>
            <h2>What is your word-of-mouth actually worth?</h2>
            <p>Adjust the sliders below to forecast your additional referred revenue and protected ad spend.</p>
          </div>

          <div class="calculator-grid">
            <div class="calculator-panel">
              <div class="panel-title-row">
                <h3>Simulation parameters</h3>
                <span>Adjust live inputs</span>
              </div>

              <div class="range-group">
                <div class="range-head">
                  <label for="customers">Current monthly customers</label>
                  <strong id="customers-value">300</strong>
                </div>
                <input id="customers" type="range" min="50" max="2000" step="25" value="300" />
                <div class="range-scale"><span>50</span><span>2,000</span></div>
              </div>

              <div class="range-group">
                <div class="range-head">
                  <label for="aov">Average sale / order value</label>
                  <strong id="aov-value">$60</strong>
                </div>
                <input id="aov" type="range" min="20" max="500" step="5" value="60" />
                <div class="range-scale"><span>$20</span><span>$500</span></div>
              </div>

              <div class="range-group">
                <div class="range-head">
                  <label for="conversion">Advocate viral conversion rate</label>
                  <strong id="conversion-value">5%</strong>
                </div>
                <input id="conversion" type="range" min="1" max="20" step="1" value="5" />
                <div class="range-scale"><span>1%</span><span>20%</span></div>
              </div>

              <div class="info-box">
                <span class="material-symbols-outlined">info</span>
                <p>Illustrative projection only—actual referral rates and ad savings vary by business. Rewards are held through refund windows before payout.</p>
              </div>
            </div>

            <aside class="result-panel" aria-live="polite">
              <div class="result-header">
                <span class="result-kicker">Monthly revenue projection</span>
                <span class="status-pill">Live forecast</span>
              </div>

              <div class="result-stack">
                <div class="result-line">
                  <span>New referred customers monthly</span>
                  <div class="value-row">
                    <strong id="new-customers">15</strong>
                    <small>confirmed buyers</small>
                  </div>
                </div>

                <div class="result-line">
                  <span>Additional monthly referred revenue</span>
                  <div class="value-row green-row">
                    <strong id="monthly-revenue">+$900.00</strong>
                    <small>/ month</small>
                  </div>
                </div>

                <div class="result-box">
                  <span>Equivalent Google Ads spend preserved</span>
                  <div class="value-row blue-row">
                    <strong id="saved-ads">$1,000.35</strong>
                    <small>at $66.69 / lead</small>
                  </div>
                </div>
              </div>

              <form
                class="form-inline"
                id="cta-form"
                method="post"
                action="<?= e(site_url('/admin/submit.php')) ?>"
                data-mercurie-form
                data-status-selector="#cta-form + .signup-status"
              >
                <input type="text" name="website_hp" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px;opacity:0;height:0;width:0;pointer-events:none;" />
                <input type="hidden" name="name" value="Refnow CTA Prospect" />
                <input type="hidden" name="category" value="referral_lead" />
                <input type="hidden" name="request_type" value="pdf_request" />
                <input type="hidden" name="source" value="refnow_cta" />
                <input type="hidden" name="message" value="Requested PDF from the CTA form" />
                <input type="email" name="email" placeholder="name@business.com" aria-label="Email address" required />
                <button type="submit">Send PDF</button>
              </form>
              <div class="signup-status" role="status"></div>
            </aside>
          </div>
        </div>
      </section>

      <section class="matrix-section">
        <div class="container">
          <div class="section-header narrow">
            <span class="section-kicker">Comparative intelligence</span>
            <h2>Why teams are replacing legacy referral software</h2>
            <p>Modern teams want measurable revenue, protection against abuse, and operational clarity—not fragile link tracking or spreadsheet workarounds.</p>
          </div>

          <div class="matrix-wrapper">
            <table class="comparison-table">
              <thead>
                <tr>
                  <th>Evaluation vector</th>
                  <th class="highlight-column">ReferralNow AI engine</th>
                  <th>Traditional SaaS</th>
                  <th>Manual promo code setup</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Launch time</td>
                  <td class="highlight-column">15-minute setup</td>
                  <td>2–4 week dev cycle</td>
                  <td>Ongoing admin burden</td>
                </tr>
                <tr>
                  <td>Fraud protection</td>
                  <td class="highlight-column">Real-time scoring + hold logic</td>
                  <td>Limited rule-based checks</td>
                  <td>Manual review and leak risk</td>
                </tr>
                <tr>
                  <td>Reward timing</td>
                  <td class="highlight-column">After revenue confirmation</td>
                  <td>Often before sales proof</td>
                  <td>Inconsistent and slow</td>
                </tr>
                <tr>
                  <td>Channel support</td>
                  <td class="highlight-column">Web, QR, and counter flows</td>
                  <td>Mostly online-first</td>
                  <td>Fragmented across tools</td>
                </tr>
                <tr>
                  <td>Agency resale model</td>
                  <td class="highlight-column">White-label ready</td>
                  <td>Limited client packaging</td>
                  <td>Hard to standardize</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </section>

      <section class="competitor-section">
        <div class="container">
          <div class="section-header narrow center">
            <span class="section-kicker">Competitive advantage</span>
            <h2>Built for operators who need faster launches and cleaner control</h2>
            <p>Compare the referral experience across the tools used by high-growth teams.</p>
          </div>

          <div class="comparison-table-wrap">
            <table class="competitor-table">
              <thead>
                <tr>
                  <th>Feature specification</th>
                  <th>
                    <div class="brand-column">
                      <span>ReferralNow</span>
                      <span class="recommend-badge">Recommended</span>
                    </div>
                  </th>
                  <th>ReferralCandy</th>
                  <th>Yotpo</th>
                  <th>Manual tracking</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Physical counter &amp; in-store validation</td>
                  <td><span class="status yes">✓ Yes (3-Tap 4-Digit Staff PIN)</span></td>
                  <td><span class="status no">✕ No (E-com only)</span></td>
                  <td><span class="status no">✕ Paper tallies (High error rate)</span></td>
                  <td><span class="status no">✕ Paper tallies (High error rate)</span></td>
                </tr>
                <tr>
                  <td>Works on Shopify, WooCommerce &amp; funnels</td>
                  <td><span class="status yes">✓ Yes (Universal JavaScript Tag)</span></td>
                  <td><span class="status yes">✓ Yes (E-Com specific)</span></td>
                  <td><span class="status no">✕ Manual entry only</span></td>
                  <td><span class="status no">✕ Manual entry only</span></td>
                </tr>
                <tr>
                  <td>Revenue cut taken from your sales</td>
                  <td><span class="status yes">✓ 0% (Flat Monthly Fee)</span></td>
                  <td><span class="status no">✕ Up to 2.5% - 5.8% per sale</span></td>
                  <td><span class="status no">✕ 0% (High hidden staff labor)</span></td>
                  <td><span class="status no">✕ 0% (High hidden staff labor)</span></td>
                </tr>
                <tr>
                  <td>Done-for-you industry templates</td>
                  <td><span class="status yes">✓ 37 Trade Packs + AI Recruiter</span></td>
                  <td><span class="status no">✕ Generic E-Com widget only</span></td>
                  <td><span class="status no">✕ Build from scratch</span></td>
                  <td><span class="status no">✕ Build from scratch</span></td>
                </tr>
                <tr>
                  <td>Fraud defense &amp; self-referral blocker</td>
                  <td><span class="status yes">✓ 0-100 Score + Hardware Fingerprint</span></td>
                  <td><span class="status no">✕ Basic IP / Cookie match</span></td>
                  <td><span class="status no">✕ Zero fraud protection</span></td>
                  <td><span class="status no">✕ Zero fraud protection</span></td>
                </tr>
                <tr>
                  <td>White-label agency client console</td>
                  <td><span class="status yes">✓ Built-in Agency Console</span></td>
                  <td><span class="status no">✕ Enterprise add-on only ($$$)</span></td>
                  <td><span class="status no">✕ Impossible to scale</span></td>
                  <td><span class="status no">✕ Impossible to scale</span></td>
                </tr>
                <tr>
                  <td>Pricing predictability</td>
                  <td><span class="status yes">✓ Flat Rate Tiers (0% Take)</span></td>
                  <td><span class="status no">✕ $59 - $299/mo + % cut</span></td>
                  <td><span class="status no">✕ $0 + 10-15 hrs/wk labor</span></td>
                  <td><span class="status no">✕ $0 + 10-15 hrs/wk labor</span></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </section>

      <section class="industry-section">
        <div class="container">
          <div class="section-header narrow">
            <span class="section-kicker">37 ready-made trade packs</span>
            <h2>Launch in 60 seconds with your vertical already mapped</h2>
            <p>Every pack includes rewards, scripts, legal wording, and trigger logic built around the most common customer behavior in that niche.</p>
          </div>

          <div class="industry-grid">
            <article class="industry-card"><div class="industry-icon">💇</div><h3>Salons &amp; Spas</h3><p>Friend discounts and service credit for returning guests.</p></article>
            <article class="industry-card"><div class="industry-icon">🦷</div><h3>Dentists &amp; Clinics</h3><p>Hygiene referral perks confirmed at the front desk.</p></article>
            <article class="industry-card"><div class="industry-icon">🏋️</div><h3>Gyms &amp; CrossFit</h3><p>Bring-a-friend passes and local community conversion loops.</p></article>
            <article class="industry-card"><div class="industry-icon">🍽️</div><h3>Restaurants &amp; Cafés</h3><p>Table-turn incentives and guest reward campaigns.</p></article>
            <article class="industry-card"><div class="industry-icon">🔧</div><h3>HVAC &amp; Contractors</h3><p>High-ticket referral bonuses and service-track verification.</p></article>
            <article class="industry-card"><div class="industry-icon">📚</div><h3>Tutors &amp; Academies</h3><p>Enrollment rewards and parent-to-parent trust loops.</p></article>
            <article class="industry-card"><div class="industry-icon">🏡</div><h3>Real Estate</h3><p>Agent and household referrals with clean payout approvals.</p></article>
            <article class="industry-card"><div class="industry-icon">📦</div><h3>More verticals</h3><p>Photography, cleaning, med spas, automotive, and more.</p></article>
          </div>
        </div>
      </section>

      <section class="pricing-section" id="pricing">
        <div class="container">
          <div class="section-header narrow center">
            <span class="section-kicker">Simple pricing</span>
            <h2>Choose the launch model that fits your growth stage</h2>
            <p>Start lean, scale with automation, or white-label the full engine for clients.</p>
          </div>

          <div class="pricing-grid pricing-grid-compact">
            <article class="pricing-card bundle-card featured">
              <span class="plan-tag">Bundle</span>
              <h3>ReferralNow Mega Bundle</h3>
              <div class="bundle-user-line">Godswill Okoyomon <span class="verified-pip">Verified</span></div>
              <p class="bundle-desc">High-volume referral engine with premium offers, advanced tracking, and full automation support.</p>
              <div class="price"><strong>$97.00</strong></div>
              <a href="<?= e(site_url('/go.php?page=refnow&product=referralnow-mega-bundle')) ?>" class="btn btn-primary product-button" rel="noopener noreferrer">ReferralNow Mega Bundle</a>
            </article>

            <article class="pricing-card bundle-card">
              <span class="plan-tag">Premium</span>
              <h3>ReferralNow Premium</h3>
              <div class="bundle-user-line">Godswill Okoyomon <span class="verified-pip">Verified</span></div>
              <p class="bundle-desc">Lean referral setup tailored for a faster launch, cleaner payout logic, and predictable growth loops.</p>
              <div class="price"><strong>$49.00</strong></div>
              <a href="<?= e(site_url('/go.php?page=refnow&product=referralnow-premium')) ?>" class="btn btn-primary product-button" rel="noopener noreferrer">ReferralNow Premium</a>
            </article>

            <article class="pricing-card bundle-card">
              <span class="plan-tag">Split Pay</span>
              <h3>ReferralNow Bundle (Split Pay)</h3>
              <div class="bundle-user-line">Godswill Okoyomon <span class="verified-pip">Verified</span></div>
              <p class="bundle-desc">Flexible split-payment bundle for teams that want a premium referral setup with lower upfront friction.</p>
              <div class="price"><strong>$199.00</strong></div>
              <a href="<?= e(site_url('/go.php?page=refnow&product=referralnow-bundle-split-pay')) ?>" class="btn btn-primary product-button" rel="noopener noreferrer">ReferralNow Bundle (Split Pay)</a>
            </article>

            <article class="pricing-card bundle-card">
              <span class="plan-tag">Bundle</span>
              <h3>ReferralNow Bundle</h3>
              <div class="bundle-user-line">Godswill Okoyomon <span class="verified-pip">Verified</span></div>
              <p class="bundle-desc">A premium, higher-ticket referral package built for larger funnels, full campaign support, and scale-ready ops.</p>
              <div class="price"><strong>$375.49</strong></div>
              <a href="<?= e(site_url('/go.php?page=refnow&product=referralnow-bundle')) ?>" class="btn btn-primary product-button" rel="noopener noreferrer">ReferralNow Bundle</a>
            </article>
          </div>
        </div>
      </section>

      <section class="faq-section" id="faq">
        <div class="container faq-wrap">
          <div class="section-header narrow center">
            <span class="section-kicker">Frequently asked questions</span>
            <h2>Common questions from operators and teams</h2>
          </div>

          <div class="faq-list">
            <details open>
              <summary>Do customers need to install an app?</summary>
              <p>No. Everything works in mobile web browsers using SMS links, hosted offer pages, and easy QR flows.</p>
            </details>
            <details>
              <summary>How does it prevent fraud and coupon leakage?</summary>
              <p>Each claim is scored before payout. Suspicious behavior is rejected and rewards are held during refund windows.</p>
            </details>
            <details>
              <summary>What if I run a physical counter or local storefront?</summary>
              <p>It works well at the front desk or on a tablet, using a quick staff approval flow tied to real sales.</p>
            </details>
            <details>
              <summary>What if I need help getting started?</summary>
              <p>Use the bundled launch kit, ready-made vertical templates, and a guided setup flow for rapid launch.</p>
            </details>
          </div>
        </div>
      </section>

      <section class="bonus-vault-section" id="bonus">
        <div class="container">
          <div class="section-header narrow center">
            <span class="section-kicker">Bonus vault</span>
            <h2>Everything you need to launch faster</h2>
            <p>Get the offer pack, launch scripts, and proof assets built for high-converting referral loops.</p>
          </div>

          <div class="bonus-vault-layout">
            <div class="bonus-vault-copy">
              <div class="bonus-subscribe" aria-live="polite">
                <label for="bonus-email">Receive the full bonus kit by email</label>
                <form
                  class="bonus-form"
                  data-form="bonus"
                  method="post"
                  action="<?= e(site_url('/admin/submit.php')) ?>"
                  data-mercurie-form
                  data-success-mode="replace-offer"
                  data-offer-url="<?= e($offerUrl) ?>"
                  data-offer-label="Continue to ReferralNow Offer →"
                  data-local-email-key="mercurie-bonus-email"
                >
                  <input type="text" name="website_hp" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px;opacity:0;height:0;width:0;pointer-events:none;" />
                  <input type="hidden" name="name" value="Bonus Vault User" />
                  <input type="hidden" name="category" value="referral_lead" />
                  <input type="hidden" name="request_type" value="bonus_vault_signup" />
                  <input type="hidden" name="source" value="refnow_bonus_vault" />
                  <input type="hidden" name="message" value="Bonus vault signup" />
                  <input id="bonus-email" type="email" name="email" placeholder="you@example.com" required />
                  <button type="submit">Unlock vault</button>
                </form>
                <small>No spam. Includes the launch kits, scripts, and offer templates.</small>
                <div class="signup-status" role="status"></div>
              </div>
            </div>

            <div class="bonus-vault-grid">
              <article class="bonus-vault-card">
                <span class="vault-icon material-symbols-outlined">rocket_launch</span>
                <h3>Launch checklist</h3>
                <p>7-day activation plan with offer structure, tracking setup, and test sequence.</p>
              </article>

              <article class="bonus-vault-card">
                <span class="vault-icon material-symbols-outlined">qr_code_2</span>
                <h3>QR poster pack</h3>
                <p>Print-ready assets for local counters, gyms, clinics, cafes, and retail spaces.</p>
              </article>

              <article class="bonus-vault-card">
                <span class="vault-icon material-symbols-outlined">sms</span>
                <h3>SMS &amp; email scripts</h3>
                <p>Offer copy, share nudges, and customer reminder sequences that convert better.</p>
              </article>

              <article class="bonus-vault-card">
                <span class="vault-icon material-symbols-outlined">shield</span>
                <h3>Fraud control brief</h3>
                <p>Rules, approval checkpoints, and reward guardrails to protect your margins.</p>
              </article>
            </div>
          </div>
        </div>
      </section>

      <section class="cta-banner" id="cta">
        <div class="container banner-inner">
          <div class="cta-copy">
            <span class="banner-kicker">Built for performance teams</span>
            <h2>Deploy your referral engine today.</h2>
            <p>Turn your customer base into a reliable acquisition channel with built-in controls, fast launch templates, and real revenue tracking.</p>
          </div>
          <a href="#bonus" class="btn btn-primary large">View bonus vault</a>
        </div>
      </section>
    </main>

    <footer class="site-footer">
      <div class="container footer-grid">
        <div class="footer-brand-block">
          <div class="brand-wrap">
            <div class="brand-mark">M</div>
            <div class="brand-text">Mercurie</div>
          </div>
          <p>Performance marketing systems designed for better acquisition, stronger trust, and cleaner growth logic.</p>
        </div>

        <div>
          <h3>Company</h3>
          <ul>
            <li><a href="#comparison">Comparison</a></li>
            <li><a href="#automation">Automation</a></li>
            <li><a href="#faq">FAQ</a></li>
          </ul>
        </div>

        <div>
          <h3>Resources</h3>
          <ul>
            <li><a href="#roi-calculator">ROI Calculator</a></li>
            <li><a href="#bonus">Bonus Kit</a></li>
            <li><a href="#pricing">Launch Setup</a></li>
          </ul>
        </div>

        <div>
          <h3>Legal</h3>
          <ul>
            <li><a href="<?= e(site_page_url('privacy-policy')) ?>">Privacy Policy</a></li>
            <li><a href="<?= e(site_page_url('terms')) ?>">Terms</a></li>
            <li><a href="<?= e(site_page_url('privacy-policy', 'security')) ?>">Security</a></li>
            <li><a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a></li>
          </ul>
        </div>
      </div>
      <div class="container" style="margin-top:20px;padding-top:16px;border-top:1px solid rgba(148,163,184,0.2);font-size:0.82rem;color:#64748b;line-height:1.6;">
        <p style="margin:0;">
          Operated by <?= e($site['operator']) ?>, <?= e($site['location']) ?> · Contact: <a href="mailto:<?= e($site['email']) ?>" style="color:inherit;"><?= e($site['email']) ?></a>.
          Affiliate Disclosure: Mercurie may earn a commission when you purchase partner software through links on this page at no extra cost to you. Benchmarks and ROI estimates are illustrative and results vary.
        </p>
      </div>
    </footer>
<?php
$footerConfig = [
    'default' => false,
    'scripts' => ['assets/js/refnow.js'],
];
require SITE_ROOT . '/includes/footer.php';
