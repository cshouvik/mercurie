<?php
require __DIR__ . '/config.php';

app_require_admin();

$flashMessage = $_SESSION['admin_flash'] ?? '';
unset($_SESSION['admin_flash']);

$leads = app_read_leads();
$enquiries = array_values(array_filter($leads, fn ($lead) => strtolower((string) ($lead['category'] ?? '')) === 'enquiry'));
$referrals = array_values(array_filter($leads, fn ($lead) => strtolower((string) ($lead['category'] ?? '')) === 'referral_lead'));
$partners = site_active_partners();
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Mercurie Admin</title>
    <style>
      body { font-family: Arial, sans-serif; margin: 0; background: #09111f; color: #eaf2ff; }
      .container { max-width: 1200px; margin: 0 auto; padding: 32px 20px 60px; }
      .topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
      .badge { display:inline-block; padding:8px 12px; border-radius:999px; background:#0f172a; border:1px solid #25456d; }
      .stats { display:grid; grid-template-columns: repeat(3, minmax(180px, 1fr)); gap: 16px; margin-bottom: 28px; }
      .card { background: rgba(15,23,42,0.8); border:1px solid #1d3154; border-radius: 14px; padding:16px; }
      .card h3 { margin:0 0 8px; font-size: 14px; color: #9db3d5; }
      .card strong { font-size: 28px; }
      table { width:100%; border-collapse: collapse; background: rgba(15,23,42,0.8); border:1px solid #1d3154; border-radius: 12px; overflow:hidden; }
      th, td { text-align:left; padding: 12px 14px; border-bottom:1px solid #1d3154; vertical-align: top; }
      th { background: #0e1a2f; }
      .muted { color:#9db3d5; }
      .source { display:inline-block; padding:4px 8px; background:#101c33; border-radius: 999px; font-size:12px; }
      .empty { padding: 18px; }
      .flash { margin: 0 0 16px; padding: 10px 12px; border-radius: 10px; background: rgba(16,185,129,0.12); border:1px solid rgba(16,185,129,0.4); color: #bbf7d0; }
      .top-actions { display:flex; gap:12px; align-items:center; }
      .nav-link { color:#dfeaff; text-decoration:none; background:#101c33; border:1px solid #39537a; padding:8px 12px; border-radius: 999px; }
      .logout-btn { color:#fff; text-decoration:none; background:#101c33; border:1px solid #39537a; padding:8px 12px; border-radius: 999px; }
      .delete-btn { background:#7f1d1d; color:#fff; border:1px solid #ef4444; border-radius: 8px; padding: 7px 10px; cursor: pointer; }
      .delete-form { margin: 0; }
    </style>
  </head>
  <body>
    <div class="container">
      <div class="topbar">
        <h1>Mercurie Admin</h1>
        <div class="top-actions">
          <a class="nav-link" href="links.php">Referral Links</a>
          <span class="badge">Leads dashboard</span>
          <a class="logout-btn" href="logout.php">Logout</a>
        </div>
      </div>

      <?php if ($flashMessage !== ''): ?>
        <div class="flash"><?= htmlspecialchars($flashMessage) ?></div>
      <?php endif; ?>

      <div class="stats">
        <div class="card">
          <h3>Total leads</h3>
          <strong><?= count($leads) ?></strong>
        </div>
        <div class="card">
          <h3>Enquiries</h3>
          <strong><?= count($enquiries) ?></strong>
        </div>
        <div class="card">
          <h3>Referral leads</h3>
          <strong><?= count($referrals) ?></strong>
        </div>
      </div>

      <div class="card" style="margin-bottom: 20px;">
        <h3>Access by category</h3>
        <p class="muted">Open the live pages for each category from here.</p>
        <div style="display:flex; gap:12px; flex-wrap:wrap; margin-top:12px;">
          <a class="nav-link" href="<?= e(site_url('/')) ?>" target="_blank" rel="noopener">Main Website</a>
          <a class="nav-link" href="<?= e(site_page_url('partners')) ?>" target="_blank" rel="noopener">Partners Directory</a>
          <?php foreach ($partners as $partner): ?>
            <a class="nav-link" href="<?= e($partner['url']) ?>" target="_blank" rel="noopener"><?= e($partner['name']) ?></a>
          <?php endforeach; ?>
          <a class="nav-link" href="links.php">Category Links</a>
        </div>
      </div>

      <div class="card" style="margin-bottom: 20px;">
        <h3>Recent leads</h3>
        <?php if (empty($leads)): ?>
          <div class="empty muted">No submissions yet.</div>
        <?php else: ?>
          <table>
            <thead>
              <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Category</th>
                <th>Source</th>
                <th>Campaign / Click ID</th>
                <th>Company</th>
                <th>Created</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach (array_reverse($leads) as $lead): ?>
                <?php
                  $attrib = is_array($lead['attribution'] ?? null) ? $lead['attribution'] : [];
                  $utmSummary = trim(implode(' / ', array_filter([
                    $attrib['utm_source'] ?? '',
                    $attrib['utm_campaign'] ?? '',
                  ])));
                  $clickId = $attrib['gclid'] ?? $attrib['wbraid'] ?? $attrib['gbraid'] ?? $attrib['fbclid'] ?? '';
                ?>
                <tr>
                  <td><?= htmlspecialchars((string) ($lead['name'] ?? '')) ?></td>
                  <td><?= htmlspecialchars((string) ($lead['email'] ?? '')) ?></td>
                  <td><?= htmlspecialchars((string) ($lead['category'] ?? '')) ?></td>
                  <td><span class="source"><?= htmlspecialchars((string) ($lead['source'] ?? '')) ?></span></td>
                  <td class="muted">
                    <?= $utmSummary !== '' ? htmlspecialchars($utmSummary) : '—' ?>
                    <?php if ($clickId !== ''): ?>
                      <div style="font-size:11px;opacity:0.8;"><?= htmlspecialchars(substr((string) $clickId, 0, 22)) ?>…</div>
                    <?php endif; ?>
                  </td>
                  <td><?= htmlspecialchars((string) ($lead['company'] ?? '')) ?></td>
                  <td class="muted"><?= htmlspecialchars((string) ($lead['created_at'] ?? '')) ?></td>
                  <td>
                    <form class="delete-form" method="post" action="delete.php" onsubmit="return confirm('Delete this lead?');">
                      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(app_csrf_token()) ?>" />
                      <input type="hidden" name="id" value="<?= htmlspecialchars((string) ($lead['id'] ?? '')) ?>" />
                      <button class="delete-btn" type="submit">Delete</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </div>
    </div>
  </body>
</html>
