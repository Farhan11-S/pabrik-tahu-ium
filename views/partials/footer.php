<?php
// views/partials/footer.php
?>
  </main>
  <footer class="bg-[color:var(--brown)] text-white py-10">
    <div class="container mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-6">
      <div>
        <h3 class="font-bold text-lg"><?= e($config->site->name) ?></h3>
        <p class="mt-3 text-sm">Produksi tahu segar berkualitas setiap hari dengan bahan pilihan dan proses yang higienis.</p>
      </div>
      <div>
        <h4 class="font-semibold mb-2">Menu</h4>
        <ul class="space-y-2 text-sm">
          <li><a href="/" class="text-white/80">Beranda</a></li>
          <li><a href="/about" class="text-white/80">Tentang Kami</a></li>
          <li><a href="/contact" class="text-white/80">Kontak</a></li>
          <li><a href="/order" class="text-white/80">Pesan Sekarang</a></li>
        </ul>
      </div>
      <div>
        <h4 class="font-semibold mb-2">Kontak</h4>
        <p class="text-sm">+62 812-3456-7890<br>tahupaksupri@example.com</p>
      </div>
    </div>
    <div class="mt-8 text-center text-sm opacity-80">© <?= date('Y') ?> <?= e($config->site->name) ?>. All rights reserved.</div>
  </footer>
</body>
</html>
