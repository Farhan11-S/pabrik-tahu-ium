<?php
// views/products.php
/** $config, $wadahs */
$title = 'Produk';
include __DIR__ . '/partials/header.php';
?>

<h2 class="text-3xl font-bold text-center"><?= e($title) ?></h2>
<p class="text-center text-sm text-gray-600 mt-2">Berbagai pilihan tahu berkualitas untuk memenuhi kebutuhan Anda</p>

<div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
  <?php foreach ($wadahs as $w): ?>
    <div class="bg-white p-4 rounded-xl shadow-sm">
      <div class="h-44 rounded-lg bg-gray-100 flex items-center justify-center">
        <img src="<?= e($config->assets->hero2) ?>" alt="<?= e($w['jenis_wadah']) ?>" class="object-cover h-full w-full rounded-lg">
      </div>
      <h3 class="mt-4 font-semibold text-[color:var(--brown)]"><?= e($w['jenis_wadah']) ?></h3>
      <p class="text-yellow-700 font-bold mt-2">Rp. <?= number_format($w['harga_satuan'], 0, ',', '.') ?> / tong</p>
      <p class="mt-2 text-sm text-gray-600"><?= e($w['note'] ?? '') ?></p>
      <div class="mt-4">
        <a href="/order" class="inline-block px-4 py-2 bg-[color:var(--yellow-primary)] rounded-md">Pesan Sekarang</a>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>
