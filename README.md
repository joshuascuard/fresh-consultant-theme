# Fresh Consultant – Tema WordPress

Tema WordPress custom untuk **PT Fresh Galang Mandiri (Fresh Consultant)**, dibuat dari tiga desain halaman: **Daftar Pelatihan**, **Detail Pelatihan**, dan **Pendaftaran Pelatihan**.

## Fitur

- Header dengan menu navigasi (termasuk submenu "Pelatihan"), tombol pencarian, tombol "Hubungi Kami", dan menu hamburger di tablet/ponsel.
- **Halaman Program Pelatihan** (`/pelatihan/`): hero, pencarian, filter (Kategori, Metode, Sertifikasi, Lokasi, Urutkan), bagian *Sertifikasi* dan *Non Sertifikasi* masing-masing dengan paginasi sendiri.
- **Halaman detail pelatihan**: hero, lencana sertifikasi, bilah info (tanggal, metode, lokasi), tab dengan scrollspy, akordeon modul, persyaratan, fasilitas, training method, tabel jadwal, formulir pendaftaran di samping, dan rekomendasi pelatihan terkait.
- **Halaman Pendaftaran Pelatihan**: formulir 3 langkah dengan indikator progres.
- Validasi formulir di browser dan di server, pengiriman tanpa reload (AJAX), notifikasi berhasil/gagal, dan cadangan tanpa JavaScript.
- Data pendaftaran tersimpan di dashboard (menu **Pendaftaran Masuk**) dan dikirim lewat email ke admin.
- Footer dengan info perusahaan, sertifikasi, kontak, dan media sosial (diatur lewat Customizer).
- Responsif untuk desktop, tablet, dan ponsel. Menghormati pengaturan "kurangi animasi" pada perangkat.

## Persyaratan sistem

- WordPress 6.3 atau lebih baru
- PHP 7.4 atau lebih baru
- Tidak memerlukan plugin tambahan
- Koneksi internet pengunjung untuk memuat font Google (Inter dan Montserrat)

## Instalasi

1. Unduh `fresh-consultant.zip`.
2. Di dashboard WordPress buka **Tampilan → Tema → Tambah Baru → Unggah Tema**.
3. Pilih ZIP, klik **Pasang Sekarang**, lalu **Aktifkan**.

Saat diaktifkan, tema otomatis membuat halaman **Pendaftaran Pelatihan** (`/pendaftaran-pelatihan/`) dan memperbarui permalink. Bila alamat `/pelatihan/` memberi "tidak ditemukan", buka **Pengaturan → Permalink** lalu klik **Simpan Perubahan**.

## Mengatur menu dan halaman

1. **Tampilan → Menu**: buat menu, centang lokasi *Menu Utama* dan/atau *Menu Footer (Navigasi)*. Tanpa pengaturan ini tema memakai menu cadangan bawaan.
2. Halaman yang belum ada (Tentang Kami, Artikel, Aktivitas, Kontak) harus Anda buat sendiri. Desainnya belum diberikan, jadi tampil memakai template standar.
3. **Beranda**: sementara `front-page.php` menampilkan komponen yang sama dengan halaman Program Pelatihan. Desain Beranda tidak ada pada materi yang diberikan.

## Mengganti gambar, teks, dan konten

- **Pelatihan**: menu **Pelatihan → Tambah Pelatihan**. Judul = judul pelatihan, editor utama = "Tentang Pelatihan", *Featured image* = foto kartu dan hero. Kotak **Detail Pelatihan** berisi metode, kota, tanggal, centang sertifikasi, dan teks lencana. Kotak **Konten Halaman Detail** berisi modul (baris berawalan `#` = judul kelompok), persyaratan, fasilitas, training method, dan jadwal (`tanggal | tempat | kota`). Pilih **Kategori Pelatihan** di panel samping.
- **Nama perusahaan, alamat, telepon, email, tautan tombol Hubungi Kami, email penerima formulir, hak cipta, dan media sosial**: **Tampilan → Sesuaikan → Info Perusahaan**.
- **Logo**: bisa diganti di Customizer (*Identitas Situs → Logo*), atau timpa `assets/images/logo.png` dan `logo-footer.png`.
- **Gambar tetap** ada di `assets/images/`: `hero-program.jpg`, `pelatihan-hero.jpg` (gambar cadangan kartu/hero detail), `pendaftaran-pekerja.jpg`, `alpk3.png`, `iso-9001.png`, `iso-45001.png`. Timpa dengan nama yang sama.
- **Warna dan font**: variabel di bagian atas `assets/css/main.css` (`:root`).

> **Penting:** semua gambar di `assets/images/` dipotong dari screenshot desain, jadi resolusinya terbatas dan hero Program Pelatihan sudah dibersihkan dari teks secara otomatis (bisa terlihat sedikit halus). Ganti dengan file asli dari desainer sebelum produksi.

## Cara menggunakan fitur

- **Filter daftar**: memilih opsi langsung menerapkan filter. Kolom pencarian dan tombol *Cari Pelatihan* mencari judul dan isi. "Sertifikasi" menampilkan hanya satu bagian.
- **Formulir 3 langkah**: *Selanjutnya* memeriksa kolom wajib langkah itu. Kolom salah ditandai merah beserta pesannya. Setelah kirim, muncul notifikasi dan formulir kembali ke langkah 1.
- **Melihat pendaftaran**: menu **Pendaftaran Masuk** di dashboard. Email notifikasi dikirim lewat `wp_mail()`. Agar email andal, pasang plugin SMTP di hosting Anda.
- **Keamanan formulir**: nonce, kolom jebakan (honeypot), batas 5 kiriman per jam per IP, sanitasi dan validasi di server, serta *escaping* saat menampilkan data.

## Teknologi

PHP (template dan hook WordPress), HTML5, CSS3 (CSS custom, tanpa framework), JavaScript vanila (tanpa jQuery), custom post type `pelatihan` dan `fc_pendaftaran`, taksonomi `kategori_pelatihan`, Customizer, font Inter dan Montserrat.

## Struktur file

```
fresh-consultant/
├── style.css, functions.php, screenshot.png
├── header.php, footer.php, index.php, page.php, single.php, 404.php
├── front-page.php, archive-pelatihan.php, taxonomy-kategori_pelatihan.php
├── single-pelatihan.php, page-pendaftaran.php
├── template-parts/   (card-pelatihan, listing, form-detail)
├── inc/              (icons, helpers, post-types, meta-boxes, forms, listing, customizer)
└── assets/ (css/main.css, js/main.js, images/)
```

## Catatan asumsi dan perbedaan dari desain

1. **Langkah 2 dan 3 pendaftaran tidak ada di desain.** Desain hanya menampilkan langkah 1. Langkah 2 (*Data Kontak*) dan 3 (*Konfirmasi*) adalah rancangan saya sendiri. Sesuaikan dengan kebutuhan sebenarnya.
2. **Beranda tidak ada di desain** (lihat di atas).
3. **Salah ketik pada desain diperbaiki**: "Lengkapi date" → "Lengkapi data", "Masukan" → "Masukkan", "peruhaaan" → "perusahaan". Ubah di `page-pendaftaran.php` bila ingin persis.
4. Menu dropdown "Pelatihan", efek hover, animasi saat halaman dibuka, dan notifikasi adalah interpretasi dari instruksi; desain statis tidak menunjukkannya.
5. Tautan media sosial kosong sampai diisi di Customizer.

## Pengujian yang sudah dilakukan (dan yang belum)

Dilakukan oleh AI di lingkungan sandbox, **bukan** di server produksi:

- Pemeriksaan sintaks semua file PHP (`php -l`, PHP 8.3) dan JavaScript (`node --check`): tanpa error.
- Tema dipasang di WordPress versi pengembangan (7.3-alpha dari GitHub) dengan database SQLite dan PHP 8.3. Tema dikenali dan dapat diaktifkan; halaman Beranda, Daftar Pelatihan, Detail Pelatihan, dan Pendaftaran memberi status 200 dan log debug WordPress tidak mencatat error dari tema.
- Chromium headless (Playwright) pada lebar 1440, 820, dan 390 piksel: tanpa error JavaScript, tanpa scroll horizontal, tampilan dibandingkan dengan desain secara visual.
- Diuji berfungsi: menu hamburger, tombol pencarian, filter, paginasi, pencarian, tab dan scrollspy, akordeon, validasi formulir, langkah 1–3, pengiriman AJAX, penyimpanan data, penolakan nonce salah, dan honeypot.

**Belum diuji**: MySQL/MariaDB, hosting nyata, WordPress rilis stabil 6.x, pengiriman email sungguhan (di sandbox tidak ada mail server), Safari/Firefox/Edge, perangkat fisik, uji aksesibilitas dengan pembaca layar, serta performa (PageSpeed). Lakukan sendiri sebelum dikumpulkan.

## Penggunaan AI dan Kontribusi Pengembang

### AI yang digunakan
**Claude (Anthropic)**, melalui antarmuka chat claude.ai, dalam satu sesi percakapan.

### Bagian yang dikerjakan AI
- Menganalisis tiga gambar desain yang saya unggah, lalu menentukan struktur tema, warna, tipografi, dan tata letak.
- Menulis seluruh kode: template PHP, hook dan fungsi WordPress, CPT dan taksonomi, meta box, pemrosesan formulir, CSS, dan JavaScript.
- Memotong aset (logo, foto, lencana) dari screenshot desain dan membersihkan teks pada foto hero.
- Menyusun data contoh di instalasi WordPress sementara, menjalankan pengujian otomatis di browser headless, memperbaiki masalah yang ditemukan (potongan aset yang salah koordinat, tata letak mobile, default dropdown urutan, URL filter), dan menulis README ini.

### Cara AI digunakan
Saya memberi instruksi tertulis (brief) dan tiga screenshot desain. AI menghasilkan file tema lengkap, menjalankannya di lingkungan sandbox, mengambil screenshot, membandingkannya dengan desain, lalu memperbaiki. Tidak ada kode yang disalin dari tema pihak ketiga yang saya ketahui; ikon adalah SVG yang ditulis ulang.

### Bagian yang saya kerjakan dan perbaiki sendiri
*Bagian ini sengaja belum diisi.* Isi hanya dengan pekerjaan yang benar-benar Anda lakukan, tanpa mengarang. Contoh format:

- [ ] (tulis di sini, mis. "Mengganti gambar hero dengan file asli dari desainer")
- [ ] (perubahan pada kode hasil AI, beserta alasannya)

### Proses pengujian mandiri
*Belum diisi.* Catat pengujian yang Anda lakukan sendiri (perangkat, browser, hosting, tanggal) setelah benar-benar dilakukan.

### Daftar pekerjaan yang perlu Anda periksa, pahami, dan selesaikan sebelum dikumpulkan

- [ ] Baca dan pahami alur kode inti: `functions.php`, `inc/forms.php` (keamanan formulir), `inc/listing.php` (query dan filter), `template-parts/listing.php`, dan `assets/js/main.js`. Anda harus bisa menjelaskannya.
- [ ] Pasang di WordPress Anda sendiri (lokal atau hosting) dan coba semua halaman dan formulir.
- [ ] Uji di perangkat dan browser nyata; periksa konsol browser dan log error PHP.
- [ ] Ganti gambar placeholder dengan aset asli; cek kecocokan dengan desain di Figma/Drive.
- [ ] Putuskan langkah 2 dan 3 pendaftaran dengan dosen/klien; rancang Beranda bila diperlukan.
- [ ] Isi Customizer (kontak, email penerima formulir, media sosial) dan buat menu serta halaman yang kurang.
- [ ] Uji pengiriman email nyata (pasang plugin SMTP bila perlu).
- [ ] Lengkapi dua bagian kosong di atas dengan kontribusi dan pengujian Anda yang sebenarnya.

## Mengunggah ke GitHub

Saya tidak punya akses ke akun GitHub Anda, jadi repository dibuat sendiri:

1. Buat repository kosong di github.com (mis. `fresh-consultant-theme`). Pilih **Public** bila diminta publik.
2. Di komputer Anda, ekstrak `fresh-consultant-repo.zip`, lalu di folder hasilnya jalankan:
   ```bash
   git init
   git add .
   git commit -m "Initial commit: tema Fresh Consultant (kode awal dibuat dengan bantuan Claude)"
   git branch -M main
   git remote add origin https://github.com/USERNAME/fresh-consultant-theme.git
   git push -u origin main
   ```
3. **Buat commit berikutnya hanya saat Anda benar-benar mengerjakan sesuatu**, sehingga riwayat jujur. Contoh pesan: `Ganti gambar hero dengan aset asli`, `Perbaiki teks langkah 2 formulir`, `Uji di hosting dan perbaiki bug X`, `Lengkapi dokumentasi AI dan kontribusi`. Jangan membuat commit palsu atau mengubah tanggal commit.
4. Pastikan visibilitas repository sesuai ketentuan, lalu kirim tautannya.

## Lisensi

GNU General Public License v2 atau lebih baru (sesuai ketentuan tema WordPress). Font Inter dan Montserrat berlisensi SIL OFL.
