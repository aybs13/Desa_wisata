<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<style>
    body {
        background: url("<?= base_url('/images/2.png') ?>") center center / cover no-repeat fixed;
        font-family: 'Inter', sans-serif;
    }
</style>

<div class="min-h-screen flex items-center justify-center px-4">
    <div class="w-full max-w-md bg-white/80 backdrop-blur-lg rounded-xl shadow-xl p-8">
        <h2 class="text-2xl font-semibold text-center text-green-600 mb-6">Buat Akun Baru</h2>

        <?php if (isset($validation)): ?>
            <div class="bg-red-100 border border-red-300 text-red-600 p-3 mb-4 rounded">
                <?= $validation->listErrors() ?>
            </div>
        <?php endif; ?>

        <form method="post" action="/register/process" class="space-y-4">
            <?= csrf_field() ?>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                <input type="text" name="username" placeholder="Nama pengguna..."
                    class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-500" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" placeholder="Alamat email..."
                    class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-500" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password" placeholder="Password..."
                    class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-500" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
                <input type="password" name="password_confirm" placeholder="Ulangi password..."
                    class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-500" required>
            </div>

            <button type="submit"
                class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg transition">
                Daftar Sekarang
            </button>
        </form>

        <p class="text-center text-sm text-gray-700 mt-4">
            Sudah punya akun? <a href="/login" class="text-green-600 hover:underline font-medium">Login di sini</a>
        </p>
    </div>
</div>

<?= $this->endSection() ?>
