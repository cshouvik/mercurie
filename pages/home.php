<?php
declare(strict_types=1);

$site = site_config();
$pageMeta = [
    'title' => 'Mercurie | Technology Solutions, Websites & Custom SaaS Engineering',
    'description' => 'Mercurie by DRCS Ventures builds high-trust business websites, workflow automations, client portals, and custom SaaS products for small businesses to enterprises.',
    'canonical' => $site['url'] . '/',
    'og_title' => 'Mercurie | Technology Solutions, Websites & Custom SaaS Engineering',
    'og_description' => 'Friendly, dependable software engineering—from business websites and workflow automation to custom multi-tenant SaaS products.',
    'include_twitter' => true,
    'icon_fonts' => [
        'https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200',
    ],
    'stylesheets' => ['assets/css/styles.css', 'assets/css/home.css'],
    'body_class' => 'home-page',
];

$headerConfig = [
    'brand_href' => '#top',
    'show_logo_mark' => true,
    'nav_links' => [
        ['href' => '#solutions', 'label' => 'Solutions'],
        ['href' => '#who-we-serve', 'label' => 'Who We Serve'],
        ['href' => '#process', 'label' => 'Process'],
        ['href' => '#faq', 'label' => 'FAQ'],
        ['href' => site_page_url('partners'), 'label' => 'Partners'],
    ],
    'cta' => ['href' => '#contact', 'label' => 'Start a Project'],
];

require SITE_ROOT . '/includes/head.php';
require SITE_ROOT . '/includes/header.php';
?>
    <main>
      <section id="top" class="hm-hero">
        <div class="container hm-hero-grid">
          <div class="hm-hero-copy">
            <span class="hm-eyebrow">
              <span class="hm-status-dot" aria-hidden="true"></span>
              Technology Solutions · Websites to Custom SaaS
            </span>

            <h1>Technology Built for Real Businesses—From First Website to Custom SaaS.</h1>

            <p class="hm-lead">
              Whether you’re a small business launching a trustworthy online presence or an enterprise engineering a custom SaaS platform, Mercurie designs, builds, and supports reliable software made for how your business actually operates.
            </p>

            <div class="hm-cta-row">
              <a href="#contact" class="btn btn-primary hm-btn-lg">
                <span>Book a Free Discovery Call</span>
                <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
              </a>
              <a href="#solutions" class="btn btn-secondary hm-btn-lg">Explore Solutions</a>
            </div>

            <ul class="hm-trust-strip" aria-label="Core client guarantees">
              <li>
                <span class="material-symbols-outlined" aria-hidden="true">verified_user</span>
                <span>100% Code &amp; IP Ownership</span>
              </li>
              <li>
                <span class="material-symbols-outlined" aria-hidden="true">handshake</span>
                <span>Clear Milestones &amp; Pricing</span>
              </li>
              <li>
                <span class="material-symbols-outlined" aria-hidden="true">support_agent</span>
                <span>Dedicated Support</span>
              </li>
            </ul>
          </div>

          <div class="hm-hero-visual" aria-label="Mercurie software delivery spectrum">
            <div class="hm-showcase-card">
              <div class="hm-showcase-top">
                <div class="hm-showcase-brand">
                  <span class="hm-showcase-badge">
                    <span class="material-symbols-outlined" aria-hidden="true">layers</span>
                  </span>
                  <div>
                    <strong>Solution Architecture</strong>
                    <span>Built to scale with your stage</span>
                  </div>
                </div>
                <span class="hm-live-pill">Production Ready</span>
              </div>

              <div class="hm-tier-stack">
                <div class="hm-tier-item">
                  <div class="hm-tier-icon indigo">
                    <span class="material-symbols-outlined" aria-hidden="true">language</span>
                  </div>
                  <div class="hm-tier-body">
                    <div class="hm-tier-head">
                      <strong>01. Business Websites &amp; Brand Presence</strong>
                      <span class="hm-tier-tag">Small Business</span>
                    </div>
                    <p>Fast, accessible, SEO-structured websites with lead capture, booking, and clear messaging.</p>
                  </div>
                </div>

                <div class="hm-tier-item">
                  <div class="hm-tier-icon teal">
                    <span class="material-symbols-outlined" aria-hidden="true">hub</span>
                  </div>
                  <div class="hm-tier-body">
                    <div class="hm-tier-head">
                      <strong>02. Portals, Integrations &amp; Automation</strong>
                      <span class="hm-tier-tag">Growing Teams</span>
                    </div>
                    <p>Connect CRMs, payments, dashboards, and internal tools to eliminate manual busywork.</p>
                  </div>
                </div>

                <div class="hm-tier-item featured">
                  <div class="hm-tier-icon violet">
                    <span class="material-symbols-outlined" aria-hidden="true">deployed_code</span>
                  </div>
                  <div class="hm-tier-body">
                    <div class="hm-tier-head">
                      <strong>03. Custom SaaS &amp; Enterprise Platforms</strong>
                      <span class="hm-tier-tag">SaaS &amp; Enterprise</span>
                    </div>
                    <p>Multi-tenant web apps, role-based permissions, billing engines, APIs, and analytics.</p>
                  </div>
                </div>
              </div>

              <div class="hm-showcase-metrics">
                <div>
                  <span class="hm-metric-label">Delivery Rhythm</span>
                  <strong>Weekly Demos</strong>
                </div>
                <div>
                  <span class="hm-metric-label">Response SLA</span>
                  <strong>&lt; 24 Hours</strong>
                </div>
                <div>
                  <span class="hm-metric-label">Ownership</span>
                  <strong>100% Yours</strong>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="hm-audience-bar" aria-label="Who we build for">
        <div class="container hm-audience-grid">
          <div class="hm-audience-item">
            <span class="material-symbols-outlined" aria-hidden="true">storefront</span>
            <div>
              <strong>Small &amp; Local Businesses</strong>
              <span>Approachable websites, lead forms &amp; digital foundations</span>
            </div>
          </div>
          <div class="hm-audience-item">
            <span class="material-symbols-outlined" aria-hidden="true">trending_up</span>
            <div>
              <strong>Mid-Market &amp; Agencies</strong>
              <span>Automated workflows, client portals &amp; growth analytics</span>
            </div>
          </div>
          <div class="hm-audience-item">
            <span class="material-symbols-outlined" aria-hidden="true">apartment</span>
            <div>
              <strong>Enterprises &amp; SaaS Founders</strong>
              <span>Custom multi-tenant products, APIs &amp; cloud architecture</span>
            </div>
          </div>
          <div class="hm-audience-item">
            <span class="material-symbols-outlined" aria-hidden="true">shield_lock</span>
            <div>
              <strong>Built for Long-Term Trust</strong>
              <span>Clean documentation, security best practices &amp; handover</span>
            </div>
          </div>
        </div>
      </section>

      <section id="solutions" class="hm-section">
        <div class="container">
          <div class="hm-section-head">
            <span class="section-kicker">Technology Capabilities</span>
            <h2>Practical Technology Solutions for Every Stage of Growth</h2>
            <p>Start with what moves the needle today—and know your foundation is engineered to support custom software tomorrow.</p>
          </div>

          <div class="hm-solutions-grid">
            <article class="hm-card">
              <div class="hm-card-icon">
                <span class="material-symbols-outlined" aria-hidden="true">web</span>
              </div>
              <h3>Business Websites &amp; Landing Systems</h3>
              <p>Clear, mobile-first corporate sites and high-converting landing pages that build instant credibility and make it effortless for customers to reach you.</p>
              <div class="hm-tags">
                <span>Responsive UI</span>
                <span>Technical SEO</span>
                <span>Fast Load</span>
              </div>
            </article>

            <article class="hm-card hm-card-accent">
              <div class="hm-card-icon">
                <span class="material-symbols-outlined" aria-hidden="true">developer_board</span>
              </div>
              <h3>Custom SaaS &amp; Micro-SaaS Engineering</h3>
              <p>End-to-end product development—from validated MVP to multi-tenant SaaS with authentication, subscriptions, billing, and cloud scalability.</p>
              <div class="hm-tags">
                <span>React / Next.js</span>
                <span>Python / Node</span>
                <span>Multi-Tenant</span>
              </div>
            </article>

            <article class="hm-card">
              <div class="hm-card-icon">
                <span class="material-symbols-outlined" aria-hidden="true">dashboard_customize</span>
              </div>
              <h3>Client Portals &amp; Internal Tools</h3>
              <p>Replace messy spreadsheets and fragmented tools with bespoke admin dashboards, partner portals, and role-based workflows built around your team.</p>
              <div class="hm-tags">
                <span>Admin Portals</span>
                <span>Role Permissions</span>
                <span>Reporting</span>
              </div>
            </article>

            <article class="hm-card">
              <div class="hm-card-icon">
                <span class="material-symbols-outlined" aria-hidden="true">bolt</span>
              </div>
              <h3>Workflow &amp; Operations Automation</h3>
              <p>Connect your website, CRM, invoicing, and internal notifications so leads, onboarding, and data syncing happen reliably without manual copy-paste.</p>
              <div class="hm-tags">
                <span>API Integrations</span>
                <span>CRM &amp; RevOps</span>
                <span>AI Agents</span>
              </div>
            </article>

            <article class="hm-card">
              <div class="hm-card-icon">
                <span class="material-symbols-outlined" aria-hidden="true">monitoring</span>
              </div>
              <h3>Analytics, Attribution &amp; Growth Tech</h3>
              <p>Server-side tracking, funnel diagnostics, and creative/landing experimentation so every marketing dollar ties cleanly to real business outcomes.</p>
              <div class="hm-tags">
                <span>GA4 &amp; CAPI</span>
                <span>Attribution</span>
                <span>CRO Audits</span>
              </div>
            </article>

            <article class="hm-card">
              <div class="hm-card-icon">
                <span class="material-symbols-outlined" aria-hidden="true">verified</span>
              </div>
              <h3>Cloud Deployment &amp; Ongoing Care</h3>
              <p>Dependable post-launch stewardship—uptime monitoring, performance optimization, security updates, and iterative feature sprints on your schedule.</p>
              <div class="hm-tags">
                <span>Cloud Ops</span>
                <span>Security</span>
                <span>Long-Term Partner</span>
              </div>
            </article>
          </div>
        </div>
      </section>

      <section id="who-we-serve" class="hm-section hm-section-tinted">
        <div class="container">
          <div class="hm-section-head center">
            <span class="section-kicker">Tailored Pathways</span>
            <h2>Built to Feel Approachable—From Small Teams to Enterprise</h2>
            <p>Choose your current goal below to see how we structure scope, timelines, and deliverables for your organization.</p>
          </div>

          <div class="hm-pathway-tabs" role="tablist" aria-label="Business stage selector">
            <button type="button" class="hm-tab-btn is-active" role="tab" aria-selected="true" data-pathway="small-business">
              <span class="material-symbols-outlined" aria-hidden="true">storefront</span>
              <span>Small Business</span>
            </button>
            <button type="button" class="hm-tab-btn" role="tab" aria-selected="false" data-pathway="growing-company">
              <span class="material-symbols-outlined" aria-hidden="true">hub</span>
              <span>Growing Company</span>
            </button>
            <button type="button" class="hm-tab-btn" role="tab" aria-selected="false" data-pathway="enterprise-saas">
              <span class="material-symbols-outlined" aria-hidden="true">deployed_code</span>
              <span>SaaS &amp; Enterprise</span>
            </button>
          </div>

          <div class="hm-pathway-grid">
            <article class="hm-pathway-card is-highlighted" data-pathway-card="small-business">
              <div class="hm-pathway-badge">Small Business &amp; Founders</div>
              <h3>Launch a Credible Digital Presence Without the Tech Headache</h3>
              <p>Ideal when you need a modern website, clear messaging, lead/booking capture, and reliable hosting—explained in plain language with zero surprise fees.</p>
              <ul class="hm-check-list">
                <li>Custom-designed business website tailored to your brand</li>
                <li>Mobile-friendly UX, fast loading &amp; search engine setup</li>
                <li>Lead forms, email notifications &amp; analytics ready</li>
                <li>Training walkthrough so your team stays in control</li>
              </ul>
              <button type="button" class="hm-pathway-cta" data-select-service="Website &amp; Brand Presence">
                <span>Plan a Business Website</span>
                <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
              </button>
            </article>

            <article class="hm-pathway-card" data-pathway-card="growing-company">
              <div class="hm-pathway-badge">Growing Teams &amp; Mid-Market</div>
              <h3>Unify Your Tools, Portals &amp; Growth Workflows</h3>
              <p>Built for established teams outgrowing manual spreadsheets—connecting your customer website, CRM, internal dashboards, and automated reporting.</p>
              <ul class="hm-check-list">
                <li>Custom client portals, booking systems &amp; admin tools</li>
                <li>CRM, billing &amp; third-party API workflow automation</li>
                <li>Full-funnel attribution &amp; conversion optimization</li>
                <li>Iterative roadmap sprints aligned to business KPIs</li>
              </ul>
              <button type="button" class="hm-pathway-cta" data-select-service="Workflow &amp; Portals">
                <span>Automate &amp; Connect Systems</span>
                <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
              </button>
            </article>

            <article class="hm-pathway-card" data-pathway-card="enterprise-saas">
              <div class="hm-pathway-badge">SaaS Products &amp; Enterprise</div>
              <h3>Architect &amp; Ship Scalable Custom SaaS Software</h3>
              <p>Structured software engineering for organizations launching commercial SaaS products or mission-critical internal platforms with strict reliability standards.</p>
              <ul class="hm-check-list">
                <li>Multi-tenant SaaS architecture, RBAC &amp; subscription billing</li>
                <li>Clean, modular APIs, cloud deployment &amp; CI/CD readiness</li>
                <li>Security-minded input validation, auditability &amp; docs</li>
                <li>Full source-code handover and ongoing engineering support</li>
              </ul>
              <button type="button" class="hm-pathway-cta" data-select-service="Custom SaaS Product">
                <span>Scope a Custom SaaS Build</span>
                <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
              </button>
            </article>
          </div>
        </div>
      </section>

      <section id="trust" class="hm-section">
        <div class="container hm-trust-layout">
          <div class="hm-trust-intro">
            <span class="section-kicker">Why Mercurie</span>
            <h2>An Engineering Partner You Can Actually Talk To.</h2>
            <p>
              Many businesses hesitate to start technology projects because agencies hide behind jargon, lock clients into proprietary platforms, or disappear after launch. We built Mercurie around clarity, transparency, and long-term partnership.
            </p>
            <div class="hm-org-card">
              <span class="material-symbols-outlined" aria-hidden="true">verified</span>
              <div>
                <strong>Operated by <?= e($site['operator']) ?></strong>
                <span><?= e($site['location']) ?> · Serving small businesses, SaaS founders &amp; enterprise teams globally.</span>
              </div>
            </div>
          </div>

          <div class="hm-pillars-grid">
            <article class="hm-pillar">
              <span class="material-symbols-outlined" aria-hidden="true">forum</span>
              <h3>Plain-English Communication</h3>
              <p>Weekly progress demos, clear written summaries, and direct access to the people building your product.</p>
            </article>

            <article class="hm-pillar">
              <span class="material-symbols-outlined" aria-hidden="true">folder_managed</span>
              <h3>100% Ownership &amp; Zero Lock-In</h3>
              <p>You own your repositories, domains, cloud accounts, design files, and customer data from day one.</p>
            </article>

            <article class="hm-pillar">
              <span class="material-symbols-outlined" aria-hidden="true">architecture</span>
              <h3>Modular, Future-Ready Code</h3>
              <p>Clean architecture that lets you start lean with a website or MVP and expand into custom SaaS without rebuilding.</p>
            </article>

            <article class="hm-pillar">
              <span class="material-symbols-outlined" aria-hidden="true">lock</span>
              <h3>Security &amp; Reliability First</h3>
              <p>HTTPS transport, role-based access controls, server-side validation, and documented deployment practices.</p>
            </article>
          </div>
        </div>
      </section>

      <section id="process" class="hm-section hm-section-tinted">
        <div class="container">
          <div class="hm-section-head center">
            <span class="section-kicker">How We Work</span>
            <h2>A Calm, Predictable 4-Step Delivery Process</h2>
            <p>You always know what is being built, why it matters, and when it ships.</p>
          </div>

          <div class="hm-process-grid">
            <article class="hm-step">
              <span class="hm-step-num">01</span>
              <h3>Discovery &amp; Clear Scope</h3>
              <p>We listen to your goals, review existing systems, and recommend the simplest architecture that solves the problem—with a transparent timeline and estimate.</p>
            </article>

            <article class="hm-step">
              <span class="hm-step-num">02</span>
              <h3>Design &amp; Blueprint</h3>
              <p>You preview clean page layouts, user flows, and data structure early so every key decision is aligned before full engineering begins.</p>
            </article>

            <article class="hm-step">
              <span class="hm-step-num">03</span>
              <h3>Build, Integrate &amp; Test</h3>
              <p>We develop your website, automation, or SaaS application in weekly milestones with live staging links, QA checks, and analytics instrumentation.</p>
            </article>

            <article class="hm-step">
              <span class="hm-step-num">04</span>
              <h3>Launch, Handover &amp; Care</h3>
              <p>We handle smooth production deployment, walk your team through every workflow, hand over full ownership, and remain available as you scale.</p>
            </article>
          </div>
        </div>
      </section>

      <section id="faq" class="hm-section">
        <div class="container hm-faq-shell">
          <div class="hm-section-head center">
            <span class="section-kicker">Common Questions</span>
            <h2>Helpful Answers Before We Start</h2>
          </div>

          <div class="faq-list">
            <details class="faq-item" open>
              <summary>Can we start with a business website and expand into a custom SaaS product later?</summary>
              <p>Yes. Many clients start with a fast, high-trust website or customer lead portal and later add automated workflows, member areas, or full SaaS capabilities on a clean, modular foundation.</p>
            </details>

            <details class="faq-item">
              <summary>We aren’t a technical team—will the process still be easy for us to follow?</summary>
              <p>Absolutely. We translate every technical choice into clear business trade-offs, share clickable previews each week, and handle hosting, domain setup, and integrations end to end.</p>
            </details>

            <details class="faq-item">
              <summary>Who owns the code, website, and cloud accounts once the project finishes?</summary>
              <p>You do—100%. All custom code, repositories, design assets, domains, and cloud infrastructure stay under your organization’s ownership with zero proprietary lock-in.</p>
            </details>

            <details class="faq-item">
              <summary>How long does it take to launch a website versus a custom SaaS MVP?</summary>
              <p>Focused business websites and landing systems typically launch in 1–3 weeks. Custom portals, integrations, and SaaS MVPs generally take 4–8 weeks depending on scope and third-party APIs.</p>
            </details>

            <details class="faq-item">
              <summary>Can you work with our existing CRM, payment gateway, or enterprise tools?</summary>
              <p>Yes. We integrate cleanly with tools like HubSpot, Stripe, Razorpay, Google Workspace, Slack, webhooks, and custom REST/GraphQL APIs so new software fits right into your operations.</p>
            </details>

            <details class="faq-item">
              <summary>Do you offer ongoing maintenance and feature support after launch?</summary>
              <p>Yes. Every build includes a smooth handover and stabilization window, and you can opt into ongoing engineering, performance monitoring, or growth retainers whenever you need them.</p>
            </details>
          </div>
        </div>
      </section>

      <section id="contact" class="hm-contact-section">
        <div class="container">
          <div class="hm-contact-shell">
            <div class="hm-contact-copy">
              <span class="section-kicker light">Start a Conversation</span>
              <h2>Tell Us What You’re Building—We’ll Map Out a Practical Plan.</h2>
              <p>
                No high-pressure sales pitch. Share a few details about your business or product idea, and we’ll reply within 24 hours with honest recommendations, timeline guidance, and next steps.
              </p>

              <div class="hm-contact-highlights">
                <div>
                  <span class="material-symbols-outlined" aria-hidden="true">schedule</span>
                  <span>Human reply within 24 business hours</span>
                </div>
                <div>
                  <span class="material-symbols-outlined" aria-hidden="true">checklist</span>
                  <span>Practical scope &amp; architecture recommendations</span>
                </div>
                <div>
                  <span class="material-symbols-outlined" aria-hidden="true">mail</span>
                  <span>Prefer email? <a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a></span>
                </div>
              </div>
            </div>

            <form
              class="hm-contact-form"
              id="lead-form"
              method="post"
              action="<?= e(site_url('/admin/submit.php')) ?>"
              data-mercurie-form
              data-category="enquiry"
              data-request-type="main_site_inquiry"
              data-source="main_website"
              data-require-name="true"
              data-success-message="Thanks — we received your project details and will reach out within 24 hours."
            >
              <div style="position:absolute;left:-9999px;opacity:0;height:0;width:0;overflow:hidden;" aria-hidden="true">
                <label>Leave empty <input type="text" name="website_hp" tabindex="-1" autocomplete="off" /></label>
              </div>

              <div class="hm-form-grid">
                <label>
                  <span>Your Name *</span>
                  <input type="text" name="name" placeholder="Alex Morgan" required />
                </label>

                <label>
                  <span>Work Email *</span>
                  <input type="email" name="email" placeholder="alex@company.com" required />
                </label>

                <label class="full-width">
                  <span>Company or Current Website (optional)</span>
                  <input type="url" name="company" placeholder="https://yourbusiness.com" />
                </label>

                <div class="checkboxes full-width">
                  <span>What are you looking to build?</span>
                  <div class="checkbox-row">
                    <label><input type="checkbox" name="service" value="Website &amp; Brand Presence" /> Website &amp; Brand Presence</label>
                    <label><input type="checkbox" name="service" value="Custom SaaS Product" /> Custom SaaS Product</label>
                    <label><input type="checkbox" name="service" value="Workflow &amp; Portals" /> Workflow &amp; Portals</label>
                    <label><input type="checkbox" name="service" value="Analytics &amp; Growth" /> Analytics &amp; Growth</label>
                  </div>
                </div>

                <label class="full-width">
                  <span>Brief Project Notes (optional)</span>
                  <textarea name="message" rows="3" placeholder="Tell us about your business, goals, or ideal timeline..."></textarea>
                </label>
              </div>

              <button type="submit" class="btn btn-primary wide-btn hm-submit-btn">Send Project Inquiry</button>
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
