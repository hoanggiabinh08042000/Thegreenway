<?php 
require_once 'config.php'; 

$page_title = "Tầm nhìn & Sứ mệnh - The Green Way";
include 'includes/header.php'; 

try {
    $stmt = $pdo->query("SELECT * FROM vision_mission WHERE id = 1");
    $visionData = $stmt->fetch();
    
    if (!$visionData) {
        $visionData = [
            'vision_text' => 'Đang cập nhật...',
            'mission_text' => 'Đang cập nhật...',
            'core_values' => 'Đang cập nhật...'
        ];
    }
} catch (PDOException $e) {
    $visionData = [
        'vision_text' => 'Đang cập nhật...',
        'mission_text' => 'Đang cập nhật...',
        'core_values' => 'Đang cập nhật...'
    ];
}

$core_values_raw = trim($visionData['core_values'] ?? '');
$core_values = preg_split('/\r\n|\r|\n/', $core_values_raw);
$core_values = array_filter(array_map('trim', $core_values));
?>

<style>
    .vision-hero {
        background: linear-gradient(135deg, #eaf3ed 0%, #ffffff 100%);
        padding: 80px 0 70px;
        position: relative;
        overflow: hidden;
    }

    .vision-hero::before {
        content: "";
        position: absolute;
        width: 280px;
        height: 280px;
        background: rgba(144, 195, 64, 0.16);
        border-radius: 50%;
        top: -120px;
        right: -80px;
    }

    .vision-hero::after {
        content: "";
        position: absolute;
        width: 180px;
        height: 180px;
        background: rgba(0, 77, 49, 0.08);
        border-radius: 50%;
        bottom: -70px;
        left: -60px;
    }

    .vision-hero .container {
        position: relative;
        z-index: 2;
    }

    .vision-hero h1 {
        color: #004d31;
        font-size: 42px;
        font-weight: 800;
        margin-bottom: 15px;
    }

    .vision-hero p {
        max-width: 680px;
        margin: 0 auto;
        color: #59635f;
        font-size: 16px;
        line-height: 1.7;
    }

    .vision-page {
        padding: 70px 0 80px;
        background-color: #ffffff;
    }

    .vm-card {
        height: 100%;
        border: none;
        border-radius: 24px;
        padding: 42px 35px;
        background: #ffffff;
        box-shadow: 0 14px 35px rgba(0, 77, 49, 0.08);
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .vm-card::before {
        content: "";
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        height: 6px;
        background: linear-gradient(90deg, #004d31, #90c340);
    }

    .vm-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 45px rgba(0, 77, 49, 0.14);
    }

    .vm-icon {
        width: 76px;
        height: 76px;
        border-radius: 50%;
        margin: 0 auto 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(144, 195, 64, 0.14);
        color: #004d31;
        font-size: 32px;
    }

    .vm-card h3 {
        color: #004d31;
        font-size: 26px;
        font-weight: 800;
        margin-bottom: 18px;
    }

    .vm-card p {
        color: #5d6863;
        font-size: 15.5px;
        line-height: 1.85;
        margin-bottom: 0;
    }

    .core-values-box {
        margin-top: 55px;
        border-radius: 28px;
        background: linear-gradient(135deg, #004d31 0%, #003b26 100%);
        padding: 55px 45px;
        color: #ffffff;
        box-shadow: 0 18px 45px rgba(0, 77, 49, 0.2);
        position: relative;
        overflow: hidden;
    }

    .core-values-box::before {
        content: "";
        position: absolute;
        width: 260px;
        height: 260px;
        background: rgba(144, 195, 64, 0.12);
        border-radius: 50%;
        right: -90px;
        top: -90px;
    }

    .core-values-box::after {
        content: "";
        position: absolute;
        width: 160px;
        height: 160px;
        background: rgba(255, 255, 255, 0.06);
        border-radius: 50%;
        left: -60px;
        bottom: -60px;
    }

    .core-values-content {
        position: relative;
        z-index: 2;
    }

    .core-values-title {
        color: #90c340;
        font-size: 30px;
        font-weight: 800;
        margin-bottom: 12px;
    }

    .core-values-desc {
        color: rgba(255, 255, 255, 0.78);
        max-width: 650px;
        margin: 0 auto 34px;
        line-height: 1.7;
    }

    .core-value-item {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 18px;
        padding: 18px 20px;
        height: 100%;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        transition: all 0.3s ease;
    }

    .core-value-item:hover {
        background: rgba(255, 255, 255, 0.14);
        transform: translateY(-5px);
    }

    .core-value-icon {
        min-width: 34px;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #90c340;
        color: #004d31;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        margin-top: 2px;
    }

    .core-value-text {
        color: #ffffff;
        font-weight: 600;
        line-height: 1.6;
        font-size: 15px;
    }

    @media (max-width: 991px) {
        .vision-hero {
            padding: 60px 0 55px;
        }

        .vision-hero h1 {
            font-size: 34px;
        }

        .vision-page {
            padding: 50px 0 60px;
        }

        .vm-card {
            padding: 35px 25px;
        }

        .core-values-box {
            padding: 40px 25px;
        }
    }
</style>

<section class="vision-hero text-center">
    <div class="container">
        <h1>Tầm Nhìn & Sứ Mệnh</h1>
        <p>
            Định hướng chiến lược và những giá trị cốt lõi giúp The Green Way phát triển bền vững,
            đồng hành cùng cộng đồng, doanh nghiệp và hệ thống thành viên.
        </p>
    </div>
</section>

<section class="vision-page">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="vm-card text-center">
                    <div class="vm-icon">
                        <i class="fas fa-eye"></i>
                    </div>

                    <h3>Tầm Nhìn</h3>

                    <p>
                        <?php echo nl2br(htmlspecialchars($visionData['vision_text'])); ?>
                    </p>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="vm-card text-center">
                    <div class="vm-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>

                    <h3>Sứ Mệnh</h3>

                    <p>
                        <?php echo nl2br(htmlspecialchars($visionData['mission_text'])); ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="core-values-box">
            <div class="core-values-content">
                <div class="text-center">
                    <h3 class="core-values-title">Giá Trị Cốt Lõi</h3>
                    <p class="core-values-desc">
                        Những nguyên tắc nền tảng định hướng mọi hoạt động, quyết định và hành trình phát triển của The Green Way.
                    </p>
                </div>

                <div class="row g-3">
                    <?php if (!empty($core_values)): ?>
                        <?php foreach ($core_values as $value): ?>
                            <div class="col-lg-4 col-md-6">
                                <div class="core-value-item">
                                    <div class="core-value-icon">
                                        <i class="fas fa-check"></i>
                                    </div>

                                    <div class="core-value-text">
                                        <?php echo htmlspecialchars($value); ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-12 text-center">
                            <p class="mb-0 text-white">Đang cập nhật giá trị cốt lõi...</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>