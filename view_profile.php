<?php
require_once 'config.php';

// Check if embed mode
$isEmbed = isset($_GET['embed']) && $_GET['embed'] == '1';

$numPendingVerifications = 0;
$numAccountRequests = 0;
if (is_admin_user()) {
    try {
        $numPendingVerifications = (int)$pdo->query("SELECT COUNT(*) FROM verifications WHERE status='pending'")->fetchColumn();
    } catch (Throwable $e) {
        $numPendingVerifications = 0;
    }
    try {
        $numAccountRequests = (int)$pdo->query("SELECT COUNT(*) FROM account_requests WHERE status='pending'")->fetchColumn();
    } catch (Throwable $e) {
        $numAccountRequests = 0;
    }
}

$success = '';
$error = '';

// Handle admin verify/unverify actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && is_admin_user()) {
    $action = $_POST['action'] ?? '';
    $targetId = (int)($_POST['user_id'] ?? 0);
    if ($targetId > 0 && ($action === 'toggle_verify_user')) {
        try {
            $stmt = $pdo->prepare('UPDATE users SET verified = 1 - verified WHERE id = ?');
            $stmt->execute([$targetId]);
            $success = 'Đã cập nhật trạng thái xác minh.';
        } catch (Throwable $e) {
            error_log('verify toggle error: ' . $e->getMessage());
            $error = 'Không thể cập nhật trạng thái. Vui lòng thử lại.';
        }
    }
}

if (!$isEmbed) {
    require_once 'header.php';
} else {
    echo '<!DOCTYPE html><html lang="vi"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Hồ sơ cá nhân</title>';
    echo '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">';
    echo '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">';
    echo '<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">';
    echo '</head><body>';
}
?>

<?php if (is_admin_user() && !$isEmbed): ?>
<link rel="stylesheet" href="assets/css/dashboard-sidebar.css?v=<?php echo time(); ?>">
<style>
  /* Match student/patient dashboard layout */
  .premium-navbar { display: none !important; }
  body { padding-top: 0 !important; margin: 0 !important; }
  html, body { margin: 0 !important; padding: 0 !important; }
  .dashboard-container,
  .container-wide {
    padding: 0 !important;
    margin: 0 !important;
    max-width: 100% !important;
    width: 100% !important;
  }
  .dashboard-layout {
    min-height: 100vh !important;
    margin: 0 !important;
  }
  .dashboard-main {
    margin-top: 0 !important;
    padding-top: 0 !important;
  }
  body > .dashboard-layout {
    margin-top: 0 !important;
    padding-top: 0 !important;
  }
  .container.py-4 { max-width: 100% !important; padding: 0 !important; margin: 0 !important; }
  footer, .footer, .bg-light.text-muted { display: none !important; }
</style>

<div class="dashboard-layout">
  <!-- Sidebar -->
  <aside class="dashboard-sidebar">
    <div class="sidebar-header">
      <a href="index.php" class="sidebar-brand">
        <div class="sidebar-brand-icon">
          <img src="ảnh/logo web.jpg" alt="Logo Kết nối Y tế" class="sidebar-logo-img">
        </div>
        <span>Kết nối Y tế</span>
      </a>
    </div>

    <nav class="sidebar-menu">
      <div class="sidebar-menu-section">
        <div class="sidebar-menu-title">Tổng quan</div>
        <a href="admin_dashboard.php" class="sidebar-menu-item" data-section="welcome">
          <i class="bi bi-grid-1x2-fill"></i>
          <span>Bảng điều khiển</span>
        </a>
      </div>

      <div class="sidebar-menu-section">
        <div class="sidebar-menu-title">Tổng hợp</div>
        <a href="admin_dashboard.php?panel=approvals" class="sidebar-menu-item" data-panel="approvals">
          <i class="bi bi-clock-history"></i>
          <span>Lịch sử xét duyệt</span>
        </a>
        <a href="admin_dashboard.php?panel=verify-requests" class="sidebar-menu-item" data-panel="verify-requests">
          <i class="bi bi-mortarboard-fill"></i>
          <span>Yêu cầu xác thực</span>
          <?php if ($numPendingVerifications > 0): ?>
            <span class="badge bg-success"><?php echo $numPendingVerifications; ?></span>
          <?php endif; ?>
        </a>
        <a href="admin_dashboard.php?panel=new-users" class="sidebar-menu-item" data-panel="new-users">
          <i class="bi bi-person-lines-fill"></i>
          <span>Người dùng mới</span>
        </a>
        <a href="admin_dashboard.php?panel=comments" class="sidebar-menu-item" data-panel="comments">
          <i class="bi bi-chat-square-quote-fill"></i>
          <span>Kiểm duyệt bình luận</span>
        </a>
        <a href="admin_dashboard.php?panel=ratings" class="sidebar-menu-item" data-panel="ratings">
          <i class="bi bi-stars"></i>
          <span>Đánh giá</span>
        </a>
        <a href="admin_dashboard.php?panel=user-requests" class="sidebar-menu-item" data-panel="user-requests">
          <i class="bi bi-envelope-paper-fill"></i>
          <span>Yêu cầu người dùng</span>
          <?php if ($numAccountRequests > 0): ?>
            <span class="badge bg-danger"><?php echo $numAccountRequests; ?></span>
          <?php endif; ?>
        </a>
      </div>

      <div class="sidebar-menu-section">
        <div class="sidebar-menu-title">Trang quản trị</div>
        <a href="admin_users.php" class="sidebar-menu-item" data-section="users">
          <i class="bi bi-people-gear"></i>
          <span>Người dùng</span>
        </a>
        <a href="admin_verifications.php" class="sidebar-menu-item" data-section="verifications">
          <i class="bi bi-mortarboard-fill"></i>
          <span>Xác minh</span>
        </a>
        <a href="admin_posts.php" class="sidebar-menu-item" data-section="posts">
          <i class="bi bi-journal-text"></i>
          <span>Bài viết</span>
        </a>
        <a href="admin_favorites.php" class="sidebar-menu-item" data-section="favorites">
          <i class="bi bi-heart-fill"></i>
          <span>Yêu thích</span>
        </a>
        <a href="admin_reports.php" class="sidebar-menu-item" data-section="reports">
          <i class="bi bi-bar-chart-fill"></i>
          <span>Thống kê</span>
        </a>
        <a href="admin_send_notification.php" class="sidebar-menu-item" data-section="notifications">
          <i class="bi bi-megaphone-fill"></i>
          <span>Thông báo</span>
        </a>
      </div>

      <div class="sidebar-menu-section">
        <div class="sidebar-menu-title">Tài khoản</div>
        <a href="ai_assistant.php" class="sidebar-menu-item" style="background:linear-gradient(135deg,rgba(14,165,233,0.1),rgba(139,92,246,0.1));border:1px solid rgba(14,165,233,0.2);border-radius:10px;margin-bottom:4px;">
            <i class="bi bi-stars" style="color:#0ea5e9;"></i>
            <span style="background:linear-gradient(135deg,#38bdf8,#818cf8);-webkit-background-clip:text;-webkit-text-fill-color:transparent;font-weight:700;">Trợ lý AI</span>
            <span class="badge" style="background:linear-gradient(135deg,#0ea5e9,#7c3aed);font-size:.6rem;padding:2px 6px;border-radius:10px;color:#fff;">MỚI</span>
        </a>
        <a href="edit_profile.php" class="sidebar-menu-item" data-section="profile">
          <i class="bi bi-person-badge-fill"></i>
          <span>Hồ sơ</span>
        </a>
        <a href="logout.php" class="sidebar-menu-item" style="color: #f87171;">
          <i class="bi bi-box-arrow-right"></i>
          <span>Đăng xuất</span>
        </a>
      </div>
    </nav>
  </aside>

  <!-- Overlay for mobile -->
  <div class="sidebar-overlay" onclick="closeSidebar()"></div>

  <!-- Main content -->
  <main class="dashboard-main">
    <div class="dashboard-topbar">
      <div class="d-flex align-items-center">
        <button class="mobile-menu-btn me-2" onclick="toggleSidebar()">
          <i class="bi bi-list"></i>
        </button>
        <h1 class="topbar-title" id="page-title">Hồ sơ người dùng</h1>
      </div>
      <div class="topbar-breadcrumb">
        <a href="index.php"><i class="bi bi-house"></i> Trang chủ</a>
        <span>/</span>
        <span id="breadcrumb-current">Quản trị viên</span>
      </div>
    </div>
    <div class="dashboard-content" style="padding: 1.5rem;">
<?php endif; ?>
<?php

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<div class='alert alert-danger m-3'>ID người dùng không hợp lệ.</div>";
    if ($isEmbed) {
        echo '</body></html>';
    } else {
        require_once 'footer.php';
    }
    exit;
}

// Bảo đảm cột show_phone và show_email tồn tại
try {
    foreach (['show_phone', 'show_email'] as $col) {
        $check = $pdo->prepare("SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = ?");
        $check->execute([$col]);
        if ((int)$check->fetchColumn() === 0) {
            $pdo->exec("ALTER TABLE users ADD COLUMN $col TINYINT(1) DEFAULT 1");
        }
    }
} catch (Exception $e) {}

$profile_user_id = (int)$_GET['id'];
$stmt_user = $pdo->prepare("SELECT id, COALESCE(name, email, 'Người dùng') AS name, email, role, bio, location, phone, show_phone, show_email, created_at, avatar, verified, last_activity, is_admin, school, class_code, student_id FROM users WHERE id = ?");
$stmt_user->execute([$profile_user_id]);
$user = $stmt_user->fetch(PDO::FETCH_ASSOC);
$isOwnProfile = is_logged_in() && isset($_SESSION['user_id']) && (int)$profile_user_id === (int)$_SESSION['user_id'];
if ($user) {
    // Normalize: đảm bảo name không bao giờ null
    $user['name'] = $user['name'] ?? $user['email'] ?? 'Người dùng';
    $user['bio'] = $user['bio'] ?? '';
    $user['location'] = $user['location'] ?? '';
    $user['phone'] = $user['phone'] ?? '';
    $user['show_phone'] = (int)($user['show_phone'] ?? 1);
    $user['show_email'] = (int)($user['show_email'] ?? 1);
}

$school = '';
$classCode = '';
$studentId = '';
if ($user && $user['role'] === 'student') {
    $school = !empty($user['school']) ? $user['school'] : '';
    if (empty($school) && !empty($user['email'])) {
        if (strpos($user['email'], 'tvu.edu.vn') !== false) {
            $school = 'Đại học Trà Vinh';
        } else if (strpos($user['email'], 'ump.edu.vn') !== false) {
            $school = 'ĐH Y Dược TP.HCM';
        } else {
            $school = 'Đại học Y Dược';
        }
    }
    $classCode = !empty($user['class_code']) ? $user['class_code'] : 'Y Khoa';
    $studentId = !empty($user['student_id']) ? $user['student_id'] : '';
    if (empty($studentId) && !empty($user['email'])) {
        $parts = explode('@', $user['email']);
        $studentId = $parts[0];
    }
}

if (!$user) {
    echo "<div class='alert alert-danger m-3'>Không tìm thấy người dùng.</div>";
    if ($isEmbed) {
        echo '</body></html>';
    } else {
        require_once 'footer.php';
    }
    exit;
}

// Lấy thông tin xác minh và số bệnh nhân đã chăm sóc của sinh viên
$verificationDocs = null;
$patientsServedCount = 0;
if ($user['role'] === 'student') {
    try {
        // Lấy từ bảng verifications
        $vStmt = $pdo->prepare('SELECT document_card, document_internship, status, created_at FROM verifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 1');
        $vStmt->execute([$profile_user_id]);
        $vDocs = $vStmt->fetch(PDO::FETCH_ASSOC);

        // Lấy từ bảng posting_requests
        $pReqStmt = $pdo->prepare('SELECT document_card, document_internship, status, created_at FROM posting_requests WHERE user_id = ? ORDER BY created_at DESC LIMIT 1');
        $pReqStmt->execute([$profile_user_id]);
        $pReq = $pReqStmt->fetch(PDO::FETCH_ASSOC);

        // So sánh thời gian để lấy bản ghi mới nhất
        if ($vDocs && $pReq) {
            $vTime = !empty($vDocs['created_at']) ? strtotime($vDocs['created_at']) : 0;
            $pTime = !empty($pReq['created_at']) ? strtotime($pReq['created_at']) : 0;
            if ($pTime > $vTime) {
                $verificationDocs = $pReq;
            } else {
                $verificationDocs = $vDocs;
            }
        } elseif ($vDocs) {
            $verificationDocs = $vDocs;
        } elseif ($pReq) {
            $verificationDocs = $pReq;
        }
    } catch (Throwable $e) {
        error_log('Fetch profile verifications failed: ' . $e->getMessage());
    }

    try {
        $pStmt = $pdo->prepare('SELECT COUNT(DISTINCT patient_id) FROM appointments WHERE student_id = ? AND status IN ("confirmed", "completed")');
        $pStmt->execute([$profile_user_id]);
        $patientsServedCount = (int)$pStmt->fetchColumn();
    } catch (Throwable $e) {
        error_log('Fetch patients served count failed: ' . $e->getMessage());
    }
}

$stmtR = $pdo->prepare('SELECT AVG(rating) AS avg_score, COUNT(*) AS cnt FROM ratings WHERE rated_user_id = ?');
$stmtR->execute([$profile_user_id]);
$rR = $stmtR->fetch();
$avg = $rR['avg_score'] ? round($rR['avg_score'], 1) : null;
$totalCount = (int)($rR['cnt'] ?? 0);

function get_role_name($role, $is_admin = false) {
    if ($is_admin) return 'Quản trị viên';
    switch ($role) {
        case 'student': return 'Sinh viên Y khoa';
        case 'patient': return 'Bệnh nhân';
        default: return 'Người dùng';
    }
}

$canRate = false;
if (is_logged_in() && $_SESSION['user_id'] != $profile_user_id) {
    try {
        // Đồng bộ logic với rate_user.php: Chỉ cho phép đánh giá nếu hai bên có ít nhất một lịch hẹn đã HOÀN THÀNH (status = 'completed')
        $checkAppt = $pdo->prepare('
            SELECT COUNT(*) FROM appointments 
            WHERE status = "completed" 
              AND ((patient_id = ? AND student_id = ?) OR (patient_id = ? AND student_id = ?))
        ');
        $checkAppt->execute([$_SESSION['user_id'], $profile_user_id, $profile_user_id, $_SESSION['user_id']]);
        $canRate = (int)$checkAppt->fetchColumn() > 0;
    } catch (Throwable $e) {
        $canRate = false;
    }
}

$existingScore = null;
$existingComment = '';
if (is_logged_in() && $_SESSION['user_id'] != $profile_user_id) {
    $existingStmt = $pdo->prepare('SELECT rating AS score, comment FROM ratings WHERE user_id = ? AND rated_user_id = ? LIMIT 1');
    $existingStmt->execute([$_SESSION['user_id'], $profile_user_id]);
    if ($row = $existingStmt->fetch()) {
        $existingScore = (int)$row['score'];
        $existingComment = (string)$row['comment'];
    }
}

try {
    $recentStmt = $pdo->prepare('SELECT r.id, r.rating AS score, r.comment, r.created_at, u.name AS rater_name, u.avatar AS rater_avatar, u.role AS rater_role, u.verified AS rater_verified FROM ratings r JOIN users u ON u.id = r.user_id WHERE r.rated_user_id = ? ORDER BY r.created_at DESC LIMIT 5');
    $recentStmt->execute([$profile_user_id]);
    $recentReviews = $recentStmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {
    $recentReviews = [];
}

$positiveStmt = $pdo->prepare('SELECT COUNT(*) FROM ratings WHERE rated_user_id = ? AND rating >= 4');
$positiveStmt->execute([$profile_user_id]);
$positiveCount = (int)$positiveStmt->fetchColumn();
$satisfactionPercent = $totalCount > 0 ? round(($positiveCount / $totalCount) * 100) : null;

// Count posts by user
$postCountStmt = $pdo->prepare('SELECT COUNT(*) FROM posts WHERE user_id = ?');
$postCountStmt->execute([$profile_user_id]);
$postCount = (int)$postCountStmt->fetchColumn();

// Check friendship status
$friendshipStatus = null;
$friendshipSender = null;
if (is_logged_in() && $_SESSION['user_id'] != $profile_user_id) {
    try {
        $fsStmt = $pdo->prepare('SELECT status, user_id FROM friendships WHERE (user_id = ? AND friend_id = ?) OR (user_id = ? AND friend_id = ?)');
        $fsStmt->execute([$_SESSION['user_id'], $profile_user_id, $profile_user_id, $_SESSION['user_id']]);
        if ($fsRow = $fsStmt->fetch()) {
            $friendshipStatus = $fsRow['status'];
            $friendshipSender = $fsRow['user_id'];
        }
    } catch (Throwable $e) {
        // Table might not exist yet
    }
}
?>

<style>
.profile-page { 
    background: linear-gradient(135deg, #0f766e 0%, #1e3a8a 100%); 
    position: relative;
    min-height: 100vh; 
    margin: -1.5rem -0.75rem; 
    padding: 2rem; 
}
.profile-page::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='60' height='60' viewBox='0 0 60 60'%3E%3Cpath d='M27 3h6v24h24v6H33v24h-6V33H3v-6h24V3z' fill='%23ffffff' fill-opacity='0.035' fill-rule='evenodd'/%3E%3C/svg%3E");
    pointer-events: none;
}
<?php if ($isEmbed): ?>
.profile-page { margin: 0 !important; min-height: auto !important; background: transparent !important; padding: 0 !important; }
.profile-page::before { display: none; }
.profile-container { max-width: 100% !important; margin: 0 !important; position: relative !important; }
.profile-card { border-radius: 0 !important; box-shadow: none !important; }
.profile-back { position: absolute !important; top: 15px !important; left: 15px !important; z-index: 10 !important; margin: 0 !important; }
.in-profile-tab .profile-back { display: none !important; }
<?php endif; ?>
.profile-container { max-width: 900px; margin: 0 auto; position: relative; z-index: 1; }
.profile-back { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.6rem 1.25rem; background: rgba(255,255,255,0.15); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.25); border-radius: 10px; color: #fff; text-decoration: none; font-weight: 600; transition: all 0.3s ease; margin-bottom: 1.5rem; }
.profile-back:hover { background: #fff; color: #0f766e; }
.profile-card { background: #fff; border-radius: 24px; box-shadow: 0 25px 80px rgba(15, 118, 110, 0.25); overflow: hidden; }
.profile-header { background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); padding: 2.5rem; text-align: center; position: relative; }
.profile-header::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 120px; background: linear-gradient(135deg, #0f766e 0%, #1e3a8a 100%); }
.profile-header::after { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 120px; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='60' height='60' viewBox='0 0 60 60'%3E%3Cpath d='M27 3h6v24h24v6H33v24h-6V33H3v-6h24V3z' fill='%23ffffff' fill-opacity='0.035' fill-rule='evenodd'/%3E%3C/svg%3E"); pointer-events: none; }
.profile-avatar-wrap { position: relative; z-index: 1; margin-bottom: 1rem; }
.profile-avatar { width: 140px; height: 140px; border-radius: 50%; border: 5px solid #fff; box-shadow: 0 10px 40px rgba(0,0,0,0.15); object-fit: cover; background: linear-gradient(135deg, #0f766e, #1e3a8a); }
.profile-avatar-placeholder { width: 140px; height: 140px; border-radius: 50%; border: 5px solid #fff; box-shadow: 0 10px 40px rgba(0,0,0,0.15); background: linear-gradient(135deg, #0f766e, #1e3a8a); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 3.5rem; font-weight: 700; margin: 0 auto; }
.profile-name { font-size: 1.75rem; font-weight: 800; color: #1e293b; margin: 0.5rem 0 0.25rem; display: flex; align-items: center; justify-content: center; gap: 0.75rem; flex-wrap: wrap; }
.profile-verified { display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.35rem 0.85rem; background: linear-gradient(135deg, #d1fae5, #a7f3d0); color: #047857; border-radius: 20px; font-size: 0.85rem; font-weight: 600; }
.profile-role { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1.25rem; border-radius: 25px; font-weight: 600; font-size: 0.95rem; margin-top: 0.75rem; }
.profile-role.student { background: linear-gradient(135deg, #ccfbf1, #99f6e4); color: #0f766e; }
.profile-role.patient { background: linear-gradient(135deg, #fee2e2, #fecaca); color: #dc2626; }
.profile-role.admin { background: linear-gradient(135deg, #fef3c7, #fde68a); color: #d97706; }
.profile-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; padding: 1.5rem 2rem; background: linear-gradient(135deg, #f0fdf4, #f8fafc); border-bottom: 1px solid #e2e8f0; }
.profile-stat { text-align: center; padding: 1rem; background: #fff; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); transition: all 0.3s ease; }
.profile-stat:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(15,118,110,0.12); }
.profile-stat-value { font-size: 1.75rem; font-weight: 800; color: #1e293b; }
.profile-stat-label { font-size: 0.85rem; color: #64748b; font-weight: 500; }
.profile-stat.rating .profile-stat-value { color: #f59e0b; }
.profile-body { padding: 2rem; }
.profile-section { margin-bottom: 1.5rem; }
.profile-section:last-child { margin-bottom: 0; }
.profile-section-title { font-size: 0.85rem; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem; }
.profile-info-grid { display: grid; gap: 1rem; }
.profile-info-item { display: flex; align-items: flex-start; gap: 1rem; padding: 1rem 1.25rem; background: linear-gradient(135deg, #f8fafc, #f1f5f9); border-radius: 14px; transition: all 0.3s ease; border: 1px solid #f1f5f9; }
.profile-info-item:hover { background: linear-gradient(135deg, #e6f4f1, #d1eae5); border-color: #ccfbf1; }
.profile-info-icon { width: 44px; height: 44px; border-radius: 12px; background: linear-gradient(135deg, #0f766e, #1e3a8a); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; flex-shrink: 0; }
.profile-info-content { flex: 1; }
.profile-info-label { font-size: 0.8rem; color: #94a3b8; font-weight: 600; text-transform: uppercase; margin-bottom: 0.25rem; }
.profile-info-value { font-size: 1rem; color: #1e293b; font-weight: 500; }
.profile-bio { background: linear-gradient(135deg, #f0fdf4, #dcfce7); border-radius: 16px; padding: 1.25rem; border-left: 4px solid #10b981; }
.profile-bio p { margin: 0; color: #14532d; line-height: 1.7; }
.profile-actions { display: flex; gap: 1rem; flex-wrap: wrap; margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #e2e8f0; }
.profile-btn { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1.5rem; border-radius: 12px; font-weight: 600; text-decoration: none; transition: all 0.3s ease; border: none; cursor: pointer; font-size: 0.95rem; }
.profile-btn.primary { background: linear-gradient(135deg, #0f766e, #1e3a8a); color: #fff; box-shadow: 0 4px 15px rgba(15, 118, 110, 0.25); }
.profile-btn.primary:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(15, 118, 110, 0.35); }
.profile-btn.success { background: linear-gradient(135deg, #10b981, #059669); color: #fff; box-shadow: 0 4px 15px rgba(16, 185, 129, 0.25); }
.profile-btn.success:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(16, 185, 129, 0.35); }
.profile-btn.danger { background: linear-gradient(135deg, #ef4444, #dc2626); color: #fff; box-shadow: 0 4px 15px rgba(239, 68, 68, 0.25); }
.profile-btn.danger:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(239, 68, 68, 0.35); }
.profile-btn.outline { background: #fff; color: #0f766e; border: 2px solid #0f766e; }
.profile-btn.outline:hover { background: #0f766e; color: #fff; }
.profile-btn.call { background: linear-gradient(135deg, #0f766e, #0e7490); color: #fff; box-shadow: 0 4px 15px rgba(15, 118, 110, 0.25); }
.profile-btn.call:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(15, 118, 110, 0.35); }
.phone-link { color: #0f766e; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; transition: all 0.3s ease; }
.phone-link:hover { color: #115e59; }
.profile-reviews { margin-top: 1.5rem; }
.profile-review-item { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 1rem; margin-bottom: 1rem; transition: all 0.3s ease; }
.profile-review-item:hover { box-shadow: 0 5px 20px rgba(15,118,110,0.08); }
.profile-review-header { display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.75rem; }
.profile-review-avatar { width: 40px; height: 40px; border-radius: 10px; background: linear-gradient(135deg, #0f766e, #1e3a8a); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 600; }
.profile-review-info { flex: 1; }
.profile-review-name { font-weight: 600; color: #1e293b; }
.profile-review-date { font-size: 0.8rem; color: #94a3b8; }
.profile-review-stars { color: #f59e0b; }
.profile-review-content { color: #475569; line-height: 1.6; font-size: 0.95rem; }
.profile-alert { display: flex; align-items: center; gap: 0.75rem; padding: 1rem 1.5rem; border-radius: 14px; margin-bottom: 1.5rem; }
.profile-alert.success { background: linear-gradient(135deg, #d1fae5, #a7f3d0); color: #065f46; }
.profile-alert.error { background: linear-gradient(135deg, #fee2e2, #fecaca); color: #991b1b; }
.profile-alert.info { background: linear-gradient(135deg, #dbeafe, #bfdbfe); color: #1e40af; }

.credentials-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem; margin-top: 1rem; }
.credential-item { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 16px; padding: 1.25rem; display: flex; flex-direction: column; gap: 0.75rem; }
.credential-label { font-size: 0.9rem; font-weight: 700; color: #334155; display: flex; align-items: center; gap: 0.5rem; }
.credential-img-wrapper { position: relative; border-radius: 12px; overflow: hidden; border: 1px solid #cbd5e1; cursor: pointer; aspect-ratio: 4/3; background: #f1f5f9; display: flex; align-items: center; justify-content: center; }
.credential-img-wrapper img { width: 100%; height: 100%; object-fit: contain; transition: transform 0.3s ease; }
.credential-img-wrapper:hover img { transform: scale(1.05); }
.credential-img-wrapper .img-overlay { position: absolute; inset: 0; background: rgba(15, 118, 110, 0.4); display: flex; align-items: center; justify-content: center; gap: 0.5rem; color: #fff; font-weight: 600; font-size: 0.9rem; opacity: 0; transition: opacity 0.3s ease; backdrop-filter: blur(2px); }
.credential-img-wrapper:hover .img-overlay { opacity: 1; }

.credential-lightbox { display: none; position: fixed; z-index: 9999; inset: 0; background: rgba(0,0,0,0.85); align-items: center; justify-content: center; opacity: 0; transition: opacity 0.3s ease; }
.credential-lightbox.show { display: flex; opacity: 1; }
.lightbox-content { max-width: 90%; max-height: 90%; object-fit: contain; border-radius: 8px; box-shadow: 0 10px 40px rgba(0,0,0,0.5); transform: scale(0.9); transition: transform 0.3s ease; }
.credential-lightbox.show .lightbox-content { transform: scale(1); }
.lightbox-close { position: absolute; top: 20px; right: 30px; color: #fff; font-size: 40px; font-weight: bold; cursor: pointer; transition: color 0.2s; }
.lightbox-close:hover { color: #cbd5e1; }
.lightbox-download-btn {
    position: absolute;
    top: 25px;
    right: 90px;
    color: #fff;
    background: #0ea5e9;
    border: none;
    padding: 8px 16px;
    border-radius: 8px;
    font-size: 0.9rem;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    cursor: pointer;
    transition: all 0.2s ease;
    box-shadow: 0 4px 12px rgba(14, 165, 233, 0.3);
}
.lightbox-download-btn:hover {
    background: #0284c7;
    transform: translateY(-1px);
    color: #fff;
}


@media (max-width: 767px) {
    .profile-page { padding: 1rem; }
    .profile-stats { grid-template-columns: 1fr; }
    .profile-header { padding: 2rem 1.5rem; }
    .profile-body { padding: 1.5rem; }
    .profile-name { font-size: 1.5rem; }
}
</style>

<script>
if (window.frameElement && window.frameElement.id === 'iframe-profile') {
    document.documentElement.classList.add('in-profile-tab');
}
</script>

<div class="profile-page">
    <div class="profile-container">
        <a href="#" onclick="handleProfileBack(event)" class="profile-back"><i class="bi bi-arrow-left"></i> Quay lại</a>

        <?php if ($success): ?>
            <div class="profile-alert success"><i class="bi bi-check-circle-fill"></i> <?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="profile-alert error"><i class="bi bi-exclamation-circle-fill"></i> <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="profile-card">
            <!-- Header -->
            <div class="profile-header">
                <div class="profile-avatar-wrap avatar-wrapper">
                    <?php if (!empty($user['avatar']) && upload_exists($user['avatar'])): ?>
                        <img src="<?php echo htmlspecialchars(public_url_for($user['avatar'])); ?>" class="profile-avatar" alt="<?php echo htmlspecialchars($user['name']); ?>">
                    <?php else: ?>
                        <div class="profile-avatar-placeholder"><?php echo strtoupper(substr($user['name'], 0, 1)); ?></div>
                    <?php endif; ?>
                    <span class="online-status-dot lg <?php echo is_user_online($user['last_activity'] ?? null) ? 'online' : 'offline'; ?>" title="<?php echo is_user_online($user['last_activity'] ?? null) ? 'Đang trực tuyến' : 'Ngoại tuyến'; ?>"></span>
                </div>
                <h1 class="profile-name">
                    <?php echo htmlspecialchars($user['name']); ?>
                    <?php if (!empty($user['verified'])): ?>
                        <span class="profile-verified"><i class="bi bi-patch-check-fill"></i> Đã xác minh</span>
                    <?php endif; ?>
                </h1>
                <div class="profile-role <?php echo !empty($user['is_admin']) ? 'admin' : ($user['role'] === 'student' ? 'student' : 'patient'); ?>">
                    <i class="bi bi-<?php echo !empty($user['is_admin']) ? 'shield-fill' : ($user['role'] === 'student' ? 'mortarboard-fill' : 'heart-pulse-fill'); ?>"></i>
                    <?php echo htmlspecialchars(get_role_name($user['role'] ?? '', !empty($user['is_admin']))); ?>
                </div>
                <!-- Online Status Badge -->
                <div class="online-status-badge <?php echo is_user_online($user['last_activity'] ?? null) ? 'online' : 'offline'; ?>" style="margin-top: 0.75rem;">
                    <i class="bi bi-circle-fill"></i>
                    <?php echo is_user_online($user['last_activity'] ?? null) ? 'Đang trực tuyến' : 'Ngoại tuyến'; ?>
                </div>
            </div>

            <!-- Stats -->
            <div class="profile-stats">
                <div class="profile-stat rating">
                    <div class="profile-stat-value">
                        <?php if ($avg !== null): ?>
                            <i class="bi bi-star-fill"></i> <?php echo $avg; ?>
                        <?php else: ?>
                            <i class="bi bi-star"></i> --
                        <?php endif; ?>
                    </div>
                    <div class="profile-stat-label">Đánh giá</div>
                </div>
                <div class="profile-stat">
                    <div class="profile-stat-value"><?php echo $totalCount; ?></div>
                    <div class="profile-stat-label">Lượt đánh giá</div>
                </div>
                <div class="profile-stat">
                    <div class="profile-stat-value"><?php echo $postCount; ?></div>
                    <div class="profile-stat-label">Bài đăng</div>
                </div>
            </div>

            <!-- Body -->
            <div class="profile-body">
                <?php if ($user['role'] === 'student'): ?>
                <!-- Academic / Medical Training Info -->
                <div class="profile-section">
                    <div class="profile-section-title"><i class="fa-solid fa-graduation-cap"></i> Thông tin học tập &amp; Đào tạo Y khoa</div>
                    <div class="profile-info-grid">
                        <div class="profile-info-item">
                            <div class="profile-info-icon"><i class="fa-solid fa-hospital-user"></i></div>
                            <div class="profile-info-content">
                                <div class="profile-info-label">Trường đại học</div>
                                <div class="profile-info-value"><?php echo htmlspecialchars($school); ?></div>
                            </div>
                        </div>
                        <div class="profile-info-item">
                            <div class="profile-info-icon"><i class="fa-solid fa-id-card-clip"></i></div>
                            <div class="profile-info-content">
                                <div class="profile-info-label">Mã số sinh viên (MSSV)</div>
                                <div class="profile-info-value"><?php echo htmlspecialchars($studentId); ?></div>
                            </div>
                        </div>
                        <div class="profile-info-item">
                            <div class="profile-info-icon"><i class="fa-solid fa-users-rectangle"></i></div>
                            <div class="profile-info-content">
                                <div class="profile-info-label">Lớp khóa học</div>
                                <div class="profile-info-value"><?php echo htmlspecialchars($classCode); ?></div>
                            </div>
                        </div>
                        <div class="profile-info-item">
                            <div class="profile-info-icon"><i class="fa-solid fa-user-injured"></i></div>
                            <div class="profile-info-content">
                                <div class="profile-info-label">Số bệnh nhân đã chăm sóc</div>
                                <div class="profile-info-value"><?php echo $patientsServedCount; ?> bệnh nhân</div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <?php if ($user['role'] === 'student' && $verificationDocs): ?>
                <!-- Verification Documents -->
                <div class="profile-section">
                    <div class="profile-section-title">
                        <i class="fa-solid fa-certificate"></i> Hồ sơ năng lực &amp; Chứng chỉ y khoa
                        <?php if (isset($verificationDocs['status'])): ?>
                            <span class="badge <?php 
                                echo $verificationDocs['status'] === 'approved' ? 'bg-success' : 
                                    ($verificationDocs['status'] === 'pending' ? 'bg-warning text-dark' : 'bg-danger'); 
                            ?> ms-2" style="font-size: 0.8rem; font-weight: bold; border-radius: 6px;">
                                <?php 
                                echo $verificationDocs['status'] === 'approved' ? 'Đã xác thực chính thức' : 
                                    ($verificationDocs['status'] === 'pending' ? 'Đang chờ Admin phê duyệt' : 'Chưa được phê duyệt'); 
                                ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    <div class="credentials-grid">
                        <?php if (!empty($verificationDocs['document_card'])): ?>
                        <div class="credential-item">
                            <div class="credential-label"><i class="fa-solid fa-id-card"></i> Ảnh thẻ sinh viên</div>
                            <div class="credential-img-wrapper" onclick="openLightbox('<?php echo htmlspecialchars(public_url_for($verificationDocs['document_card'])); ?>')">
                                <img src="<?php echo htmlspecialchars(public_url_for($verificationDocs['document_card'])); ?>" alt="Ảnh thẻ sinh viên">
                                <div class="img-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i> Xem ảnh lớn</div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if (!empty($verificationDocs['document_internship'])): ?>
                        <div class="credential-item">
                            <div class="credential-label"><i class="fa-solid fa-file-signature"></i> Chứng chỉ / Giấy xác nhận thực tập</div>
                            <div class="credential-img-wrapper" onclick="openLightbox('<?php echo htmlspecialchars(public_url_for($verificationDocs['document_internship'])); ?>')">
                                <img src="<?php echo htmlspecialchars(public_url_for($verificationDocs['document_internship'])); ?>" alt="Chứng chỉ / Giấy thực tập">
                                <div class="img-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i> Xem ảnh lớn</div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Contact Info -->
                <div class="profile-section">
                    <div class="profile-section-title"><i class="bi bi-person-lines-fill"></i> Thông tin liên hệ</div>
                    <div class="profile-info-grid">
                        <?php 
                        $canSeePhone = !empty($user['phone']) && (($user['show_phone'] ?? 1) == 1 || is_admin_user() || $user['id'] == ($_SESSION['user_id'] ?? 0));
                        $canSeeEmail = !empty($user['email']) && (($user['show_email'] ?? 1) == 1 || is_admin_user() || $user['id'] == ($_SESSION['user_id'] ?? 0));
                        ?>
                        <?php if ($canSeeEmail): ?>
                        <div class="profile-info-item">
                            <div class="profile-info-icon"><i class="bi bi-envelope-fill"></i></div>
                            <div class="profile-info-content">
                                <div class="profile-info-label">Email</div>
                                <div class="profile-info-value"><?php echo htmlspecialchars($user['email']); ?></div>
                            </div>
                        </div>
                        <?php endif; ?>
                        <?php if ($canSeePhone): ?>
                        <div class="profile-info-item">
                            <div class="profile-info-icon"><i class="bi bi-telephone-fill"></i></div>
                            <div class="profile-info-content">
                                <div class="profile-info-label">Điện thoại</div>
                                <div class="profile-info-value">
                                    <a href="tel:<?php echo htmlspecialchars($user['phone']); ?>" class="phone-link">
                                        <?php echo htmlspecialchars($user['phone']); ?>
                                        <i class="bi bi-telephone-outbound-fill ms-2"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($user['location'])): ?>
                        <div class="profile-info-item">
                            <div class="profile-info-icon"><i class="bi bi-geo-alt-fill"></i></div>
                            <div class="profile-info-content">
                                <div class="profile-info-label">Khu vực</div>
                                <div class="profile-info-value"><?php echo htmlspecialchars($user['location']); ?></div>
                            </div>
                        </div>
                        <?php endif; ?>
                        <div class="profile-info-item">
                            <div class="profile-info-icon"><i class="bi bi-calendar-event-fill"></i></div>
                            <div class="profile-info-content">
                                <div class="profile-info-label">Ngày tham gia</div>
                                <div class="profile-info-value"><?php echo date('d/m/Y', strtotime($user['created_at'])); ?></div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if (!empty($user['bio'])): ?>
                <div class="profile-section">
                    <div class="profile-section-title"><i class="bi bi-info-circle-fill"></i> Giới thiệu</div>
                    <div class="profile-bio">
                        <p><?php echo nl2br(htmlspecialchars($user['bio'])); ?></p>
                    </div>
                </div>
                <?php endif; ?>

                <?php if ($satisfactionPercent !== null): ?>
                <div class="profile-section">
                    <div class="profile-section-title"><i class="bi bi-graph-up"></i> Mức độ hài lòng</div>
                    <div style="background: #f1f5f9; border-radius: 10px; height: 12px; overflow: hidden;">
                        <div style="background: linear-gradient(90deg, #0f766e, #14b8a6); height: 100%; width: <?php echo $satisfactionPercent; ?>%; transition: width 0.5s ease;"></div>
                    </div>
                    <div style="text-align: center; margin-top: 0.5rem; font-weight: 600; color: #0f766e;"><?php echo $satisfactionPercent; ?>% hài lòng</div>
                </div>
                <?php endif; ?>

                <?php if (!empty($recentReviews)): ?>
                <div class="profile-section">
                    <div class="profile-section-title"><i class="bi bi-chat-quote-fill"></i> Đánh giá gần đây</div>
                    <div class="profile-reviews">
                        <?php foreach ($recentReviews as $rv): ?>
                        <div class="profile-review-item">
                            <div class="profile-review-header">
                                <?php if (!empty($rv['rater_avatar']) && upload_exists($rv['rater_avatar'])): ?>
                                    <img src="<?php echo htmlspecialchars(public_url_for($rv['rater_avatar'])); ?>" class="profile-review-avatar" style="object-fit:cover;" alt="">
                                <?php else: ?>
                                    <div class="profile-review-avatar"><?php echo strtoupper(substr($rv['rater_name'], 0, 1)); ?></div>
                                <?php endif; ?>
                                <div class="profile-review-info">
                                    <div class="profile-review-name"><?php echo htmlspecialchars($rv['rater_name']); ?></div>
                                    <div class="profile-review-date"><?php echo date('d/m/Y H:i', strtotime($rv['created_at'])); ?></div>
                                </div>
                                <div class="profile-review-stars">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="bi bi-star<?php echo $i <= $rv['score'] ? '-fill' : ''; ?>"></i>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <?php if (!empty($rv['comment'])): ?>
                            <div class="profile-review-content"><?php echo nl2br(htmlspecialchars($rv['comment'])); ?></div>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Actions -->
                <div class="profile-actions" id="profile-actions">
                    <?php if (is_logged_in() && $_SESSION['user_id'] != $user['id'] && !is_admin_user()): ?>
                        <!-- Friend Button -->
                        <?php if ($friendshipStatus === 'accepted'): ?>
                            <button class="profile-btn success" id="friend-btn" onclick="friendAction('unfriend')">
                                <i class="bi bi-person-check-fill"></i> Bạn bè
                            </button>
                        <?php elseif ($friendshipStatus === 'pending' && $friendshipSender == $_SESSION['user_id']): ?>
                            <button class="profile-btn outline" id="friend-btn" onclick="friendAction('cancel_request')">
                                <i class="bi bi-clock"></i> Đã gửi lời mời
                            </button>
                        <?php elseif ($friendshipStatus === 'pending' && $friendshipSender == $profile_user_id): ?>
                            <button class="profile-btn success" id="friend-btn" onclick="friendAction('accept_request')">
                                <i class="bi bi-check-lg"></i> Chấp nhận kết bạn
                            </button>
                        <?php elseif ($friendshipStatus === 'blocked'): ?>
                            <button class="profile-btn outline" disabled>
                                <i class="bi bi-slash-circle"></i> Đã chặn
                            </button>
                        <?php else: ?>
                            <button class="profile-btn primary" id="friend-btn" onclick="friendAction('send_request')">
                                <i class="bi bi-person-plus-fill"></i> Kết bạn
                            </button>
                        <?php endif; ?>
                        
                        <a href="chat.php?with=<?php echo $user['id']; ?>" onclick="if(window.parent && typeof window.parent.openDirectChat === 'function') { window.parent.openDirectChat(<?php echo $user['id']; ?>); return false; }" class="profile-btn primary">
                            <i class="bi bi-chat-dots-fill"></i> Nhắn tin
                        </a>
                        <a href="video_call.php?with=<?php echo $user['id']; ?>" class="profile-btn call">
                            <i class="bi bi-camera-video-fill"></i> Gọi video
                        </a>
                        <?php if ($canRate): ?>
                            <button class="profile-btn outline" data-bs-toggle="modal" data-bs-target="#rateModal">
                                <i class="bi bi-star-fill"></i> Đánh giá
                            </button>
                        <?php endif; ?>
                    <?php endif; ?>
                    
                    <?php if (is_logged_in() && $_SESSION['user_id'] == $user['id']): ?>
                        <?php
                        if ($isEmbed) {
                            $editUrl = "edit_profile.php?embed=1";
                        } else {
                            $editUrl = ($_SESSION['role'] ?? 'patient') === 'student' 
                                ? "dashboard_student.php?section=profile&title=" . urlencode("Hồ sơ cá nhân")
                                : "dashboard_patient.php?section=profile&title=" . urlencode("Hồ sơ cá nhân");
                        }
                        ?>
                        <a href="<?php echo htmlspecialchars($editUrl); ?>" class="profile-btn primary">
                            <i class="bi bi-pencil-fill"></i> Chỉnh sửa hồ sơ
                        </a>
                    <?php endif; ?>
                    
                    <?php if (is_admin_user()): ?>
                        <form method="post" class="d-inline">
                            <input type="hidden" name="action" value="toggle_verify_user">
                            <input type="hidden" name="user_id" value="<?php echo (int)$user['id']; ?>">
                            <button class="profile-btn <?php echo !empty($user['verified']) ? 'danger' : 'success'; ?>">
                                <i class="bi bi-<?php echo !empty($user['verified']) ? 'x-circle' : 'patch-check'; ?>-fill"></i>
                                <?php echo !empty($user['verified']) ? 'Bỏ xác minh' : 'Xác minh'; ?>
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>


<?php if (is_logged_in() && $_SESSION['user_id'] != $user['id'] && $canRate): ?>
<!-- Rating Modal -->
<div class="modal fade" id="rateModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header" style="background: linear-gradient(135deg, #3b82f6, #1d4ed8); color: #fff; border: none; padding: 1.5rem;">
                <h5 class="modal-title"><i class="bi bi-star-fill me-2"></i>Đánh giá <?php echo htmlspecialchars($user['name']); ?></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" style="padding: 2rem;">
                <form method="post" action="rate.php" id="rating-form">
                    <input type="hidden" name="rated_id" value="<?php echo $user['id']; ?>">
                    <input type="hidden" name="score" id="rating-score" value="<?php echo $existingScore ?? ''; ?>">
                    
                    <div class="text-center mb-4">
                        <div class="star-rating-input" style="font-size: 2.5rem; color: #e2e8f0; cursor: pointer;">
                            <?php for ($s = 1; $s <= 5; $s++): ?>
                                <i class="bi bi-star<?php echo ($existingScore && $s <= $existingScore) ? '-fill' : ''; ?> star-btn" 
                                   data-value="<?php echo $s; ?>" 
                                   style="transition: all 0.2s; <?php echo ($existingScore && $s <= $existingScore) ? 'color: #f59e0b;' : ''; ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <div class="mt-2 text-muted" id="rating-text">Chọn số sao</div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tiêu đề (tùy chọn)</label>
                        <input type="text" class="form-control" name="title" placeholder="Ví dụ: Rất hài lòng" style="border-radius: 10px; padding: 0.75rem 1rem;">
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Nhận xét của bạn</label>
                        <textarea class="form-control" name="comment" rows="4" placeholder="Chia sẻ trải nghiệm của bạn..." style="border-radius: 10px; padding: 0.75rem 1rem;"><?php echo htmlspecialchars($existingComment); ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn w-100" style="background: linear-gradient(135deg, #3b82f6, #1d4ed8); color: #fff; padding: 0.85rem; border-radius: 12px; font-weight: 600;">
                        <i class="bi bi-send-fill me-2"></i>Gửi đánh giá
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const stars = document.querySelectorAll('.star-btn');
    const scoreInput = document.getElementById('rating-score');
    const ratingText = document.getElementById('rating-text');
    const texts = ['', 'Rất tệ', 'Tệ', 'Bình thường', 'Tốt', 'Xuất sắc'];
    
    function updateStars(value) {
        stars.forEach((star, index) => {
            if (index < value) {
                star.classList.remove('bi-star');
                star.classList.add('bi-star-fill');
                star.style.color = '#f59e0b';
            } else {
                star.classList.remove('bi-star-fill');
                star.classList.add('bi-star');
                star.style.color = '#e2e8f0';
            }
        });
        ratingText.textContent = texts[value] || 'Chọn số sao';
    }
    
    stars.forEach(star => {
        star.addEventListener('click', function() {
            const value = parseInt(this.dataset.value);
            scoreInput.value = value;
            updateStars(value);
        });
        
        star.addEventListener('mouseenter', function() {
            const value = parseInt(this.dataset.value);
            updateStars(value);
        });
    });
    
    document.querySelector('.star-rating-input').addEventListener('mouseleave', function() {
        updateStars(parseInt(scoreInput.value) || 0);
    });
    
    // Initialize
    if (scoreInput.value) {
        updateStars(parseInt(scoreInput.value));
    }
    
    // Handle form submit via AJAX
    const ratingForm = document.getElementById('rating-form');
    if (ratingForm) {
        ratingForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Đang gửi...';
            
            fetch('rate.php', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    // Close modal
                    const modal = bootstrap.Modal.getInstance(document.getElementById('rateModal'));
                    if (modal) modal.hide();
                    
                    // Show success message
                    alert('Đánh giá đã được gửi thành công!');
                    
                    // Reload page to update ratings display
                    window.location.reload();
                } else {
                    alert(data.message || 'Có lỗi xảy ra khi gửi đánh giá.');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                }
            })
            .catch(err => {
                console.error('Error:', err);
                alert('Có lỗi xảy ra khi gửi đánh giá.');
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            });
        });
    }
});
</script>
<?php endif; ?>

<?php if (is_logged_in() && $_SESSION['user_id'] != $user['id']): ?>
<script>
function friendAction(action) {
    const btn = document.getElementById('friend-btn');
    if (!btn) return;
    
    btn.disabled = true;
    btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Đang xử lý...';
    
    const formData = new FormData();
    formData.append('action', action);
    formData.append('friend_id', <?php echo $profile_user_id; ?>);
    
    fetch('friend_action.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            // Update button based on new status
            updateFriendButton(data.status);
        } else {
            alert(data.message || 'Có lỗi xảy ra');
            btn.disabled = false;
        }
    })
    .catch(() => {
        alert('Có lỗi xảy ra');
        btn.disabled = false;
    });
}

function updateFriendButton(status) {
    const btn = document.getElementById('friend-btn');
    if (!btn) return;
    
    btn.disabled = false;
    
    switch(status) {
        case 'friends':
            btn.className = 'profile-btn success';
            btn.innerHTML = '<i class="bi bi-person-check-fill"></i> Bạn bè';
            btn.onclick = () => friendAction('unfriend');
            break;
        case 'pending_sent':
            btn.className = 'profile-btn outline';
            btn.innerHTML = '<i class="bi bi-clock"></i> Đã gửi lời mời';
            btn.onclick = () => friendAction('cancel_request');
            break;
        case 'pending_received':
            btn.className = 'profile-btn success';
            btn.innerHTML = '<i class="bi bi-check-lg"></i> Chấp nhận kết bạn';
            btn.onclick = () => friendAction('accept_request');
            break;
        case 'blocked':
            btn.className = 'profile-btn outline';
            btn.innerHTML = '<i class="bi bi-slash-circle"></i> Đã chặn';
            btn.disabled = true;
            break;
        default:
            btn.className = 'profile-btn primary';
            btn.innerHTML = '<i class="bi bi-person-plus-fill"></i> Kết bạn';
            btn.onclick = () => friendAction('send_request');
    }
}
</script>
<?php endif; ?>

<!-- Call Phone Modal -->
<div class="modal fade" id="callModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header" style="background: linear-gradient(135deg, #3b82f6, #1d4ed8); color: #fff; border: none; padding: 1.25rem;">
                <h5 class="modal-title"><i class="bi bi-telephone-fill me-2"></i>Gọi điện</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center" style="padding: 2rem;">
                <div style="font-size: 3rem; color: #3b82f6; margin-bottom: 1rem;">
                    <i class="bi bi-telephone-fill"></i>
                </div>
                <p style="color: #64748b; margin-bottom: 0.5rem;">Số điện thoại:</p>
                <p id="phoneNumber" style="font-size: 1.5rem; font-weight: 700; color: #1e293b; margin-bottom: 1.5rem;"></p>
                <div class="d-grid gap-2">
                    <a id="callLink" href="#" class="btn btn-lg" style="background: linear-gradient(135deg, #3b82f6, #1d4ed8); color: #fff; border-radius: 12px;">
                        <i class="bi bi-telephone-outbound-fill me-2"></i>Gọi ngay
                    </a>
                    <button type="button" class="btn btn-outline-secondary" onclick="copyPhone()" style="border-radius: 12px;">
                        <i class="bi bi-clipboard me-2"></i>Sao chép số
                    </button>
                </div>
                <p id="copySuccess" style="color: #3b82f6; margin-top: 1rem; display: none;">
                    <i class="bi bi-check-circle-fill"></i> Đã sao chép!
                </p>
            </div>
        </div>
    </div>
</div>

<script>
function handleProfileBack(e) {
    e.preventDefault();
    // Nếu đang chạy trong Iframe Xem Hồ sơ của Dashboard
    if (window.parent && typeof window.parent.closeProfileViewInDashboard === 'function' && window.frameElement && window.frameElement.id === 'iframe-view-profile') {
        window.parent.closeProfileViewInDashboard();
        return;
    }
    
    // Nếu chạy trong các iframe khác (như danh sách bạn bè, lịch sử) và có lịch sử đi trước
    if (window.history.length > 1 && document.referrer && document.referrer !== "" && document.referrer.indexOf(window.location.host) !== -1) {
        window.history.back();
    } else if (window.parent && typeof window.parent.showSection === 'function') {
        if (window.parent.currentActiveSectionId) {
            window.parent.showSection(window.parent.currentActiveSectionId, '');
        } else {
            window.parent.showSection('welcome', 'Bảng điều khiển');
        }
    } else {
        if (window.opener || window.history.length <= 1) {
            window.close();
        }
        setTimeout(function() {
            window.location.href = 'index.php';
        }, 200);
    }
}

let currentPhone = '';

function handleCall(event, phone) {
    // Kiểm tra nếu là thiết bị di động thì cho phép gọi trực tiếp
    if (/Android|iPhone|iPad|iPod/i.test(navigator.userAgent)) {
        return true; // Cho phép link tel: hoạt động bình thường
    }
    
    // Trên máy tính, hiển thị modal
    event.preventDefault();
    currentPhone = phone;
    document.getElementById('phoneNumber').textContent = phone;
    document.getElementById('callLink').href = 'tel:' + phone;
    new bootstrap.Modal(document.getElementById('callModal')).show();
}

function copyPhone() {
    navigator.clipboard.writeText(currentPhone).then(function() {
        document.getElementById('copySuccess').style.display = 'block';
        setTimeout(function() {
            document.getElementById('copySuccess').style.display = 'none';
        }, 2000);
    });
}

function openLightbox(imgUrl) {
    const lightbox = document.getElementById('credentialLightbox');
    const lightboxImg = document.getElementById('lightboxImg');
    const downloadBtn = document.getElementById('lightboxDownloadBtn');
    if (lightbox && lightboxImg) {
        lightboxImg.src = imgUrl;
        if (downloadBtn) {
            downloadBtn.href = imgUrl;
            const filename = imgUrl.substring(imgUrl.lastIndexOf('/') + 1);
            downloadBtn.setAttribute('download', filename);
        }
        lightbox.classList.add('show');
        document.body.style.overflow = 'hidden';
    }
}

function closeLightbox() {
    const lightbox = document.getElementById('credentialLightbox');
    if (lightbox) {
        lightbox.classList.remove('show');
        document.body.style.overflow = '';
    }
}

// Clean up parent URL's 'mode' parameter if embedded to prevent lingering edit state
if (window.parent && window.parent.history && typeof window.parent.history.replaceState === 'function') {
    try {
        const parentUrl = new URL(window.parent.location.href);
        if (parentUrl.searchParams.has('mode')) {
            parentUrl.searchParams.delete('mode');
            window.parent.history.replaceState({}, '', parentUrl.toString());
        }
    } catch (e) {
        console.error('Failed to update parent URL:', e);
    }
}
</script>

<!-- Lightbox Modal for Credentials -->
<div id="credentialLightbox" class="credential-lightbox" onclick="closeLightbox()">
    <a id="lightboxDownloadBtn" href="" download class="lightbox-download-btn" onclick="event.stopPropagation();">
        <i class="bi bi-download"></i> Tải ảnh về
    </a>
    <span class="lightbox-close" onclick="closeLightbox()">&times;</span>
    <img class="lightbox-content" id="lightboxImg" alt="" onclick="event.stopPropagation();">
</div>

<?php if ($isEmbed): ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php else: ?>
  <?php if (is_admin_user()): ?>
      </div>
    </main>
  </div>
  <script>
    function toggleSidebar() {
      var sidebar = document.querySelector('.dashboard-sidebar');
      var overlay = document.querySelector('.sidebar-overlay');
      if (sidebar) sidebar.classList.toggle('show');
      if (overlay) overlay.classList.toggle('show');
    }

    function closeSidebar() {
      var sidebar = document.querySelector('.dashboard-sidebar');
      var overlay = document.querySelector('.sidebar-overlay');
      if (sidebar) sidebar.classList.remove('show');
      if (overlay) overlay.classList.remove('show');
    }
  </script>
  <?php endif; ?>
  <?php require_once 'footer.php'; ?>
<?php endif; ?>
