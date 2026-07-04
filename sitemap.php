<?php
require_once 'config.php';

header("Content-Type: application/xml; charset=utf-8");

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
$host = $_SERVER['HTTP_HOST'] ?? "localhost";

$script_dir = dirname($_SERVER['SCRIPT_NAME'] ?? '');
$script_dir = str_replace("\\", "/", $script_dir);
$script_dir = rtrim($script_dir, "/");

if ($script_dir === "/" || $script_dir === ".") {
    $script_dir = "";
}

$base_url = $protocol . "://" . $host . $script_dir;

function sitemap_url($url)
{
    return htmlspecialchars($url, ENT_XML1, 'UTF-8');
}

function sitemap_date($date = null)
{
    if (!empty($date) && strtotime($date)) {
        return date('Y-m-d', strtotime($date));
    }

    return date('Y-m-d');
}

$urls = [];

/* Trang tĩnh */
$static_pages = [
    [
        'loc' => $base_url . '/index.php',
        'priority' => '1.0',
        'changefreq' => 'weekly'
    ],
    [
        'loc' => $base_url . '/ecosystem.php',
        'priority' => '0.9',
        'changefreq' => 'weekly'
    ],
    [
        'loc' => $base_url . '/vision.php',
        'priority' => '0.8',
        'changefreq' => 'monthly'
    ],
    [
        'loc' => $base_url . '/strategy.php',
        'priority' => '0.8',
        'changefreq' => 'monthly'
    ],
    [
        'loc' => $base_url . '/news.php',
        'priority' => '0.9',
        'changefreq' => 'daily'
    ],
    [
        'loc' => $base_url . '/career.php',
        'priority' => '0.8',
        'changefreq' => 'weekly'
    ],
    [
        'loc' => $base_url . '/contact.php',
        'priority' => '0.7',
        'changefreq' => 'monthly'
    ]
];

foreach ($static_pages as $page) {
    $urls[] = [
        'loc' => $page['loc'],
        'lastmod' => date('Y-m-d'),
        'changefreq' => $page['changefreq'],
        'priority' => $page['priority']
    ];
}

/* Tin tức chi tiết */
try {
    $stmt_news = $pdo->query("
        SELECT id, publish_date, created_at 
        FROM news 
        ORDER BY publish_date DESC, id DESC
    ");

    $news_items = $stmt_news->fetchAll();

    foreach ($news_items as $news) {
        $lastmod = !empty($news['publish_date']) ? $news['publish_date'] : ($news['created_at'] ?? null);

        $urls[] = [
            'loc' => $base_url . '/news_detail.php?id=' . (int)$news['id'],
            'lastmod' => sitemap_date($lastmod),
            'changefreq' => 'monthly',
            'priority' => '0.7'
        ];
    }
} catch (PDOException $e) {
    // Nếu bảng news chưa có hoặc lỗi DB thì bỏ qua phần tin tức
}

/* Hoạt động video chi tiết */
try {
    $stmt_activities = $pdo->query("
        SELECT id, created_at, updated_at 
        FROM activities 
        WHERE status = 1 
        ORDER BY display_order ASC, id DESC
    ");

    $activities = $stmt_activities->fetchAll();

    foreach ($activities as $activity) {
        $lastmod = !empty($activity['updated_at']) ? $activity['updated_at'] : ($activity['created_at'] ?? null);

        $urls[] = [
            'loc' => $base_url . '/activity_detail.php?id=' . (int)$activity['id'],
            'lastmod' => sitemap_date($lastmod),
            'changefreq' => 'monthly',
            'priority' => '0.7'
        ];
    }
} catch (PDOException $e) {
    // Nếu bảng activities chưa có hoặc lỗi DB thì bỏ qua phần hoạt động
}

/* Tuyển dụng nếu có trang chi tiết job_detail.php */
if (file_exists(__DIR__ . '/job_detail.php')) {
    try {
        $stmt_jobs = $pdo->query("
            SELECT id, created_at 
            FROM careers 
            WHERE status = 1 
            ORDER BY id DESC
        ");

        $jobs = $stmt_jobs->fetchAll();

        foreach ($jobs as $job) {
            $urls[] = [
                'loc' => $base_url . '/job_detail.php?id=' . (int)$job['id'],
                'lastmod' => sitemap_date($job['created_at'] ?? null),
                'changefreq' => 'weekly',
                'priority' => '0.7'
            ];
        }
    } catch (PDOException $e) {
        // Nếu bảng careers chưa có hoặc lỗi DB thì bỏ qua
    }
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($urls as $url): ?>
    <url>
        <loc><?php echo sitemap_url($url['loc']); ?></loc>
        <lastmod><?php echo sitemap_url($url['lastmod']); ?></lastmod>
        <changefreq><?php echo sitemap_url($url['changefreq']); ?></changefreq>
        <priority><?php echo sitemap_url($url['priority']); ?></priority>
    </url>
<?php endforeach; ?>
</urlset>