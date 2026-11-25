<?php
declare(strict_types=1);

/** Kueri baca untuk halaman publik. Semua konten berasal dari basis data. */

function semua_berita(int $batas = 20, int $mulai = 0, ?string $kategori = null): array
{
    $sql = "SELECT * FROM berita WHERE status = 'terbit' AND terbit_at <= NOW()";
    $arg = [];
    if ($kategori !== null) {
        $sql .= ' AND kategori = ?';
        $arg[] = $kategori;
    }
    $sql .= ' ORDER BY terbit_at DESC LIMIT ' . (int) $batas . ' OFFSET ' . (int) $mulai;
    $stmt = db()->prepare($sql);
    $stmt->execute($arg);
    return $stmt->fetchAll();
}

function hitung_berita(?string $kategori = null): int
{
    $sql = "SELECT COUNT(*) FROM berita WHERE status = 'terbit' AND terbit_at <= NOW()";
    $arg = [];
    if ($kategori !== null) {
        $sql .= ' AND kategori = ?';
        $arg[] = $kategori;
    }
    $stmt = db()->prepare($sql);
    $stmt->execute($arg);
    return (int) $stmt->fetchColumn();
}

function berita_slug(string $slug): ?array
{
    $stmt = db()->prepare("SELECT * FROM berita WHERE slug = ? AND status = 'terbit' AND terbit_at <= NOW() LIMIT 1");
    $stmt->execute([$slug]);
    return $stmt->fetch() ?: null;
}

function berita_sekitar(array $berita, int $batas = 3): array
{
    $stmt = db()->prepare(
        "SELECT * FROM berita WHERE status = 'terbit' AND id <> ? ORDER BY terbit_at DESC LIMIT " . (int) $batas
    );
    $stmt->execute([$berita['id']]);
    return $stmt->fetchAll();
}

function semua_galeri(int $batas = 60): array
{
    $stmt = db()->query('SELECT * FROM galeri ORDER BY urutan ASC, tanggal DESC LIMIT ' . (int) $batas);
    return $stmt->fetchAll();
}

function semua_umkm(?string $kategori = null): array
{
    $sql = 'SELECT * FROM umkm';
    $arg = [];
    if ($kategori !== null) {
        $sql .= ' WHERE kategori = ?';
        $arg[] = $kategori;
    }
    $sql .= ' ORDER BY unggulan DESC, urutan ASC, nama ASC';
    $stmt = db()->prepare($sql);
    $stmt->execute($arg);
    return $stmt->fetchAll();
}

function semua_layanan(): array
{
    return db()->query('SELECT * FROM layanan ORDER BY urutan ASC, id ASC')->fetchAll();
}

/** Kartu navigasi bergambar di beranda. */
function semua_kartu(): array
{
    return db()->query('SELECT * FROM kartu ORDER BY urutan ASC, id ASC')->fetchAll();
}

function semua_potensi(): array
{
    return db()->query('SELECT * FROM potensi ORDER BY urutan ASC, id ASC')->fetchAll();
}

function agenda_mendatang(int $batas = 5): array
{
    $stmt = db()->query(
        'SELECT * FROM agenda WHERE tanggal >= CURDATE() ORDER BY tanggal ASC LIMIT ' . (int) $batas
    );
    return $stmt->fetchAll();
}

function semua_agenda(): array
{
    return db()->query('SELECT * FROM agenda ORDER BY tanggal ASC')->fetchAll();
}

function semua_aparatur(): array
{
    return db()->query('SELECT * FROM aparatur ORDER BY urutan ASC, id ASC')->fetchAll();
}

function statistik_grup(string $grup): array
{
    $stmt = db()->prepare('SELECT * FROM statistik WHERE grup = ? ORDER BY urutan ASC, id ASC');
    $stmt->execute([$grup]);
    return $stmt->fetchAll();
}

/** Semua grup statistik sekaligus, dikelompokkan per nama grup. */
function statistik_semua(): array
{
    $keluar = [];
    foreach (db()->query('SELECT * FROM statistik ORDER BY grup, urutan, id') as $baris) {
        $keluar[$baris['grup']][] = $baris;
    }
    return $keluar;
}

function statistik_satu(string $grup, string $label): float
{
    foreach (statistik_grup($grup) as $baris) {
        if ($baris['label'] === $label) {
            return (float) $baris['nilai'];
        }
    }
    return 0.0;
}

function halaman_slug(string $slug): ?array
{
    $stmt = db()->prepare('SELECT * FROM halaman WHERE slug = ? LIMIT 1');
    $stmt->execute([$slug]);
    return $stmt->fetch() ?: null;
}

function total_nilai(array $baris): float
{
    return array_sum(array_map(static fn ($b) => (float) $b['nilai'], $baris));
}
