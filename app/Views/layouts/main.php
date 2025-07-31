<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= esc($title ?? 'Ne’ Gandeng') ?></title>

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Inter', 'sans-serif'],
          },
          colors: {
            primary: '#5B2EFF',
            dark: '#0E0E10',
          }
        }
      }
    }
  </script>

  <!-- Inter font -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet" />
</head>
<body class="bg-white text-gray-900 font-sans flex flex-col min-h-screen">

  <!-- Navbar -->
  <header class="fixed top-0 left-0 right-0 bg-white shadow z-50">
    <div class="w-full px-10 py-4 flex justify-between items-center">
      <a href="/" class="text-2xl font-extrabold text-primary">Desa Wisata</a>
      <nav class="hidden md:flex space-x-6 font-medium text-sm">
        <?php if (!session()->get('logged_in')) : ?>
          <a href="/" class="hover:text-primary transition">Beranda</a>
          <a href="/login" class="hover:text-primary transition">Masuk</a>
          <a href="/register" class="hover:text-primary transition">Daftar</a>
        <?php else: ?>
          <?php if (session()->get('role') === 'admin'): ?>
            <a href="/dashboard" class="hover:text-primary transition">Dashboard</a>
            <a href="/admin/kupon" class="hover:text-primary transition">Kupon</a>
            <a href="/galeri-unit" class="hover:text-primary transition">Galeri Unit</a>
            <a href="/unit/create" class="hover:text-primary transition">Tambah Unit</a>
            <a href="/admin/statistik" class="hover:text-primary transition">Statistik</a>
            <a href="/admin/penyewaan" class="hover:text-primary transition">Penyewaan</a>
          <?php else: ?>
            <a href="/penyewaan" class="hover:text-primary transition">Penyewaan</a>
            <a href="/galeri-unit" class="hover:text-primary transition">Galeri Unit</a>
          <?php endif; ?>
          <a href="/logout" class="text-red-600 hover:text-red-800 transition">Keluar</a>
        <?php endif; ?>
      </nav>

      <!-- Mobile menu toggle (optional) -->
      <div class="md:hidden">
        <!-- You can add hamburger menu here for mobile -->
      </div>
    </div>
  </header>

  <!-- Content -->
  <main class="flex-grow pt-28 pb-12 px-6 max-w-5xl w-full mx-auto">
    <?= $this->renderSection('content') ?>
  </main>

  <!-- Footer -->
  <footer class="bg-white border-t py-4 text-center text-sm text-gray-500">
    &copy; <?= date('Y') ?> Ne' Gandeng. All rights reserved.
  </footer>

</body>
</html>
