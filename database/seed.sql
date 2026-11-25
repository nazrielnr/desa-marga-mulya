-- Data Desa Marga Mulya, Kecamatan Mauk, Kabupaten Tangerang, Banten.
--
-- Seluruh angka di bawah diambil dari sumber publik yang dicantumkan pada
-- kolom `sumber` atau `catatan`. Tidak ada angka yang dikarang: bila satu
-- data tidak dipublikasikan, barisnya tidak dibuat dan halaman menampilkan
-- keterangan bahwa data tersebut belum tersedia.
--
-- Sumber utama:
--   BPS Kab. Tangerang, Kecamatan Mauk Dalam Angka 2026 (rilis 28 Sep 2026,
--   data 2025) — tangerangkab.bps.go.id
--   BPS Kab. Tangerang, Kecamatan Mauk Dalam Angka 2020 & 2023 (data 2017/2021)
--   Kecamatan Mauk, Profil Wilayah Desa — mauk.tangerangkab.go.id
--   DPPKB Kab. Tangerang, rekap stunting 2023

USE desa_marga_mulya;

INSERT INTO pengaturan (kunci, nilai, keterangan) VALUES
('nama_desa',      'Desa Marga Mulya', 'Nama desa'),
('kecamatan',      'Mauk', 'Kecamatan'),
('kabupaten',      'Tangerang', 'Kabupaten'),
('provinsi',       'Banten', 'Provinsi'),
('alamat',         'Jalan Raya Tanjung Kait, Kampung Bebulak RT 003/RW 003', 'Alamat kantor desa'),
('kode_pos',       '15530', 'Kode pos'),
('telepon',        '', 'Telepon kantor (belum dipublikasikan)'),
('whatsapp',       '', 'Nomor WhatsApp (belum dipublikasikan)'),
('email',          'margamulya31@gmail.com', 'Surel resmi'),
('instagram',      'pemdes_margamulya', 'Akun Instagram resmi'),
('situs_resmi',    'margamulya-mauk.desa.id', 'Situs resmi desa'),
('jam_layanan',    'Senin–Jumat, jam kerja', 'Jam pelayanan (konfirmasi ke kantor desa)'),
('luas_wilayah',   '614', 'Luas wilayah (ha)'),
('luas_km2',       '6,14', 'Luas wilayah (km persegi)'),
('luas_kecamatan', '44,94', 'Luas Kecamatan Mauk (km persegi)'),
('jumlah_rw',      '6', 'Jumlah RW'),
('jumlah_rt',      '25', 'Jumlah RT'),
('ketinggian',     '2', 'Ketinggian (m dpl)'),
('jarak_kecamatan','4', 'Jarak ke ibu kota kecamatan (km)'),
('jarak_kabupaten','32', 'Jarak ke ibu kota kabupaten (km)'),
('koordinat',      '-6.0345, 106.5258', 'Koordinat kantor desa'),
('idm_status',     'MAJU', 'Status Indeks Desa 2025'),
('idm_skor',       '77,01', 'Skor Indeks Desa 2025'),
('kode_wilayah',   '36.03.08.2008', 'Kode wilayah administrasi'),
('tahun_data',     '2025', 'Tahun data desa'),
('peta_skala',     '1 : 25.000', 'Skala peta wilayah'),
('kepala_desa',    'Abu Bakar', 'Kepala desa menjabat'),
('masa_jabatan',   'sejak 2015', 'Sejak menjabat'),
('tahun_berdiri',  '1983', 'Tahun pemekaran dari Desa Ketapang'),
('batas_utara',    '', 'Batas utara desa (belum dipublikasikan)'),
('batas_timur',    '', 'Batas timur desa (belum dipublikasikan)'),
('batas_selatan',  '', 'Batas selatan desa (belum dipublikasikan)'),
('batas_barat',    '', 'Batas barat desa (belum dipublikasikan)'),
('batas_kecamatan_utara',   'Laut Jawa', 'Batas utara Kecamatan Mauk'),
('batas_kecamatan_timur',   'Kecamatan Sukadiri', 'Batas timur Kecamatan Mauk'),
('batas_kecamatan_selatan', 'Kecamatan Rajeg', 'Batas selatan Kecamatan Mauk'),
('batas_kecamatan_barat',   'Kecamatan Kemiri', 'Batas barat Kecamatan Mauk'),
('catatan_batas',  'Batas desa per arah belum dipublikasikan dalam dokumen resmi. Yang tersedia adalah batas Kecamatan Mauk; rincian batas desa dapat diminta ke kantor desa.', 'Catatan batas wilayah'),
('catatan_kependudukan', 'Angka bersumber dari Dinas Kependudukan dan Pencatatan Sipil Kabupaten Tangerang, dirilis BPS pada Kecamatan Mauk Dalam Angka 2026 (data 2025). Jumlah kepala keluarga resmi belum dipublikasikan; yang tersedia hanya 2.557 keluarga pengguna listrik PLN pada 2021.', 'Catatan kependudukan'),
('catatan_umur', 'Kelompok umur hanya tersedia pada skala kecamatan. Angka di bawah mencakup seluruh 96.883 jiwa penduduk Kecamatan Mauk, bukan desa saja.', 'Catatan kelompok umur'),
('catatan_pekerjaan', 'Publikasi BPS tidak memuat tabel mata pencaharian per desa maupun per kecamatan. Kajian akademik menyebut mayoritas warga bekerja pada sektor musiman, industri manufaktur, dan perikanan, tanpa angka. Pendataan pekerjaan sedang dilakukan kantor desa.', 'Catatan angkatan kerja'),
('catatan_pendidikan', 'Angka murid dan sekolah di bawah bersumber dari Dapodik dan EMIS melalui BPS, pada skala kecamatan. Data sekolah tingkat desa terakhir dipublikasikan untuk tahun 2017.', 'Catatan pendidikan'),
('catatan_kesehatan', 'Fasilitas kesehatan tingkat desa bersumber dari Pendataan Potensi Desa 2017; angka stunting dari rekap DPPKB Kabupaten Tangerang 2023. Puskesmas Mauk berada di Kecamatan Mauk dengan layanan keliling ke desa.', 'Catatan kesehatan'),
('catatan_pertanian', 'Luas dan produksi padi tersedia pada skala kecamatan (2017). Untuk desa, yang terdokumentasi adalah program pembukaan lahan tidur seluas 40 hektare dan budidaya jagung hibrida BUMDes.', 'Catatan pertanian'),
('catatan_ekonomi', 'Sarana perdagangan dan koperasi bersumber dari Pendataan Potensi Desa 2025 pada skala kecamatan. BUMDes Cipta Mulya Bersih adalah badan usaha desa yang terdokumentasi.', 'Catatan ekonomi'),
('catatan_infrastruktur', 'BPS mencatat seluruh desa di Kecamatan Mauk sudah dialiri listrik pemerintah untuk penerangan jalan dan memakai LPG 3 kg sebagai bahan bakar utama. Panjang jalan menurut jenis permukaan tidak dipublikasikan.', 'Catatan infrastruktur'),
('catatan_aparatur', 'Susunan aparatur bersumber dari situs resmi desa (arsip Maret 2025). Jenjang pendidikan dan riwayat jabatan belum dipublikasikan; kantor desa dapat melengkapinya melalui CMS.', 'Catatan aparatur'),
('musim_label',    'Musim tanam padi 2026/2027', 'Label musim tanam'),
('musim_tahap',    '2', 'Tahap berjalan: 1 tanam, 2 rawat, 3 panen'),
('musim_catatan',  'Lahan sawah Marga Mulya sebagian berupa tadah hujan dan memerlukan pompanisasi. Panen raya program Smartfarm Academy berlangsung Mei.', 'Catatan musim'),
('sambutan_judul', 'Lahan yang tidur, kami bangunkan lagi', 'Judul sambutan kepala desa'),
('sambutan_isi',   'Marga Mulya baru berdiri sebagai desa sendiri pada 28 September 1983, hasil pemekaran dari Desa Ketapang. Sejak itu wilayah ini hidup dari sawah tadah hujan, kebun, dan kerja bersama warga. Dalam beberapa tahun terakhir lahan yang lama terbengkalai mulai dibuka kembali, dan hasil jagung desa kini diserap Bulog. Situs ini kami sediakan supaya warga bisa membaca data desa, syarat surat, dan kabar terbaru tanpa harus menunggu jam layanan kantor.', 'Sambutan kepala desa'),
('visi',           '', 'Visi desa (belum dipublikasikan)'),
('misi',           '', 'Misi desa (belum dipublikasikan)');

INSERT INTO halaman (slug, judul, isi) VALUES
('sejarah', 'Sejarah Desa', '<p>Desa Marga Mulya dimekarkan dari Desa Ketapang pada <strong>28 September 1983</strong>. Sejak itu desa berdiri sebagai wilayah administratif sendiri di Kecamatan Mauk, Kabupaten Tangerang.</p><p>Peringatan hari jadi pertama baru digelar pada 2025, tepat HUT ke-42. Rangkaiannya berupa pawai tumpeng hasil bumi, tasyakuran, penghargaan kepada tiga mantan kepala desa, dan pertunjukan wayang golek. Kepala Desa Abu Bakar menyebut acara itu sebagai upaya menghidupkan kembali tradisi sedekah bumi, dengan biaya dari anggaran bersama warga, bukan APBDes.</p><p>Tiga mantan kepala desa yang dihargai pada peringatan tersebut: Masdik (1984–1992), Suhaemi E (1993–2002 dan 2008–2014), serta Tasudin S (2002–2008).</p><p>Sumber: Tangerang Ekspres, 28 September 2025.</p>'),
('wilayah', 'Wilayah dan Lahan', '<p>Desa Marga Mulya seluas <strong>6,14 kilometer persegi</strong> atau 614 hektare, sekitar 13,66 persen dari luas Kecamatan Mauk. Wilayahnya berada di dataran rendah, sekitar 2 meter di atas permukaan laut.</p><p>Pada 2011, BPS mencatat penggunaan lahan desa terdiri dari 288 hektare sawah, 166 hektare kebun atau tegal, dan 82 hektare non-pertanian, dengan total 536 hektare. Angka luas desa kemudian diperbarui menjadi 614 hektare pada publikasi 2025/2026, sehingga rincian penggunaan lahan lama tidak lagi berjumlah sama dengan luas wilayah terkini.</p><p>Situs ini menampilkan angka yang paling baru dan tidak menyusun ulang rincian lama agar tidak menimbulkan angka yang tidak bersumber. Rincian penggunaan lahan terkini dapat diminta ke kantor desa.</p><p>Sumber: BPS, Kecamatan Mauk Dalam Angka 2012, 2025, dan 2026.</p>');

INSERT INTO aparatur (nama, jabatan, jenis_kelamin, pendidikan, status, urutan) VALUES
('Abu Bakar', 'Kepala Desa', 'L', '', 'Aktif', 1),
('Faisal Yusuf', 'Sekretaris Desa', 'L', '', 'Aktif', 2),
('Mulyanto', 'Kaur Tata Usaha dan Umum', 'L', '', 'Aktif', 3),
('Andi', 'Kaur Keuangan', 'L', '', 'Aktif', 4),
('Supendi', 'Kaur Perencanaan', 'L', '', 'Aktif', 5),
('Joko', 'Kasi Pemerintahan', 'L', '', 'Aktif', 6),
('Abdul Syafei', 'Kasi Kesejahteraan', 'L', '', 'Aktif', 7),
('H. Dedi Mulyadi', 'Kasi Pelayanan', 'L', '', 'Aktif', 8);

-- Peta wilayah: luas 12 desa/kelurahan Kecamatan Mauk (km2).
-- Kolom catatan memuat jumlah penduduk desa, dipakai pada keterangan petak.
INSERT INTO statistik (grup, label, nilai, satuan, catatan, sumber, urutan) VALUES
('wilayah', 'Mauk Barat',          6.88, 'km²', '7.211 jiwa', 'BPS, KCDA Mauk 2026, Tabel 1.1 dan 3.1', 1),
('wilayah', 'Marga Mulya',         6.14, 'km²', '8.619 jiwa', 'BPS, KCDA Mauk 2026, Tabel 1.1 dan 3.1', 2),
('wilayah', 'Ketapang',            4.77, 'km²', '7.473 jiwa', 'BPS, KCDA Mauk 2026, Tabel 1.1 dan 3.1', 3),
('wilayah', 'Tegal Kunir Kidul',   4.15, 'km²', '10.629 jiwa', 'BPS, KCDA Mauk 2026, Tabel 1.1 dan 3.1', 4),
('wilayah', 'Tanjung Anom',        3.89, 'km²', '9.209 jiwa', 'BPS, KCDA Mauk 2026, Tabel 1.1 dan 3.1', 5),
('wilayah', 'Gunung Sari',         3.83, 'km²', '5.062 jiwa', 'BPS, KCDA Mauk 2026, Tabel 1.1 dan 3.1', 6),
('wilayah', 'Tegal Kunir Lor',     3.69, 'km²', '8.932 jiwa', 'BPS, KCDA Mauk 2026, Tabel 1.1 dan 3.1', 7),
('wilayah', 'Kedung Dalem',        3.38, 'km²', '9.207 jiwa', 'BPS, KCDA Mauk 2026, Tabel 1.1 dan 3.1', 8),
('wilayah', 'Sasak',               2.75, 'km²', '6.505 jiwa', 'BPS, KCDA Mauk 2026, Tabel 1.1 dan 3.1', 9),
('wilayah', 'Jati Waringin',       2.42, 'km²', '9.251 jiwa', 'BPS, KCDA Mauk 2026, Tabel 1.1 dan 3.1', 10),
('wilayah', 'Mauk Timur',          1.95, 'km²', '6.183 jiwa', 'BPS, KCDA Mauk 2026, Tabel 1.1 dan 3.1', 11),
('wilayah', 'Banyu Asih',          1.11, 'km²', '8.602 jiwa', 'BPS, KCDA Mauk 2026, Tabel 1.1 dan 3.1', 12);

-- Kependudukan Desa Marga Mulya, 2025.
INSERT INTO statistik (grup, label, nilai, satuan, catatan, sumber, urutan) VALUES
('penduduk', 'Penduduk laki-laki',   4424, 'jiwa', '', 'BPS, KCDA Mauk 2026, Tabel 3.1', 1),
('penduduk', 'Penduduk perempuan',   4195, 'jiwa', '', 'BPS, KCDA Mauk 2026, Tabel 3.1', 2),
('penduduk', 'Kepadatan penduduk',   1376.17, 'jiwa/km²', '', 'BPS, KCDA Mauk 2026, Tabel 3.1', 3),
('penduduk', 'Rasio jenis kelamin',  106.58, 'per 100 perempuan', '', 'BPS, KCDA Mauk 2026, Tabel 3.1', 4),
('penduduk', 'Porsi penduduk kecamatan', 8.94, 'persen', '', 'BPS, KCDA Mauk 2026, Tabel 3.1', 5);

-- Kelompok umur Kecamatan Mauk, 2025 (96.883 jiwa).
INSERT INTO statistik (grup, label, nilai, satuan, catatan, sumber, urutan) VALUES
('umur', '0–4 tahun',   6973, 'jiwa', '', 'BPS, KCDA Mauk 2026, Tabel 3.2', 1),
('umur', '5–9 tahun',   9180, 'jiwa', '', 'BPS, KCDA Mauk 2026, Tabel 3.2', 2),
('umur', '10–14 tahun', 8707, 'jiwa', '', 'BPS, KCDA Mauk 2026, Tabel 3.2', 3),
('umur', '15–19 tahun', 7348, 'jiwa', '', 'BPS, KCDA Mauk 2026, Tabel 3.2', 4),
('umur', '20–24 tahun', 6791, 'jiwa', '', 'BPS, KCDA Mauk 2026, Tabel 3.2', 5),
('umur', '25–29 tahun', 7430, 'jiwa', '', 'BPS, KCDA Mauk 2026, Tabel 3.2', 6),
('umur', '30–34 tahun', 8407, 'jiwa', '', 'BPS, KCDA Mauk 2026, Tabel 3.2', 7),
('umur', '35–39 tahun', 8576, 'jiwa', '', 'BPS, KCDA Mauk 2026, Tabel 3.2', 8),
('umur', '40–44 tahun', 7785, 'jiwa', '', 'BPS, KCDA Mauk 2026, Tabel 3.2', 9),
('umur', '45–49 tahun', 6767, 'jiwa', '', 'BPS, KCDA Mauk 2026, Tabel 3.2', 10),
('umur', '50–54 tahun', 5426, 'jiwa', '', 'BPS, KCDA Mauk 2026, Tabel 3.2', 11),
('umur', '55–59 tahun', 4426, 'jiwa', '', 'BPS, KCDA Mauk 2026, Tabel 3.2', 12),
('umur', '60–64 tahun', 3351, 'jiwa', '', 'BPS, KCDA Mauk 2026, Tabel 3.2', 13),
('umur', '65–69 tahun', 2651, 'jiwa', '', 'BPS, KCDA Mauk 2026, Tabel 3.2', 14),
('umur', '70–74 tahun', 1507, 'jiwa', '', 'BPS, KCDA Mauk 2026, Tabel 3.2', 15),
('umur', '75 tahun ke atas', 1558, 'jiwa', '', 'BPS, KCDA Mauk 2026, Tabel 3.2', 16);

-- Murid menurut jenjang, Kecamatan Mauk, 2025/2026.
INSERT INTO statistik (grup, label, nilai, satuan, catatan, sumber, urutan) VALUES
('pendidikan', 'Taman kanak-kanak (TK)', 522, 'murid', '11 sekolah', 'BPS, KCDA Mauk 2026, Tabel 4.1.4', 1),
('pendidikan', 'Raudatul athfal (RA)',  318, 'murid', '9 sekolah', 'BPS, KCDA Mauk 2026, Tabel 4.1.4', 2),
('pendidikan', 'Sekolah dasar (SD)',   9027, 'murid', '32 sekolah', 'BPS, KCDA Mauk 2026, Tabel 4.1.4', 3),
('pendidikan', 'Madrasah ibtidaiyah (MI)', 1255, 'murid', '11 sekolah', 'BPS, KCDA Mauk 2026, Tabel 4.1.4', 4),
('pendidikan', 'Sekolah menengah pertama (SMP)', 3197, 'murid', '9 sekolah', 'BPS, KCDA Mauk 2026, Tabel 4.1.4', 5),
('pendidikan', 'Madrasah tsanawiyah (MTs)', 581, 'murid', '5 sekolah', 'BPS, KCDA Mauk 2026, Tabel 4.1.4', 6),
('pendidikan', 'Sekolah menengah atas (SMA)', 1938, 'murid', '3 sekolah', 'BPS, KCDA Mauk 2026, Tabel 4.1.4', 7),
('pendidikan', 'Sekolah menengah kejuruan (SMK)', 2727, 'murid', '4 sekolah', 'BPS, KCDA Mauk 2026, Tabel 4.1.4', 8),
('pendidikan', 'Madrasah aliyah (MA)',  151, 'murid', '1 sekolah', 'BPS, KCDA Mauk 2026, Tabel 4.1.4', 9);

-- Sekolah di Desa Marga Mulya, 2017 (data desa terakhir yang dipublikasikan).
INSERT INTO statistik (grup, label, nilai, satuan, catatan, sumber, urutan) VALUES
('sekolah', 'SD negeri', 504, 'murid', '2 sekolah', 'BPS, KCDA Mauk 2020 (data 2017)', 1),
('sekolah', 'TK swasta',  37, 'murid', '1 sekolah', 'BPS, KCDA Mauk 2020 (data 2017)', 2);

INSERT INTO statistik (grup, label, nilai, satuan, catatan, sumber, urutan) VALUES
('kesehatan', 'Posyandu',                4, 'unit', 'tingkat desa, 2017', 'BPS, KCDA Mauk 2020 (data 2017)', 1),
('kesehatan', 'Poliklinik',              1, 'unit', 'tingkat desa, 2017', 'BPS, KCDA Mauk 2020 (data 2017)', 2),
('kesehatan', 'Praktik dokter',          1, 'praktik', 'tingkat desa, 2017', 'BPS, KCDA Mauk 2020 (data 2017)', 3),
('kesehatan', 'Praktik bidan',           1, 'praktik', 'tingkat desa, 2017', 'BPS, KCDA Mauk 2020 (data 2017)', 4),
('kesehatan', 'Bidan tinggal di desa',   2, 'orang', 'tingkat desa, 2017', 'BPS, KCDA Mauk 2020 (data 2017)', 5),
('kesehatan', 'Dukun bayi terlatih',     3, 'orang', 'tingkat desa, 2017', 'BPS, KCDA Mauk 2020 (data 2017)', 6),
('kesehatan', 'Keluarga berisiko stunting', 930, 'keluarga', '', 'DPPKB Kab. Tangerang, rekap 2023', 7),
('kesehatan', 'Balita stunting',        74, 'anak', 'pendek dan sangat pendek', 'DPPKB Kab. Tangerang, rekap 2023', 8),
('kesehatan', 'Prevalensi stunting',    11.75, 'persen', '', 'DPPKB Kab. Tangerang, rekap 2023', 9),
('kesehatan', 'Puskesmas rawat inap',    1, 'unit', 'Kecamatan Mauk', 'BPS, KCDA Mauk 2026, Tabel 4.2.1', 10),
('kesehatan', 'Apotek',                  4, 'unit', 'Kecamatan Mauk', 'BPS, KCDA Mauk 2026, Tabel 4.2.1', 11);

INSERT INTO statistik (grup, label, nilai, satuan, catatan, sumber, urutan) VALUES
('ibadah', 'Masjid',   2, 'unit', 'tingkat desa, 2021', 'BPS, KCDA Mauk 2023 (data 2021)', 1),
('ibadah', 'Mushola', 25, 'unit', 'tingkat desa, 2021', 'BPS, KCDA Mauk 2023 (data 2021)', 2),
('ibadah', 'Vihara',   1, 'unit', 'tingkat desa, 2021', 'BPS, KCDA Mauk 2023 (data 2021)', 3);

INSERT INTO statistik (grup, label, nilai, satuan, catatan, sumber, urutan) VALUES
('fasilitas', 'Kantor desa',        1, 'unit', '', 'BPS, KCDA Mauk 2012 (data 2011)', 1),
('fasilitas', 'Balai desa',         1, 'unit', '', 'BPS, KCDA Mauk 2012 (data 2011)', 2),
('fasilitas', 'Pos kamling',        8, 'unit', '', 'BPS, KCDA Mauk 2012 (data 2011)', 3),
('fasilitas', 'Lapangan bola voli', 1, 'unit', '', 'BPS, KCDA Mauk 2020 (data 2017)', 4),
('fasilitas', 'Lapangan bulu tangkis', 2, 'unit', '', 'BPS, KCDA Mauk 2020 (data 2017)', 5),
('fasilitas', 'Keluarga pengguna listrik PLN', 2557, 'keluarga', '', 'BPS, KCDA Mauk 2023 (data 2021)', 6);

INSERT INTO statistik (grup, label, nilai, satuan, catatan, sumber, urutan) VALUES
('pertanian', 'Luas panen padi sawah', 1542, 'ha', 'Kecamatan Mauk, 2017', 'BPS, KCDA Mauk 2020', 1),
('pertanian', 'Produksi padi sawah', 8330.7, 'ton', 'Kecamatan Mauk, 2017', 'BPS, KCDA Mauk 2020', 2),
('pertanian', 'Produktivitas padi',   5.4, 'ton/ha', 'Kecamatan Mauk, 2017', 'BPS, KCDA Mauk 2020', 3),
('pertanian', 'Lahan sawah desa',     285, 'ha', 'data 2017', 'BPS, KCDA Mauk 2020 (data 2017)', 4),
('pertanian', 'Lahan tidur dibuka',    40, 'ha', 'program Smartfarm, 2024', 'BSIP Banten, 15 Mei 2024', 5),
('pertanian', 'Panen jagung BUMDes', 1930, 'kg', 'musim 2026', 'Tangerang Ekspres, 20 Mei 2026', 6),
('pertanian', 'Harga jagung Bulog',  6400, 'Rp/kg', 'pembelian 2026', 'Tangerang Ekspres, 20 Mei 2026', 7);

INSERT INTO statistik (grup, label, nilai, satuan, catatan, sumber, urutan) VALUES
('ekonomi', 'Pasar bangunan permanen', 3, 'unit', 'Kecamatan Mauk', 'BPS, KCDA Mauk 2026, Tabel 7.3', 1),
('ekonomi', 'Pasar semi permanen',     2, 'unit', 'Kecamatan Mauk', 'BPS, KCDA Mauk 2026, Tabel 7.3', 2),
('ekonomi', 'Pasar tanpa bangunan',    1, 'unit', 'Kecamatan Mauk', 'BPS, KCDA Mauk 2026, Tabel 7.3', 3),
('ekonomi', 'Kelompok pertokoan',      4, 'unit', 'Kecamatan Mauk', 'BPS, KCDA Mauk 2026, Tabel 7.3', 4),
('ekonomi', 'Minimarket dan swalayan', 9, 'unit', 'Kecamatan Mauk', 'BPS, KCDA Mauk 2026, Tabel 7.3', 5),
('ekonomi', 'Rumah makan',             7, 'unit', 'Kecamatan Mauk', 'BPS, KCDA Mauk 2026, Tabel 7.3', 6),
('ekonomi', 'Koperasi simpan pinjam',  2, 'unit', 'Kecamatan Mauk', 'BPS, KCDA Mauk 2026, Tabel 7.2', 7),
('ekonomi', 'Koperasi lainnya',        3, 'unit', 'Kecamatan Mauk', 'BPS, KCDA Mauk 2026, Tabel 7.2', 8);

INSERT INTO statistik (grup, label, nilai, satuan, catatan, sumber, urutan) VALUES
('infrastruktur', 'Desa dengan penerangan jalan listrik', 12, 'dari 12 desa', 'Kecamatan Mauk, 2025', 'BPS, KCDA Mauk 2026, Tabel 4.3.1', 1),
('infrastruktur', 'Desa dengan bahan bakar LPG 3 kg',     12, 'dari 12 desa', 'Kecamatan Mauk, 2025', 'BPS, KCDA Mauk 2026, Tabel 4.3.2', 2),
('infrastruktur', 'Desa dengan air minum isi ulang',      12, 'dari 12 desa', 'Kecamatan Mauk, 2021', 'BPS, KCDA Mauk 2023', 3),
('infrastruktur', 'Jalan usaha tani',                    1800, 'meter', 'beton, Dusun Karya Tani', 'Pemerintah Desa, 2026', 4);

INSERT INTO berita (slug, judul, ringkasan, isi, kategori, gambar, gambar_kredit, penulis, sumber, status, terbit_at) VALUES
('tanggul-swadaya-kampung-bebulak',
 'Warga Kampung Bebulak patungan bangun tanggul penahan tanah',
 'Tanggul sepanjang 38 meter dibangun swadaya untuk mengamankan jalan kabupaten di samping waduk yang terancam longsor. Biayanya Rp30–40 juta dari patungan warga dan kepala desa.',
 '<p>Pemerintah Desa Marga Mulya bersama warga membangun Tanggul Penahan Tanah (TPT) di Kampung Bebulak, RT 01 RW 03, tepat di samping waduk. Pekerjaan dimulai sejak pekan sebelumnya untuk mengantisipasi longsor yang berpotensi memutus akses transportasi warga.</p><p>Tanggul diproyeksikan sepanjang 38 meter, tinggi 80 sentimeter, dan lebar 30 sentimeter. Estimasi biaya mencapai Rp30 juta hingga Rp40 juta, seluruhnya dari dana patungan masyarakat dan kepala desa.</p><p>“Kami membangun ini pakai dana swadaya, agar jalan di samping waduk tidak longsor,” ujar Kepala Desa Marga Mulya Abu Bakar, Selasa (23/12).</p><p>Jalan yang diamankan berstatus kewenangan Pemerintah Kabupaten Tangerang. Meski begitu, warga memilih bergerak lebih dulu. Di lokasi, warga menyusun batu kali dan semen secara manual, tanpa bantuan alat berat dari pemerintah.</p>',
 'Infrastruktur', 'assets/foto/jalan-desa.jpg', 'Foto ilustrasi: SATELIT BM9, Wikimedia Commons, CC BY-SA 4.0', 'Tangerang Ekspres',
 'https://tangerangekspres.disway.id/tangerang-hub/read/35172/warga-mauk-patungan-bangun-tanggul-tpt-jalan-kampung-bebulak-desa-marga-mulya-terancam-longsor',
 'terbit', '2025-12-23 22:11:00'),

('jagung-hibrida-bumdes-tembus-bulog',
 'Jagung hibrida BUMDes Cipta Mulya Bersih diserap Bulog',
 'Sebanyak 1.930 kilogram jagung pipil dari lahan Kampung Nagrek dibeli Bulog Rp6.400 per kilogram. Hasilnya disebut yang terbaik di Kecamatan Mauk.',
 '<p>Badan Usaha Milik Desa (BUMDes) Cipta Mulya Bersih mencatat panen jagung hibrida yang disebut terbaik di Kecamatan Mauk. Produk itu langsung diserap Perum Bulog.</p><p>Program ketahanan pangan desa ini memanfaatkan lahan seluas 1 hektare 1.000 meter persegi di Kampung Nagrek, RT 04 RW 04. Dari luasan tersebut, sekitar 6.000 meter persegi difokuskan untuk penanaman jagung hibrida.</p><p>“Hasil panen jagung hibrida dari Desa Marga Mulya ini diakui sebagai salah satu yang paling banyak hasilnya di wilayah Kecamatan Mauk,” kata Kepala Desa Abu Bakar, Rabu (20/5).</p><p>Sekitar 1.930 kilogram jagung pipil ditampung Bulog dengan harga Rp6.400 per kilogram. BUMDes yang diketuai Heri Ogong tetap mencatat evaluasi: penjemuran yang terlalu lama membuat kadar air menyusut dan bobot jagung berkurang saat ditimbang. Perbaikan sistem pengeringan disiapkan untuk musim tanam berikutnya.</p>',
 'Ekonomi', 'assets/foto/jagung.jpg', 'Foto ilustrasi: Suha Aisyah, Wikimedia Commons, CC BY-SA 4.0', 'Tangerang Ekspres',
 'https://tangerangekspres.disway.id/tangerang-hub/read/37881/kualitas-jagung-bumdes-marga-mulya-tembus-pasar-bulog',
 'terbit', '2026-05-20 21:46:00'),

('bantuan-beras-bulog-rampung',
 'Bantuan beras Bulog untuk 1.823 keluarga selesai disalurkan',
 'Kecamatan Mauk memastikan seluruh paket untuk Desa Marga Mulya tersalur dan tervalidasi 100 persen melalui aplikasi Bulog.',
 '<p>Pemerintah Kecamatan Mauk memastikan penyaluran bantuan pangan dari Bulog di wilayahnya berjalan lancar. Monitoring pascapenyaluran dipimpin Sekretaris Kecamatan Mauk Mahfud Kuzaeni pada Kamis (4/6).</p><p>“Seluruhnya sudah terdistribusi dengan baik kepada keluarga penerima manfaat dan statusnya kini sudah tervalidasi 100 persen pada aplikasi Bulog,” ujar Mahfud.</p><p>Rinciannya, 1.823 paket diterima warga Desa Marga Mulya dan 1.651 paket di Desa Ketapang, dengan total 3.474 paket. Validasi digital melalui aplikasi Bulog disebut membuat data lapangan bergerak waktu nyata dan menekan risiko salah sasaran.</p><p>Pemantauan bersama dilakukan untuk memastikan tidak ada kendala administrasi maupun logistik.</p>',
 'Bantuan sosial', 'assets/foto/beras.jpg', 'Foto ilustrasi: Midori, Wikimedia Commons, CC BY-SA 3.0', 'Tangerang Ekspres',
 'https://tangerangekspres.disway.id/tangerang-hub/read/38147/penyaluran-beras-bulog-rampung',
 'terbit', '2026-06-04 10:00:00'),

('bedah-rumah-500-unit',
 'Lebih dari 500 rumah warga direnovasi bersama Habitat',
 'Program bedah rumah di Desa Marga Mulya telah merealisasikan lebih dari 500 unit rumah tidak layak huni dan masih berjalan.',
 '<p>Program bedah rumah di Desa Marga Mulya menunjukkan progres signifikan. Lebih dari 500 unit Rumah Tidak Layak Huni (RTLH) milik warga telah diubah menjadi hunian yang sehat dan nyaman.</p><p>Kepala Desa Abu Bakar menyampaikan apresiasi atas kolaborasi dengan Yayasan Habitat for Humanity Indonesia. “Sudah lebih dari 500 unit bedah rumah terealisasi dengan baik, dan sampai sekarang program ini masih terus berjalan,” ujarnya, Kamis (5/2).</p><p>Salah satu penerima manfaat adalah keluarga Sarnin (51) dan Nuryati (45) di Kampung Bebulak, RT 04 RW 03. Sebelumnya rumah mereka berdinding bata tanpa struktur beton, atap bocor saat hujan, dan tanpa sanitasi memadai.</p><p>Kini keluarga itu menempati hunian permanen dengan ruang keluarga, dua kamar tidur, dan kamar mandi di dalam rumah.</p>',
 'Perumahan', 'assets/foto/rumah-warga.jpg', 'Foto ilustrasi: Dedi Ardiansah, Wikimedia Commons, CC BY-SA 4.0', 'Tangerang Ekspres',
 'https://tangerangekspres.disway.id/tangerang-hub/read/36013/500-lebih-rumah-warga-direnovasi',
 'terbit', '2026-02-05 09:30:00'),

('puskesmas-keliling-45-warga',
 'Puskesmas keliling layani 45 warga Desa Marga Mulya',
 'Puskesmas Mauk menggelar pelayanan keliling di desa pada 21 Agustus 2026. Selain pengobatan, warga mendapat edukasi kesehatan.',
 '<p>Puskesmas Mauk menghadirkan pelayanan Puskesmas Keliling (Pusling) di Desa Marga Mulya pada Jumat, 21 Agustus 2026. Kegiatan ini menjadi salah satu cara mendekatkan akses kesehatan bagi warga yang jauh dari fasilitas kesehatan.</p><p>Sebanyak 45 orang mendapatkan pelayanan sesuai kebutuhan dan kondisi masing-masing.</p><p>“Puskesmas Keliling merupakan salah satu upaya kami untuk mendekatkan pelayanan kesehatan kepada masyarakat,” kata Kepala Puskesmas Mauk dr. Allan Sartana.</p><p>Selain pengobatan, petugas mendorong upaya promotif dan preventif melalui edukasi kesehatan. Warga diajak memeriksa kesehatan secara berkala dan tidak menunggu kondisi memburuk.</p>',
 'Kesehatan', 'assets/foto/posyandu.jpg', 'Foto ilustrasi: Kanoman123, Wikimedia Commons, CC BY-SA 4.0', 'Puskesmas Mauk',
 'https://pkm-mauk.tangerangkab.go.id/detail-berita/puskesmas-mauk-gelar-pelayanan-kesehatan-puskesmas-keliling-di-desa-marga-mulya',
 'terbit', '2026-08-21 13:00:00'),

('beasiswa-sgu-warga-marga-mulya',
 'Warga Marga Mulya penerima beasiswa penuh Swiss German University',
 'Nabila (18) menjadi satu dari dua siswa Kecamatan Mauk yang menerima beasiswa penuh hasil kerja sama Pemkab Tangerang dengan SGU.',
 '<p>Bupati Tangerang Moch. Maesyal Rasyid didampingi Rektor Swiss German University (SGU), Kepala Bappeda, dan Kepala Dinas Bina Marga dan SDA mengunjungi rumah orang tua Nabila (18), warga Desa Marga Mulya, Kecamatan Mauk, Kamis (18/9/2025).</p><p>Nabila merupakan salah satu siswa berprestasi yang lolos seleksi dan menerima beasiswa penuh selama menempuh pendidikan di SGU. Ia satu dari dua siswa Kecamatan Mauk penerima program tersebut.</p><p>“Nabila ini adalah salah satu dari 2 orang siswa di Kecamatan Mauk yang mendapatkan beasiswa kerjasama antara pemerintah dan SGU, secara penuh,” ujar Bupati.</p><p>Pemkab Tangerang menyatakan telah menjalin kerja sama beasiswa dengan sejumlah universitas, termasuk ke luar negeri.</p>',
 'Pendidikan', 'assets/foto/sekolah.jpg', 'Foto ilustrasi: SDN 2 Cilegon, Arif Permana Putra, Wikimedia Commons, CC BY-SA 4.0', 'Pemkab Tangerang',
 'https://tangerangkab.go.id/detail-berita/bupati-kunjungi-warga-marga-mulya-kec-mauk-penerima-beasiswa-sgu',
 'terbit', '2025-09-18 15:00:00'),

('hut-42-desa-marga-mulya',
 'HUT ke-42 digelar perdana, tiga mantan kepala desa dihargai',
 'Desa Marga Mulya pertama kali memperingati hari jadinya dengan pawai tumpeng hasil bumi, tasyakuran, dan wayang golek. Biayanya dari anggaran bersama warga.',
 '<p>Peringatan HUT ke-42 Desa Marga Mulya digelar Minggu (28/9/2025). Ini peringatan hari jadi pertama dalam sejarah desa yang dimekarkan dari Desa Ketapang pada 28 September 1983.</p><p>Rangkaian acara meliputi pawai tumpeng membawa hasil bumi, tasyakuran, pemberian cenderamata kepada seluruh mantan kepala desa, dan cerita sejarah melalui pertunjukan wayang golek.</p><p>“Kami mengaktifkan kembali tradisi orang tua terdahulu, setiap setahun sekali seluruh masyarakat membawa hasil pertanian, perikanan, dan peternakan, yang ada dan dinikmati dengan melaksanakan sedekah bumi,” kata Kepala Desa Abu Bakar.</p><p>Mantan kepala desa yang dihargai: Masdik (1984–1992), Suhaemi E (1993–2002 dan 2008–2014), serta Tasudin S (2002–2008). Kepala desa menegaskan acara memakai anggaran bersama warga, bukan APBDes.</p>',
 'Pemerintahan', 'assets/foto/gang-kampung.jpg', 'Foto ilustrasi: alhafis, Wikimedia Commons, CC BY 3.0', 'Tangerang Ekspres',
 'https://tangerangekspres.disway.id/tangerang-hub/read/33235/pawai-meriahkan-hut-desa-marga-mulya',
 'terbit', '2025-09-28 20:00:00'),

('lahan-tidur-panen-raya',
 'Lahan tidur lima tahun kembali ditanami, panen raya di 7 hektare',
 'Program Smartfarm Academy membuka kembali 40 hektare lahan terlantar di Marga Mulya. Pompanisasi dari sumber air terdekat membuat sawah tadah hujan bisa ditanami lagi.',
 '<p>Inisiatif Zakat Indonesia (IZI) bersama Rohis Lintasarta dan Kementerian Pertanian menggelar panen raya padi di Desa Marga Mulya pada Ahad, 12 Mei 2024. Lahan tersebut sebelumnya tidak terkelola selama kurang lebih lima tahun.</p><p>Melalui Program Smartfarm Academy, lahan dimanfaatkan bersama petani setempat. Program ini menyasar buruh tani sebagai penerima manfaat.</p><p>Sebelumnya lahan tidak termanfaatkan karena kurangnya tenaga kerja dan tidak terairi, karena berupa lahan tadah hujan. Melalui pompanisasi dari sumber air terdekat, lahan terbengkalai itu bisa dipakai kembali.</p><p>Panen dilakukan pada lahan seluas 7 hektare dari 40 hektare yang sudah dibuka kembali sebagai persawahan. Pembukaan lahan akan dilanjutkan dan diperkirakan mencapai 100 hektare.</p>',
 'Pertanian', 'assets/foto/sawah-banten.jpg', 'Foto ilustrasi: sawah Pandeglang, Ianjpn99, Wikimedia Commons, CC BY-SA 4.0', 'BSIP Banten',
 'https://banten.brmp.pertanian.go.id/berita/lahan-tidur-di-mauk-sukses-terkelola-oleh-izi-hingga-bisa-panen-raya-padi',
 'terbit', '2024-05-15 08:00:00');

INSERT INTO galeri (judul, kategori, gambar, keterangan, kredit, tanggal, urutan) VALUES
('Kantor Desa Marga Mulya', 'Pemerintahan', 'assets/foto/kantor-desa-marga-mulya.jpg', 'Kantor kepala desa di Jalan Raya Tanjung Kait, Kampung Bebulak.', 'Foto: Enperfectify World, Wikimedia Commons, CC BY-SA 4.0', '2024-08-28', 1),
('Kantor Kecamatan Mauk', 'Pemerintahan', 'assets/foto/kantor-kecamatan-mauk.jpg', 'Kantor kecamatan yang menaungi Desa Marga Mulya.', 'Foto: Enperfectify World, Wikimedia Commons, CC BY-SA 4.0', '2024-08-28', 2),
('Sawah di dataran Banten', 'Pertanian', 'assets/foto/sawah-banten.jpg', 'Foto suasana sawah di Pandeglang; bukan lokasi di Desa Marga Mulya.', 'Foto ilustrasi: Ianjpn99, Wikimedia Commons, CC BY-SA 4.0', '2024-05-12', 3),
('Gang permukiman kampung', 'Permukiman', 'assets/foto/gang-kampung.jpg', 'Foto suasana gang permukiman di Bekasi; bukan lokasi di Desa Marga Mulya.', 'Foto ilustrasi: alhafis, Wikimedia Commons, CC BY 3.0', '2026-02-05', 4),
('Jalan desa', 'Infrastruktur', 'assets/foto/jalan-desa.jpg', 'Foto suasana jalan desa di Kebumen; bukan lokasi di Desa Marga Mulya.', 'Foto ilustrasi: SATELIT BM9, Wikimedia Commons, CC BY-SA 4.0', '2025-12-23', 5),
('Kegiatan posyandu', 'Kesehatan', 'assets/foto/posyandu.jpg', 'Foto suasana penimbangan balita; bukan kegiatan di Desa Marga Mulya.', 'Foto ilustrasi: Kanoman123, Wikimedia Commons, CC BY-SA 4.0', '2026-08-21', 6),
('Pantai di Banten', 'Wilayah', 'assets/foto/pantai-tangerang.jpg', 'Foto suasana pesisir Banten bagian selatan, bukan Tangerang.', 'Foto ilustrasi: Karyadiwanafiah, Wikimedia Commons, CC BY 4.0', '2026-08-01', 7),
('Tambak di pesisir', 'Wilayah', 'assets/foto/tambak-udang.jpg', 'Foto suasana tambak udang. Desa Marga Mulya sendiri berada di dataran, bukan di tepi tambak.', 'Foto ilustrasi: Taufik Hadris, Wikimedia Commons, CC BY-SA 4.0', '2026-08-01', 8);

INSERT INTO umkm (nama, pemilik, kategori, deskripsi, harga, kontak, alamat, gambar, unggulan, urutan) VALUES
('BUMDes Cipta Mulya Bersih', 'Heri Ogong', 'Pertanian', 'Badan usaha milik desa yang mengelola lahan ketahanan pangan dan menanam jagung hibrida. Hasil panen 2026 diserap Perum Bulog.', 'Rp6.400 per kg (jagung pipil)', '', 'Kampung Nagrek RT 04 RW 04', 'assets/foto/jagung.jpg', 1, 1),
('Kelompok Tani Smartfarm', 'Petani penerima manfaat', 'Pertanian', 'Kelompok buruh tani yang menggarap kembali lahan tidur bersama Inisiatif Zakat Indonesia, Rohis Lintasarta, dan Kementerian Pertanian.', 'Gabah kering panen', '', 'Kampung Bebulak dan Nagrek', 'assets/foto/sawah-banten.jpg', 1, 2);

INSERT INTO potensi (nama, kategori, ringkasan, deskripsi, angka, satuan, gambar, urutan) VALUES
('Padi sawah', 'Pertanian', '285 hektare lahan sawah, sebagian tadah hujan yang diairi dengan pompanisasi.', 'Sawah di Marga Mulya sebagian berupa lahan tadah hujan. Sejak 2024, lahan yang terbengkalai selama sekitar lima tahun dibuka kembali melalui Program Smartfarm Academy bersama Inisiatif Zakat Indonesia, Rohis Lintasarta, dan Kementerian Pertanian. Pompanisasi dari sumber air terdekat membuat lahan bisa ditanami. Panen raya pertama digelar Mei 2024 di atas 7 hektare dari 40 hektare yang sudah dibuka, dengan target perluasan sampai 100 hektare.', '285', 'ha lahan sawah', 'assets/foto/sawah-banten.jpg', 1),
('Jagung hibrida', 'Pertanian', 'Komoditas BUMDes yang diserap Bulog dengan harga Rp6.400 per kilogram.', 'BUMDes Cipta Mulya Bersih menanam jagung hibrida di lahan 1 hektare 1.000 meter persegi di Kampung Nagrek. Sekitar 6.000 meter persegi ditanami jagung. Panen 2026 menghasilkan sekitar 1.930 kilogram jagung pipil yang langsung ditampung Perum Bulog. Hasilnya disebut yang terbaik di Kecamatan Mauk. Kendala yang dicatat adalah penjemuran terlalu lama sehingga bobot menyusut; sistem pengeringan sedang diperbaiki.', '1.930', 'kg per panen', 'assets/foto/jagung.jpg', 2),
('Waduk Kampung Bebulak', 'Sumber daya air', 'Waduk yang menampung air dan menjadi penopang irigasi sekitar lahan warga.', 'Waduk di Kampung Bebulak menjadi salah satu sumber air bagi lahan sekitar. Pada Desember 2025, warga dan pemerintah desa membangun tanggul penahan tanah sepanjang 38 meter di sisinya untuk mengamankan jalan kabupaten yang terancam longsor. Pembangunan dilakukan swadaya, dari patungan warga dan kepala desa, tanpa alat berat dari pemerintah.', '38', 'meter tanggul', 'assets/foto/waduk.jpg', 3),
('Pesisir Tanjung Kait', 'Wisata sekitar', 'Pantai di utara Mauk, sekitar lima kilometer dari desa, dengan saung makan dan dermaga nelayan.', 'Kawasan Pantai Tanjung Kait berada di utara Kecamatan Mauk dan menjadi tujuan wisata warga sekitar. Di sana ada dermaga nelayan, saung makan di atas pantai, bagan yang disewakan untuk memancing, dan panorama matahari terbenam. Klenteng Tjo Soe Kong yang dibangun 1792 juga berada di kawasan ini. Lokasinya di Desa Tanjung Anom, bukan di dalam Desa Marga Mulya.', '5', 'km dari desa', 'assets/foto/pantai-tangerang.jpg', 4);

INSERT INTO agenda (judul, tanggal, waktu, lokasi, deskripsi) VALUES
('Puskesmas keliling', '2026-08-21', 'Jam layanan puskesmas', 'Kantor desa', 'Pelayanan kesehatan keliling Puskesmas Mauk; 45 warga terlayani.'),
('Panen jagung BUMDes', '2026-05-20', '', 'Kampung Nagrek RT 04 RW 04', 'Panen jagung hibrida 1.930 kilogram yang diserap Bulog.'),
('Peringatan HUT desa dan sedekah bumi', '2025-09-28', '', 'Balai desa dan rute kampung', 'Pawai tumpeng hasil bumi, tasyakuran, penghargaan mantan kepala desa, dan wayang golek.'),
('Panen raya padi Smartfarm', '2024-05-12', '', 'Lahan Smartfarm, Kampung Bebulak', 'Panen perdana di 7 hektare lahan tidur yang dibuka kembali.');

INSERT INTO layanan (nama, syarat, durasi, biaya, urutan) VALUES
('Surat keterangan domisili', 'Kartu Keluarga asli dan fotokopi\nKTP pemohon\nSurat pengantar RT/RW', 'Sesuai antrean loket', 'Gratis', 1),
('Surat keterangan usaha (SKU)', 'KTP dan Kartu Keluarga\nFoto tempat usaha\nSurat pengantar RT/RW', 'Sesuai antrean loket', 'Gratis', 2),
('Surat keterangan tidak mampu', 'Kartu Keluarga dan KTP\nSurat pengantar RT/RW\nKeterangan penghasilan', 'Sesuai antrean loket', 'Gratis', 3),
('Surat pengantar nikah (N1–N4)', 'KTP calon pengantin\nKartu Keluarga\nAkta kelahiran\nPas foto 2x3 dan 4x6', 'Sesuai antrean loket', 'Gratis', 4),
('Surat keterangan kematian', 'KTP almarhum dan Kartu Keluarga\nSurat keterangan dari rumah sakit atau bidan\nKTP pelapor', 'Sesuai antrean loket', 'Gratis', 5),
('Surat keterangan nelayan', 'KTP dan Kartu Keluarga\nSurat pengantar RT/RW\nKeterangan kepemilikan perahu atau alat tangkap', 'Sesuai antrean loket', 'Gratis', 6);

-- Kartu bergambar di beranda. Semua gambar di sini adalah foto berlisensi
-- bebas dari Wikimedia Commons, bukan foto peristiwa; kreditnya disimpan
-- pada kolom kredit agar bisa ditampilkan di bawah kartu.
INSERT INTO kartu (judul, keterangan, gambar, kredit, tautan, urutan) VALUES
('Pertanian', 'Sawah tadah hujan, jagung, dan lahan tidur yang dibuka kembali.', 'assets/foto/sawah-banten.jpg', 'Foto ilustrasi: Ianjpn99, CC BY-SA 4.0', '/informasi#pertanian', 1),
('Layanan Surat', 'Syarat dan alur urus surat di kantor desa.', 'assets/foto/kantor-desa-marga-mulya.jpg', 'Foto: Enperfectify World, CC BY-SA 4.0', '/layanan', 2),
('Potensi & UMKM', 'Jagung BUMDes yang diserap Bulog.', 'assets/foto/jagung.jpg', 'Foto ilustrasi: Suha Aisyah, CC BY-SA 4.0', '/potensi', 3),
('Pemerintahan', 'Aparatur desa, wilayah, dan 6 RW.', 'assets/foto/kantor-kecamatan-mauk.jpg', 'Foto: Enperfectify World, CC BY-SA 4.0', '/profil', 4),
('Kependudukan', 'Jumlah warga, rasio gender, dan kepadatan.', 'assets/foto/gang-kampung.jpg', 'Foto ilustrasi: alhafis, CC BY 3.0', '/informasi#kependudukan', 5),
('Pendidikan', 'Jenjang sekolah dan beasiswa warga.', 'assets/foto/sekolah.jpg', 'Foto ilustrasi: Arif Permana Putra, CC BY-SA 4.0', '/informasi#pendidikan', 6),
('Kesehatan', 'Posyandu, tenaga kesehatan, dan stunting.', 'assets/foto/posyandu.jpg', 'Foto ilustrasi: Kanoman123, CC BY-SA 4.0', '/informasi#kesehatan', 7),
('Galeri Foto', 'Dokumentasi desa dan suasana sekitar.', 'assets/foto/pantai-tangerang.jpg', 'Foto ilustrasi: Karyadiwanafiah, CC BY 4.0', '/galeri', 8);
