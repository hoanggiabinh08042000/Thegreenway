<?php
require_once 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM news WHERE id = ?");
$stmt->execute([$id]);
$news = $stmt->fetch();

if (!$news) {
    $page_title = "Không tìm thấy tin tức - The Green Way";
    include 'includes/header.php';
    ?>

    <section class="container py-5 text-center">
        <h1 class="fw-bold text-success">Không tìm thấy bài viết</h1>
        <p class="text-muted">Bài viết này không tồn tại hoặc đã bị xóa.</p>
        <a href="news.php" class="btn btn-success">Quay lại tin tức</a>
    </section>

    <?php
    include 'includes/footer.php';
    exit();
}

$page_title = $news['title'] . " - The Green Way";
include 'includes/header.php';

$image_url = !empty($news['image_url']) ? $news['image_url'] : 'assets/images/news/default.jpg';
$formatted_date = !empty($news['publish_date']) ? date('d/m/Y', strtotime($news['publish_date'])) : '';
?>

<section class="py-5" style="background-color: #f4f7f4;">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0">
                <li class="breadcrumb-item">
                    <a href="index.php" class="text-success text-decoration-none">Trang chủ</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="news.php" class="text-success text-decoration-none">Tin tức</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Chi tiết</li>
            </ol>
        </nav>

        <h1 class="fw-bold" style="color: #004d31;">
            <?php echo htmlspecialchars($news['title']); ?>
        </h1>

        <div class="d-flex flex-wrap gap-3 mt-3">
            <span class="badge bg-success">
                <?php echo htmlspecialchars($news['category'] ?? 'Sự kiện'); ?>
            </span>

            <?php if ($formatted_date): ?>
                <span class="text-muted">
                    <i class="fa fa-calendar-alt me-1"></i>
                    <?php echo $formatted_date; ?>
                </span>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <img 
                src="<?php echo htmlspecialchars($image_url); ?>" 
                alt="<?php echo htmlspecialchars($news['title']); ?>"
                class="img-fluid rounded-4 shadow-sm mb-4"
                style="width: 100%; max-height: 450px; object-fit: cover;"
            >

            <?php if (!empty($news['summary'])): ?>
                <p class="lead text-muted">
                    <?php echo htmlspecialchars($news['summary']); ?>
                </p>
            <?php endif; ?>

            <hr>

            <div class="news-content" style="line-height: 1.8; font-size: 16px;">
                <?php echo $news['content']; ?>
            </div>

            <div class="mt-5">
                <a href="news.php" class="btn btn-outline-success rounded-pill px-4">
                    &larr; Quay lại danh sách tin tức
                </a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>