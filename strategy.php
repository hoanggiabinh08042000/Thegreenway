<?php 
require_once 'config.php'; 
$page_title = "Chiến lược phát triển - The Green Way";
include 'includes/header.php'; 
?>

<section class="strategy-banner text-center py-5" style="background-color: #f4f7f4;">
    <div class="container">
        <h1 class="fw-bold" style="color: #004d31; font-size: 36px;">
            Chiến Lược Phát Triển
        </h1>

        <p class="text-muted">
            Định hướng tương lai - Kiến tạo giá trị bền vững cho cộng đồng và doanh nghiệp
        </p>

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center bg-transparent p-0">
                <li class="breadcrumb-item">
                    <a href="index.php" class="text-success text-decoration-none">
                        Trang chủ
                    </a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    Chiến lược
                </li>
            </ol>
        </nav>
    </div>
</section>

<style>
    .strategy-page-section {
        background-color: #004d31;
        color: white;
        padding: 80px 0 80px;
        position: relative;
        z-index: 1;
    }

    .strategy-icon { 
        width: 80px;
        height: 80px; 
        background-color: rgba(144, 195, 64, 0.15); 
        color: #90c340; 
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center; 
        font-size: 32px;
        margin: 0 auto 25px;
        transition: 0.3s;
    }

    .strategy-item {
        padding: 30px 15px;
        border-radius: 15px;
        transition: 0.3s;
        height: 100%;
        border: 1px solid rgba(255,255,255,0.05);
        background: rgba(255,255,255,0.02);
    }

    .strategy-item:hover {
        background: rgba(255,255,255,0.08);
        transform: translateY(-10px);
        border-color: rgba(144, 195, 64, 0.5);
    }

    .strategy-item:hover .strategy-icon {
        background-color: #90c340;
        color: white;
        transform: scale(1.1);
        box-shadow: 0 0 20px rgba(144, 195, 64, 0.4);
    }

    .strategy-item h5 {
        font-size: 18px;
        font-weight: 700;
        text-transform: uppercase;
        margin-bottom: 15px;
        color: #fff;
    }

    .strategy-item p {
        font-size: 14px;
        color: rgba(255,255,255,0.8);
        line-height: 1.6;
        margin-bottom: 0;
    }

    /* Tách nhẹ phần Chiến lược và Footer */
    .strategy-footer-separator {
        background-color: #ffffff;
        padding: 12px 0;
        position: relative;
        z-index: 2;
    }

    .strategy-footer-separator .separator-line {
        width: 90px;
        height: 4px;
        background-color: #90c340;
        border-radius: 99px;
        margin: 0 auto;
    }
</style>

<section class="strategy-page-section">
    <div class="container text-center">
        <div class="row justify-content-center g-4">
            <?php
            try {
                $stmt = $pdo->query("SELECT * FROM strategies ORDER BY display_order ASC, id DESC");
                
                if ($stmt->rowCount() > 0) {
                    while ($strat = $stmt->fetch()) {
                        echo '
                        <div class="col-lg-4 col-md-6">
                            <div class="strategy-item text-center">
                                <div class="strategy-icon">
                                    <i class="' . htmlspecialchars($strat['icon_class']) . '"></i>
                                </div>

                                <h5>' . htmlspecialchars($strat['title']) . '</h5>

                                <p>' . htmlspecialchars($strat['description']) . '</p>
                            </div>
                        </div>';
                    }
                } else {
                    echo "<div class='col-12'><p class='text-white'>Chưa có dữ liệu chiến lược.</p></div>";
                }
            } catch (PDOException $e) {
                echo "<div class='col-12'><div class='alert alert-danger'>Lỗi cơ sở dữ liệu: " . htmlspecialchars($e->getMessage()) . "</div></div>";
            }
            ?>
        </div>
    </div>
</section>

<div class="strategy-footer-separator">
    <div class="container">
        <div class="separator-line"></div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>