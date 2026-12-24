<?php
require_once '../../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: input.php");
    exit;
}

$nama_pelanggan = trim($_POST['nama_pelanggan'] ?? 'Umum');
$jumlah_items   = $_POST['jumlah'] ?? [];
$catatan_items  = $_POST['catatan'] ?? [];

$items_dipesan = [];
foreach ($jumlah_items as $menu_id => $qty) {
    $qty = (int) $qty;
    if ($qty > 0) {
        $items_dipesan[(int) $menu_id] = [
            'qty'     => $qty,
            'catatan' => trim($catatan_items[$menu_id] ?? '')
        ];
    }
}

if (empty($items_dipesan)) {
    die("Error: Pilih minimal 1 menu sebelum menyimpan pesanan. <a href='input.php'>Kembali</a>");
}

mysqli_begin_transaction($conn);

try {
    $total_harga = 0;
    $detail_valid = [];

    $stmt_menu = mysqli_prepare($conn, "SELECT harga FROM menus WHERE id = ? AND tersedia = 1");
    foreach ($items_dipesan as $menu_id => $info) {
        mysqli_stmt_bind_param($stmt_menu, "i", $menu_id);
        mysqli_stmt_execute($stmt_menu);
        $res = mysqli_stmt_get_result($stmt_menu);
        $row = mysqli_fetch_assoc($res);

        if ($row) {
            $subtotal = (int) $row['harga'] * $info['qty'];
            $total_harga += $subtotal;
            $detail_valid[] = [
                'menu_id'  => $menu_id,
                'jumlah'   => $info['qty'],
                'subtotal' => $subtotal,
                'catatan'  => $info['catatan']
            ];
        }
    }
    mysqli_stmt_close($stmt_menu);

    if (empty($detail_valid)) {
        throw new Exception("Tidak ada menu valid yang bisa diproses.");
    }

    $res_count = mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders WHERE DATE(created_at) = CURDATE()");
    $data_count = mysqli_fetch_assoc($res_count);
    $no_antrean = 'A' . str_pad($data_count['total'] + 1, 2, '0', STR_PAD_LEFT);

    $stmt_order = mysqli_prepare($conn, "INSERT INTO orders (no_antrean, nama_pelanggan, total_harga, status) VALUES (?, ?, ?, 'Diproses')");
    mysqli_stmt_bind_param($stmt_order, "ssi", $no_antrean, $nama_pelanggan, $total_harga);
    mysqli_stmt_execute($stmt_order);
    $order_id = mysqli_insert_id($conn);
    mysqli_stmt_close($stmt_order);

    $stmt_item = mysqli_prepare($conn, "INSERT INTO order_items (order_id, menu_id, jumlah, subtotal, catatan) VALUES (?, ?, ?, ?, ?)");
    foreach ($detail_valid as $d) {
        mysqli_stmt_bind_param($stmt_item, "iiiis", $order_id, $d['menu_id'], $d['jumlah'], $d['subtotal'], $d['catatan']);
        mysqli_stmt_execute($stmt_item);
    }
    mysqli_stmt_close($stmt_item);

    mysqli_commit($conn);

    header("Location: dapur.php?status=sukses&antrean=" . urlencode($no_antrean));
    exit;

} catch (Exception $e) {
    mysqli_rollback($conn);
    die("Gagal menyimpan pesanan: " . htmlspecialchars($e->getMessage()) . " <a href='input.php'>Kembali</a>");
}
?>
