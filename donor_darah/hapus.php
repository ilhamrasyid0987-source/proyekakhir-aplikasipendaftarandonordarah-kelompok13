<?php
include 'config/koneksi.php';
include 'config/auth.php';
cek_login();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];
$error = "";
$delete_success = false; // Pemicu pop-up alert estetik di bawah

// Ambil informasi pendaftaran terlebih dahulu untuk pengecekan kepemilikan data 
$stmt = $conn->prepare("SELECT * FROM pendaftaran WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Proteksi jika data tidak ditemukan (Dialihkan secara aman tanpa mencetak error teks mentah)
if (!$data) {
    header("Location: index.php");
    exit;
}

// Jika role-nya USER dan status konfirmasinya BUKAN 'Pending', dilarang keras menghapus!
if ($role === 'user' && $data['status_konfirmasi'] !== 'Pending') {
    header("Location: index.php");
    exit;
}

// Proteksi Otoritas: User tidak boleh menghapus pendaftaran milik user lain! 
if ($role === 'user' && $data['user_id'] !== $user_id) {
    header("Location: index.php");
    exit;
}

// Eksekusi Operasi Hapus Menggunakan Prepared Statements (Modul 6)
$stmt_delete = $conn->prepare("DELETE FROM pendaftaran WHERE id = ?");
$stmt_delete->bind_param("i", $id);

if ($stmt_delete->execute()) {
    $stmt_delete->close();
    $delete_success = true; // Set sukses menjadi true agar modal HTML di bawah menyala
} else {
    $error = "Gagal menghapus data dari database.";
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proses Hapus - Peduli Darah</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body
    class="<?= (isset($_SESSION['theme']) && $_SESSION['theme'] === 'dark') ? 'bg-gray-900 text-white' : 'bg-gray-50 text-gray-800'; ?> min-h-screen flex items-center justify-center transition-colors duration-300">

    <?php if ($delete_success): ?>
        <div id="delete-modal"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm transition-all duration-300">
            <div
                class="bg-white rounded-2xl p-6 max-w-sm w-full text-center shadow-2xl scale-100 transition-transform duration-300 transform text-gray-800">
                <div
                    class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-red-50 text-red-600 mb-4 animate-bounce">
                    <svg class="h-10 w-10 stroke-current stroke-2 fill-none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-1">Data Terhapus!</h3>
                <p class="text-xs text-gray-500 mb-6">Formulir pendaftaran donor darah berhasil dieliminasi dari sistem PMI.
                </p>

                <div class="flex items-center justify-center gap-2 text-xs font-semibold text-red-600">
                    <svg class="animate-spin h-4 w-4 text-red-600" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                        </path>
                    </svg>
                    <span>Memperbarui data tabel...</span>
                </div>
            </div>
        </div>

        <script>
            setTimeout(function () {
                window.location.href = 'index.php';
            }, 1500); // Memberi jeda 1,5 detik agar modal pop-up estetik terbaca
        </script>
    <?php endif; ?>
    <?php if ($error): ?>
        <div
            class="<?= (isset($_SESSION['theme']) && $_SESSION['theme'] === 'dark') ? 'bg-gray-800 border-gray-700' : 'bg-white border-gray-100'; ?> p-6 rounded-2xl shadow-xl border max-w-sm w-full text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 text-red-600 mb-4">
                <span>⚠️</span>
            </div>
            <h3 class="text-md font-bold mb-1">Gagal Menghapus</h3>
            <p class="text-xs text-gray-400 mb-4"><?= $error; ?></p>
            <a href="index.php"
                class="inline-block bg-gray-900 text-white font-bold text-xs px-4 py-2 rounded-xl">Kembali</a>
        </div>
    <?php endif; ?>

</body>

</html>