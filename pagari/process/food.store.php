<?php
require_once "inc/config.php";
require_once "inc/auth.php";

// Pastikan request dari POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header("Location: " . url('nutrisi.php'));
  exit;
}

// Ambil & sanitasi data
$nama     = trim($_POST['nama'] ?? '');
$gula     = $_POST['gula'] !== '' ? (int)$_POST['gula'] : null;
$protein  = $_POST['protein'] !== '' ? (int)$_POST['protein'] : null;
$serat    = $_POST['serat'] !== '' ? (int)$_POST['serat'] : null;
$karbo    = $_POST['karbo'] !== '' ? (int)$_POST['karbo'] : null;
$kategori = $_POST['kategori'] ?? '';
$gambar   = trim($_POST['gambar'] ?? '');

// Validasi minimal
if ($nama === '') {
  $_SESSION['error'] = "Nama makanan wajib diisi.";
  header("Location: " . url('nutrisi.php'));
  exit;
}

// Simpan ke database
$stmt = $conn->prepare("
  INSERT INTO foods
  (nama, gula, protein, serat, karbo, kategori, gambar)
  VALUES (?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
  "siiiiss",
  $nama,
  $gula,
  $protein,
  $serat,
  $karbo,
  $kategori,
  $gambar
);

if ($stmt->execute()) {
  $_SESSION['success'] = "Makanan berhasil ditambahkan.";
} else {
  $_SESSION['error'] = "Gagal menyimpan data makanan.";
}

$stmt->close();

// Redirect kembali ke halaman nutrisi
header("Location: " . url('nutrisi.php'));
exit;
