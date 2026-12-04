<?php
declare(strict_types=1);

$site = site_config();
$useDefaultFooter = $footerConfig['default'] ?? true;
$pageScripts = $footerConfig['scripts'] ?? [];

$trackingClientConfig = [
    'metaPixelId' => $site['meta_pixel_id'],
    'ga4MeasurementId' => $site['ga4_measurement_id'],
    'googleAdsId' => $site['google_ads_id'],
    'googleAdsLeadLabel' => $site['google_ads_lead_label'],
    'googleAdsCheckoutLabel' => $site['google_ads_checkout_label'],
    'requireConsentBanner' => $site['require_consent_banner'],
    'privacyPolicyUrl' => site_page_url('privacy-policy'),
    'submitEndpoint' => site_url('/admin/submit.php'),
    'goEndpoint' => site_url('/go.php'),
];
?>
<?php if ($useDefaultFooter): ?>
    <footer class="site-footer">
      <div class="container footer-inner">
        <p>© <?= date('Y') ?> <?= e($site['name']) ?> · Operated by <?= e($site['operator']) ?>, <?= e($site['location']) ?>. All rights reserved.</p>
        <div class="footer-links">
          <a href="<?= e(site_page_url('privacy-policy')) ?>">Privacy Policy</a>
          <a href="<?= e(site_page_url('terms')) ?>">Terms</a>
          <a href="<?= e(site_page_url('partners')) ?>">Partners</a>
          <a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a>
        </div>
      </div>
    </footer>
<?php endif; ?>

    <script>
      window.MERCURIE_TRACKING_CONFIG = <?= json_encode($trackingClientConfig, JSON_UNESCAPED_SLASHES) ?>;
    </script>
    <script src="<?= e(site_asset('assets/js/tracking.js')) ?>"></script>
    <script src="<?= e(site_asset('assets/js/forms.js')) ?>"></script>
<?php foreach ($pageScripts as $scriptPath): ?>
    <script src="<?= e(site_asset($scriptPath)) ?>"></script>
<?php endforeach; ?>
<?php if ($site['meta_pixel_id'] !== ''): ?>
    <noscript><img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id=<?= e(rawurlencode($site['meta_pixel_id'])) ?>&ev=PageView&noscript=1" /></noscript>
<?php endif; ?>
  </body>
</html>
