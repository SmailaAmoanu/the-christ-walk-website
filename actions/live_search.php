<?php
require __DIR__ . '/../includes/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

$q = trim($_GET['q'] ?? '');
$scope = trim($_GET['scope'] ?? 'all');
if ($q === '' || mb_strlen($q) < 2) {
    echo json_encode(['items' => []]);
    exit;
}

$term = '%' . $q . '%';
$items = [];

if ($scope === 'all' || $scope === 'answers') {
    $answers = db_all(
        "SELECT title, slug, excerpt, category FROM answers WHERE status = 'published' AND (title LIKE ? OR excerpt LIKE ? OR body LIKE ? OR category LIKE ?) ORDER BY featured DESC, created_at DESC LIMIT 6",
        [$term, $term, $term, $term]
    );
    foreach ($answers as $row) {
        $items[] = [
            'type' => 'Bible Answer',
            'title' => $row['title'],
            'text' => strip_tags((string) $row['excerpt']),
            'url' => site_url('pages/answer.php?slug=' . urlencode($row['slug']) . '#article'),
            'meta' => $row['category'] ?: 'Bible Answer',
        ];
    }
}

if ($scope === 'all' || $scope === 'devotionals') {
    $devotionals = db_all(
        "SELECT title, slug, excerpt, category FROM devotionals WHERE status = 'published' AND (title LIKE ? OR excerpt LIKE ? OR body LIKE ? OR category LIKE ?) ORDER BY featured DESC, published_at DESC, created_at DESC LIMIT 6",
        [$term, $term, $term, $term]
    );
    foreach ($devotionals as $row) {
        $items[] = [
            'type' => 'Devotional',
            'title' => $row['title'],
            'text' => strip_tags((string) $row['excerpt']),
            'url' => site_url('pages/devotional.php?slug=' . urlencode($row['slug']) . '#article'),
            'meta' => $row['category'] ?: 'Devotional',
        ];
    }
}

if ($scope === 'all' || $scope === 'youth') {
    $youth = db_all(
        "SELECT title, slug, excerpt, audience FROM youth_posts WHERE status = 'published' AND (title LIKE ? OR excerpt LIKE ? OR body LIKE ? OR audience LIKE ?) ORDER BY featured DESC, created_at DESC LIMIT 6",
        [$term, $term, $term, $term]
    );
    foreach ($youth as $row) {
        $items[] = [
            'type' => 'Youth',
            'title' => $row['title'],
            'text' => strip_tags((string) $row['excerpt']),
            'url' => site_url('pages/youth-post.php?slug=' . urlencode($row['slug']) . '#article'),
            'meta' => $row['audience'] ?: 'Youth',
        ];
    }
}


if ($scope === 'all' || $scope === 'resources') {
    $resources = db_all(
        "SELECT title, slug, author, format_label, short_description FROM bible_resources WHERE status = 'published' AND (title LIKE ? OR author LIKE ? OR format_label LIKE ? OR short_description LIKE ? OR description LIKE ?) ORDER BY featured DESC, sort_order ASC, created_at DESC LIMIT 6",
        [$term, $term, $term, $term, $term]
    );
    foreach ($resources as $row) {
        $items[] = [
            'type' => 'Resource',
            'title' => $row['title'],
            'text' => strip_tags((string) $row['short_description']),
            'url' => site_url('pages/resources.php#resource-' . urlencode($row['slug'])),
            'meta' => trim(($row['format_label'] ?: 'Resource') . (!empty($row['author']) ? ' • ' . $row['author'] : '')),
        ];
    }
}

$items = array_slice($items, 0, 8);
echo json_encode(['items' => $items], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
