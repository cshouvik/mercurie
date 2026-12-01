<?php
declare(strict_types=1);

$site = site_config();
$pageMeta = [
    'title' => 'Mercurie | SaaS Growth & Engineering Agency',
    'description' => 'Mercurie by DRCS Ventures — End-to-end SaaS engineering, workflow automation, analytics-backed ad creatives, and high-converting websites.',
    'canonical' => $site['url'] . '/',
    'og_title' => 'Mercurie | SaaS Growth & Engineering Agency',
    'og_description' => 'End-to-end SaaS engineering, workflow automation, analytics-backed ad creatives, and high-converting websites.',
    'include_twitter' => true,
    'icon_fonts' => [
        'https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200',
    ],
    'stylesheets' => ['assets/css/styles.css'],
];

$headerConfig = [
    'brand_href' => '#top',
    'show_logo_mark' => true,
    'nav_links' => [
        ['href' => '#services', 'label' => 'Services'],
        ['href' => '#approach', 'label' => 'Why Us'],
        ['href' => '#process', 'label' => 'Process'],
        ['href' => '#faq', 'label' => 'FAQ'],
        ['href' => '/partners/', 'label' => 'Partners'],
    ],
    'cta' => ['href' => '#contact', 'label' => 'Book a Strategy Call'],
];

require SITE_ROOT . '/includes/head.php';
require SITE_ROOT . '/includes/header.php';
?>
    <main>
      <section id="top" class="hero">
        <div class="container hero-grid">
          <div class="hero-copy">
            <span class="eyebrow">End-to-End SaaS Engineering &amp; Growth Studio</span>

            <h1>We Build, Automate, and Scale High-Growth SaaS Products.</h1>

            <p class="lead">
              From custom Micro-SaaS development and workflow automation to analytics-backed ad creatives and conversion websites—one unified technical partner for your entire growth stack.
            </p>

            <div class="cta-row">
              <a href="#contact" class="btn btn-primary big-btn">Book Discovery Call</a>
              <a href="#services" class="btn btn-secondary big-btn">Explore Our Stack</a>
            </div>

            <ul class="hero-metrics" aria-label="Agency performance metrics">
              <li>
                <strong>12+</strong>
                <span>Product and growth systems launched</span>
              </li>
              <li>
                <strong>4W</strong>
                <span>Average launch cycle from strategy to KPI tracking</span>
              </li>
              <li>
                <strong>1</strong>
                <span>Technical partner for product, automation, and marketing</span>
              </li>
            </ul>
          </div>

          <div class="hero-visual" aria-label="Dashboard mockup">
            <div class="dashboard-shell">
              <div class="dashboard-header">
                <div class="window-dots">
                  <span class="dot red"></span>
                  <span class="dot yellow"></span>
                  <span class="dot green"></span>
                </div>
                <span class="window-label">Growth Ops Dashboard</span>
                <span class="window-pill">Live</span>
              </div>

              <div class="dashboard-body">
                <div class="pipeline-panel">
                  <div class="mini-title">Product &amp; Automation Pipeline</div>

                  <div class="graph-wrapper">
                    <span class="connector connector-one"></span>
                    <span class="connector connector-two"></span>
                    <span class="connector connector-three"></span>

                    <span class="node n1">MVP</span>
                    <span class="node n2">A/B</span>
                    <span class="node n3">CRM</span>
                    <span class="node n4">AI</span>
                    <span class="node n5">Launch</span>
                  </div>
                </div>

                <div class="analytics-panel">
                  <div class="mini-title alt">SaaS Ad ROAS &amp; Funnel Analytics</div>

                  <div class="chart-meta">
                    <div>
                      <span class="metric-label">ROAS</span>
                      <strong>4.8x</strong>
                    </div>
                    <div>
                      <span class="metric-label">CAC</span>
                      <strong>$320</strong>
                    </div>
                  </div>

                  <div class="chart-bars" aria-hidden="true">
                    <span style="--h: 16%"></span>
                    <span style="--h: 32%"></span>
                    <span style="--h: 28%"></span>
                    <span style="--h: 52%"></span>
                    <span style="--h: 68%"></span>
                    <span style="--h: 86%"></span>
                    <span style="--h: 64%"></span>
                  </div>

                  <svg class="trend-graph" viewBox="0 0 260 110" role="img" aria-label="Trend graph">
                    <path d="M10 85 C 60 70, 90 62, 120 56 S 190 44, 220 26 S 245 18, 255 10" />
                  </svg>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section id="services" class="services">
        <div class="container">
          <div class="section-header">
            <span class="section-kicker">Full-stack capabilities</span>
            <h2>Full-Stack Capabilities Built for SaaS</h2>
          </div>

          <div class="services-grid">
            <article class="service-card feature-card">
              <span class="material-symbols-outlined service-icon">rocket_launch</span>
              <h3>SaaS &amp; Micro-SaaS Development</h3>
              <p>MVP architecture, scalable web apps, multi-tenant platforms, and API integrations.</p>
              <div class="tag-list">
                <span>React</span>
                <span>Node</span>
                <span>Python</span>
                <span>Cloud</span>
              </div>
            </article>

            <article class="service-card feature-card">
              <span class="material-symbols-outlined service-icon">devices</span>
              <h3>High-Converting Website Development</h3>
              <p>Fast, SEO-ready corporate sites, interactive landing pages, and product-led onboarding flows.</p>
              <div class="tag-list">
                <span>Next.js</span>
                <span>Webflow</span>
                <span>UI/UX</span>
              </div>
            </article>

            <article class="service-card feature-card">
              <span class="material-symbols-outlined service-icon">analytics</span>
              <h3>Analytics-Based Digital Marketing</h3>
              <p>Full-funnel paid acquisition, attribution tracking, cohort analysis, and CAC/LTV optimization.</p>
              <div class="tag-list">
                <span>GA4</span>
                <span>Mixpanel</span>
                <span>Paid Search</span>
                <span>Paid Social</span>
              </div>
            </article>

            <article class="service-card feature-card">
              <span class="material-symbols-outlined service-icon">movie_edit</span>
              <h3>Still &amp; Video Ad Creative Production</h3>
              <p>High-retention motion graphics, product walkthrough ads, and scroll-stopping static banners engineered for B2B buyers.</p>
              <div class="tag-list">
                <span>Motion</span>
                <span>Ad Copy</span>
                <span>A/B Variants</span>
              </div>
            </article>

            <article class="service-card feature-card">
              <span class="material-symbols-outlined service-icon">bolt</span>
              <h3>Workflow &amp; RevOps Automation</h3>
              <p>Custom CRM pipelines, AI agent workflows, automated lead scoring, and onboarding sequences.</p>
              <div class="tag-list">
                <span>Make</span>
                <span>Zapier</span>
                <span>n8n</span>
                <span>HubSpot</span>
              </div>
            </article>

            <article class="service-card feature-card">
              <span class="material-symbols-outlined service-icon">insights</span>
              <h3>CRO &amp; Funnel Audits</h3>
              <p>Heatmap diagnostics, landing page split-testing, and trial-to-paid friction removal.</p>
              <div class="tag-list">
                <span>PostHog</span>
                <span>A/B Testing</span>
              </div>
            </article>

            <article class="service-card feature-card highlight-card">
              <span class="material-symbols-outlined service-icon">travel_explore</span>
              <h3>Product-Led Growth &amp; GTM Launch Support</h3>
              <p>Go-to-market technical readiness, interactive product demos, and launch asset kits.</p>
              <div class="tag-list">
                <span>GTM Strategy</span>
                <span>Interactive Demos</span>
              </div>
            </article>
          </div>
        </div>
      </section>

      <section id="approach" class="approach">
        <div class="container">
          <div class="section-header center">
            <span class="section-kicker">Unified operating model</span>
            <h2>The Unified Studio Advantage</h2>
          </div>

          <div class="comparison-grid">
            <div class="comparison-card comparison-left">
              <div class="comparison-heading">
                <span class="pill warning">Fragmented</span>
                <h3>Freelancers &amp; Agencies</h3>
              </div>

              <ul class="comparison-list">
                <li>Disconnected dev shops with no CAC or funnel context.</li>
                <li>Ad agencies that can’t touch code or tracking pixels.</li>
                <li>Slow handoffs and inflated retainers.</li>
                <li>Campaigns optimized for vanity metrics instead of ROI.</li>
              </ul>
            </div>

            <div class="comparison-card comparison-right">
              <div class="comparison-heading">
                <span class="pill success">Unified</span>
                <h3>Our Technical Growth Model</h3>
              </div>

              <ul class="comparison-list positive">
                <li>Developers, analysts, and creative operators aligned under one roof.</li>
                <li>Measurement, automation, and product work built into the roadmap.</li>
                <li>Fast iteration with weekly KPI reviews and shipping priorities.</li>
                <li>One partner accountable for product velocity and revenue impact.</li>
              </ul>
            </div>
          </div>
        </div>
      </section>

      <section id="process" class="process">
        <div class="container">
          <div class="section-header center">
            <span class="section-kicker">How we work</span>
            <h2>4-Step Execution Framework</h2>
          </div>

          <div class="timeline">
            <div class="timeline-step">
              <div class="step-number">01</div>
              <div class="step-card">
                <h3>Audit &amp; Architecture</h3>
                <p>Technical, funnel, and tracking diagnostics to uncover bottlenecks and build the right foundation.</p>
              </div>
            </div>

            <div class="timeline-step">
              <div class="step-number">02</div>
              <div class="step-card">
                <h3>Build &amp; Instrument</h3>
                <p>Developing your SaaS/site, automations, and analytics events that feed real performance signals.</p>
              </div>
            </div>

            <div class="timeline-step">
              <div class="step-number">03</div>
              <div class="step-card">
                <h3>Creative &amp; Campaign Launch</h3>
                <p>Deploying data-backed video and still creatives across the channels that fit your buying journey.</p>
              </div>
            </div>

            <div class="timeline-step">
              <div class="step-number">04</div>
              <div class="step-card">
                <h3>Iterate &amp; Scale</h3>
                <p>Weekly cohort reviews, creative refreshes, and feature shipping built to compound acquisition efficiency.</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section id="faq" class="faq">
        <div class="container faq-shell">
          <div class="section-header">
            <span class="section-kicker">Questions we hear often</span>
            <h2>Frequently Asked Questions</h2>
          </div>

          <div class="faq-list">
            <details class="faq-item" open>
              <summary>Can we hire you for just one service, such as ad creatives or a Micro-SaaS MVP?</summary>
              <p>Yes. We regularly support single-service engagements, but the strongest results happen when product, automation, and marketing are connected from the start.</p>
            </details>

            <details class="faq-item">
              <summary>How do you measure marketing success beyond clicks and impressions?</summary>
              <p>We track pipeline revenue, CAC, activation events, cohort retention, and conversion quality tied to your actual SaaS metrics—not vanity top-of-funnel KPIs.</p>
            </details>

            <details class="faq-item">
              <summary>What tech stack do you use for SaaS and website development?</summary>
              <p>We work across React, Next.js, Node.js, Python, cloud infrastructure, and modern automation tooling depending on your product requirements and growth stack.</p>
            </details>

            <details class="faq-item">
              <summary>How quickly can we launch our first campaign or prototype?</summary>
              <p>Most early-stage product or marketing builds can begin within 1–2 weeks, with a focused launch window depending on scope, data access, and creative direction.</p>
            </details>

            <details class="faq-item">
              <summary>Do we own 100% of the code, automations, and ad creative source files?</summary>
              <p>Yes. You retain full ownership of all delivered code, automation logic, campaign assets, and source files created for your business.</p>
            </details>
          </div>
        </div>
      </section>

      <section id="contact" class="contact-cta">
        <div class="container">
          <div class="contact-shell">
            <div class="contact-copy">
              <span class="section-kicker light">Ready to launch</span>
              <h2>Ready to Build or Scale Your SaaS?</h2>
              <p>Tell us whether you need product engineering, growth marketing, or both. We’ll send a tailored roadmap within 24 hours.</p>

              <div class="contact-points">
                <div>
                  <span class="material-symbols-outlined">schedule</span>
                  <span>Response within 24 hours</span>
                </div>
                <div>
                  <span class="material-symbols-outlined">verified</span>
                  <span>Roadmap tailored to your metrics</span>
                </div>
              </div>
            </div>

            <form
              class="contact-form"
              id="lead-form"
              method="post"
              action="/admin/submit.php"
              data-mercurie-form
              data-category="enquiry"
              data-request-type="main_site_inquiry"
              data-source="main_website"
              data-require-name="true"
              data-success-message="Thanks — your roadmap request has been captured. We’ll reach out within 24 hours."
            >
              <div style="position:absolute;left:-9999px;opacity:0;height:0;width:0;overflow:hidden;" aria-hidden="true">
                <label>Leave empty <input type="text" name="website_hp" tabindex="-1" autocomplete="off" /></label>
              </div>
              <div class="field-grid">
                <label>
                  <span>Name</span>
                  <input type="text" name="name" placeholder="Alex Morgan" required />
                </label>

                <label>
                  <span>Work Email</span>
                  <input type="email" name="email" placeholder="alex@company.com" required />
                </label>

                <label class="full-width">
                  <span>Company/Product URL</span>
                  <input type="url" name="company" placeholder="https://yourproduct.com" />
                </label>

                <div class="checkboxes full-width">
                  <span>What do you need?</span>
                  <div class="checkbox-row">
                    <label><input type="checkbox" name="service" value="SaaS/Micro-SaaS Dev" /> SaaS/Micro-SaaS Dev</label>
                    <label><input type="checkbox" name="service" value="Website &amp; Automation" /> Website &amp; Automation</label>
                    <label><input type="checkbox" name="service" value="Analytics &amp; Ad Creatives" /> Analytics &amp; Ad Creatives</label>
                  </div>
                </div>
              </div>

              <button type="submit" class="btn btn-primary wide-btn">Request Roadmap &amp; Call</button>
              <p class="form-status" aria-live="polite"></p>
            </form>
          </div>
        </div>
      </section>
    </main>
<?php
$footerConfig = [
    'default' => true,
    'scripts' => ['assets/js/home.js'],
];
require SITE_ROOT . '/includes/footer.php';
