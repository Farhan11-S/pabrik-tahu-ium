<?php
// app/order-handler.php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /order');
    exit;
}

require __DIR__ . '/functions.php';
$config = require __DIR__ . '/config.php';

// collect & validate
$nama = trim($_POST['nama'] ?? '');
$nomor = trim($_POST['nomor_hp'] ?? '');
$wadah_id = intval($_POST['wadah_id'] ?? 0);
$kuantitas = intval($_POST['kuantitas'] ?? 1);
$tanggal_pengambilan = $_POST['tanggal_pengambilan'] ?? null;
$jenis_potongan = trim($_POST['jenis_potongan'] ?? '');
$note = trim($_POST['note'] ?? '');

$errors = [];
if ($nama === '') $errors[] = 'Nama harus diisi';
if (!preg_match('/^\d{9,15}$/', preg_replace('/\D/', '', $nomor))) $errors[] = 'Nomor HP tidak valid';
if ($wadah_id <= 0) $errors[] = 'Pilih jenis potongan';
if ($kuantitas <= 0) $errors[] = 'Kuantitas minimal 1';

if (!empty($errors)) {
    // simple redirect back with errors (for production, keep old inputs/session)
    session_start();
    $_SESSION['order_errors'] = $errors;
    header('Location: /order');
    exit;
}

// fetch price from DB to avoid trusting client
$stmt = db()->prepare("SELECT harga_satuan, modal_satuan FROM wadah WHERE id = ?");
$stmt->execute([$wadah_id]);
$wadah = $stmt->fetch();
if (!$wadah) {
    die('Jenis potongan tidak ditemukan');
}

$harga_total = bcmul((string)$wadah['harga_satuan'], (string)$kuantitas, 2);
$modal_total = bcmul((string)$wadah['modal_satuan'], (string)$kuantitas, 2);

// insert
$insert = db()->prepare("INSERT INTO pesanan
    (nama_customer, nomor_hp, wadah_id, jenis_potongan, kuantitas, tanggal_pemesanan, tanggal_pengambilan, status, modal_total, harga_total, note)
    VALUES (:nama, :nomor, :wadah_id, :jenis_potongan, :kuantitas, NOW(), :tanggal_pengambilan, 'baru', :modal_total, :harga_total, :note)
");
$insert->execute([
    ':nama' => $nama,
    ':nomor' => $nomor,
    ':wadah_id' => $wadah_id,
    ':jenis_potongan' => $jenis_potongan,
    ':kuantitas' => $kuantitas,
    ':tanggal_pengambilan' => $tanggal_pengambilan ?: null,
    ':modal_total' => $modal_total,
    ':harga_total' => $harga_total,
    ':note' => $note
]);

// success redirect
header('Location: /?ordered=1');
exit;
