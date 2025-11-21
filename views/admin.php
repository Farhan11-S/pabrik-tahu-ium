<?php
// views/admin.php
$title = 'Admin - Daftar Pesanan';
include __DIR__ . '/partials/header.php';

// fetch latest orders (20)
$stmt = db()->prepare("SELECT p.*, w.jenis_wadah FROM pesanan p JOIN wadah w ON p.wadah_id = w.id ORDER BY p.tanggal_pemesanan DESC LIMIT 0, 50");
$stmt->execute();
$pesanans = $stmt->fetchAll();
?>

<h2 class="text-2xl font-bold">Daftar Pesanan</h2>
<div class="mt-4 bg-white rounded-lg shadow p-4 overflow-auto">
  <table class="w-full table-auto">
    <thead>
      <tr class="text-left text-sm text-gray-600">
        <th class="p-2">ID</th>
        <th class="p-2">Nama</th>
        <th class="p-2">HP</th>
        <th class="p-2">Wadah</th>
        <th class="p-2">Qty</th>
        <th class="p-2">Harga Total</th>
        <th class="p-2">Pickup</th>
        <th class="p-2">Status</th>
        <th class="p-2">Tanggal</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($pesanans as $p): ?>
        <tr class="border-t">
          <td class="p-2"><?= e($p['id']) ?></td>
          <td class="p-2"><?= e($p['nama_customer']) ?></td>
          <td class="p-2"><?= e($p['nomor_hp']) ?></td>
          <td class="p-2"><?= e($p['jenis_wadah']) ?></td>
          <td class="p-2"><?= e($p['kuantitas']) ?></td>
          <td class="p-2">Rp <?= number_format($p['harga_total'],0,',','.') ?></td>
          <td class="p-2"><?= e($p['tanggal_pengambilan']) ?></td>
          <td class="p-2"><?= e($p['status']) ?></td>
          <td class="p-2"><?= e($p['tanggal_pemesanan']) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>
