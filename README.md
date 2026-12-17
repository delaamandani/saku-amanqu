# SakuAmanQu 💸

Aplikasi web PHP sederhana untuk menghitung **batas aman belanja per hari** dari uang saku yang tersisa. Dibuat dengan PHP murni (tanpa database, tanpa framework), HTML, dan CSS.

---

## Masalah nyata

Banyak mahasiswa dan anak kos kehabisan uang saku sebelum akhir bulan. Penyebab utamanya: mereka tidak tahu berapa batas aman pengeluaran per hari setelah dipotong pengeluaran wajib (kuota internet, laundry, bensin, air galon, print tugas) dan target tabungan.

## Siapa penggunanya

- Mahasiswa dan pelajar yang mengandalkan uang saku bulanan atau mingguan.
- Anak kos yang mengatur uang kiriman sendiri.
- Siapa pun yang ingin tahu jatah belanja harian secara instan.

## Fitur utama

- Langsung bisa dipakai tanpa login atau register.
- **3 data contoh (preset)** yang bisa diklik lewat tombol:
  - Awal Bulan (Baru Kiriman)
  - Pertengahan Bulan *(default saat halaman dibuka)*
  - Mode Akhir Bulan (Mepet)
- Form input: sisa uang, sisa hari, target tabungan, dan daftar pengeluaran wajib yang bisa **ditambah atau dihapus barisnya** (POST PHP).
- Perhitungan otomatis:
  - Total pengeluaran wajib
  - Uang bebas belanja = sisa uang − pengeluaran wajib − target tabungan
  - Batas aman belanja per hari dan estimasi per minggu
- **Banner status keuangan** otomatis:
  - 🚨 **Defisit** jika uang bebas belanja < 0
  - 🔴 **Mode Hemat Ketat** jika jatah harian < Rp 25.000
  - 🟡 **Waspada** jika jatah harian < Rp 50.000
  - 🟢 **Aman** jika jatah harian ≥ Rp 50.000
- **Tabel rekomendasi harian**: 70% makan & minum (plus estimasi per 1x makan untuk 3x sehari), 20% transport/kebutuhan kecil, 10% cadangan.
- **Kotak ringkasan** siap disalin (copy) ke catatan atau WhatsApp.
- **Riwayat perhitungan** (pengembangan Tugas 2): setiap hasil klik **Hitung Batas Aman** tersimpan otomatis di session PHP (maksimal 10 perhitungan terbaru) dan ditampilkan dalam tabel riwayat; riwayat dapat dihapus dengan tombol **Hapus riwayat**.
- **Ekspor CSV** (pengembangan Tugas 2): riwayat perhitungan dapat diunduh sebagai berkas `riwayat-sakuamanqu.csv` dengan tombol **Unduh riwayat (CSV)**, siap dibuka di Excel atau Google Sheets.
- Tampilan modern dan responsif (laptop dan HP), output aman dari XSS dengan `htmlspecialchars()`.

## Struktur file

```
saku-amanqu-php/
├── index.php   # seluruh logika PHP dan tampilan halaman utama
├── style.css   # styling halaman
└── README.md   # dokumentasi ini
```

## Cara menjalankan

### 1. Lewat XAMPP

1. Salin folder `saku-amanqu-php` ke `C:\xampp\htdocs\`.
2. Jalankan **Apache** dari XAMPP Control Panel.
3. Buka browser dan akses: **http://localhost/saku-amanqu-php/**

### 2. Lewat server bawaan PHP

Dari dalam folder proyek, jalankan:

```bash
php -S localhost:8000
```

Lalu buka: **http://localhost:8000**

Syarat: PHP 7.4 atau lebih baru.

## Cara pakai

1. Pilih salah satu preset, atau isi form sendiri.
2. Isi sisa uang, sisa hari, dan target tabungan.
3. Tambah/hapus baris pengeluaran wajib beserta nominalnya.
4. Klik **Hitung Batas Aman**.
5. Baca status keuangan, tabel rekomendasi harian, lalu salin ringkasan dengan tombol **Salin ringkasan**.

## Bukti aplikasi berjalan (screenshot)

> Ganti bagian ini dengan screenshot bukti aplikasi saat dijalankan.

**Screenshot 1 — Halaman utama dan form input (laptop):**

![Halaman utama SakuAmanQu](screenshot-1.png)

**Screenshot 2 — Hasil perhitungan dan status keuangan (laptop):**

![Hasil perhitungan SakuAmanQu](screenshot-2.png)

**Screenshot 3 — Halaman utama di HP:**

![Halaman utama SakuAmanQu di HP](screenshot-3.png)

**Screenshot 4 — Hasil perhitungan di HP:**

![Hasil perhitungan SakuAmanQu di HP](screenshot-4.png)

## Pengembangan Tugas 2

Pada Tugas 2/UTS aplikasi dilanjutkan hingga memiliki tiga fitur utama yang berfungsi:

1. **Kalkulator batas aman belanja harian** (fitur Tugas 1): preset data contoh, form sisa uang/sisa hari/target tabungan, pengeluaran wajib dinamis (tambah/hapus baris), banner status keuangan, tabel rekomendasi alokasi harian, dan ringkasan siap salin.
2. **Riwayat perhitungan** (baru): hasil setiap perhitungan tersimpan di session PHP (maksimal 10 terbaru), tampil dalam tabel berisi waktu, sisa uang, sisa hari, batas aman per hari, dan status; dapat dihapus seluruhnya.
3. **Ekspor CSV** (baru): riwayat perhitungan diunduh sebagai `riwayat-sakuamanqu.csv` (pemisah titik koma, UTF-8) untuk dibuka di Excel/Google Sheets.

Pengujian Boundary Value Analysis dilakukan pada aturan **sisa hari harus minimal 1 hari**, dengan nilai uji 0 (di bawah batas, ditolak), 1 (tepat pada batas, diterima), dan 2 (di atas batas, diterima). Hasil dan bukti tangkapan layarnya ada di laporan PDF UTS.


## Tampilan aplikasi (Tugas 2)

**Tampilan awal dan form input:**

![Tampilan awal SakuAmanQu](screenshots/tampilan-awal.png)

**Hasil perhitungan batas aman:**

![Hasil perhitungan SakuAmanQu](screenshots/hasil-perhitungan.png)

**Riwayat perhitungan dan ekspor CSV (fitur baru Tugas 2):**

![Riwayat dan ekspor CSV SakuAmanQu](screenshots/riwayat-dan-ekspor-csv.png)

**Validasi sisa hari minimal 1 (uji Boundary Value Analysis):**

![Validasi sisa hari SakuAmanQu](screenshots/validasi-sisa-hari.png)
