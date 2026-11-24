<?php
declare(strict_types=1);

/**
 * Router CMS. Semua permintaan /admin* masuk ke sini dari public/index.php.
 */

$sumber = require APP_ROOT . '/app/admin/sumber.php';
require_once APP_ROOT . '/app/admin/saring.php';
$basis = base_url() . '/admin';
$jalurAdmin = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if (base_url() !== '' && str_starts_with($jalurAdmin, base_url())) {
    $jalurAdmin = substr($jalurAdmin, strlen(base_url()));
}
$jalurAdmin = '/' . trim($jalurAdmin, '/');
$metode = $_SERVER['REQUEST_METHOD'] ?? 'GET';

/** Menampilkan view CMS. */
function admin_tampil(string $view, array $data = [], int $status = 200): void
{
    http_response_code($status);
    extract($data, EXTR_SKIP);
    if (isset($_GET['fragmen']) || isset($_GET['modal']) || (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')) {
        require APP_ROOT . '/app/admin/views/' . $view . '.php';
        return;
    }
    require APP_ROOT . '/app/admin/views/layout.php';
}

// --------------------------------------------------------------------- masuk
if ($jalurAdmin === '/admin/masuk') {
    if (masuk()) {
        redirect('/admin');
    }
    $galat = null;
    if ($metode === 'POST') {
        if (!csrf_valid($_POST['csrf'] ?? null)) {
            $galat = 'Sesi kedaluwarsa. Coba lagi.';
        } else {
            $email = trim((string) ($_POST['email'] ?? ''));
            $sandi = (string) ($_POST['sandi'] ?? '');
            $stmt = db()->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            if ($user && password_verify($sandi, $user['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['pengguna'] = [
                    'id' => (int) $user['id'],
                    'nama' => $user['nama'],
                    'email' => $user['email'],
                    'peran' => $user['peran'],
                ];
                $lanjut = (string) ($_POST['lanjut'] ?? '/admin');
                redirect(str_starts_with($lanjut, '/') ? $lanjut : '/admin');
            }
            $galat = 'Surel atau sandi tidak cocok.';
        }
    }
    admin_tampil('masuk', ['judul' => 'Masuk CMS', 'galat' => $galat]);
    exit;
}

if ($jalurAdmin === '/admin/keluar') {
    $_SESSION = [];
    session_destroy();
    redirect('/admin/masuk');
}

wajib_masuk();

// --------------------------------------------------------------------- hapus
if (preg_match('#^/admin/([a-z]+)/(\d+)/hapus$#', $jalurAdmin, $m) && isset($sumber[$m[1]]) && $metode === 'POST') {
    if (!csrf_valid($_POST['csrf'] ?? null)) {
        kilat('Sesi kedaluwarsa, data tidak dihapus.', 'galat');
        redirect('/admin/' . $m[1]);
    }
    $konfig = $sumber[$m[1]];
    $tabel = $konfig['tabel'];
    $stmt = db()->prepare("SELECT * FROM {$tabel} WHERE id = ?");
    $stmt->execute([(int) $m[2]]);
    $baris = $stmt->fetch();
    if ($baris) {
        db()->prepare("DELETE FROM {$tabel} WHERE id = ?")->execute([(int) $m[2]]);
        if (isset($baris['gambar'])) {
            hapus_berkas((string) $baris['gambar']);
        }
        kilat('Data dihapus.');
    }
    redirect('/admin/' . $m[1]);
}

// -------------------------------------------------------------- pesan masuk
if ($jalurAdmin === '/admin/pesan') {
    if ($metode === 'POST' && isset($_POST['id'])) {
        if (csrf_valid($_POST['csrf'] ?? null)) {
            db()->prepare('UPDATE pesan SET dibaca = 1 WHERE id = ?')->execute([(int) $_POST['id']]);
        }
        redirect('/admin/pesan');
    }
    $daftar = db()->query('SELECT * FROM pesan ORDER BY dibuat_at DESC')->fetchAll();
    admin_tampil('pesan', ['judul' => 'Pesan warga', 'daftar' => $daftar, 'aktif' => 'pesan']);
    exit;
}

if (preg_match('#^/admin/pesan/(\d+)/hapus$#', $jalurAdmin, $m) && $metode === 'POST') {
    if (csrf_valid($_POST['csrf'] ?? null)) {
        db()->prepare('DELETE FROM pesan WHERE id = ?')->execute([(int) $m[1]]);
        kilat('Pesan dihapus.');
    }
    redirect('/admin/pesan');
}

// ----------------------------------------------------------------- pengaturan
if ($jalurAdmin === '/admin/pengaturan') {
    $semua = db()->query('SELECT * FROM pengaturan ORDER BY kunci')->fetchAll();
    $galat = null;
    if ($metode === 'POST') {
        if (!csrf_valid($_POST['csrf'] ?? null)) {
            $galat = 'Sesi kedaluwarsa.';
        } else {
            $stmt = db()->prepare('UPDATE pengaturan SET nilai = ? WHERE kunci = ?');
            $terbaca = 0;
            foreach ($semua as $baris) {
                $kunci = $baris['kunci'];
                if (array_key_exists($kunci, $_POST)) {
                    $stmt->execute([trim((string) $_POST[$kunci]), $kunci]);
                    $terbaca++;
                }
            }
            kilat($terbaca . ' pengaturan disimpan.');
            redirect('/admin/pengaturan');
        }
    }
    admin_tampil('pengaturan', ['judul' => 'Pengaturan situs', 'semua' => $semua, 'galat' => $galat, 'aktif' => 'pengaturan']);
    exit;
}

// --------------------------------------------------------------------- daftar
if ($jalurAdmin === '/admin' || $jalurAdmin === '/admin/') {
    $hitung = static fn (string $t) => (int) db()->query("SELECT COUNT(*) FROM {$t}")->fetchColumn();
    admin_tampil('dasbor', [
        'judul' => 'Dasbor Utama',
        'aktif' => 'dasbor',
        'jumlah' => [
            'berita' => $hitung('berita'),
            'galeri' => $hitung('galeri'),
            'umkm' => $hitung('umkm'),
            'pesan' => $hitung('pesan'),
            'statistik' => $hitung('statistik'),
            'layanan' => $hitung('layanan'),
            'agenda' => $hitung('agenda'),
            'aparatur' => $hitung('aparatur'),
        ],
        'belumDibaca' => (int) db()->query('SELECT COUNT(*) FROM pesan WHERE dibaca = 0')->fetchColumn(),
        'terbaru' => db()->query("SELECT * FROM berita ORDER BY terbit_at DESC LIMIT 6")->fetchAll(),
        'pesanBaru' => db()->query('SELECT * FROM pesan ORDER BY dibuat_at DESC LIMIT 5')->fetchAll(),
        'agendaMendatang' => db()->query("SELECT * FROM agenda ORDER BY tanggal ASC LIMIT 4")->fetchAll(),
        'draf' => (int) db()->query("SELECT COUNT(*) FROM berita WHERE status = 'draf'")->fetchColumn(),
    ]);
    exit;
}

// ------------------------------------------------------------------ formulir
if (preg_match('#^/admin/([a-z]+)(?:/(\d+))?(?:/(baru|ubah))?$#', $jalurAdmin, $m) && isset($sumber[$m[1]])) {
    $nama = $m[1];
    $konfig = $sumber[$nama];
    $tabel = $konfig['tabel'];
    $id = isset($m[2]) && $m[2] !== '' ? (int) $m[2] : null;
    $aksi = $m[3] ?? '';
    $baris = [];

    if ($id !== null) {
        $stmt = db()->prepare("SELECT * FROM {$tabel} WHERE id = ? LIMIT 1");
        $stmt->execute([$id]);
        $baris = $stmt->fetch() ?: [];
        if ($baris === []) {
            admin_tampil('galat', ['judul' => 'Data tidak ditemukan', 'pesan' => 'Baris yang diminta sudah dihapus.'], 404);
            exit;
        }
    }

    $bolehUbah = $id !== null || $aksi === 'baru';

    if ($metode === 'POST' && $bolehUbah) {
        $galat = [];
        $nilai = [];
        if (!csrf_valid($_POST['csrf'] ?? null)) {
            $galat[] = 'Sesi kedaluwarsa. Muat ulang halaman.';
        }

        foreach ($konfig['bidang'] as $kolom => $def) {
            $jenis = $def['jenis'];
            if ($jenis === 'gambar') {
                $berkas = $_FILES[$kolom] ?? null;
                $lama = (string) ($baris[$kolom] ?? '');
                if ($berkas && ($berkas['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                    [$jalur, $pesan] = simpan_berkas($berkas, $nama);
                    if ($pesan !== null) {
                        $galat[] = $def['label'] . ': ' . $pesan;
                    } else {
                        $nilai[$kolom] = (string) $jalur;
                        if ($lama !== '' && $lama !== $jalur) {
                            hapus_berkas($lama);
                        }
                    }
                } elseif ($lama !== '') {
                    $nilai[$kolom] = $lama;
                } else {
                    $nilai[$kolom] = '';
                    if (!empty($def['wajib'])) {
                        $galat[] = $def['label'] . ' wajib diunggah.';
                    }
                }
                continue;
            }

            if ($jenis === 'centang') {
                $nilai[$kolom] = isset($_POST[$kolom]) ? 1 : 0;
                continue;
            }

            $mentah = trim((string) ($_POST[$kolom] ?? ''));
            if ($jenis === 'angka' || $jenis === 'desimal') {
                $mentah = str_replace(['.', ','], ['', '.'], $mentah);
                $nilai[$kolom] = $mentah === '' ? 0 : ($jenis === 'angka' ? (int) $mentah : (float) $mentah);
                continue;
            }
            if ($jenis === 'waktu') {
                $ts = strtotime($mentah);
                $nilai[$kolom] = $ts ? date('Y-m-d H:i:s', $ts) : date('Y-m-d H:i:s');
                continue;
            }
            if ($jenis === 'tanggal') {
                $ts = strtotime($mentah);
                $nilai[$kolom] = $ts ? date('Y-m-d', $ts) : date('Y-m-d');
                continue;
            }
            if ($jenis === 'slug') {
                $mentah = slugify($mentah !== '' ? $mentah : (string) ($_POST['judul'] ?? ''));
            }
            if ($jenis === 'pilihan') {
                $opsi = array_keys($def['opsi'] ?? []);
                if (!in_array($mentah, $opsi, true)) {
                    $mentah = $opsi[0] ?? '';
                }
            }
            if ($jenis === 'html') {
                $mentah = bersihkan_html($mentah);
            }
            if (!empty($def['wajib']) && $mentah === '') {
                $galat[] = $def['label'] . ' wajib diisi.';
            }
            $nilai[$kolom] = $mentah;
        }

        // Keunikan slug berita/halaman.
        if ($galat === [] && isset($konfig['bidang']['slug'])) {
            $stmt = db()->prepare("SELECT COUNT(*) FROM {$tabel} WHERE slug = ? AND id <> ?");
            $stmt->execute([$nilai['slug'], $id ?? 0]);
            if ((int) $stmt->fetchColumn() > 0) {
                $galat[] = 'Slug sudah dipakai tulisan lain. Gunakan slug berbeda.';
            }
        }

        if ($galat === []) {
            if ($id === null) {
                $kolom = array_keys($nilai);
                $sql = "INSERT INTO {$tabel} (" . implode(', ', $kolom) . ') VALUES ('
                    . implode(', ', array_fill(0, count($kolom), '?')) . ')';
                db()->prepare($sql)->execute(array_values($nilai));
                $id = (int) db()->lastInsertId();
                kilat('Data baru ditambahkan.');
            } else {
                $set = implode(', ', array_map(static fn ($k) => "{$k} = ?", array_keys($nilai)));
                $arg = array_values($nilai);
                $arg[] = $id;
                db()->prepare("UPDATE {$tabel} SET {$set} WHERE id = ?")->execute($arg);
                kilat('Perubahan disimpan.');
            }
            $tujuan = !empty($_POST['lanjut']) ? (string) $_POST['lanjut'] : ('/admin/' . $nama . '/' . $id . '/ubah');
            $tujuan = preg_replace('/([?&])(fragmen|modal)=[^&]*(&|$)/', '$1', $tujuan);
            $tujuan = rtrim($tujuan, '?&');
            redirect(str_starts_with($tujuan, '/admin') ? $tujuan : ('/admin/' . $nama));
        }

        $baris = array_merge($baris, $nilai);
        admin_tampil('formulir', [
            'judul' => ($id === null ? 'Tambah ' : 'Ubah ') . strtolower($konfig['judul']),
            'aktif' => $nama,
            'nama' => $nama,
            'konfig' => $konfig,
            'baris' => $baris,
            'id' => $id,
            'galat' => $galat,
        ]);
        exit;
    }

    // Tampilan formulir (tambah atau ubah).
    if ($bolehUbah) {
        admin_tampil('formulir', [
            'judul' => ($id === null ? 'Tambah ' : 'Ubah ') . strtolower($konfig['judul']),
            'aktif' => $nama,
            'nama' => $nama,
            'konfig' => $konfig,
            'baris' => $baris,
            'id' => $id,
            'galat' => [],
        ]);
        exit;
    }

    // Daftar data.
    $daftar = db()->query("SELECT * FROM {$tabel} ORDER BY {$konfig['urut']}")->fetchAll();
    admin_tampil('daftar', [
        'judul' => $konfig['judul'],
        'aktif' => $nama,
        'nama' => $nama,
        'konfig' => $konfig,
        'daftar' => $daftar,
    ]);
    exit;
}

admin_tampil('galat', ['judul' => 'Halaman tidak ditemukan', 'pesan' => 'Alamat CMS tidak dikenali.'], 404);
