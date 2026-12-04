<?php
declare(strict_types=1);

$brandHref = site_url((string) ($headerConfig['brand_href'] ?? '/'));
$showLogoMark = $headerConfig['show_logo_mark'] ?? true;
$navLinks = $headerConfig['nav_links'] ?? [
    ['href' => site_url('/#solutions'), 'label' => 'Solutions'],
    ['href' => site_url('/#who-we-serve'), 'label' => 'Who We Serve'],
    ['href' => site_url('/#process'), 'label' => 'Process'],
    ['href' => site_url('/#faq'), 'label' => 'FAQ'],
    ['href' => site_page_url('partners'), 'label' => 'Partners'],
];
$ctaLink = $headerConfig['cta'] ?? null;
?>
    <header class="site-header">
      <div class="container header-inner">
        <a href="<?= e($brandHref) ?>" class="brand" aria-label="Mercurie home">
<?php if ($showLogoMark): ?>
          <span class="brand-mark" aria-hidden="true">
            <svg viewBox="0 0 64 64" role="img" aria-label="Mercurie logo">
              <path d="M10 50V16h9l13 18 13-18h9v34h-8V31L32 48 18 31v19z" fill="currentColor" />
            </svg>
          </span>
<?php endif; ?>
          <span class="brand-text">Mercurie</span>
        </a>

        <nav class="main-nav" aria-label="Main navigation">
<?php foreach ($navLinks as $item): ?>
          <a href="<?= e(site_url((string) $item['href'])) ?>"><?= e($item['label']) ?></a>
<?php endforeach; ?>
        </nav>

<?php if (is_array($ctaLink)): ?>
        <div class="header-actions">
          <a href="<?= e(site_url((string) $ctaLink['href'])) ?>" class="btn btn-primary"><?= e($ctaLink['label']) ?></a>
        </div>
<?php endif; ?>
      </div>
    </header>
