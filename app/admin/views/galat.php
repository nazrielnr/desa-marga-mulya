<?php
declare(strict_types=1);

/** @var string $pesan */
?>
<div class="bg-white border border-neutral-200/90 rounded-3xl p-8 sm:p-12 text-center max-w-lg mx-auto shadow-xs my-8">
    <div class="w-14 h-14 rounded-2xl bg-neutral-100 text-neutral-500 mx-auto flex items-center justify-center mb-5">
        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
        </svg>
    </div>
    <h2 class="font-display font-bold text-xl tracking-tight text-ink">
        <?= e($judul ?? 'Halaman Tidak Ditemukan') ?>
    </h2>
    <p class="text-xs sm:text-sm text-secondary mt-2 leading-relaxed">
        <?= e($pesan) ?>
    </p>
    <div class="mt-6">
        <a
            href="<?= url('/admin') ?>"
            class="inline-flex items-center gap-2 bg-ink text-white hover:bg-neutral-800 rounded-xl px-5 py-2.5 text-xs sm:text-sm font-semibold transition-all shadow-sm active:scale-95"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            <span>Kembali ke Dasbor Utama</span>
        </a>
    </div>
</div>
