<?php
// views/partials/header.php
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title><?= e($config->site->name) ?> - <?= isset($title) ? e($title) : 'Selamat datang' ?></title>

  <!-- Tailwind Play CDN (simple, no build step). For production, compile Tailwind locally. -->
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    /* small token overrides to match your palette */
    :root{
      --yellow-primary: #F7D774;
      --yellow-dark: #E8C35C;
      --brown: #6C4E2A;
      --cream: #FFF6D5;
    }
    .brand-title { font-family: 'Poppins', sans-serif; }
    .body-font { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
  </style>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
</head>
<body class="body-font bg-[color:var(--cream)] text-[color:var(--brown)]">
  <header class="bg-white shadow-sm">
    <div class="container mx-auto flex items-center justify-between py-4 px-6">
      <div class="flex items-center gap-3">
        <div class="w-12 h-12 rounded-lg bg-[color:var(--yellow-primary)] flex items-center justify-center">
          <svg class="w-6 h-6 text-[color:var(--brown)]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M3 7h18M3 12h18M3 17h18"/></svg>
        </div>
        <div>
          <div class="brand-title text-lg text-[color:var(--brown)] font-bold"><?= e($config->site->name) ?></div>
          <div class="text-xs text-gray-500">Pak Supri</div>
        </div>
      </div>

      <nav class="space-x-6 hidden md:block">
        <a href="/" class="text-sm">Beranda</a>
        <a href="/about" class="text-sm">Tentang Kami</a>
        <a href="/products" class="text-sm">Produk</a>
        <a href="/contact" class="text-sm">Kontak</a>
      </nav>

      <div>
        <a href="/order" class="inline-flex items-center gap-2 bg-[color:var(--yellow-primary)] text-[color:var(--brown)] px-4 py-2 rounded-full font-semibold shadow">Pesan Sekarang</a>
      </div>
    </div>
  </header>

  <main class="container mx-auto px-6 py-10">
