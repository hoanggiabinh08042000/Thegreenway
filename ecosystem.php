<?php 
require_once 'config.php'; 

$page_title = "Hệ sinh thái - The Green Way";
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
?>

<section class="hero-section" style="<?php echo $hero_background_style; ?>">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-5 col-md-12 hero-text-box">
                <h1 class="hero-title">The Green Way</h1>
                <h2 class="hero-subtitle">Cùng nhau kiến tạo tương lai bền vững</h2>
                <p class="hero-description">
                   The Green Way là hệ thống sản xuất và phân phối gồm các công ty thành viên đa lĩnh vực, hướng đến phát triển bền vững và kết nối toàn diện giữa sản xuất – phân phối – thương mại – dịch vụ.
                </p>

                <div class="hero-buttons d-flex gap-3">
                    <a href="#ecosystem-list" class="btn btn-discover">
                        Khám phá hệ sinh thái <i class="fas fa-arrow-right ms-2"></i>
                    </a>

                    <a href="index.php#about" class="btn btn-about-us">
                        Về chúng tôi <i class="far fa-play-circle ms-2"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-7 col-md-12 d-flex justify-content-center align-items-center">
                <div class="ecosystem-container">
                    <div class="center-circle shadow-lg">
                        <div class="inner-logo">
                            <img src="assets/icons/1778252967_logo.jpg" alt="Logo">
                            <div class="logo-text">THE GREEN WAY</div>
                            <div class="logo-subtext">TOGETHER FOR A BETTER FUTURE</div>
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

<div class="container">
    <hr style="border: none; height: 3px; background-color: #004d31; opacity: 0.8; margin: 20px auto 0; border-radius: 5px;">
</div>

<section class="container py-5" id="ecosystem-list">
    <h2 class="text-center mb-5 fw-bold" style="color: #004d31;">Hệ thống thành viên</h2>

    <div class="row g-4">
        <?php
        try {
            $stmt = $pdo->query("SELECT * FROM companies ORDER BY display_order ASC, id ASC");
            
            if ($stmt->rowCount() > 0) {
                while ($company = $stmt->fetch()) {
                    include 'includes/companies_card.php';
                }
            } else {
                echo "<div class='col-12 text-center py-5'><p class='text-muted'>Hiện chưa có dữ liệu hệ sinh thái.</p></div>";
            }
        } catch (PDOException $e) {
            echo "<div class='col-12'><div class='alert alert-danger'>Lỗi kết nối dữ liệu: " . htmlspecialchars($e->getMessage()) . "</div></div>";
        }
        ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>