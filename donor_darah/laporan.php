<?php
include 'config/koneksi.php';
include 'config/auth.php';

cek_login();

// Hanya Admin yang boleh melihat atau mengakses halaman laporan ini
if ($_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

// REVISI LOGIKA FILTRASI: Membaca bulan pilihan Admin dari parameter URL, jika tidak ada gunakan bulan aktif saat ini
$bulan_terpilih = isset($_GET['bulan']) ? string_clean($_GET['bulan']) : date('m');
$tahun_ini = date('Y');

// Array nama bulan Indonesia untuk keperluan cetak judul laporan text yang rapi
$nama_bulan = [
    '01' => 'Januari',
    '02' => 'Februari',
    '03' => 'Maret',
    '04' => 'April',
    '05' => 'Mei',
    '06' => 'Juni',
    '07' => 'Juli',
    '08' => 'Agustus',
    '09' => 'September',
    '10' => 'Oktober',
    '11' => 'November',
    '12' => 'Desember'
];

// Validasi keamanan tambahan untuk memastikan input bulan dari URL berupa 2 digit angka yang sah
if (!array_key_exists($bulan_terpilih, $nama_bulan)) {
    $bulan_terpilih = date('m');
}

// Mengambil data pendaftaran yang HANYA jatuh pada bulan pilihan Admin dan tahun aktif saat ini
$stmt = $conn->prepare("SELECT p.*, s.golongan_darah 
                        FROM pendaftaran p 
                        JOIN stok_darah s ON p.golongan_darah_id = s.id 
                        WHERE MONTH(p.tanggal_donor) = ? AND YEAR(p.tanggal_donor) = ? 
                        ORDER BY p.tanggal_donor ASC");
$stmt->bind_param("ss", $bulan_terpilih, $tahun_ini);
$stmt->execute();
$result_laporan = $stmt->get_result();

// Menghitung total pendonor bulan terpilih untuk ringkasan laporan admin
$total_pendonor = $result_laporan->num_rows;

// Fungsi helper pembersih input untuk mencegah celah manipulasi URL parameter
function string_clean($data)
{
    return sprintf("%02d", (int) trim($data));
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Bulanan - Peduli Darah</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Pengaturan Mode Terang Mutlak & Optimalisasi Cetak PDF Instansi */
        body {
            background-color: #f8f9fa;
            color: #212529;
        }

        .card {
            border: 1px solid rgba(0, 0, 0, .125);
            border-radius: 0.75rem;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, .075);
            background-color: #ffffff;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            body {
                background-color: #ffffff !important;
                color: #000000 !important;
            }

            .card {
                border: 1px solid #000000 !important;
                box-shadow: none !important;
                border-radius: 0px !important;
            }

            table,
            th,
            td {
                border: 1px solid #000000 !important;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-white border-b no-print py-3 shadow-sm mb-4">
        <div class="container max-w-6xl">
            <span class="navbar-brand fw-black text-danger d-flex align-items-center gap-2 m-0 fs-5">
                📊 Laporan Bulanan Instansi
            </span>
            <a href="index.php" class="btn btn-dark btn-sm rounded-pill px-3 fw-bold">
                ⬅ Kembali ke Dashboard
            </a>
        </div>
    </nav>

    <main class="container py-3 max-w-6xl" style="max-w: 1140px;">

        <div class="d-none d-print-block text-center border-bottom border-4 border-dark pb-3 mb-4">
            <h1 class="fw-black uppercase m-0 style-tracking" style="letter-spacing: 0.1em; font-size: 24px;">UNIT DONOR
                DARAH (UDD) PMI</h1>
            <p class="fw-bold text-secondary m-0 mt-1 small">Sistem Informasi Manajemen Pelayanan Registrasi Donor Darah
                Wilayah Madura</p>
            <p class="text-muted m-0 font-monospace" style="font-size: 11px;">Alamat Instansi: Jl. Raya Kampus UTM,
                Telang, Bangkalan, Jawa Timur</p>
        </div>

        <div class="card p-4 mb-4">
            <div class="row align-items-center g-3">
                <div class="col-md-7">
                    <span class="text-danger text-uppercase fw-bold small tracking-wider"
                        style="font-size: 11px; letter-spacing: 0.05em;">Jenis Dokumen: Laporan Bulanan</span>
                    <h2 class="fw-black text-dark m-0 mt-1" style="font-size: 28px;">
                        Periode Bulan <?= $nama_bulan[$bulan_terpilih]; ?> <?= $tahun_ini; ?>
                    </h2>
                    <p class="text-muted small m-0 mt-1">Berkas diekstrak otomatis pada: <span
                            class="font-monospace"><?= date('d M Y, H:i'); ?> WIB</span></p>
                </div>

                <div
                    class="col-md-5 d-flex flex-column flex-sm-row justify-content-md-end align-items-sm-center gap-3 no-print">
                    <form method="GET" action="" class="d-flex align-items-center gap-2 m-0">
                        <label for="bulan_select" class="small fw-bold text-secondary text-nowrap m-0">Pilih
                            Bulan:</label>
                        <select id="bulan_select" name="bulan" onchange="this.form.submit()"
                            class="form-select form-select-sm fw-semibold cursor-pointer rounded-3"
                            style="width: 140px;">
                            <?php foreach ($nama_bulan as $key => $val): ?>
                                <option value="<?= $key; ?>" <?= $bulan_terpilih === $key ? 'selected' : ''; ?>>
                                    <?= $val; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </form>

                    <div
                        class="bg-danger-subsub bg-light border border-danger-subtle p-2 px-3 rounded-3 d-flex align-items-center gap-2 shadow-sm">
                        <span class="fs-4">🩸</span>
                        <div>
                            <span class="d-block text-uppercase fw-bold text-danger"
                                style="font-size: 9px; tracking-wider: 0.05em;">Total Terdaftar</span>
                            <span class="fw-black text-danger fs-5"><?= $total_pendonor; ?> <span
                                    class="text-muted fs-6 small">Orang</span></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <section class="card overflow-hidden">
            <div
                class="card-header bg-light p-3 px-4 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                <div>
                    <h3 class="fw-black m-0 fs-6 d-flex align-items-center gap-2">
                        <span>📋</span> Data Rekam Medis Pendonor
                    </h3>
                    <p class="text-muted small m-0" style="font-size: 11px;">Arsip pendaftaran resmi UDD PMI berdasarkan
                        bulan rekapitulasi terpilih</p>
                </div>
                <button onclick="window.print()"
                    class="btn btn-primary btn-sm rounded-3 fw-bold no-print shadow-sm px-3 py-2">
                    🖨 Cetak / Simpan PDF
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle m-0 table-hover">
                    <thead class="table-light print-bg-gray text-uppercase small font-weight-bold">
                        <tr class="text-secondary fw-black" style="font-size: 11px;">
                            <th class="p-3 text-center" style="width: 60px;">No</th>
                            <th class="p-3" style="width: 180px;">NIK</th>
                            <th class="p-3">Nama Lengkap</th>
                            <th class="p-3" style="width: 150px;">No. HP</th>
                            <th class="p-3 text-center" style="width: 120px;">Golongan Darah</th>
                            <th class="p-3" style="width: 140px;">Tanggal Rencana</th>
                            <th class="p-3 text-center" style="width: 150px;">Status Konfirmasi</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        <?php if ($result_laporan->num_rows > 0):
                            $no = 1; ?>
                            <?php while ($row = $result_laporan->fetch_assoc()): ?>
                                <tr>
                                    <td class="p-3 text-center fw-bold text-muted"><?= $no++; ?></td>
                                    <td class="p-3 font-monospace fw-bold text-secondary"><?= htmlspecialchars($row['nik']); ?>
                                    </td>
                                    <td class="p-3 fw-bold text-dark"><?= htmlspecialchars($row['nama_lengkap']); ?></td>
                                    <td class="p-3 font-monospace text-muted"><?= htmlspecialchars($row['nomor_hp']); ?></td>
                                    <td class="p-3 text-center">
                                        <span class="badge bg-danger p-2 px-3 rounded-2 fw-bold text-uppercase shadow-sm"
                                            style="font-size: 11px;">
                                            <?= htmlspecialchars($row['golongan_darah']); ?>
                                        </span>
                                    </td>
                                    <td class="p-3 fw-semibold text-secondary">
                                        <?= date('d M Y', strtotime($row['tanggal_donor'])); ?></td>
                                    <td class="p-3 text-center">
                                        <?php
                                        $status = $row['status_konfirmasi'];
                                        $badge_class = $status === 'Disetujui' ? 'bg-success-subtle text-success border border-success-subtle' : ($status === 'Ditolak' ? 'bg-danger-subtle text-danger border border-danger-subtle' : 'bg-warning-subtle text-warning border border-warning-subtle');
                                        $dot_class = $status === 'Disetujui' ? 'bg-success' : ($status === 'Ditolak' ? 'bg-danger' : 'bg-warning');
                                        ?>
                                        <span
                                            class="d-inline-flex align-items-center gap-2 p-2 px-3 rounded-pill fw-bold text-capitalize <?= $badge_class; ?>"
                                            style="font-size: 11px;">
                                            <span class="rounded-circle <?= $dot_class; ?>"
                                                style="width: 6px; height: 6px; display: inline-block;"></span>
                                            <?= $status; ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="p-5 text-center text-muted bg-white">
                                    <p class="m-0 mt-2 fw-semibold small">Belum ada rekaman data pendaftaran donor darah
                                        yang masuk pada periode bulan <?= $nama_bulan[$bulan_terpilih]; ?>.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <div class="d-none d-print-block pt-5">
            <div class="text-center small ml-auto pr-4 text-dark float-end" style="width: 250px;">
                <p class="m-0">Bangkalan, <?= date('d M Y'); ?></p>
                <p class="fw-bold m-0 mt-1">Petugas Administrasi UDD PMI</p>
                <div style="height: 90px;"></div>
                <p class="fw-bold text-decoration-underline text-uppercase m-0" style="letter-spacing: 0.05em;">
                    Administrator Sistem</p>
                <p class="text-muted font-monospace m-0" style="font-size: 10px;">Sistem Dokumen Otomatis</p>
            </div>
            <div class="clearfix"></div>
        </div>
    </main>
</body>

</html>
<?php $stmt->close(); ?>