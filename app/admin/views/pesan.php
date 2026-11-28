<?php
declare(strict_types=1);

/** @var array $daftar */
$totalPesan = count($daftar);
$totalBelumDibaca = count(array_filter($daftar, static fn ($p) => empty($p['dibaca'])));
$totalSudahDibaca = $totalPesan - $totalBelumDibaca;
?>
<div class="space-y-6">

    <!-- Top Status & Filter Toolbar -->
    <div class="bg-white border border-neutral-200/90 rounded-2xl p-4 sm:p-5 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        
        <!-- Filter Tabs -->
        <div class="flex flex-wrap items-center gap-1.5 p-1 rounded-xl bg-neutral-100 self-start md:self-auto text-xs font-semibold">
            <button
                type="button"
                onclick="filterPesanTab('semua')"
                id="tab-semua"
                class="px-3.5 py-1.5 rounded-lg transition-all duration-150 bg-white text-ink shadow-xs"
            >
                Semua (<?= $totalPesan ?>)
            </button>
            <button
                type="button"
                onclick="filterPesanTab('belum')"
                id="tab-belum"
                class="px-3.5 py-1.5 rounded-lg text-secondary hover:text-ink transition-all duration-150 flex items-center gap-1.5"
            >
                <span>Belum Dibaca</span>
                <?php if ($totalBelumDibaca > 0): ?>
                    <span class="px-1.5 py-0.5 rounded text-[10px] bg-red-600 text-white font-bold">
                        <?= $totalBelumDibaca ?>
                    </span>
                <?php endif; ?>
            </button>
            <button
                type="button"
                onclick="filterPesanTab('sudah')"
                id="tab-sudah"
                class="px-3.5 py-1.5 rounded-lg text-secondary hover:text-ink transition-all duration-150"
            >
                Sudah Dibaca (<?= $totalSudahDibaca ?>)
            </button>
        </div>

        <!-- Search Input -->
        <div class="relative w-full md:w-72">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-tertiary">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
            </div>
            <input
                type="text"
                placeholder="Cari pengirim atau subjek..."
                oninput="cariPesan(this.value)"
                class="cms-input pl-9 h-10 sm:h-9 text-base sm:text-xs"
            >
        </div>
    </div>

    <!-- Messages Feed -->
    <?php if ($daftar === []): ?>
        <div class="bg-white border border-neutral-200/90 rounded-2xl p-12 text-center shadow-xs">
            <div class="w-12 h-12 rounded-2xl bg-neutral-100 text-neutral-400 mx-auto flex items-center justify-center mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            <h3 class="font-display font-bold text-base text-ink">Kotak Masuk Masih Kosong</h3>
            <p class="text-xs text-secondary mt-1 max-w-sm mx-auto">
                Pesan dan pertanyaan dari formulir kontak masyarakat di situs publik akan otomatis masuk ke sini.
            </p>
        </div>
    <?php else: ?>
        <div class="space-y-4" id="pesan-container">
            <?php foreach ($daftar as $p): ?>
                <?php
                $isBaru = empty($p['dibaca']);
                $cleanWa = preg_replace('/[^0-9]/', '', $p['telepon'] ?? '');
                if ($cleanWa !== '' && str_starts_with($cleanWa, '0')) {
                    $cleanWa = '62' . substr($cleanWa, 1);
                }
                ?>
                <article
                    id="pesan-<?= e((string) $p['id']) ?>"
                    class="kartu-pesan bg-white border border-neutral-200/90 rounded-2xl p-5 sm:p-6 shadow-xs transition-all <?= $isBaru ? 'ring-2 ring-emerald-500/30 border-emerald-400 bg-emerald-50/[0.04]' : '' ?>"
                    data-status="<?= $isBaru ? 'belum' : 'sudah' ?>"
                >
                    <!-- Header -->
                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 pb-4 border-b border-neutral-100">
                        <div class="flex items-start gap-3.5">
                            <div class="w-10 h-10 rounded-full <?= $isBaru ? 'bg-desa-800 text-white' : 'bg-neutral-100 text-neutral-600' ?> flex items-center justify-center font-bold text-sm shrink-0">
                                <?= strtoupper(substr($p['nama'], 0, 1)) ?>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <h3 class="font-display font-bold text-base text-ink leading-tight">
                                        <?= e($p['subjek']) ?>
                                    </h3>
                                    <?php if ($isBaru): ?>
                                        <span class="cms-badge bg-red-100 text-red-700 border border-red-200">
                                            Baru
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <div class="flex flex-wrap items-center gap-2 mt-1 text-xs text-secondary">
                                    <span class="font-semibold text-ink"><?= e($p['nama']) ?></span>
                                    <?php if ($p['email'] !== ''): ?>
                                        <span>&middot;</span>
                                        <a href="mailto:<?= e($p['email']) ?>" class="hover:text-ink underline"><?= e($p['email']) ?></a>
                                    <?php endif; ?>
                                    <?php if ($p['telepon'] !== ''): ?>
                                        <span>&middot;</span>
                                        <span class="font-medium"><?= e($p['telepon']) ?></span>
                                    <?php endif; ?>
                                    <span>&middot;</span>
                                    <span class="text-tertiary"><?= e(tanggal_id($p['dibuat_at'], true)) ?></span>
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex flex-wrap items-center gap-2 self-start sm:self-auto shrink-0">
                            <?php if ($isBaru): ?>
                                <form method="post" action="<?= url('/admin/pesan') ?>" class="inline-block">
                                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="id" value="<?= e((string) $p['id']) ?>">
                                    <button
                                        type="submit"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200 hover:bg-emerald-100 transition-colors cursor-pointer"
                                    >
                                        <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        <span>Tandai Dibaca</span>
                                    </button>
                                </form>
                            <?php endif; ?>

                            <?php if ($cleanWa !== ''): ?>
                                <a
                                    href="https://wa.me/<?= e($cleanWa) ?>?text=Halo%20<?= urlencode($p['nama']) ?>,%20kami%20dari%20Pemerintah%20Desa%20Marga%20Mulya%20merespon%20pesan%20Anda%20mengenai:%20<?= urlencode($p['subjek']) ?>"
                                    target="_blank"
                                    rel="noopener"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-emerald-600 hover:bg-emerald-700 text-white transition-colors cursor-pointer"
                                >
                                    <span>Balas WA</span>
                                </a>
                            <?php endif; ?>

                            <?php if ($p['email'] !== ''): ?>
                                <a
                                    href="mailto:<?= e($p['email']) ?>?subject=Re:%20<?= urlencode($p['subjek']) ?>"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold border border-neutral-200 bg-white hover:bg-neutral-50 text-secondary hover:text-ink transition-colors"
                                >
                                    <span>Surel</span>
                                </a>
                            <?php endif; ?>

                            <form
                                method="post"
                                action="<?= url('/admin/pesan/' . $p['id'] . '/hapus') ?>"
                                onsubmit="return confirm('Hapus pesan ini dari arsip?');"
                                class="inline-block"
                            >
                                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                <button
                                    type="submit"
                                    class="p-1.5 rounded-lg text-neutral-400 hover:text-red-600 hover:bg-red-50 transition-colors cursor-pointer"
                                    title="Hapus Pesan"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Message Body -->
                    <div class="pt-4 text-xs sm:text-sm text-ink leading-relaxed whitespace-pre-line max-w-4xl">
                        <?= e($p['isi']) ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>

<script>
    function filterPesanTab(mode) {
        const tabs = ['semua', 'belum', 'sudah'];
        tabs.forEach(t => {
            const btn = document.getElementById('tab-' + t);
            if (t === mode) {
                btn.className = 'px-3.5 py-1.5 rounded-lg transition-all duration-150 bg-white text-ink shadow-xs font-semibold';
            } else {
                btn.className = 'px-3.5 py-1.5 rounded-lg text-secondary hover:text-ink transition-all duration-150 font-semibold';
            }
        });

        const cards = document.querySelectorAll('.kartu-pesan');
        cards.forEach(card => {
            const status = card.dataset.status;
            if (mode === 'semua' || status === mode) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    }

    function cariPesan(query) {
        const q = query.toLowerCase().trim();
        const cards = document.querySelectorAll('.kartu-pesan');
        cards.forEach(card => {
            const text = card.innerText.toLowerCase();
            if (!q || text.includes(q)) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    }
</script>
