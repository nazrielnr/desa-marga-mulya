<?php
declare(strict_types=1);

/** @var array $semua */
$kelompok = [
    'Identitas Utama Desa' => [
        'ket' => 'Nama desa, alamat kantor, dan letak geografis administratif.',
        'kunci' => ['nama_desa', 'kecamatan', 'kabupaten', 'provinsi', 'alamat', 'kode_pos', 'koordinat'],
    ],
    'Kontak & Layanan Publik' => [
        'ket' => 'Saluran komunikasi resmi untuk warga dan pengunjung.',
        'kunci' => ['telepon', 'whatsapp', 'email', 'jam_layanan'],
    ],
    'Wilayah & Geografis' => [
        'ket' => 'Informasi luas wilayah, batas daerah, dusun, dan RT.',
        'kunci' => ['luas_total', 'ketinggian', 'jumlah_dusun', 'jumlah_rt', 'jarak_kecamatan', 'jarak_kabupaten', 'peta_skala', 'tahun_data', 'batas_utara', 'batas_timur', 'batas_selatan', 'batas_barat'],
    ],
    'Musim, Sambutan & Visi Misi' => [
        'ket' => 'Status siklus panen desa, sambutan kepala desa, serta visi & misi.',
        'kunci' => ['musim_label', 'musim_tahap', 'musim_catatan', 'sambutan_judul', 'sambutan_isi', 'kepala_desa_nama', 'masa_jabatan', 'visi', 'misi'],
    ],
    'Catatan Halaman Data & Statistik' => [
        'ket' => 'Keterangan tambahan untuk tabel dan grafik pada halaman informasi publik.',
        'kunci' => ['catatan_kependudukan', 'catatan_pekerjaan', 'catatan_pendidikan', 'catatan_agama', 'catatan_kesehatan', 'catatan_pertanian', 'catatan_ekonomi', 'catatan_infrastruktur'],
    ],
];

$peta = [];
foreach ($semua as $s) {
    $peta[$s['kunci']] = $s;
}
$terpakai = [];
?>
<div class="space-y-6">

    <?php if (!empty($galat)): ?>
        <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-sm flex items-center gap-3 shadow-xs" role="alert">
            <svg class="w-5 h-5 text-red-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span class="font-medium"><?= e($galat) ?></span>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= url('/admin/pengaturan') ?>" class="space-y-8">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

        <?php foreach ($kelompok as $judulKelompok => $info): ?>
            <div class="bg-white border border-neutral-200/90 rounded-2xl p-6 sm:p-8 shadow-xs">
                <div class="border-b border-neutral-100 pb-4 mb-6">
                    <h3 class="font-display font-bold text-lg tracking-tight text-ink">
                        <?= e($judulKelompok) ?>
                    </h3>
                    <p class="text-xs text-secondary mt-0.5">
                        <?= e($info['ket']) ?>
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6">
                    <?php foreach ($info['kunci'] as $k):
                        if (!isset($peta[$k])) {
                            continue;
                        }
                        $s = $peta[$k];
                        $terpakai[$k] = true;
                        $idBidang = 'set-' . $k;
                        $panjang = mb_strlen($s['nilai']) > 90 || in_array($k, ['sambutan_isi', 'visi', 'misi', 'musim_catatan'], true);
                    ?>
                        <div class="space-y-1.5 <?= $panjang ? 'md:col-span-2' : '' ?>">
                            <div class="flex items-center justify-between">
                                <label for="<?= e($idBidang) ?>" class="block text-[13px] font-semibold text-ink">
                                    <?= e($s['keterangan'] !== '' ? $s['keterangan'] : $k) ?>
                                </label>
                                <span class="text-[10px] font-mono text-tertiary bg-neutral-100 px-1.5 py-0.5 rounded">
                                    <?= e($k) ?>
                                </span>
                            </div>

                            <?php if ($panjang): ?>
                                <textarea
                                    id="<?= e($idBidang) ?>"
                                    name="<?= e($k) ?>"
                                    rows="<?= mb_strlen($s['nilai']) > 300 ? 6 : 3 ?>"
                                    class="cms-textarea text-sm"
                                ><?= e($s['nilai']) ?></textarea>
                            <?php else: ?>
                                <input
                                    type="text"
                                    id="<?= e($idBidang) ?>"
                                    name="<?= e($k) ?>"
                                    value="<?= e($s['nilai']) ?>"
                                    class="cms-input text-sm"
                                >
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>

        <?php
        $lain = array_filter($semua, static fn ($s) => !isset($terpakai[$s['kunci']]));
        if ($lain !== []): ?>
            <div class="bg-white border border-neutral-200/90 rounded-2xl p-6 sm:p-8 shadow-xs">
                <div class="border-b border-neutral-100 pb-4 mb-6">
                    <h3 class="font-display font-bold text-lg tracking-tight text-ink">
                        Pengaturan Tambahan
                    </h3>
                    <p class="text-xs text-secondary mt-0.5">Konfigurasi lain yang tersedia dalam sistem.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <?php foreach ($lain as $s): ?>
                        <div class="space-y-1.5">
                            <label for="set-<?= e($s['kunci']) ?>" class="block text-[13px] font-semibold text-ink">
                                <?= e($s['keterangan'] !== '' ? $s['keterangan'] : $s['kunci']) ?>
                            </label>
                            <input
                                type="text"
                                id="set-<?= e($s['kunci']) ?>"
                                name="<?= e($s['kunci']) ?>"
                                value="<?= e($s['nilai']) ?>"
                                class="cms-input text-sm"
                            >
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Save Button Bar -->
        <div class="sticky bottom-4 z-20 bg-white/90 backdrop-blur-md border border-neutral-200/90 rounded-2xl p-4 shadow-lg flex items-center justify-between gap-4">
            <span class="text-xs text-secondary hidden sm:inline">
                Pastikan seluruh data telah sesuai sebelum menekan tombol simpan.
            </span>
            <button
                type="submit"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-ink text-white hover:bg-neutral-800 rounded-xl px-6 py-2.5 min-h-[44px] text-sm font-semibold transition-all shadow-sm active:scale-95 cursor-pointer sm:ml-auto"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                <span>Simpan Seluruh Pengaturan</span>
            </button>
        </div>
    </form>
</div>
