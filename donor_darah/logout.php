<?php
// Mulai session untuk membaca preferensi sebelum dihancurkan
session_start();

// Simpan preferensi tema sementara agar tampilan background saat logout tidak pecah/berkedip
$current_theme = isset($_SESSION['theme']) ? $_SESSION['theme'] : 'light';

// Hancurkan semua data session (Sesuai ketentuan Modul 6)
$_SESSION = array();
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
session_destroy();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sesi Berakhir - Peduli Darah</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="<?= ($current_theme === 'dark') ? 'bg-gray-900 text-white' : 'bg-gray-50 text-gray-800'; ?> min-h-screen flex items-center justify-center transition-colors duration-300">

    <div id="logout-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm transition-all duration-300">
        <div class="bg-white rounded-2xl p-6 max-w-sm w-full text-center shadow-2xl scale-100 transition-transform duration-300 transform text-gray-800">
            
            <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-amber-50 text-amber-500 mb-4 animate-pulse">
                <svg class="h-10 w-10 stroke-current stroke-2 fill-none" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
            </div>
            
            <h3 class="text-xl font-bold text-gray-900 mb-1">Sesi Telah Berakhir</h3>
            <p class="text-xs text-gray-500 mb-5">Anda telah keluar dari akun PeduliDarah secara aman. Sampai jumpa kembali!</p>
            
            <div class="flex items-center justify-center gap-2 text-xs font-semibold text-amber-600">
                <svg class="animate-spin h-4 w-4 text-amber-500" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span>Mengalihkan ke Halaman Utama...</span>
            </div>
            
        </div>
    </div>
    <script>
        setTimeout(function() {
            window.location.href = 'home.php';
        }, 1500); // Menahan halaman selama 1,5 detik agar modal pop-up estetik terlihat
    </script>

</body>
</html>