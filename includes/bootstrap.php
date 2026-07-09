<?php
session_start();

if (!headers_sent()) {
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Cache-Control: post-check=0, pre-check=0', false);
    header('Pragma: no-cache');
    header('Expires: 0');
}

define('BASE_PATH', dirname(__DIR__));
define('SITE_NAME', 'The Christ Walk');

function db(): ?PDO
{
    static $pdo = false;
    if ($pdo !== false) {
        return $pdo;
    }

    $config = require BASE_PATH . '/config/db.php';
    if (empty($config['host']) || str_contains($config['dbname'], 'YOUR_DATABASE')) {
        $pdo = null;
        return $pdo;
    }

    try {
        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', $config['host'], $config['dbname'], $config['charset'] ?? 'utf8mb4');
        $pdo = new PDO($dsn, $config['username'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    } catch (Throwable $e) {
        $pdo = null;
    }

    return $pdo;
}

function esc(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function site_url(string $path = ''): string
{
    return '/' . ltrim($path, '/');
}

function asset_url(string $path = ''): string
{
    $fullPath = BASE_PATH . '/' . ltrim($path, '/');
    $version = is_file($fullPath) ? (string) filemtime($fullPath) : (string) time();
    return site_url($path) . '?v=' . rawurlencode($version);
}

function media_url(string $path = ''): string
{
    $path = trim($path);
    if ($path === '') {
        return '';
    }

    if (preg_match('#^(https?:)?//#i', $path) || str_starts_with($path, 'data:')) {
        return $path;
    }

    $cleanPath = ltrim($path, '/');
    $fullPath = BASE_PATH . '/' . $cleanPath;
    if (is_file($fullPath)) {
        return site_url($cleanPath) . '?v=' . rawurlencode((string) filemtime($fullPath));
    }

    return site_url($cleanPath);
}

function default_logo_path(): string
{
    if (is_file(BASE_PATH . '/assets/images/logo.png')) {
        return 'assets/images/logo.png';
    }
    return '';
}

function default_favicon_path(): string
{
    if (is_file(BASE_PATH . '/assets/images/favicon.png')) {
        return 'assets/images/favicon.png';
    }
    if (is_file(BASE_PATH . '/assets/images/favicon.ico')) {
        return 'assets/images/favicon.ico';
    }
    return '';
}

function redirect_to(string $path): void
{
    header('Location: ' . site_url($path));
    exit;
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    if (empty($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function fetch_settings(): array
{
    static $settings = null;
    if ($settings !== null) {
        return $settings;
    }

    $defaults = [
        'hero_eyebrow' => 'Welcome to The Christ Walk',
        'hero_title' => 'A quiet, beautiful place to meet the truth of God with an open heart.',
        'hero_text' => 'Come in and take your time. Read a Bible answer. Sit with a devotional. Send a prayer request. Share a testimony. Whether you are strong in faith or simply trying to find your footing again, you are welcome here.',
        'hero_note_title' => 'Start here',
        'hero_note_text' => 'You can begin with Jesus, salvation, prayer, faith, or everyday Christian living.',
        'hero_image' => 'assets/images/hero-home-large.png',
        'hero_badge_one' => 'Bible answers',
        'hero_badge_two' => 'Daily devotionals',
        'hero_badge_three' => 'Prayer support',
        'home_intro_title' => 'A place that speaks clearly and receives people kindly',
        'home_intro_text' => 'The Christ Walk was built for people who need truth without noise, warmth without confusion, and a place that feels ready to walk with them one step at a time.',
        'home_card_one_title' => 'Bible answers that make sense',
        'home_card_one_text' => 'Questions matter. We answer them carefully so people can leave with more light than when they came.',
        'home_card_two_title' => 'Devotionals for real days',
        'home_card_two_text' => 'Some days need encouragement. Some need correction. Some simply need a steady reminder that God is near.',
        'home_card_three_title' => 'A place to be prayed for',
        'home_card_three_text' => 'Prayer requests, testimonies, and thoughtful follow up help this site feel like ministry and not only a page on the internet.',
        'home_feature_title' => 'Start with what you need today',
        'home_feature_text' => 'You do not have to read everything at once. Begin with the part that meets you where you are.',
        'about_text' => 'The Christ Walk exists to help people know Jesus Christ, trust the Word of God, grow in prayer, and live with a faith that is sincere, steady, and practical.',
        'mission_text' => 'We want to share the love of Christ in a way that is biblical, welcoming, and useful for everyday life.',
        'footer_note' => 'A warm place for Bible answers, prayer, devotionals, and honest encouragement.',
        'social_facebook' => 'https://facebook.com/',
        'social_youtube' => 'https://youtube.com/',
        'social_instagram' => 'https://instagram.com/',
        'social_tiktok' => 'https://tiktok.com/',
        'contact_email' => 'official@christwalk.blog',
        'notification_email' => 'official@christwalk.blog',
        'contact_phone' => '+233 24 663 5752',
        'site_public_url' => '',
        'subscribe_title' => 'Stay connected',
        'subscribe_text' => 'Receive devotionals, Bible answers, and ministry updates by email.',
        'cta_title' => 'Need prayer or looking for an answer',
        'cta_text' => 'You can send a prayer request, ask a Bible question, or simply keep reading at your own pace.',
        'teens_hero_title' => 'A place for teens and children to grow with joy, truth, and confidence in God.',
        'teens_hero_text' => 'This page is for younger hearts and the families who care for them. It brings simple teaching, gentle encouragement, and words that are easier to carry into school, friendships, prayer, and daily life.',
        'teens_intro_title' => 'Faith should feel close enough to live',
        'teens_intro_text' => 'Young people do not only need rules. They need truth, examples, prayer, and words that help them see that God cares about their fears, choices, friendships, identity, and future.',
        'teens_note_title' => 'What you will find here',
        'teens_note_text' => 'Short readings, Bible help, and encouragement for teens, children, and families walking with them.',
    ];

    $pdo = db();
    if (!$pdo) {
        $settings = $defaults;
        return $settings;
    }

    $rows = $pdo->query('SELECT setting_key, setting_value FROM site_settings')->fetchAll();
    $stored = [];
    foreach ($rows as $row) {
        $stored[$row['setting_key']] = $row['setting_value'];
    }
    $settings = array_merge($defaults, $stored);
    return $settings;
}

function setting(string $key, string $fallback = ''): string
{
    $settings = fetch_settings();
    return $settings[$key] ?? $fallback;
}

function db_all(string $sql, array $params = []): array
{
    $pdo = db();
    if (!$pdo) return [];
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function db_one(string $sql, array $params = []): ?array
{
    $rows = db_all($sql, $params);
    return $rows[0] ?? null;
}

function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/i', '-', $text);
    return trim($text, '-') ?: 'item';
}

function answer_categories(): array
{
    return ['Salvation', 'Prayer', 'Faith', 'Christian Living', 'New Believers', 'Bible Study'];
}

function youth_categories(): array
{
    return ['Teens', 'Children', 'Family'];
}

function public_answers(int $limit = 50): array
{
    return db_all('SELECT * FROM answers WHERE status = ? ORDER BY featured DESC, created_at DESC LIMIT ' . (int)$limit, ['published']);
}

function public_devotionals(int $limit = 50): array
{
    return db_all('SELECT * FROM devotionals WHERE status = ? ORDER BY featured DESC, published_at DESC, created_at DESC LIMIT ' . (int)$limit, ['published']);
}

function featured_answers(int $limit = 6): array
{
    return db_all('SELECT * FROM answers WHERE status = ? ORDER BY featured DESC, created_at DESC LIMIT ' . (int)$limit, ['published']);
}

function featured_devotionals(int $limit = 3): array
{
    return db_all('SELECT * FROM devotionals WHERE status = ? ORDER BY featured DESC, published_at DESC, created_at DESC LIMIT ' . (int)$limit, ['published']);
}

function public_testimonies(int $limit = 3): array
{
    return db_all('SELECT * FROM testimony_submissions WHERE is_public = 1 ORDER BY created_at DESC LIMIT ' . (int)$limit);
}

function youth_posts(?string $audience = null, int $limit = 12): array
{
    $sql = 'SELECT * FROM youth_posts WHERE status = ?';
    $params = ['published'];
    if ($audience) {
        $sql .= ' AND audience = ?';
        $params[] = $audience;
    }
    $sql .= ' ORDER BY featured DESC, created_at DESC LIMIT ' . (int)$limit;
    return db_all($sql, $params);
}

function notification_emails(): array
{
    $raw = trim((string)(setting('notification_email') ?: setting('contact_email')));
    if ($raw === '') {
        return [];
    }

    $parts = preg_split('/[;,\s]+/', $raw) ?: [];
    $emails = [];
    foreach ($parts as $email) {
        $email = trim($email);
        if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emails[strtolower($email)] = $email;
        }
    }

    return array_values($emails);
}

function notify_submission(string $kind, array $data): bool
{
    $emails = notification_emails();
    if (!$emails) {
        return false;
    }

    $primaryTo = array_shift($emails);
    $siteName = 'The Christ Walk';
    $fromEmail = trim((string)setting('contact_email'));
    if ($fromEmail === '' || !filter_var($fromEmail, FILTER_VALIDATE_EMAIL)) {
        $fromEmail = $primaryTo;
    }

    $subject = '[' . $siteName . '] New ' . $kind;

    $lines = [
        'A new ' . strtolower($kind) . ' has been received.',
        '',
    ];

    foreach ($data as $label => $value) {
        $value = trim((string)$value);
        if ($value === '') {
            continue;
        }
        $lines[] = $label . ': ' . $value;
    }

    $lines[] = '';
    $lines[] = 'This message was sent from your website forms.';
    $body = implode("\r\n", $lines);

    $headers = [
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'From: ' . $siteName . ' <' . $fromEmail . '>',
    ];

    if ($emails) {
        $headers[] = 'Bcc: ' . implode(', ', $emails);
    }

    foreach (['Email', 'Sender Email'] as $replyKey) {
        if (!empty($data[$replyKey]) && filter_var($data[$replyKey], FILTER_VALIDATE_EMAIL)) {
            $headers[] = 'Reply-To: ' . $data[$replyKey];
            break;
        }
    }

    return @mail($primaryTo, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, implode("\r\n", $headers));
}


function form_success_url(string $type = 'message', string $return = ''): string
{
    $query = ['type' => $type];
    if ($return !== '') {
        $query['return'] = $return;
    }
    return site_url('pages/form-success.php?' . http_build_query($query));
}

function plain_text_preview(string $text, int $limit = 180): string
{
    $text = html_entity_decode(strip_tags((string) $text), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $text = preg_replace('/\s+/u', ' ', trim($text));
    if ($text === null) {
        $text = '';
    }
    if ($text === '') {
        return '';
    }
    if (function_exists('mb_strlen') && function_exists('mb_substr')) {
        if (mb_strlen($text) > $limit) {
            return rtrim(mb_substr($text, 0, $limit - 1)) . '…';
        }
        return $text;
    }
    if (strlen($text) > $limit) {
        return rtrim(substr($text, 0, $limit - 1)) . '…';
    }
    return $text;
}

function default_post_image(string $type, ?string $audience = null): string
{
    $type = strtolower($type);
    $audience = strtolower((string) $audience);

    if ($type === 'youth') {
        if ($audience === 'children') {
            return 'assets/images/youth-children-card.png';
        }
        if ($audience === 'family') {
            return 'assets/images/youth-family-card.png';
        }
        return 'assets/images/youth-teens-card.png';
    }

    if ($type === 'devotional') {
        return 'assets/images/devotional-default.png';
    }

    if ($type === 'answer') {
        return 'assets/images/answer-card-default.png';
    }

    return 'assets/images/home-feature.png';
}

function upload_image_file(string $fieldName, string $fallback = '', ?string $existingPath = null): string
{
    if (empty($_FILES[$fieldName]['name']) || !is_uploaded_file($_FILES[$fieldName]['tmp_name'])) {
        return trim((string) ($existingPath ?: $fallback));
    }

    $ext = strtolower(pathinfo((string) $_FILES[$fieldName]['name'], PATHINFO_EXTENSION));
    $allowed = ['png', 'jpg', 'jpeg', 'webp'];
    if (!in_array($ext, $allowed, true)) {
        return trim((string) ($existingPath ?: $fallback));
    }

    $uploadDir = BASE_PATH . '/assets/uploads';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0775, true);
    }

    $filename = date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
    $target = $uploadDir . '/' . $filename;

    if (!move_uploaded_file($_FILES[$fieldName]['tmp_name'], $target)) {
        return trim((string) ($existingPath ?: $fallback));
    }

    return 'assets/uploads/' . $filename;
}

function answers_support_images(): bool
{
    static $supported = null;
    if ($supported !== null) {
        return $supported;
    }

    $pdo = db();
    if (!$pdo) {
        $supported = false;
        return $supported;
    }

    try {
        $stmt = $pdo->query("SHOW COLUMNS FROM answers LIKE 'cover_image'");
        $supported = (bool) $stmt->fetch();
    } catch (Throwable $e) {
        $supported = false;
    }

    return $supported;
}


function table_exists(string $table): bool
{
    $pdo = db();
    if (!$pdo) {
        return false;
    }
    if (!preg_match('/^[A-Za-z0-9_]+$/', $table)) {
        return false;
    }

    static $cache = [];
    if (array_key_exists($table, $cache)) {
        return $cache[$table];
    }

    try {
        $stmt = $pdo->query("SHOW TABLES LIKE " . $pdo->quote($table));
        $cache[$table] = (bool) $stmt->fetchColumn();
    } catch (Throwable $e) {
        $cache[$table] = false;
    }

    return $cache[$table];
}

function ensure_published_timestamp_column(string $table): bool
{
    static $cache = [];
    if (array_key_exists($table, $cache)) {
        return $cache[$table];
    }

    $pdo = db();
    if (!$pdo) {
        $cache[$table] = false;
        return false;
    }

    try {
        $stmt = $pdo->query("SHOW COLUMNS FROM `{$table}` LIKE 'published_at'");
        $cache[$table] = (bool) $stmt->fetch();
    } catch (Throwable $e) {
        $cache[$table] = false;
    }

    return $cache[$table];
}


function absolute_url(string $path = ''): string
{
    $configured = trim(setting('site_public_url'));
    if ($configured !== '') {
        return rtrim($configured, '/') . '/' . ltrim($path, '/');
    }

    $host = $_SERVER['HTTP_HOST'] ?? '';
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    if ($host !== '') {
        return $scheme . '://' . $host . '/' . ltrim($path, '/');
    }

    return site_url($path);
}

function subscriber_topic_options(): array
{
    return [
        'devotionals' => 'Devotionals',
        'answers' => 'Bible Answers',
        'youth' => 'Teens and Youth',
        'resources' => 'Resources',
    ];
}

function subscriber_frequency_options(): array
{
    return [
        'immediate' => 'Immediately',
        'daily' => 'Daily digest',
        'weekly' => 'Weekly digest',
    ];
}

function normalize_subscriber_topics(array $topics): array
{
    $allowed = array_keys(subscriber_topic_options());
    $clean = array_values(array_intersect($allowed, array_map('strval', $topics)));
    return $clean ?: $allowed;
}

function parse_subscriber_topics(?string $topics): array
{
    if (!$topics) {
        return array_keys(subscriber_topic_options());
    }
    $decoded = json_decode($topics, true);
    if (!is_array($decoded)) {
        return array_keys(subscriber_topic_options());
    }
    return normalize_subscriber_topics($decoded);
}

function subscriber_manage_links(string $token): array
{
    return [
        'manage' => absolute_url('pages/subscription-preferences.php?token=' . urlencode($token)),
        'unsubscribe' => absolute_url('pages/subscription-preferences.php?token=' . urlencode($token) . '&action=unsubscribe'),
    ];
}

function send_html_email(string $to, string $subject, string $html, ?string $replyTo = null): bool
{
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
        return false;
    }

    $fromEmail = trim(setting('contact_email'));
    if ($fromEmail === '' || !filter_var($fromEmail, FILTER_VALIDATE_EMAIL)) {
        $fromEmail = 'no-reply@' . preg_replace('/^www\./', '', ($_SERVER['HTTP_HOST'] ?? 'localhost'));
    }

    $headers = [
        'MIME-Version: 1.0',
        'Content-Type: text/html; charset=UTF-8',
        'From: The Christ Walk <' . $fromEmail . '>',
    ];
    if ($replyTo && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
        $headers[] = 'Reply-To: ' . $replyTo;
    }

    return @mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $html, implode("
", $headers));
}

function notification_email_shell(string $headline, string $bodyHtml): string
{
    $siteUrl = absolute_url();
    $contactEmail = setting('contact_email');
    $contactPhone = setting('contact_phone');
    $logoPath = default_logo_path();
    $faviconPath = default_favicon_path();
    $logoUrl = $logoPath !== '' ? absolute_url($logoPath) : '';
    $faviconUrl = $faviconPath !== '' ? absolute_url($faviconPath) : '';

    $brandVisual = '';
    if ($logoUrl !== '') {
        $brandVisual = '<img src="' . esc($logoUrl) . '" alt="The Christ Walk" style="display:block;max-width:220px;max-height:56px;height:auto;width:auto;">';
    } elseif ($faviconUrl !== '') {
        $brandVisual = '<img src="' . esc($faviconUrl) . '" alt="The Christ Walk" style="display:block;width:44px;height:44px;border-radius:12px;">';
    } else {
        $brandVisual = '<div style="font-size:22px;font-weight:700;letter-spacing:.2px;">The Christ Walk</div>';
    }

    $footerLinks = '<a href="' . esc($siteUrl) . '" style="color:#254b88;text-decoration:none;">Visit website</a>';
    if ($contactEmail) {
        $footerLinks .= ' &nbsp;•&nbsp; <a href="mailto:' . esc($contactEmail) . '" style="color:#254b88;text-decoration:none;">Contact us</a>';
    }
    $footerLinks .= ' &nbsp;•&nbsp; <a href="' . esc($siteUrl) . 'pages/subscription-preferences.php" style="color:#254b88;text-decoration:none;">Manage subscription</a>';

    return '
    <div style="margin:0;padding:0;background:#f6f1e8;font-family:Arial,Helvetica,sans-serif;color:#1f2733;">
      <div style="max-width:680px;margin:0 auto;padding:28px 14px;">
        <div style="background:#ffffff;border:1px solid #e7dcc9;border-radius:24px;overflow:hidden;box-shadow:0 14px 40px rgba(22,38,66,.08);">
          <div style="padding:24px 26px;background:linear-gradient(135deg,#17335e,#254b88);color:#ffffff;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
              <tr>
                <td style="vertical-align:middle;">' . $brandVisual . '</td>
              </tr>
            </table>
            <div style="font-size:13px;opacity:.9;margin-top:10px;">Biblical truth, prayer, and steady encouragement</div>
          </div>
          <div style="padding:28px 26px;line-height:1.7;">
            <h2 style="margin:0 0 14px;font-size:24px;line-height:1.3;color:#17335e;">' . esc($headline) . '</h2>
            ' . $bodyHtml . '
          </div>
          <div style="padding:18px 26px;border-top:1px solid #e7dcc9;background:#fbf7ef;font-size:13px;color:#5c6777;line-height:1.7;">
            <div style="font-weight:700;color:#17335e;margin-bottom:4px;">The Christ Walk</div>
            <div style="margin-bottom:6px;">' . $footerLinks . '</div>
            <div><a href="' . esc($siteUrl) . '" style="color:#254b88;text-decoration:none;">' . esc($siteUrl) . '</a>' . ($contactPhone ? ' &nbsp;•&nbsp; ' . esc($contactPhone) : '') . '</div>
          </div>
        </div>
      </div>
    </div>';
}

function send_subscription_welcome_email(array $subscriber): bool
{
    $topics = parse_subscriber_topics($subscriber['topics'] ?? '');
    $topicLabels = array_map(fn($key) => subscriber_topic_options()[$key] ?? $key, $topics);
    $frequencyLabel = subscriber_frequency_options()[$subscriber['frequency'] ?? 'immediate'] ?? 'Immediately';
    $links = subscriber_manage_links($subscriber['token']);

    $bodyHtml = '<p>Thank you for subscribing to updates from The Christ Walk.</p>'
        . '<p>You will receive notifications for <strong>' . esc(implode(', ', $topicLabels)) . '</strong> on a <strong>' . esc($frequencyLabel) . '</strong> basis.</p>'
        . '<p style="margin:22px 0;">'
        . '<a href="' . esc($links['manage']) . '" style="display:inline-block;padding:11px 18px;border-radius:14px;background:#17335e;color:#ffffff;text-decoration:none;font-weight:700;margin-right:10px;">Manage Preferences</a>'
        . '<a href="' . esc($links['unsubscribe']) . '" style="display:inline-block;padding:11px 18px;border-radius:14px;background:#f1e6d1;color:#17335e;text-decoration:none;font-weight:700;">Unsubscribe</a>'
        . '</p>'
        . '<p>You can adjust your preferences at any time using the links above.</p>';

    return send_html_email($subscriber['email'], 'Welcome to The Christ Walk updates', notification_email_shell('Your subscription is active', $bodyHtml));
}

function send_new_post_notifications(string $topic, string $title, string $excerpt, string $path): void
{
    $pdo = db();
    if (!$pdo) {
        return;
    }

    $subscribers = db_all('SELECT * FROM subscribers WHERE is_active = 1 AND frequency = ?', ['immediate']);
    foreach ($subscribers as $subscriber) {
        $topics = parse_subscriber_topics($subscriber['topics'] ?? '');
        if (!in_array($topic, $topics, true)) {
            continue;
        }
        $links = subscriber_manage_links($subscriber['token']);
        $bodyHtml = '<p>A new post has just been published on The Christ Walk.</p>'
            . '<h3 style="margin:18px 0 10px;font-size:20px;color:#17335e;">' . esc($title) . '</h3>'
            . '<p>' . esc(plain_text_preview($excerpt, 210)) . '</p>'
            . '<p style="margin:22px 0;">'
            . '<a href="' . esc(absolute_url($path)) . '" style="display:inline-block;padding:11px 18px;border-radius:14px;background:#17335e;color:#ffffff;text-decoration:none;font-weight:700;margin-right:10px;">Read now</a>'
            . '<a href="' . esc($links['manage']) . '" style="display:inline-block;padding:11px 18px;border-radius:14px;background:#f1e6d1;color:#17335e;text-decoration:none;font-weight:700;">Manage preferences</a>'
            . '</p>'
            . '<p style="font-size:13px;color:#5c6777;">To unsubscribe, use <a href="' . esc($links['unsubscribe']) . '" style="color:#254b88;">this link</a>.</p>';
        send_html_email($subscriber['email'], 'New on The Christ Walk: ' . $title, notification_email_shell($title, $bodyHtml));
    }
}

function collect_digest_posts(array $topics, string $since): array
{
    $items = [];
    if (in_array('devotionals', $topics, true)) {
        foreach (db_all('SELECT title, slug, excerpt, published_at, created_at FROM devotionals WHERE status = ? AND COALESCE(published_at, created_at) >= ? ORDER BY COALESCE(published_at, created_at) DESC', ['published', $since]) as $row) {
            $items[] = ['topic' => 'Devotional', 'title' => $row['title'], 'excerpt' => $row['excerpt'], 'path' => 'pages/devotional.php?slug=' . urlencode($row['slug']) . '#article', 'time' => $row['published_at'] ?: $row['created_at']];
        }
    }
    if (in_array('answers', $topics, true)) {
        $sql = ensure_published_timestamp_column('answers')
            ? 'SELECT title, slug, excerpt, published_at, created_at FROM answers WHERE status = ? AND COALESCE(published_at, created_at) >= ? ORDER BY COALESCE(published_at, created_at) DESC'
            : 'SELECT title, slug, excerpt, created_at, created_at AS published_at FROM answers WHERE status = ? AND created_at >= ? ORDER BY created_at DESC';
        foreach (db_all($sql, ['published', $since]) as $row) {
            $items[] = ['topic' => 'Bible Answer', 'title' => $row['title'], 'excerpt' => $row['excerpt'], 'path' => 'pages/answer.php?slug=' . urlencode($row['slug']) . '#article', 'time' => $row['published_at'] ?: $row['created_at']];
        }
    }
    if (in_array('youth', $topics, true)) {
        $sql = ensure_published_timestamp_column('youth_posts')
            ? 'SELECT title, excerpt, audience, slug, published_at, created_at FROM youth_posts WHERE status = ? AND COALESCE(published_at, created_at) >= ? ORDER BY COALESCE(published_at, created_at) DESC'
            : 'SELECT title, excerpt, audience, slug, created_at, created_at AS published_at FROM youth_posts WHERE status = ? AND created_at >= ? ORDER BY created_at DESC';
        foreach (db_all($sql, ['published', $since]) as $row) {
            $items[] = ['topic' => 'Youth', 'title' => $row['title'], 'excerpt' => $row['excerpt'], 'path' => 'pages/youth-post.php?slug=' . urlencode($row['slug']) . '#article', 'time' => $row['published_at'] ?: $row['created_at']];
        }
    }
    if (in_array('resources', $topics, true)) {
        $sql = ensure_published_timestamp_column('bible_resources')
            ? 'SELECT title, slug, short_description AS excerpt, published_at, created_at FROM bible_resources WHERE status = ? AND COALESCE(published_at, created_at) >= ? ORDER BY COALESCE(published_at, created_at) DESC'
            : 'SELECT title, slug, short_description AS excerpt, created_at, created_at AS published_at FROM bible_resources WHERE status = ? AND created_at >= ? ORDER BY created_at DESC';
        foreach (db_all($sql, ['published', $since]) as $row) {
            $items[] = ['topic' => 'Resource', 'title' => $row['title'], 'excerpt' => $row['excerpt'], 'path' => 'pages/resources.php#posts', 'time' => $row['published_at'] ?: $row['created_at']];
        }
    }
    usort($items, fn($a, $b) => strcmp((string)($b['time'] ?? ''), (string)($a['time'] ?? '')));
    return $items;
}
function sanitize_rich_html(string $html): string
{
    $html = trim($html);
    if ($html === '') {
        return '';
    }

    if (!class_exists('DOMDocument')) {
        return basic_safe_html($html);
    }

    $allowedTags = ['p', 'br', 'strong', 'b', 'em', 'i', 'u', 'ol', 'ul', 'li', 'blockquote', 'h2', 'h3', 'h4', 'a'];
    $allowedAttrs = [
        'a' => ['href', 'target', 'rel'],
    ];

    libxml_use_internal_errors(true);
    $doc = new DOMDocument('1.0', 'UTF-8');
    $loaded = $doc->loadHTML('<?xml encoding="utf-8" ?><div id="cw-root">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
    if (!$loaded) {
        return basic_safe_html($html);
    }
    $xpath = new DOMXPath($doc);

    foreach ($xpath->query('//*') as $node) {
        if (!$node instanceof DOMElement) {
            continue;
        }

        $tag = strtolower($node->tagName);
        if (!in_array($tag, $allowedTags, true)) {
            $children = [];
            foreach ($node->childNodes as $child) {
                $children[] = $child;
            }
            foreach ($children as $child) {
                $node->parentNode?->insertBefore($child, $node);
            }
            $node->parentNode?->removeChild($node);
            continue;
        }

        $remove = [];
        foreach ($node->attributes as $attr) {
            $name = strtolower($attr->nodeName);
            $value = $attr->nodeValue;
            $keep = in_array($name, $allowedAttrs[$tag] ?? [], true);
            if (!$keep || preg_match('/^on/i', $name) || stripos($value, 'javascript:') !== false) {
                $remove[] = $name;
            }
        }
        foreach ($remove as $name) {
            $node->removeAttribute($name);
        }

        if ($tag === 'a') {
            $href = trim($node->getAttribute('href'));
            if ($href === '' || (!preg_match('#^(https?:|mailto:|tel:|/)#i', $href) && !str_starts_with($href, '#'))) {
                $node->setAttribute('href', '#');
            }
            if ($node->getAttribute('target') === '_blank') {
                $node->setAttribute('rel', 'noopener noreferrer');
            }
        }
    }

    $root = $doc->getElementById('cw-root');
    if (!$root) {
        return basic_safe_html($html);
    }
    $clean = '';
    foreach ($root->childNodes as $child) {
        $clean .= $doc->saveHTML($child);
    }

    $clean = trim($clean);
    if ($clean === '') {
        return basic_safe_html($html);
    }

    return $clean;
}

function basic_safe_html(string $html): string
{
    $html = trim($html);
    if ($html === '') {
        return '';
    }

    $allowed = '<p><br><strong><b><em><i><u><ol><ul><li><blockquote><h2><h3><h4><a>';
    $clean = strip_tags($html, $allowed);
    $clean = preg_replace("/\son[a-z]+\s*=\s*(\"[^\"]*\"|'[^']*'|[^\s>]+)/i", '', $clean);
    $clean = preg_replace('/javascript\s*:/i', '', $clean);
    $clean = trim($clean);

    if ($clean === '') {
        return '';
    }

    return $clean;
}

function render_body(string $text): string
{
    $text = trim($text);
    if ($text === '') {
        return '';
    }

    if ($text !== strip_tags($text)) {
        return sanitize_rich_html($text);
    }

    $blocks = preg_split("/\R{2,}/", $text);
    $html = '';
    foreach ($blocks as $block) {
        $block = trim($block);
        if ($block === '') {
            continue;
        }
        if (preg_match('/^(?:[-*]\s.+(?:\R|$))+$/m', $block)) {
            $lines = preg_split("/\R+/", $block);
            $html .= '<ul>';
            foreach ($lines as $line) {
                $line = preg_replace('/^[-*]\s*/', '', trim($line));
                if ($line !== '') {
                    $html .= '<li>' . esc($line) . '</li>';
                }
            }
            $html .= '</ul>';
        } else {
            $html .= '<p>' . nl2br(esc($block)) . '</p>';
        }
    }
    return $html;
}
