<?php
declare(strict_types=1);

/**
 * Definisi sumber daya CMS.
 * Satu konfigurasi per tabel: dipakai bersama oleh daftar, formulir, dan
 * penyimpanan, sehingga menambah jenis konten cukup menambah satu entri.
 */

return [
    'berita' => [
        'tabel' => 'berita',
        'judul' => 'Kabar desa',
        'keterangan' => 'Tulisan yang tampil di halaman Kabar dan beranda.',
        'urut' => 'terbit_at DESC',
        'kolom' => ['judul' => 'Judul', 'kategori' => 'Kategori', 'terbit_at' => 'Terbit', 'status' => 'Status'],
        'bidang' => [
            'judul'     => ['label' => 'Judul', 'jenis' => 'teks', 'wajib' => true, 'panjang' => 200],
            'slug'      => ['label' => 'Alamat Halaman (Otomatis)', 'jenis' => 'slug', 'wajib' => true, 'panjang' => 160, 'bantuan' => 'Terisi otomatis dari judul. Biarkan saja kalau tidak perlu diubah.'],
            'kategori'  => ['label' => 'Kategori', 'jenis' => 'teks', 'wajib' => true, 'panjang' => 60],
            'ringkasan' => ['label' => 'Ringkasan', 'jenis' => 'teks-panjang', 'wajib' => true, 'panjang' => 320, 'bantuan' => 'Tampil di daftar kabar, maksimal 320 huruf.'],
            'isi'       => ['label' => 'Isi tulisan', 'jenis' => 'html', 'wajib' => true],
            'gambar'    => ['label' => 'Gambar utama', 'jenis' => 'gambar'],
            'gambar_kredit' => ['label' => 'Kredit gambar', 'jenis' => 'teks', 'panjang' => 200, 'bantuan' => 'Wajib bila gambar bukan foto peristiwa, contoh: Foto ilustrasi: Nama, Wikimedia Commons, CC BY-SA 4.0'],
            'penulis'   => ['label' => 'Penulis', 'jenis' => 'teks', 'wajib' => true, 'panjang' => 80],
            'sumber'    => ['label' => 'URL sumber laporan', 'jenis' => 'teks', 'panjang' => 255, 'bantuan' => 'Tautan laporan asli. Kosongkan bila tulisan ditulis sendiri oleh kantor desa.'],
            'terbit_at' => ['label' => 'Tanggal terbit', 'jenis' => 'waktu', 'wajib' => true],
            'status'    => ['label' => 'Status', 'jenis' => 'pilihan', 'wajib' => true, 'opsi' => ['draf' => 'Draf', 'terbit' => 'Terbit']],
        ],
    ],

    'galeri' => [
        'tabel' => 'galeri',
        'judul' => 'Galeri',
        'keterangan' => 'Foto kegiatan yang tampil di halaman Galeri.',
        'urut' => 'urutan ASC, tanggal DESC',
        'kolom' => ['judul' => 'Judul', 'kategori' => 'Kategori', 'tanggal' => 'Tanggal'],
        'bidang' => [
            'judul'      => ['label' => 'Judul foto', 'jenis' => 'teks', 'wajib' => true, 'panjang' => 160],
            'kategori'   => ['label' => 'Kategori', 'jenis' => 'teks', 'wajib' => true, 'panjang' => 60],
            'gambar'     => ['label' => 'Berkas gambar', 'jenis' => 'gambar', 'wajib' => true],
            'keterangan' => ['label' => 'Keterangan', 'jenis' => 'teks', 'panjang' => 255],
            'tanggal'    => ['label' => 'Tanggal', 'jenis' => 'tanggal', 'wajib' => true],
            'urutan'     => ['label' => 'Urutan tampil', 'jenis' => 'angka', 'bawaan' => 0],
        ],
    ],

    'umkm' => [
        'tabel' => 'umkm',
        'judul' => 'UMKM',
        'keterangan' => 'Usaha warga yang tampil di halaman Potensi dan UMKM.',
        'urut' => 'unggulan DESC, urutan ASC, nama ASC',
        'kolom' => ['nama' => 'Nama usaha', 'kategori' => 'Kategori', 'pemilik' => 'Pemilik'],
        'bidang' => [
            'nama'      => ['label' => 'Nama usaha', 'jenis' => 'teks', 'wajib' => true, 'panjang' => 160],
            'pemilik'   => ['label' => 'Pemilik', 'jenis' => 'teks', 'panjang' => 120],
            'kategori'  => ['label' => 'Kategori', 'jenis' => 'teks', 'wajib' => true, 'panjang' => 60],
            'deskripsi' => ['label' => 'Deskripsi', 'jenis' => 'teks-panjang', 'panjang' => 600],
            'harga'     => ['label' => 'Kisaran harga', 'jenis' => 'teks', 'panjang' => 80],
            'kontak'    => ['label' => 'WhatsApp', 'jenis' => 'teks', 'panjang' => 60, 'bantuan' => 'Format 62 diikuti nomor, tanpa tanda plus.'],
            'alamat'    => ['label' => 'Dusun', 'jenis' => 'teks', 'panjang' => 160],
            'gambar'    => ['label' => 'Foto produk', 'jenis' => 'gambar'],
            'unggulan'  => ['label' => 'Tandai unggulan', 'jenis' => 'centang'],
            'urutan'    => ['label' => 'Urutan tampil', 'jenis' => 'angka', 'bawaan' => 0],
        ],
    ],

    'potensi' => [
        'tabel' => 'potensi',
        'judul' => 'Potensi desa',
        'keterangan' => 'Komoditas dan sumber daya unggulan.',
        'urut' => 'urutan ASC, id ASC',
        'kolom' => ['nama' => 'Nama Potensi', 'kategori' => 'Kategori', 'angka' => 'Angka / Ukuran'],
        'bidang' => [
            'nama'      => ['label' => 'Nama potensi', 'jenis' => 'teks', 'wajib' => true, 'panjang' => 160],
            'kategori'  => ['label' => 'Kategori', 'jenis' => 'teks', 'wajib' => true, 'panjang' => 60],
            'ringkasan' => ['label' => 'Ringkasan', 'jenis' => 'teks-panjang', 'panjang' => 320],
            'deskripsi' => ['label' => 'Uraian', 'jenis' => 'html', 'wajib' => true],
            'angka'     => ['label' => 'Angka / Ukuran (Opsional)', 'jenis' => 'teks', 'panjang' => 40, 'bantuan' => 'Contoh: 285 (untuk 285 ha sawah). Kosongkan bila tidak ada angka khusus, misalnya untuk budaya atau kegiatan.'],
            'satuan'    => ['label' => 'Satuan Ukuran (Opsional)', 'jenis' => 'teks', 'panjang' => 40, 'bantuan' => 'Contoh: ha lahan sawah, kg per panen, meter. Kosongkan bila tidak perlu.'],
            'gambar'    => ['label' => 'Gambar', 'jenis' => 'gambar'],
            'urutan'    => ['label' => 'Urutan Tampil', 'jenis' => 'angka', 'bawaan' => 0, 'bantuan' => 'Angka lebih kecil tampil paling atas (contoh: 1, 2, 3).'],
        ],
    ],

    'kartu' => [
        'tabel' => 'kartu',
        'judul' => 'Menu Sorotan Beranda',
        'keterangan' => 'Daftar kartu foto yang digeser menyamping di halaman Beranda.',
        'urut' => 'urutan ASC, id ASC',
        'kolom' => ['judul' => 'Judul', 'tautan' => 'Tautan', 'urutan' => 'Urutan'],
        'bidang' => [
            'judul'      => ['label' => 'Judul kartu', 'jenis' => 'teks', 'wajib' => true, 'panjang' => 120],
            'keterangan' => ['label' => 'Keterangan singkat', 'jenis' => 'teks', 'panjang' => 200, 'bantuan' => 'Tampil di bawah judul pada layar lebar.'],
            'gambar'     => ['label' => 'Foto kartu', 'jenis' => 'gambar', 'wajib' => true],
            'kredit'     => ['label' => 'Kredit foto', 'jenis' => 'teks', 'panjang' => 200, 'bantuan' => 'Wajib bila foto bukan milik desa, contoh: Foto ilustrasi: Nama, CC BY-SA 4.0'],
            'tautan'     => ['label' => 'Tautan', 'jenis' => 'teks', 'wajib' => true, 'panjang' => 160, 'bantuan' => 'Alamat tujuan, contoh: /informasi#pertanian'],
            'urutan'     => ['label' => 'Urutan tampil', 'jenis' => 'angka', 'bawaan' => 0],
        ],
    ],

    'agenda' => [
        'tabel' => 'agenda',
        'judul' => 'Agenda',
        'keterangan' => 'Kegiatan terjadwal yang tampil di beranda dan halaman Informasi.',
        'urut' => 'tanggal ASC',
        'kolom' => ['judul' => 'Kegiatan', 'tanggal' => 'Tanggal', 'lokasi' => 'Lokasi'],
        'bidang' => [
            'judul'     => ['label' => 'Nama kegiatan', 'jenis' => 'teks', 'wajib' => true, 'panjang' => 200],
            'tanggal'   => ['label' => 'Tanggal', 'jenis' => 'tanggal', 'wajib' => true],
            'waktu'     => ['label' => 'Waktu', 'jenis' => 'teks', 'panjang' => 60, 'bantuan' => 'Contoh: 08.00–11.00'],
            'lokasi'    => ['label' => 'Lokasi', 'jenis' => 'teks', 'panjang' => 160],
            'deskripsi' => ['label' => 'Keterangan', 'jenis' => 'teks-panjang', 'panjang' => 600],
        ],
    ],

    'aparatur' => [
        'tabel' => 'aparatur',
        'judul' => 'Aparatur desa',
        'keterangan' => 'Susunan pemerintahan desa.',
        'urut' => 'urutan ASC, id ASC',
        'kolom' => ['nama' => 'Nama', 'jabatan' => 'Jabatan', 'status' => 'Status'],
        'bidang' => [
            'nama'          => ['label' => 'Nama', 'jenis' => 'teks', 'wajib' => true, 'panjang' => 120],
            'jabatan'       => ['label' => 'Jabatan', 'jenis' => 'teks', 'wajib' => true, 'panjang' => 120],
            'jenis_kelamin' => ['label' => 'Jenis kelamin', 'jenis' => 'pilihan', 'wajib' => true, 'opsi' => ['L' => 'Laki-laki', 'P' => 'Perempuan']],
            'pendidikan'    => ['label' => 'Pendidikan', 'jenis' => 'teks', 'panjang' => 40],
            'status'        => ['label' => 'Status', 'jenis' => 'teks', 'panjang' => 40],
            'urutan'        => ['label' => 'Urutan', 'jenis' => 'angka', 'bawaan' => 0],
        ],
    ],

    'statistik' => [
        'tabel' => 'statistik',
        'judul' => 'Data statistik',
        'keterangan' => 'Angka desa yang dipakai grafik, peta lahan, dan tabel data.',
        'urut' => 'grup ASC, urutan ASC, id ASC',
        'kolom' => ['label' => 'Label', 'nilai' => 'Nilai', 'satuan' => 'Satuan'],
        'kelompok' => 'grup',
        'label_grup' => [
            'wilayah' => 'Luas wilayah kecamatan',
            'umur' => 'Kelompok umur (kecamatan)',
            'lahan' => 'Penggunaan lahan',
            'penduduk' => 'Kependudukan',
            'pekerjaan' => 'Mata pencaharian',
            'pendidikan' => 'Pendidikan',
            'agama' => 'Agama',
            'kesehatan' => 'Kesehatan',
            'pertanian' => 'Pertanian',
            'ekonomi' => 'Ekonomi',
            'infrastruktur' => 'Infrastruktur',
            'sekolah' => 'Sekolah',
            'fasilitas' => 'Fasilitas umum',
            'tenaga_kesehatan' => 'Tenaga kesehatan',
            'ibadah' => 'Fasilitas ibadah',
        ],
        'bidang' => [
            'grup'   => ['label' => 'Grup', 'jenis' => 'pilihan', 'wajib' => true, 'opsi' => [
                'wilayah' => 'Luas wilayah kecamatan',
                'umur' => 'Kelompok umur (kecamatan)',
                'lahan' => 'Penggunaan lahan',
                'penduduk' => 'Kependudukan',
                'pekerjaan' => 'Mata pencaharian',
                'pendidikan' => 'Pendidikan',
                'agama' => 'Agama',
                'kesehatan' => 'Kesehatan',
                'pertanian' => 'Pertanian',
                'ekonomi' => 'Ekonomi',
                'infrastruktur' => 'Infrastruktur',
                'sekolah' => 'Sekolah',
                'fasilitas' => 'Fasilitas umum',
                'tenaga_kesehatan' => 'Tenaga kesehatan',
                'ibadah' => 'Fasilitas ibadah',
            ]],
            'label'  => ['label' => 'Label', 'jenis' => 'teks', 'wajib' => true, 'panjang' => 120],
            'nilai'  => ['label' => 'Nilai', 'jenis' => 'desimal', 'wajib' => true],
            'satuan' => ['label' => 'Satuan', 'jenis' => 'teks', 'panjang' => 20],
            'catatan' => ['label' => 'Catatan tambahan', 'jenis' => 'teks', 'panjang' => 160, 'bantuan' => 'Contoh: jumlah guru dan ruang kelas pada tabel sekolah.'],
            'sumber' => ['label' => 'Sumber angka', 'jenis' => 'teks', 'panjang' => 200, 'bantuan' => 'Wajib untuk data resmi, contoh: BPS, KCDA Mauk 2026, Tabel 3.1'],
            'urutan' => ['label' => 'Urutan', 'jenis' => 'angka', 'bawaan' => 0],
        ],
    ],

    'layanan' => [
        'tabel' => 'layanan',
        'judul' => 'Layanan surat',
        'keterangan' => 'Jenis layanan dan persyaratannya.',
        'urut' => 'urutan ASC, id ASC',
        'kolom' => ['nama' => 'Layanan', 'durasi' => 'Durasi', 'biaya' => 'Biaya'],
        'bidang' => [
            'nama'   => ['label' => 'Nama layanan', 'jenis' => 'teks', 'wajib' => true, 'panjang' => 160],
            'syarat' => ['label' => 'Persyaratan', 'jenis' => 'teks-panjang', 'wajib' => true, 'bantuan' => 'Satu persyaratan per baris.'],
            'durasi' => ['label' => 'Durasi', 'jenis' => 'teks', 'panjang' => 60],
            'biaya'  => ['label' => 'Biaya', 'jenis' => 'teks', 'panjang' => 60],
            'urutan' => ['label' => 'Urutan', 'jenis' => 'angka', 'bawaan' => 0],
        ],
    ],

    'halaman' => [
        'tabel' => 'halaman',
        'judul' => 'Halaman statis',
        'keterangan' => 'Isi halaman profil seperti sejarah dan visi misi.',
        'urut' => 'id ASC',
        'kolom' => ['judul' => 'Judul', 'slug' => 'Slug'],
        'bidang' => [
            'judul' => ['label' => 'Judul', 'jenis' => 'teks', 'wajib' => true, 'panjang' => 160],
            'slug'  => ['label' => 'Slug', 'jenis' => 'teks', 'wajib' => true, 'panjang' => 60, 'bantuan' => 'Dipakai sistem, contoh: sejarah.'],
            'isi'   => ['label' => 'Isi halaman', 'jenis' => 'html', 'wajib' => true],
        ],
    ],
];
