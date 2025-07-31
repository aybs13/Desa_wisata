<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Tailwind Custom Background -->
<style>
  body {
    background-image: url("<?= base_url('images/1.png') ?>");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
  }
</style>

<div class="min-h-screen flex items-center justify-center backdrop-blur-sm px-4">
  <div class="bg-white/90 rounded-xl shadow-lg max-w-md w-full p-8">
    <h2 class="text-2xl font-bold text-indigo-700 text-center mb-6">Login ke Akun Anda</h2>

    <?php if (session()->getFlashdata('error')): ?>
      <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        <?= session()->getFlashdata('error') ?>
      </div>
    <?php endif; ?>

    <form method="post" action="/login/process" class="space-y-4">
      <?= csrf_field() ?>
      
      <div>
        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
        <input type="email" name="email" id="email" placeholder="Masukkan email..."
               class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none"
               required>
      </div>

      <div>
        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
        <input type="password" name="password" id="password" placeholder="Masukkan password..."
               class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none"
               required>
      </div>

      <button type="submit"
              class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 rounded-lg transition">
        Login
      </button>
    </form>

    <p class="text-center text-sm mt-4 text-gray-600">
      Belum punya akun?
      <a href="/register" class="text-indigo-600 hover:underline">Daftar di sini</a>
    </p>
  </div>
</div>

<?= $this->endSection() ?>
