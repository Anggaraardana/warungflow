<?php
require_once '../../config/koneksi.php';

$tgl_mulai   = $_GET['tgl_mulai'] ?? date('Y-m-d');
$tgl_selesai = $_GET['tgl_selesai'] ?? date('Y-m-d');

$sql_summary = "SELECT 
                    COUNT(id) AS total_transaksi,
                    COALESCE(SUM(total_harga), 0) AS total_omzet
                FROM orders
                WHERE status = 'Selesai'
                  AND DATE(created_at) BETWEEN ? AND ?";

$stmt_sum = mysqli_prepare($conn, $sql_summary);
mysqli_stmt_bind_param($stmt_sum, "ss", $tgl_mulai, $tgl_selesai);
mysqli_stmt_execute($stmt_sum);
$res_sum = mysqli_stmt_get_result($stmt_sum);
$summary = mysqli_fetch_assoc($res_sum);
mysqli_stmt_close($stmt_sum);

$total_transaksi = (int) $summary['total_transaksi'];
$total_omzet     = (int) $summary['total_omzet'];
$rata_rata       = $total_transaksi > 0 ? round($total_omzet / $total_transaksi) : 0;

$sql_top = "SELECT 
                m.nama_menu,
                m.kategori,
                SUM(oi.jumlah) AS total_terjual,
                SUM(oi.subtotal) AS total_pendapatan
            FROM order_items oi
            JOIN orders o ON oi.order_id = o.id
            JOIN menus m ON oi.menu_id = m.id
            WHERE o.status = 'Selesai'
              AND DATE(o.created_at) BETWEEN ? AND ?
            GROUP BY m.id, m.nama_menu, m.kategori
            ORDER BY total_terjual DESC
            LIMIT 5";

$stmt_top = mysqli_prepare($conn, $sql_top);
mysqli_stmt_bind_param($stmt_top, "ss", $tgl_mulai, $tgl_selesai);
mysqli_stmt_execute($stmt_top);
$res_top = mysqli_stmt_get_result($stmt_top);
mysqli_stmt_close($stmt_top);

$sql_orders = "SELECT id, no_antrean, nama_pelanggan, total_harga, created_at
               FROM orders
               WHERE status = 'Selesai'
                 AND DATE(created_at) BETWEEN ? AND ?
               ORDER BY created_at DESC";

$stmt_orders = mysqli_prepare($conn, $sql_orders);
mysqli_stmt_bind_param($stmt_orders, "ss", $tgl_mulai, $tgl_selesai);
mysqli_stmt_execute($stmt_orders);
$res_orders = mysqli_stmt_get_result($stmt_orders);
mysqli_stmt_close($stmt_orders);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Omzet & Menu Terlaris - WarungFlow</title>
    <style>
        body {
            font-family: system-ui, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 20px;
            color: #1e293b;
        }
        .container { max-width: 900px; margin: auto; }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 18px;
        }
        .btn-back {
            text-decoration: none;
            color: #475569;
            font-size: 0.9rem;
            background: #e2e8f0;
            padding: 8px 14px;
            border-radius: 6px;
        }
        .filter-box {
            background: #fff;
            padding: 14px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.06);
            margin-bottom: 18px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: end;
        }
        .filter-group { display: flex; flex-direction: column; gap: 4px; font-size: 0.85rem; }
        .filter-group input {
            padding: 8px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }
        .btn-filter {
            background: #2563eb;
            color: #fff;
            border: none;
            padding: 9px 16px;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 14px;
            margin-bottom: 20px;
        }
        .stat-card {
            background: #fff;
            padding: 18px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.06);
            border-left: 5px solid #16a34a;
        }
        .stat-card.blue { border-left-color: #2563eb; }
        .stat-card.amber { border-left-color: #f59e0b; }
        .stat-label { font-size: 0.85rem; color: #64748b; margin-bottom: 6px; }
        .stat-value { font-size: 1.5rem; font-weight: bold; }
        .section {
            background: #fff;
            padding: 18px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.06);
            margin-bottom: 20px;
            overflow-x: auto;
        }
        h3 { margin-top: 0; font-size: 1.1rem; }
        table { width: 100%; border-collapse: collapse; font-size: 0.92rem; }
        th, td { padding: 10px 12px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        th { background: #f8fafc; color: #475569; }
        .text-right { text-align: right; }
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 0.78rem;
            background: #e0f2fe;
            color: #0369a1;
            font-weight: 600;
        }
        .empty { text-align: center; color: #64748b; padding: 18px; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h2>📊 Rekap Omzet & Menu Terlaris</h2>
        <a href="../../index.php" class="btn-back">← Kembali</a>
    </div>

    <form method="GET" class="filter-box">
        <div class="filter-group">
            <label for="tgl_mulai">Dari Tanggal</label>
            <input type="date" id="tgl_mulai" name="tgl_mulai" value="<?= htmlspecialchars($tgl_mulai) ?>" required>
        </div>
        <div class="filter-group">
            <label for="tgl_selesai">Sampai Tanggal</label>
            <input type="date" id="tgl_selesai" name="tgl_selesai" value="<?= htmlspecialchars($tgl_selesai) ?>" required>
        </div>
        <button type="submit" class="btn-filter">Tampilkan</button>
    </form>

    <div class="cards">
        <div class="stat-card">
            <div class="stat-label">Total Omzet (Selesai)</div>
            <div class="stat-value">Rp <?= number_format($total_omzet, 0, ',', '.') ?></div>
        </div>
        <div class="stat-card blue">
            <div class="stat-label">Jumlah Transaksi</div>
            <div class="stat-value"><?= $total_transaksi ?> pesanan</div>
        </div>
        <div class="stat-card amber">
            <div class="stat-label">Rata-rata per Transaksi</div>
            <div class="stat-value">Rp <?= number_format($rata_rata, 0, ',', '.') ?></div>
        </div>
    </div>

    <div class="section">
        <h3>🏆 5 Menu Terlaris</h3>
        <?php if (mysqli_num_rows($res_top) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th class="text-right">Terjual</th>
                        <th class="text-right">Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $rank = 1; while ($top = mysqli_fetch_assoc($res_top)): ?>
                        <tr>
                            <td><strong><?= $rank++ ?></strong></td>
                            <td><?= htmlspecialchars($top['nama_menu']) ?></td>
                            <td><span class="badge"><?= htmlspecialchars($top['kategori']) ?></span></td>
                            <td class="text-right"><?= (int) $top['total_terjual'] ?> porsi</td>
                            <td class="text-right">Rp <?= number_format($top['total_pendapatan'], 0, ',', '.') ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty">Belum ada data penjualan selesai pada rentang tanggal ini.</div>
        <?php endif; ?>
    </div>

    <div class="section">
        <h3>🧾 Riwayat Transaksi Selesai</h3>
        <?php if (mysqli_num_rows($res_orders) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>No. Antrean</th>
                        <th>Pelanggan / Meja</th>
                        <th class="text-right">Total Bayar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($res_orders)): ?>
                        <tr>
                            <td><?= date('d/m H:i', strtotime($row['created_at'])) ?></td>
                            <td><strong>#<?= htmlspecialchars($row['no_antrean']) ?></strong></td>
                            <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                            <td class="text-right">Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty">Belum ada transaksi selesai pada rentang tanggal ini.</div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
