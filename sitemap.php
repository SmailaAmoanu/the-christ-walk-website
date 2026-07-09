<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (!headers_sent()) {
    header('Content-Type: application/xml; charset=UTF-8');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
}

function xml_escape(string $value): string {
    return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
}

$urls = [];
$static = [
    ['', 'daily', null],
    ['pages/answers.php', 'weekly', null],
    ['pages/devotionals.php', 'weekly', null],
    ['pages/resources.php', 'weekly', null],
    ['pages/teens.php', 'weekly', null],
    ['pages/testimonies.php', 'monthly', null],
    ['pages/about.php', 'monthly', null],
    ['pages/contact.php', 'monthly', null],
    ['pages/subscribe.php', 'monthly', null],
];

foreach ($static as [$path, $changefreq, $lastmod]) {
    $urls[] = [
        'loc' => absolute_url($path),
        'changefreq' => $changefreq,
        'priority' => $path === '' ? '1.0' : '0.8',
        'lastmod' => $lastmod,
    ];
}

$pdo = db();
if ($pdo) {
    foreach (db_all("SELECT slug, created_at FROM answers WHERE status = 'published' ORDER BY created_at DESC") as $row) {
        $urls[] = [
            'loc' => absolute_url('pages/answer.php?slug=' . rawurlencode($row['slug'])),
            'changefreq' => 'monthly',
            'priority' => '0.7',
            'lastmod' => !empty($row['created_at']) ? date('c', strtotime($row['created_at'])) : null,
        ];
    }

    foreach (db_all("SELECT slug, published_at, created_at FROM devotionals WHERE status = 'published' ORDER BY COALESCE(published_at, created_at) DESC") as $row) {
        $last = $row['published_at'] ?: $row['created_at'];
        $urls[] = [
            'loc' => absolute_url('pages/devotional.php?slug=' . rawurlencode($row['slug'])),
            'changefreq' => 'monthly',
            'priority' => '0.8',
            'lastmod' => !empty($last) ? date('c', strtotime($last)) : null,
        ];
    }

    if (table_exists('youth_posts')) {
        foreach (db_all("SELECT id, created_at FROM youth_posts WHERE status = 'published' ORDER BY created_at DESC") as $row) {
            $urls[] = [
                'loc' => absolute_url('pages/teens.php#post-' . rawurlencode((string) $row['id'])),
                'changefreq' => 'monthly',
                'priority' => '0.6',
                'lastmod' => !empty($row['created_at']) ? date('c', strtotime($row['created_at'])) : null,
            ];
        }
    }

    if (table_exists('bible_resources')) {
        foreach (db_all("SELECT slug, created_at FROM bible_resources WHERE status = 'published' ORDER BY created_at DESC") as $row) {
            $urls[] = [
                'loc' => absolute_url('pages/resources.php#resource-' . rawurlencode($row['slug'])),
                'changefreq' => 'monthly',
                'priority' => '0.7',
                'lastmod' => !empty($row['created_at']) ? date('c', strtotime($row['created_at'])) : null,
            ];
        }
    }
}

echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($urls as $entry): ?>
  <url>
    <loc><?= xml_escape($entry['loc']) ?></loc>
    <?php if (!empty($entry['lastmod'])): ?><lastmod><?= xml_escape($entry['lastmod']) ?></lastmod><?php endif; ?>
    <changefreq><?= xml_escape($entry['changefreq']) ?></changefreq>
    <priority><?= xml_escape($entry['priority']) ?></priority>
  </url>
<?php endforeach; ?>
</urlset>
