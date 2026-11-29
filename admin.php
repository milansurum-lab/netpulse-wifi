<?php
require_once 'db.php';

if (isset($_GET['logout'])) { session_destroy(); header('Location: admin.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([trim($_POST['username'])]);
    $u = $stmt->fetch();
    if ($u && password_verify($_POST['password'], $u['password_hash'])) {
        $_SESSION['admin'] = $u['id'];
        header('Location: admin.php');
        exit;
    }
    $err = "Invalid login. Use admin / admin123";
}

if (!isset($_SESSION['admin'])): ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Login — <?= APP_NAME ?></title>
    <style>
    body {
        font-family: 'Segoe UI', system-ui, sans-serif;
        background: radial-gradient(circle at top right, #064e3b, #030712 55%);
        color: #f8fafc;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0;
        padding: 16px;
    }

    .box {
        background: rgba(17, 24, 39, 0.85);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 24px;
        padding: 34px;
        max-width: 380px;
        width: 100%;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
    }

    .pill {
        background: rgba(16, 185, 129, 0.15);
        color: #34d399;
        font-size: 11px;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 999px;
        text-transform: uppercase;
    }

    input {
        width: 100%;
        box-sizing: border-box;
        padding: 12px 14px;
        border-radius: 12px;
        background: #020617;
        border: 1px solid rgba(255, 255, 255, 0.12);
        color: #fff;
        margin-bottom: 14px;
        font-size: 14px;
    }

    button {
        width: 100%;
        padding: 13px;
        border-radius: 12px;
        border: none;
        background: #10b981;
        color: #020617;
        font-weight: 800;
        font-size: 14px;
        cursor: pointer;
    }

    a {
        display: block;
        text-align: center;
        color: #94a3b8;
        font-size: 12px;
        text-decoration: none;
        margin-top: 18px;
    }
    </style>
</head>

<body>
    <div class="box">
        <span class="pill">NOC Control Center</span>
        <h1 style="font-size:24px; margin:14px 0 22px;">Net<span style="color:#10b981;">Pulse</span> Admin</h1>
        <?php if (!empty($err)): ?><p
            style="color:#f87171; background:rgba(239,68,68,0.15); padding:10px; border-radius:10px; font-size:12px;">
            <?= $err ?></p><?php endif; ?>
        <form method="POST">
            <input type="hidden" name="login" value="1">
            <input type="text" name="username" value="admin" required>
            <input type="password" name="password" value="admin123" required>
            <button type="submit">Sign In to NOC</button>
        </form>
        <a href="index.php">← Back to Captive Portal</a>
    </div>
</body>

</html>
<?php exit; endif;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['gen_voucher'])) {
    $code = 'NET-' . strtoupper(substr(md5(uniqid()), 0, 5));
    $pdo->prepare("INSERT INTO vouchers (code, package_id) VALUES (?, ?)")->execute([$code, (int)$_POST['package_id']]);
    header("Location: admin.php?v=$code");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_pkg'])) {
    $pdo->prepare("INSERT INTO packages (name, badge, duration_minutes, speed_mbps, price_kes) VALUES (?, ?, ?, ?, ?)")
        ->execute([trim($_POST['name']), trim($_POST['badge']), (int)$_POST['mins'], (int)$_POST['speed'], (float)$_POST['price']]);
    header("Location: admin.php");
    exit;
}

$rev = $pdo->query("SELECT COALESCE(SUM(amount),0) FROM transactions")->fetchColumn();
$active = $pdo->query("SELECT COUNT(*) FROM sessions WHERE expires_at > NOW()")->fetchColumn();
$packages = $pdo->query("SELECT * FROM packages ORDER BY price_kes ASC")->fetchAll();
$sessions = $pdo->query("SELECT s.*, t.phone, p.speed_mbps FROM sessions s JOIN transactions t ON s.tx_id = t.id JOIN packages p ON t.package_id = p.id WHERE s.expires_at > NOW()")->fetchAll();
$txs = $pdo->query("SELECT t.*, p.name AS plan FROM transactions t JOIN packages p ON t.package_id = p.id ORDER BY t.created_at DESC LIMIT 6")->fetchAll();
$vouchers = $pdo->query("SELECT code FROM vouchers WHERE is_used = 0 ORDER BY id DESC LIMIT 6")->fetchAll();
$chart = $pdo->query("SELECT DATE_FORMAT(created_at, '%b %d') d, SUM(amount) total FROM transactions GROUP BY DATE(created_at) ORDER BY DATE(created_at) ASC LIMIT 7")->fetchAll();
$totals = array_column($chart, 'total');
$maxVal = !empty($totals) ? max($totals) : 1;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>NOC Dashboard — <?= APP_NAME ?></title>
    <style>
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: 'Segoe UI', system-ui, sans-serif;
        background: #030712;
        color: #f8fafc;
        min-height: 100vh;
    }

    .mono {
        font-family: 'Consolas', monospace;
    }

    header {
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        background: #090d16;
        padding: 16px 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    main {
        max-width: 1200px;
        margin: 0 auto;
        padding: 28px 20px;
        display: grid;
        gap: 22px;
    }

    .grid-3 {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 18px;
    }

    .grid-2 {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
        gap: 20px;
    }

    .card {
        background: rgba(17, 24, 39, 0.78);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 18px;
        padding: 22px;
    }

    .kpi-label {
        font-size: 11px;
        text-transform: uppercase;
        color: #94a3b8;
        font-weight: 700;
    }

    .kpi-val {
        font-size: 30px;
        font-weight: 800;
        margin-top: 6px;
    }

    .btn-green {
        background: #10b981;
        color: #020617;
        border: none;
        padding: 9px 14px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        text-decoration: none;
    }

    .btn-cyan {
        background: #22d3ee;
        color: #020617;
        border: none;
        padding: 9px 14px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
    }

    .btn-red {
        background: rgba(239, 68, 68, 0.18);
        color: #f87171;
        border: none;
        padding: 5px 10px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
    }

    input,
    select {
        background: #020617;
        border: 1px solid rgba(255, 255, 255, 0.12);
        color: #fff;
        padding: 9px 12px;
        border-radius: 10px;
        font-size: 12px;
        width: 100%;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
        margin-top: 12px;
    }

    th {
        text-align: left;
        color: #94a3b8;
        padding-bottom: 10px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    td {
        padding: 11px 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }

    .v-tag {
        display: inline-block;
        background: rgba(255, 255, 255, 0.06);
        color: #34d399;
        padding: 4px 9px;
        border-radius: 7px;
        font-size: 11px;
        margin: 4px 4px 0 0;
    }

    .bar-wrap {
        display: flex;
        align-items: flex-end;
        gap: 16px;
        height: 150px;
        padding-top: 24px;
    }

    .bar-col {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
        height: 100%;
        justify-content: flex-end;
    }

    .bar {
        width: 100%;
        max-width: 48px;
        background: linear-gradient(180deg, #34d399, #059669);
        border-radius: 8px 8px 0 0;
        min-height: 12px;
    }
    </style>
</head>

<body>
    <header>
        <strong style="font-size:19px;">Net<span style="color:#10b981;">Pulse</span> NOC</strong>
        <div style="display:flex; gap:10px;">
            <a href="index.php" target="_blank" class="btn-green">Open Portal ↗</a>
            <a href="?logout=1"
                style="background:rgba(255,255,255,0.07); color:#cbd5e1; padding:9px 14px; border-radius:10px; font-size:12px; text-decoration:none;">Logout</a>
        </div>
    </header>

    <main>
        <?php if (isset($_GET['v'])): ?>
        <div class="card" style="border-color:#10b981; background:rgba(6,78,59,0.4);">
            New Voucher Created: <strong class="mono"
                style="color:#34d399; margin-left:8px;"><?= htmlspecialchars($_GET['v']) ?></strong>
        </div>
        <?php endif; ?>

        <div class="grid-3">
            <div class="card"><span class="kpi-label">Total M-PESA Revenue</span>
                <div class="kpi-val">KES <?= number_format($rev, 2) ?></div>
            </div>
            <div class="card"><span class="kpi-label">Active Hotspot Users</span>
                <div class="kpi-val" style="color:#22d3ee;"><?= $active ?> Online</div>
            </div>
            <div class="card"><span class="kpi-label">Ready Vouchers</span>
                <div class="kpi-val" style="color:#34d399;"><?= count($vouchers) ?> Codes</div>
            </div>
        </div>

        <div class="grid-2">
            <div class="card">
                <h3 style="font-size:14px;">Daily M-PESA Revenue (KES)</h3>
                <div class="bar-wrap">
                    <?php foreach ($chart as $c): $pct = round(($c['total'] / $maxVal) * 100); ?>
                    <div class="bar-col">
                        <span class="mono" style="font-size:10px; color:#34d399;"><?= (int)$c['total'] ?></span>
                        <div class="bar" style="height:<?= max(12, $pct) ?>%;"></div>
                        <span style="font-size:11px; color:#94a3b8;"><?= htmlspecialchars($c['d']) ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div style="display:grid; gap:18px;">
                <div class="card">
                    <h3 style="font-size:14px; margin-bottom:10px;">Generate Prepaid Voucher</h3>
                    <form method="POST" style="display:flex; gap:8px;">
                        <input type="hidden" name="gen_voucher" value="1">
                        <select name="package_id">
                            <?php foreach ($packages as $p): ?><option value="<?= $p['id'] ?>">
                                <?= htmlspecialchars($p['name']) ?></option><?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn-cyan">Create</button>
                    </form>
                    <div style="margin-top:10px;">