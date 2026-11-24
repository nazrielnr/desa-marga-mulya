<div class="w-full px-5 sm:px-8 py-20 sm:py-32 flex items-center justify-center">
    <div class="max-w-xl mx-auto text-center flex flex-col items-center gap-6">
        <div class="font-display text-[64px] font-extrabold text-ink leading-none">404</div>

        <h1 class="font-display text-[32px] sm:text-[46px] font-bold tracking-tight text-ink leading-tight">
            Halaman ini tidak ada di Marga Mulya.
        </h1>

        <p class="text-[15px] sm:text-[16px] leading-relaxed text-secondary max-w-md">
            Mungkin tautan telah diperbarui, atau informasi yang Anda tuju telah dipindahkan. Silakan gunakan tautan berikut untuk melanjutkan.
        </p>

        <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
            <a href="<?= url('/') ?>" class="bg-ink hover:bg-neutral-800 text-white rounded-full px-6 py-2.5 text-[14px] font-medium transition-colors">
                Kembali ke Beranda
            </a>
            <a href="<?= url('/informasi') ?>" class="border border-line hover:border-ink text-ink rounded-full px-5 py-2.5 text-[14px] font-medium transition-colors hover:bg-subtle">
                Data Desa
            </a>
            <a href="<?= url('/layanan') ?>" class="border border-line hover:border-ink text-ink rounded-full px-5 py-2.5 text-[14px] font-medium transition-colors hover:bg-subtle">
                Layanan Surat
            </a>
            <a href="<?= url('/kontak') ?>" class="border border-line hover:border-ink text-ink rounded-full px-5 py-2.5 text-[14px] font-medium transition-colors hover:bg-subtle">
                Kontak
            </a>
        </div>
    </div>
</div>
