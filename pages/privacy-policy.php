<?php
declare(strict_types=1);

$site = site_config();
$pageMeta = [
    'title' => 'Privacy Policy | Mercurie (DRCS Ventures)',
    'description' => 'Privacy Policy for Mercurie, operated by DRCS Ventures, Bangalore, India.',
    'canonical' => $site['url'] . '/?page=privacy-policy',
    'include_og' => false,
    'stylesheets' => ['assets/css/styles.css'],
];

$headerConfig = [
    'brand_href' => '/',
    'show_logo_mark' => true,
    'nav_links' => [
        ['href' => '/', 'label' => 'Home'],
        ['href' => site_page_url('terms'), 'label' => 'Terms'],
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
            <span class="section-kicker">Legal &amp; Data Protection</span>
            <h1>Privacy Policy</h1>
            <p class="legal-meta">Last updated: November 26, 2026 · Operated by <strong>DRCS Ventures</strong>, Bangalore, India</p>

            <h2>1. Who We Are</h2>
            <p>
              Mercurie is operated by <strong>DRCS Ventures</strong>, located in Bangalore, India. If you have any questions about this Privacy Policy or wish to exercise your privacy rights, contact us at
              <a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a>.
            </p>

            <h2>2. Information We Collect</h2>
            <ul>
              <li><strong>Contact &amp; Inquiry Details:</strong> Name, work/creator email address, optional company/product URL, optional phone or order receipt reference, and service selections submitted through our forms.</li>
              <li><strong>Technical &amp; Attribution Data:</strong> IP address, browser user agent, referral URL, and campaign attribution parameters (such as UTM tags, <code>gclid</code>, <code>fbclid</code>, <code>wbraid</code>, or <code>gbraid</code>) used to understand which campaigns drive inquiries.</li>
              <li><strong>Cookies &amp; Local Storage:</strong> Functional browser storage and—where consented—analytics or advertising measurement cookies (such as Google Analytics, Google Ads, and Meta Pixel).</li>
            </ul>

            <h2>3. How We Use Your Information</h2>
            <ul>
              <li>To respond to strategy call requests, send requested roadmaps, PDFs, or bonus kits, and communicate about our SaaS engineering and growth services.</li>
              <li>To measure website performance, prevent spam/fraud, and evaluate the effectiveness of our Meta and Google advertising campaigns.</li>
              <li>To comply with applicable legal obligations.</li>
            </ul>

            <h2>4. Advertising, Cookies &amp; Your Choices</h2>
            <p>
              When advertising or analytics tags are active, third-party platforms (including Meta and Google) may use cookies or similar identifiers to measure ad conversions and optimize delivery in accordance with your cookie consent preferences. You can manage or withdraw cookie consent at any time using your browser settings or our site cookie preferences, and you may opt out of personalized advertising via Google Ads Settings or Meta Ad Preferences.
            </p>

            <h2>5. Third-Party Links &amp; Partner Offers</h2>
            <p>
              Some partner pages (including RefNow and RocketToons) link to third-party checkout or vendor websites (such as JVZoo). Once you leave our domain, those third-party sites govern data collection under their own privacy policies.
            </p>

            <h2 id="security">6. Data Retention &amp; Security</h2>
            <p>
              We restrict access to submitted lead records using authenticated administrative controls, server-side access restrictions, and encrypted HTTPS transport where hosted. We retain inquiry data only as long as needed to fulfill your request, maintain business records, or comply with legal requirements.
            </p>

            <h2>7. Your Rights (Access, Correction &amp; Deletion)</h2>
            <p>
              You may request access to, correction of, or deletion of your personal information at any time by emailing
              <a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a> with the subject line "Privacy Request".
            </p>
          </div>
        </div>
      </section>
    </main>
<?php
$footerConfig = ['default' => true];
require SITE_ROOT . '/includes/footer.php';
