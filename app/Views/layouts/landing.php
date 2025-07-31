    <!DOCTYPE html>
    <html lang="id">
    <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= esc($title ?? 'Ne Gandeng') ?></title>
    <meta name="description" content="Sewa Tongkonan dan Lumbung di Desa Wisata Ne' Gandeng, Toraja. Pengalaman budaya yang unik dan berkesan.">
    <link rel="icon" href="/favicon.ico" type="image/x-icon">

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

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet" />
    </head>

    <body class="bg-white text-gray-900 font-sans scroll-smooth overflow-x-hidden">

    <!-- Navbar -->
    <header class="flex justify-between items-center px-10 py-6 fixed top-0 w-full bg-white shadow z-50">
        <a href="/" class="text-2xl font-extrabold text-primary">Desa Wisata</a>
        <nav class="hidden md:flex space-x-8 text-sm font-medium">
        <a href="#fitur" class="hover:text-primary transition">Fitur</a>
        <a href="#harga" class="hover:text-primary transition">Harga</a>
        <a href="#tentang" class="hover:text-primary transition">Tentang</a>
        </nav>
        <a href="/login" class="hidden md:inline-block px-5 py-2 rounded bg-primary text-white font-semibold hover:bg-indigo-600 transition">Masuk</a>
    </header>

    <!-- Hero Section -->
    <section class="relative bg-cover bg-center bg-no-repeat min-h-[600px] flex items-center justify-center text-center px-6" style="background-image: url('/img/landing.jpg');">
        <div class="absolute inset-0 bg-black bg-opacity-60"></div>
        <div class="relative z-10 max-w-3xl text-white animate-fade-in">
        <h1 class="text-4xl md:text-6xl font-extrabold mb-6 leading-tight drop-shadow-lg">
            Penyewaan <span class="text-primary">Tongkonan & Lumbung</span>
        </h1>
        <p class="text-lg md:text-xl font-medium mb-8 drop-shadow">
            Jelajahi budaya Toraja dengan pengalaman menginap unik di Desa Wisata Ne' Gandeng.
        </p>
        <a href="/penyewaan/create" class="inline-block bg-primary text-white font-semibold py-3 px-8 rounded-full hover:bg-indigo-700 transition shadow-lg">
            Pesan Sekarang
        </a>
        </div>
    </section>

    <!-- Fitur -->
    <section id="fitur" class="py-24 px-6 bg-white">
        <div class="max-w-6xl mx-auto text-center">
        <h2 class="text-4xl font-bold mb-4">Fitur Unggulan</h2>
        <p class="text-gray-600 mb-12">Dirancang untuk kemudahan dan kenyamanan Anda</p>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            <div class="p-6 border rounded-xl hover:shadow-2xl transition duration-300">
            <div class="text-primary text-3xl mb-2">📅</div>
            <h3 class="text-xl font-semibold mb-2">Cek Ketersediaan</h3>
            <p class="text-gray-600">Pantau unit yang tersedia secara real-time.</p>
            </div>
            <div class="p-6 border rounded-xl hover:shadow-2xl transition duration-300">
            <div class="text-primary text-3xl mb-2">💳</div>
            <h3 class="text-xl font-semibold mb-2">Pembayaran Digital</h3>
            <p class="text-gray-600">Pembayaran mudah dan aman via Midtrans.</p>
            </div>
            <div class="p-6 border rounded-xl hover:shadow-2xl transition duration-300">
            <div class="text-primary text-3xl mb-2">🎁</div>
            <h3 class="text-xl font-semibold mb-2">Kupon Diskon</h3>
            <p class="text-gray-600">Masukkan kupon khusus untuk potongan harga.</p>
            </div>
        </div>
        </div>
    </section>

    <!-- Harga -->
    <section id="harga" class="py-24 px-6 bg-gray-50">
        <div class="max-w-5xl mx-auto text-center">
        <h2 class="text-4xl font-bold mb-4">Harga Penyewaan</h2>
        <p class="text-gray-600 mb-12">Biaya sesuai durasi dan fasilitas</p>
        <div class="grid md:grid-cols-2 gap-8">
            <div class="p-8 bg-white rounded-xl shadow-lg hover:shadow-2xl transition">
            <h3 class="text-xl font-semibold mb-2">Tongkonan</h3>
            <p class="text-4xl font-bold text-primary mb-2">Rp 650.000 / malam</p>
            <p class="text-gray-600 mb-4">Tempat tinggal tradisional Toraja yang megah dan sakral.</p>
            <a href="/penyewaan/create" class="inline-block bg-primary text-white px-5 py-2 rounded hover:bg-indigo-600 transition">Pesan Sekarang</a>
            </div>
            <div class="p-8 bg-white rounded-xl shadow-lg hover:shadow-2xl transition">
            <h3 class="text-xl font-semibold mb-2">Lumbung</h3>
            <p class="text-4xl font-bold text-primary mb-2">Rp 250.000 / malam</p>
            <p class="text-gray-600 mb-4">Lumbung kecil dengan nuansa budaya dan kenyamanan.</p>
            <a href="/penyewaan/create" class="inline-block bg-primary text-white px-5 py-2 rounded hover:bg-indigo-600 transition">Pesan Sekarang</a>
            </div>
        </div>
        </div>
    </section>

    <!-- Tentang -->
    <section id="tentang" class="py-24 px-6 bg-white">
        <div class="max-w-4xl mx-auto text-center">
        <h2 class="text-4xl font-bold mb-4">Tentang Kami</h2>
        <p class="text-gray-600 max-w-2xl mx-auto">
            Ne' Gandeng adalah inisiatif wisata budaya lokal Toraja yang memperkenalkan kehidupan tradisional melalui penyewaan Tongkonan dan Lumbung sebagai tempat menginap. Kami berkomitmen untuk pelestarian budaya dan pemberdayaan masyarakat lokal.
        </p>
        </div>
    </section>

    <!-- Lokasi -->
    <section id="lokasi" class="py-24 px-6 bg-gray-100">
    <div class="max-w-5xl mx-auto text-center">
        <h2 class="text-4xl font-bold mb-6">Lokasi Ne' Gandeng</h2>
        <p class="text-gray-600 mb-8">Kunjungi langsung lokasi kami di Toraja untuk merasakan nuansa budaya yang otentik.</p>
        <div class="rounded-lg overflow-hidden shadow-lg">
        <iframe class="w-full h-[450px] border-0"
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3984.6041680985013!2d119.94583017472934!3d-2.9295453970467706!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2d93c2e0271f617b%3A0xd8770c57a0d6da62!2sMuseum%20Ne&#39;%20Gandeng!5e0!3m2!1sid!2sid!4v1753866908704!5m2!1sid!2sid"
            allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
        </iframe>
        </div>
    </div>
    </section>

    <!-- Footer -->
    <footer class="py-10 text-center text-gray-500 bg-white border-t mt-10">
        <p>&copy; <?= date('Y') ?> Ne’ Gandeng. All rights reserved.</p>
    </footer>

    <!-- Back to Top -->
    <a href="#" class="fixed bottom-6 right-6 bg-primary text-white p-3 rounded-full shadow-md hover:bg-indigo-600 transition">
        ↑
    </a>

    <!-- Animasi Fade -->
    <style>
        @keyframes fade-in {
        0% { opacity: 0; transform: translateY(20px); }
        100% { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in {
        animation: fade-in 1s ease-out forwards;
        }
    </style>
    </body>
    </html>
