<?php
include 'config/koneksi.php';
include 'config/auth.php';

cek_login();

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Membawa preferensi tema murni kembali ke standar terang (Light Mode)
$_SESSION['theme'] = 'light';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

//Query pencarian terintegrasi Nama/NIK & Diurutkan secara ASC (Terdekat)
if ($role === 'admin') {
    $stmt = $conn->prepare("SELECT p.*, s.golongan_darah FROM pendaftaran p JOIN stok_darah s ON p.golongan_darah_id = s.id WHERE p.nama_lengkap LIKE ? OR p.nik LIKE ? ORDER BY p.tanggal_donor ASC");
    $search_param = "%$search%";
    $stmt->bind_param("ss", $search_param, $search_param);
} else {
    $stmt = $conn->prepare("SELECT p.*, s.golongan_darah FROM pendaftaran p JOIN stok_darah s ON p.golongan_darah_id = s.id WHERE p.user_id = ? AND (p.nama_lengkap LIKE ? OR p.nik LIKE ?) ORDER BY p.tanggal_donor ASC");
    $search_param = "%$search%";
    $stmt->bind_param("iss", $user_id, $search_param, $search_param);
}
$stmt->execute();
$result_pendaftaran = $stmt->get_result();

$result_stok = $conn->query("SELECT * FROM stok_darah");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Peduli Darah</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <style type="text/tailwindcss">
        @theme {
            --animate-fade-in: fade-in 0.5s ease-out;
        }
        /* Memaksa Tailwind v4 mendeteksi kelas .dark di elemen html */
        @variant dark (&:where(.dark, .dark *));
    </style>

    <script>
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>

<body
    class="bg-gray-50 text-gray-800 dark:bg-gray-950 dark:text-gray-100 min-h-screen font-sans transition-colors duration-300">

    <nav
        class="bg-white text-gray-800 border-gray-100 shadow-sm sticky top-0 z-40 border-b transition-all duration-300 dark:bg-gray-900 dark:border-gray-800 dark:text-gray-100">
        <div class="max-w-6xl mx-auto px-4 flex justify-between items-center h-16">
            <h1 class="text-xl font-black text-red-600 tracking-wider flex items-center gap-1.5">
                <span>🩸</span> <span class="hidden md:inline">PeduliDarah</span>
            </h1>
            <div class="flex items-center gap-4 text-sm font-medium">
                <button id="theme-toggle"
                    class="p-2 rounded-xl bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 hover:scale-105 transition cursor-pointer select-none"
                    title="Ubah Tema">
                    <span id="theme-icon-light" class="hidden dark:inline">☀️</span>
                    <span id="theme-icon-dark" class="inline dark:hidden">🌙</span>
                </button>

                <span class="text-gray-700 dark:text-gray-300 font-semibold">
                    Halo, <strong class="text-red-600"><?= htmlspecialchars($_SESSION['username']); ?></strong>
                    <span
                        class="ml-1 px-2.5 py-0.5 text-xs bg-red-600 text-white rounded-md capitalize font-bold"><?= $role; ?></span>
                </span>
                <a href="logout.php"
                    class="bg-red-600 text-white px-4 py-1.5 rounded-xl font-black text-xs hover:bg-red-700 shadow-md shadow-red-500/20 transition">Logout</a>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto p-4 md:p-8 space-y-8">

        <section>
            <div class="mb-4">
                <h2 class="text-sm font-black text-red-600 tracking-wider uppercase">Informasi Ketersediaan Stok Darah
                    UDD PMI</h2>
                <p class="text-xs text-gray-400 dark:text-gray-500">Data real-time ketersediaan kantong darah</p>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <?php while ($stok = $result_stok->fetch_assoc()): ?>
                    <div
                        class="bg-white border-gray-100 text-gray-800 p-5 rounded-2xl shadow-sm border relative overflow-hidden transition duration-300 dark:bg-gray-900 dark:border-gray-800 dark:text-gray-100">
                        <div
                            class="absolute top-0 right-0 h-12 w-12 bg-red-600 rounded-bl-full flex items-start justify-end p-1.5">
                            <span class="text-white text-[9px] font-black tracking-tighter">PMI</span>
                        </div>
                        <span
                            class="text-gray-400 dark:text-gray-500 text-xs font-bold uppercase tracking-widest">Golongan</span>
                        <div class="text-4xl font-black text-red-600 mt-1"><?= htmlspecialchars($stok['golongan_darah']); ?>
                        </div>
                        <p class="text-gray-900 dark:text-gray-200 font-bold text-sm mt-2 flex items-center gap-1.5">
                            <span class="h-2 w-2 rounded-full bg-green-500"></span>
                            <?= htmlspecialchars($stok['jumlah_kantong']); ?> Kantong
                        </p>
                    </div>
                <?php endwhile; ?>
            </div>
        </section>

        <section
            class="bg-white border-gray-100 text-gray-800 rounded-2xl shadow-sm border overflow-hidden transition-all duration-300 dark:bg-gray-900 dark:border-gray-800 dark:text-gray-100">
            <div
                class="p-6 border-b border-gray-100 dark:border-gray-800 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-black text-gray-800 dark:text-gray-100 tracking-tight">Data Pendaftaran
                        Pengajuan Donor</h2>
                    <p class="text-xs text-gray-400 dark:text-gray-500">Kelola riwayat formulir pendonor</p>
                </div>

                <div class="flex flex-col sm:flex-row items-center gap-2 w-full sm:w-auto">
                    <form method="GET" action="" class="flex gap-2 w-full sm:w-auto">
                        <input type="text" name="search" value="<?= htmlspecialchars($search); ?>"
                            placeholder="Cari nama atau NIK..."
                            class="w-full sm:w-56 px-3 py-2 bg-gray-50 border border-gray-200 text-gray-900 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500 transition dark:bg-gray-800 dark:border-gray-700 dark:text-gray-100 dark:focus:ring-red-500/40">
                        <button type="submit"
                            class="bg-gray-900 hover:bg-gray-800 text-white px-4 py-2 rounded-xl text-xs font-bold transition dark:bg-gray-100 dark:text-gray-900 dark:hover:bg-gray-200">Cari</button>
                    </form>

                    <?php if ($role === 'user'): ?>
                        <a href="tambah.php"
                            class="w-full sm:w-auto text-center bg-red-600 text-white px-4 py-2 rounded-xl text-xs font-bold hover:bg-red-700 shadow-md shadow-red-500/10 transition whitespace-nowrap">
                            + Ajukan Donor
                        </a>
                    <?php endif; ?>

                    <?php if ($role === 'admin'): ?>
                        <a href="laporan.php"
                            class="w-full sm:w-auto text-center bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl text-xs font-bold shadow-md transition whitespace-nowrap">
                            📊 Lihat Laporan
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="bg-gray-50/80 text-gray-400 border-gray-100 text-xs font-black uppercase tracking-wider border-b dark:bg-gray-800/50 dark:text-gray-500 dark:border-gray-800">
                            <th class="p-4 pl-6 w-16 text-center">No</th>
                            <th class="p-4">NIK</th>
                            <th class="p-4">Nama Lengkap</th>
                            <th class="p-4">No. HP</th>
                            <th class="p-4 text-center">Golongan Darah</th>
                            <th class="p-4">Tanggal Rencana</th>
                            <th class="p-4">Status</th>
                            <th class="p-4 text-center pr-6">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-gray-100 dark:divide-gray-700">
                        <?php if ($result_pendaftaran->num_rows > 0):
                            $no = 1; ?>
                            <?php while ($row = $result_pendaftaran->fetch_assoc()): ?>
                                <tr class="hover:bg-gray-50/40 dark:hover:bg-gray-700/20 transition duration-150">
                                    <td class="p-4 pl-6 font-bold text-center text-gray-500 dark:text-gray-400"><?= $no; ?></td>
                                    <td class="p-4 font-mono text-xs font-bold text-gray-500 dark:text-gray-400">
                                        <?= htmlspecialchars($row['nik']); ?></td>
                                    <td class="p-4 font-bold text-gray-900 dark:text-gray-100">
                                        <?= htmlspecialchars($row['nama_lengkap']); ?></td>
                                    <td class="p-4 font-mono text-xs text-gray-600 dark:text-gray-400">
                                        <?= htmlspecialchars($row['nomor_hp']); ?></td>
                                    <td class="p-4 text-center">
                                        <span
                                            class="inline-block px-3 py-1 bg-red-600 text-white font-black rounded-xl text-xs shadow-sm">
                                            <?= htmlspecialchars($row['golongan_darah']); ?>
                                        </span>
                                    </td>
                                    <td class="p-4 text-xs font-semibold text-gray-600 dark:text-gray-400">
                                        <?= date('d M Y', strtotime($row['tanggal_donor'])); ?></td>
                                    <td class="p-4">
                                        <span
                                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold border
                                            <?= $row['status_konfirmasi'] === 'Disetujui' ? 'bg-green-50 text-green-700 border-green-200 dark:bg-green-950/30 dark:text-green-400 dark:border-green-900' : ($row['status_konfirmasi'] === 'Ditolak' ? 'bg-red-50 text-red-700 border-red-200 dark:bg-red-950/30 dark:text-red-400 dark:border-red-900' : 'bg-yellow-50 text-yellow-700 border-yellow-200 dark:bg-yellow-950/30 dark:text-yellow-400 dark:border-yellow-900'); ?>">
                                            <?= $row['status_konfirmasi']; ?>
                                        </span>
                                    </td>
                                    <td class="p-4 text-center pr-6">
                                        <div class="flex justify-center items-center gap-3 text-xs font-bold">
                                            <?php if ($role === 'admin' || $row['status_konfirmasi'] === 'Pending'): ?>
                                                <a href="edit.php?id=<?= $row['id']; ?>"
                                                    class="text-blue-500 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 transition">📝
                                                    Edit</a>
                                                <a href="hapus.php?id=<?= $row['id']; ?>"
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus pendaftaran ini?')"
                                                    class="text-red-500 hover:text-red-700 dark:text-red-400 dark:hover:text-red-300 transition">🗑️
                                                    Hapus</a>
                                            <?php else: ?>
                                                <span
                                                    class="text-gray-400 dark:text-gray-600 flex items-center gap-1 font-medium select-none cursor-not-allowed">
                                                    🔒 Terkunci
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php $no++; ?>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8"
                                    class="p-8 text-center text-gray-400 font-medium text-xs dark:text-gray-500">
                                    Tidak ada rekaman data pendaftaran donor darah ditemukan untuk nama/NIK
                                    "<strong><?= htmlspecialchars($search); ?></strong>".
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <script>
        const themeToggleBtn = document.getElementById('theme-toggle');

        themeToggleBtn.addEventListener('click', function () {
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('theme', 'light');
            } else {
                document.documentElement.classList.add('dark');
                localStorage.setItem('theme', 'dark');
            }
        });
    </script>
</body>

</html>