<?php
/**
 * XML sitemap for search engines, served at /sitemap.xml (see .htaccess).
 * Lists every public page once, at its clean canonical URL, plus the
 * services, blog posts and events that are published in the database.
 * Left out on purpose: the admin panel, the "coming soon" Australia pages,
 * and alias files that only redirect elsewhere (pricing.php, project.php,
 * insight-resources.php, australia.php, appoinment.php).
 */
require_once __DIR__ . '/config/config.php';

$pages = [
    '',
    'about-us.php',
    'our-peoples.php',
    'our-service.php',
    'get-started.php',
    'contactus.php',
    'blog-list.php',
    'events.php',
    'privacy-policy.php',
    'terms-of-use.php',
    'nz/accounting/services.php',
    'nz/accounting/industries.php',
    'nz/accounting/why-us.php',
    'nz/accounting/how-it-works.php',
    'nz/accounting/pricing.php',
    'nz/accounting/faqs.php',
    'nz/accounting/client-stories.php',
    'nz/accounting/insights.php',
    'nz/accounting/contact.php',
    'nz/accounting-firm/services.php',
    'nz/accounting-firm/why-partner.php',
    'nz/accounting-firm/how-we-work.php',
    'nz/accounting-firm/technology.php',
    'nz/accounting-firm/case-studies.php',
    'nz/accounting-firm/faqs.php',
    'nz/accounting-firm/insights.php',
    'nz/accounting-firm/contact.php',
];

$urls = [];
foreach ($pages as $page) {
    $urls[] = ['loc' => site_url($page), 'lastmod' => null];
}

if ($pdo = db()) {
    $queries = [
        'service-details.php' => 'SELECT slug, NULL AS lastmod FROM services ORDER BY sort_order ASC, id ASC',
        'blog-details.php'    => "SELECT slug, updated_at AS lastmod FROM blog_posts WHERE status = 'published' ORDER BY created_at DESC",
        'events.php'          => "SELECT slug, updated_at AS lastmod FROM events WHERE status = 'published' ORDER BY event_date DESC",
    ];
    foreach ($queries as $page => $sql) {
        try {
            foreach ($pdo->query($sql) as $row) {
                if (($row['slug'] ?? '') === '') {
                    continue;
                }
                $urls[] = [
                    'loc'     => site_url($page . '?slug=' . urlencode($row['slug'])),
                    'lastmod' => $row['lastmod'] ? date('Y-m-d', strtotime($row['lastmod'])) : null,
                ];
            }
        } catch (Throwable $e) {
            // Table missing on this install: skip it rather than break the sitemap.
        }
    }
}

header('Content-Type: application/xml; charset=UTF-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $url) {
    echo "  <url>\n";
    echo '    <loc>' . htmlspecialchars($url['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</loc>\n";
    if ($url['lastmod']) {
        echo '    <lastmod>' . $url['lastmod'] . "</lastmod>\n";
    }
    echo "  </url>\n";
}
echo "</urlset>\n";
