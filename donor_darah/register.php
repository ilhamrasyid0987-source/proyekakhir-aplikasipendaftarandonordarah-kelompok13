<?php
include 'config/koneksi.php';
include 'config/auth.php';

$error = "";
$success = false;

if (isset($_POST['daftar'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($email) || empty($password)) {
        $error = "Semua kolom wajib diisi!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid!";
    } elseif (strlen($password) < 8) {
        $error = "Keamanan Ditolak! Password wajib minimal 8 karakter.";
    } elseif (!preg_match("/[A-Z]/", $password)) {
        $error = "Keamanan Ditolak! Password wajib mengandung minimal 1 huruf besar (kapital).";
    } elseif (!preg_match("/[0-9]/", $password)) {
        $error = "Keamanan Ditolak! Password wajib mengandung minimal 1 angka.";
    } elseif (!preg_match("/[^A-Za-z0-9]/", $password)) {
        $error = "Keamanan Ditolak! Password wajib mengandung minimal 1 karakter spesial (@,#,$,%,dll).";
    }
    else {
        // Cek ketersediaan username atau email
        $stmt_cek = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt_cek->bind_param("ss", $username, $email);
        $stmt_cek->execute();
        $result_cek = $stmt_cek->get_result();

        if ($result_cek->num_rows > 0) {
            $error = "Username atau Email sudah terdaftar!";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'user')");
            $stmt->bind_param("sss", $username, $email, $hashed_password);

            if ($stmt->execute()) {
                $success = true;
            } else {
                $error = "Terjadi kesalahan sistem saat mendaftar.";
            }
            $stmt->close();
        }
        $stmt_cek->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Akun - Peduli Darah</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body
    class="bg-gradient-to-br from-gray-50 to-gray-100 flex items-center justify-center min-h-screen px-4 py-8 relative">

    <?php if ($success): ?>
        <div id="success-modal"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm transition-all duration-300">
            <div
                class="bg-white rounded-2xl p-6 max-w-sm w-full text-center shadow-2xl scale-100 transition-transform duration-300 transform">
                <div
                    class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 text-green-600 mb-4 animate-bounce">
                    <svg class="h-10 w-10 stroke-current stroke-2 fill-none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Registrasi Berhasil!</h3>
                <p class="text-sm text-gray-500 mb-6">Akun pahlawan kemanusiaan Anda telah siap. Silakan masuk untuk
                    mendonorkan darah Anda.</p>

                <div class="space-y-2">
                    <a href="login.php"
                        class="block w-full text-center bg-red-600 text-white font-semibold py-2.5 rounded-xl hover:bg-red-700 shadow-md transition text-sm">
                        Masuk Sekarang
                    </a>
                    <button type="button" id="close-modal-btn"
                        class="w-full text-center text-gray-400 hover:text-gray-600 font-medium py-2 text-xs transition">
                        Tutup Lepas
                    </button>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-md border border-gray-100">
        <div class="mb-6 text-center">
            <h2 class="text-2xl font-black text-gray-800 mt-3 tracking-wide">REGISTRATION</h2>
            <p class="text-xs text-gray-400 mt-1">Lengkapi data diri untuk mulai mendonor</p>
        </div>

        <?php if ($error): ?>
            <div
                class="bg-red-50 text-red-700 border border-red-100 p-3 rounded-xl mb-4 text-xs font-medium flex items-center gap-2">
                <span>⚠️</span> <?= $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-1.5 text-xs uppercase tracking-wider">Username
                    Baru</label>
                <div class="relative flex items-center">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400">
                        <svg class="h-5 w-5 fill-none stroke-current stroke-2" viewBox="0 0 24 24">
                            <path d="M16 7a4 4 0 11-8 0  4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                    <input type="text" name="username" required placeholder="Buat Username"
                        class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500 transition text-sm">
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-1.5 text-xs uppercase tracking-wider">Alamat
                    Email</label>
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

            <div class="mb-4">
                <label
                    class="block text-gray-700 font-semibold mb-1.5 text-xs uppercase tracking-wider">Password</label>
                <div class="relative flex items-center">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400">
                        <svg class="h-5 w-5 fill-none stroke-current stroke-2" viewBox="0 0 24 24">
                            <path
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                    <input type="password" id="password" name="password" required placeholder="••••••••"
                        class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500 transition text-sm">
                </div>

                <div id="caps-chip"
                    class="hidden text-[10px] bg-amber-50 text-amber-700 font-bold px-2 py-0.5 rounded-md mt-1 border border-amber-100 w-max animate-pulse">
                    ⚠️ Caps Lock is ON
                </div>

                <div class="grid grid-cols-4 gap-1.5 mt-3">
                    <div id="segment0" class="h-1 rounded bg-gray-200 transition-all duration-300"></div>
                    <div id="segment1" class="h-1 rounded bg-gray-200 transition-all duration-300"></div>
                    <div id="segment2" class="h-1 rounded bg-gray-200 transition-all duration-300"></div>
                    <div id="segment3" class="h-1 rounded bg-gray-200 transition-all duration-300"></div>
                </div>
                <div id="strength-text" class="text-[11px] font-bold text-gray-400 mt-1 transition-all">Masukkan
                    password</div>

                <ul class="mt-3 space-y-1 text-xs text-gray-500 pl-1">
                    <li id="req-length" class="flex items-center gap-1.5">❌ Minimal 8 karakter</li>
                    <li id="req-upper" class="flex items-center gap-1.5">❌ Minimal 1 huruf kapital (A-Z)</li>
                    <li id="req-number" class="flex items-center gap-1.5">❌ Minimal 1 angka (0-9)</li>
                    <li id="req-special" class="flex items-center gap-1.5">❌ Minimal 1 karakter spesial (@, #, $, dll)
                    </li>
                </ul>
            </div>

            <button type="submit" name="daftar"
                class="w-full bg-red-600 text-white font-bold py-3 rounded-xl hover:bg-red-700 shadow-lg hover:shadow-red-500/10 transition text-sm tracking-wide transform active:scale-[0.98]">
                Registrasi Akun
            </button>
        </form>

        <p class="text-xs text-center text-gray-400 mt-6">Sudah punya akun? <a href="login.php"
                class="text-red-500 hover:underline font-bold">Masuk di sini</a></p>
    </div>

    <script>
        // Handler Penutup Modal Sukses
        const closeModalBtn = document.getElementById('close-modal-btn');
        const successModal = document.getElementById('success-modal');
        if (closeModalBtn && successModal) {
            closeModalBtn.addEventListener('click', () => successModal.classList.add('hidden'));
        }

        // Handler Kekuatan Password
        const passwordInput = document.getElementById('password');
        const capsChip = document.getElementById('caps-chip');
        const strengthText = document.getElementById('strength-text');

        // Deteksi Caps Lock secara Real-time
        passwordInput.addEventListener('keydown', function (e) {
            if (e.getModifierState('CapsLock')) {
                capsChip.classList.remove('hidden');
            } else {
                capsChip.classList.add('hidden');
            }
        });

        // Event Listener Validasi Real-time saat Mengetik
        passwordInput.addEventListener('input', function () {
            const pwd = this.value;

            const checks = [
                { id: 'req-length', label: 'Minimal 8 karakter', test: p => p.length >= 8 },
                { id: 'req-upper', label: 'Minimal 1 huruf kapital (A-Z)', test: p => /[A-Z]/.test(p) },
                { id: 'req-number', label: 'Minimal 1 angka (0-9)', test: p => /[0-9]/.test(p) },
                { id: 'req-special', label: 'Minimal 1 karakter spesial (@, #, $, dll)', test: p => /[^A-Za-z0-9]/.test(p) }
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

            let color = '#e5e7eb';
            let msg = 'Masukkan password';

            if (pwd.length > 0) {
                if (strength <= 1) {
                    color = '#ef4444';
                    msg = 'Weak Password';
                } else if (strength <= 3) {
                    color = '#f97316';
                    msg = 'Good Password';
                } else {
                    color = '#06b6d4';
                    msg = 'Strong Password Ready';
                }
            }

            strengthText.textContent = msg;
            strengthText.style.color = pwd.length > 0 ? color : '#9ca3af';

            for (let i = 0; i < 4; i++) {
                const segment = document.getElementById(`segment${i}`);
                if (i < strength && pwd.length > 0) {
                    segment.style.backgroundColor = color;
                    segment.style.boxShadow = `0 0 8px ${color}88`;
                } else {
                    segment.style.backgroundColor = '#e5e7eb';
                    segment.style.boxShadow = 'none';
                }
            }
        });
    </script>
</body>

</html>