# NetPulse Fiber — Full-Stack Wi-Fi Hotspot 
**Live Demo:** http://netpulse-wifi.infinityfreeapp.com | **Admin NOC:** http://netpulse-wifi.infinityfreeapp.com/admin.php (`admin` / `admin123`)
Billing & ISP NOC System

A commercial-grade ISP Captive Portal and Network Operations Center (NOC) billing system engineered with **PHP 8 (PDO)**, **MySQL**, **JavaScript (Fetch API)**, and **Modern CSS**.

![Captive Portal Preview](screenshots/portal.png)

## System Architecture
```text
[ User Device ] ──▶ [ Captive Portal (index.php) ]
                           │
                           ▼
             [ PHP JSON API (api.php) ] ──▶ [ Safaricom Daraja STK Push ]
                           │
                           ▼
             [ MySQL Ledger & Sessions ] ──▶ [ MikroTik RouterOS / RADIUS ]
```

## Key Features
- **Customer Captive Portal (`index.php`):** Bandwidth & device tier cards (`Up to 20 Mbps • 3 Devices`), highlighted popular pass, interactive M-PESA Express STK Push simulator/gateway, prepaid voucher login, and self-service **Check Payment Status** session recovery.
- **ISP NOC Admin Dashboard (`admin.php`):** Accessible via `/admin.php` (`admin` / `admin123`) featuring real-time revenue KPIs, daily M-PESA earnings bar visualization, active MAC/IP session monitoring with remote disconnect, and dynamic package & voucher generation.
- **Unified JSON API (`api.php`):** Asynchronous backend handling payment processing, voucher validation, session lookup, and router lease termination.
- **Zero-Config Auto-Provisioning (`db.php`):** Automatically initializes the `netpulse_wifi` database, normalized tables, seed packages, and hashed admin credentials (`password_hash`) on first run.

![NOC Admin Dashboard](screenshots/admin.png)

## Local Setup (XAMPP)
1. Clone this repository into `C:\xampp\htdocs\netpulse-wifi`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open `http://localhost/netpulse-wifi/` in your browser.
4. **Demo Credentials:**
   - **Prepaid Voucher:** `NET-VIP1`
   - **Admin NOC URL:** `http://localhost/netpulse-wifi/admin.php` (`admin` / `admin123`)
