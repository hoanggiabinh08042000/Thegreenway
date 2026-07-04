<?php
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Lấy dữ liệu và làm sạch cơ bản
    $fullname = htmlspecialchars($_POST['fullname']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $subject = htmlspecialchars($_POST['subject']);
    $message = htmlspecialchars($_POST['message']);

    try {
        $sql = "INSERT INTO contacts (fullname, email, phone, subject, message, status) 
                VALUES (?, ?, ?, ?, ?, 'new')";
        
        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute([$fullname, $email, $phone, $subject, $message]);

        if ($result) {
            // Gửi thành công, quay về index và nhảy đến mục #contact
            header("Location: index.php?status=success#contact");
            exit();
        }
    } catch (PDOException $e) {
        // Log lỗi nếu cần: error_log($e->getMessage());
        header("Location: index.php?status=error#contact");
        exit();
    }
} else {
    // Nếu truy cập trực tiếp file này mà không qua POST
    header("Location: index.php");
    exit();
}