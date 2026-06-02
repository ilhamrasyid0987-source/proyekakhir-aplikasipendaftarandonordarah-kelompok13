<?php
include 'config/koneksi.php';
include 'config/auth.php';

// Proteksi agar halaman tidak bisa ditembak langsung tanpa parameter verifikasi UID
$uid = isset($_GET['uid']) ? (int) $_GET['uid'] : 0;
if ($uid === 0) {
    header("Location: login.php");
    exit;
}

$error = "";
$reset_done = false;

if (isset($_POST['proses_reset'])) {
    $password_baru = trim($_POST['password_baru']);

    // Validasi Kompleksitas Kekuatan Kata Sandi Sisi Server (PHP)
    if (empty($password_baru)) {
        $error = "Password baru tidak boleh kosong!";
    } elseif (strlen($password_baru) < 8 || !preg_match("/[A-Z]/", $password_baru) || !preg_match("/[0-9]/", $password_baru) || !preg_match("/[^A-Za-z0-9]/", $password_baru)) {
        $error = "Keamanan Ditolak! Password tidak memenuhi kualifikasi kekuatan regulasi.";
    } else {
        // Enkripsi hash baru yang segar
        $new_hashed = password_hash($password_baru, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $new_hashed, $uid);

        if ($stmt->execute()) {
            $reset_done = true;
        } else {
            $error = "Gagal memperbarui kata sandi baru.";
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
    <title>Reset Password - Peduli Darah</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gradient-to-br from-gray-50 to-gray-100 flex items-center justify-center min-h-screen px-4">

    <?php if ($reset_done): ?>
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm">
            <div class="bg-white rounded-2xl p-6 max-w-sm w-full text-center shadow-2xl">
                <div
                    class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-50 text-green-600 mb-4 animate-bounce">
                    <span>✓</span>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-1">Password Diperbarui!</h3>
                <p class="text-xs text-gray-500 mb-4">Kata sandi baru berhasil dikunci ke database. Silakan masuk kembali
                    menggunakan password baru.</p>
                <a href="login.php"
                    class="block w-full text-center bg-red-600 text-white font-semibold py-2 rounded-xl text-sm">Masuk
                    Sekarang</a>
            </div>
        </div>
    <?php endif; ?>

    <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-md border border-gray-100">
        <div class="mb-4">
            <h2 class="text-2xl font-black text-gray-800">RESET PASSWORD</h2>
            <p class="text-xs text-gray-400 mt-1">Buat kombinasi kata sandi baru yang kuat</p>
        </div>

        <?php if ($error): ?>
            <div class="bg-red-50 text-red-700 p-3 rounded-xl mb-4 text-xs font-medium">
                ⚠️ <?= $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-1.5 text-xs uppercase tracking-wider">Password
                    Baru</label>
                <input type="password" id="password" name="password_baru" required placeholder="••••••••"
                    class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500/20 text-sm">

                <div class="grid grid-cols-4 gap-1.5 mt-3">
                    <div id="segment0" class="h-1 rounded bg-gray-200 transition-all duration-300"></div>
                    <div id="segment1" class="h-1 rounded bg-gray-200 transition-all duration-300"></div>
                    <div id="segment2" class="h-1 rounded bg-gray-200 transition-all duration-300"></div>
                    <div id="segment3" class="h-1 rounded bg-gray-200 transition-all duration-300"></div>
                </div>
                <div id="strength-text" class="text-[11px] font-bold text-gray-400 mt-1">Masukkan password</div>

                <ul class="mt-3 space-y-1 text-xs text-gray-500 pl-1">
                    <li id="req-length" class="flex items-center gap-1.5">❌ Minimal 8 karakter</li>
                    <li id="req-upper" class="flex items-center gap-1.5">❌ Minimal 1 huruf kapital</li>
                    <li id="req-number" class="flex items-center gap-1.5">❌ Minimal 1 angka</li>
                    <li id="req-special" class="flex items-center gap-1.5">❌ Minimal 1 karakter spesial</li>
                </ul>
            </div>

            <button type="submit" name="proses_reset"
                class="w-full bg-red-600 text-white font-bold py-3 rounded-xl hover:bg-red-700 transition text-sm">
                Simpan Password Baru
            </button>
        </form>
    </div>

    <script>
        const passwordInput = document.getElementById('password');
        const strengthText = document.getElementById('strength-text');

        passwordInput.addEventListener('input', function () {
            const pwd = this.value;
            const checks = [
                { id: 'req-length', label: 'Minimal 8 karakter', test: p => p.length >= 8 },
                { id: 'req-upper', label: 'Minimal 1 huruf kapital', test: p => /[A-Z]/.test(p) },
                { id: 'req-number', label: 'Minimal 1 angka', test: p => /[0-9]/.test(p) },
                { id: 'req-special', label: 'Minimal 1 karakter spesial', test: p => /[^A-Za-z0-9]/.test(p) }
            ];

            let strength = 0;
            checks.forEach(check => {
                const element = document.getElementById(check.id);
                if (check.test(pwd)) {
                    element.innerHTML = `✓ <span class="text-green-600 font-medium">${check.label}</span>`;
                    strength++;
                } else {
                    element.innerHTML = `❌ <span class="text-gray-400">${check.label}</span>`;
                }
            });

            let color = '#e5e7eb'; let msg = 'Masukkan password';
            if (pwd.length > 0) {
                if (strength <= 1) { color = '#ef4444'; msg = 'Weak Password'; }
                else if (strength <= 3) { color = '#f97316'; msg = 'Good Password'; }
                else { color = '#06b6d4'; msg = 'Strong Password Ready'; }
            }

            strengthText.textContent = msg;
            strengthText.style.color = pwd.length > 0 ? color : '#9ca3af';

            for (let i = 0; i < 4; i++) {
                const segment = document.getElementById(`segment${i}`);
                if (i < strength && pwd.length > 0) {
                    segment.style.backgroundColor = color;
                } else {
                    segment.style.backgroundColor = '#e5e7eb';
                }
            }
        });
    </script>
</body>

</html>