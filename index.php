<?php
/**
 * SakuAmanQu — Kalkulator batas aman belanja harian.
 * PHP murni (PHP 7.4+), tanpa database.
 * Pengembangan Tugas 2: riwayat perhitungan di session + ekspor CSV.
 */

session_start();
if (!isset($_SESSION['riwayat']) || !is_array($_SESSION['riwayat'])) {
    $_SESSION['riwayat'] = [];
}

// ---------------------------------------------------------------
// Data contoh bawaan (preset)
// ---------------------------------------------------------------
$presets = [
    'awal' => [
        'judul'  => 'Awal Bulan (Baru Kiriman)',
        'sisa'   => 2400000,
        'hari'   => 30,
        'target' => 300000,
        'wajib'  => [
            ['nama' => 'Kuota internet', 'nominal' => 100000],
            ['nama' => 'Laundry',        'nominal' => 100000],
            ['nama' => 'Bensin',         'nominal' => 120000],
            ['nama' => 'Air galon',      'nominal' => 60000],
            ['nama' => 'Print tugas',    'nominal' => 30000],
        ],
    ],
    'tengah' => [
        'judul'  => 'Pertengahan Bulan',
        'sisa'   => 850000,
        'hari'   => 14,
        'target' => 150000,
        'wajib'  => [
            ['nama' => 'Kuota internet', 'nominal' => 50000],
            ['nama' => 'Laundry',        'nominal' => 60000],
            ['nama' => 'Bensin',         'nominal' => 70000],
            ['nama' => 'Air galon',      'nominal' => 40000],
            ['nama' => 'Print tugas',    'nominal' => 25000],
        ],
    ],
    'mepet' => [
        'judul'  => 'Mode Akhir Bulan (Mepet)',
        'sisa'   => 250000,
        'hari'   => 7,
        'target' => 50000,
        'wajib'  => [
            ['nama' => 'Kuota internet', 'nominal' => 30000],
            ['nama' => 'Laundry',        'nominal' => 35000],
            ['nama' => 'Bensin',         'nominal' => 40000],
            ['nama' => 'Air galon',      'nominal' => 20000],
            ['nama' => 'Print tugas',    'nominal' => 15000],
        ],
    ],
];
$defaultPreset = 'tengah';

// ---------------------------------------------------------------
// Helper
// ---------------------------------------------------------------
function angka($nilai)
{
    // Hanya ambil digit, supaya "1.500.000" atau "Rp 1.500.000" tetap terbaca.
    $bersih = preg_replace('/[^0-9]/', '', (string) $nilai);
    return $bersih === '' ? 0 : (int) $bersih;
}

function rupiah($nilai)
{
    return 'Rp ' . number_format((float) $nilai, 0, ',', '.');
}

function esc($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

/**
 * Tentukan status keuangan dari uang bebas belanja dan jatah harian.
 * Diekstrak dari blok if-elseif inline pada versi UTS (perilaku tidak berubah)
 * agar dapat diuji jalur eksekusinya pada UAS.
 */
function statusKeuangan($bebas, $harian)
{
    if ($bebas < 0) {
        return [
            'status' => 'Defisit',
            'kelas'  => 'defisit',
            'ikon'   => '🚨',
            'saran'  => 'Uangmu tidak cukup untuk semua pengeluaran wajib dan tabungan. Kurangi target tabungan atau pangkas pengeluaran wajib yang bisa ditunda.',
        ];
    } elseif ($harian < 25000) {
        return [
            'status' => 'Mode Hemat Ketat',
            'kelas'  => 'hemat',
            'ikon'   => '🔴',
            'saran'  => 'Jatah harianmu sangat kecil. Prioritaskan makan sederhana, hindari jajan dan belanja online, dan cari pemasukan tambahan.',
        ];
    } elseif ($harian < 50000) {
        return [
            'status' => 'Waspada',
            'kelas'  => 'waspada',
            'ikon'   => '🟡',
            'saran'  => 'Keuanganmu masih aman, tetapi belum longgar. Catat setiap pengeluaran dan tahan diri dari belanja tidak penting.',
        ];
    }
    return [
        'status' => 'Aman',
        'kelas'  => 'aman',
        'ikon'   => '🟢',
        'saran'  => 'Kondisi keuanganmu sehat. Tetap belanja sesuai jatah harian, dan sisihkan sisa jatah ke dana darurat bila memungkinkan.',
    ];
}

// ---------------------------------------------------------------
// Tentukan state awal: preset (GET), atau default, atau dari POST
// ---------------------------------------------------------------
$presetKey = isset($_GET['preset']) ? (string) $_GET['preset'] : $defaultPreset;
if (!isset($presets[$presetKey])) {
    $presetKey = $defaultPreset;
}
$aktif = $presets[$presetKey];

$form = [
    'sisa'   => $aktif['sisa'],
    'hari'   => $aktif['hari'],
    'target' => $aktif['target'],
    'baris'  => $aktif['wajib'],
];
$hasil  = null;
$errors = [];
$pesan  = '';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'POST') {
    $action = isset($_POST['action']) ? (string) $_POST['action'] : 'hitung';

    // Susun baris pengeluaran wajib dari POST.
    $namaArr    = isset($_POST['nama']) && is_array($_POST['nama']) ? $_POST['nama'] : [];
    $nominalArr = isset($_POST['nominal']) && is_array($_POST['nominal']) ? $_POST['nominal'] : [];
    $jumlahBaris = max(count($namaArr), count($nominalArr));
    $baris = [];
    for ($i = 0; $i < $jumlahBaris; $i++) {
        $baris[] = [
            'nama'    => trim((string) ($namaArr[$i] ?? '')),
            'nominal' => trim((string) ($nominalArr[$i] ?? '')),
        ];
    }
    if (!$baris) {
        $baris = [['nama' => '', 'nominal' => '']];
    }

    // Aksi Tugas 2: unduh riwayat perhitungan sebagai CSV.
    if ($action === 'unduh_csv') {
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="riwayat-sakuamanqu.csv"');
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8 dengan benar.
        fputcsv($out, ['Waktu', 'Sisa uang (Rp)', 'Sisa hari', 'Target tabungan (Rp)',
                       'Total pengeluaran wajib (Rp)', 'Uang bebas belanja (Rp)',
                       'Batas aman per hari (Rp)', 'Status'], ';');
        foreach ($_SESSION['riwayat'] as $r) {
            fputcsv($out, [$r['waktu'], $r['sisa'], $r['hari'], $r['target'],
                           $r['total_wajib'], $r['bebas'], $r['harian'], $r['status']], ';');
        }
        fclose($out);
        exit;
    }
    // Aksi Tugas 2: hapus seluruh riwayat perhitungan.
    elseif ($action === 'hapus_riwayat') {
        $_SESSION['riwayat'] = [];
        $form['baris'] = $baris;
        $form['sisa']   = angka($_POST['sisa'] ?? '');
        $form['hari']   = angka($_POST['hari'] ?? '');
        $form['target'] = angka($_POST['target'] ?? '');
        $pesan = 'Riwayat perhitungan dihapus.';
    }
    // Aksi: tambah baris kosong.
    elseif ($action === 'tambah') {
        $baris[] = ['nama' => '', 'nominal' => ''];
        $form['baris'] = $baris;
        $pesan = 'Baris pengeluaran wajib ditambahkan. Isi namanya, lalu klik "Hitung Batas Aman".';
    }
    // Aksi: hapus baris tertentu.
    elseif (strpos($action, 'hapus_') === 0) {
        $idx = (int) substr($action, 6);
        if (isset($baris[$idx])) {
            unset($baris[$idx]);
            $baris = array_values($baris);
        }
        if (!$baris) {
            $baris = [['nama' => '', 'nominal' => '']];
        }
        $form['baris'] = $baris;
        $pesan = 'Baris pengeluaran wajib dihapus. Data di form tetap tersimpan.';
    }
    // Aksi: reset ke preset default.
    elseif ($action === 'reset') {
        header('Location: index.php?preset=' . $defaultPreset);
        exit;
    }
    // Aksi utama: hitung.
    else {
        $form['sisa']   = angka($_POST['sisa'] ?? '');
        $form['hari']   = angka($_POST['hari'] ?? '');
        $form['target'] = angka($_POST['target'] ?? '');
        $form['baris']  = $baris;

        if ($form['sisa'] <= 0) {
            $errors[] = 'Sisa uang sekarang harus lebih dari 0.';
        }
        if ($form['hari'] <= 0) {
            $errors[] = 'Sisa hari harus minimal 1.';
        }
        if ($form['target'] < 0) {
            $errors[] = 'Target tabungan tidak boleh negatif.';
        }
        foreach ($baris as $b) {
            if ($b['nama'] !== '' && trim($b['nominal']) === '') {
                $errors[] = 'Nominal untuk "' . esc($b['nama']) . '" belum diisi.';
            }
        }

        if (!$errors) {
            $totalWajib = 0;
            foreach ($baris as $b) {
                if ($b['nama'] !== '') {
                    $totalWajib += angka($b['nominal']);
                }
            }

            $hari  = $form['hari'];
            $bebas = $form['sisa'] - $totalWajib - $form['target'];
            $harian = $bebas / $hari;

            // Status keuangan (fungsi statusKeuangan, diekstrak untuk UAS).
            $statusInfo = statusKeuangan($bebas, $harian);
            $status = $statusInfo['status'];
            $kelas  = $statusInfo['kelas'];
            $ikon   = $statusInfo['ikon'];
            $saran  = $statusInfo['saran'];

            // Rekomendasi alokasi harian (dibulatkan, tidak negatif).
            $harianTampil = max(0, (int) floor($harian));
            $makanHarian  = (int) floor($harianTampil * 0.70);
            $perMakan     = (int) floor($makanHarian / 3);
            $transport    = (int) floor($harianTampil * 0.20);
            $cadangan     = max(0, $harianTampil - $makanHarian - $transport);

            $hasil = [
                'total_wajib'  => $totalWajib,
                'bebas'        => $bebas,
                'harian'       => $harian,
                'mingguan'     => $harian * 7,
                'hari'         => $hari,
                'status'       => $status,
                'kelas'        => $kelas,
                'ikon'         => $ikon,
                'saran'        => $saran,
                'harian_tampil' => $harianTampil,
                'makan'        => $makanHarian,
                'per_makan'    => $perMakan,
                'transport'    => $transport,
                'cadangan'     => $cadangan,
            ];

            // Ringkasan teks siap salin.
            $ringkasan  = "📘 RENCANA KEUANGAN — SakuAmanQu\n";
            $ringkasan .= "Status: {$status}\n";
            $ringkasan .= "Sisa uang: " . rupiah($form['sisa']) . "\n";
            $ringkasan .= "Pengeluaran wajib: " . rupiah($totalWajib) . "\n";
            $ringkasan .= "Target tabungan: " . rupiah($form['target']) . "\n";
            $ringkasan .= "Uang bebas belanja: " . rupiah($bebas) . "\n";
            $ringkasan .= "Sisa hari: {$hari} hari\n";
            $ringkasan .= "Batas aman per hari: " . rupiah($harianTampil) . "\n";
            $ringkasan .= "Estimasi per minggu: " . rupiah($harianTampil * 7) . "\n";
            $ringkasan .= "------------\n";
            $ringkasan .= "Makan & minum (70%): " . rupiah($makanHarian) . " (sekitar " . rupiah($perMakan) . " per 1x makan, 3x sehari)\n";
            $ringkasan .= "Transport & kebutuhan kecil (20%): " . rupiah($transport) . "\n";
            $ringkasan .= "Cadangan (10%): " . rupiah($cadangan) . "\n";
            $ringkasan .= "------------\n";
            $ringkasan .= "Saran: {$saran}\n";
            $ringkasan .= "#SakuAmanQu";

            $hasil['ringkasan'] = $ringkasan;

            // Tugas 2: simpan hasil perhitungan ke riwayat session (maks. 10 terbaru).
            array_unshift($_SESSION['riwayat'], [
                'waktu'       => date('d-m-Y H:i:s'),
                'sisa'        => $form['sisa'],
                'hari'        => $hari,
                'target'      => $form['target'],
                'total_wajib' => $totalWajib,
                'bebas'       => $bebas,
                'harian'      => $harianTampil,
                'status'      => $status,
            ]);
            $_SESSION['riwayat'] = array_slice($_SESSION['riwayat'], 0, 10);
        }
    }
}

// Daftar preset untuk tombol.
$tombolPreset = [];
foreach ($presets as $key => $p) {
    $tombolPreset[] = ['key' => $key, 'judul' => $p['judul'], 'aktif' => ($key === $presetKey && $method === 'GET')];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SakuAmanQu — Batas Aman Belanja Harian</title>
    <meta name="description" content="Hitung batas aman belanja per hari setelah dipotong pengeluaran wajib dan target tabungan.">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="hero">
    <div class="wrap">
        <p class="badge">💸 Kalkulator Uang Saku</p>
        <h1>Saku<span>AmanQu</span></h1>
        <p class="tagline">Tahu batas aman belanja per hari dalam hitungan detik. Tanpa hitung manual, tanpa takut kehabisan uang sebelum akhir bulan.</p>
    </div>
</header>

<main class="wrap">

    <section class="card">
        <h2>1. Pilih contoh data <span class="muted">(atau isi sendiri di bawah)</span></h2>
        <div class="preset-row">
            <?php foreach ($tombolPreset as $tp): ?>
                <a class="preset<?php echo $tp['aktif'] ? ' aktif' : ''; ?>"
                   href="index.php?preset=<?php echo esc($tp['key']); ?>">
                    <?php echo esc($tp['judul']); ?>
                </a>
            <?php endforeach; ?>
        </div>
        <p class="hint">Contoh data langsung mengisi form. Klik <strong>Hitung Batas Aman</strong> untuk melihat hasilnya.</p>
    </section>

    <section class="card">
        <h2>2. Data keuanganmu</h2>

        <?php if ($errors): ?>
            <div class="alert alert-error">
                <strong>Periksa kembali:</strong>
                <ul>
                    <?php foreach ($errors as $e): ?>
                        <li><?php echo esc($e); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if ($pesan): ?>
            <div class="alert alert-info"><?php echo esc($pesan); ?></div>
        <?php endif; ?>

        <form method="post" action="index.php?preset=<?php echo esc($presetKey); ?>" autocomplete="off" novalidate>
            <div class="grid-3">
                <div class="field">
                    <label for="sisa">Sisa uang sekarang (Rp)</label>
                    <input type="text" inputmode="numeric" id="sisa" name="sisa"
                           value="<?php echo esc($form['sisa']); ?>" placeholder="contoh: 850000" required>
                </div>
                <div class="field">
                    <label for="hari">Sisa hari sampai kiriman berikutnya</label>
                    <input type="number" min="1" id="hari" name="hari"
                           value="<?php echo esc($form['hari']); ?>" placeholder="contoh: 14" required>
                </div>
                <div class="field">
                    <label for="target">Target tabungan / dana darurat (Rp)</label>
                    <input type="text" inputmode="numeric" id="target" name="target"
                           value="<?php echo esc($form['target']); ?>" placeholder="contoh: 150000" required>
                </div>
            </div>

            <h3 class="sub">Pengeluaran wajib</h3>
            <p class="hint">Kuota internet, laundry, bensin, air galon, print tugas, dan lainnya.</p>

            <div class="rows">
                <?php foreach ($form['baris'] as $i => $b): ?>
                    <div class="row">
                        <div class="field grow">
                            <label for="nama_<?php echo $i; ?>">Nama pengeluaran</label>
                            <input type="text" id="nama_<?php echo $i; ?>" name="nama[]"
                                   value="<?php echo esc($b['nama']); ?>" placeholder="contoh: Kuota internet">
                        </div>
                        <div class="field">
                            <label for="nominal_<?php echo $i; ?>">Nominal (Rp)</label>
                            <input type="text" inputmode="numeric" id="nominal_<?php echo $i; ?>" name="nominal[]"
                                   value="<?php echo esc($b['nominal']); ?>" placeholder="contoh: 50000">
                        </div>
                        <button type="submit" name="action" value="hapus_<?php echo $i; ?>"
                                class="btn btn-hapus" title="Hapus baris ini"
                                formnovalidate>Hapus</button>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="actions">
                <button type="submit" name="action" value="tambah" class="btn btn-ghost" formnovalidate>+ Tambah baris</button>
                <button type="submit" name="action" value="hitung" class="btn btn-primary">Hitung Batas Aman</button>
            </div>
        </form>
    </section>

    <?php if ($hasil): ?>
    <section class="card">
        <h2>3. Hasil perhitungan</h2>

        <div class="banner banner-<?php echo esc($hasil['kelas']); ?>">
            <span class="banner-ikon"><?php echo $hasil['ikon']; ?></span>
            <div>
                <p class="banner-label">Status keuangan</p>
                <p class="banner-status"><?php echo esc($hasil['status']); ?></p>
                <p class="banner-saran"><?php echo esc($hasil['saran']); ?></p>
            </div>
        </div>

        <div class="stats">
            <div class="stat">
                <p class="stat-label">Total pengeluaran wajib</p>
                <p class="stat-value"><?php echo esc(rupiah($hasil['total_wajib'])); ?></p>
            </div>
            <div class="stat">
                <p class="stat-label">Uang bebas belanja</p>
                <p class="stat-value <?php echo $hasil['bebas'] < 0 ? 'negatif' : ''; ?>">
                    <?php echo esc(rupiah($hasil['bebas'])); ?>
                </p>
            </div>
            <div class="stat stat-utama">
                <p class="stat-label">Batas aman per hari</p>
                <p class="stat-value"><?php echo esc(rupiah($hasil['harian_tampil'])); ?></p>
                <p class="stat-sub">untuk <?php echo esc($hasil['hari']); ?> hari</p>
            </div>
            <div class="stat">
                <p class="stat-label">Estimasi per minggu</p>
                <p class="stat-value"><?php echo esc(rupiah($hasil['harian_tampil'] * 7)); ?></p>
            </div>
        </div>

        <h3 class="sub">Rekomendasi pembagian harian</h3>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Pos</th>
                        <th>Porsi</th>
                        <th>Per hari</th>
                        <th>Rincian</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td data-label="Pos">🍚 Makan &amp; minum</td>
                        <td data-label="Porsi">70%</td>
                        <td data-label="Per hari"><?php echo esc(rupiah($hasil['makan'])); ?></td>
                        <td data-label="Rincian">± <?php echo esc(rupiah($hasil['per_makan'])); ?> per 1x makan (3x sehari)</td>
                    </tr>
                    <tr>
                        <td data-label="Pos">🛵 Transport &amp; kebutuhan kecil</td>
                        <td data-label="Porsi">20%</td>
                        <td data-label="Per hari"><?php echo esc(rupiah($hasil['transport'])); ?></td>
                        <td data-label="Rincian">Ongkos, fotokopi, ATK, kebutuhan mendadak kecil</td>
                    </tr>
                    <tr>
                        <td data-label="Pos">🪙 Cadangan</td>
                        <td data-label="Porsi">10%</td>
                        <td data-label="Per hari"><?php echo esc(rupiah($hasil['cadangan'])); ?></td>
                        <td data-label="Rincian">Simpan bila tidak terpakai, tambahkan ke tabungan</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <h3 class="sub">Ringkasan siap salin</h3>
        <p class="hint">Salin ke catatan, WhatsApp, atau grup kos.</p>
        <textarea id="ringkasan" class="ringkasan" rows="<?php echo max(10, substr_count($hasil['ringkasan'], "\n") + 2); ?>" readonly><?php echo esc($hasil['ringkasan']); ?></textarea>
        <button type="button" class="btn btn-copy" id="btn-salin" onclick="salinRingkasan()">Salin ringkasan</button>
        <p class="hint" id="status-salin" aria-live="polite"></p>
    </section>
    <?php else: ?>
    <section class="card kosong">
        <p>Hasil perhitungan akan muncul di sini setelah kamu klik <strong>Hitung Batas Aman</strong>.</p>
    </section>
    <?php endif; ?>

    <section class="card">
        <h2>4. Riwayat perhitungan <span class="muted">(fitur baru Tugas 2)</span></h2>
        <p class="hint">Setiap hasil <strong>Hitung Batas Aman</strong> tersimpan otomatis di session
            (maksimal 10 perhitungan terbaru) selama browser belum ditutup.</p>
        <?php if ($_SESSION['riwayat']): ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Sisa uang</th>
                        <th>Sisa hari</th>
                        <th>Batas aman/hari</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($_SESSION['riwayat'] as $r): ?>
                    <tr>
                        <td data-label="Waktu"><?php echo esc($r['waktu']); ?></td>
                        <td data-label="Sisa uang"><?php echo esc(rupiah($r['sisa'])); ?></td>
                        <td data-label="Sisa hari"><?php echo esc($r['hari']); ?> hari</td>
                        <td data-label="Batas aman/hari"><?php echo esc(rupiah($r['harian'])); ?></td>
                        <td data-label="Status"><?php echo esc($r['status']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <form method="post" action="index.php?preset=<?php echo esc($presetKey); ?>" class="actions riwayat-actions">
            <input type="hidden" name="sisa" value="<?php echo esc($form['sisa']); ?>">
            <input type="hidden" name="hari" value="<?php echo esc($form['hari']); ?>">
            <input type="hidden" name="target" value="<?php echo esc($form['target']); ?>">
            <?php foreach ($form['baris'] as $b): ?>
            <input type="hidden" name="nama[]" value="<?php echo esc($b['nama']); ?>">
            <input type="hidden" name="nominal[]" value="<?php echo esc($b['nominal']); ?>">
            <?php endforeach; ?>
            <button type="submit" name="action" value="unduh_csv" class="btn btn-primary" formnovalidate>Unduh riwayat (CSV)</button>
            <button type="submit" name="action" value="hapus_riwayat" class="btn btn-ghost" formnovalidate>Hapus riwayat</button>
        </form>
        <?php else: ?>
        <p class="hint">Belum ada riwayat. Klik <strong>Hitung Batas Aman</strong> untuk menyimpan perhitungan pertamamu.</p>
        <?php endif; ?>
    </section>

</main>

<footer class="footer">
    <div class="wrap">
        <p>SakuAmanQu — tugas individu. Dibuat dengan PHP murni, tanpa database.</p>
    </div>
</footer>

<script>
function aturTinggiRingkasan() {
    var area = document.getElementById('ringkasan');
    if (!area) return;
    area.style.height = 'auto';
    area.style.height = (area.scrollHeight + 2) + 'px';
}

window.addEventListener('load', aturTinggiRingkasan);
window.addEventListener('resize', aturTinggiRingkasan);

function salinRingkasan() {
    var area = document.getElementById('ringkasan');
    var info = document.getElementById('status-salin');
    if (!area) return;
    area.select();
    area.setSelectionRange(0, area.value.length);
    var berhasil = false;
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(area.value).then(function () {
            info.textContent = '✓ Ringkasan tersalin.';
        }, function () {
            info.textContent = 'Gagal menyalin otomatis. Tekan Ctrl+C setelah memilih teks.';
        });
        berhasil = true;
    }
    if (!berhasil) {
        try {
            document.execCommand('copy');
            info.textContent = '✓ Ringkasan tersalin.';
        } catch (e) {
            info.textContent = 'Gagal menyalin otomatis. Tekan Ctrl+C setelah memilih teks.';
        }
    }
}
</script>
</body>
</html>
