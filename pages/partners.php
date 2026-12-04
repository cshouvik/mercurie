<?php
declare(strict_types=1);

$site = site_config();
$pageMeta = [
    'title' => 'Partners | Mercurie',
    'description' => 'Explore Mercurie partner platforms and software campaigns.',
    'canonical' => $site['url'] . '/?page=partners',
    'og_title' => 'Partners | Mercurie',
    'og_description' => 'Explore Mercurie partner platforms and software campaigns.',
    'stylesheets' => ['assets/css/styles.css'],
];

$headerConfig = [
    'brand_href' => '/',
    'show_logo_mark' => true,
    'nav_links' => [
        ['href' => '/', 'label' => 'Home'],
        ['href' => site_page_url('privacy-policy'), 'label' => 'Privacy Policy'],
        ['href' => site_page_url('terms'), 'label' => 'Terms'],
    ],
];

require SITE_ROOT . '/includes/head.php';
require SITE_ROOT . '/includes/header.php';
?>
    <main>
      <section class="partners-page">
        <div class="container">
          <div class="section-header center">
            <span class="section-kicker">Our network</span>
            <h1>Partners</h1>
            <p class="lead" style="margin-inline:auto;">Curated SaaS and growth partner platforms managed under Mercurie.</p>
          </div>

<?php require SITE_ROOT . '/includes/partners_table.php'; ?>
        </div>
      </section>
    </main>
<?php
$footerConfig = ['default' => true];
require SITE_ROOT . '/includes/footer.php';
