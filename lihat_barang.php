<?php
include "koneksi.php";
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    die("Akses ditolak!");
}

$message = "";

// Hapus barang
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    $stmtUpdate = $koneksi->prepare("UPDATE transaksi_detail SET barang_id = NULL WHERE barang_id = ?");
    $stmtUpdate->bind_param("i", $id);
    $stmtUpdate->execute();
    $stmtUpdate->close();

    $stmt = $koneksi->prepare("DELETE FROM barang WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $message = "Barang berhasil dihapus. Riwayat transaksi tetap disimpan.";
    } else {
        $message = "Gagal menghapus barang. Silakan coba lagi.";
    }
    $stmt->close();
}

$barang_list = [];
$result = $koneksi->query("SELECT * FROM barang ORDER BY id DESC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $barang_list[] = $row;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang - Kasir</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="content-page">
    <div class="container">
        <div class="header">
           <style>
        body {
            font-family: Arial, sans-serif;
        }
        .container {
            border: 1px solid #ccc;
            padding: 20px;
            margin: 20px auto;
            max-width: 900px;
            background-color: #f9f9f9;
        }
        .header, .footer {
            border-bottom: 1px solid #ccc;
            padding: 10px 0;
        }
        .footer {
            border-top: 1px solid #ccc;
            text-align: center;
            margin-top: 20px;
        }
        .stats, .menu-section {
            margin-top: 20px;
        }
        .stat-card, .menu-card {
            border: 1px solid #ddd;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 5px;
            background-color: #fff;
        }
    </style>
            <div class="header-content">
                <h2>Data Barang</h2>
                <p>Kelola semua produk toko</p>
            </div>
        </div>

        <div class="toolbar">
            <a href="tambah_barang.php" class="btn"> Tambah Barang Baru</a>
            <a href="admin.php" class="btn btn-secondary">Kembali</a>
        </div>
        
        <div class="card">
            <?php if ($message): ?>
                <div class="message <?php echo strpos($message, 'berhasil') !== false ? 'success' : 'error'; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($barang_list as $b): ?>
            <tr>
                <td><?php echo $b['id']; ?></td>
                <td><?php echo htmlspecialchars($b['kode_barang']); ?></td>
                <td><?php echo htmlspecialchars($b['nama_barang']); ?></td>
                <td>Rp <?php echo number_format($b['harga']); ?></td>
                <td><?php echo intval($b['stok']); ?></td>
                <td>
                    <a href="edit_barang.php?id=<?php echo $b['id']; ?>"> Edit</a>
                    <a href="lihat_barang.php?delete=<?php echo $b['id']; ?>" class="btn-delete" onclick="return confirm('Hapus barang ini?')"> Hapus</a>
                </td>
            </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if (empty($barang_list)): ?>
            <p style="text-align: center; color: #999;">Belum ada barang. <a href="tambah_barang.php">Tambah sekarang</a></p>
        <?php endif; ?>
    </div>
</body>
</html>
