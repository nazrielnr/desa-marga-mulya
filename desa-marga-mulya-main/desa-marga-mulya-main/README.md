# Desa Marga Mulya — situs desa dan CMS

Situs **Desa Marga Mulya, Kecamatan Mauk, Kabupaten Tangerang, Banten**
(kode wilayah 36.03.08.2008, kode pos 15530). Seluruh isi halaman publik dibaca dari
basis data dan dikelola lewat CMS di `/admin` — termasuk kartu bergambar di beranda,
foto, angka statistik, dan tautan sumbernya.

## Teknologi

| Bagian | Pilihan |
| --- | --- |
| Bahasa | PHP 8.2+ (diuji pada PHP 8.5) |
| Basis data | MySQL 8 / MariaDB 10.6 |
| Antarmuka | HTML, CSS, dan JavaScript tanpa kerangka kerja |
| Huruf | Archivo (judul dan label), Newsreader (teks bacaan) — Google Fonts |
| Ketergantungan PHP | Tidak ada (tanpa Composer) |

Tidak ada pustaka pihak ketiga selain Google Fonts.

Foto berasal dari Wikimedia Commons dengan lisensi bebas (CC0, CC BY, CC BY-SA).
Daftar lengkap beserta penulis dan lisensi ada di `public/assets/foto/manifest.json`,
dan kreditnya ditampilkan di halaman publik melalui kolom `gambar_kredit` / `kredit`
yang dapat disunting di CMS. Hanya dua foto yang benar-benar berlokasi di desa ini —
kantor desa dan kantor kecamatan; sisanya foto suasana dan diberi label "Foto ilustrasi"
agar tidak diklaim sebagai dokumentasi peristiwa.

## Halaman publik (7 dari batas 10)

| Jalur | Isi |
| --- | --- |
| `/` | Beranda: peta luas wilayah kecamatan, ringkasan angka, kartu sektor, kabar, potensi, agenda |
| `/profil` | Sejarah, batas wilayah, aparatur, fasilitas umum, status Indeks Desa |
| `/informasi` | Data desa: kependudukan, angkatan kerja, pendidikan, tempat ibadah, kesehatan, pertanian, ekonomi, infrastruktur, agenda — setiap tabel mencantumkan sumbernya |
| `/layanan` | Alur dan syarat pengurusan surat |
| `/kabar` | Daftar tulisan dengan saringan kategori dan paginasi |
| `/kabar/{slug}` | Satu tulisan |
| `/potensi` | Potensi desa dan daftar UMKM |
| `/galeri` | Galeri foto dengan penampil gambar |
| `/kontak` | Alamat, jam layanan, sketsa lokasi, formulir pesan |

CMS (`/admin`) tidak dihitung dalam batas halaman publik.

## Memasang di lokal

```bash
# 1. Basis data
sudo mysql -e "CREATE DATABASE desa_marga_mulya CHARACTER SET utf8mb4;
  CREATE USER 'desa'@'127.0.0.1' IDENTIFIED BY 'desa';
  GRANT ALL ON desa_marga_mulya.* TO 'desa'@'127.0.0.1';"

# 2. Konfigurasi
cp .env.example .env          # sesuaikan bila perlu

# 3. Skema dan data desa
php bin/install.php

# 4. Jalankan
php -S 127.0.0.1:8123 -t public public/router.php
```

Buka <http://127.0.0.1:8123>. CMS di <http://127.0.0.1:8123/admin>.

Akun bawaan:

```
Surel : admin@margamulya.desa.id
Sandi : margamulya2026
```

Ganti sandi sebelum dipakai di lingkungan nyata:

```bash
php -r 'echo password_hash("sandi-baru", PASSWORD_DEFAULT), "\n";'
# lalu: UPDATE users SET password_hash = '...' WHERE email = '...';
```

## Memasang di Vercel

Repositori ini sudah siap deploy: `vercel.json`, `api/index.php`, dan `.vercelignore`
sudah ada. Dua hal harus disiapkan sendiri karena tidak disediakan Vercel:
akun Vercel, dan satu basis data MySQL.

### 1. Siapkan MySQL eksternal

Vercel tidak menyediakan MySQL. Pilihan gratis yang umum: Aiven, Railway, TiDB
Cloud, atau PlanetScale. Setelah dibuat, catat host, port, nama basis data, user,
dan sandi.

### 2. Isi environment variables di Vercel

Project → Settings → Environment Variables (untuk Production dan Preview):

| Variabel | Contoh |
| --- | --- |
| `DB_HOST` | `mysql-xxxx.aivencloud.com` |
| `DB_PORT` | `12345` |
| `DB_NAME` | `desa_marga_mulya` |
| `DB_USER` | `avnadmin` |
| `DB_PASS` | (sandi dari penyedia) |
| `BASE_URL` | `https://nama-proyek.vercel.app` |

Variabel lingkungan menang atas `config.local.php`, dan berkas itu juga
dikecualikan lewat `.vercelignore`, sehingga kredensial lokal tidak ikut terunggah.

### 3. Isi basis data

Dari mesin lokal, arahkan ke basis data penyedia lalu pasang skema dan datanya:

```bash
DB_HOST=... DB_PORT=... DB_NAME=... DB_USER=... DB_PASS=... \
  php bin/install.php --ulang
```

Atau impor `database/schema.sql` lalu `database/seed.sql` lewat klien MySQL
penyedia, kemudian buat akun admin.

### 4. Deploy

```bash
npm i -g vercel
vercel login
vercel --prod
```

Tanpa CLI: unggah repositori ke GitHub, lalu Import Project di dashboard Vercel.
Tidak perlu build command maupun output directory — biarkan kosong.

### Catatan serverless

| Hal | Perilaku |
| --- | --- |
| Versi PHP | `vercel-php@0.7.4` = PHP 8.3, memenuhi syarat minimal 8.2. `vercel-php@0.9.0` (PHP 8.5) juga tersedia bila ingin versi terbaru |
| Sistem berkas | Hanya-baca. Unggahan gambar disimpan ke tabel `berkas` dan disajikan lewat rute `/berkas/{id}` |
| Sesi | Disimpan di tabel `sesi`, bukan berkas, agar login CMS tetap sah saat permintaan dilayani instance berbeda |
| Aset statis | `rewrites` mengarahkan semua permintaan ke fungsi PHP; CSS, JS, dan foto disajikan lewat `sajikan_aset()` |
| Pemasangan | `bin/` dan `database/` tidak diunggah; keduanya hanya dipakai dari mesin lokal |

Batas gratis Vercel untuk fungsi cukup untuk situs ini (memori 1024 MB,
durasi 30 detik per permintaan).

## Struktur berkas

```
api/index.php          titik masuk serverless (Vercel)
app/
  bootstrap.php        konfigurasi, koneksi PDO, pemuatan modul
  helpers.php          escape, URL, format angka dan tanggal, sesi, CSRF
  repo.php             kueri baca untuk halaman publik
  map.php              pembangkit peta penggunaan lahan (SVG)
  berkas.php           unggahan: disk atau tabel berkas
  aset.php             penyaji aset statis lewat PHP
  admin/
    router.php         seluruh rute CMS
    sumber.php         definisi tipe konten (satu sumber untuk daftar + formulir)
    saring.php         pembersih HTML dari editor
    views/             tampilan CMS
  views/               tampilan publik
bin/
  install.php          pasang skema + data + akun admin
  tangkap.mjs          tangkap layar lewat CDP (pengembangan)
  uji-antarmuka.mjs    uji interaksi antarmuka (pengembangan)
database/
  schema.sql           struktur tabel
  seed.sql             data desa beserta sumber tiap angka
public/
  index.php            pengendali depan
  router.php           router server bawaan PHP
  .htaccess            aturan tulis-ulang Apache
  assets/              CSS, JS, gambar
  uploads/             unggahan CMS (server dengan disk tulis)
```

## Isi CMS

| Menu | Yang dikelola | Tampil di |
| --- | --- | --- |
| Kabar | Tulisan, kategori, gambar, status draf/terbit | Beranda, `/kabar`, `/kabar/{slug}` |
| Galeri | Foto, kategori, tanggal | `/galeri` |
| UMKM | Usaha warga, kontak WhatsApp, harga | `/potensi` |
| Potensi | Komoditas unggulan dengan angka utama | Beranda, `/potensi` |
| Agenda | Kegiatan terjadwal | Beranda, `/informasi` |
| Aparatur | Susunan pemerintahan | `/profil` |
| Statistik | Seluruh angka desa, dikelompokkan per tema | Beranda, `/profil`, `/informasi` |
| Layanan | Jenis surat dan persyaratannya | `/layanan` |
| Halaman | Isi halaman statis (sejarah, visi misi) | `/profil` |
| Kartu | Kartu bergambar di beranda: judul, foto, kredit, tautan | Beranda |
| Pesan | Kotak masuk formulir kontak | CMS saja |
| Pengaturan | Identitas desa, kontak, batas wilayah, catatan data | Seluruh halaman |

Peta di beranda dibangkitkan dari grup statistik `wilayah`: 12 bidang, satu per
desa/kelurahan di Kecamatan Mauk, dengan luas bidang sebanding angka BPS. Desa yang
sedang dibuka disorot, dan setiap bidang bisa difokuskan dengan keyboard untuk
menampilkan luas serta jumlah penduduknya.

## Catatan data

Seluruh angka berasal dari sumber publik yang dicantumkan pada kolom `sumber`
tiap baris statistik dan pada halaman "Asal angka di halaman ini" di `/informasi`.
Sumber utama:

| Sumber | Dipakai untuk |
| --- | --- |
| BPS, *Kecamatan Mauk Dalam Angka 2026* (rilis 28 Sep 2026, data 2025) | Luas desa, penduduk, kepadatan, RW/RT, kelompok umur, sekolah, sarana ekonomi, infrastruktur |
| BPS, *Kecamatan Mauk Dalam Angka 2023* dan *2020* | Tempat ibadah (2021), fasilitas desa dan lahan sawah (2017) |
| BPS, *Kecamatan Mauk Dalam Angka 2012* | Ketinggian dan kantor desa (2010/2011) |
| Kemendesa, Indeks Desa 2025 | Status dan skor IDM |
| DPPKB Kab. Tangerang, rekap 2023 | Angka stunting |
| BSIP Banten, 15 Mei 2024 | Pembukaan lahan tidur dan panen raya padi |
| Tangerang Ekspres, 2025–2026 | BUMDes dan jagung Bulog, TPT swadaya, bedah rumah, HUT desa |
| Puskesmas Mauk, Agustus 2026 | Puskesmas keliling |
| Pemkab Tangerang, September 2025 | Beasiswa SGU |

### Yang sengaja tidak ditampilkan

Beberapa data tidak pernah dipublikasikan untuk desa ini, sehingga halaman
menampilkannya sebagai keterangan "belum tersedia", bukan angka karangan:

- jumlah kepala keluarga,
- rincian penggunaan lahan terkini (BPS terakhir 2011 dengan total 536 ha, sedangkan
  luas desa sekarang 614 ha),
- jumlah penduduk menurut mata pencaharian dan jenjang pendidikan,
- batas desa per arah (yang tersedia hanya batas Kecamatan Mauk),
- visi dan misi desa,
- panjang jalan menurut jenis permukaan.

Data tersebut dapat dilengkapi kapan saja lewat CMS tanpa mengubah kode.

## Pemeriksaan

```bash
node bin/uji-antarmuka.mjs http://127.0.0.1:8123
```

Menguji peta (fokus keyboard dan keterangan petak), menu ponsel, penampil galeri,
akordeon layanan, atribut formulir, dan tampilan peta tanpa JavaScript.
