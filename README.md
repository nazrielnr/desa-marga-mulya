# Desa Marga Mulya — Situs Desa & CMS

Situs resmi **Desa Marga Mulya, Kecamatan Mauk, Kabupaten Tangerang, Banten** (kode wilayah `36.03.08.2008`, kode pos `15530`). Seluruh konten halaman publik dibaca langsung dari basis data dan dikelola melalui CMS di `/admin` — mencakup kabar, galeri, UMKM, potensi, agenda, aparatur, statistik beserta sumbernya, layanan surat, hingga kartu beranda.

## Teknologi

| Bagian | Pilihan |
| --- | --- |
| Bahasa | PHP 8.2+ (diuji pada PHP 8.5) |
| Basis data | MySQL 8 / MariaDB 10.6 (PDO) |
| Antarmuka | HTML, CSS (Tailwind CSS statis via `bin/tailwind.config.js`), dan JavaScript murni |
| Tipografi | Plus Jakarta Sans, Inter, dan Young Serif — Google Fonts |
| Pustaka eksternal | Tidak ada ketergantungan PHP (tanpa Composer); Lenis (CDN opsional untuk gulir halus) |
| Performa & gerak | Cache halaman publik 5 menit (`ETag` & `Cache-Control`), aset ber-ETag, sesi malas, serta deteksi performa perangkat/FPS (`hdPerforma`) untuk mode hemat animasi |

Foto bersumber dari dokumentasi lokal dan Wikimedia Commons berlisensi bebas (`CC0`, `CC BY`, `CC BY-SA`). Daftar lengkap penulis dan lisensi tercatat di `public/assets/foto/manifest.json`, dan kreditnya ditampilkan pada halaman publik melalui kolom `gambar_kredit` / `kredit` yang dapat disunting di CMS.

## Halaman Publik

Seluruh halaman dilengkapi pencarian global instan dan maskot interaktif persawahan (*Kuntul*).

| Jalur | Isi |
| --- | --- |
| `/` | Beranda: peta SVG luas wilayah kecamatan, ringkasan angka, kartu sektor, kabar, potensi, agenda |
| `/profil` | Sejarah, profil budaya, batas wilayah, aparatur, fasilitas umum, status Indeks Desa |
| `/informasi` | Data desa: kependudukan, angkatan kerja, pendidikan, tempat ibadah, kesehatan, pertanian, ekonomi, infrastruktur, agenda — setiap tabel mencantumkan sumbernya |
| `/layanan` | Alur dan syarat pengurusan surat |
| `/kabar` | Daftar tulisan dengan saringan kategori dan paginasi |
| `/kabar/{slug}` | Detail satu tulisan beserta tulisan terkait |
| `/potensi` | Potensi desa dan direktori UMKM (pencarian, saringan kategori, kontak WhatsApp) |
| `/galeri` | Galeri foto dengan penampil gambar |
| `/kontak` | Alamat, jam layanan, sketsa lokasi, formulir pesan warga |

CMS (`/admin`) terpisah dari daftar halaman publik.

## Memasang di Lokal

```bash
# 1. Buat basis data
sudo mysql -e "CREATE DATABASE desa_marga_mulya CHARACTER SET utf8mb4;
  CREATE USER 'desa'@'127.0.0.1' IDENTIFIED BY 'desa';
  GRANT ALL ON desa_marga_mulya.* TO 'desa'@'127.0.0.1';"

# 2. Konfigurasi
cp .env.example .env          # sesuaikan kredensial bila perlu

# 3. Pasang skema dan data awal desa
php bin/install.php

# 4. Jalankan server lokal
php -S 127.0.0.1:8123 -t public public/router.php
```

Buka <http://127.0.0.1:8123> untuk situs publik dan <http://127.0.0.1:8123/admin> untuk CMS. Untuk lingkungan server *userspace* (MariaDB + PHP workers + Cloudflare Tunnel), tersedia skrip pembantu `bin/start-server.sh`.

Akun admin bawaan:

```text
Surel : admin@margamulya.desa.id
Sandi : margamulya2026
```

Segera ganti sandi sebelum digunakan di lingkungan produksi:

```bash
php -r 'echo password_hash("sandi-baru", PASSWORD_DEFAULT), "\n";'
# lalu jalankan: UPDATE users SET password_hash = '...' WHERE email = '...';
```

## Memasang di Vercel

Repositori ini sudah siap *deploy* melalui `vercel.json`, `api/index.php`, dan `.vercelignore`. Anda hanya perlu menyiapkan akun Vercel dan satu basis data MySQL eksternal (misalnya Aiven, Railway, TiDB Cloud, atau PlanetScale).

### 1. Isi Environment Variables di Vercel

Pada **Project → Settings → Environment Variables** (untuk *Production* dan *Preview*):

| Variabel | Contoh |
| --- | --- |
| `DB_HOST` | `mysql-xxxx.aivencloud.com` |
| `DB_PORT` | `12345` |
| `DB_NAME` | `desa_marga_mulya` |
| `DB_USER` | `avnadmin` |
| `DB_PASS` | *(sandi dari penyedia)* |
| `BASE_URL` | `https://nama-proyek.vercel.app` |

Variabel lingkungan menimpa konfigurasi lokal, dan berkas `.env` / `config.local.php` dikecualikan lewat `.vercelignore` agar kredensial lokal tidak ikut terunggah.

### 2. Isi Basis Data

Dari mesin lokal, arahkan skrip instalasi ke basis data penyedia:

```bash
DB_HOST=... DB_PORT=... DB_NAME=... DB_USER=... DB_PASS=... \
  php bin/install.php --ulang
```

Alternatifnya, impor `database/schema.sql` lalu `database/seed.sql` lewat klien MySQL penyedia, kemudian buat akun admin.

### 3. Deploy

```bash
npm i -g vercel
vercel login
vercel --prod
```

Atau unggah repositori ke GitHub lalu gunakan **Import Project** di dasbor Vercel (biarkan *Build Command* dan *Output Directory* kosong).

### Catatan Serverless

| Hal | Perilaku |
| --- | --- |
| Runtime PHP | `vercel-php@0.7.4` (PHP 8.3, memenuhi syarat minimal 8.2) dengan memori 1024 MB dan batas waktu 30 detik |
| Sistem berkas | Hanya-baca. Unggahan gambar disimpan ke tabel `berkas` dan disajikan lewat rute `/berkas/{id}` |
| Sesi | Disimpan di tabel `sesi` agar sesi login CMS tetap sah di seluruh *instance* |
| Aset statis | `rewrites` mengarahkan semua permintaan ke `/api/index.php`; CSS, JS, foto, dan video disajikan lewat `sajikan_aset()` |
| Berkas lokal | `bin/` dan `database/` dikecualikan melalui `.vercelignore` |

## Struktur Berkas

```text
api/
  index.php                 titik masuk serverless (Vercel)
app/
  bootstrap.php             konfigurasi, koneksi PDO, pemuatan modul
  helpers.php               escape, URL, format angka/tanggal, sesi, CSRF, cache
  repo.php                  kueri baca untuk halaman publik
  map.php                   pembangkit peta wilayah Kecamatan Mauk (SVG)
  berkas.php                pengelolaan unggahan (disk lokal atau tabel berkas)
  aset.php                  penyaji aset statis ber-ETag lewat PHP
  admin/
    router.php              seluruh rute CMS
    sumber.php              definisi skema tipe konten CMS
    saring.php              pembersih HTML dari editor
    views/                  tampilan dasbor dan formulir CMS
  views/                    tampilan halaman publik beserta partials/
bin/
  install.php               pemasang skema, data awal, dan akun admin
  start-server.sh           skrip layanan server userspace (MariaDB, PHP, tunnel)
  tailwind.config.js        konfigurasi build Tailwind CSS statis
  tailwind.css              sumber CSS Tailwind
  tangkap.mjs               tangkapan layar otomatis lewat CDP
  uji-antarmuka.mjs         uji antarmuka publik via Chrome/CDP
  uji-cms-antarmuka.mjs     uji antarmuka CMS via Chrome/CDP
  uji-mobile.mjs            uji responsivitas mobile (375x812) via Chrome/CDP
database/
  schema.sql                struktur tabel basis data
  seed.sql                  data awal desa beserta sumber tiap angka
  tangkapan-layar/          arsip tangkapan layar halaman situs dan CMS
public/
  index.php                 pengendali depan & cache halaman publik
  router.php                router bawaan PHP CLI server
  .htaccess                 aturan tulis-ulang Apache
  assets/                   CSS, JS, foto, ikon SVG, dan video latar
  uploads/                  direktori unggahan CMS pada server disk tulis
video/                      proyek video demo Remotion + Three.js (lihat video/README.md)
```

## Isi CMS

| Menu | Yang Dikelola | Tampil di |
| --- | --- | --- |
| Kabar | Tulisan, kategori, gambar, kredit, status draf/terbit | Beranda, `/kabar`, `/kabar/{slug}` |
| Galeri | Foto, kategori, keterangan, tanggal | `/galeri` |
| UMKM | Usaha warga, kategori, kontak WhatsApp, kisaran harga | `/potensi` |
| Potensi | Komoditas unggulan dengan angka utama | Beranda, `/potensi` |
| Agenda | Kegiatan terjadwal desa | Beranda, `/informasi` |
| Aparatur | Susunan pemerintahan desa | `/profil` |
| Statistik | Seluruh angka desa, dikelompokkan per tema beserta sumber | Beranda, `/profil`, `/informasi` |
| Layanan | Jenis surat dan persyaratannya | `/layanan` |
| Halaman | Isi halaman statis (sejarah, visi misi) | `/profil` |
| Kartu | Kartu bergambar di beranda: judul, foto, kredit, tautan | Beranda |
| Pesan | Kotak masuk formulir kontak warga | CMS saja |
| Pengaturan | Identitas desa, kontak, batas wilayah, catatan data | Seluruh halaman |

Peta di beranda dibangkitkan dari grup statistik `wilayah`: 12 bidang untuk setiap desa/kelurahan di Kecamatan Mauk dengan luas bidang sebanding angka BPS. Desa Marga Mulya disorot, dan setiap bidang dapat difokuskan lewat papan ketik untuk menampilkan luas serta jumlah penduduknya.

## Catatan Data

Seluruh angka berasal dari sumber publik yang dicantumkan pada kolom `sumber` tiap baris statistik dan pada halaman `/informasi`:

| Sumber | Dipakai untuk |
| --- | --- |
| BPS Kab. Tangerang, *Kecamatan Mauk Dalam Angka 2026* (data 2025) | Luas desa, penduduk, kelompok umur, sekolah kecamatan, fasilitas ekonomi dan infrastruktur |
| BPS Kab. Tangerang, *KCDA Mauk 2012, 2020, 2023* | Luas sawah, fasilitas desa, tempat ibadah |
| DPPKB Kab. Tangerang, rekap 2023 | Angka risiko dan prevalensi stunting |
| Kecamatan Mauk (`mauk.tangerangkab.go.id`) | Kode wilayah, alamat kantor, kepala desa, masa jabatan |
| BSIP Banten / Kementan, Mei 2024 | Lahan tidur 40 ha dibuka |
| Tangerang Ekspres, Sep 2025 – Jun 2026 | Tanggul Bebulak, jagung BUMDes, bedah rumah, bantuan beras, HUT ke-42 |
| Puskesmas Mauk, Agustus 2026 | Puskesmas keliling |
| Pemkab Tangerang, September 2025 | Beasiswa SGU |

### Data yang Sengaja Tidak Ditampilkan

Beberapa indikator belum pernah dipublikasikan secara resmi untuk desa ini, sehingga ditampilkan sebagai keterangan **"belum tersedia"** alih-alih angka karangan:

- Jumlah kepala keluarga
- Rincian penggunaan lahan terkini (data BPS terakhir tahun 2011 mencatat 536 ha, sedangkan luas desa kini 614 ha)
- Jumlah penduduk menurut mata pencaharian dan jenjang pendidikan
- Batas desa per arah (yang tersedia hanya batas Kecamatan Mauk)
- Visi dan misi desa
- Panjang jalan menurut jenis permukaan

Seluruh data tersebut dapat dilengkapi kapan saja melalui CMS tanpa mengubah kode.

## Pengujian

Pastikan server lokal berjalan di `http://127.0.0.1:8123`, lalu jalankan skrip uji antarmuka berbasis Chrome/CDP:

```bash
node bin/uji-antarmuka.mjs http://127.0.0.1:8123
node bin/uji-cms-antarmuka.mjs http://127.0.0.1:8123
node bin/uji-mobile.mjs http://127.0.0.1:8123
```

## Proyek Video Demo

Direktori `video/` berisi proyek **Remotion + Three.js** untuk menghasilkan video demo situs dan CMS (dengan maskot 3D *Si Padi*). Petunjuk perekaman dan render tersedia di `video/README.md`.
