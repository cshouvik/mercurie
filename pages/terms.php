<?php
declare(strict_types=1);

$site = site_config();
$pageMeta = [
    'title' => 'Terms of Service | Mercurie (DRCS Ventures)',
    'description' => 'Terms of Service and Disclosures for Mercurie, operated by DRCS Ventures, Bangalore, India.',
    'canonical' => $site['url'] . '/?page=terms',
    'include_og' => false,
    'stylesheets' => ['assets/css/styles.css'],
];

$headerConfig = [
    'brand_href' => '/',
    'show_logo_mark' => true,
    'nav_links' => [
        ['href' => '/', 'label' => 'Home'],
        ['href' => site_page_url('privacy-policy'), 'label' => 'Privacy Policy'],
        ['href' => site_page_url('partners'), 'label' => 'Partners'],
    ],
];

require SITE_ROOT . '/includes/head.php';
require SITE_ROOT . '/includes/header.php';
?>
    <main>
      <section class="legal-page">
        <div class="container">
          <div class="legal-card">
            <span class="section-kicker">Legal &amp; Disclosures</span>
            <h1>Terms of Service</h1>
            <p class="legal-meta">Last updated: November 26, 2026 · Operated by <strong>DRCS Ventures</strong>, Bangalore, India</p>

            <h2>1. Acceptance of Terms</h2>
            <p>
              By accessing this website or submitting an inquiry through Mercurie (operated by <strong>DRCS Ventures</strong>, Bangalore, India), you agree to these Terms of Service and our
              <a href="<?= e(site_page_url('privacy-policy')) ?>">Privacy Policy</a>.
            </p>

            <h2>2. Services &amp; Information</h2>
            <p>
              Mercurie provides SaaS engineering, website development, workflow automation, creative production, and marketing analytics services. Information, calculators, and roadmap previews presented on this site are for general informational purposes and do not constitute a binding service agreement unless executed in writing.
            </p>

            <h2>3. Affiliate &amp; Partner Disclosure</h2>
            <p>
              Certain partner pages hosted under Mercurie (such as RefNow and RocketToons) promote third-party software products. DRCS Ventures may earn an affiliate commission if you purchase through partner links at no additional cost to you. Product fulfillment, billing, licensing, and refund guarantees (such as 30-day guarantees offered by third-party vendors or platforms like JVZoo) are governed by the respective vendor's terms.
            </p>

            <h2>4. Estimates, Benchmarks &amp; No Earnings Guarantee</h2>
            <p>
              Interactive ROI/savings calculators, ad-cost benchmarks, and pricing examples (including potential client billing ranges) are illustrative estimates only. Actual marketing performance, conversion rates, customer acquisition costs, and revenue depend on your market, product, offer, and execution; we make no guarantee of specific financial or ROI outcomes.
            </p>

            <h2>5. Acceptable Use</h2>
            <p>
              You agree not to submit false or automated spam inquiries, attempt unauthorized access to administrative endpoints or storage files, or interfere with site availability.
            </p>

            <h2>6. Limitation of Liability</h2>
            <p>
              To the maximum extent permitted by law, DRCS Ventures shall not be liable for any indirect, incidental, or consequential damages arising from your use of this website or reliance on third-party partner software.
            </p>

            <h2>7. Governing Law &amp; Contact</h2>
            <p>
              These terms are governed by the laws of India, with jurisdiction in Bangalore (Bengaluru), Karnataka. Questions can be sent to
              <a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a>.
            </p>
          </div>
        </div>
      </section>
    </main>
<?php
$footerConfig = ['default' => true];
require SITE_ROOT . '/includes/footer.php';
