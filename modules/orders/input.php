<?php
require_once '../../config/koneksi.php';

$query_menus = "SELECT id, nama_menu, harga FROM menus WHERE tersedia = 1 ORDER BY nama_menu ASC";
$result_menus = mysqli_query($conn, $query_menus);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Pesanan Kasir - WarungFlow</title>
    <style>
        body {
            font-family: system-ui, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 16px 16px 110px 16px;
            color: #222;
        }
        .container { max-width: 720px; margin: auto; }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 14px;
        }
        .btn-back {
            text-decoration: none;
            color: #475569;
            font-size: 0.9rem;
            background: #e2e8f0;
            padding: 8px 14px;
            border-radius: 6px;
        }
        .card {
            background: #fff;
            border-radius: 10px;
            padding: 14px;
            margin-bottom: 12px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.06);
        }
        .input-nama {
            width: 100%;
            padding: 10px;
            font-size: 1rem;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }
        .menu-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .menu-info h4 { margin: 0 0 4px 0; }
        .harga { color: #555; font-size: 0.9rem; }
        .qty-control {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .btn-qty {
            width: 36px;
            height: 36px;
            font-size: 1.2rem;
            border: none;
            border-radius: 6px;
            background: #e2e8f0;
            cursor: pointer;
            font-weight: bold;
        }
        .input-qty {
            width: 48px;
            height: 34px;
            text-align: center;
            font-size: 1rem;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        .input-catatan {
            width: 100%;
            margin-top: 8px;
            padding: 8px;
            font-size: 0.85rem;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            box-sizing: border-box;
            display: none;
        }
        .footer-bar {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #1e293b;
            color: #fff;
            padding: 14px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 -2px 10px rgba(0,0,0,0.15);
        }
        .total-label { font-size: 0.85rem; color: #cbd5e1; }
        .total-value { font-size: 1.3rem; font-weight: bold; color: #4ade80; }
        .btn-submit {
            background: #16a34a;
            color: #fff;
            border: none;
            padding: 12px 20px;
            font-size: 1rem;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
        }
        .btn-submit:disabled {
            background: #64748b;
            cursor: not-allowed;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h2>🧾 Input Pesanan Kasir</h2>
        <a href="../../index.php" class="btn-back">← Kembali</a>
    </div>

    <form action="simpan_pesanan.php" method="POST" id="form-pesanan">
        <div class="card">
            <label for="nama_pelanggan"><strong>Nama Pelanggan / Nomor Meja</strong></label>
            <input type="text" name="nama_pelanggan" id="nama_pelanggan" class="input-nama" placeholder="Contoh: Meja 3 / Budi" required>
        </div>

        <?php while ($menu = mysqli_fetch_assoc($result_menus)): ?>
            <div class="card menu-item" data-harga="<?= (int) $menu['harga'] ?>">
                <div class="menu-row">
                    <div class="menu-info">
                        <h4><?= htmlspecialchars($menu['nama_menu']) ?></h4>
                        <span class="harga">Rp <?= number_format($menu['harga'], 0, ',', '.') ?></span>
                    </div>
                    <div class="qty-control">
                        <button type="button" class="btn-qty btn-minus">−</button>
                        <input type="number" 
                               name="jumlah[<?= (int) $menu['id'] ?>]" 
                               class="input-qty" 
                               value="0" 
                               min="0" 
                               readonly>
                        <button type="button" class="btn-qty btn-plus">+</button>
                    </div>
                </div>
                <input type="text" 
                       name="catatan[<?= (int) $menu['id'] ?>]" 
                       class="input-catatan" 
                       placeholder="Catatan khusus (misal: pedas, tanpa bawang, es sedikit)...">
            </div>
        <?php endwhile; ?>

        <div class="footer-bar">
            <div>
                <div class="total-label">Total Bayar (<span id="total-porsi">0</span> porsi)</div>
                <div class="total-value" id="total-harga">Rp 0</div>
            </div>
            <button type="submit" class="btn-submit" id="btn-simpan" disabled>Simpan Pesanan</button>
        </div>
    </form>
</div>

<script>
    const formatRupiah = (angka) => {
        return 'Rp ' + angka.toLocaleString('id-ID');
    };

    const hitungTotal = () => {
        let totalHarga = 0;
        let totalPorsi = 0;

        document.querySelectorAll('.menu-item').forEach((card) => {
            const harga = parseInt(card.dataset.harga, 10);
            const qtyInput = card.querySelector('.input-qty');
            const catatanInput = card.querySelector('.input-catatan');
            const qty = parseInt(qtyInput.value, 10) || 0;

            if (qty > 0) {
                totalHarga += harga * qty;
                totalPorsi += qty;
                catatanInput.style.display = 'block';
            } else {
                catatanInput.style.display = 'none';
                catatanInput.value = '';
            }
        });

        document.getElementById('total-harga').textContent = formatRupiah(totalHarga);
        document.getElementById('total-porsi').textContent = totalPorsi;
        document.getElementById('btn-simpan').disabled = (totalPorsi === 0);
    };

    document.querySelectorAll('.menu-item').forEach((card) => {
        const qtyInput = card.querySelector('.input-qty');
        const btnPlus = card.querySelector('.btn-plus');
        const btnMinus = card.querySelector('.btn-minus');

        btnPlus.addEventListener('click', () => {
            qtyInput.value = (parseInt(qtyInput.value, 10) || 0) + 1;
            hitungTotal();
        });

        btnMinus.addEventListener('click', () => {
            const current = parseInt(qtyInput.value, 10) || 0;
            if (current > 0) {
                qtyInput.value = current - 1;
                hitungTotal();
            }
        });
    });
</script>

</body>
</html>
