<?php
/**
 * apply_job.php - Xử lý ứng tuyển công việc
 * Sinh viên gửi ứng tuyển vào tin tuyển dụng của bệnh nhân
 */

require_once 'config.php';

header('Content-Type: application/json');

// Kiểm tra đăng nhập
if (!is_logged_in()) {
    echo json_encode(['success' => false, 'message' => 'Bạn cần đăng nhập để ứng tuyển.']);
    exit;
}

// Kiểm tra phương thức POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Phương thức không hợp lệ.']);
    exit;
}

// Kiểm tra role - chỉ sinh viên mới được ứng tuyển
if (($_SESSION['role'] ?? '') !== 'student') {
    echo json_encode(['success' => false, 'message' => 'Chỉ sinh viên mới có thể ứng tuyển.']);
    exit;
}

$postId = (int)($_POST['post_id'] ?? 0);
$message = trim($_POST['message'] ?? '');
$userId = $_SESSION['user_id'];

if ($postId <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID bài đăng không hợp lệ.']);
    exit;
}

try {
    // Lấy thông tin bài đăng
    $postStmt = $pdo->prepare('SELECT id, user_id, title, type, status FROM posts WHERE id = ?');
    $postStmt->execute([$postId]);
    $post = $postStmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$post) {
        echo json_encode(['success' => false, 'message' => 'Bài đăng không tồn tại.']);
        exit;
    }
    
    // Kiểm tra loại bài đăng - chỉ ứng tuyển vào tin tuyển dụng
    if ($post['type'] !== 'recruitment') {
        echo json_encode(['success' => false, 'message' => 'Bạn chỉ có thể ứng tuyển vào tin tuyển dụng.']);
        exit;
    }
    
    // Kiểm tra trạng thái bài đăng
    if ($post['status'] !== 'open') {
        echo json_encode(['success' => false, 'message' => 'Tin này đã đóng hoặc không còn nhận ứng tuyển.']);
        exit;
    }
    
    // Không cho phép ứng tuyển vào tin của chính mình
    if ($post['user_id'] == $userId) {
        echo json_encode(['success' => false, 'message' => 'Bạn không thể ứng tuyển vào tin của chính mình.']);
        exit;
    }
    // Kiểm tra xem sinh viên có lịch hẹn đang hoạt động (pending hoặc confirmed) với bệnh nhân này không
    $patientId = (int)$post['user_id'];
    $checkAppt = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE student_id = ? AND patient_id = ? AND status IN ('pending', 'confirmed')");
    $checkAppt->execute([$userId, $patientId]);
    $hasActiveAppt = (int)$checkAppt->fetchColumn() > 0;

    if ($hasActiveAppt) {
        echo json_encode(['success' => false, 'message' => 'Bạn đang có lịch hẹn chờ duyệt hoặc đang hoạt động với bệnh nhân này.']);
        exit;
    }

    // Kiểm tra xem có tin nhắn ứng tuyển nào chưa được xử lý bằng lịch hẹn mới hơn không
    $checkPendingApply = $pdo->prepare("
        SELECT COUNT(*) FROM messages m 
        WHERE m.sender_id = ? AND m.post_id = ? AND m.message LIKE 'Sinh viên ứng tuyển:%'
        AND NOT EXISTS (
            SELECT 1 FROM appointments a 
            WHERE a.student_id = m.sender_id AND a.patient_id = ? AND a.created_at >= m.created_at
        )
    ");
    $checkPendingApply->execute([$userId, $postId, $patientId]);
    $hasPendingApply = (int)$checkPendingApply->fetchColumn() > 0;

    if ($hasPendingApply) {
        echo json_encode(['success' => false, 'message' => 'Bạn đã gửi ứng tuyển và đang chờ phản hồi từ người bệnh.']);
        exit;
    }

    // Nếu được phép ứng tuyển lại, dọn dẹp các tin nhắn ứng tuyển cũ trong bảng messages và direct_messages để tránh lặp tin nhắn trong chat
    try {
        $deleteMsg = $pdo->prepare("DELETE FROM messages WHERE sender_id = ? AND post_id = ? AND message LIKE 'Sinh viên ứng tuyển:%'");
        $deleteMsg->execute([$userId, $postId]);

        $deleteDm = $pdo->prepare("DELETE FROM direct_messages WHERE sender_id = ? AND receiver_id = ? AND message LIKE 'Sinh viên ứng tuyển:%'");
        $deleteDm->execute([$userId, $patientId]);
    } catch (Throwable $e) {
        error_log('Clean up old apply messages failed: ' . $e->getMessage());
    }
    
    // Lấy thông tin sinh viên
    $userStmt = $pdo->prepare('SELECT name, email, phone FROM users WHERE id = ?');
    $userStmt->execute([$userId]);
    $user = $userStmt->fetch(PDO::FETCH_ASSOC);
    
    // Tạo nội dung tin nhắn ứng tuyển
    $applyMessage = "Sinh viên ứng tuyển: " . $user['name'];
    if (!empty($message)) {
        $applyMessage .= "\n\nLời nhắn: " . $message;
    }
    if (!empty($user['phone'])) {
        $applyMessage .= "\n\nSĐT: " . $user['phone'];
    }
    if (!empty($user['email'])) {
        $applyMessage .= "\nEmail: " . $user['email'];
    }
    
    // Thêm liên kết trực tiếp để bệnh nhân xem thẻ sinh viên và giấy thực tập
    $applyMessage .= "\n\n👉 [Xem hồ sơ & chứng chỉ y khoa (Thẻ sinh viên, Giấy thực tập)](view_profile.php?id=" . $userId . ")";
    
    // Lưu tin nhắn ứng tuyển
    $insertStmt = $pdo->prepare('INSERT INTO messages (sender_id, receiver_id, post_id, message, created_at) VALUES (?, ?, ?, ?, NOW())');
    $insertStmt->execute([$userId, $post['user_id'], $postId, $applyMessage]);
    
    // Đồng bộ gửi vào direct_messages để hiển thị trong khung chat (conversations)
    try {
        $user1 = min($userId, $post['user_id']);
        $user2 = max($userId, $post['user_id']);
        
        // Lấy hoặc tạo conversation
        $convStmt = $pdo->prepare('SELECT id FROM conversations WHERE (user1_id = ? AND user2_id = ?) OR (user1_id = ? AND user2_id = ?)');
        $convStmt->execute([$user1, $user2, $user2, $user1]);
        $conversation = $convStmt->fetch(PDO::FETCH_ASSOC);
        
        if ($conversation) {
            $conversation_id = (int)$conversation['id'];
        } else {
            $createConvStmt = $pdo->prepare('INSERT INTO conversations (user1_id, user2_id, last_message_at, created_at) VALUES (?, ?, NOW(), NOW())');
            $createConvStmt->execute([$user1, $user2]);
            $conversation_id = (int)$pdo->lastInsertId();
        }
        
        // Thêm tin nhắn vào direct_messages
        $dmStmt = $pdo->prepare('INSERT INTO direct_messages (conversation_id, sender_id, receiver_id, message, created_at) VALUES (?, ?, ?, ?, NOW())');
        $dmStmt->execute([$conversation_id, $userId, $post['user_id'], $applyMessage]);
        
        // Cập nhật last_message_at
        $updateConvStmt = $pdo->prepare('UPDATE conversations SET last_message_at = NOW() WHERE id = ?');
        $updateConvStmt->execute([$conversation_id]);
        
    } catch (Throwable $e) {
        error_log('Sync apply message to direct_messages failed: ' . $e->getMessage());
    }
    
    echo json_encode([
        'success' => true, 
        'message' => 'Ứng tuyển thành công! Người đăng tin sẽ nhận được thông báo của bạn.'
    ]);
    
} catch (Throwable $e) {
    error_log('Apply job error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Có lỗi xảy ra. Vui lòng thử lại sau.']);
}
