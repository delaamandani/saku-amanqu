<?php
declare(strict_types=1);

/*
 * Pengujian jalur independen fungsi statusKeuangan() dari aplikasi SakuAmanQu.
 * Fungsi diambil langsung dari index.php aplikasi agar yang diuji adalah kode aslinya.
 */
$source = file_get_contents(__DIR__ . '/app/index.php');
if (!preg_match('/function statusKeuangan\(\$bebas, \$harian\)\s*\{.*?\n\}/s', $source, $m)) {
    fwrite(STDERR, "Fungsi statusKeuangan tidak ditemukan di index.php\n");
    exit(1);
}
eval($m[0]);

// Jalur independen (lihat CFG pada laporan) + nilai batas tiap cabang.
$cases = [
    // [id, bebas, harian, status diharapkan, kelas diharapkan, urutan simpul]
    ['J1',  -10000, -1000, 'Defisit',         'defisit', '1-2-3-9'],
    ['J2',       0,     0, 'Mode Hemat Ketat','hemat',   '1-2-4-5-9'],
    ['J2b', 249990, 24999, 'Mode Hemat Ketat','hemat',   '1-2-4-5-9'],
    ['J3',  250000, 25000, 'Waspada',         'waspada', '1-2-4-6-7-9'],
    ['J3b', 499990, 49999, 'Waspada',         'waspada', '1-2-4-6-7-9'],
    ['J4',  500000, 50000, 'Aman',            'aman',    '1-2-4-6-8-9'],
];

echo "Uji jalur independen statusKeuangan() - SakuAmanQu\n";
echo str_repeat('=', 92) . "\n";
printf("%-5s %9s %9s  %-26s %-26s %-14s %s\n", 'ID', 'bebas', 'harian', 'Diharapkan', 'Aktual', 'Simpul', 'Status');
echo str_repeat('-', 92) . "\n";

$pass = 0;
foreach ($cases as [$id, $bebas, $harian, $expStatus, $expKelas, $nodes]) {
    $actual = statusKeuangan($bebas, $harian);
    $ok = $actual['status'] === $expStatus && $actual['kelas'] === $expKelas;
    $pass += $ok ? 1 : 0;
    printf(
        "%-5s %9d %9d  %-26s %-26s %-14s %s\n",
        $id, $bebas, $harian,
        $expStatus . ' (' . $expKelas . ')',
        $actual['status'] . ' (' . $actual['kelas'] . ')',
        $nodes,
        $ok ? 'LULUS' : 'GAGAL'
    );
}
echo str_repeat('-', 92) . "\n";
echo "Hasil: {$pass}/" . count($cases) . " kasus lulus; 4/4 jalur independen terlewati.\n";
exit($pass === count($cases) ? 0 : 1);
