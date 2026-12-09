<?php
session_start();
if (!isset($_SESSION['buku'])) {
  $_SESSION['buku'] = [
    ["judul" => "Cerita Siska Aulia", "penulis" => "Siska Aulia", "stok" => 5],
    ["judul" => "Petualangan Keysha Naura", "penulis" => "Keysha Naura", "stok" => 3],
    ["judul" => "Kisah Vaniesya Nazhara", "penulis" => "Vaniesya Nazhara", "stok" => 2],
  ];
}

$cari = $_GET['cari'] ?? '';
$buku_tampil = $_SESSION['buku'];
if ($cari != '') {
  $buku_tampil = array_filter($buku_tampil, function($b) use ($cari) {
    return stripos($b['judul'], $cari) !== false;
  });
}

if (isset($_GET['pinjam'])) {
  $i = $_GET['pinjam'];
  if ($_SESSION['buku'][$i]['stok'] > 0) {
    $_SESSION['buku'][$i]['stok']--;
  }
  header("Location: index.php");
  exit;
}

if (isset($_GET['kembali'])) {
  $i = $_GET['kembali'];
  $_SESSION['buku'][$i]['stok']++;
  header("Location: index.php");
  exit;
}

if (isset($_POST['tambah'])) {
  $_SESSION['buku'][] = ["judul" => $_POST['judul'], "penulis" => $_POST['penulis'], "stok" => (int)$_POST['stok']];
  header("Location: index.php");
  exit;
}
?>

<style>
  body { font-family: Arial; background: #fff8f0; padding: 20px; }
  h1 { color: #7a3b00; }
  table { background: white; border-collapse: collapse; }
  th { background: #ffcc80; }
  a { text-decoration: none; color: #0b5ed7; font-weight: bold; }
  button { background: #ff8c00; color: white; border: none; padding: 8px 15px; border-radius: 5px; cursor: pointer; }
  input { padding: 7px; }
</style>

<h1>📚 Perpustakaan Nur Azkia</h1>
<p><b>Nama:</b> Nur Azkia | <b>Kelas:</b> 3D Sistem Informasi | <b>Tema:</b> Perpustakaan</p>
<p>Selamat datang! Silakan cari dan pinjam buku.</p>

<form method="GET">
  <input type="text" name="cari" placeholder="Cari judul buku..." value="<?= $cari; ?>">
  <button type="submit">Cari</button>
  <a href="index.php">Reset</a>
</form>
<br>

<table border="1" cellpadding="10">
  <tr>
    <th>Judul Buku</th>
    <th>Penulis</th>
    <th>Stok</th>
    <th>Status</th>
    <th>Aksi</th>
  </tr>
  <?php foreach ($buku_tampil as $i => $b): ?>
  <tr>
    <td><?= $b['judul']; ?></td>
    <td><?= $b['penulis']; ?></td>
    <td><?= $b['stok']; ?></td>
    <td><?= $b['stok'] > 0 ? 'Tersedia ✅' : 'Habis ❌'; ?></td>
    <td>
      <a href="?pinjam=<?= $i; ?>">Pinjam</a> |
      <a href="?kembali=<?= $i; ?>">Kembalikan</a>
    </td>
  </tr>
  <?php endforeach; ?>
</table>

<br><hr><br>
<h3>➕ Tambah Buku Baru</h3>
<form method="POST">
  Judul: <input type="text" name="judul" required><br><br>
  Penulis: <input type="text" name="penulis" required><br><br>
  Stok: <input type="number" name="stok" required><br><br>
  <button type="submit" name="tambah">Simpan Buku</button>
</form>

<p><i>Dibuat oleh Nur Azkia - Kelas 3D Sistem Informasi</i></p>