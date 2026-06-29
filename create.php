<?php
// create.php - Central router for Creation pages
declare(strict_types=1);

$route = $_GET['route'] ?? '';

$allowed_routes = [
    'admin' => 'create_admin.php',
    'application' => 'create_application.php',
    'appointment' => 'create_appointment.php',
    'recruitment' => 'create_recruitment.php'
];

if (array_key_exists($route, $allowed_routes)) {
    $target_file = __DIR__ . '/create/' . $allowed_routes[$route];
    if (file_exists($target_file)) {
        require_once $target_file;
        exit;
    }
}

// Fallback or 404
http_response_code(404);
echo "Trang không tồn tại.";
exit;
