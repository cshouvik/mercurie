<?php
declare(strict_types=1);

$partners = array_filter(
    site_active_partners(),
    static fn (array $partner): bool => !empty($partner['show_in_partners'])
);
?>
          <div class="partners-table-wrap">
            <table class="partners-table">
              <thead>
                <tr>
                  <th scope="col">Partner</th>
                  <th scope="col">Category</th>
                  <th scope="col">Overview</th>
                  <th scope="col">Website</th>
                </tr>
              </thead>
              <tbody>
<?php if (empty($partners)): ?>
                <tr>
                  <td colspan="4">No active partners listed yet.</td>
                </tr>
<?php else: ?>
<?php foreach ($partners as $partner): ?>
                <tr>
                  <td><strong><?= e($partner['name']) ?></strong></td>
                  <td><?= e($partner['category'] ?? 'Partner') ?></td>
                  <td><?= e($partner['tagline'] ?? '') ?></td>
                  <td><a href="<?= e($partner['url']) ?>">Visit <?= e($partner['name']) ?> →</a></td>
                </tr>
<?php endforeach; ?>
<?php endif; ?>
              </tbody>
            </table>
          </div>
