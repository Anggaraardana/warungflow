<?php
require_once '../../config/koneksi.php';

$pesan = '';
$tipe_pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi'])) {
    $nama_menu = trim($_POST['nama_menu'] ?? '');
    $kategori  = $_POST['kategori'] ?? 'Makanan';
    $harga     = (int) ($_POST['harga'] ?? 0);
    $tersedia  = isset($_POST['tersedia']) ? 1 : 0;

    if ($nama_menu === '' || $harga <= 0) {
        $pesan = 'Nama menu wajib diisi dan harga harus lebih dari 0.';
        $tipe_pesan = 'error';
    } else {
        if ($_POST['aksi'] === 'tambah') {
            $stmt = mysqli_prepare($conn, "INSERT INTO menus (nama_menu, kategori, harga, tersedia) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "ssii", $nama_menu, $kategori, $harga, $tersedia);
            if (mysqli_stmt_execute($stmt)) {
                $pesan = 'Menu baru berhasil ditambahkan.';
                $tipe_pesan = 'sukses';
            }
            mysqli_stmt_close($stmt);
        } elseif ($_POST['aksi'] === 'edit' && isset($_POST['id'])) {
            $id = (int) $_POST['id'];
            $stmt = mysqli_prepare($conn, "UPDATE menus SET nama_menu = ?, kategori = ?, harga = ?, tersedia = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "ssiii", $nama_menu, $kategori, $harga, $tersedia, $id);
            if (mysqli_stmt_execute($stmt)) {
                $pesan = 'Data menu berhasil diperbarui.';
                $tipe_pesan = 'sukses';
            }
            mysqli_stmt_close($stmt);
        }
    }
}

if (isset($_GET['toggle']) && isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $status_baru = ($_GET['toggle'] === '1') ? 0 : 1;
    $stmt = mysqli_prepare($conn, "UPDATE menus SET tersedia = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $status_baru, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: index.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    $stmt = mysqli_prepare($conn, "DELETE FROM menus WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    if (@mysqli_stmt_execute($stmt)) {
        header("Location: index.php?msg=terhapus");
        exit;
    } else {
        $pesan = 'Menu tidak bisa dihapus karena sudah ada di riwayat transaksi. Gunakan tombol "Habis" saja.';
        $tipe_pesan = 'error';
    }
    mysqli_stmt_close($stmt);
}

if (isset($_GET['msg']) && $_GET['msg'] === 'terhapus') {
    $pesan = 'Menu berhasil dihapus.';
    $tipe_pesan = 'sukses';
}

$edit_data = null;
if (isset($_GET['edit'])) {
    $id_edit = (int) $_GET['edit'];
    $stmt = mysqli_prepare($conn, "SELECT * FROM menus WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id_edit);
    mysqli_stmt_execute($stmt);
    $res_edit = mysqli_stmt_get_result($stmt);
    $edit_data = mysqli_fetch_assoc($res_edit);
    mysqli_stmt_close($stmt);
}

$res_menus = mysqli_query($conn, "SELECT * FROM menus ORDER BY kategori ASC, nama_menu ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Menu - WarungFlow</title>
    <style>
        body {
            font-family: system-ui, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 20px;
            color: #1e293b;
        }
        .container { max-width: 860px; margin: auto; }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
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
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 0.92rem;
        }
        .alert.sukses { background: #dcfce7; color: #166534; }
        .alert.error { background: #fee2e2; color: #991b1b; }
        .card {
            background: #fff;
            padding: 18px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.06);
            margin-bottom: 20px;
            overflow-x: auto;
        }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 12px;
            align-items: end;
        }
        label { display: block; font-size: 0.85rem; margin-bottom: 4px; color: #475569; }
        input[type="text"], input[type="number"], select {
            width: 100%;
            padding: 9px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            box-sizing: border-box;
        }
        .btn-primary {
            background: #2563eb;
            color: #fff;
            border: none;
            padding: 10px 16px;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }
        .btn-cancel {
            display: inline-block;
            text-decoration: none;
            background: #e2e8f0;
            color: #334155;
            padding: 10px 14px;
            border-radius: 6px;
            font-size: 0.9rem;
        }
        table { width: 100%; border-collapse: collapse; font-size: 0.92rem; }
        th, td { padding: 10px 12px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        th { background: #f8fafc; color: #475569; }
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 0.78rem;
            font-weight: 600;
            text-decoration: none;
        }
        .badge.ada { background: #dcfce7; color: #166534; }
        .badge.habis { background: #fee2e2; color: #991b1b; }
        .aksi a {
            text-decoration: none;
            font-size: 0.85rem;
            margin-right: 10px;
            font-weight: 600;
        }
        .link-edit { color: #2563eb; }
        .link-hapus { color: #dc2626; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h2>📋 Kelola Daftar Menu</h2>
        <a href="../../index.php" class="btn-back">← Kembali</a>
    </div>

    <?php if ($pesan): ?>
        <div class="alert <?= $tipe_pesan ?>"><?= htmlspecialchars($pesan) ?></div>
    <?php endif; ?>

    <div class="card">
        <h3><?= $edit_data ? 'Edit Menu' : 'Tambah Menu Baru' ?></h3>
        <form method="POST">
            <input type="hidden" name="aksi" value="<?= $edit_data ? 'edit' : 'tambah' ?>">
            <?php if ($edit_data): ?>
                <input type="hidden" name="id" value="<?= (int) $edit_data['id'] ?>">
            <?php endif; ?>

            <div class="form-grid">
                <div>
                    <label for="nama_menu">Nama Menu</label>
                    <input type="text" id="nama_menu" name="nama_menu" required
                           value="<?= htmlspecialchars($edit_data['nama_menu'] ?? '') ?>"
                           placeholder="Contoh: Soto Ayam">
                </div>
                <div>
                    <label for="kategori">Kategori</label>
                    <select id="kategori" name="kategori">
                        <?php foreach (['Makanan', 'Minuman', 'Camilan'] as $kat): ?>
                            <option value="<?= $kat ?>" <?= (($edit_data['kategori'] ?? '') === $kat) ? 'selected' : '' ?>>
                                <?= $kat ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="harga">Harga (Rp)</label>
                    <input type="number" id="harga" name="harga" min="500" step="500" required
                           value="<?= htmlspecialchars($edit_data['harga'] ?? '') ?>"
                           placeholder="15000">
                </div>
                <div>
                    <label>
                        <input type="checkbox" name="tersedia" value="1"
                               <?= (!isset($edit_data) || $edit_data['tersedia'] == 1) ? 'checked' : '' ?>>
                        Stok Tersedia
                    </label>
                </div>
            </div>

            <div style="margin-top: 14px;">
                <button type="submit" class="btn-primary">
                    <?= $edit_data ? 'Simpan Perubahan' : '+ Tambah Menu' ?>
                </button>
                <?php if ($edit_data): ?>
                    <a href="index.php" class="btn-cancel">Batal</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="card">
        <h3>Daftar Menu Saat Ini</h3>
        <table>
            <thead>
                <tr>
                    <th>Nama Menu</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Status (Klik untuk ubah)</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($res_menus)): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($row['nama_menu']) ?></strong></td>
                        <td><?= htmlspecialchars($row['kategori']) ?></td>
                        <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                        <td>
                            <?php if ($row['tersedia'] == 1): ?>
                                <a href="?toggle=1&id=<?= (int) $row['id'] ?>" class="badge ada" title="Klik untuk ubah ke Habis">Tersedia</a>
                            <?php else: ?>
                                <a href="?toggle=0&id=<?= (int) $row['id'] ?>" class="badge habis" title="Klik untuk ubah ke Tersedia">Habis</a>
                            <?php endif; ?>
                        </td>
                        <td class="aksi">
                            <a href="?edit=<?= (int) $row['id'] ?>" class="link-edit">Edit</a>
                            <a href="?hapus=<?= (int) $row['id'] ?>" class="link-hapus"
                               onclick="return confirm('Hapus menu ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
