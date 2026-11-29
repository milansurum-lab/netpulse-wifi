<?php
if (session_status() === PHP_SESSION_NONE) session_start();

define('APP_NAME', 'NetPulse Fiber');
define('DEMO_MODE', true); // Set to false when using live Safaricom Daraja keys
$host = 'localhost';
$dbname = 'netpulse_wifi';
$user = 'root';
$pass = '';

try {
    $init = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $init->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS admins (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) UNIQUE NOT NULL,
            password_hash VARCHAR(255) NOT NULL
        );
        CREATE TABLE IF NOT EXISTS packages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            badge VARCHAR(50) NOT NULL,
            duration_minutes INT NOT NULL,
            speed_mbps INT NOT NULL,
            device_limit INT DEFAULT 1,
            price_kes DECIMAL(10,2) NOT NULL,
            featured TINYINT(1) DEFAULT 0
        );
        CREATE TABLE IF NOT EXISTS vouchers (
            id INT AUTO_INCREMENT PRIMARY KEY,
            code VARCHAR(20) UNIQUE NOT NULL,
            package_id INT NOT NULL,
            is_used TINYINT(1) DEFAULT 0,
            FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE CASCADE
        );
        CREATE TABLE IF NOT EXISTS transactions (
            id INT AUTO_INCREMENT PRIMARY KEY,
            phone VARCHAR(20) NOT NULL,
            package_id INT NOT NULL,
            amount DECIMAL(10,2) NOT NULL,
            receipt VARCHAR(30) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE CASCADE
        );
        CREATE TABLE IF NOT EXISTS sessions (
            id INT AUTO_INCREMENT PRIMARY KEY,
            tx_id INT NOT NULL,
            mac_address VARCHAR(20) NOT NULL,
            expires_at DATETIME NOT NULL,
            FOREIGN KEY (tx_id) REFERENCES transactions(id) ON DELETE CASCADE
        );
    ");

    // Ensure device_limit column exists if upgrading from earlier table
    $cols = $pdo->query("SHOW COLUMNS FROM packages LIKE 'device_limit'")->fetchAll();
    if (empty($cols)) {
        $pdo->exec("ALTER TABLE packages ADD COLUMN device_limit INT DEFAULT 1 AFTER speed_mbps");
        $pdo->exec("UPDATE packages SET device_limit = 1 WHERE id = 1");
        $pdo->exec("UPDATE packages SET device_limit = 2 WHERE id = 2");
        $pdo->exec("UPDATE packages SET device_limit = 3 WHERE id = 3");
        $pdo->exec("UPDATE packages SET device_limit = 5 WHERE id = 4");
    }

    if ($pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn() == 0) {
        $pdo->prepare("INSERT INTO admins (username, password_hash) VALUES ('admin', ?)")
            ->execute([password_hash('admin123', PASSWORD_DEFAULT)]);

        $pdo->exec("
            INSERT INTO packages (name, badge, duration_minutes, speed_mbps, device_limit, price_kes, featured) VALUES
            ('Express 1 Hour', 'Light Browse', 60, 5, 1, 10, 0),
            ('Study & Stream 3H', 'HD Video', 180, 12, 2, 25, 0),
            ('24-Hour Fiber Pass', 'Most Popular', 1440, 20, 3, 50, 1),
            ('7-Day Unlimited', 'Heavy Pro', 10080, 30, 5, 250, 0);

            INSERT INTO vouchers (code, package_id) VALUES ('NET-VIP1', 3), ('NET-FREE', 1);

            INSERT INTO transactions (phone, package_id, amount, receipt, created_at) VALUES
            ('254712345678', 3, 50, 'TLK92X81A1', DATE_SUB(NOW(), INTERVAL 4 DAY)),
            ('254723456789', 4, 250, 'TLK92X81A2', DATE_SUB(NOW(), INTERVAL 3 DAY)),
            ('254798112233', 2, 25, 'TLK92X81A3', DATE_SUB(NOW(), INTERVAL 2 DAY)),
            ('254701223344', 3, 50, 'TLK92X81A4', DATE_SUB(NOW(), INTERVAL 1 DAY)),
            ('254745667788', 3, 50, 'TLK92X81A5', NOW());
        ");
    }
} catch (PDOException $e) {
    die("Database Error: Start MySQL in XAMPP! (" . $e->getMessage() . ")");
}