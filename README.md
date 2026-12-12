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
