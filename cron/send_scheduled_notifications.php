<?php
require __DIR__ . '/../includes/bootstrap.php';

$pdo = db();
if (!$pdo) {
    exit('Database unavailable.');
}

$subscribers = db_all('SELECT * FROM subscribers WHERE is_active = 1 AND frequency IN (?, ?)', ['daily', 'weekly']);
$now = new DateTimeImmutable('now');
$processedCount = 0;
$sentCount = 0;
foreach ($subscribers as $subscriber) {
    $processedCount++;
    $last = !empty($subscriber['last_digest_sent_at']) ? new DateTimeImmutable($subscriber['last_digest_sent_at']) : new DateTimeImmutable($subscriber['confirmed_at'] ?? $subscriber['created_at'] ?? 'now');
    $diffSeconds = $now->getTimestamp() - $last->getTimestamp();
    $required = $subscriber['frequency'] === 'weekly' ? 604800 : 86400;
    if ($diffSeconds < $required) {
        continue;
    }

    $topics = parse_subscriber_topics($subscriber['topics'] ?? '');
    $items = collect_digest_posts($topics, $last->format('Y-m-d H:i:s'));
    if (!$items) {
        $pdo->prepare('UPDATE subscribers SET last_digest_sent_at = NOW() WHERE id = ?')->execute([$subscriber['id']]);
        continue;
    }

    $links = subscriber_manage_links($subscriber['token']);
    $bodyHtml = '<p>Here is your latest update from The Christ Walk.</p><div style="margin-top:18px;">';
    foreach ($items as $item) {
        $bodyHtml .= '<div style="padding:14px 0;border-bottom:1px solid #e7dcc9;">'
            . '<div style="font-size:13px;color:#254b88;font-weight:700;margin-bottom:6px;">' . esc($item['topic']) . '</div>'
            . '<div style="font-size:18px;font-weight:700;color:#17335e;margin-bottom:6px;">' . esc($item['title']) . '</div>'
            . '<p style="margin:0 0 10px;">' . esc(plain_text_preview($item['excerpt'], 180)) . '</p>'
            . '<a href="' . esc(absolute_url($item['path'])) . '" style="color:#254b88;text-decoration:none;font-weight:700;">Read more</a>'
            . '</div>';
    }
    $bodyHtml .= '</div><p style="margin-top:20px;"><a href="' . esc($links['manage']) . '" style="color:#254b88;">Manage your preferences</a> or <a href="' . esc($links['unsubscribe']) . '" style="color:#254b88;">unsubscribe</a>.</p>';

    if (send_html_email($subscriber['email'], 'Your ' . ucfirst($subscriber['frequency']) . ' update from The Christ Walk', notification_email_shell('Your latest ministry update', $bodyHtml))) {
        $sentCount++;
    }
    $pdo->prepare('UPDATE subscribers SET last_digest_sent_at = NOW() WHERE id = ?')->execute([$subscriber['id']]);
}

echo 'Processed ' . $processedCount . ' subscriber(s); sent ' . $sentCount . ' digest email(s).';
