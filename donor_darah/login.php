<?php
include 'config/koneksi.php';
include 'config/auth.php';

$error = "";
$login_success = false; // Variabel pemicu animasi sukses di sisi client

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $nik = isset($_POST['nik']) ? trim($_POST['nik']) : '';

    // Validasi Server-Side
    if (empty($username) || empty($password)) {
        $error = "Username dan Password wajib diisi!";
    } else {
        // Menggunakan Prepared Statement demi keamanan dari SQL Injection 
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        // Verifikasi password hash (Modul 6)
        if ($user && password_verify($password, $user['password'])) {

            // PANDUAN POIN 7: Jika yang login adalah 'user', wajib validasi NIK 16 digit
            if ($user['role'] === 'user') {
                if (strlen($nik) !== 16 || !ctype_digit($nik)) {
                    $error = "Keamanan Ditolak! NIK wajib berupa angka dan tepat 16 digit.";
                } else {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['role'] = $user['role'];
                    $_SESSION['user_nik'] = $nik; // Poin 5: Disimpan di session untuk keperluan autofill pendaftaran berikutnya

                    $login_success = true; // Picu pop-up sukses di HTML bawah
                }
            } else {
                // Jika admin, langsung lolos login tanpa cek NIK
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                $login_success = true;
            }
        } else {
            $error = "Username atau password salah!";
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
    <title>Login - Peduli Darah</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gradient-to-br from-gray-50 to-gray-100 flex items-center justify-center min-h-screen px-4 relative">

    <?php if ($login_success): ?>
        <div id="login-modal"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm transition-all duration-300">
            <div
                class="bg-white rounded-2xl p-6 max-w-sm w-full text-center shadow-2xl scale-100 transition-transform duration-300 transform">
                <div
                    class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-red-50 text-red-600 mb-4 animate-pulse">
                    <svg class="h-10 w-10 stroke-current stroke-2 fill-none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-1">Verifikasi Berhasil!</h3>
                <p class="text-xs text-gray-500 mb-4">Selamat datang kembali, pahlawan.</p>

                <div class="flex items-center justify-center gap-2 text-sm font-semibold text-red-600">
                    <svg class="animate-spin h-5 w-5 text-red-600" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                        </path>
                    </svg>
                    <span>Mengalihkan ke Dashboard...</span>
                </div>
            </div>
        </div>

        <script>
            setTimeout(function () {
                window.location.href = 'index.php';
            }, 1500); 
        </script>
    <?php endif; ?>

    <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-md border border-gray-100">
        <div class="mb-6 text-center">
            <h2 class="text-2xl font-black text-gray-800 mt-3 tracking-wide">LOGIN</h2>
            <p class="text-xs text-gray-400 mt-1">Silakan masuk untuk mengelola pendaftaran donor</p>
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
                    <input type="text" id="username_field" name="username" required placeholder="Masukkan username Anda"
                        class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500 transition text-sm">
                </div>
            </div>

            <div class="mb-4 transition-all duration-300" id="nik_container">
                <label class="block text-gray-700 font-semibold mb-1.5 text-xs uppercase tracking-wider">NIK (Nomor
                    Induk Kependudukan)</label>
                <div class="relative flex items-center">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400">
                        <svg class="h-5 w-5 fill-none stroke-current stroke-2" viewBox="0 0 24 24">
                            <rect x="3" y="4" width="18" height="16" rx="3" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <circle cx="9" cy="10" r="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M5 16c0-2 2-3 4-3s4 1 4 3" stroke-linecap="round" stroke-linejoin="round" />
                            <line x1="15" y1="9" x2="19" y2="9" stroke-linecap="round" stroke-linejoin="round" />
                            <line x1="15" y1="13" x2="18" y2="13" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                    <input type="text" id="nik_field" name="nik" placeholder="Masukkan 16 digit NIK Anda" required
                        class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500 transition text-sm">
                </div>
                <div id="nik_alert" class="text-[10px] text-red-500 font-bold mt-1.5 hidden">❌ Peringatan: Panjang NIK
                    wajib tepat 16 digit!</div>
            </div>

            <div class="mb-6">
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
                    <input type="password" name="password" required placeholder="••••••••"
                        class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500 transition text-sm">
                </div>
                <div class="text-right mt-2">
                    <a href="lupa_password.php"
                        class="text-xs text-gray-400 hover:text-red-500 font-bold transition">Lupa Password?</a>
                </div>
            </div>

            <button type="submit" name="login"
                class="w-full bg-red-600 text-white font-bold py-3 rounded-xl hover:bg-red-700 shadow-lg hover:shadow-red-500/10 transition text-sm tracking-wide transform active:scale-[0.98]">
                Masuk
            </button>
        </form>

        <p class="text-xs text-center text-gray-400 mt-6">Belum punya akun? <a href="register.php"
                class="text-red-500 hover:underline font-bold">Daftar di sini</a></p>
    </div>

    <script>
        const usernameInput = document.getElementById('username_field');
        const nikContainer = document.getElementById('nik_container');
        const nikField = document.getElementById('nik_field');
        const nikAlert = document.getElementById('nik_alert');

        // Poin 7: Jika mengetik username "admin", hilangkan field NIK dan hapus fungsi required
        usernameInput.addEventListener('input', function () {
            if (this.value.trim().toLowerCase() === 'admin') {
                nikContainer.classList.add('hidden');
                nikField.removeAttribute('required');
                nikAlert.classList.add('hidden');
            } else {
                nikContainer.classList.remove('hidden');
                nikField.setAttribute('required', 'required');
                // Picu cek ulang panjang isian jika ada teks
                if (nikField.value.length > 0 && nikField.value.length !== 16) {
                    nikAlert.classList.remove('hidden');
                }
            }
        });

        // Poin 3: Memberikan tanda peringatan live jika panjang NIK kurang atau lebih dari 16 digit
        nikField.addEventListener('input', function () {
            if (this.value.length !== 16 && this.value.length > 0) {
                nikAlert.classList.remove('hidden');
            } else {
                nikAlert.classList.add('hidden');
            }
        });
    </script>
</body>

</html>