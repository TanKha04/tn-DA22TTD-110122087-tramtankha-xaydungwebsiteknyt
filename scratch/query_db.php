<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3307;dbname=dacn1_db;charset=utf8mb4', 'root', 'rootpassword', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (Exception $e) {
    die("Local Docker DB connection failed: " . $e->getMessage() . "\n");
}

echo "=== ALL APPLY MESSAGES FOR sender_id = 8 ===\n";
$stmt = $pdo->query("SELECT id, sender_id, receiver_id, post_id, message, created_at FROM messages WHERE sender_id = 8 AND message LIKE 'Sinh viên ứng tuyển:%'");
print_r($stmt->fetchAll());
