<?php
/**
 * api/withdraw_apply.php - Xử lý hủy ứng tuyển
 * Sinh viên rút hồ sơ đã ứng tuyển
 */

require_once '../config.php';
require_login();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Phương thức không hợp lệ.']);
    exit;
}

// Kiểm tra role - chỉ sinh viên mới có thể hủy ứng tuyển
if (($_SESSION['role'] ?? '') !== 'student') {
    echo json_encode(['success' => false, 'message' => 'Chỉ sinh viên mới có thể hủy ứng tuyển.']);
    exit;
}

$postId = (int)($_POST['post_id'] ?? 0);
$userId = $_SESSION['user_id'];

if ($postId <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID bài đăng không hợp lệ.']);
    exit;
}

try {
    // Lấy thông tin bài đăng
    $postStmt = $pdo->prepare('SELECT id, user_id, status FROM posts WHERE id = ?');
    $postStmt->execute([$postId]);
    $post = $postStmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$post) {
        echo json_encode(['success' => false, 'message' => 'Bài đăng không tồn tại.']);
        exit;
    }
    
    // Kiểm tra trạng thái bài đăng - chỉ cho phép hủy nếu tin vẫn đang mở
    if ($post['status'] !== 'open') {
        echo json_encode(['success' => false, 'message' => 'Tin tuyển dụng đã đóng hoặc đã có người nhận việc. Không thể hủy ứng tuyển.']);
        exit;
    }
    
    $patientId = (int)$post['user_id'];
    
    // Kiểm tra xem có tin nhắn ứng tuyển không
    $checkMsg = $pdo->prepare("SELECT COUNT(*) FROM messages WHERE sender_id = ? AND post_id = ? AND message LIKE 'Sinh viên ứng tuyển:%'");
    $checkMsg->execute([$userId, $postId]);
    $hasMsg = (int)$checkMsg->fetchColumn() > 0;
    
    // Kiểm tra xem có lịch hẹn pending không
    $checkAppt = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE student_id = ? AND patient_id = ? AND status = 'pending'");
    $checkAppt->execute([$userId, $patientId]);
    $hasPendingAppt = (int)$checkAppt->fetchColumn() > 0;
    
    if (!$hasMsg && !$hasPendingAppt) {
        echo json_encode(['success' => false, 'message' => 'Bạn chưa ứng tuyển vào tin này.']);
        exit;
    }
    
    // Xóa tin nhắn ứng tuyển
    $deleteStmt = $pdo->prepare("DELETE FROM messages WHERE sender_id = ? AND post_id = ? AND message LIKE 'Sinh viên ứng tuyển:%'");
    $result = $deleteStmt->execute([$userId, $postId]);
    
    // Đồng bộ xóa tin nhắn ứng tuyển khỏi direct_messages
    try {
        $deleteDmStmt = $pdo->prepare("DELETE FROM direct_messages WHERE sender_id = ? AND receiver_id = ? AND message LIKE 'Sinh viên ứng tuyển:%'");
        $deleteDmStmt->execute([$userId, $patientId]);
    } catch (Throwable $e) {
        error_log('Delete sync apply message from direct_messages failed: ' . $e->getMessage());
    }
    
    // Hủy lịch hẹn pending liên quan
    try {
        $cancelApptStmt = $pdo->prepare("UPDATE appointments SET status = 'cancelled' WHERE student_id = ? AND patient_id = ? AND status = 'pending'");
        $cancelApptStmt->execute([$userId, $patientId]);
    } catch (Throwable $e) {
        error_log('Cancel pending appointments failed: ' . $e->getMessage());
    }
    
    echo json_encode(['success' => true, 'message' => 'Đã hủy ứng tuyển thành công!']);
    
} catch (Throwable $e) {
    error_log('Withdraw apply error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Có lỗi xảy ra. Vui lòng thử lại sau.']);
}
