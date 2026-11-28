<?php
declare(strict_types=1);

/** @var array $konfig, $daftar */
/** @var string $nama */
?>
<div class="space-y-4">

    <!-- Table Top Toolbar & Search -->
    <div class="bg-white border border-neutral-200/90 rounded-2xl p-4 shadow-xs flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
        <!-- Search Input with Instant Client Filter -->
        <div class="relative flex-1 max-w-sm">
            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-tertiary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
                </svg>
            </div>
            <input
                type="text"
                id="cms-table-search"
                placeholder="Cari dalam daftar <?= e(strtolower($konfig['judul'])) ?>..."
                oninput="filterCmsTable(this.value)"
                class="cms-input pl-10 h-11 sm:h-10 text-base sm:text-sm font-medium"
            >
        </div>

        <div class="flex items-center justify-between sm:justify-end gap-3 text-xs text-tertiary">
            <span id="cms-row-counter" class="font-medium bg-subtle border border-line px-2.5 py-1 rounded-md text-[12px] text-secondary">
                <?= count($daftar) ?> data tercatat
            </span>
            <a
                href="<?= url('/admin/' . $nama . '/baru') ?>"
                data-cms-modal="<?= url('/admin/' . $nama . '/baru?fragmen=1') ?>"
                data-cms-title="Tambah <?= e($konfig['judul']) ?> Baru"
                class="inline-flex sm:hidden items-center gap-1.5 bg-ink text-white rounded-xl px-3 py-2 font-semibold text-xs shadow-xs cursor-pointer"
            >
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                <span>Tambah</span>
            </a>
        </div>
    </div>

    <?php if ($daftar === []): ?>
        <!-- Empty State Card -->
        <div class="bg-white border border-neutral-200/90 rounded-2xl p-12 text-center shadow-xs">
            <div class="w-12 h-12 rounded-2xl bg-neutral-100 text-neutral-400 mx-auto flex items-center justify-center mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                </svg>
            </div>
            <h3 class="font-display font-bold text-base text-ink">Belum ada data <?= e(strtolower($konfig['judul'])) ?></h3>
            <p class="text-xs text-secondary mt-1 max-w-sm mx-auto">
                Tambahkan baris data pertama agar informasi dapat langsung ditampilkan pada situs portal desa.
            </p>
            <div class="mt-6">
                <a
                    href="<?= url('/admin/' . $nama . '/baru') ?>"
                    data-cms-modal="<?= url('/admin/' . $nama . '/baru?fragmen=1') ?>"
                    data-cms-title="Tambah <?= e($konfig['judul']) ?> Baru"
                    class="inline-flex items-center gap-2 bg-ink text-white hover:bg-neutral-800 rounded-xl px-4 py-2.5 text-xs font-semibold shadow-sm transition-all cursor-pointer"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    <span>Tambah Data Baru</span>
                </a>
            </div>
        </div>
    <?php else: ?>
        <!-- Modern Data Table -->
        <div class="cms-table-wrapper">
            <div class="overflow-x-auto">
                <table class="cms-table" id="cms-main-table">
                    <thead>
                        <tr>
                            <?php foreach ($konfig['kolom'] as $label): ?>
                                <th scope="col"><?= e($label) ?></th>
                            <?php endforeach; ?>
                            <th scope="col" class="text-right pr-6">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100">
                        <?php $kelompokTerakhir = null; ?>
                        <?php foreach ($daftar as $baris): ?>
                            <?php
                            $kelompok = $konfig['kelompok'] ?? null;
                            if ($kelompok !== null && ($baris[$kelompok] ?? null) !== $kelompokTerakhir) {
                                $kelompokTerakhir = $baris[$kelompok] ?? null;
                                $labelGrup = $konfig['label_grup'][(string) $kelompokTerakhir] ?? (string) $kelompokTerakhir;
                                echo '<tr class="bg-subtle font-bold text-xs text-secondary cms-table-group-row"><td colspan="' . (count($konfig['kolom']) + 1) . '" class="py-2.5 px-4 font-display font-bold text-[12px] text-ink">'
                                    . e($labelGrup) . '</td></tr>';
                            }
                            ?>
                            <tr class="cms-data-row hover:bg-neutral-50/80 transition-colors">
                                <?php $pertama = true; ?>
                                <?php foreach (array_keys($konfig['kolom']) as $kolom): ?>
                                    <?php if (($konfig['kelompok'] ?? null) === $kolom) { continue; } ?>
                                    <td class="cms-cell-content">
                                        <?php if ($pertama): ?>
                                            <a
                                                class="font-display font-semibold text-ink hover:text-desa-800 transition-colors cursor-pointer"
                                                href="<?= url('/admin/' . $nama . '/' . $baris['id'] . '/ubah') ?>"
                                                data-cms-drawer="<?= url('/admin/' . $nama . '/' . $baris['id'] . '/ubah?fragmen=1') ?>"
                                                data-cms-title="Ubah <?= e($konfig['judul']) ?>: <?= e((string) ($baris[$kolom] ?? '')) ?>"
                                            >
                                                <?= e((string) ($baris[$kolom] ?? '')) ?>
                                            </a>
                                            <?php $pertama = false; ?>
                                        <?php else: ?>
                                            <?php
                                            $isi = $baris[$kolom] ?? '';
                                            if ($kolom === 'terbit_at' || $kolom === 'tanggal') {
                                                $isi = tanggal_id((string) $isi);
                                            }
                                            if ($kolom === 'nilai') {
                                                $isi = angka((float) $isi, fmod((float) $isi, 1) > 0 ? 1 : 0);
                                            }
                                            if ($kolom === 'grup') {
                                                $isi = $konfig['label_grup'][(string) $isi] ?? $isi;
                                            }
                                            ?>
                                            <?php if ($kolom === 'status' && in_array(strtolower((string) $isi), ['terbit', 'draf'], true)): ?>
                                                <?php $isTerbit = strtolower((string) $isi) === 'terbit'; ?>
                                                <span class="cms-badge <?= $isTerbit ? 'cms-badge--terbit' : 'cms-badge--draf' ?>">
                                                    <?= e((string) $isi) ?>
                                                </span>
                                            <?php else: ?>
                                                <?php $teksSel = trim((string) $isi); ?>
                                                <span class="<?= $teksSel === '' ? 'text-tertiary' : 'text-secondary' ?> text-sm sm:text-[15px]"><?= $teksSel === '' ? '—' : e($teksSel) ?></span>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                <?php endforeach; ?>
                                <td class="text-right pr-6 whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1">
                                        <a
                                            href="<?= url('/admin/' . $nama . '/' . $baris['id'] . '/ubah') ?>"
                                            data-cms-drawer="<?= url('/admin/' . $nama . '/' . $baris['id'] . '/ubah?fragmen=1') ?>"
                                            data-cms-title="Ubah <?= e($konfig['judul']) ?>"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-secondary hover:text-ink hover:bg-neutral-100 transition-colors cursor-pointer"
                                            title="Ubah Nilai & Data"
                                        >
                                            <svg class="w-3.5 h-3.5 text-neutral-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            <span>Ubah</span>
                                        </a>
                                        <form
                                            method="post"
                                            action="<?= url('/admin/' . $nama . '/' . $baris['id'] . '/hapus') ?>"
                                            onsubmit="return confirm('Hapus data ini? Tindakan tidak bisa dibatalkan.');"
                                            class="inline-block"
                                        >
                                            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                            <button
                                                type="submit"
                                                class="inline-flex items-center gap-1 px-2 py-1.5 rounded-lg text-xs font-semibold text-red-600 hover:text-red-700 hover:bg-red-50 transition-colors cursor-pointer"
                                                title="Hapus Data"
                                            >
                                                <svg class="w-3.5 h-3.5 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

</div>

<script>
    // Instant Client-side Search Filter for Data Table
    function filterCmsTable(query) {
        const q = query.toLowerCase().trim();
        const rows = document.querySelectorAll('#cms-main-table tbody tr.cms-data-row');
        const counter = document.getElementById('cms-row-counter');
        let visibleCount = 0;

        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            if (!q || text.includes(q)) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        if (counter) {
            counter.textContent = q ? `${visibleCount} cocok dari <?= count($daftar) ?> data` : `<?= count($daftar) ?> data tercatat`;
        }
    }
</script>
