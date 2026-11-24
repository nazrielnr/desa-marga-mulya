<?php
declare(strict_types=1);

/**
 * Peta wilayah: mosaik 12 desa Kecamatan Mauk yang dibangkitkan dari tabel
 * statistik grup "kecamatan". Luas setiap bidang proporsional terhadap angka
 * resmi BPS, sehingga gambar berfungsi sebagai diagram sekaligus peta.
 *
 * Data yang dipakai adalah luas desa (km2) dari BPS, Kecamatan Mauk Dalam
 * Angka 2026, Tabel 1.1. Penduduk tiap desa disimpan pada kolom catatan.
 */

/** Baris statistik yang layak digambar, terbesar lebih dulu. */
function kelompok_wilayah(array $baris): array
{
    $baris = array_values(array_filter($baris, static fn ($b) => (float) $b['nilai'] > 0));
    usort($baris, static fn ($a, $b) => (float) $b['nilai'] <=> (float) $a['nilai']);
    return $baris;
}

/** Kelas warna petak: satu bidang disorot, sisanya memakai nada tenang. */
function warna_petak(string $label, string $sorot, int $i = 0): string
{
    // Nama pada peta ("Marga Mulya") tidak memuat kata "Desa" seperti pengaturan.
    $rapi = static fn (string $t): string => mb_strtolower(preg_replace('/^desa\s+/i', '', trim($t)) ?? '');
    if ($rapi($label) === $rapi($sorot)) {
        return 'sorot';
    }
    return 'tetangga-' . (($i % 3) + 1);
}

/**
 * Menggambar mosaik wilayah. $sorot adalah nama desa yang ditekankan
 * (biasanya desa yang sedang dibuka).
 */
function peta_wilayah(array $baris, string $sorot = '', int $lebar = 840, int $tinggi = 600): string
{
    $baris = kelompok_wilayah($baris);
    if ($baris === []) {
        return '';
    }
    // Total bidang memakai jumlah angka desa; keterangan memakai total resmi.
    $total = array_sum(array_map(static fn ($b) => (float) $b['nilai'], $baris));
    $totalResmi = (float) str_replace(',', '.', pengaturan('luas_kecamatan', '44.94'));

    // Pembagian bidang: potong rekursif pada sumbu terpanjang, mengikuti
    // ukuran tiap baris agar luas bidang sebanding dengan datanya.
    $bagi = static function (array $items, float $x, float $y, float $w, float $h, int $depth) use (&$bagi): array {
        if (count($items) === 1) {
            return [['x' => $x, 'y' => $y, 'w' => $w, 'h' => $h, 'row' => $items[0]]];
        }
        $sum = array_sum(array_map(static fn ($b) => (float) $b['nilai'], $items));
        $akum = 0.0;
        $potong = 1;
        foreach ($items as $i => $b) {
            $akum += (float) $b['nilai'];
            if ($akum >= $sum / 2) {
                $potong = max(1, min(count($items) - 1, $i + 1));
                break;
            }
        }
        $kiri = array_slice($items, 0, $potong);
        $kanan = array_slice($items, $potong);
        $porsiKiri = array_sum(array_map(static fn ($b) => (float) $b['nilai'], $kiri)) / $sum;
        // Goyangan kecil agar bidang tidak terlihat seperti tabel.
        $goyang = 0.05 * sin($x * 0.013 + $y * 0.019 + $depth * 1.7);
        $porsi = max(0.3, min(0.7, $porsiKiri + $goyang));

        if ($w >= $h) {
            $potongX = $x + $w * $porsi;
            return array_merge(
                $bagi($kiri, $x, $y, $potongX - $x, $h, $depth + 1),
                $bagi($kanan, $potongX, $y, $x + $w - $potongX, $h, $depth + 1)
            );
        }
        $potongY = $y + $h * $porsi;
        return array_merge(
            $bagi($kiri, $x, $y, $w, $potongY - $y, $depth + 1),
            $bagi($kanan, $x, $potongY, $w, $y + $h - $potongY, $depth + 1)
        );
    };

    $sel = $bagi($baris, 0.0, 0.0, (float) $lebar, (float) $tinggi, 0);

    // Lengkungan bersama: titik yang sama selalu bergeser dengan cara sama,
    // sehingga batas antar-bidang tetap rapat.
    $lengkung = static function (float $x, float $y): array {
        return [6.0 * sin($y * 0.021 + 1.2), 5.0 * sin($x * 0.017 + 0.4)];
    };
    $titik = static function (float $x, float $y) use ($lengkung): string {
        [$dx, $dy] = $lengkung($x, $y);
        return round($x + $dx, 1) . ',' . round($y + $dy, 1);
    };

    $svg = '<svg class="peta__kanvas" viewBox="0 0 ' . $lebar . ' ' . $tinggi . '" role="group" '
        . 'aria-label="Peta luas wilayah 12 desa di Kecamatan Mauk">';
    $svg .= '<defs><pattern id="kisi" width="40" height="40" patternUnits="userSpaceOnUse">'
        . '<path d="M40 0H0V40" fill="none" stroke="#0F0F0F" stroke-opacity=".06" stroke-width="1"/></pattern></defs>';
    $svg .= '<rect width="' . $lebar . '" height="' . $tinggi . '" fill="#F4F4F2"/>';
    $svg .= '<rect width="' . $lebar . '" height="' . $tinggi . '" fill="url(#kisi)"/>';

    foreach ($sel as $i => $s) {
        $row = $s['row'];
        $nilai = (float) $row['nilai'];
        $bagian = $total > 0 ? $nilai / $total : 0;
        $x0 = $s['x'];
        $y0 = $s['y'];
        $x1 = $s['x'] + $s['w'];
        $y1 = $s['y'] + $s['h'];
        $tengah = static function (float $ax, float $ay, float $bx, float $by) use ($lengkung): string {
            $mx = ($ax + $bx) / 2;
            $my = ($ay + $by) / 2;
            [$dx, $dy] = $lengkung($mx, $my);
            return round($mx + $dx * 1.5, 1) . ',' . round($my + $dy * 1.5, 1);
        };

        $d = 'M' . $titik($x0, $y0)
            . ' Q' . $tengah($x0, $y0, $x1, $y0) . ' ' . $titik($x1, $y0)
            . ' Q' . $tengah($x1, $y0, $x1, $y1) . ' ' . $titik($x1, $y1)
            . ' Q' . $tengah($x1, $y1, $x0, $y1) . ' ' . $titik($x0, $y1)
            . ' Q' . $tengah($x0, $y1, $x0, $y0) . ' ' . $titik($x0, $y0) . ' Z';

        $label = (string) $row['label'];
        $satuan = (string) $row['satuan'];
        $nilaiTeks = angka($nilai, fmod($nilai, 1) > 0 ? 2 : 0);
        $rinci = (string) ($row['catatan'] ?? '');
        $aria = $label . ', ' . $nilaiTeks . ' ' . $satuan . ', ' . persen($nilai, $total) . ' persen dari luas kecamatan'
            . ($rinci !== '' ? '. ' . $rinci : '');

        $svg .= '<g class="petak petak--' . warna_petak($label, $sorot, $i) . '" tabindex="0" role="button"'
            . ' style="--i:' . $i . '"'
            . ' data-label="' . e($label) . '" data-nilai="' . e($nilaiTeks . ' ' . $satuan) . '"'
            . ' data-persen="' . e(persen($nilai, $total)) . '"'
            . ($rinci !== '' ? ' data-rinci="' . e($rinci) . '"' : '')
            . ' aria-label="' . e($aria) . '">'
            . '<path d="' . $d . '"/>';

        // Label hanya untuk bidang yang cukup lebar, agar peta tidak penuh teks.
        if ($s['w'] > 96 && $s['h'] > 48 && $bagian > 0.012) {
            $cx = ($x0 + $x1) / 2;
            $cy = ($y0 + $y1) / 2;
            [$dx, $dy] = $lengkung($cx, $cy);
            $cx += $dx;
            $cy += $dy;
            $maksHuruf = max(5, (int) floor(($s['w'] - 22) / 9.2));
            $kata = preg_split('/\s+/', $label) ?: [];
            $baris1 = '';
            $baris2 = '';
            foreach ($kata as $k) {
                if ($baris1 === '' || mb_strlen($baris1 . ' ' . $k) <= $maksHuruf) {
                    $baris1 = $baris1 === '' ? $k : $baris1 . ' ' . $k;
                } else {
                    $baris2 = $baris2 === '' ? $k : $baris2 . ' ' . $k;
                }
            }
            $yTeks = $cy + ($baris2 !== '' ? -6 : 5);
            $svg .= '<text class="petak__label" x="' . round($cx, 1) . '" y="' . round($yTeks, 1) . '">'
                . e($baris1) . '</text>';
            if ($baris2 !== '') {
                $svg .= '<text class="petak__label" x="' . round($cx, 1) . '" y="' . round($yTeks + 19, 1) . '">'
                    . e($baris2) . '</text>';
            }
            $svg .= '<text class="petak__nilai" x="' . round($cx, 1) . '" y="' . round($yTeks + ($baris2 !== '' ? 33 : 21), 1) . '">'
                . e($nilaiTeks . ' ' . $satuan) . '</text>';
        }
        $svg .= '</g>';
    }

    // Bingkai survei, arah utara, dan skala.
    $svg .= '<rect x="0.75" y="0.75" width="' . ($lebar - 1.5) . '" height="' . ($tinggi - 1.5)
        . '" fill="none" stroke="#0F0F0F" stroke-opacity=".45" stroke-width="1.5"/>';
    $svg .= '<rect x="14" y="14" width="62" height="86" fill="#FFFFFF" fill-opacity=".92" stroke="#0F0F0F" stroke-opacity=".18"/>';
    $svg .= '<g transform="translate(45 44)" aria-hidden="true">'
        . '<path d="M0 -18 L8 6 L0 1 L-8 6 Z" fill="#0F0F0F"/>'
        . '<text x="0" y="30" text-anchor="middle" font-size="12" font-family="Inter, sans-serif" fill="#0F0F0F">U</text></g>';
    $svg .= '<rect x="12" y="' . ($tinggi - 52) . '" width="196" height="40" fill="#FFFFFF" fill-opacity=".9" stroke="#0F0F0F" stroke-opacity=".16"/>';
    $svg .= '<g transform="translate(26 ' . ($tinggi - 26) . ')" aria-hidden="true">'
        . '<rect x="0" y="0" width="76" height="5" fill="#0F0F0F"/>'
        . '<rect x="76" y="0" width="76" height="5" fill="#FFFFFF" stroke="#0F0F0F" stroke-width="1"/>'
        . '<text x="0" y="-10" font-size="12" font-family="Inter, sans-serif" fill="#0F0F0F" fill-opacity=".8">0</text>'
        . '<text x="152" y="-10" font-size="12" text-anchor="end" font-family="Inter, sans-serif" fill="#0F0F0F" fill-opacity=".8">1 km</text></g>';
    $svg .= '</svg>';

    return '<div class="peta" data-peta>'
        . $svg
        . '<p class="peta__ket" aria-live="polite" data-peta-ket>'
        . '<span class="peta__ket-isi">Kecamatan Mauk seluas ' . e(angka($totalResmi > 0 ? $totalResmi : $total, 2)) . ' kilometer persegi, terbagi ke '
        . count($baris) . ' desa dan kelurahan. Ketuk, sorot, atau fokuskan satu bidang untuk melihat rinciannya.</span>'
        . '</p>'
        . '</div>';
}
