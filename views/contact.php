<?php
// views/contact.php
$title = 'Kontak';
include __DIR__ . '/partials/header.php';
?>

<h2 class="text-4xl font-bold text-center"><?= e($title) ?></h2>
<p class="text-center text-gray-600 mt-2">Hubungi kami untuk pemesanan dan pertanyaan</p>

<div class="mt-8 grid md:grid-cols-3 gap-6">
  <div class="bg-white rounded-lg p-6 shadow">
    <h3 class="font-semibold">Alamat</h3>
    <p class="mt-2 text-sm text-gray-600">Jl. Mayor H. Basuno No.60, Plosokrajan, Kecamatan Jati, Kudus</p>
  </div>
  <div class="bg-white rounded-lg p-6 shadow">
    <h3 class="font-semibold">Nomor Telepon / WhatsApp</h3>
    <p class="mt-2 text-sm text-gray-600">+62 812-3456-7890</p>
  </div>
  <div class="bg-white rounded-lg p-6 shadow">
    <h3 class="font-semibold">Jam Operasional</h3>
    <p class="mt-2 text-sm text-gray-600">Senin-Sabtu: 10:00 - 15:00 WIB<br>Minggu: 10:00 - 16:00 WIB</p>
  </div>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>
