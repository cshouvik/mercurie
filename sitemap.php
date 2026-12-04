<?php
declare(strict_types=1);

require_once __DIR__ . '/config/site.php';
require_once __DIR__ . '/config/partners.php';

$siteUrl = site_config()['url'];

$urls = [
    ['loc' => $siteUrl . '/', 'priority' => '1.0'],
];

foreach (site_active_partners() as $partner) {
    $partnerPath = (string) ($partner['path'] ?? ('/' . trim((string) ($partner['slug'] ?? ''), '/') . '/'));
    $urls[] = [
        'loc' => $siteUrl . $partnerPath,
        'priority' => (string) ($partner['sitemap_priority'] ?? '0.8'),
    ];
}

$urls[] = ['loc' => $siteUrl . '/?page=partners', 'priority' => '0.6'];
$urls[] = ['loc' => $siteUrl . '/?page=privacy-policy', 'priority' => '0.3'];
$urls[] = ['loc' => $siteUrl . '/?page=terms', 'priority' => '0.3'];

header('Content-Type: application/xml; charset=UTF-8');
echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($urls as $item): ?>
  <url>
    <loc><?= e($item['loc']) ?></loc>
    <priority><?= e($item['priority']) ?></priority>
  </url>
<?php endforeach; ?>
</urlset>
