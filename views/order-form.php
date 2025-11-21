<?php
// views/order-form.php
/** $config, $wadahs */
$title = 'Form Pemesanan';
include __DIR__ . '/partials/header.php';
session_start();
$errors = $_SESSION['order_errors'] ?? [];
unset($_SESSION['order_errors']);
?>

<h2 class="text-4xl font-bold text-center"><?= e($title) ?></h2>
<p class="text-center text-gray-600 mt-2">Isi formulir di bawah ini dan kami akan segera menghubungi Anda</p>

<div class="mt-8 max-w-3xl mx-auto bg-white rounded-xl p-6 shadow">
  <?php if (!empty($errors)): ?>
    <div class="bg-red-50 border border-red-200 text-red-700 p-3 rounded mb-4">
      <ul>
        <?php foreach ($errors as $err): ?>
          <li><?= e($err) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form action="/submit-order" method="POST" class="space-y-4">
    <div>
      <label class="block text-sm font-medium">Nama Lengkap</label>
      <input type="text" name="nama" class="mt-1 w-full border rounded px-3 py-2" placeholder="Masukkan nama lengkap Anda" required>
    </div>

    <div>
      <label class="block text-sm font-medium">Nomor HP</label>
      <input type="text" name="nomor_hp" class="mt-1 w-full border rounded px-3 py-2" placeholder="081234567890" required>
    </div>

    <div>
      <label class="block text-sm font-medium">Jenis Potongan / Wadah</label>
      <select name="wadah_id" class="mt-1 w-full border rounded px-3 py-2" required>
        <option value="">Pilih jenis potongan</option>
        <?php foreach($wadahs as $w): ?>
          <option value="<?= e($w['id']) ?>"><?= e($w['jenis_wadah']) ?> (Rp <?= number_format($w['harga_satuan'],0,',','.') ?> / tong)</option>
        <?php endforeach; ?>
      </select>
    </div>

    <div>
      <label class="block text-sm font-medium">Jumlah (Tong)</label>
      <input type="number" name="kuantitas" class="mt-1 w-full border rounded px-3 py-2" min="1" value="1" required>
    </div>

    <div>
      <label class="block text-sm font-medium">Tanggal Ambil</label>
      <input type="date" name="tanggal_pengambilan" class="mt-1 w-full border rounded px-3 py-2">
    </div>

    <div>
      <label class="block text-sm font-medium">Catatan (opsional)</label>
      <textarea name="note" rows="4" class="mt-1 w-full border rounded px-3 py-2" placeholder="Catatan tambahan (opsional)"></textarea>
    </div>

    <div class="mt-4">
      <button type="submit" class="w-full bg-[color:var(--yellow-primary)] text-[color:var(--brown)] font-semibold px-4 py-2 rounded-lg">KIRIM PESANAN</button>
    </div>
  </form>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>
