# Salinan Sesi Chat LLM — UAS SakuAmanQu

- Nama: Dela Amandani
- NIM: 531424023
- Kelas: A Sistem Informasi
- Aplikasi: SakuAmanQu — https://suku-amanqu.gt.tc/
- Repositori: https://github.com/delaamandani/saku-amanqu
- LLM yang digunakan: Muse

Tidak ada kata sandi atau token akses dalam sesi ini. Apabila ada, akan disamarkan dengan `[disembunyikan]`.

---

**Pengguna:**

Bolehkah kamu membantu teman saya, tugasnya sama hanya beda sistem saja? GitHub: https://github.com/delaamandani/saku-amanqu, hosting: https://suku-amanqu.gt.tc. Nama: Dela Amandani, NIM: 531424023, Kelas: A Sistem Informasi.

Soal UAS-nya sama: kerjakan secara perorangan, ambil satu fungsi yang memiliki percabangan dari aplikasi UTS, tulis perilaku yang seharusnya dihasilkan fungsi itu, lalu uji jalur eksekusinya. Gambarkan graf alur kontrol (CFG), hitung kompleksitas siklomatik, daftarkan jalur independennya, tentukan masukan dan hasil yang diharapkan untuk setiap jalur, jalankan uji, catat hasil aktual dan cabang yang dilewati, jelaskan jika ada jalur yang tidak dapat dijalankan, dan jelaskan perilaku yang berhasil diperiksa beserta perbaikan jika ditemukan cacat. Kumpulkan satu laporan PDF dengan struktur identitas/aplikasi/fungsi, CFG dan kompleksitas, jalur dan hasil uji, serta kesimpulan dan tindak lanjut, disertai lampiran sesi chat LLM.

---

**Asisten (Muse):**

Memeriksa repositori SakuAmanQu: aplikasi PHP kalkulator batas aman belanja harian dengan tiga fitur UTS (kalkulator, riwayat session, ekspor CSV) dan banner status Defisit/Mode Hemat Ketat/Waspada/Aman. Logika status pada versi UTS masih berupa blok if-elseif inline pada index.php baris 202–222, sehingga blok tersebut diekstrak menjadi fungsi `statusKeuangan($bebas, $harian)` pada baris 84–114 tanpa mengubah kondisi maupun keluarannya. Menggambar CFG bersimpul 1–9 dengan 11 sisi, menghitung kompleksitas siklomatik V(G) = 11 − 9 + 2 = 4, dan mendaftarkan 4 jalur independen J1–J4. Menjalankan pengujian pada PHP 8.4.8 dengan skrip yang mengambil definisi fungsi langsung dari index.php: masukan (-10.000, -1.000), (0, 0), (249.990, 24.999), (250.000, 25.000), (499.990, 49.999), dan (500.000, 50.000) seluruhnya menghasilkan status dan kelas sesuai harapan (6/6 lulus, 4/4 jalur terlewati, tidak ada jalur yang tidak dapat dijalankan, dan tidak ditemukan cacat perilaku). Keempat status melalui antarmuka juga sama persis sebelum dan sesudah ekstraksi. Menyusun laporan PDF dan Word beserta bukti eksekusi, tangkapan layar antarmuka, dan lampiran sesi chat.
