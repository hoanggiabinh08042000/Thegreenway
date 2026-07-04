<?php 
require_once 'config.php'; 
include 'includes/header.php'; 
?>

<?php
$hero_background_style = '';

try {
    $stmt_hero_bg = $pdo->query("SELECT * FROM hero_background_settings WHERE id = 1 AND status = 1");
    $hero_bg = $stmt_hero_bg->fetch();

    if ($hero_bg && !empty($hero_bg['background_image'])) {
        $bg_image = htmlspecialchars($hero_bg['background_image']);
        $bg_opacity = htmlspecialchars($hero_bg['overlay_opacity']);
        $bg_position = htmlspecialchars($hero_bg['background_position']);
        $bg_size = htmlspecialchars($hero_bg['background_size']);

        $hero_background_style = "
            background-image: linear-gradient(rgba(255,255,255,{$bg_opacity}), rgba(255,255,255,{$bg_opacity})), url('{$bg_image}');
            background-size: {$bg_size};
            background-position: {$bg_position};
            background-repeat: no-repeat;
        ";
    }
} catch (PDOException $e) {
    $hero_background_style = '';
}

if (!function_exists('get_youtube_embed_url_public')) {
    function get_youtube_embed_url_public($url)
    {
        $url = trim($url);

        if ($url === '') {
            return '';
        }

        $video_id = '';

        if (preg_match('/youtube\.com\/watch\?v=([^&]+)/', $url, $matches)) {
            $video_id = $matches[1];
        } elseif (preg_match('/youtu\.be\/([^?&]+)/', $url, $matches)) {
            $video_id = $matches[1];
        } elseif (preg_match('/youtube\.com\/embed\/([^?&]+)/', $url, $matches)) {
            $video_id = $matches[1];
        } elseif (preg_match('/youtube\.com\/shorts\/([^?&]+)/', $url, $matches)) {
            $video_id = $matches[1];
        }

        if ($video_id === '') {
            return '';
        }

        return 'https://www.youtube.com/embed/' . htmlspecialchars($video_id);
    }
}
?>

<style>
    /* Làm nền phần Vì cộng đồng đậm hơn nhẹ */
    .community-section {
        background: linear-gradient(135deg, #e3efe7 0%, #d6e8dc 100%) !important;
    }

    /* Làm nền phần Hoạt động của chúng tôi đậm hơn nhẹ */
    .activities-section {
        background: linear-gradient(180deg, #e7f1ea 0%, #d8eadf 100%) !important;
    }

    /* Logo chính giữa: nền trắng, chỉ hiển thị hình logo */
    .center-circle {
        background: #ffffff !important;
        border-color: #ffffff !important;
    }

    .center-circle .inner-logo {
        width: 100% !important;
        height: 100% !important;
        background: #ffffff !important;
        border-radius: 50% !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
    }

    .center-circle .inner-logo img {
        object-fit: contain !important;
        margin: 0 !important;
    }

    .logo-text,
    .logo-subtext {
        display: none !important;
    }
</style>

<!-- ==============================================
     1. PHẦN HERO
     ============================================== -->
<section class="hero-section" style="<?php echo $hero_background_style; ?>">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-5 col-md-12 hero-text-box">
                <h1 class="hero-title">The Green Way</h1>
                <h2 class="hero-subtitle">Cùng nhau kiến tạo tương lai bền vững</h2>

                <p class="hero-description fw-bold">
                    The Green Way là hệ thống sản xuất và phân phối gồm các công ty thành viên đa lĩnh vực, hướng đến phát triển bền vững và kết nối toàn diện giữa sản xuất – phân phối – thương mại – dịch vụ.
                </p>

                <div class="hero-buttons d-flex gap-3">
                    <a href="#ecosystem" class="btn btn-discover">
                        Khám phá hệ thống <i class="fas fa-arrow-right ms-2"></i>
                    </a>

                    <a href="#about" class="btn btn-about-us">
                        Về chúng tôi <i class="far fa-play-circle ms-2"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-7 col-md-12 d-flex justify-content-center align-items-center">
                <div class="ecosystem-container">
                    <div class="center-circle shadow-lg">
                        <div class="inner-logo">
                            <img src="assets/icons/1778252967_logo.jpg" alt="Logo">
                        </div>
                    </div>

                    <div class="orbit">
                        <?php
                        try {
                            $stmt_orbit = $pdo->query("SELECT * FROM companies ORDER BY display_order ASC, id ASC");
                            $orbit_companies = $stmt_orbit->fetchAll();

                            $total_orbit = count($orbit_companies);

                            if ($total_orbit > 0) {
                                foreach ($orbit_companies as $index => $company) {
                                    $angle = round((360 / $total_orbit) * $index, 2);

                                    $company_name = !empty($company['name']) ? $company['name'] : 'Công ty';
                                    $company_icon = !empty($company['icon_url']) ? $company['icon_url'] : 'default-icon.png';
                                    $company_website = !empty($company['website_url']) ? $company['website_url'] : '#';
                                    ?>

                                    <div class="satellite" style="--angle: <?php echo $angle; ?>deg;">
                                        <a 
                                            href="<?php echo htmlspecialchars($company_website); ?>" 
                                            class="satellite-content shadow-sm text-decoration-none"
                                            <?php if ($company_website !== '#'): ?>
                                                target="_blank" rel="noopener noreferrer"
                                            <?php endif; ?>
                                        >
                                            <div class="sat-icon">
                                                <img 
                                                    src="assets/icons/<?php echo htmlspecialchars($company_icon); ?>" 
                                                    alt="<?php echo htmlspecialchars($company_name); ?>"
                                                >
                                            </div>

                                            <span class="satellite-label">
                                                <?php echo htmlspecialchars($company_name); ?>
                                            </span>
                                        </a>
                                    </div>

                                    <?php
                                }
                            } else {
                                echo "<div class='text-muted small'>Chưa có công ty</div>";
                            }
                        } catch (PDOException $e) {
                            echo "<div class='text-danger small'>Lỗi tải hệ sinh thái</div>";
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==============================================
     2. THỐNG KÊ
     ============================================== -->
<section class="container stats-section">
    <div class="stats-box shadow-lg">
        <div class="row g-0">
            <?php
            $stmt = $pdo->query("SELECT * FROM statistics LIMIT 6");

            if ($stmt->rowCount() > 0) {
                while ($row = $stmt->fetch()) {
                    $icon = !empty($row['icon_class']) ? $row['icon_class'] : 'fas fa-leaf';

                    echo "
                    <div class='col-lg-2 col-md-4 col-6 stat-col'>
                        <div class='stat-item'>
                            <div class='stat-icon'><i class='" . htmlspecialchars($icon) . "'></i></div>
                            <div class='stat-text'>
                                <h3 class='stat-value'>" . htmlspecialchars($row['value']) . "</h3>
                                <p class='stat-label'>" . htmlspecialchars($row['label']) . "</p>
                            </div>
                        </div>
                    </div>";
                }
            } else {
            ?>
                <div class="col-lg-2 col-md-4 col-6 stat-col">
                    <div class="stat-item">
                        <div class="stat-icon"><i class="fas fa-user"></i></div>
                        <div class="stat-text">
                            <h3 class="stat-value">12+</h3>
                            <p class="stat-label">Công ty thành viên</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-2 col-md-4 col-6 stat-col">
                    <div class="stat-item">
                        <div class="stat-icon"><i class="fas fa-users"></i></div>
                        <div class="stat-text">
                            <h3 class="stat-value">5.000+</h3>
                            <p class="stat-label">Nhân sự toàn hệ thống</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-2 col-md-4 col-6 stat-col">
                    <div class="stat-item">
                        <div class="stat-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <div class="stat-text">
                            <h3 class="stat-value">30+</h3>
                            <p class="stat-label">Tỉnh thành hoạt động</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-2 col-md-4 col-6 stat-col">
                    <div class="stat-item">
                        <div class="stat-icon"><i class="fas fa-user-check"></i></div>
                        <div class="stat-text">
                            <h3 class="stat-value">2M+</h3>
                            <p class="stat-label">Khách hàng tin tưởng</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-2 col-md-4 col-6 stat-col">
                    <div class="stat-item">
                        <div class="stat-icon"><i class="fas fa-seedling"></i></div>
                        <div class="stat-text">
                            <h3 class="stat-value">8+ năm</h3>
                            <p class="stat-label">Hình thành và phát triển</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-2 col-md-4 col-6 stat-col">
                    <div class="stat-item">
                        <div class="stat-icon"><i class="fas fa-leaf"></i></div>
                        <div class="stat-text">
                            <h3 class="stat-value">1</h3>
                            <p class="stat-label">Tầm nhìn chung</p>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</section>

<!-- ==============================================
     3. HÀNH TRÌNH PHÁT TRIỂN
     ============================================== -->
<section class="container journey-section" id="journey">
    <div class="row align-items-end mb-4 journey-header">
        <div class="col-md-8 text-center text-md-start mb-3 mb-md-0">
            <p class="text-uppercase subtitle mb-1">Hành trình phát triển</p>
            <h2 class="title mb-0">Từ khởi đầu đến hệ thống công ty vững mạnh</h2>
        </div>
    </div>

    <div class="timeline-container">
        <div class="row g-3">
            <?php
            try {
                $stmt_journey = $pdo->query("
                    SELECT * 
                    FROM journeys 
                    WHERE status = 1 
                    ORDER BY display_order ASC, id ASC
                ");

                $journey_items = $stmt_journey->fetchAll();

                if (!empty($journey_items)) {
                    foreach ($journey_items as $item) {
                        $image_url = !empty($item['image_url']) 
                            ? $item['image_url'] 
                            : 'assets/images/journey/default.jpg';
                        ?>

                        <div class="col-lg-2 col-md-4 col-sm-6 timeline-item">
                            <div class="timeline-year">
                                <?php echo htmlspecialchars($item['year_label']); ?>
                            </div>

                            <div class="timeline-dot"></div>

                            <div class="timeline-card">
                                <img 
                                    src="<?php echo htmlspecialchars($image_url); ?>" 
                                    alt="<?php echo htmlspecialchars($item['year_label']); ?>"
                                >

                                <div class="card-body">
                                    <h6>
                                        <?php echo htmlspecialchars($item['title']); ?>
                                    </h6>

                                    <p>
                                        <?php echo htmlspecialchars($item['description']); ?>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <?php
                    }
                } else {
                    echo "
                    <div class='col-12 text-center py-4'>
                        <p class='text-muted mb-0'>Chưa có dữ liệu hành trình phát triển.</p>
                    </div>";
                }
            } catch (PDOException $e) {
                echo "
                <div class='col-12'>
                    <div class='alert alert-danger'>Lỗi tải dữ liệu hành trình phát triển.</div>
                </div>";
            }
            ?>
        </div>
    </div>
</section>

<!-- ==============================================
     4. HỆ SINH THÁI
     ============================================== -->
<section class="container my-5" id="ecosystem">
    <h2 class="text-center mb-5 fw-bold" style="color: #004d31;">Hệ thống thành viên</h2>

    <div class="row g-4">
        <?php
        $stmt = $pdo->query("SELECT * FROM companies ORDER BY display_order ASC");

        while ($company = $stmt->fetch()) {
            include 'includes/companies_card.php';
        }
        ?>
    </div>
</section>

<!-- ==============================================
     5. CHIẾN LƯỢC PHÁT TRIỂN
     ============================================== -->
<section class="strategy-section">
    <div class="container text-center">
        <p class="strategy-title">Chiến lược phát triển</p>  

        <div class="row row-cols-1 row-cols-md-3 row-cols-lg-5 g-4 mt-2">
            <div class="col strategy-col">
                <div class="strategy-item">
                    <div class="strategy-icon"><i class="fas fa-network-wired"></i></div>
                    <h5>Kết nối</h5>
                    <p>Kết nối nguồn lực, con người và công nghệ giữa các công ty thành viên.</p>
                </div>
            </div>

            <div class="col strategy-col">
                <div class="strategy-item">
                    <div class="strategy-icon"><i class="far fa-lightbulb"></i></div>
                    <h5>Đổi mới</h5>
                    <p>Không ngừng đổi mới để tạo ra sản phẩm, dịch vụ chất lượng và khác biệt.</p>
                </div>
            </div>

            <div class="col strategy-col">
                <div class="strategy-item">
                    <div class="strategy-icon"><i class="fas fa-leaf"></i></div>
                    <h5>Bền vững</h5>
                    <p>Phát triển bền vững hài hòa giữa lợi ích doanh nghiệp, xã hội và môi trường.</p>
                </div>
            </div>

            <div class="col strategy-col">
                <div class="strategy-item">
                    <div class="strategy-icon"><i class="fas fa-users"></i></div>
                    <h5>Cộng hưởng</h5>
                    <p>Cộng hưởng sức mạnh của hệ sinh thái để phục vụ khách hàng tốt hơn.</p>
                </div>
            </div>

            <div class="col strategy-col">
                <div class="strategy-item">
                    <div class="strategy-icon"><i class="fas fa-globe"></i></div>
                    <h5>Lan tỏa</h5>
                    <p>Lan tỏa giá trị tốt đẹp đến cộng đồng và đóng góp cho sự phát triển chung.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==============================================
     6. VÌ CỘNG ĐỒNG
     ============================================== -->
<section class="community-section">
    <div class="container">
        <?php
        try {
            $stmt_com_section = $pdo->query("SELECT * FROM community_section WHERE id = 1");
            $community_section = $stmt_com_section->fetch();

            if (!$community_section) {
                $community_section = [
                    'subtitle' => 'Vì cộng đồng',
                    'title' => 'Chúng tôi phát triển – Cộng đồng phát triển',
                    'description' => 'The Green Way luôn đặt cộng đồng làm trung tâm trong mọi hoạt động. Chúng tôi cam kết đóng góp tích cực cho xã hội thông qua các chương trình thiết thực.',
                    'button_text' => 'Xem các hoạt động cộng đồng',
                    'button_url' => '#'
                ];
            }

            $stmt_com_items = $pdo->query("
                SELECT * 
                FROM community_items 
                WHERE status = 1 
                ORDER BY display_order ASC, id ASC
            ");

            $community_items = $stmt_com_items->fetchAll();

        } catch (PDOException $e) {
            $community_section = [
                'subtitle' => 'Vì cộng đồng',
                'title' => 'Chúng tôi phát triển – Cộng đồng phát triển',
                'description' => 'The Green Way luôn đặt cộng đồng làm trung tâm trong mọi hoạt động.',
                'button_text' => 'Xem các hoạt động cộng đồng',
                'button_url' => '#'
            ];

            $community_items = [];
        }
        ?>

        <div class="row align-items-center">
            <div class="col-lg-4 mb-4 mb-lg-0 pr-lg-5">
                <p class="com-subtitle">
                    <?php echo htmlspecialchars($community_section['subtitle']); ?>
                </p>

                <h2 class="com-title">
                    <?php echo htmlspecialchars($community_section['title']); ?>
                </h2>

                <p class="com-desc">
                    <?php echo nl2br(htmlspecialchars($community_section['description'])); ?>
                </p>

                <?php if (!empty($community_section['button_text'])): ?>
                    <a 
                        href="<?php echo htmlspecialchars($community_section['button_url'] ?: '#'); ?>" 
                        class="btn btn-success rounded-pill px-4 py-2" 
                        style="background-color: #004d31; border: none;"
                    >
                        <?php echo htmlspecialchars($community_section['button_text']); ?>
                        <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                <?php endif; ?>
            </div>
            
            <div class="col-lg-8">
                <div class="row scroll-row g-3">
                    <?php if (!empty($community_items)): ?>
                        <?php foreach ($community_items as $item): ?>
                            <?php
                            $image_url = !empty($item['image_url']) 
                                ? $item['image_url'] 
                                : 'assets/images/community/default.jpg';
                            ?>

                            <div class="col-10 col-sm-6 col-md-4 col-lg-3">
                                <div class="com-card">
                                    <img 
                                        src="<?php echo htmlspecialchars($image_url); ?>" 
                                        alt="<?php echo htmlspecialchars($item['title']); ?>"
                                    >

                                    <h6>
                                        <?php echo htmlspecialchars($item['title']); ?>
                                    </h6>

                                    <p>
                                        <?php echo htmlspecialchars($item['description']); ?>
                                    </p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-12">
                            <p class="text-muted mb-0">
                                Chưa có hoạt động cộng đồng nào.
                            </p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==============================================
     7. TIN TỨC NỔI BẬT
     ============================================== -->
<section class="news-section">
    <div class="container">
        <div class="row align-items-end news-header">
            <div class="col-md-8 text-center text-md-start mb-3 mb-md-0">
                <p class="subtitle mb-1">Tin tức nổi bật</p>
                <h2 class="title mb-0">Cập nhật những hoạt động mới nhất</h2>
            </div>

            <div class="col-md-4 text-center text-md-end">
                <a href="news.php" class="btn btn-outline-secondary rounded-pill px-4">
                    Xem tất cả tin tức <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>

        <div class="row g-4">
            <?php
            try {
                $stmt_featured_news = $pdo->query("
                    SELECT id, title, summary, image_url, publish_date 
                    FROM news 
                    WHERE is_featured = 1 
                    ORDER BY publish_date DESC, id DESC 
                    LIMIT 4
                ");

                $featured_news = $stmt_featured_news->fetchAll();

                if (!empty($featured_news)) {
                    foreach ($featured_news as $news) {
                        $image_url = !empty($news['image_url']) 
                            ? $news['image_url'] 
                            : 'assets/images/news/default.jpg';

                        $formatted_date = !empty($news['publish_date']) 
                            ? date('d/m/Y', strtotime($news['publish_date'])) 
                            : 'Chưa có ngày';
                        ?>

                        <div class="col-lg-3 col-md-6">
                            <div class="news-card">
                                <img 
                                    src="<?php echo htmlspecialchars($image_url); ?>" 
                                    alt="<?php echo htmlspecialchars($news['title']); ?>"
                                >

                                <div class="card-body">
                                    <span class="news-date">
                                        <?php echo $formatted_date; ?>
                                    </span>

                                    <h6 class="news-title">
                                        <?php echo htmlspecialchars($news['title']); ?>
                                    </h6>

                                    <?php if (!empty($news['summary'])): ?>
                                        <p class="text-muted" style="font-size: 13px; margin-bottom: 15px; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                                            <?php echo htmlspecialchars($news['summary']); ?>
                                        </p>
                                    <?php endif; ?>

                                    <a 
                                        href="news_detail.php?id=<?php echo (int)$news['id']; ?>" 
                                        class="news-link"
                                    >
                                        Xem chi tiết &rarr;
                                    </a>
                                </div>
                            </div>
                        </div>

                        <?php
                    }
                } else {
                    echo "
                    <div class='col-12 text-center py-4'>
                        <p class='text-muted mb-0'>Chưa có tin tức nổi bật nào.</p>
                    </div>";
                }
            } catch (PDOException $e) {
                echo "
                <div class='col-12'>
                    <div class='alert alert-danger'>Lỗi tải tin tức nổi bật.</div>
                </div>";
            }
            ?>
        </div>
    </div>
</section>

<!-- ==============================================
     8. HOẠT ĐỘNG CỦA CHÚNG TÔI
     ============================================== -->
<style>
    .activities-section {
        padding: 80px 0;
        background: linear-gradient(180deg, #e7f1ea 0%, #d8eadf 100%) !important;
    }

    .activities-header {
        margin-bottom: 35px;
    }

    .activities-subtitle {
        color: #90c340;
        text-transform: uppercase;
        font-weight: 800;
        letter-spacing: 1px;
        font-size: 14px;
    }

    .activities-title {
        color: #004d31;
        font-size: 34px;
        font-weight: 800;
    }

    .activity-card {
        height: 100%;
        background: #ffffff;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 12px 30px rgba(0, 77, 49, 0.08);
        transition: all 0.3s ease;
    }

    .activity-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 18px 42px rgba(0, 77, 49, 0.14);
    }

    .activity-video {
        position: relative;
        width: 100%;
        padding-top: 56.25%;
        background: #000;
    }

    .activity-video iframe {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        border: 0;
    }

    .activity-body {
        padding: 22px;
    }

    .activity-body h5 {
        color: #004d31;
        font-size: 18px;
        font-weight: 800;
        margin-bottom: 10px;
        line-height: 1.4;
    }

    .activity-body p {
        color: #6b746f;
        font-size: 14px;
        line-height: 1.7;
        margin-bottom: 0;
    }

    @media (max-width: 767px) {
        .activities-section {
            padding: 55px 0;
        }

        .activities-title {
            font-size: 28px;
        }
    }
</style>

<section class="activities-section">
    <div class="container">
        <div class="row align-items-end activities-header">
            <div class="col-md-8 text-center text-md-start mb-3 mb-md-0">
                <p class="activities-subtitle mb-1">Hoạt động của chúng tôi</p>
                <h2 class="activities-title mb-0">Những khoảnh khắc nổi bật từ The Green Way</h2>
            </div>
        </div>

        <div class="row g-4">
            <?php
            try {
                $stmt_activities = $pdo->query("
                    SELECT * 
                    FROM activities 
                    WHERE status = 1 
                    ORDER BY display_order ASC, id DESC 
                    LIMIT 6
                ");

                $activities = $stmt_activities->fetchAll();

                if (!empty($activities)) {
                    foreach ($activities as $activity) {
                        $embed_url = get_youtube_embed_url_public($activity['youtube_url']);

                        if ($embed_url === '') {
                            continue;
                        }
                        ?>

                        <div class="col-lg-4 col-md-6">
                            <div class="activity-card">
                                <div class="activity-video">
                                    <iframe 
                                        src="<?php echo $embed_url; ?>" 
                                        title="<?php echo htmlspecialchars($activity['title']); ?>"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                        allowfullscreen
                                    ></iframe>
                                </div>

                                <div class="activity-body">
                                    <h5>
                                        <?php echo htmlspecialchars($activity['title']); ?>
                                    </h5>

                                    <?php if (!empty($activity['description'])): ?>
                                        <p>
                                            <?php echo htmlspecialchars($activity['description']); ?>
                                        </p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <?php
                    }
                } else {
                    echo "
                    <div class='col-12 text-center py-4'>
                        <p class='text-muted mb-0'>Chưa có video hoạt động nào.</p>
                    </div>";
                }
            } catch (PDOException $e) {
                echo "
                <div class='col-12'>
                    <div class='alert alert-danger'>Lỗi tải video hoạt động.</div>
                </div>";
            }
            ?>
        </div>
    </div>
</section>

<!-- ==============================================
     9. LIÊN HỆ
     ============================================== -->
<section class="container my-4 py-4" id="contact">
    <div class="row g-4 align-items-start">
        <div class="col-md-6">
            <h2 class="fw-bold text-success mb-3">Kết nối với chúng tôi</h2>

            <p class="mb-4">
                The Green Way luôn sẵn sàng lắng nghe và hỗ trợ bạn.
            </p>

            <ul class="list-unstyled contact-info-list">
                <li class="mb-3 d-flex">
                    <i class="fa fa-map-marker-alt text-success me-3 mt-1"></i>

                    <div>
                        <strong>Địa chỉ trụ sở:</strong>
                        <div class="text-muted">
                            P.702A, Tầng 7, Tòa nhà Centre Point, 106 Nguyễn Văn Trỗi, Phường Phú Nhuận, TP. Hồ Chí Minh
                        </div>
                    </div>
                </li>

                <li class="mb-3 d-flex">
                    <i class="fa fa-building text-success me-3 mt-1"></i>

                    <div>
                        <strong>Địa chỉ văn phòng:</strong>
                        <div class="text-muted">
                            629 Nguyễn Kiệm, Phường Đức Nhuận, TP. Hồ Chí Minh
                        </div>
                    </div>
                </li>

                <li class="mb-3 d-flex">
                    <i class="fa fa-phone text-success me-3 mt-1"></i>

                    <div>
                        <strong>Hotline:</strong>
                        <div class="text-muted">
                            0937 336 601
                        </div>
                    </div>
                </li>

                <li class="mb-3 d-flex">
                    <i class="fa fa-envelope text-success me-3 mt-1"></i>

                    <div>
                        <strong>Email:</strong>
                        <div class="text-muted">
                            info@thegreenway.vn
                        </div>
                    </div>
                </li>

                <li class="mb-3 d-flex">
                    <i class="fa fa-clock text-success me-3 mt-1"></i>

                    <div>
                        <strong>Thời gian làm việc:</strong>
                        <div class="text-muted">
                            Thứ 2 - Thứ 7: 08:00 - 17:30
                        </div>
                    </div>
                </li>
            </ul>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-4 contact-form-card">
                <?php if(isset($_GET['status'])): ?>
                    <?php if($_GET['status'] == 'success'): ?>
                        <div class="alert alert-success p-2 small">
                            Cảm ơn bạn! Lời nhắn đã được gửi thành công.
                        </div>
                    <?php else: ?>
                        <div class="alert alert-danger p-2 small">
                            Có lỗi xảy ra, vui lòng thử lại sau.
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                <form action="send_contact.php" method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <input 
                                type="text" 
                                name="fullname" 
                                class="form-control form-control-sm" 
                                placeholder="Họ và tên" 
                                required
                            >
                        </div>

                        <div class="col-md-6 mb-2">
                            <input 
                                type="email" 
                                name="email" 
                                class="form-control form-control-sm" 
                                placeholder="Email" 
                                required
                            >
                        </div>
                    </div>

                    <div class="mb-2">
                        <input 
                            type="text" 
                            name="phone" 
                            class="form-control form-control-sm" 
                            placeholder="Số điện thoại"
                        >
                    </div>

                    <div class="mb-2">
                        <input 
                            type="text" 
                            name="subject" 
                            class="form-control form-control-sm" 
                            placeholder="Tiêu đề"
                        >
                    </div>

                    <div class="mb-2">
                        <textarea 
                            name="message" 
                            class="form-control form-control-sm" 
                            rows="3" 
                            placeholder="Lời nhắn của bạn..." 
                            required
                        ></textarea>
                    </div>

                    <button type="submit" class="btn btn-success px-4 py-2 fw-bold w-100">
                        GỬI LỜI NHẮN NGAY
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>