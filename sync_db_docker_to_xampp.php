<?php
/**
 * sync_db_docker_to_xampp.php
 * Đồng bộ hóa dữ liệu từ MySQL Docker (cổng 3307) sang MariaDB XAMPP (cổng 3306)
 * Chạy tệp này bằng cách truy cập: http://localhost/DATN/sync_db_docker_to_xampp.php
 */

header('Content-Type: text/plain; charset=utf-8');
echo "=== BẮT ĐẦU ĐỒNG BỘ HÓA DATABASE DOCKER -> XAMPP ===\n\n";

try {
    // 1. Kết nối database Docker (Source)
    echo "1. Đang kết nối tới MySQL Docker (127.0.0.1:3307)...\n";
    $dockerPdo = new PDO('mysql:host=127.0.0.1;port=3307;dbname=dacn1_db;charset=utf8mb4', 'root', 'rootpassword', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    echo "   -> Kết nối Docker thành công!\n\n";

    // 2. Kết nối database XAMPP (Destination)
    echo "2. Đang kết nối tới MariaDB XAMPP (127.0.0.1:3306)...\n";
    $xamppPdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=dacn1_db;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    echo "   -> Kết nối XAMPP thành công!\n\n";

    // 3. Lấy danh sách các bảng từ Docker
    $tables = $dockerPdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "3. Phát hiện " . count($tables) . " bảng trong Docker database.\n";

    // Tắt kiểm tra khóa ngoại trên XAMPP trước khi ghi đè
    $xamppPdo->exec("SET FOREIGN_KEY_CHECKS = 0;");

    // 4. Sao chép từng bảng một
    foreach ($tables as $table) {
        echo "   -> Đang sao chép bảng '$table'...\n";
        
        // Lấy cấu trúc bảng từ Docker
        $createTableSql = $dockerPdo->query("SHOW CREATE TABLE `$table`")->fetch(PDO::FETCH_KEY_PAIR)[$table];
        
        // Xóa bảng cũ và tạo lại bảng mới trên XAMPP
        $xamppPdo->exec("DROP TABLE IF EXISTS `$table` CASCADE;");
        $xamppPdo->exec($createTableSql);
        
        // Lấy tất cả dữ liệu từ Docker
        $stmt = $dockerPdo->query("SELECT * FROM `$table`");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (!empty($rows)) {
            $columns = array_keys($rows[0]);
            $colNames = implode('`, `', $columns);
            $placeholders = implode(', ', array_fill(0, count($columns), '?'));
            
            $insertSql = "INSERT INTO `$table` (`$colNames`) VALUES ($placeholders)";
            $insertStmt = $xamppPdo->prepare($insertSql);
            
            foreach ($rows as $row) {
                $insertStmt->execute(array_values($row));
            }
            echo "      * Thành công! Đã chuyển " . count($rows) . " dòng.\n";
        } else {
            echo "      * Bảng trống (0 dòng).\n";
        }
    }

    // Bật lại kiểm tra khóa ngoại
    $xamppPdo->exec("SET FOREIGN_KEY_CHECKS = 1;");
    echo "\n=== ĐỒNG BỘ HÓA HOÀN TẤT THÀNH CÔNG! BÂY GIỜ XAMPP CỦA BẠN ĐÃ CÓ ĐẦY ĐỦ DỮ LIỆU ĐỂ TEST AI! ===\n";

} catch (Exception $e) {
    echo "\n❌ LỖI ĐỒNG BỘ: " . $e->getMessage() . "\n";
    echo "Gợi ý khắc phục:\n";
    echo "- Đảm bảo container Docker database ('datn-db-1') đang chạy (đã chạy docker-compose up --build).\n";
    echo "- Đảm bảo bạn đã bật Apache và MySQL trên XAMPP Control Panel.\n";
    echo "- Đảm bảo cơ sở dữ liệu tên 'dacn1_db' đã được tạo trên XAMPP (nếu chưa, hãy tạo nó trong phpMyAdmin của XAMPP trước).\n";
}
