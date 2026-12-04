<?php
declare(strict_types=1);

require_once __DIR__ . '/config/site.php';
require_once __DIR__ . '/config/partners.php';

$requestPath = (string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

// Support PHP built-in dev server (`php -S ... index.php`) cleanly
if (PHP_SAPI === 'cli-server' && !defined('MERCURIE_CLI_DISPATCHED')) {
    define('MERCURIE_CLI_DISPATCHED', true);
    $staticFile = __DIR__ . $requestPath;
    if ($requestPath !== '/' && is_file($staticFile)) {
        if (strtolower((string) pathinfo($staticFile, PATHINFO_EXTENSION)) === 'php') {
            require $staticFile;
            exit;
        }
        return false;
    }
    if ($requestPath === '/sitemap.xml') {
        require __DIR__ . '/sitemap.php';
        exit;
    }
}

$basePath = site_base_path();
if ($basePath !== '' && strpos($requestPath, $basePath) === 0) {
    $afterBase = substr($requestPath, strlen($basePath));
    if ($afterBase === '' || $afterBase[0] === '/') {
        $requestPath = $afterBase !== '' ? $afterBase : '/';
    }
}

if ($requestPath === '/index.php' || $requestPath === '/index.php/') {
    $requestPath = '/';
} elseif (strpos($requestPath, '/index.php/') === 0) {
    $requestPath = substr($requestPath, strlen('/index.php'));
} elseif (substr($requestPath, -10) === '/index.php') {
    $requestPath = substr($requestPath, 0, -9);
}

$normalized = '/' . trim($requestPath, '/');
if ($normalized !== '/') {
    $normalized .= '/';
}

if ($normalized === '/' && isset($_GET['page']) && is_string($_GET['page']) && trim($_GET['page']) !== '') {
    $requestedPage = strtolower(trim($_GET['page'], "/ \t\n\r\0\x0B"));
    $normalized = ($requestedPage === '' || $requestedPage === 'home' || $requestedPage === 'index')
        ? '/'
        : '/' . $requestedPage . '/';
}

$legacyRedirects = [
    '/index.html/' => site_page_url('home'),
    '/partners.html/' => site_page_url('partners'),
    '/privacy-policy.html/' => site_page_url('privacy-policy'),
    '/terms.html/' => site_page_url('terms'),
    '/refnow/index.html/' => site_page_url('refnow'),
    '/rockettoons/index.html/' => site_page_url('rockettoons'),
];

if (isset($legacyRedirects[$normalized])) {
    header('Location: ' . $legacyRedirects[$normalized], true, 301);
    exit;
}

$staticRoutes = [
    '/' => __DIR__ . '/pages/home.php',
    '/partners/' => __DIR__ . '/pages/partners.php',
    '/privacy-policy/' => __DIR__ . '/pages/privacy-policy.php',
    '/terms/' => __DIR__ . '/pages/terms.php',
];

if (isset($staticRoutes[$normalized]) && is_file($staticRoutes[$normalized])) {
    require $staticRoutes[$normalized];
    exit;
}

$slug = trim($normalized, '/');
$partner = $slug !== '' ? site_find_partner($slug) : null;
if ($partner !== null && is_file((string) ($partner['view'] ?? ''))) {
    require (string) $partner['view'];
    exit;
}

http_response_code(404);
$pageMeta = [
    'title' => 'Page Not Found | Mercurie',
    'description' => 'The requested page could not be found.',
    'canonical' => site_config()['url'] . '/',
    'stylesheets' => ['assets/css/styles.css'],
];
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>
    <main>
      <section class="legal-page">
        <div class="container">
          <div class="legal-card" style="text-align:center;">
            <span class="section-kicker">404</span>
            <h1>Page Not Found</h1>
            <p>The page you requested does not exist or has moved.</p>
            <p style="margin-top:20px;"><a href="<?= e(site_url('/')) ?>" class="btn btn-primary">Return Home</a></p>
          </div>
        </div>
      </section>
    </main>
<?php
require __DIR__ . '/includes/footer.php';
