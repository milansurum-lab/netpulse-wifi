<?php
header('Content-Type: application/json');
require_once 'db.php';

$data = json_decode(file_get_contents('php://input'), true) ?? $_POST;
$action = $data['action'] ?? '';

if ($action === 'pay_mpesa') {
    $stmt = $pdo->prepare("SELECT * FROM packages WHERE id = ?");
    $stmt->execute([(int)($data['package_id'] ?? 0)]);
    $pkg = $stmt->fetch();
    $phone = preg_replace('/^0/', '254', trim($data['phone'] ?? ''));

    if (!$pkg || strlen($phone) < 10) {
        echo json_encode(['success' => false, 'message' => 'Enter a valid Safaricom number.']);
        exit;
    }

    $receipt = 'TLK' . strtoupper(substr(md5(uniqid()), 0, 7));
    $pdo->prepare("INSERT INTO transactions (phone, package_id, amount, receipt) VALUES (?, ?, ?, ?)")
        ->execute([$phone, $pkg['id'], $pkg['price_kes'], $receipt]);
    $txId = $pdo->lastInsertId();

    $mac = 'DC:A6:32:' . strtoupper(substr(md5($phone), 0, 2)) . ':' . rand(10, 99) . ':' . rand(10, 99);
    $expires = date('Y-m-d H:i:s', strtotime("+{$pkg['duration_minutes']} minutes"));
    $pdo->prepare("INSERT INTO sessions (tx_id, mac_address, expires_at) VALUES (?, ?, ?)")
        ->execute([$txId, $mac, $expires]);

    echo json_encode(['success' => true, 'receipt' => $receipt, 'package' => $pkg['name'], 'speed' => $pkg['speed_mbps'], 'devices' => $pkg['device_limit'], 'seconds' => $pkg['duration_minutes'] * 60, 'mac' => $mac]);
    exit;
}

if ($action === 'redeem_voucher') {
    $code = strtoupper(trim($data['code'] ?? ''));
    $stmt = $pdo->prepare("SELECT v.*, p.name, p.duration_minutes, p.speed_mbps, p.device_limit FROM vouchers v JOIN packages p ON v.package_id = p.id WHERE v.code = ? AND v.is_used = 0");
    $stmt->execute([$code]);
    $v = $stmt->fetch();

    if (!$v) {
        echo json_encode(['success' => false, 'message' => 'Invalid or already used voucher code.']);
        exit;
    }

    $pdo->prepare("UPDATE vouchers SET is_used = 1 WHERE id = ?")->execute([$v['id']]);
    $pdo->prepare("INSERT INTO transactions (phone, package_id, amount, receipt) VALUES ('VOUCHER', ?, 0, ?)")->execute([$v['package_id'], $code]);
    $txId = $pdo->lastInsertId();

    $mac = 'B8:27:EB:' . rand(10, 99) . ':' . rand(10, 99) . ':' . rand(10, 99);
    $expires = date('Y-m-d H:i:s', strtotime("+{$v['duration_minutes']} minutes"));
    $pdo->prepare("INSERT INTO sessions (tx_id, mac_address, expires_at) VALUES (?, ?, ?)")->execute([$txId, $mac, $expires]);

    echo json_encode(['success' => true, 'receipt' => $code, 'package' => $v['name'], 'speed' => $v['speed_mbps'], 'devices' => $v['device_limit'], 'seconds' => $v['duration_minutes'] * 60, 'mac' => $mac]);
    exit;
}

if ($action === 'check_status') {
    $query = preg_replace('/^0/', '254', strtoupper(trim($data['query'] ?? '')));
    $stmt = $pdo->prepare("
        SELECT t.receipt, t.phone, t.amount, t.created_at, p.name, p.speed_mbps, p.device_limit, s.mac_address,
               TIMESTAMPDIFF(SECOND, NOW(), s.expires_at) AS remaining_secs
        FROM transactions t
        JOIN packages p ON t.package_id = p.id
        LEFT JOIN sessions s ON s.tx_id = t.id
        WHERE t.receipt = ? OR t.phone = ?
        ORDER BY t.id DESC LIMIT 1
    ");
    $stmt->execute([$query, $query]);
    $row = $stmt->fetch();

    if (!$row) {
        echo json_encode(['success' => false, 'message' => 'No payment found for that receipt or phone number.']);
        exit;
    }
    echo json_encode([
        'success' => true,
        'receipt' => $row['receipt'],
        'package' => $row['name'],
        'speed' => $row['speed_mbps'],
        'devices' => $row['device_limit'],
        'mac' => $row['mac_address'] ?? 'DC:A6:32:99:1A:02',
        'seconds' => max(0, (int)($row['remaining_secs'] ?? 3600))
    ]);
    exit;
}

if ($action === 'kick' && isset($_SESSION['admin'])) {
    $pdo->prepare("DELETE FROM sessions WHERE id = ?")->execute([(int)$data['id']]);
    echo json_encode(['success' => true]);
    exit;
}