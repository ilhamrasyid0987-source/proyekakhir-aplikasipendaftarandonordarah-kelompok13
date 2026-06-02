<?php
include 'config/koneksi.php';
// Mengambil data stok darah PMI untuk ditampilkan ke publik (Read entitas lain)
$result_stok = $conn->query("SELECT * FROM stok_darah");
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peduli Darah - Aplikasi Pendaftaran Donor Darah</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-50 text-gray-800 font-sans">

    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 flex justify-between items-center h-16">
            <div class="flex items-center gap-2">
                <span class="text-2xl text-red-600 font-bold tracking-wider">🩸 PeduliDarah</span>
            </div>

            <div class="hidden md:flex items-center gap-6 font-medium">
                <a href="#hero" class="hover:text-red-600 transition">Beranda</a>
                <a href="#edukasi" class="hover:text-red-600 transition">Manfaat Donor</a>
                <a href="#stok" class="hover:text-red-600 transition">Stok Darah</a>
                <a href="#kontak" class="hover:text-red-600 transition">Contact Admin</a>
                <a href="login.php"
                    class="bg-red-600 text-white px-5 py-2 rounded-lg font-semibold hover:bg-red-700 transition">Masuk /
                    Daftar</a>
            </div>

            <div class="flex md:hidden">
                <button id="hamburger-btn" type="button" class="text-gray-600 hover:text-red-600 focus:outline-none"
                    aria-label="Toggle menu">
                    <svg class="h-6 w-6 fill-none stroke-current stroke-2" viewBox="0 0 24 24">
                        <path id="hamburger-icon" d="M4 6h16M4 12h16M4 18h16" stroke-linecap="round" />
                    </svg>
                </button>
            </div>
        </div>

        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-100 shadow-inner">
            <div class="px-4 pt-2 pb-4 space-y-2 font-medium">
                <a href="#hero"
                    class="mobile-nav-link block py-2 px-3 hover:bg-red-50 hover:text-red-600 rounded-lg transition">Beranda</a>
                <a href="#edukasi"
                    class="mobile-nav-link block py-2 px-3 hover:bg-red-50 hover:text-red-600 rounded-lg transition">Manfaat
                    Donor</a>
                <a href="#stok"
                    class="mobile-nav-link block py-2 px-3 hover:bg-red-50 hover:text-red-600 rounded-lg transition">Stok
                    Darah</a>
                <a href="#kontak"
                    class="mobile-nav-link block py-2 px-3 hover:bg-red-50 hover:text-red-600 rounded-lg transition">Kontak
                    Admin</a>
                <div class="pt-2">
                    <a href="login.php"
                        class="block text-center bg-red-600 text-white py-2 rounded-xl font-semibold hover:bg-red-700 transition">Masuk
                        / Daftar</a>
                </div>
            </div>
        </div>
    </nav>

    <section id="hero" class="bg-gradient-to-br from-red-600 to-red-800 text-white py-20 px-4">
        <div class="max-w-4xl mx-auto text-center">
            <h1 class="text-4xl md:text-5xl font-extrabold mb-6 leading-tight">Setetes Darah Anda, <br>Bukti Cinta untuk
                Sesama</h1>
            <p class="text-lg md:text-xl text-red-100 mb-8 max-w-2xl mx-auto">Bergabunglah menjadi pahlawan kemanusiaan.
                Daftarkan diri Anda secara online dan bantu selamatkan nyawa orang lain hari ini.</p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="register.php"
                    class="bg-white text-red-700 font-bold px-6 py-3 rounded-xl shadow-lg hover:bg-gray-100 transition w-full sm:w-auto">Mulai
                    Daftar Akun</a>
                <a href="#stok"
                    class="bg-red-700 text-white border border-red-500 font-semibold px-6 py-3 rounded-xl hover:bg-red-900 transition w-full sm:w-auto">Lihat
                    Stok PMI</a>
            </div>
        </div>
    </section>

    <section id="edukasi" class="max-w-6xl mx-auto py-16 px-4">
        <h2 class="text-3xl font-bold text-center text-gray-800 mb-12">Mengapa Kita Harus Donor Darah?</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 text-center">
                <div class="text-4xl mb-4">❤️</div>
                <h3 class="text-xl font-bold mb-2">Menjaga Kesehatan Jantung</h3>
                <p class="text-gray-600 text-sm">Membantu mengurangi penyumbatan pembuluh darah dan menjaga sirkulasi
                    darah tetap stabil.</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 text-center">
                <div class="text-4xl mb-4">🔄</div>
                <h3 class="text-xl font-bold mb-2">Pembaruan Sel Darah</h3>
                <p class="text-gray-600 text-sm">Merangsang produksi sel darah merah baru, sehingga tubuh Anda menjadi
                    lebih segar.</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 text-center">
                <div class="text-4xl mb-4">🛡️</div>
                <h3 class="text-xl font-bold mb-2">Deteksi Penyakit Sejak Dini</h3>
                <p class="text-gray-600 text-sm">Setiap darah yang didonorkan akan melalui uji klinis skrining penyakit
                    serius secara gratis.</p>
            </div>
        </div>
    </section>

    <section id="stok" class="bg-gray-100 py-16 px-4">
        <div class="max-w-5xl mx-auto">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-4">Ketersediaan Stok Darah</h2>
            <p class="text-center text-gray-600 mb-10 text-sm md:text-base">Data ketersediaan kantong darah di Unit
                Donor Darah (UDD) PMI saat ini.</p>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <?php while ($stok = $result_stok->fetch_assoc()): ?>
                    <div class="bg-white p-6 rounded-2xl shadow-sm border-t-4 border-red-600 text-center">
                        <span class="text-gray-400 font-bold uppercase text-xs tracking-wider">Golongan Darah</span>
                        <div class="text-4xl font-black text-gray-950 my-2">
                            <?= htmlspecialchars($stok['golongan_darah']); ?>
                        </div>
                        <span class="inline-block bg-red-50 text-red-700 text-xs font-bold px-3 py-1 rounded-full">
                            <?= htmlspecialchars($stok['jumlah_kantong']); ?> Kantong Ready
                        </span>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <section id="kontak" class="bg-gray-100 py-12 px-4 border-t border-gray-200">
        <div class="max-w-3xl mx-auto text-center">
            <h2 class="text-2xl font-bold text-gray-800 mb-2">Hubungi Layanan Pengaduan UDD PMI</h2>
            <p class="text-sm text-gray-500 mb-6">Butuh bantuan teknis seputar jadwal donor atau akun pendaftaran?</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 max-w-xl mx-auto text-sm">
                <div class="bg-white p-4 rounded-xl border font-medium flex flex-col items-center justify-center gap-1">
                    <span>📞 WhatsApp Admin:</span>
                    <span class="text-red-600 font-mono font-bold">+62 812-3456-7890</span>
                </div>
                <div class="bg-white p-4 rounded-xl border font-medium flex flex-col items-center justify-center gap-1">
                    <span>✉️ Surel Admin:</span>
                    <span class="text-red-600 font-mono font-bold">admin@pedulidarah.id</span>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-gray-900 text-gray-400 py-8 text-center text-sm border-t border-gray-800">
        <p>&copy; 2026 Aplikasi Peduli Darah</p>
    </footer>

    <script>
        const hamburgerBtn = document.getElementById('hamburger-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const mobileLinks = document.querySelectorAll('.mobile-nav-link');
        const hamburgerIcon = document.getElementById('hamburger-icon');

        hamburgerBtn.addEventListener('click', function () {
            mobileMenu.classList.toggle('hidden');

            if (mobileMenu.classList.contains('hidden')) {
                hamburgerIcon.setAttribute('d', 'M4 6h16M4 12h16M4 18h16');
            } else {
                hamburgerIcon.setAttribute('d', 'M6 18L18 6M6 6l12 12');
            }
        });

        mobileLinks.forEach(link => {
            link.addEventListener('click', function () {
                // REVISI: Menggunakan classList.add agar menu mobile langsung tertutup rapi saat salah satu menu jangkar diklik
                mobileMenu.classList.add('hidden');
                hamburgerIcon.setAttribute('d', 'M4 6h16M4 12h16M4 18h16');
            });
        });
    </script>
</body>

</html>