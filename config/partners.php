<?php
declare(strict_types=1);

/**
 * Central partner & campaign registry.
 *
 * Adding a new partner here + dropping pages/<slug>.php automatically wires:
 * - Public route: /<slug>/
 * - Partner directory: /partners/
 * - XML sitemap: /sitemap.xml
 * - Admin dashboard links & referral link manager: /admin/ & /admin/links.php
 * - Outbound redirector: /go.php?page=<slug>&product=<product-slug>
 */
function site_partners(): array
{
    return [
        'refnow' => [
            'name' => 'RefNow',
            'slug' => 'refnow',
            'path' => '/?page=refnow',
            'url' => site_page_url('refnow'),
            'view' => SITE_ROOT . '/pages/refnow.php',
            'tagline' => 'Automated Word-of-Mouth Referral Engine',
            'category' => 'Referral & Retention',
            'active' => true,
            'show_in_partners' => true,
            'sitemap_priority' => '0.8',
            'lead_source' => 'refnow_bonus_vault',
            'default_offer_url' => 'https://jvz7.com/c/2943105/456459',
            'products' => [
                'ReferralNow Mega Bundle' => [
                    'Referral Link' => 'https://jvz7.com/c/2943105/456459',
                ],
                'ReferralNow Premium' => [
                    'Referral Link' => 'https://jvz7.com/c/2943105/456459',
                ],
                'ReferralNow Bundle (Split Pay)' => [
                    'Referral Link' => 'https://jvz7.com/c/2943105/456459',
                ],
                'ReferralNow Bundle' => [
                    'Referral Link' => 'https://jvz7.com/c/2943105/456459',
                ],
            ],
        ],
        'rockettoons' => [
            'name' => 'Rocket Toons',
            'slug' => 'rockettoons',
            'path' => '/?page=rockettoons',
            'url' => site_page_url('rockettoons'),
            'view' => SITE_ROOT . '/pages/rockettoons.php',
            'tagline' => 'AI Cartoon & Animated Video Creator',
            'category' => 'AI Video & Creative',
            'active' => true,
            'show_in_partners' => true,
            'sitemap_priority' => '0.8',
            'lead_source' => 'mercurie_rockettoons_bonus',
            'bonus_redirect_url' => 'https://jvz5.com/c/2943105/454025',
            'products' => [
                'RocketToons Commercial ($37)' => [
                    'Referral Link' => 'https://jvz5.com/c/2943105/454001',
                ],
                'RocketToons Complete Bundle ($347)' => [
                    'Referral Link' => 'https://jvz5.com/c/2943105/454025',
                ],
            ],
        ],
    ];
}

function site_active_partners(): array
{
    return array_filter(site_partners(), static fn (array $partner): bool => !empty($partner['active']));
}

function site_find_partner(string $slug): ?array
{
    $partners = site_active_partners();
    return $partners[$slug] ?? null;
}

/**
 * Resolve redirect URL for a lead source from partner registry (used by admin/submit.php fallback).
 */
function site_partner_redirect_for_source(string $source): string
{
    foreach (site_active_partners() as $partner) {
        if (($partner['lead_source'] ?? '') === $source && !empty($partner['bonus_redirect_url'])) {
            return (string) $partner['bonus_redirect_url'];
        }
    }
    return '';
}
