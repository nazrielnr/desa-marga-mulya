<?php
declare(strict_types=1);

/** @var array $konfig, $baris, $galat */
/** @var string $nama */
/** @var int|null $id */

$nilaiDari = static function (array $def, array $baris) {
    return $baris[$def['kunci'] ?? ''] ?? null;
};
$isFragmen = isset($_GET['fragmen']) || isset($_GET['modal']);
$urlKembali = url('/admin/' . $nama);
?>
<div class="space-y-6">

    <!-- Error Summary Banner -->
    <?php if ($galat !== []): ?>
        <div class="p-4 sm:p-5 rounded-2xl bg-red-50 border border-red-200 text-red-900 shadow-xs" role="alert">
            <div class="flex items-center gap-2.5 font-bold text-sm">
                <svg class="w-5 h-5 text-red-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Mohon periksa kembali formulir berikut:</span>
            </div>
            <ul class="mt-2 pl-7 list-disc text-xs sm:text-sm space-y-1 text-red-800">
                <?php foreach ($galat as $g): ?>
                    <li><?= e($g) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- Main Form Container -->
    <div class="<?= $isFragmen ? '' : 'bg-white border border-neutral-200/90 rounded-2xl shadow-xs p-6 sm:p-8 lg:p-10' ?>">
        
        <?php if (!$isFragmen): ?>
            <div class="border-b border-neutral-100 pb-5 mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="font-display font-bold text-xl tracking-tight text-ink">
                        <?= e($id ? 'Perbarui Data ' . $konfig['judul'] : 'Tambah Data Baru ' . $konfig['judul']) ?>
                    </h2>
                    <p class="text-xs text-secondary mt-0.5">
                        Isi informasi di bawah ini dengan lengkap dan teliti sebelum menyimpan ke sistem.
                    </p>
                </div>
                <a
                    href="<?= $urlKembali ?>"
                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-secondary hover:text-ink transition-colors self-start sm:self-auto"
                >
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    <span>Kembali ke Daftar</span>
                </a>
            </div>
        <?php endif; ?>

        <form
            method="post"
            enctype="multipart/form-data"
            action="<?= url('/admin/' . $nama . '/' . ($id ?? 'baru') . ($id ? '/ubah' : '')) ?>"
            class="space-y-6"
        >
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="lanjut" value="<?= e($_POST['lanjut'] ?? $_GET['lanjut'] ?? $_SERVER['HTTP_REFERER'] ?? $urlKembali) ?>">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <?php foreach ($konfig['bidang'] as $kolom => $def): ?>
                    <?php
                    $jenis = $def['jenis'];
                    $nilai = $baris[$kolom] ?? ($def['bawaan'] ?? '');
                    $idBidang = 'bidang-' . $kolom;
                    $bantuan = $def['bantuan'] ?? '';
                    $isFullWidth = in_array($jenis, ['html', 'teks-panjang', 'gambar'], true) || ($def['lebar'] ?? false);
                    ?>

                    <div class="space-y-1.5 <?= $isFullWidth ? 'md:col-span-2' : '' ?>">
                        <div class="flex items-center justify-between">
                            <label for="<?= e($idBidang) ?>" class="block text-[13px] font-semibold text-ink">
                                <?= e($def['label']) ?>
                                <?php if (!empty($def['wajib'])): ?>
                                    <span class="text-red-500 font-bold ml-0.5" aria-hidden="true">*</span>
                                <?php endif; ?>
                            </label>
                            <?php if (!empty($def['panjang'])): ?>
                                <span class="text-[11px] text-tertiary">Maks. <?= (int) $def['panjang'] ?> karakter</span>
                            <?php endif; ?>
                        </div>

                        <?php if ($jenis === 'teks-panjang' || $jenis === 'html'): ?>
                            <textarea
                                id="<?= e($idBidang) ?>"
                                name="<?= e($kolom) ?>"
                                rows="<?= $jenis === 'html' ? 12 : 3 ?>"
                                <?= !empty($def['wajib']) ? 'required' : '' ?>
                                <?= !empty($def['panjang']) ? ' maxlength="' . (int) $def['panjang'] . '"' : '' ?>
                                class="cms-textarea <?= $jenis === 'html' ? 'font-mono text-xs' : '' ?>"
                            ><?= e((string) $nilai) ?></textarea>
                            <?php if ($jenis === 'html'): ?>
                                <p class="text-[11px] text-tertiary">Mendukung format HTML standar (paragraf, daftar <code>&lt;ul&gt;</code>, tautan <code>&lt;a&gt;</code>, judul). Tag berbahaya akan disaring otomatis.</p>
                            <?php endif; ?>

                        <?php elseif ($jenis === 'pilihan'): ?>
                            <select id="<?= e($idBidang) ?>" name="<?= e($kolom) ?>" class="cms-select">
                                <?php foreach ($def['opsi'] as $kunci => $label): ?>
                                    <option value="<?= e((string) $kunci) ?>"<?= (string) $nilai === (string) $kunci ? ' selected' : '' ?>><?= e($label) ?></option>
                                <?php endforeach; ?>
                            </select>

                        <?php elseif ($jenis === 'centang'): ?>
                            <label class="flex items-center gap-3 p-3.5 rounded-xl border border-neutral-200 bg-neutral-50 hover:bg-neutral-100/60 transition-colors cursor-pointer select-none">
                                <input
                                    type="checkbox"
                                    id="<?= e($idBidang) ?>"
                                    name="<?= e($kolom) ?>"
                                    value="1"
                                    <?= !empty($nilai) ? ' checked' : '' ?>
                                    class="w-4 h-4 rounded text-ink focus:ring-ink"
                                >
                                <span class="text-xs font-semibold text-ink">Aktifkan pilihan ini (tampilkan sebagai unggulan)</span>
                            </label>

                        <?php elseif ($jenis === 'gambar'): ?>
                            <div class="space-y-3">
                                <?php if (!empty($nilai)): ?>
                                    <div class="p-4 rounded-xl border border-neutral-200 bg-neutral-50/70 flex flex-col sm:flex-row items-center gap-4">
                                        <div class="w-32 h-20 rounded-lg overflow-hidden border border-neutral-200 bg-white shrink-0">
                                            <img src="<?= e(media((string) $nilai)) ?>" alt="" class="w-full h-full object-cover">
                                        </div>
                                        <div class="text-xs text-secondary space-y-1 min-w-0">
                                            <div class="font-semibold text-ink truncate">Berkas saat ini: <?= e(basename((string) $nilai)) ?></div>
                                            <div class="text-tertiary">Unggah berkas foto baru di bawah ini untuk mengganti gambar sebelumnya.</div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                <input
                                    type="file"
                                    id="<?= e($idBidang) ?>"
                                    name="<?= e($kolom) ?>"
                                    accept="image/jpeg,image/png,image/webp,image/svg+xml"
                                    class="cms-input file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-neutral-100 file:text-ink hover:file:bg-neutral-200 file:cursor-pointer"
                                >
                                <p class="text-[11px] text-tertiary">Mendukung format JPG, PNG, WebP, atau SVG (Maks. 3 MB).</p>
                            </div>

                        <?php elseif ($jenis === 'waktu'): ?>
                            <input
                                type="datetime-local"
                                id="<?= e($idBidang) ?>"
                                name="<?= e($kolom) ?>"
                                value="<?= e($nilai ? date('Y-m-d\TH:i', strtotime((string) $nilai)) : date('Y-m-d\TH:i')) ?>"
                                class="cms-input"
                            >

                        <?php elseif ($jenis === 'tanggal'): ?>
                            <input
                                type="date"
                                id="<?= e($idBidang) ?>"
                                name="<?= e($kolom) ?>"
                                value="<?= e($nilai ? date('Y-m-d', strtotime((string) $nilai)) : date('Y-m-d')) ?>"
                                class="cms-input"
                            >

                        <?php elseif ($jenis === 'angka' || $jenis === 'desimal'): ?>
                            <input
                                type="<?= $jenis === 'angka' ? 'number' : 'text' ?>"
                                inputmode="decimal"
                                id="<?= e($idBidang) ?>"
                                name="<?= e($kolom) ?>"
                                value="<?= e((string) $nilai) ?>"
                                class="cms-input"
                            >

                        <?php else: ?>
                            <input
                                type="text"
                                id="<?= e($idBidang) ?>"
                                name="<?= e($kolom) ?>"
                                value="<?= e((string) $nilai) ?>"
                                <?= !empty($def['wajib']) ? 'required' : '' ?>
                                <?= !empty($def['panjang']) ? ' maxlength="' . (int) $def['panjang'] . '"' : '' ?>
                                class="cms-input"
                            >
                        <?php endif; ?>

                        <?php if ($bantuan !== '' && $jenis !== 'gambar' && $jenis !== 'html'): ?>
                            <p class="text-[11px] text-tertiary"><?= e($bantuan) ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Form Actions Sticky / Bottom Bar -->
            <div class="pt-6 border-t border-neutral-100 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <button
                        type="submit"
                        class="inline-flex items-center gap-2 bg-ink text-white hover:bg-neutral-800 rounded-xl px-6 py-2.5 text-sm font-semibold transition-all shadow-sm active:scale-95 cursor-pointer"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        <span><?= $id ? 'Simpan Perubahan' : 'Tambahkan Data' ?></span>
                    </button>
                    <?php if ($isFragmen): ?>
                        <button
                            type="button"
                            onclick="typeof closeCmsDrawer === 'function' && closeCmsDrawer(); typeof closeCmsModal === 'function' && closeCmsModal();"
                            class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl border border-neutral-200 bg-white hover:bg-neutral-50 text-secondary hover:text-ink text-sm font-semibold transition-colors cursor-pointer"
                        >
                            Batal
                        </button>
                    <?php else: ?>
                        <a
                            href="<?= $urlKembali ?>"
                            class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl border border-neutral-200 bg-white hover:bg-neutral-50 text-secondary hover:text-ink text-sm font-semibold transition-colors"
                        >
                            Batal
                        </a>
                    <?php endif; ?>
                </div>

                <?php if ($id && !$isFragmen): ?>
                    <a
                        href="<?= url('/') ?>"
                        target="_blank"
                        rel="noopener"
                        class="inline-flex items-center gap-1 text-xs font-semibold text-secondary hover:text-ink transition-colors"
                    >
                        <span>Lihat Web Publik</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                <?php endif; ?>
            </div>
        </form>

    </div>
</div>
