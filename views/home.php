<?php
// views/home.php
/** Variables: $config */
$title = 'Beranda';
include __DIR__ . '/partials/header.php';
?>

<div class="grid md:grid-cols-2 gap-8 items-center">
  <div>
    <h1 class="brand-title text-4xl md:text-5xl font-bold text-[color:var(--brown)]">Pabrik Tahu<br>Pak Supri</h1>
    <p class="mt-4 max-w-md text-gray-700">Produksi tahu segar berkualitas setiap hari dengan bahan pilihan dan proses yang higienis. Melayani kebutuhan tahu untuk rumah tangga, warung makan, dan restoran.</p>
    <div class="mt-6 flex gap-3">
      <a href="/products" class="px-4 py-2 bg-[color:var(--yellow-primary)] rounded-md font-semibold">Katalog Produk</a>
      <a href="/contact" class="px-4 py-2 border border-[color:var(--yellow-primary)] rounded-md">Hubungi Kami</a>
    </div>
  </div>

  <div class="mx-auto">
    <img src="<?= e($config->assets->hero) ?>" alt="Hero" class="rounded-2xl shadow-lg w-full max-w-sm" loading="lazy">
  </div>
</div>

<section class="mt-16">
  <h2 class="text-2xl font-bold text-center text-[color:var(--brown)]">Produk Unggulan Kami</h2>
  <p class="text-center text-sm text-gray-600 mt-2">Berbagai pilihan tahu berkualitas untuk memenuhi kebutuhan Anda</p>

  <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- example static cards (in products page we will load from DB). -->
    <div class="bg-white rounded-xl p-4 shadow-md">
      <img src="<?= e($config->assets->hero2) ?>" alt="tahu" class="rounded-lg w-full h-44 object-cover">
      <h3 class="mt-4 font-semibold text-[color:var(--brown)]">Tahu Putih Original</h3>
      <p class="text-sm text-gray-600 mt-2">Tahu putih segar dengan tekstur lembut dan rasa gurih alami</p>
      <div class="mt-4 flex items-center justify-between">
        <div>
          <div class="text-yellow-600 font-bold">RP. 110.000 / tong</div>
        </div>
        <a href="/order" class="text-sm text-[color:var(--brown)]">Lihat Detail →</a>
      </div>
    </div>

    <div class="bg-white rounded-xl p-4 shadow-md">
      <img src="<?= e($config->assets->hero2) ?>" alt="tahu" class="rounded-lg w-full h-44 object-cover">
      <h3 class="mt-4 font-semibold text-[color:var(--brown)]">Tahu Putih Original</h3>
      <p class="text-sm text-gray-600 mt-2">Tahu putih segar dengan tekstur lembut dan rasa gurih alami</p>
      <div class="mt-4 flex items-center justify-between">
        <div>
          <div class="text-yellow-600 font-bold">RP. 110.000 / tong</div>
        </div>
        <a href="/order" class="text-sm text-[color:var(--brown)]">Lihat Detail →</a>
      </div>
    </div>

    <div class="bg-white rounded-xl p-4 shadow-md">
      <img src="<?= e($config->assets->hero2) ?>" alt="tahu" class="rounded-lg w-full h-44 object-cover">
      <h3 class="mt-4 font-semibold text-[color:var(--brown)]">Tahu Putih Original</h3>
      <p class="text-sm text-gray-600 mt-2">Tahu putih segar dengan tekstur lembut dan rasa gurih alami</p>
      <div class="mt-4 flex items-center justify-between">
        <div>
          <div class="text-yellow-600 font-bold">RP. 110.000 / tong</div>
        </div>
        <a href="/order" class="text-sm text-[color:var(--brown)]">Lihat Detail →</a>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>
