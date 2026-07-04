<?php 
require_once 'config.php'; 

$page_title = "Liên hệ - The Green Way";
include 'includes/header.php'; 

$contact = [
    'email' => 'info@thegreenway.vn',
    'working_hours' => 'Thứ 2 - Thứ 6: 08:00 - 17:30',
    'map_iframe' => ''
];

// Lấy thêm email, giờ làm việc, bản đồ từ DB nếu có
try {
    $stmt = $pdo->query("SELECT * FROM contact_info WHERE id = 1");
    $db_contact = $stmt->fetch();

    if ($db_contact) {
        if (!empty($db_contact['email'])) {
            $contact['email'] = $db_contact['email'];
        }

        if (!empty($db_contact['working_hours'])) {
            $contact['working_hours'] = $db_contact['working_hours'];
        }

        if (!empty($db_contact['map_iframe'])) {
            $contact['map_iframe'] = $db_contact['map_iframe'];
        }
    }
} catch (PDOException $e) {
    // Nếu lỗi DB thì dùng dữ liệu mặc định
}

$head_office_address = "P.702A, Tầng 7, Tòa nhà Centre Point, 106 Nguyễn Văn Trỗi, Phường Phú Nhuận, TP. Hồ Chí Minh";
$office_address = "629 Nguyễn Kiệm, Phường Đức Nhuận, TP. Hồ Chí Minh";
$hotline = "0937 336 601";
?>

<section class="py-5 text-center" style="background-color: #f4f7f4;">
    <div class="container">
        <h1 class="fw-bold" style="color: #004d31;">
            Liên Hệ Với Chúng Tôi
        </h1>

        <p class="text-muted">
            The Green Way luôn sẵn sàng lắng nghe và giải đáp mọi thắc mắc của bạn.
        </p>
    </div>
</section>

<section class="container py-5">
    <div class="row g-5">
        <div class="col-lg-5">
            <h3 class="fw-bold mb-4" style="color: #004d31;">
                Thông tin liên lạc
            </h3>
            
            <div class="d-flex mb-4">
                <div class="me-3">
                    <i class="fas fa-map-marker-alt fa-lg text-success"></i>
                </div>

                <div>
                    <h6 class="fw-bold mb-1">
                        Địa chỉ trụ sở:
                    </h6>

                    <p class="text-muted mb-0">
                        <?php echo htmlspecialchars($head_office_address); ?>
                    </p>
                </div>
            </div>

            <div class="d-flex mb-4">
                <div class="me-3">
                    <i class="fas fa-building fa-lg text-success"></i>
                </div>

                <div>
                    <h6 class="fw-bold mb-1">
                        Địa chỉ văn phòng:
                    </h6>

                    <p class="text-muted mb-0">
                        <?php echo htmlspecialchars($office_address); ?>
                    </p>
                </div>
            </div>

            <div class="d-flex mb-4">
                <div class="me-3">
                    <i class="fas fa-phone-alt fa-lg text-success"></i>
                </div>

                <div>
                    <h6 class="fw-bold mb-1">
                        Hotline:
                    </h6>

                    <p class="text-muted mb-0">
                        <?php echo htmlspecialchars($hotline); ?>
                    </p>
                </div>
            </div>

            <div class="d-flex mb-4">
                <div class="me-3">
                    <i class="fas fa-envelope fa-lg text-success"></i>
                </div>

                <div>
                    <h6 class="fw-bold mb-1">
                        Email hỗ trợ:
                    </h6>

                    <p class="text-muted mb-0">
                        <?php echo htmlspecialchars($contact['email']); ?>
                    </p>
                </div>
            </div>

            <div class="d-flex mb-4">
                <div class="me-3">
                    <i class="fas fa-clock fa-lg text-success"></i>
                </div>

                <div>
                    <h6 class="fw-bold mb-1">
                        Thời gian làm việc:
                    </h6>

                    <p class="text-muted mb-0">
                        <?php echo htmlspecialchars($contact['working_hours']); ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card border-0 shadow-sm p-4" style="border-radius: 15px;">
                <h3 class="fw-bold mb-4" style="color: #004d31;">
                    Gửi lời nhắn ngay
                </h3>
                
                <?php if(isset($_GET['status']) && $_GET['status'] == 'success'): ?>
                    <div class="alert alert-success">
                        Cảm ơn bạn! Thông tin đã được gửi đi thành công.
                    </div>
                <?php endif; ?>

                <?php if(isset($_GET['status']) && $_GET['status'] == 'error'): ?>
                    <div class="alert alert-danger">
                        Có lỗi xảy ra, vui lòng thử lại sau.
                    </div>
                <?php endif; ?>

                <form action="send_contact.php" method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <input 
                                type="text" 
                                name="fullname" 
                                class="form-control py-2" 
                                placeholder="Họ và tên *" 
                                required
                            >
                        </div>

                        <div class="col-md-6 mb-3">
                            <input 
                                type="email" 
                                name="email" 
                                class="form-control py-2" 
                                placeholder="Địa chỉ Email *" 
                                required
                            >
                        </div>
                    </div>

                    <div class="mb-3">
                        <input 
                            type="text" 
                            name="phone" 
                            class="form-control py-2" 
                            placeholder="Số điện thoại"
                        >
                    </div>

                    <div class="mb-3">
                        <input 
                            type="text" 
                            name="subject" 
                            class="form-control py-2" 
                            placeholder="Tiêu đề lời nhắn"
                        >
                    </div>

                    <div class="mb-3">
                        <textarea 
                            name="message" 
                            class="form-control" 
                            rows="5" 
                            placeholder="Nội dung chi tiết..." 
                            required
                        ></textarea>
                    </div>

                    <button 
                        type="submit" 
                        class="btn btn-success w-100 py-2 fw-bold rounded-pill" 
                        style="background-color: #004d31;"
                    >
                        GỬI THÔNG TIN
                    </button>
                </form>
            </div>
        </div>
    </div>

    <?php if(!empty($contact['map_iframe'])): ?>
        <div class="row mt-5">
            <div class="col-12">
                <div class="rounded-4 overflow-hidden shadow-sm" style="height: 400px;">
                    <?php echo $contact['map_iframe']; ?>
                </div>
            </div>
        </div>

        <style>
            iframe {
                width: 100% !important;
                height: 100% !important;
                border: 0 !important;
            }
        </style>
    <?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>