<?php
// admin.php - Central router for Admin pages
declare(strict_types=1);

// Get the route from the URL parameter (set by .htaccess) or fallback to dashboard
$route = $_GET['route'] ?? 'dashboard';

// Map allowed admin routes to implementation files
$allowed_routes = [
    'dashboard' => 'admin_dashboard.php',
    'favorites' => 'admin_favorites.php',
    'posts' => 'admin_posts.php',
    'reports' => 'admin_reports.php',
    'send_notification' => 'admin_send_notification.php',
    'users' => 'admin_users.php',
    'verifications' => 'admin_verifications.php'
];

if (array_key_exists($route, $allowed_routes)) {
    $target_file = __DIR__ . '/admin/' . $allowed_routes[$route];
    if (file_exists($target_file)) {
        require_once $target_file;
        exit;
    }
}

// Fallback or 404
http_response_code(404);
echo "Trang không tồn tại.";
exit;