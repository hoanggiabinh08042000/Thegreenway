<?php 
require_once 'config.php'; 
$page_title = "Tin tức & Sự kiện - The Green Way";
include 'includes/header.php'; 
?>

<section class="news-banner text-center py-5" style="background-color: #f4f7f4;">
    <div class="container">
        <h1 class="fw-bold" style="color: #004d31; font-size: 36px;">Tin Tức & Sự Kiện</h1>
        <p class="text-muted">Cập nhật những hoạt động, dự án và thành tựu mới nhất từ Hệ sinh thái</p>

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center bg-transparent p-0">
                <li class="breadcrumb-item">
                    <a href="index.php" class="text-success text-decoration-none">Trang chủ</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Tin tức</li>
            </ol>
        </nav>
    </div>
</section>

<section class="news-section" style="padding: 60px 0; background-color: #fff;">
    <div class="container">
        <div class="row g-4">
            <?php
            try {
                $stmt = $pdo->query("
                    SELECT id, title, category, summary, image_url, publish_date 
                    FROM news 
                    ORDER BY publish_date DESC, id DESC
                ");
                
                if ($stmt->rowCount() > 0) {
                    while ($news = $stmt->fetch()) {
                        $formatted_date = !empty($news['publish_date']) 
                            ? date('d/m/Y', strtotime($news['publish_date'])) 
                            : 'Chưa có ngày';

                        $image_url = !empty($news['image_url']) 
                            ? $news['image_url'] 
                            : 'assets/images/news/default.jpg';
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

                                    <span class="badge bg-success mb-2">
                                        <?php echo htmlspecialchars($news['category'] ?? 'Sự kiện'); ?>
                                    </span>

                                    <h6 class="news-title">
                                        <?php echo htmlspecialchars($news['title']); ?>
                                    </h6>

                                    <p class="text-muted" style="font-size: 13px; margin-bottom: 15px; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                                        <?php echo htmlspecialchars($news['summary'] ?? ''); ?>
                                    </p>

                                    <a 
                                        href="news_detail.php?id=<?php echo (int)$news['id']; ?>" 
                                        class="news-link mt-auto"
                                    >
                                        Xem chi tiết &rarr;
                                    </a>
                                </div>
                            </div>
                        </div>

                        <?php
                    }
                } else {
                    echo "<div class='col-12 text-center py-5'><p class='text-muted'>Hiện chưa có bản tin nào được đăng.</p></div>";
                }
            } catch (PDOException $e) {
                echo "<div class='col-12'><div class='alert alert-danger'>Lỗi cơ sở dữ liệu.</div></div>";
            }
            ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>