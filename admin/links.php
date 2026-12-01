<?php
require __DIR__ . '/config.php';

app_require_admin();

$storagePath = ADMIN_LINKS_PATH;

function app_read_saved_page_links(string $path): array
{
    app_ensure_storage_dir($path);
    if (!file_exists($path)) {
        file_put_contents($path, '{}', LOCK_EX);
    }

    $raw = file_get_contents($path);
    $data = json_decode($raw ?: '{}', true);

    return is_array($data) ? $data : [];
}

function app_write_saved_page_links(string $path, array $data): void
{
    app_ensure_storage_dir($path);
    file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), LOCK_EX);
}

$defaultPages = [];
foreach (site_partners() as $slug => $partner) {
    if (!empty($partner['products']) && is_array($partner['products'])) {
        $defaultPages[$slug] = [
            'title' => (string) ($partner['name'] ?? ucfirst($slug)),
            'products' => $partner['products'],
        ];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!app_verify_csrf_token((string) ($_POST['csrf_token'] ?? ''))) {
        http_response_code(403);
        exit('Invalid security token.');
    }

    $submittedPages = $_POST['pages'] ?? [];
    $saved = [];

    foreach ($submittedPages as $pageKey => $pageProducts) {
        $pageKey = trim((string) $pageKey);
        if ($pageKey === '') {
            continue;
        }

        $saved[$pageKey] = [
            'title' => $defaultPages[$pageKey]['title'] ?? ucfirst(str_replace(['-', '_'], ' ', $pageKey)),
            'products' => [],
        ];

        foreach ($pageProducts as $productName => $links) {
            $productName = trim((string) $productName);
            if ($productName === '' || !is_array($links)) {
                continue;
            }

            $cleanLinks = [];
            foreach ($links as $label => $value) {
                $label = trim((string) $label);
                $cleanValue = trim((string) $value);
                if ($label !== '') {
                    $cleanLinks[$label] = $cleanValue;
                }
            }

            if ($productName !== '' && $cleanLinks) {
                $saved[$pageKey]['products'][$productName] = $cleanLinks;
            }
        }
    }

    app_write_saved_page_links($storagePath, $saved);
    $message = 'Links saved successfully.';
}

$savedPages = app_read_saved_page_links($storagePath);
$pages = [];

foreach ($defaultPages as $pageKey => $pageData) {
    $pageTitle = $pageData['title'] ?? ucfirst(str_replace(['-', '_'], ' ', $pageKey));
    $products = $pageData['products'] ?? [];

    if (!empty($savedPages[$pageKey]['products']) && is_array($savedPages[$pageKey]['products'])) {
        $products = $savedPages[$pageKey]['products'];
    }

    $pages[$pageKey] = [
        'title' => $pageTitle,
        'products' => $products,
    ];
}

foreach ($savedPages as $pageKey => $pageData) {
    if (!isset($pages[$pageKey])) {
        $pages[$pageKey] = [
            'title' => $pageData['title'] ?? ucfirst(str_replace(['-', '_'], ' ', $pageKey)),
            'products' => is_array($pageData['products'] ?? null) ? $pageData['products'] : [],
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Referral Links | Mercurie Admin</title>
    <style>
      :root {
        --bg: #09111f;
        --panel: rgba(15,23,42,0.8);
        --panel-alt: #0b1528;
        --border: #233b60;
        --soft-border: #385f9b;
        --text: #eaf2ff;
        --muted: #a9bdd8;
        --accent: #7dd3fc;
        --accent-strong: #8ab4ff;
        --button: #101c33;
      }

      * { box-sizing: border-box; }
      body {
        font-family: Arial, sans-serif;
        margin: 0;
        background: var(--bg);
        color: var(--text);
      }
      .container {
        max-width: 1100px;
        margin: 0 auto;
        padding: 32px 20px 60px;
      }
      .topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        margin-bottom: 24px;
      }
      .nav {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
      }
      .nav a {
        color: var(--text);
        text-decoration: none;
        background: var(--button);
        border: 1px solid var(--soft-border);
        border-radius: 999px;
        padding: 8px 12px;
      }
      .card {
        background: var(--panel);
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 18px;
      }
      .intro {
        margin-bottom: 20px;
      }
      .notice {
        background: rgba(24, 76, 54, 0.25);
        border: 1px solid rgba(76, 185, 118, 0.5);
        color: #d2f7de;
        padding: 12px 14px;
        border-radius: 10px;
        margin-bottom: 18px;
      }
      .faq-list {
        display: grid;
        gap: 16px;
      }
      details {
        background: rgba(11,21,40,0.92);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 0 18px;
      }
      summary {
        list-style: none;
        cursor: pointer;
        padding: 18px 0;
        font-weight: 700;
        color: var(--text);
        display: flex;
        justify-content: space-between;
        align-items: center;
      }
      summary::-webkit-details-marker { display: none; }
      summary::after {
        content: "+";
        font-size: 1.4rem;
        color: var(--accent-strong);
      }
      details[open] summary::after { content: "−"; }
      .page-body {
        padding: 0 0 18px;
      }
      .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 14px;
      }
      .product-card {
        background: var(--panel-alt);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 16px;
      }
      .product-card h3 {
        margin: 0 0 14px;
        font-size: 1.05rem;
      }
      .link-field {
        display: grid;
        gap: 6px;
        margin-bottom: 12px;
      }
      .link-field label {
        font-size: 0.8rem;
        color: var(--muted);
        font-weight: 600;
      }
      .link-field input {
        width: 100%;
        padding: 10px 12px;
        border-radius: 10px;
        border: 1px solid var(--soft-border);
        background: rgba(8, 16, 28, 0.9);
        color: var(--text);
      }
      .link-field input::placeholder {
        color: #7a8ca6;
      }
      .save-button {
        width: 100%;
        margin-top: 8px;
        padding: 10px 12px;
        border: 1px solid var(--soft-border);
        border-radius: 10px;
        background: #12233d;
        color: var(--text);
        font-weight: 700;
        cursor: pointer;
      }
      .badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 999px;
        background: #101c33;
        border: 1px solid var(--soft-border);
        color: var(--accent);
        font-size: 12px;
        margin-bottom: 12px;
      }
      h1 { margin: 0; }
      h2 { margin: 0 0 10px; }
      p { color: var(--muted); line-height: 1.6; }
    </style>
  </head>
  <body>
    <div class="container">
      <div class="topbar">
        <h1>Referral Product Links</h1>
        <div class="nav">
          <a href="index.php">Dashboard</a>
          <a href="logout.php">Logout</a>
        </div>
      </div>

      <div class="card intro">
        <h2>Manage product referral pages</h2>
        <p>Each accordion below represents an active partner campaign defined in <code>config/partners.php</code>. Paste and save outbound referral links for each product card.</p>
      </div>

      <?php if (!empty($message)): ?>
        <div class="notice"><?= htmlspecialchars($message) ?></div>
      <?php endif; ?>

      <form method="POST" action="links.php">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(app_csrf_token()) ?>" />
        <div class="faq-list">
          <?php foreach ($pages as $pageKey => $page): ?>
            <details open>
              <summary><?= htmlspecialchars($page['title'] ?? ucfirst($pageKey)) ?></summary>
              <div class="page-body">
                <span class="badge"><?= htmlspecialchars(strtolower($pageKey)) ?></span>
                <div class="product-grid">
                  <?php foreach ($page['products'] as $productName => $linkFields): ?>
                    <div class="product-card">
                      <h3><?= htmlspecialchars($productName) ?></h3>

                      <?php foreach ($linkFields as $label => $value): ?>
                        <div class="link-field">
                          <label for="<?= htmlspecialchars($pageKey . '-' . preg_replace('/[^a-zA-Z0-9]+/', '-', strtolower($productName)) . '-' . preg_replace('/[^a-zA-Z0-9]+/', '-', strtolower($label))) ?>"><?= htmlspecialchars($label) ?></label>
                          <input
                            id="<?= htmlspecialchars($pageKey . '-' . preg_replace('/[^a-zA-Z0-9]+/', '-', strtolower($productName)) . '-' . preg_replace('/[^a-zA-Z0-9]+/', '-', strtolower($label))) ?>"
                            type="url"
                            name="pages[<?= htmlspecialchars($pageKey) ?>][<?= htmlspecialchars($productName) ?>][<?= htmlspecialchars($label) ?>]"
                            value="<?= htmlspecialchars((string) $value) ?>"
                            placeholder="Paste <?= htmlspecialchars($label) ?> here"
                          />
                        </div>
                      <?php endforeach; ?>

                      <button class="save-button" type="submit">Save <?= htmlspecialchars($productName) ?> Links</button>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>
            </details>
          <?php endforeach; ?>
        </div>
      </form>
    </div>
  </body>
</html>
