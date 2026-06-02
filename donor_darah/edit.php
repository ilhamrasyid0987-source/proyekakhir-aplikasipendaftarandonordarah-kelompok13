<?php
include 'config/koneksi.php';
include 'config/auth.php';
cek_login();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];
$error = "";
$update_success = false;

// Ambil data lama pendaftaran termasuk nomor NIK
$stmt = $conn->prepare("SELECT * FROM pendaftaran WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$data) {
    header("Location: index.php");
    exit;
}

if ($role === 'user' && $data['user_id'] !== $user_id) {
    header("Location: index.php");
    exit;
}

$stok_options = $conn->query("SELECT * FROM stok_darah");

if (isset($_POST['update'])) {
    if ($role === 'admin') {
        // Admin bisa mengedit status konfirmasi SEKALIGUS merubah komponen biodata user (Kecuali NIK)
        $status_baru = $_POST['status_konfirmasi'];
        $status_lama = $data['status_konfirmasi'];
        $nama_lengkap = trim($_POST['nama_lengkap']);
        $nomor_hp = trim($_POST['nomor_hp']);
        $goldar_id_baru = (int) $_POST['golongan_darah_id'];
        $goldar_id_lama = (int) $data['golongan_darah_id'];
        $tanggal_donor = $_POST['tanggal_donor'];

        if (empty($nama_lengkap) || empty($nomor_hp) || empty($goldar_id_baru) || empty($tanggal_donor)) {
            $error = "Semua data wajib diisi!";
        } else {
            $conn->begin_transaction();
            try {
                // Eksekusi update status pendaftaran dan biodata user oleh admin
                $stmt_update = $conn->prepare("UPDATE pendaftaran SET status_konfirmasi = ?, nama_lengkap = ?, nomor_hp = ?, golongan_darah_id = ?, tanggal_donor = ? WHERE id = ?");
                $stmt_update->bind_param("sssisi", $status_baru, $nama_lengkap, $nomor_hp, $goldar_id_baru, $tanggal_donor, $id);
                $stmt_update->execute();
                $stmt_update->close();

                // SINKRONISASI LOGIKA STOK DARAH PMI (Skenario Transparansi Status & Perpindahan Golongan Darah)
                if ($status_lama === 'Disetujui' && $status_baru !== 'Disetujui') {
                    // Jika status berubah dari Disetujui ke Pending/Ditolak -> Kurangi stok lama
                    $stmt_stok = $conn->prepare("UPDATE stok_darah SET jumlah_kantong = GREATEST(jumlah_kantong - 1, 0) WHERE id = ?");
                    $stmt_stok->bind_param("i", $goldar_id_lama);
                    $stmt_stok->execute();
                    $stmt_stok->close();
                } elseif ($status_lama !== 'Disetujui' && $status_baru === 'Disetujui') {
                    // Jika status berubah dari Pending/Ditolak ke Disetujui -> Tambah stok baru
                    $stmt_stok = $conn->prepare("UPDATE stok_darah SET jumlah_kantong = jumlah_kantong + 1 WHERE id = ?");
                    $stmt_stok->bind_param("i", $goldar_id_baru);
                    $stmt_stok->execute();
                    $stmt_stok->close();
                } elseif ($status_lama === 'Disetujui' && $status_baru === 'Disetujui' && $goldar_id_lama !== $goldar_id_baru) {
                    // Jika status tetap Disetujui tapi Golongan Darah diubah oleh admin
                    // 1. Kurangi stok golongan darah lama
                    $stmt_stok_min = $conn->prepare("UPDATE stok_darah SET jumlah_kantong = GREATEST(jumlah_kantong - 1, 0) WHERE id = ?");
                    $stmt_stok_min->bind_param("i", $goldar_id_lama);
                    $stmt_stok_min->execute();
                    $stmt_stok_min->close();

                    // 2. Tambah stok golongan darah baru
                    $stmt_stok_plus = $conn->prepare("UPDATE stok_darah SET jumlah_kantong = jumlah_kantong + 1 WHERE id = ?");
                    $stmt_stok_plus->bind_param("i", $goldar_id_baru);
                    $stmt_stok_plus->execute();
                    $stmt_stok_plus->close();
                }

                $conn->commit();
                $update_success = true;
            } catch (Exception $e) {
                $conn->rollback();
                $error = "Gagal memperbarui data dan stok darah: " . $e->getMessage();
            }
        }
    } else {
        // Hak akses user biasa (hanya bisa mengedit biodata miliknya sendiri jika belum divalidasi admin)
        $nama_lengkap = trim($_POST['nama_lengkap']);
        $nomor_hp = trim($_POST['nomor_hp']);
        $goldar_id = (int) $_POST['golongan_darah_id'];
        $tanggal_donor = $_POST['tanggal_donor'];

        if (empty($nama_lengkap) || empty($nomor_hp) || empty($goldar_id) || empty($tanggal_donor)) {
            $error = "Semua data wajib diisi!";
        } else {
            $stmt_update = $conn->prepare("UPDATE pendaftaran SET nama_lengkap = ?, nomor_hp = ?, golongan_darah_id = ?, tanggal_donor = ? WHERE id = ?");
            $stmt_update->bind_param("ssisi", $nama_lengkap, $nomor_hp, $goldar_id, $tanggal_donor, $id);

            if ($stmt_update->execute()) {
                $stmt_update->close();
                $update_success = true;
            } else {
                $error = "Terjadi kegagalan saat memperbarui data.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pendaftaran - Peduli Darah</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body
    class="<?= (isset($_SESSION['theme']) && $_SESSION['theme'] === 'dark') ? 'bg-gray-900 text-white' : 'bg-gray-50 text-gray-800'; ?> min-h-screen p-4 md:p-8 flex items-center justify-center transition-colors duration-300">

    <?php if ($update_success): ?>
        <div id="success-modal"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm transition-all duration-300">
            <div class="bg-white rounded-2xl p-6 max-w-sm w-full text-center shadow-2xl text-gray-800">
                <div
                    class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-blue-50 text-blue-600 mb-4 animate-pulse">
                    <svg class="h-10 w-10 stroke-current stroke-2 fill-none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-1">Berhasil Diperbarui!</h3>
                <p class="text-xs text-gray-500 mb-4">Perubahan data formulir pengajuan donor telah sukses direkam ke
                    sistem.</p>
                <div class="flex items-center justify-center gap-2 text-xs font-semibold text-blue-600">
                    <svg class="animate-spin h-4 w-4 text-blue-600" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                        </path>
                    </svg>
                    <span>Menyinkronkan data...</span>
                </div>
            </div>
        </div>
        <script>
            setTimeout(function () { window.location.href = 'index.php'; }, 1500);
        </script>
    <?php endif; ?>

    <div
        class="<?= (isset($_SESSION['theme']) && $_SESSION['theme'] === 'dark') ? 'bg-gray-800 border-gray-700' : 'bg-white border-gray-100'; ?> max-w-xl w-full p-6 rounded-2xl shadow-xl border transition-all duration-300">
        <h2
            class="text-xl font-black <?= (isset($_SESSION['theme']) && $_SESSION['theme'] === 'dark') ? 'text-white' : 'text-gray-800'; ?> mb-6">
            Ubah Data Pendaftaran (Akses: <span class="text-red-600"><?= ucfirst($role); ?></span>)</h2>

        <?php if ($error): ?>
            <div
                class="bg-red-50 text-red-700 border border-red-100 p-3 rounded-xl mb-4 text-xs font-medium flex items-center gap-2">
                <span>⚠️</span> <?= $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-4">
                <label
                    class="block text-xs uppercase tracking-wider font-bold <?= (isset($_SESSION['theme']) && $_SESSION['theme'] === 'dark') ? 'text-gray-400' : 'text-gray-500'; ?> mb-1.5">NIK
                    (Kunci Hak Akses Wewenang)</label>
                <input type="text" value="<?= htmlspecialchars($data['nik']); ?>" readonly disabled
                    class="w-full px-3 py-2.5 bg-gray-100 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 text-gray-400 dark:text-gray-400 font-mono rounded-xl text-sm cursor-not-allowed">
            </div>

            <?php if ($role === 'admin'): ?>
                <div class="mb-4">
                    <label
                        class="block text-xs uppercase tracking-wider font-bold <?= (isset($_SESSION['theme']) && $_SESSION['theme'] === 'dark') ? 'text-gray-300' : 'text-gray-700'; ?> mb-2">Tindakan
                        Konfirmasi Admin</label>
                    <select name="status_konfirmasi"
                        class="w-full px-3 py-2.5 <?= (isset($_SESSION['theme']) && $_SESSION['theme'] === 'dark') ? 'bg-gray-700 border-gray-600 text-white' : 'bg-gray-50 border-gray-200 text-gray-900'; ?> rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500 transition">
                        <option value="Pending" <?= $data['status_konfirmasi'] === 'Pending' ? 'selected' : ''; ?>>Pending
                        </option>
                        <option value="Disetujui" <?= $data['status_konfirmasi'] === 'Disetujui' ? 'selected' : ''; ?>>
                            Disetujui</option>
                        <option value="Ditolak" <?= $data['status_konfirmasi'] === 'Ditolak' ? 'selected' : ''; ?>>Ditolak
                        </option>
                    </select>
                </div>
            <?php endif; ?>

            <div class="mb-4">
                <label
                    class="block text-xs uppercase tracking-wider font-bold <?= (isset($_SESSION['theme']) && $_SESSION['theme'] === 'dark') ? 'text-gray-300' : 'text-gray-700'; ?> mb-1.5">Nama
                    Lengkap</label>
                <input type="text" name="nama_lengkap" value="<?= htmlspecialchars($data['nama_lengkap']); ?>" required
                    class="w-full px-3 py-2.5 <?= (isset($_SESSION['theme']) && $_SESSION['theme'] === 'dark') ? 'bg-gray-700 border-gray-600 text-white' : 'bg-gray-50 border-gray-200 text-gray-900'; ?> rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500 transition">
            </div>

            <div class="mb-4">
                <label
                    class="block text-xs uppercase tracking-wider font-bold <?= (isset($_SESSION['theme']) && $_SESSION['theme'] === 'dark') ? 'text-gray-300' : 'text-gray-700'; ?> mb-1.5">Nomor
                    Handphone</label>
                <input type="text" name="nomor_hp" value="<?= htmlspecialchars($data['nomor_hp']); ?>" required
                    class="w-full px-3 py-2.5 <?= (isset($_SESSION['theme']) && $_SESSION['theme'] === 'dark') ? 'bg-gray-700 border-gray-600 text-white font-mono' : 'bg-gray-50 border-gray-200 text-gray-900'; ?> rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500 transition">
            </div>

            <div class="mb-4">
                <label
                    class="block text-xs uppercase tracking-wider font-bold <?= (isset($_SESSION['theme']) && $_SESSION['theme'] === 'dark') ? 'text-gray-300' : 'text-gray-700'; ?> mb-1.5">Golongan
                    Darah</label>
                <select name="golongan_darah_id" required
                    class="w-full px-3 py-2.5 <?= (isset($_SESSION['theme']) && $_SESSION['theme'] === 'dark') ? 'bg-gray-700 border-gray-600 text-white' : 'bg-gray-50 border-gray-200 text-gray-900'; ?> rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500 transition">
                    <?php while ($opt = $stok_options->fetch_assoc()): ?>
                        <option value="<?= $opt['id']; ?>" <?= $data['golongan_darah_id'] == $opt['id'] ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($opt['golongan_darah']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-6">
                <label
                    class="block text-xs uppercase tracking-wider font-bold <?= (isset($_SESSION['theme']) && $_SESSION['theme'] === 'dark') ? 'text-gray-300' : 'text-gray-700'; ?> mb-1.5">Rencana
                    Tanggal Donor</label>
                <input type="date" name="tanggal_donor" value="<?= $data['tanggal_donor']; ?>"
                    min="<?= date('Y-m-d'); ?>" required
                    class="w-full px-3 py-2.5 <?= (isset($_SESSION['theme']) && $_SESSION['theme'] === 'dark') ? 'bg-gray-700 border-gray-600 text-white' : 'bg-gray-50 border-gray-200 text-gray-900'; ?> rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500 transition">
            </div>

            <div class="flex flex-col sm:flex-row gap-2">
                <button type="submit" name="update"
                    class="w-full sm:w-auto bg-red-600 text-white font-bold py-2.5 px-6 rounded-xl hover:bg-red-700 shadow-md shadow-red-500/10 transition text-sm text-center">
                    Simpan Perubahan
                </button>
                <a href="index.php"
                    class="w-full sm:w-auto <?= (isset($_SESSION['theme']) && $_SESSION['theme'] === 'dark') ? 'bg-gray-700 text-gray-200 hover:bg-gray-600' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'; ?> font-bold py-2.5 px-6 rounded-xl transition text-sm text-center">
                    Batal
                </a>
            </div>
        </form>
    </div>
</body>

</html>