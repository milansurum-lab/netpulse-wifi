<?php
require_once 'db.php';
$packages = $pdo->query("SELECT * FROM packages ORDER BY price_kes ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?> — Instant Fiber Hotspot</title>
    <style>
    :root {
        --bg: #030712;
        --card: rgba(17, 24, 39, 0.78);
        --border: rgba(255, 255, 255, 0.1);
        --emerald: #10b981;
        --glow: rgba(16, 185, 129, 0.25);
        --cyan: #22d3ee;
        --text: #f8fafc;
        --muted: #94a3b8;
    }

    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: 'Segoe UI', system-ui, sans-serif;
        background: radial-gradient(circle at top right, #064e3b 0%, #030712 45%, #020617 100%);
        color: var(--text);
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    .mono {
        font-family: 'Consolas', 'Courier New', monospace;
    }

    nav {
        border-bottom: 1px solid var(--border);
        background: rgba(3, 7, 18, 0.85);
        backdrop-filter: blur(12px);
        position: sticky;
        top: 0;
        z-index: 40;
    }

    .nav-inner {
        max-width: 1150px;
        margin: 0 auto;
        padding: 14px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .brand {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .logo-box {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: linear-gradient(135deg, #34d399, #06b6d4);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #020617;
        font-weight: 900;
        font-size: 18px;
        box-shadow: 0 8px 20px var(--glow);
    }

    .brand-title {
        font-size: 20px;
        font-weight: 800;
    }

    .brand-title span {
        color: var(--emerald);
    }

    .brand-sub {
        font-size: 10px;
        color: var(--emerald);
        letter-spacing: 2px;
        text-transform: uppercase;
        display: block;
    }

    .nav-actions {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .demo-pill {
        background: rgba(245, 158, 11, 0.14);
        color: #fbbf24;
        border: 1px solid rgba(245, 158, 11, 0.35);
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .btn-outline {
        background: rgba(16, 185, 129, 0.12);
        color: #6ee7b7;
        border: 1px solid rgba(16, 185, 129, 0.35);
        padding: 9px 15px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        white-space: nowrap;
    }

    .btn-outline:hover {
        background: rgba(16, 185, 129, 0.22);
    }

    main {
        max-width: 1150px;
        margin: 0 auto;
        padding: 24px 20px 40px;
        width: 100%;
        flex: 1;
    }

    .hud {
        background: linear-gradient(90deg, rgba(6, 78, 59, 0.65), rgba(15, 23, 42, 0.85));
        border: 1px solid rgba(16, 185, 129, 0.5);
        border-radius: 18px;
        padding: 18px 22px;
        margin-bottom: 26px;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        width: 100%;
    }

    .hidden {
        display: none !important;
    }

    .badge-live {
        background: var(--emerald);
        color: #020617;
        font-size: 10px;
        font-weight: 900;
        padding: 3px 8px;
        border-radius: 6px;
        text-transform: uppercase;
    }

    .timer-box {
        background: rgba(2, 6, 23, 0.75);
        border: 1px solid var(--border);
        padding: 10px 22px;
        border-radius: 14px;
        text-align: center;
    }

    .timer-val {
        font-size: 24px;
        font-weight: 800;
        color: var(--emerald);
        display: block;
    }

    .hero {
        text-align: center;
        max-width: 650px;
        margin: 0 auto 34px;
    }

    .pill {
        display: inline-block;
        padding: 5px 14px;
        border-radius: 999px;
        background: rgba(16, 185, 129, 0.12);
        border: 1px solid rgba(16, 185, 129, 0.25);
        color: #6ee7b7;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 12px;
    }

    .hero h1 {
        font-size: 38px;
        font-weight: 800;
        line-height: 1.15;
        margin-bottom: 10px;
    }

    .hero h1 span {
        color: var(--emerald);
    }

    .hero p {
        color: var(--muted);
        font-size: 14px;
        line-height: 1.55;
    }

    .grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(245px, 1fr));
        gap: 20px;
    }

    .card {
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: 22px;
        padding: 24px;
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: 0.25s;
    }

    .card:hover {
        transform: translateY(-6px);
        border-color: rgba(16, 185, 129, 0.65);
        box-shadow: 0 20px 40px -12px var(--glow);
    }

    .card.featured {
        border-color: rgba(16, 185, 129, 0.65);
        background: linear-gradient(180deg, rgba(6, 78, 59, 0.4) 0%, rgba(17, 24, 39, 0.88) 100%);
        box-shadow: 0 0 28px rgba(16, 185, 129, 0.15);
    }

    .popular-tag {
        position: absolute;
        top: -12px;
        left: 50%;
        transform: translateX(-50%);
        background: linear-gradient(90deg, #34d399, #22d3ee);
        color: #020617;
        font-size: 10px;
        font-weight: 900;
        padding: 4px 14px;
        border-radius: 999px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .spec-badge {
        display: inline-block;
        background: rgba(16, 185, 129, 0.12);
        border: 1px solid rgba(16, 185, 129, 0.25);
        color: #6ee7b7;
        font-size: 11px;
        font-weight: 700;
        padding: 5px 10px;
        border-radius: 8px;
        margin-bottom: 14px;
    }

    .card h3 {
        font-size: 19px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .duration {
        font-size: 12px;
        color: var(--muted);
        margin-bottom: 20px;
    }

    .price-row {
        display: flex;
        align-items: baseline;
        gap: 6px;
        margin-bottom: 18px;
    }

    .currency {
        font-size: 13px;
        color: var(--muted);
        font-weight: 700;
    }

    .amount {
        font-size: 36px;
        font-weight: 800;
        color: #fff;
    }

    .btn-buy {
        width: 100%;
        padding: 12px 10px;
        border-radius: 12px;
        border: none;
        font-size: 13px;
        font-weight: 800;
        white-space: nowrap;
        cursor: pointer;
        background: rgba(255, 255, 255, 0.1);
        color: #fff;
        transition: 0.2s;
    }

    .btn-buy:hover,
    .card.featured .btn-buy {
        background: linear-gradient(90deg, #10b981, #06b6d4);
        color: #020617;
    }

    .modal-bg {
        position: fixed;
        inset: 0;
        background: rgba(2, 6, 23, 0.85);
        backdrop-filter: blur(8px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 16px;
        z-index: 50;
    }

    .modal-box {
        background: #0f172a;
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 24px;
        padding: 28px;
        max-width: 400px;
        width: 100%;
        position: relative;
    }

    .close-btn {
        position: absolute;
        top: 18px;
        right: 20px;
        background: none;
        border: none;
        color: var(--muted);
        font-size: 18px;
        cursor: pointer;
    }

    input[type="tel"],
    input[type="text"] {
        width: 100%;
        padding: 13px 15px;
        border-radius: 12px;
        background: #020617;
        border: 1px solid rgba(255, 255, 255, 0.15);
        color: #fff;
        font-size: 15px;
        margin: 10px 0 16px;
    }

    .phone-sim {
        width: 240px;
        margin: 0 auto;
        background: #020617;
        border: 4px solid #334155;
        border-radius: 26px;
        padding: 18px;
        text-align: center;
    }

    .sim-header {
        background: #059669;
        color: #fff;
        font-size: 12px;
        font-weight: 800;
        padding: 6px;
        border-radius: 8px;
        margin-bottom: 12px;
    }

    footer {
        border-top: 1px solid var(--border);
        background: rgba(3, 7, 18, 0.8);
        padding: 18px 20px;
        font-size: 12px;
        color: #94a3b8;
    }

    .footer-inner {
        max-width: 1150px;
        margin: 0 auto;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .footer-links {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        align-items: center;
    }

    .footer-links a,
    .footer-links button {
        color: #34d399;
        background: none;
        border: none;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
    }
    </style>
</head>

<body>
    <nav>
        <div class="nav-inner">
            <div class="brand">
                <div class="logo-box">⚡</div>
                <div>
                    <div class="brand-title">Net<span>Pulse</span></div>
                    <span class="brand-sub mono">Fiber Hotspot</span>
                </div>
            </div>
            <div class="nav-actions">
                <?php if (DEMO_MODE): ?><span class="demo-pill">● Sandbox Demo Mode</span><?php endif; ?>
                <button onclick="openModal('voucherModal')" class="btn-outline">Redeem Voucher</button>
            </div>
        </div>
    </nav>

    <main>
        <div id="hud" class="hud hidden">
            <div>
                <span class="badge-live">Connected</span>
                <strong id="hudPlan" style="font-size:18px; margin-left:8px;"></strong>
                <p class="mono" style="font-size:12px; color:#cbd5e1; margin-top:6px;">
                    Receipt: <span id="hudReceipt" style="color:#34d399;"></span> • MAC: <span id="hudMac"
                        style="color:#22d3ee;"></span> • <span id="hudSpeed"></span> Mbps (<span id="hudDevices"></span>
                    Devices)
                </p>
            </div>
            <div class="timer-box">
                <span style="font-size:10px; text-transform:uppercase; color:#94a3b8;">Time Remaining</span>
                <span id="hudTimer" class="timer-val mono">00:00:00</span>
            </div>
        </div>

        <div class="hero">
            <span class="pill">⚡ Instant M-PESA Express Auto-Connect</span>
            <h1>Ultra-Fast Fiber Wi-Fi, <span>On Demand.</span></h1>
            <p>Select a bandwidth tier below, approve the M-PESA STK Push on your phone, and get online in seconds.</p>
        </div>

        <div class="grid">
            <?php foreach ($packages as $p): ?>
            <div class="card <?= $p['featured'] ? 'featured' : '' ?>">
                <?php if ($p['featured']): ?><span class="popular-tag">Most Popular</span><?php endif; ?>
                <div>
                    <div class="spec-badge mono">⚡ Up to <?= $p['speed_mbps'] ?> Mbps • <?= $p['device_limit'] ?>
                        <?= $p['device_limit'] > 1 ? 'Devices' : 'Device' ?></div>
                    <h3><?= htmlspecialchars($p['name']) ?></h3>
                    <p class="duration">
                        <?= $p['duration_minutes'] >= 1440 ? ($p['duration_minutes']/1440).' Days' : ($p['duration_minutes']/60).' Hours' ?>
                        Unlimited Fiber Access</p>
                </div>
                <div>
                    <div class="price-row">
                        <span class="currency">KES</span>
                        <span class="amount"><?= number_format($p['price_kes'], 0) ?></span>
                    </div>
                    <button
                        onclick="openPay(<?= $p['id'] ?>, '<?= htmlspecialchars($p['name']) ?>', <?= $p['price_kes'] ?>)"
                        class="btn-buy">Buy with M-PESA →</button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </main>

    <div id="payModal" class="modal-bg hidden">
        <div class="modal-box">
            <button onclick="closeModals()" class="close-btn">✕</button>
            <div id="step1">
                <span class="spec-badge" style="margin-bottom:8px;">M-PESA EXPRESS</span>
                <h3 id="mName" style="font-size:22px; margin:6px 0 4px;"></h3>
                <p style="font-size:13px; color:#94a3b8;">Amount Due: <strong id="mPrice"
                        style="color:#34d399;"></strong></p>
                <form id="payForm">
                    <input type="hidden" id="mId">
                    <input type="tel" id="mPhone" class="mono" required value="0712345678" placeholder="0712345678">
                    <button type="submit" class="btn-buy" style="background:#10b981; color:#020617;">Send STK Push
                        Prompt</button>
                </form>
            </div>
            <div id="step2" class="hidden">
                <div class="phone-sim">
                    <div class="sim-header">Safaricom M-PESA</div>
                    <p style="font-size:12px; color:#e2e8f0; margin-bottom:12px;">Pay <strong id="simAmt"
                            style="color:#34d399;"></strong> to <strong>NETPULSE ISP</strong>?</p>
                    <div class="mono"
                        style="background:#0f172a; padding:8px; border-radius:8px; font-size:12px; color:#34d399; margin-bottom:10px;">
                        PIN: • • • •</div>
                    <span style="font-size:11px; color:#34d399;">Authorizing Callback...</span>
                </div>
            </div>
        </div>
    </div>

    <div id="voucherModal" class="modal-bg hidden">
        <div class="modal-box">
            <button onclick="closeModals()" class="close-btn">✕</button>
            <h3 style="font-size:20px; margin-bottom:4px;">Redeem Voucher Code</h3>
            <p style="font-size:12px; color:#94a3b8; margin-bottom:10px;">Demo code: <code class="mono"
                    style="color:#34d399;">NET-VIP1</code></p>
            <form id="vForm">
                <input type="text" id="vCode" class="mono" value="NET-VIP1" required style="text-transform:uppercase;">
                <p id="vErr" class="hidden" style="color:#f87171; font-size:12px; margin-bottom:10px;"></p>
                <button type="submit" class="btn-buy" style="background:#22d3ee; color:#020617;">Connect Now</button>
            </form>
        </div>
    </div>

    <div id="statusModal" class="modal-bg hidden">
        <div class="modal-box">
            <button onclick="closeModals()" class="close-btn">✕</button>
            <h3 style="font-size:20px; margin-bottom:4px;">Verify M-PESA Payment</h3>
            <p style="font-size:12px; color:#94a3b8; margin-bottom:10px;">Enter Receipt (e.g. <code class="mono"
                    style="color:#34d399;">TLK92X81A5</code>) or Phone:</p>
            <form id="sForm">
                <input type="text" id="sQuery" class="mono" placeholder="TLK... or 0712345678" required>
                <p id="sErr" class="hidden" style="color:#f87171; font-size:12px; margin-bottom:10px;"></p>
                <button type="submit" class="btn-buy" style="background:#10b981; color:#020617;">Restore
                    Session</button>
            </form>
        </div>
    </div>

    <footer>
        <div class="footer-inner">
            <span>© <?= date('Y') ?> <?= APP_NAME ?> • Need help connecting?</span>
            <div class="footer-links">
                <button onclick="openModal('statusModal')">Check Payment Status</button>
                <a href="tel:+254711482900">📞 Support: +254 711 482 900</a>
                <a href="https://wa.me" target="_blank">💬 WhatsApp Help</a>
            </div>
        </div>
    </footer>

    <script>
    let timer = null;

    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
    }

    function closeModals() {
        ['payModal', 'voucherModal', 'statusModal'].forEach(id => document.getElementById(id).classList.add('hidden'));
    }

    function openPay(id, name, price) {
        document.getElementById('mId').value = id;
        document.getElementById('mName').innerText = name;
        document.getElementById('mPrice').innerText = 'KES ' + price;
        document.getElementById('simAmt').innerText = 'KES ' + price;
        document.getElementById('step1').classList.remove('hidden');
        document.getElementById('step2').classList.add('hidden');
        openModal('payModal');
    }

    function showHud(d) {
        document.getElementById('hudPlan').innerText = d.package;
        document.getElementById('hudReceipt').innerText = d.receipt;
        document.getElementById('hudMac').innerText = d.mac;
        document.getElementById('hudSpeed').innerText = d.speed;
        document.getElementById('hudDevices').innerText = d.devices || 1;
        document.getElementById('hud').classList.remove('hidden');
        let s = d.seconds;
        clearInterval(timer);
        timer = setInterval(() => {
            if (--s < 0) return;
            document.getElementById('hudTimer').innerText = [Math.floor(s / 3600), Math.floor((s % 3600) / 60),
                s % 60
            ].map(v => String(v).padStart(2, '0')).join(':');
        }, 1000);
    }
    document.getElementById('payForm').onsubmit = async (e) => {
        e.preventDefault();
        document.getElementById('step1').classList.add('hidden');
        document.getElementById('step2').classList.remove('hidden');
        const res = await fetch('api.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                action: 'pay_mpesa',
                package_id: document.getElementById('mId').value,
                phone: document.getElementById('mPhone').value
            })
        });
        const d = await res.json();
        setTimeout(() => {
            closeModals();
            if (d.success) showHud(d);
        }, 1500);
    };
    document.getElementById('vForm').onsubmit = async (e) => {
        e.preventDefault();
        const res = await fetch('api.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                action: 'redeem_voucher',
                code: document.getElementById('vCode').value
            })
        });
        const d = await res.json();
        if (d.success) {
            closeModals();
            showHud(d);
        } else {
            document.getElementById('vErr').innerText = d.message;
            document.getElementById('vErr').classList.remove('hidden');
        }
    };
    document.getElementById('sForm').onsubmit = async (e) => {
        e.preventDefault();
        const res = await fetch('api.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                action: 'check_status',
                query: document.getElementById('sQuery').value
            })
        });
        const d = await res.json();
        if (d.success) {
            closeModals();
            showHud(d);
        } else {
            document.getElementById('sErr').innerText = d.message;
            document.getElementById('sErr').classList.remove('hidden');
        }
    };
    </script>
</body>

</html>