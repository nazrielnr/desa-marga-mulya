<?php
/**
 * Pembantu tampilan untuk halaman Potensi & Galeri (gaya minimalis).
 * - hl_foto():  keterangan kredit foto dari manifest.json (jujur: asli desa vs ilustrasi)
 * - hl_ilus():  ilustrasi SVG buatan sendiri (bukan foto) per jenis usaha
 * - hl_jenis(): memetakan nama kategori ke jenis ilustrasi
 * File ini aman dimuat berkali-kali (require_once).
 */

if (!function_exists('hl_manifest')) {
    /** @return array<string, array<string, string>> daftar foto menurut nama berkas */
    function hl_manifest(): array
    {
        static $peta = null;
        if ($peta === null) {
            $peta = [];
            $berkas = APP_ROOT . '/public/assets/foto/manifest.json';
            if (is_file($berkas)) {
                $baris = json_decode((string) file_get_contents($berkas), true);
                foreach (is_array($baris) ? $baris : [] as $b) {
                    if (isset($b['berkas'])) {
                        $peta[(string) $b['berkas']] = $b;
                    }
                }
            }
        }
        return $peta;
    }
}

if (!function_exists('hl_foto')) {
    /**
     * Info kredit sebuah foto.
     * asli = true hanya bila manifest menyatakan lokasinya persis di desa/kecamatan ini.
     *
     * @return array{asli: bool, kredit: string, lisensi: string, tautan: string}
     */
    function hl_foto(?string $jalur): array
    {
        $nama = basename((string) $jalur);
        $m = hl_manifest()[$nama] ?? null;
        if ($m === null) {
            return ['asli' => false, 'kredit' => '', 'lisensi' => '', 'tautan' => ''];
        }
        $lokasi = strtolower((string) ($m['catatan_lokasi'] ?? ''));
        return [
            'asli'    => str_starts_with($lokasi, 'lokasi persis'),
            'kredit'  => (string) ($m['penulis'] ?? ''),
            'lisensi' => (string) ($m['lisensi'] ?? ''),
            'tautan'  => (string) ($m['halaman'] ?? ''),
        ];
    }
}

if (!function_exists('hl_jenis')) {
    function hl_jenis(string $kategori): string
    {
        $k = strtolower($kategori);
        foreach ([
            'pertanian'  => ['tani', 'padi', 'jagung', 'kebun', 'ternak'],
            'perikanan'  => ['ikan', 'nelayan', 'tambak', 'laut', 'udang', 'perikanan'],
            'kuliner'    => ['kuliner', 'makan', 'olahan', 'kue', 'minum'],
            'kerajinan'  => ['kerajinan', 'anyam', 'kriya', 'batik', 'jahit'],
        ] as $jenis => $kata) {
            foreach ($kata as $w) {
                if (str_contains($k, $w)) {
                    return $jenis;
                }
            }
        }
        return 'jasa';
    }
}

if (!function_exists('hl_ilus')) {
    /** Ilustrasi SVG orisinal (viewBox 400x300). Dekoratif, bukan foto. */
    function hl_ilus(string $jenis, string $kelas = ''): string
    {
        $o = '<svg class="hl-ilus ' . htmlspecialchars($kelas, ENT_QUOTES) . '" viewBox="0 0 400 300" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi ' . htmlspecialchars($jenis, ENT_QUOTES) . '" preserveAspectRatio="xMidYMid slice">';
        switch ($jenis) {
            case 'pertanian':
                $o .= '<rect width="400" height="300" fill="#EAF3D6"/><circle cx="318" cy="70" r="34" fill="#F2B544"/>'
                    . '<path d="M0 150 C 80 120, 160 140, 240 118 S 360 110, 400 124 V300 H0Z" fill="#CFE5A8"/>'
                    . '<path d="M0 190 C 90 166, 170 182, 250 160 S 360 156, 400 168 V300 H0Z" fill="#B6DA85"/>'
                    . '<path d="M0 232 C 100 212, 190 226, 270 208 S 370 204, 400 212 V300 H0Z" fill="#9AC86C"/>';
                for ($i = 0; $i < 9; $i++) {
                    $x = 24 + $i * 44;
                    $o .= '<g stroke="#2E7D4F" stroke-width="3" stroke-linecap="round" fill="none"><path d="M' . $x . ' 280 V248"/><path d="M' . $x . ' 256 q-9 -2 -12 -12 M' . $x . ' 256 q9 -2 12 -12"/></g>';
                }
                break;
            case 'perikanan':
                $o .= '<rect width="400" height="300" fill="#DDF0F2"/><circle cx="90" cy="68" r="30" fill="#F2B544"/>'
                    . '<path d="M0 170 H400 V300 H0Z" fill="#8FCBD4"/>'
                    . '<g fill="none" stroke="#fff" stroke-opacity=".7" stroke-width="3" stroke-linecap="round"><path d="M20 210 q20 -12 40 0 t40 0 t40 0"/><path d="M220 238 q20 -12 40 0 t40 0 t40 0"/><path d="M90 262 q20 -12 40 0 t40 0"/></g>'
                    . '<path d="M130 176 H290 L268 214 H152Z" fill="#14301F"/><path d="M210 176 V96 L268 170Z" fill="#fff"/><path d="M204 176 V110 L158 170Z" fill="#F2B544"/>';
                break;
            case 'kuliner':
                $o .= '<rect width="400" height="300" fill="#FBEFD5"/><ellipse cx="200" cy="262" rx="130" ry="14" fill="#14301F" fill-opacity=".08"/>'
                    . '<rect x="130" y="110" width="140" height="150" rx="26" fill="#fff" stroke="#E4DAB8" stroke-width="3"/>'
                    . '<rect x="120" y="86" width="160" height="34" rx="16" fill="#2E7D4F"/>';
                foreach ([[165, 170], [205, 190], [240, 165], [180, 225], [228, 232]] as [$x, $y]) {
                    $o .= '<circle cx="' . $x . '" cy="' . $y . '" r="18" fill="#F2B544"/><circle cx="' . ($x - 5) . '" cy="' . ($y - 5) . '" r="4" fill="#fff" fill-opacity=".6"/>';
                }
                break;
            case 'kerajinan':
                $o .= '<rect width="400" height="300" fill="#F3E4CB"/><ellipse cx="200" cy="266" rx="120" ry="12" fill="#14301F" fill-opacity=".08"/>'
                    . '<path d="M100 130 H300 L276 256 H124Z" fill="#D9A55B"/>'
                    . '<g stroke="#B8823A" stroke-width="4" fill="none"><path d="M108 168 H292 M114 204 H286 M120 238 H280"/><path d="M150 130 L140 256 M200 130 V256 M250 130 L260 256"/></g>'
                    . '<path d="M110 130 C 120 70, 280 70, 290 130" fill="none" stroke="#B8823A" stroke-width="9" stroke-linecap="round"/>';
                break;
            default: // jasa / warung
                $o .= '<rect width="400" height="300" fill="#E6EFF2"/><rect x="0" y="236" width="400" height="64" fill="#CFE0C5"/>'
                    . '<rect x="86" y="132" width="228" height="104" fill="#fff" stroke="#D5DED6" stroke-width="3"/>'
                    . '<path d="M70 132 L86 84 H314 L330 132Z" fill="#2E7D4F"/>';
                for ($i = 0; $i < 5; $i++) {
                    $o .= '<path d="M' . (86 + $i * 45.6) . ' 84 h22.8 l-5 48 h-22.8z" fill="#F2B544"/>';
                }
                $o .= '<rect x="120" y="164" width="62" height="72" rx="6" fill="#DDF0F2"/><rect x="214" y="164" width="84" height="38" rx="6" fill="#F3ECD5"/>';
        }
        return $o . '</svg>';
    }
}

if (!function_exists('hl_wa')) {
    /** Tautan WhatsApp dengan pesan awal; kosong bila nomor belum ada. */
    function hl_wa(string $nomor, string $pesan): string
    {
        $angka = preg_replace('/\D+/', '', $nomor);
        if ($angka === '' || $angka === null) {
            return '';
        }
        if (str_starts_with($angka, '0')) {
            $angka = '62' . substr($angka, 1);
        }
        return 'https://wa.me/' . $angka . '?text=' . rawurlencode($pesan);
    }
}