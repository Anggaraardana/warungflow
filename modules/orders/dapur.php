<?php
require_once '../../config/koneksi.php';

$query_orders = "SELECT id, no_antrean, nama_pelanggan, created_at 
                 FROM orders 
                 WHERE status = 'Diproses' 
                 ORDER BY created_at ASC";
$result_orders = mysqli_query($conn, $query_orders);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="refresh" content="15">
    <title>Antrean Dapur - WarungFlow</title>
    <style>
        body {
            font-family: system-ui, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 20px;
            color: #222;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }
        .btn-back {
            text-decoration: none;
            color: #475569;
            font-size: 0.9rem;
            background: #e2e8f0;
            padding: 8px 14px;
            border-radius: 6px;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 16px;
        }
        .card {
            background: #fff;
            border-radius: 10px;
            padding: 16px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
            border-top: 5px solid #f59e0b;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .card-header {
            display: flex;
            justify-content: space-between;
            font-weight: bold;
            font-size: 1.1rem;
            border-bottom: 1px dashed #ddd;
            padding-bottom: 8px;
            margin-bottom: 10px;
        }
        .waktu { font-size: 0.85rem; color: #666; font-weight: normal; }
        ul.item-list { list-style: none; padding: 0; margin: 0 0 16px 0; }
        ul.item-list li { padding: 6px 0; border-bottom: 1px solid #f0f0f0; }
        .catatan {
            display: block;
            font-size: 0.85rem;
            color: #d97706;
            font-style: italic;
        }
        .btn-selesai {
            width: 100%;
            padding: 12px;
            background-color: #16a34a;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
        }
        .btn-selesai:hover { background-color: #15803d; }
        .kosong {
            background: #fff;
            padding: 30px;
            text-align: center;
            border-radius: 10px;
            color: #666;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>🍳 Antrean Pesanan Dapur</h2>
        <div>
            <span style="font-size:0.85rem;color:#64748b;margin-right:12px;">Auto-refresh: 15 detik</span>
            <a href="../../index.php" class="btn-back">← Kembali</a>
        </div>
    </div>

    <?php if (mysqli_num_rows($result_orders) > 0): ?>
        <div class="grid">
            <?php while ($order = mysqli_fetch_assoc($result_orders)): ?>
                <div class="card">
                    <div>
                        <div class="card-header">
                            <span>#<?= htmlspecialchars($order['no_antrean']) ?> - <?= htmlspecialchars($order['nama_pelanggan']) ?></span>
                            <span class="waktu"><?= date('H:i', strtotime($order['created_at'])) ?></span>
                        </div>

                        <ul class="item-list">
                            <?php
                            $order_id = (int) $order['id'];
                            $query_items = "SELECT oi.jumlah, oi.catatan, m.nama_menu 
                                            FROM order_items oi
                                            JOIN menus m ON oi.menu_id = m.id
                                            WHERE oi.order_id = $order_id";
                            $result_items = mysqli_query($conn, $query_items);

                            while ($item = mysqli_fetch_assoc($result_items)):
                            ?>
                                <li>
                                    <strong><?= (int) $item['jumlah'] ?>x</strong> 
                                    <?= htmlspecialchars($item['nama_menu']) ?>
                                    <?php if (!empty($item['catatan'])): ?>
                                        <span class="catatan">Catatan: <?= htmlspecialchars($item['catatan']) ?></span>
                                    <?php endif; ?>
                                </li>
                            <?php endwhile; ?>
                        </ul>
                    </div>

                    <form action="ubah_status.php" method="POST" onsubmit="return confirm('Tandai pesanan ini sudah selesai dimasak?');">
                        <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">
                        <button type="submit" class="btn-selesai">✔ Selesai Masak</button>
                    </form>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="kosong">
            <h3>Semua pesanan sudah selesai!</h3>
            <p>Belum ada antrean masuk saat ini.</p>
        </div>
    <?php endif; ?>

</body>
</html>
