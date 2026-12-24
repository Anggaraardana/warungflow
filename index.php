<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WarungFlow - Sistem Kasir & Antrean Dapur</title>
    <style>
        body {
            font-family: system-ui, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 30px 20px;
            color: #1e293b;
        }
        .container { max-width: 820px; margin: auto; text-align: center; }
        h1 { margin-bottom: 8px; }
        p.subtitle { color: #64748b; margin-bottom: 28px; }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
        }
        a.card {
            background: #fff;
            padding: 24px 18px;
            border-radius: 12px;
            text-decoration: none;
            color: #1e293b;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
            border-top: 5px solid #2563eb;
            transition: transform 0.15s ease;
        }
        a.card:hover { transform: translateY(-3px); }
        a.card.dapur { border-top-color: #f59e0b; }
        a.card.laporan { border-top-color: #16a34a; }
        a.card.menu { border-top-color: #6366f1; }
        .icon { font-size: 2.2rem; margin-bottom: 10px; }
        h3 { margin: 0 0 6px 0; }
        .desc { font-size: 0.85rem; color: #64748b; margin: 0; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🍜 WarungFlow</h1>
        <p class="subtitle">Sistem Kasir, Antrean Dapur & Rekap Omzet UMKM Kuliner</p>

        <div class="grid">
            <a href="modules/orders/input.php" class="card">
                <div class="icon">🧾</div>
                <h3>Kasir</h3>
                <p class="desc">Input pesanan pelanggan & hitung total otomatis</p>
            </a>

            <a href="modules/orders/dapur.php" class="card dapur">
                <div class="icon">🍳</div>
                <h3>Antrean Dapur</h3>
                <p class="desc">Pantau pesanan masuk & tandai selesai masak</p>
            </a>

            <a href="modules/laporan/omzet.php" class="card laporan">
                <div class="icon">📊</div>
                <h3>Rekap Omzet</h3>
                <p class="desc">Laporan pemasukan harian & 5 menu terlaris</p>
            </a>

            <a href="modules/menu/index.php" class="card menu">
                <div class="icon">📋</div>
                <h3>Kelola Menu</h3>
                <p class="desc">Tambah menu baru, ubah harga, atau tandai habis</p>
            </a>
        </div>
    </div>
</body>
</html>
