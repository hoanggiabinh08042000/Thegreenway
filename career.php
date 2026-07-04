<?php 
require_once 'config.php'; 
$page_title = "Tuyển dụng - The Green Way";
include 'includes/header.php'; 
?>

<section class="career-banner text-center py-5" style="background: linear-gradient(rgba(0,77,49,0.8), rgba(0,77,49,0.8)), url('assets/images/career-bg.jpg') center/cover; color: white;">
    <div class="container">
        <h1 class="fw-bold display-4">Gia Nhập Đội Ngũ</h1>
        <p class="lead">Cùng The Green Way xây dựng sự nghiệp bền vững và ý nghĩa</p>
    </div>
</section>

<section class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold" style="color: #004d31;">Cơ Hội Nghề Nghiệp</h2>
        <div class="mx-auto" style="width: 80px; height: 3px; background: #90c340;"></div>
    </div>

    <div class="row g-4">
        <?php
        try {
            $stmt = $pdo->query("
                SELECT * 
                FROM careers 
                WHERE status = 1 
                ORDER BY deadline ASC, id DESC
            ");

            if ($stmt->rowCount() > 0) {
                while ($job = $stmt->fetch()) {
                    ?>
                    <div class="col-md-12">
                        <div class="card border-0 shadow-sm p-4 hover-up" style="transition: 0.3s; border-left: 5px solid #004d31 !important;">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <h4 class="fw-bold" style="color: #004d31;">
                                        <?php echo htmlspecialchars($job['title']); ?>
                                    </h4>

                                    <div class="d-flex flex-wrap gap-3 mt-2">
                                        <span class="text-muted">
                                            <i class="fas fa-map-marker-alt me-1"></i>
                                            <?php echo htmlspecialchars($job['location']); ?>
                                        </span>

                                        <span class="text-muted">
                                            <i class="fas fa-briefcase me-1"></i>
                                            <?php echo htmlspecialchars($job['job_type']); ?>
                                        </span>

                                        <span class="text-muted">
                                            <i class="fas fa-money-bill-wave me-1"></i>
                                            <?php echo htmlspecialchars($job['salary']); ?>
                                        </span>

                                        <span class="text-danger">
                                            <i class="fas fa-calendar-alt me-1"></i>
                                            Hạn nộp: <?php echo date('d/m/Y', strtotime($job['deadline'])); ?>
                                        </span>
                                    </div>

                                    <?php if (!empty($job['description'])): ?>
                                        <p class="text-muted mt-3 mb-0" style="line-height: 1.7;">
                                            <?php echo nl2br(htmlspecialchars($job['description'])); ?>
                                        </p>
                                    <?php endif; ?>
                                </div>

                                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                    <a 
                                        href="contact.php" 
                                        class="btn btn-success px-4 rounded-pill fw-bold" 
                                        style="background-color: #004d31; border: none;"
                                    >
                                        Ứng tuyển ngay
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo "<div class='text-center py-5'><p class='text-muted'>Hiện chưa có vị trí nào đang tuyển dụng. Vui lòng quay lại sau!</p></div>";
            }
        } catch (PDOException $e) {
            echo "<div class='alert alert-danger'>Lỗi kết nối dữ liệu.</div>";
        }
        ?>
    </div>
</section>

<style>
.hover-up:hover { 
    transform: translateY(-5px); 
    box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; 
}
</style>

<?php include 'includes/footer.php'; ?>