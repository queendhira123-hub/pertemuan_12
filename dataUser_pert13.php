<?php
// users/dataUser.php  (Pertemuan 13 - Bab 5.1 : versi lengkap)
session_start();
require_once '../config/koneksi.php';

// Proteksi halaman
requireLogin();

// Tangkap pesan notifikasi dari redirect
$msg       = $_GET['msg'] ?? '';
$notif     = '';
$notifType = '';

switch ($msg) {
    case 'deleted':   $notif = 'Data berhasil dihapus.';      $notifType = 'success'; break;
    case 'updated':   $notif = 'Data berhasil diperbarui.';   $notifType = 'success'; break;
    case 'not_found': $notif = 'Data tidak ditemukan.';       $notifType = 'error';   break;
    case 'error':     $notif = 'Terjadi kesalahan sistem.';   $notifType = 'error';   break;
}

// Ambil semua data user
$query  = 'SELECT * FROM users ORDER BY id DESC';
$result = mysqli_query($conn, $query);
$users  = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $users[] = $row;
    }
} else {
    die('Query gagal: ' . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Users - PWeb Akademik</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<nav class="navbar">
    <a href="../index.php" class="brand">PWeb Akademik</a>
    <div>
        <a href="../auth/register.php">+ Tambah User</a>
        <a href="../auth/logout.php">Logout</a>
    </div>
</nav>

<div class="container">
    <div class="table-wrapper">
        <h2 style="margin-bottom:20px;color:#1F4E79">
            Daftar Pengguna <span class="badge"><?= count($users) ?></span>
        </h2>

        <?php if ($notif): ?>
            <div class="alert alert-<?= $notifType ?>"><?= htmlspecialchars($notif) ?></div>
        <?php endif; ?>

        <?php if (empty($users)): ?>
            <p style="text-align:center;color:#888">Belum ada data pengguna.</p>
        <?php else: ?>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php $no = 1; foreach ($users as $user): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($user['name']) ?></td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td><?= htmlspecialchars($user['address']) ?></td>
                        <td>
                            <!-- Tombol Detail -->
                            <a href="detail.php?id=<?= $user['id'] ?>"
                               class="btn btn-primary"
                               style="font-size:12px;padding:5px 10px">Detail</a>

                            <!-- Tombol Edit -->
                            <a href="edit.php?id=<?= $user['id'] ?>"
                               class="btn"
                               style="font-size:12px;padding:5px 10px;
                                      background:#28a745;color:white;margin-left:5px">Edit</a>

                            <!-- Tombol Hapus -->
                            <a href="javascript:void(0)"
                               onclick="konfirmasiHapus(<?= $user['id'] ?>)"
                               class="btn btn-danger"
                               style="margin-left:5px">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<script src="../assets/js/script.js"></script>
</body>
</html>
