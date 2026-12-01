<?php
declare(strict_types=1);

$site = site_config();
$title = $pageMeta['title'] ?? ($site['name'] . ' | SaaS Growth & Engineering Agency');
$description = $pageMeta['description'] ?? '';
$canonical = $pageMeta['canonical'] ?? ($site['url'] . '/');
$ogTitle = $pageMeta['og_title'] ?? $title;
$ogDescription = $pageMeta['og_description'] ?? $description;
$includeOg = $pageMeta['include_og'] ?? true;
$includeTwitter = $pageMeta['include_twitter'] ?? false;
$fontsUrl = $pageMeta['fonts_url'] ?? 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap';
$iconFonts = $pageMeta['icon_fonts'] ?? [];
$stylesheets = $pageMeta['stylesheets'] ?? ['assets/css/styles.css'];
$bodyClass = $pageMeta['body_class'] ?? '';
$extraHead = $pageMeta['extra_head'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= e($title) ?></title>
<?php if ($description !== ''): ?>
    <meta name="description" content="<?= e($description) ?>" />
<?php endif; ?>
    <link rel="canonical" href="<?= e($canonical) ?>" />
    <link rel="icon" type="image/svg+xml" href="<?= e(site_asset('favicon.svg')) ?>" />
<?php if ($includeOg): ?>
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="<?= e($site['name']) ?>" />
    <meta property="og:title" content="<?= e($ogTitle) ?>" />
<?php if ($ogDescription !== ''): ?>
    <meta property="og:description" content="<?= e($ogDescription) ?>" />
<?php endif; ?>
    <meta property="og:url" content="<?= e($canonical) ?>" />
<?php endif; ?>
<?php if ($includeTwitter): ?>
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="<?= e($ogTitle) ?>" />
<?php if ($ogDescription !== ''): ?>
    <meta name="twitter:description" content="<?= e($ogDescription) ?>" />
<?php endif; ?>
<?php endif; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<?php if ($fontsUrl !== ''): ?>
    <link href="<?= e($fontsUrl) ?>" rel="stylesheet" />
<?php endif; ?>
<?php foreach ($iconFonts as $iconFontUrl): ?>
    <link rel="stylesheet" href="<?= e($iconFontUrl) ?>" />
<?php endforeach; ?>
<?php foreach ($stylesheets as $cssPath): ?>
    <link rel="stylesheet" href="<?= e(site_asset($cssPath)) ?>" />
<?php endforeach; ?>
<?= $extraHead ?>
  </head>
  <body<?= $bodyClass !== '' ? ' class="' . e($bodyClass) . '"' : '' ?>>
