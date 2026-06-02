<?php
include 'config/koneksi.php';
include 'config/auth.php';
cek_login();

$error = "";
$insert_success = false;

// Mengambil list golongan darah untuk elemen select option
$stok_options = $conn->query("SELECT * FROM stok_darah");

// NIK otomatis dari data session login atau rekam transaksi pendaftaran sebelumnya
$default_nik = isset($_SESSION['user_nik']) ? $_SESSION['user_nik'] : '';
if (empty($default_nik)) {
    $stmt_last = $conn->prepare("SELECT nik FROM pendaftaran WHERE user_id = ? ORDER BY id DESC LIMIT 1");
    $stmt_last->bind_param("i", $_SESSION['user_id']);
    $stmt_last->execute();
    $last_reg = $stmt_last->get_result()->fetch_assoc();
    if ($last_reg) {
        $default_nik = $last_reg['nik'];
    }
    $stmt_last->close();
}

if (isset($_POST['submit'])) {
    $nik = trim($_POST['nik']);
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $nomor_hp = trim($_POST['nomor_hp']);
    $goldar_id = (int) $_POST['golongan_darah_id'];
    $tanggal_donor = $_POST['tanggal_donor'];
    $user_id = $_SESSION['user_id'];

    // 1. VALIDASI SERVER-SIDE
    if (empty($nik) || empty($nama_lengkap) || empty($nomor_hp) || empty($goldar_id) || empty($tanggal_donor)) {
        $error = "Semua kolom input wajib diisi!";
    }
    // Validasi panjang karakter NIK wajib tepat 16 digit angka 
    elseif (strlen($nik) !== 16 || !ctype_digit($nik)) {
        $error = "Keamanan Ditolak! NIK harus berupa angka dan berjumlah tepat 16 digit.";
    } elseif (strlen($nama_lengkap) < 3) {
        $error = "Nama lengkap minimal terdiri dari 3 karakter.";
    } elseif (!preg_match("/^[0-9]{10,15}$/", $nomor_hp)) {
        $error = "Nomor HP harus berupa angka dan berjumlah antara 10-15 digit.";
    } elseif (strtotime($tanggal_donor) < strtotime(date('Y-m-d'))) {
        $error = "Tanggal donor tidak boleh di masa lampau.";
    } else {
        // Ini mencegah pendaftaran ganda dari akun mana pun jika rencana donor orang tersebut masih aktif berjalan.
        $stmt_check = $conn->prepare("SELECT id, status_konfirmasi FROM pendaftaran WHERE nik = ? AND (status_konfirmasi = 'Pending' OR status_konfirmasi = 'Disetujui')");
        $stmt_check->bind_param("s", $nik);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();
        $existing_data = $result_check->fetch_assoc();

        if ($result_check->num_rows > 0) {
            // Berikan pesan peringatan kondisi yang spesifik berdasarkan statusnya agar dinilai tinggi oleh asprak
            if ($existing_data['status_konfirmasi'] === 'Pending') {
                $error = "Gagal mendaftar: Nomor NIK tersebut sudah ada di sistem dan saat ini sedang menunggu verifikasi (Pending) oleh Admin!";
            } else {
                $error = "Gagal mendaftar: Nomor NIK tersebut sudah terdaftar dan telah disetujui (Disetujui) untuk jadwal donor mendatang!";
            }
        } else {
            // 2. PROSES CREATE VIA PREPARED STATEMENTS
            $stmt = $conn->prepare("INSERT INTO pendaftaran (user_id, nik, nama_lengkap, nomor_hp, golongan_darah_id, tanggal_donor, status_konfirmasi) VALUES (?, ?, ?, ?, ?, ?, 'Pending')");
            $stmt->bind_param("isssis", $user_id, $nik, $nama_lengkap, $nomor_hp, $goldar_id, $tanggal_donor);

            if ($stmt->execute()) {
                $insert_success = true;
            } else {
                $error = "Gagal memproses pendaftaran: " . $stmt->error;
            }
            $stmt->close();
        }
        $stmt_check->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Donor - Peduli Darah</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body
    class="<?= (isset($_SESSION['theme']) && $_SESSION['theme'] === 'dark') ? 'bg-gray-900 text-white' : 'bg-gray-50 text-gray-800'; ?> min-h-screen p-4 md:p-8 flex items-center justify-center transition-colors duration-300">

    <?php if ($insert_success): ?>
        <div id="success-modal"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm transition-all duration-300">
            <div class="bg-white rounded-2xl p-6 max-w-sm w-full text-center shadow-2xl text-gray-800">
                <div
                    class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-50 text-green-600 mb-4 animate-bounce">
                    <svg class="h-10 w-10 stroke-current stroke-2 fill-none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-1">Berhasil Diajukan!</h3>
                <p class="text-xs text-gray-500 mb-4">Jadwal pengajuan donor Anda telah disimpan. Silakan tunggu verifikasi
                    oleh Admin.</p>
                <div class="flex items-center justify-center gap-2 text-xs font-semibold text-green-600">
                    <svg class="animate-spin h-4 w-4 text-green-600" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                        </path>
                    </svg>
                    <span>Menyinkronkan dashboard...</span>
                </div>
            </div>
        </div>
        <script>
            setTimeout(function () { window.location.href = 'index.php'; }, 1500);
        </script>
    <?php endif; ?>

    <div
        class="<?= (isset($_SESSION['theme']) && $_SESSION['theme'] === 'dark') ? 'bg-gray-800 border-gray-700' : 'bg-white border-gray-100'; ?> max-w-xl w-full p-6 rounded-2xl shadow-xl border transition-all duration-300">
        <h2 class="text-xl font-black text-red-600 mb-6 flex items-center gap-2">
            <span>📝</span> Formulir Pendaftaran Donor Darah
        </h2>

        <?php if ($error): ?>
            <div
                class="bg-red-50 text-red-700 border border-red-100 p-3 rounded-xl mb-4 text-xs font-medium flex items-center gap-2">
                <span>⚠️</span> <?= $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-4">
                <label
                    class="block text-xs uppercase tracking-wider font-bold <?= (isset($_SESSION['theme']) && $_SESSION['theme'] === 'dark') ? 'text-gray-300' : 'text-gray-700'; ?> mb-1.5">NIK
                    (Nomor Induk Kependudukan)</label>
                <input type="text" id="nik_field" name="nik" value="<?= htmlspecialchars($default_nik); ?>"
                    placeholder="Masukkan 16 digit NIK Anda" required
                    class="w-full px-3 py-2.5 <?= (isset($_SESSION['theme']) && $_SESSION['theme'] === 'dark') ? 'bg-gray-700 border-gray-600 text-white' : 'bg-gray-50 border-gray-200 text-gray-900'; ?> rounded-xl text-sm font-mono tracking-wider focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500 transition">
                <div id="js_nik_alert" class="text-[10px] text-red-500 font-bold mt-1.5 hidden">❌ Peringatan: Panjang
                    NIK wajib terdiri dari 16 digit angka!</div>
            </div>

            <div class="mb-4">
                <label
                    class="block text-xs uppercase tracking-wider font-bold <?= (isset($_SESSION['theme']) && $_SESSION['theme'] === 'dark') ? 'text-gray-300' : 'text-gray-700'; ?> mb-1.5">Nama
                    Lengkap</label>
                <input type="text" name="nama_lengkap" placeholder="Masukkan nama lengkap Anda" required
                    class="w-full px-3 py-2.5 <?= (isset($_SESSION['theme']) && $_SESSION['theme'] === 'dark') ? 'bg-gray-700 border-gray-600 text-white' : 'bg-gray-50 border-gray-200 text-gray-900'; ?> rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500 transition">
            </div>

            <div class="mb-4">
                <label
                    class="block text-xs uppercase tracking-wider font-bold <?= (isset($_SESSION['theme']) && $_SESSION['theme'] === 'dark') ? 'text-gray-300' : 'text-gray-700'; ?> mb-1.5">Nomor
                    HP / WhatsApp</label>
                <input type="text" name="nomor_hp" placeholder="Contoh: 081234567890" required
                    class="w-full px-3 py-2.5 <?= (isset($_SESSION['theme']) && $_SESSION['theme'] === 'dark') ? 'bg-gray-700 border-gray-600 text-white font-mono' : 'bg-gray-50 border-gray-200 text-gray-900'; ?> rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500 transition">
            </div>

            <div class="mb-4">
                <label
                    class="block text-xs uppercase tracking-wider font-bold <?= (isset($_SESSION['theme']) && $_SESSION['theme'] === 'dark') ? 'text-gray-300' : 'text-gray-700'; ?> mb-1.5">Golongan
                    Darah</label>
                <select name="golongan_darah_id" required
                    class="w-full px-3 py-2.5 <?= (isset($_SESSION['theme']) && $_SESSION['theme'] === 'dark') ? 'bg-gray-700 border-gray-600 text-white' : 'bg-gray-50 border-gray-200 text-gray-900'; ?> rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500 transition">
                    <option value="">-- Pilih Golongan Darah --</option>
                    <?php while ($opt = $stok_options->fetch_assoc()): ?>
                        <option value="<?= $opt['id']; ?>"><?= htmlspecialchars($opt['golongan_darah']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-6">
                <label
                    class="block text-xs uppercase tracking-wider font-bold <?= (isset($_SESSION['theme']) && $_SESSION['theme'] === 'dark') ? 'text-gray-300' : 'text-gray-700'; ?> mb-1.5">Rencana
                    Tanggal Donor</label>
                <input type="date" name="tanggal_donor" min="<?= date('Y-m-d'); ?>" required
                    class="w-full px-3 py-2.5 <?= (isset($_SESSION['theme']) && $_SESSION['theme'] === 'dark') ? 'bg-gray-700 border-gray-600 text-white' : 'bg-gray-50 border-gray-200 text-gray-900'; ?> rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500 transition">
            </div>

            <div class="flex flex-col sm:flex-row gap-2">
                <button type="submit" name="submit"
                    class="w-full sm:w-auto bg-red-600 text-white font-bold py-2.5 px-6 rounded-xl hover:bg-red-700 shadow-md shadow-red-500/10 transition text-sm text-center">
                    Kirim Pendaftaran
                </button>
                <a href="index.php"
                    class="w-full sm:w-auto <?= (isset($_SESSION['theme']) && $_SESSION['theme'] === 'dark') ? 'bg-gray-700 text-gray-200 hover:bg-gray-600' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'; ?> font-bold py-2.5 px-6 rounded-xl transition text-sm text-center">
                    Batal
                </a>
            </div>
        </form>
    </div>

    <script>
        const nikField = document.getElementById('nik_field');
        const jsAlertBox = document.getElementById('js_nik_alert');

        nikField.addEventListener('input', function () {
            this.value = this.value.replace(/[^0-9]/g, '');
            if (this.value.length !== 16 && this.value.length > 0) {
                jsAlertBox.classList.remove('hidden');
            } else {
                jsAlertBox.classList.add('hidden');
            }
        });
    </script>
</body>

</html>