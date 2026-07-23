<?php
/**
 * ChatBot Widget for Patient Dashboard
 * Provides automated responses for common healthcare questions
 */

// Predefined responses for the chatbot
$chatbot_responses = [
    'greeting' => [
        'keywords' => ['xin chào', 'hello', 'hi', 'chào', 'hey'],
        'response' => 'Xin chào! Tôi là trợ lý ảo của hệ thống Kết nối Y tế. Tôi có thể giúp bạn với các câu hỏi về dịch vụ chăm sóc sức khỏe, cách đăng tin tuyển dụng, hoặc tìm sinh viên y khoa phù hợp. Bạn cần hỗ trợ gì?'
    ],
    'post_help' => [
        'keywords' => ['đăng tin', 'tạo tin', 'đăng bài', 'tuyển dụng', 'tìm người'],
        'response' => 'Để đăng tin tuyển dụng sinh viên y khoa:\n1. Nhấn nút "Tạo tin tuyển dụng" trên dashboard\n2. Điền đầy đủ thông tin: tiêu đề, mô tả công việc, khu vực, mức lương đề xuất\n3. Nhấn "Đăng tin"\n\nSau khi đăng, sinh viên sẽ có thể xem và liên hệ với bạn.'
    ],
    'find_student' => [
        'keywords' => ['tìm sinh viên', 'sinh viên y', 'chăm sóc', 'hỗ trợ y tế'],
        'response' => 'Để tìm sinh viên y khoa phù hợp:\n1. Xem danh sách "Tin ứng tuyển" trên trang chủ\n2. Lọc theo khu vực và chuyên khoa\n3. Xem hồ sơ và đánh giá của sinh viên\n4. Nhấn "Liên hệ" để nhắn tin trực tiếp\n\nBạn cũng có thể đăng tin tuyển dụng để sinh viên chủ động liên hệ.'
    ],
    'payment' => [
        'keywords' => ['thanh toán', 'giá', 'chi phí', 'phí', 'tiền', 'trả'],
        'response' => 'Hệ thống Kết nối Y tế hoàn toàn MIỄN PHÍ cho việc đăng tin và kết nối. Về chi phí dịch vụ chăm sóc, bạn và sinh viên sẽ tự thỏa thuận trực tiếp. Chúng tôi khuyến nghị thảo luận rõ ràng về mức thù lao trước khi bắt đầu hợp tác.'
    ],
    'safety' => [
        'keywords' => ['an toàn', 'xác minh', 'tin cậy', 'uy tín', 'lừa đảo'],
        'response' => 'Để đảm bảo an toàn:\n✅ Chỉ liên hệ với sinh viên đã được XÁC MINH (có dấu tick xanh)\n✅ Kiểm tra đánh giá và nhận xét từ người dùng khác\n✅ Trao đổi qua hệ thống tin nhắn trước khi gặp mặt\n✅ Báo cáo ngay nếu phát hiện hành vi đáng ngờ\n\nNếu gặp vấn đề, hãy liên hệ bộ phận hỗ trợ.'
    ],
    'contact' => [
        'keywords' => ['liên hệ', 'hỗ trợ', 'support', 'giúp đỡ', 'admin'],
        'response' => 'Bạn có thể liên hệ hỗ trợ qua:\n📧 Email: tramtankhatv@gmail.com\n💬 Tin nhắn hệ thống: Vào mục "Thông báo" để xem tin từ Admin\n📝 Gửi yêu cầu: Vào trang "Hỗ trợ" để gửi phản hồi\n\nChúng tôi sẽ phản hồi trong vòng 24 giờ làm việc.'
    ],
    'rating' => [
        'keywords' => ['đánh giá', 'review', 'nhận xét', 'sao', 'rating'],
        'response' => 'Hệ thống đánh giá giúp xây dựng uy tín:\n⭐ Sau khi hoàn thành dịch vụ, bạn có thể đánh giá sinh viên\n⭐ Đánh giá từ 1-5 sao kèm nhận xét\n⭐ Đánh giá tốt giúp sinh viên được nhiều người tin tưởng\n\nHãy đánh giá công bằng để giúp cộng đồng!'
    ],
    'message' => [
        'keywords' => ['tin nhắn', 'nhắn tin', 'chat', 'trò chuyện', 'message'],
        'response' => 'Để nhắn tin với sinh viên:\n1. Vào trang hồ sơ của sinh viên\n2. Nhấn nút "Nhắn tin"\n3. Hoặc vào mục "Tin nhắn" trên menu để xem tất cả cuộc trò chuyện\n\nTin nhắn được lưu trữ an toàn trên hệ thống.'
    ],
    'default' => [
        'response' => 'Xin lỗi, tôi chưa hiểu câu hỏi của bạn. Bạn có thể hỏi về:\n• Cách đăng tin tuyển dụng\n• Tìm sinh viên y khoa\n• Hệ thống đánh giá\n• Cách nhắn tin\n• Vấn đề an toàn\n• Liên hệ hỗ trợ\n\nHoặc gõ "menu" để xem danh sách chức năng.'
    ],
    'menu' => [
        'keywords' => ['menu', 'danh sách', 'chức năng', 'help', 'trợ giúp'],
        'response' => '📋 DANH SÁCH CHỨC NĂNG:\n\n1️⃣ Đăng tin tuyển dụng - Tìm sinh viên chăm sóc\n2️⃣ Tìm sinh viên - Xem danh sách ứng viên\n3️⃣ Tin nhắn - Liên hệ trực tiếp\n4️⃣ Đánh giá - Nhận xét sau dịch vụ\n5️⃣ Yêu thích - Lưu bài đăng quan tâm\n6️⃣ Hỗ trợ - Liên hệ admin\n\nGõ từ khóa để biết thêm chi tiết!'
    ]
];
?>

<!-- ChatBot Widget HTML -->
<div id="chatbot-widget" class="chatbot-widget">
    <!-- Toggle Button -->
    <button id="chatbot-toggle" class="chatbot-toggle" title="Trợ lý Y tế">
        <span class="chatbot-toggle-icon">👨‍⚕️</span>
        <span class="chatbot-toggle-close">✕</span>
        <span class="chatbot-pulse"></span>
    </button>
    
    <!-- Chat Window -->
    <div id="chatbot-window" class="chatbot-window">
        <div class="chatbot-header">
            <div class="chatbot-header-info">
                <div class="chatbot-avatar">👨‍⚕️</div>
                <div>
                    <h6 class="chatbot-name">Trợ lý Y tế</h6>
                    <span class="chatbot-status"><i class="bi bi-circle-fill"></i> Đang hoạt động</span>
                </div>
            </div>
            <button id="chatbot-minimize" class="chatbot-minimize" title="Thu nhỏ">
                <i class="bi bi-dash-lg"></i>
            </button>
        </div>
        
        <div id="chatbot-messages" class="chatbot-messages">
            <!-- Welcome message -->
            <div class="chatbot-message bot">
                <div class="message-avatar">👨‍⚕️</div>
                <div class="message-content">
                    <p>Xin chào! 👋 Tôi là trợ lý ảo của hệ thống Kết nối Y tế.</p>
                    <p>Tôi có thể giúp bạn với các câu hỏi về:</p>
                    <ul>
                        <li>Đăng tin tuyển dụng</li>
                        <li>Tìm sinh viên y khoa</li>
                        <li>Hệ thống đánh giá</li>
                        <li>Cách sử dụng tin nhắn</li>
                    </ul>
                    <p>Hãy hỏi tôi bất cứ điều gì! 😊</p>
                </div>
            </div>
        </div>
        
        <div class="chatbot-quick-replies">
            <button class="quick-reply" data-message="Cách đăng tin tuyển dụng">📢 Đăng tin</button>
            <button class="quick-reply" data-message="Tìm sinh viên y khoa">🔍 Tìm SV</button>
            <button class="quick-reply" data-message="Hệ thống đánh giá">⭐ Đánh giá</button>
            <button class="quick-reply" data-message="Liên hệ hỗ trợ">📞 Hỗ trợ</button>
        </div>
        
        <div class="chatbot-input-area">
            <input type="text" id="chatbot-input" class="chatbot-input" placeholder="Nhập câu hỏi của bạn..." autocomplete="off">
            <button id="chatbot-send" class="chatbot-send" title="Gửi">
                <i class="bi bi-send-fill"></i>
            </button>
        </div>
    </div>
</div>

<style>
/* ChatBot Widget Styles */
.chatbot-widget {
    position: fixed;
    bottom: 24px;
    right: 24px;
    z-index: 9999;
    font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
}

/* Toggle Button */
.chatbot-toggle {
    width: 64px;
    height: 64px;
    border-radius: 50%;
    background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
    border: none;
    cursor: pointer;
    box-shadow: 0 8px 32px rgba(59, 130, 246, 0.4);
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.chatbot-toggle:hover {
    transform: scale(1.1);
    box-shadow: 0 12px 40px rgba(59, 130, 246, 0.5);
}

.chatbot-toggle-icon,
.chatbot-toggle-close {
    font-size: 1.75rem;
    transition: all 0.3s ease;
    position: absolute;
}

.chatbot-toggle-close {
    opacity: 0;
    transform: rotate(-90deg) scale(0.5);
    color: #fff;
    font-size: 1.5rem;
}

.chatbot-widget.active .chatbot-toggle-icon {
    opacity: 0;
    transform: rotate(90deg) scale(0.5);
}

.chatbot-widget.active .chatbot-toggle-close {
    opacity: 1;
    transform: rotate(0) scale(1);
}

.chatbot-pulse {
    position: absolute;
    width: 100%;
    height: 100%;
    border-radius: 50%;
    background: rgba(59, 130, 246, 0.4);
    animation: chatbot-pulse 2s infinite;
}

.chatbot-widget.active .chatbot-pulse {
    display: none;
}

@keyframes chatbot-pulse {
    0% { transform: scale(1); opacity: 0.8; }
    100% { transform: scale(1.5); opacity: 0; }
}
</style>

<style>
/* Chat Window */
.chatbot-window {
    position: absolute;
    bottom: 80px;
    right: 0;
    width: 380px;
    max-width: calc(100vw - 48px);
    height: 520px;
    max-height: calc(100vh - 150px);
    background: #fff;
    border-radius: 24px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15), 0 0 0 1px rgba(0, 0, 0, 0.05);
    display: flex;
    flex-direction: column;
    overflow: hidden;
    opacity: 0;
    visibility: hidden;
    transform: translateY(20px) scale(0.95);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.chatbot-widget.active .chatbot-window {
    opacity: 1;
    visibility: visible;
    transform: translateY(0) scale(1);
}

/* Header */
.chatbot-header {
    background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
    padding: 1rem 1.25rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-shrink: 0;
}

.chatbot-header-info {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.chatbot-avatar {
    width: 44px;
    height: 44px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}

.chatbot-name {
    color: #fff;
    font-size: 1rem;
    font-weight: 700;
    margin: 0;
}

.chatbot-status {
    color: rgba(255, 255, 255, 0.85);
    font-size: 0.8rem;
    display: flex;
    align-items: center;
    gap: 0.35rem;
}

.chatbot-status i {
    color: #4ade80;
    font-size: 0.5rem;
    animation: status-pulse 2s infinite;
}

@keyframes status-pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

.chatbot-minimize {
    width: 36px;
    height: 36px;
    background: rgba(255, 255, 255, 0.15);
    border: none;
    border-radius: 10px;
    color: #fff;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.chatbot-minimize:hover {
    background: rgba(255, 255, 255, 0.25);
}
</style>

<style>
/* Messages Area */
.chatbot-messages {
    flex: 1;
    overflow-y: auto;
    padding: 1rem;
    display: flex;
    flex-direction: column;
    gap: 1rem;
    background: linear-gradient(180deg, #f8fafc 0%, #fff 100%);
}

.chatbot-messages::-webkit-scrollbar {
    width: 5px;
}

.chatbot-messages::-webkit-scrollbar-track {
    background: #f1f5f9;
}

.chatbot-messages::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 3px;
}

.chatbot-message {
    display: flex;
    gap: 0.75rem;
    max-width: 90%;
    animation: message-in 0.3s ease-out;
}

@keyframes message-in {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.chatbot-message.bot {
    align-self: flex-start;
}

.chatbot-message.user {
    align-self: flex-end;
    flex-direction: row-reverse;
}

.message-avatar {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
    flex-shrink: 0;
}

.chatbot-message.bot .message-avatar {
    background: linear-gradient(135deg, #dbeafe, #bfdbfe);
}

.chatbot-message.user .message-avatar {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: #fff;
}

.message-content {
    padding: 0.85rem 1rem;
    border-radius: 16px;
    font-size: 0.9rem;
    line-height: 1.6;
}

.chatbot-message.bot .message-content {
    background: #fff;
    color: #1e293b;
    border: 1px solid #e2e8f0;
    border-bottom-left-radius: 4px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
}

.chatbot-message.user .message-content {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: #fff;
    border-bottom-right-radius: 4px;
}

.message-content p {
    margin: 0 0 0.5rem;
}

.message-content p:last-child {
    margin-bottom: 0;
}

.message-content a {
    color: #2563eb;
    text-decoration: underline;
    font-weight: 600;
}

.chatbot-message.user .message-content a {
    color: #ffffff;
    text-decoration: underline;
}

.message-content ul {
    margin: 0.5rem 0;
    padding-left: 1.25rem;
}

.message-content li {
    margin-bottom: 0.25rem;
}
</style>

<style>
/* Quick Replies */
.chatbot-quick-replies {
    padding: 0.75rem 1rem;
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    background: #f8fafc;
    border-top: 1px solid #e2e8f0;
}

.quick-reply {
    padding: 0.5rem 0.85rem;
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 500;
    color: #3b82f6;
    cursor: pointer;
    transition: all 0.3s ease;
    white-space: nowrap;
}

.quick-reply:hover {
    background: #3b82f6;
    color: #fff;
    border-color: #3b82f6;
    transform: translateY(-2px);
}

/* Input Area */
.chatbot-input-area {
    padding: 1rem;
    background: #fff;
    border-top: 1px solid #e2e8f0;
    display: flex;
    gap: 0.75rem;
    flex-shrink: 0;
}

.chatbot-input {
    flex: 1;
    padding: 0.75rem 1rem;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    outline: none;
}

.chatbot-input:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
}

.chatbot-input::placeholder {
    color: #94a3b8;
}

.chatbot-send {
    width: 44px;
    height: 44px;
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    border: none;
    border-radius: 12px;
    color: #fff;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    flex-shrink: 0;
}

.chatbot-send:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4);
}

.chatbot-send:active {
    transform: scale(0.95);
}

/* Typing Indicator */
.typing-indicator {
    display: flex;
    gap: 4px;
    padding: 0.75rem 1rem;
}

.typing-indicator span {
    width: 8px;
    height: 8px;
    background: #94a3b8;
    border-radius: 50%;
    animation: typing 1.4s infinite ease-in-out;
}

.typing-indicator span:nth-child(1) { animation-delay: 0s; }
.typing-indicator span:nth-child(2) { animation-delay: 0.2s; }
.typing-indicator span:nth-child(3) { animation-delay: 0.4s; }

@keyframes typing {
    0%, 60%, 100% { transform: translateY(0); }
    30% { transform: translateY(-8px); }
}

/* Mobile Responsive */
@media (max-width: 480px) {
    .chatbot-widget {
        bottom: 16px;
        right: 16px;
    }
    
    .chatbot-window {
        width: calc(100vw - 32px);
        height: calc(100vh - 120px);
        bottom: 72px;
        right: -8px;
    }
    
    .chatbot-toggle {
        width: 56px;
        height: 56px;
    }
}

/* Inline card styles for floating chatbot widget (giống hệt trang full-screen nhưng thu nhỏ gọn gàng) */
.student-cards-wrap { margin-top:.75rem; width: 100%; text-align: left; box-sizing: border-box !important; }
.student-cards-label { font-size:.72rem; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:.05em; margin-bottom:.4rem; box-sizing: border-box !important; }
.student-card-mini {
  display:flex; flex-direction: column; gap:.5rem;
  background:linear-gradient(135deg,#f8fafc,#eff6ff);
  border:1px solid #bfdbfe; border-radius:12px;
  padding:.65rem; margin-bottom:.5rem;
  transition:all .2s ease; width: 100%;
  box-sizing: border-box !important;
}
.student-card-mini:hover { background:linear-gradient(135deg,#eff6ff,#dbeafe); transform:translateX(3px); box-shadow:0 4px 16px rgba(37,99,235,.1); }
.student-card-main { display:flex; align-items:center; gap:.5rem; width:100%; flex-wrap: wrap !important; box-sizing: border-box !important; }
.student-mini-avatar {
  width:38px; height:38px; border-radius:10px;
  background:linear-gradient(135deg,#dbeafe,#bfdbfe);
  display:flex; align-items:center; justify-content:center;
  font-size:1.1rem; flex-shrink:0; overflow:hidden; position:relative;
  box-sizing: border-box !important;
}
.student-mini-avatar img { width:100%; height:100%; object-fit:cover; border-radius:10px; }
.online-badge-lg { position:absolute; bottom:-1px; right:-1px; width:10px; height:10px; background:#22c55e; border-radius:50%; border:2px solid #fff; }
.student-mini-info { flex:1; min-width:0; box-sizing: border-box !important; }
.student-mini-name { font-size:.82rem; font-weight:700; color:#1e293b; line-height: 1.2; }
.student-mini-school { font-size:.7rem; color:#64748b; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; margin-top: 1px; }
.student-mini-rating { font-size:.7rem; color:#f59e0b; margin-top: 1px; }
.student-mini-actions { display:flex; gap:.4rem; width: 100% !important; margin-top: 0.25rem; box-sizing: border-box !important; }
.student-mini-actions .s-btn { flex: 1 !important; justify-content: center !important; }
.matched-post-box {
  width:100%; margin-top:.25rem;
  background:linear-gradient(135deg,#fefce8,#fef9c3);
  border:1px solid #fde68a; border-radius:8px;
  padding:.45rem .6rem; font-size:.7rem; box-sizing: border-box !important;
}
.matched-post-label { font-weight:700; color:#92400e; margin-bottom:.15rem; display:flex; align-items:center; gap:.25rem; }
.matched-post-title { font-weight:600; color:#1e293b; margin-bottom:.15rem; }
.matched-post-snippet { color:#475569; line-height:1.4; }
.matched-post-link { display:inline-flex; align-items:center; gap:.2rem; margin-top:.3rem; color:#2563eb; font-weight:600; text-decoration:none; font-size:.68rem; }
.matched-post-link:hover { text-decoration:underline; }
.s-btn {
  padding:.35rem .5rem; border-radius:8px; border:none;
  font-size:.7rem; font-weight:600; cursor:pointer; transition:all .2s;
  text-decoration:none; display:inline-flex; align-items:center; gap:.2rem;
  box-sizing: border-box !important;
}
.s-btn.profile { background:#eff6ff; color:#2563eb; border:1px solid #bfdbfe; }
.s-btn.profile:hover { background:#2563eb; color:#fff; }
.s-btn.msg { background:#0ea5e9; color:#fff; }
.s-btn.msg:hover { background:#0284c7; }
.s-btn.post-btn { background:#fef3c7; color:#92400e; border:1px solid #fde68a; }
.s-btn.post-btn:hover { background:#f59e0b; color:#fff; }
.no-students-note { font-size:.75rem; color:#94a3b8; font-style:italic; }

/* Patient cards for student AI — màu xanh lá/emerald */
.patient-card-mini {
  display:flex; flex-direction: column; gap:.5rem;
  background:linear-gradient(135deg,#f0fdf4,#dcfce7);
  border:1px solid #86efac; border-radius:12px;
  padding:.65rem; margin-bottom:.5rem;
  transition:all .2s ease; width: 100%;
  box-sizing: border-box !important;
}
.patient-card-mini:hover { background:linear-gradient(135deg,#dcfce7,#bbf7d0); transform:translateX(3px); box-shadow:0 4px 16px rgba(16,185,129,.12); }
.patient-mini-avatar {
  width:38px; height:38px; border-radius:10px;
  background:linear-gradient(135deg,#d1fae5,#a7f3d0);
  display:flex; align-items:center; justify-content:center;
  font-size:1.1rem; flex-shrink:0; overflow:hidden; position:relative;
  box-sizing: border-box !important;
}
.patient-mini-avatar img { width:100%; height:100%; object-fit:cover; border-radius:10px; }
.patient-mini-name { font-size:.82rem; font-weight:700; color:#064e3b; line-height: 1.2; }
.patient-mini-loc { font-size:.7rem; color:#047857; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; margin-top: 1px; }
.patient-mini-post { font-size:.7rem; color:#374151; font-style:italic; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; margin-top: 1px; }
.patient-post-open  { color:#16a34a; font-weight:700; font-size:.65rem; background:#dcfce7; padding:.1rem .3rem; border-radius:4px; }
.patient-post-taken { color:#7c3aed; font-weight:700; font-size:.65rem; background:#ede9fe; padding:.1rem .3rem; border-radius:4px; }
.s-btn.patient-view { background:#d1fae5; color:#065f46; border:1px solid #6ee7b7; }
.s-btn.patient-view:hover { background:#10b981; color:#fff; }
.s-btn.patient-post { background:#fef3c7; color:#92400e; border:1px solid #fde68a; }
.s-btn.patient-post:hover { background:#f59e0b; color:#fff; }

.source-badge{display:inline-flex;align-items:center;gap:.3rem;font-size:.62rem;padding:.15rem .4rem;border-radius:20px;margin-top:.4rem;}
.source-badge.gemini{background:rgba(245,158,11,.15);color:#fbbf24;border:1px solid rgba(245,158,11,.3);}
.source-badge.fallback{background:rgba(100,116,139,.15);color:#94a3b8;border:1px solid rgba(100,116,139,.3);}
</style>

<script>
// Load marked.js dynamically if not present
if (typeof marked === 'undefined') {
    const script = document.createElement('script');
    script.src = 'https://cdn.jsdelivr.net/npm/marked/marked.min.js';
    document.head.appendChild(script);
}

document.addEventListener('DOMContentLoaded', function() {
    const widget = document.getElementById('chatbot-widget');
    const toggle = document.getElementById('chatbot-toggle');
    const minimize = document.getElementById('chatbot-minimize');
    const messagesContainer = document.getElementById('chatbot-messages');
    const input = document.getElementById('chatbot-input');
    const sendBtn = document.getElementById('chatbot-send');
    const quickReplies = document.querySelectorAll('.quick-reply');
    
    // Toggle chat window
    toggle.addEventListener('click', function() {
        widget.classList.toggle('active');
        if (widget.classList.contains('active')) {
            input.focus();
        }
    });
    
    minimize.addEventListener('click', function() {
        widget.classList.remove('active');
    });
    
    // Format text with marked or simple fallback
    function formatText(t){
      if (typeof marked !== 'undefined') {
        return marked.parse(t);
      }
      return t.replace(/\*\*(.*?)\*\*/g,'<strong>$1</strong>').replace(/\n/g,'<br>').replace(/•/g,'<br>•');
    }
    
    function escHtml(s){
      if(!s)return '';
      return s.replace(/&/g,"&amp;").replace(/</g,"&lt;").replace(/>/g,"&gt;").replace(/"/g,"&quot;").replace(/'/g,"&#039;");
    }

    // Add message with structured cards support
    function addMessage(content, isUser = false, source = null, studentsData = null, recruitmentsData = null, adminData = null, patientsForStudentData = null) {
        const messageDiv = document.createElement('div');
        messageDiv.className = 'chatbot-message ' + (isUser ? 'user' : 'bot');
        
        const avatar = document.createElement('div');
        avatar.className = 'message-avatar';
        avatar.textContent = isUser ? '👤' : '👨‍⚕️';
        
        const contentDiv = document.createElement('div');
        contentDiv.className = 'message-content';
        contentDiv.innerHTML = formatText(content);
        
        if (!isUser && source) {
            const b = document.createElement('span');
            b.className = 'source-badge ' + (source === 'gemini' ? 'gemini' : 'fallback');
            b.innerHTML = source === 'gemini' ? '<i class="bi bi-stars"></i> Gemini AI' : '<i class="bi bi-cpu"></i> Trợ lý nội bộ';
            contentDiv.appendChild(b);
        }
        
        messageDiv.appendChild(avatar);
        messageDiv.appendChild(contentDiv);
        messagesContainer.appendChild(messageDiv);
        
        // Append cards directly to messagesContainer (below the bubble, occupying full widget width)
        if (!isUser && studentsData) {
            messagesContainer.appendChild(renderStudentCards(studentsData));
        }
        if (!isUser && recruitmentsData) {
            messagesContainer.appendChild(renderRecruitmentCards(recruitmentsData));
        }
        if (!isUser && patientsForStudentData) {
            messagesContainer.appendChild(renderPatientCards(patientsForStudentData));
        }
        if (!isUser && adminData) {
            messagesContainer.appendChild(renderAdminActionCards(adminData));
        }
        
        // Scroll to bottom
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }
    
    // Cards rendering helpers (giống hệt ai_assistant.php)
    function renderStudentCards(sd){
      const wrap=document.createElement('div');wrap.className='student-cards-wrap';
      const spec=sd.specialty?' — Chuyên khoa <strong>'+escHtml(sd.specialty)+'</strong>':'';
      const allEmpty=(!sd.matched_students||sd.matched_students.length===0)&&(!sd.suggested_students||sd.suggested_students.length===0);

      if(allEmpty){
        const lbl=document.createElement('div');lbl.className='student-cards-label';
        lbl.innerHTML='🔍 Sinh viên phù hợp'+spec;
        wrap.appendChild(lbl);
        const n=document.createElement('div');n.className='no-students-note';
        n.innerHTML='⚠️ Chưa có sinh viên phù hợp.<br>Hãy <a href="create_recruitment.php" style="color:#2563eb;font-weight:600">đăng tin tuyển dụng</a> để nhận liên hệ!';
        wrap.appendChild(n);return wrap;
      }

      if(sd.matched_students && sd.matched_students.length>0){
        const lbl=document.createElement('div');lbl.className='student-cards-label';
        lbl.innerHTML='✅ Sinh viên phù hợp'+spec;
        wrap.appendChild(lbl);
        sd.matched_students.forEach(function(s){ wrap.appendChild(buildStudentCard(s)); });
      }

      if(!sd.matched_students || sd.matched_students.length===0){
        const lbl=document.createElement('div');lbl.className='student-cards-label';
        lbl.innerHTML='🔍 Tìm sinh viên'+spec;
        wrap.appendChild(lbl);
        const note=document.createElement('div');note.className='no-students-note';
        note.style.marginBottom='.6rem';
        note.innerHTML='⚠️ Chưa có sinh viên chuyên về <strong>'+(sd.specialty||'bệnh lý này')+'</strong>.';
        wrap.appendChild(note);
      }

      if(sd.suggested_students && sd.suggested_students.length>0){
        const slbl=document.createElement('div');slbl.className='student-cards-label';
        slbl.style.marginTop='.6rem';
        slbl.innerHTML='👥 Sinh viên gợi ý khác';
        wrap.appendChild(slbl);
        sd.suggested_students.forEach(function(s){ wrap.appendChild(buildStudentCard(s)); });
      }
      return wrap;
    }

    function buildStudentCard(s){
      const card=document.createElement('div');card.className='student-card-mini';
      const mainRow=document.createElement('div');mainRow.className='student-card-main';
      const av=document.createElement('div');av.className='student-mini-avatar';
      if(s.avatar){const img=document.createElement('img');img.src=s.avatar;img.alt=s.name;av.appendChild(img);}
      else{av.textContent='🧑‍⚕️';}
      if(s.is_online){const dot=document.createElement('span');dot.className='online-badge-lg';av.appendChild(dot);}
      const info=document.createElement('div');info.className='student-mini-info';
      const nm=document.createElement('div');nm.className='student-mini-name';
      nm.textContent=(s.name||'Sinh viên')+(s.verified?' ✅':'');
      const sc=document.createElement('div');sc.className='student-mini-school';
      sc.textContent=s.school||s.location||'';
      const rt=document.createElement('div');rt.className='student-mini-rating';
      rt.textContent=s.avg_rating>0?'★ '+s.avg_rating.toFixed(1)+' ('+s.rating_count+')':'★ Mới';
      info.appendChild(nm);info.appendChild(sc);info.appendChild(rt);
      
      const acts=document.createElement('div');acts.className='student-mini-actions';
      const pb=document.createElement('a');pb.className='s-btn profile';pb.href=s.profile_url;pb.target='_top';
      pb.innerHTML='<i class="bi bi-person-badge"></i> Hồ sơ';
      const mb=document.createElement('a');mb.className='s-btn msg';mb.href=s.message_url;mb.target='_top';
      mb.innerHTML='<i class="bi bi-chat-dots-fill"></i> Nhắn tin';
      mb.onclick=function(e){
        if(typeof openDirectChat==='function'){e.preventDefault();openDirectChat(s.id);}
        else if(window.parent && typeof window.parent.openDirectChat==='function'){e.preventDefault();window.parent.openDirectChat(s.id);}
      };
      acts.appendChild(pb);acts.appendChild(mb);
      mainRow.appendChild(av);mainRow.appendChild(info);mainRow.appendChild(acts);
      card.appendChild(mainRow);
      
      if(s.matched_post){
        const mp=s.matched_post;
        const box=document.createElement('div');box.className='matched-post-box';
        const mlbl=document.createElement('div');mlbl.className='matched-post-label';
        mlbl.innerHTML=s.is_matched
          ? '<i class="bi bi-file-earmark-text"></i> Bài đăng khớp với yêu cầu của bạn'
          : '<i class="bi bi-file-earmark-text"></i> Bài đăng ứng tuyển của sinh viên';
        const mtitle=document.createElement('div');mtitle.className='matched-post-title';
        mtitle.textContent=mp.post_title||'';
        const msnip=document.createElement('div');msnip.className='matched-post-snippet';
        msnip.textContent=mp.post_snippet||'';
        const mlink=document.createElement('a');mlink.className='matched-post-link';
        mlink.href=mp.post_url;mlink.target='_top';
        mlink.innerHTML='<i class="bi bi-box-arrow-up-right"></i> Xem bài đăng';
        box.appendChild(mlbl);box.appendChild(mtitle);box.appendChild(msnip);box.appendChild(mlink);
        card.appendChild(box);
      }
      return card;
    }

    function renderRecruitmentCards(rd) {
      const wrap = document.createElement('div');
      wrap.className = 'student-cards-wrap'; 
      const allEmpty = (!rd.matched_posts || rd.matched_posts.length === 0) && (!rd.suggested_posts || rd.suggested_posts.length === 0);

      if (allEmpty) {
        const lbl = document.createElement('div');
        lbl.className = 'student-cards-label';
        lbl.innerHTML = '🔍 Tin tuyển dụng phù hợp';
        wrap.appendChild(lbl);
        const n = document.createElement('div');
        n.className = 'no-students-note';
        n.innerHTML = '⚠️ Chưa có tin tuyển dụng phù hợp với bạn.';
        wrap.appendChild(n);
        return wrap;
      }

      if (rd.matched_posts && rd.matched_posts.length > 0) {
        const lbl = document.createElement('div');
        lbl.className = 'student-cards-label';
        lbl.innerHTML = '✅ Việc làm khớp với thế mạnh';
        wrap.appendChild(lbl);
        rd.matched_posts.forEach(function(r) { wrap.appendChild(buildRecruitmentCard(r)); });
      }

      if (rd.suggested_posts && rd.suggested_posts.length > 0) {
        const slbl = document.createElement('div');
        slbl.className = 'student-cards-label';
        slbl.style.marginTop = '.6rem';
        slbl.innerHTML = '👥 Việc làm khác gợi ý';
        wrap.appendChild(slbl);
        rd.suggested_posts.forEach(function(r) { wrap.appendChild(buildRecruitmentCard(r)); });
      }
      return wrap;
    }

    function buildRecruitmentCard(r) {
      const card = document.createElement('div');
      card.className = 'student-card-mini'; 
      const mainRow = document.createElement('div');
      mainRow.className = 'student-card-main';
      
      const av = document.createElement('div');
      av.className = 'student-mini-avatar';
      if (r.patient_avatar) {
        const img = document.createElement('img');
        img.src = r.patient_avatar; img.alt = r.patient_name;
        av.appendChild(img);
      } else { av.textContent = '👤'; }
      
      const info = document.createElement('div');
      info.className = 'student-mini-info';
      const nm = document.createElement('div');
      nm.className = 'student-mini-name';
      nm.textContent = r.patient_name || 'Bệnh nhân';
      const title = document.createElement('div');
      title.className = 'student-mini-school';
      title.style.fontWeight = '700';
      title.textContent = r.title || '';
      const salLoc = document.createElement('div');
      salLoc.className = 'student-mini-school';
      salLoc.innerHTML = '💵 Lương: ' + r.salary + ' <br>📍 ' + r.location;
      info.appendChild(nm); info.appendChild(title); info.appendChild(salLoc);
      
      const acts = document.createElement('div');
      acts.className = 'student-mini-actions';
      const pb = document.createElement('a');
      pb.className = 's-btn profile'; pb.href = r.post_url; pb.target = '_top';
      pb.innerHTML = '<i class="bi bi-file-earmark-text"></i> Xem tin';
      const mb = document.createElement('a');
      mb.className = 's-btn msg'; mb.href = r.message_url; mb.target = '_top';
      mb.innerHTML = '<i class="bi bi-chat-dots-fill"></i> Liên hệ';
      mb.onclick=function(e){
        var uId=null;
        var match=r.message_url?r.message_url.match(/user_id=(\d+)/)||r.message_url.match(/user=(\d+)/):null;
        if(match)uId=parseInt(match[1]);
        if(uId){
          if(typeof openDirectChat==='function'){e.preventDefault();openDirectChat(uId);}
          else if(window.parent && typeof window.parent.openDirectChat==='function'){e.preventDefault();window.parent.openDirectChat(uId);}
        }
      };
      acts.appendChild(pb); acts.appendChild(mb);
      
      mainRow.appendChild(av); mainRow.appendChild(info); mainRow.appendChild(acts);
      card.appendChild(mainRow);
      
      if (r.snippet) {
        const box = document.createElement('div');
        box.className = 'matched-post-box';
        box.innerHTML = '<div class="matched-post-snippet">' + escHtml(r.snippet) + '</div>';
        card.appendChild(box);
      }
      return card;
    }

    function renderPatientCards(pd) {
      const wrap = document.createElement('div');
      wrap.className = 'student-cards-wrap';
      const allEmpty = (!pd.matched_patients || pd.matched_patients.length === 0) &&
                       (!pd.suggested_patients || pd.suggested_patients.length === 0);

      if (allEmpty) {
        const lbl = document.createElement('div');
        lbl.className = 'student-cards-label';
        lbl.innerHTML = '🏥 Bệnh nhân cần hỗ trợ';
        wrap.appendChild(lbl);
        const n = document.createElement('div');
        n.className = 'no-students-note';
        n.innerHTML = '⚠️ Chưa có bệnh nhân khớp.';
        wrap.appendChild(n);
        return wrap;
      }

      if (pd.matched_patients && pd.matched_patients.length > 0) {
        const lbl = document.createElement('div');
        lbl.className = 'student-cards-label';
        lbl.innerHTML = '✅ Bệnh nhân phù hợp với bạn';
        wrap.appendChild(lbl);
        pd.matched_patients.forEach(function(p) { wrap.appendChild(buildPatientCard(p)); });
      }

      if (pd.suggested_patients && pd.suggested_patients.length > 0) {
        const slbl = document.createElement('div');
        slbl.className = 'student-cards-label';
        slbl.style.marginTop = '.6rem';
        slbl.innerHTML = '👥 Bệnh nhân gợi ý khác';
        wrap.appendChild(slbl);
        pd.suggested_patients.forEach(function(p) { wrap.appendChild(buildPatientCard(p)); });
      }
      return wrap;
    }

    function buildPatientCard(p) {
      const card = document.createElement('div');
      card.className = 'patient-card-mini';
      const mainRow = document.createElement('div');
      mainRow.className = 'student-card-main';

      const av = document.createElement('div');
      av.className = 'patient-mini-avatar';
      if (p.avatar) {
        const img = document.createElement('img');
        img.src = p.avatar; img.alt = p.name;
        av.appendChild(img);
      } else { av.textContent = '👤'; }
      if (p.is_online) {
        const dot = document.createElement('span');
        dot.className = 'online-badge-lg';
        av.appendChild(dot);
      }

      const info = document.createElement('div');
      info.className = 'student-mini-info';
      const nm = document.createElement('div');
      nm.className = 'patient-mini-name';
      nm.textContent = p.name || 'Bệnh nhân';
      const loc = document.createElement('div');
      loc.className = 'patient-mini-loc';
      loc.textContent = p.location ? ('📍 ' + p.location) : '';
      const postTitle = document.createElement('div');
      postTitle.className = 'patient-mini-post';
      if (p.latest_post_title) {
        const statusBadge = p.latest_post_status === 'open'
          ? '<span class="patient-post-open">Đang tuyển</span>'
          : '<span class="patient-post-taken">Đã có người</span>';
        postTitle.innerHTML = statusBadge + ' ' + escHtml(p.latest_post_title);
      } else {
        postTitle.textContent = 'Bệnh nhân trên hệ thống';
      }
      info.appendChild(nm);
      if (p.location) info.appendChild(loc);
      info.appendChild(postTitle);

      const acts = document.createElement('div');
      acts.className = 'student-mini-actions';
      const msgBtn = document.createElement('a');
      msgBtn.className = 's-btn msg';
      msgBtn.href = p.message_url; msgBtn.target = '_top';
      msgBtn.innerHTML = '<i class="bi bi-chat-dots-fill"></i> Nhắn tin';
      msgBtn.onclick=function(e){
        if(typeof openDirectChat==='function'){e.preventDefault();openDirectChat(p.id);}
        else if(window.parent && typeof window.parent.openDirectChat==='function'){e.preventDefault();window.parent.openDirectChat(p.id);}
      };
      acts.appendChild(msgBtn);

      if (p.post_url) {
        const postBtn = document.createElement('a');
        postBtn.className = 's-btn patient-post';
        postBtn.href = p.post_url; postBtn.target = '_top';
        postBtn.innerHTML = '<i class="bi bi-file-earmark-text"></i> Xem tin';
        acts.appendChild(postBtn);
      }

      mainRow.appendChild(av); mainRow.appendChild(info); mainRow.appendChild(acts);
      card.appendChild(mainRow);
      return card;
    }

    function renderAdminActionCards(ad) {
      const wrap = document.createElement('div');
      wrap.className = 'student-cards-wrap';
      
      const hasVerifications = ad.pending_verifications && ad.pending_verifications.length > 0;
      const hasRequests = ad.pending_requests && ad.pending_requests.length > 0;
      
      if (!hasVerifications && !hasRequests) {
        const emptyNote = document.createElement('div');
        emptyNote.className = 'no-students-note';
        emptyNote.innerHTML = '✨ Không có hồ sơ chờ duyệt!';
        wrap.appendChild(emptyNote);
        return wrap;
      }

      if (hasVerifications) {
        const lbl = document.createElement('div');
        lbl.className = 'student-cards-label';
        lbl.innerHTML = '🛡️ Sinh viên chờ duyệt xác minh';
        wrap.appendChild(lbl);

        ad.pending_verifications.forEach(function(v) {
          const card = document.createElement('div');
          card.className = 'student-card-mini';
          let avatarHtml = '<div class="student-mini-avatar">🧑‍⚕️</div>';
          if (v.avatar) {
            avatarHtml = `<div class="student-mini-avatar"><img src="${escHtml(v.avatar)}" alt=""></div>`;
          }
          card.innerHTML = `
            <div class="student-card-main">
              ${avatarHtml}
              <div class="student-mini-info">
                <div class="student-mini-name">${escHtml(v.name)}</div>
                <div class="student-mini-school">${escHtml(v.school || 'Trường Y khoa')}</div>
              </div>
              <div class="student-mini-actions">
                <a class="s-btn profile" href="admin_verifications.php?search=${encodeURIComponent(v.name)}" target="_top">
                  <i class="bi bi-shield-check"></i> Duyệt
                </a>
              </div>
            </div>
          `;
          wrap.appendChild(card);
        });
      }

      if (hasRequests) {
        const lbl = document.createElement('div');
        lbl.className = 'student-cards-label';
        lbl.style.marginTop = '.75rem';
        lbl.innerHTML = 'Yêu cầu đăng bài chờ duyệt';
        wrap.appendChild(lbl);

        ad.pending_requests.forEach(function(r) {
          const card = document.createElement('div');
          card.className = 'student-card-mini';
          card.innerHTML = `
            <div class="student-card-main">
              <div class="student-mini-avatar">👤</div>
              <div class="student-mini-info">
                <div class="student-mini-name">${escHtml(r.name)}</div>
                <div class="student-mini-school">${escHtml(r.email)}</div>
              </div>
              <div class="student-mini-actions">
                <a class="s-btn msg" href="admin_dashboard.php?panel=user-requests" target="_top">
                  <i class="bi bi-box-arrow-up-right"></i> Xem
                </a>
              </div>
            </div>
          `;
          wrap.appendChild(card);
        });
      }
      return wrap;
    }

    // Show typing indicator
    function showTyping() {
        const typingDiv = document.createElement('div');
        typingDiv.className = 'chatbot-message bot';
        typingDiv.id = 'typing-indicator';
        
        const avatar = document.createElement('div');
        avatar.className = 'message-avatar';
        avatar.textContent = '👨‍⚕️';
        
        const contentDiv = document.createElement('div');
        contentDiv.className = 'message-content';
        contentDiv.innerHTML = '<div class="typing-indicator"><span></span><span></span><span></span></div>';
        
        typingDiv.appendChild(avatar);
        typingDiv.appendChild(contentDiv);
        messagesContainer.appendChild(typingDiv);
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }
    
    // Remove typing indicator
    function hideTyping() {
        const typing = document.getElementById('typing-indicator');
        if (typing) typing.remove();
    }
    
    // Send message (calls api/ai_gemini.php and returns JSON)
    function sendMessage() {
        const message = input.value.trim();
        if (!message) return;
        
        // Add user message
        addMessage(message, true);
        input.value = '';
        
        // Show typing indicator
        showTyping();
        
        // Gọi lên API đối sánh thông minh đồng bộ
        fetch('api/ai_gemini.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ message: message, action: 'chat' })
        })
        .then(res => res.json())
        .then(d => {
            hideTyping();
            if (d.success) {
                addMessage(
                  d.reply, 
                  false, 
                  d.source, 
                  d.students || null, 
                  d.recruitments || null, 
                  d.admin_data || null, 
                  d.patients_for_student || null
                );
            } else {
                addMessage('Xin lỗi, hệ thống AI gặp lỗi: ' + (d.error || 'không rõ nguyên nhân'), false);
            }
        })
        .catch(() => {
            hideTyping();
            addMessage('Xin lỗi, hệ thống AI đang bận. Vui lòng thử lại sau.', false);
        });
    }
    
    // Event listeners
    sendBtn.addEventListener('click', sendMessage);
    
    input.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            sendMessage();
        }
    });
    
    // Quick replies
    quickReplies.forEach(function(btn) {
        btn.addEventListener('click', function() {
            input.value = this.getAttribute('data-message');
            sendMessage();
        });
    });
});
</script>
