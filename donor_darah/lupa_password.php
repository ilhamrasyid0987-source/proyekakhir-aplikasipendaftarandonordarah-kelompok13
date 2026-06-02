<?php
include 'config/koneksi.php';
include 'config/auth.php';

$error = "";
$verify_success = false;
$user_id_found = 0;

if (isset($_POST['proses_cek'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);

    if (empty($username) || empty($email)) {
        $error = "Semua kolom input verifikasi wajib diisi!";
    } else {
        // Mencocokkan kombinasi username dan email secara ketat demi keamanan
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? AND email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user) {
            $user_id_found = $user['id'];
            $verify_success = true; // Trigger modal sukses pencocokan data
        } else {
            $error = "Data verifikasi salah atau tidak terdaftar di sistem!";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemulihan Akun - Peduli Darah</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gradient-to-br from-gray-50 to-gray-100 flex items-center justify-center min-h-screen px-4">

    <?php if ($verify_success): ?>
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm">
            <div class="bg-white rounded-2xl p-6 max-w-sm w-full text-center shadow-2xl">
                <div
                    class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-blue-50 text-blue-600 mb-4 animate-pulse">
                    <span>🔑</span>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-1">Identitas Cocok!</h3>
                <p class="text-xs text-gray-500 mb-4">Akun berhasil divalidasi. Mengalihkan Anda ke halaman pembuatan
                    password baru...</p>
                <div class="flex items-center justify-center gap-2 text-sm font-semibold text-blue-600">
                    <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                        </path>
                    </svg>
                </div>
            </div>
        </div>
        <script>
            setTimeout(function () {
                window.location.href = 'ganti_password.php?uid=<?= $user_id_found; ?>';
            }, 2000); 
        </script>
    <?php endif; ?>

    <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-md border border-gray-100">
        <div class="mb-6 text-center">
            <h2 class="text-2xl font-black text-gray-800 tracking-wide">LUPA PASSWORD</h2>
            <p class="text-xs text-gray-400 mt-1">Masukkan data akun untuk memverifikasi kepemilikan</p>
        </div>

        <?php if ($error): ?>
            <div
                class="bg-red-50 text-red-700 border border-red-100 p-3 rounded-xl mb-4 text-xs font-medium flex items-center gap-2">
                <span>⚠️</span> <?= $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-4">
                <label
                    class="block text-gray-700 font-semibold mb-1.5 text-xs uppercase tracking-wider">Username</label>
                <div class="relative flex items-center">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400">
                        <svg class="h-5 w-5 fill-none stroke-current stroke-2" viewBox="0 0 24 24">
                            <path d="M16 7a4 4 0 11-8 0  4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                    <input type="text" name="username" required placeholder="Masukkan username Anda"
                        class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500 transition text-sm">
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-1.5 text-xs uppercase tracking-wider">Email
                    Pendaftaran</label>
                <div class="relative flex items-center">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400">
                        <svg class="h-5 w-5 fill-none stroke-current stroke-2" viewBox="0 0 24 24">
                            <path
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                    <input type="email" name="email" required placeholder="contoh@email.com"
                        class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500 transition text-sm">
                </div>
            </div>

                <div class="flex gap-2">
                    <button type="submit" name="proses_cek"
                        class="w-full bg-red-500 text-white font-bold py-3 rounded-xl hover:bg-red-700 shadow-lg hover:shadow-red-500/10 transition text-sm tracking-wide transform active:scale-[0.98]">
                        Verifikasi Data
                    </button>
                    <a href="login.php"
                        class="w-1/3 bg-gray-200 text-gray-700 font-bold py-3 rounded-xl hover:bg-gray-300 transition text-sm text-center">
                        Batal
                    </a>
                </div>
        </form>
    </div>
</body>

</html>