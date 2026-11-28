<?php
declare(strict_types=1);

$lanjut = (string) ($_GET['lanjut'] ?? '/admin');
?>
<div class="w-full min-h-screen flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-[440px]">
        <!-- Main Card -->
        <div class="bg-white/95 backdrop-blur-sm border border-line rounded-3xl p-8 sm:p-10 shadow-lg">
            
            <!-- Logo & Brand Header -->
            <div class="flex flex-col items-center text-center mb-8">
                <a href="<?= url('/') ?>" class="w-14 h-14 rounded-full flex items-center justify-center shadow-sm mb-4 hover:scale-105 transition-transform" aria-label="Beranda Desa">
                    <svg viewBox="0 0 32 32" class="w-14 h-14" aria-hidden="true"><circle cx="16" cy="16" r="16" fill="#F4B836"/><path d="M16 27V11" stroke="#1F3B2D" stroke-width="2.4" stroke-linecap="round"/><path d="M16 11c-4 0-5-3-5-6 4 0 5 3 5 6zM16 11c4 0 5-3 5-6-4 0-5 3-5 6zM16 18c-4 0-5-3-5-6 4 0 5 3 5 6zM16 18c4 0 5-3 5-6-4 0-5 3-5 6z" fill="#2F7A48"/></svg>
                </a>
                <h1 class="font-display text-[24px] sm:text-[26px] font-bold tracking-tight text-ink">
                    Panel Petugas Desa
                </h1>
                <p class="text-secondary text-[14px] mt-1.5 max-w-xs leading-relaxed">
                    Masuk untuk mengelola publikasi kabar, data kependudukan, dan administrasi surat Marga Mulya.
                </p>
            </div>

            <!-- Error Banner -->
            <?php if (!empty($galat)): ?>
                <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-[13.5px] flex items-start gap-3" role="alert">
                    <svg class="w-5 h-5 text-red-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <span class="font-medium leading-snug"><?= e($galat) ?></span>
                </div>
            <?php endif; ?>

            <!-- Login Form -->
            <form method="post" action="<?= url('/admin/masuk') ?>" class="space-y-4">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="lanjut" value="<?= e($lanjut) ?>">

                <!-- Email Input -->
                <div class="space-y-1.5">
                    <label for="email" class="block text-[13px] font-semibold text-ink">
                        Surel Petugas
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-tertiary">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                            </svg>
                        </div>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            required
                            autocomplete="username"
                            placeholder="admin@margamulya.desa.id"
                            autofocus
                            class="cms-input pl-10 h-11 text-base sm:text-sm font-medium"
                        >
                    </div>
                    <p class="text-[12.5px] text-secondary mt-1">Surel demo: <strong class="text-ink select-all">admin@margamulya.desa.id</strong></p>
                </div>

                <!-- Password Input -->
                <div class="space-y-1.5">
                    <label for="sandi" class="block text-[13px] font-semibold text-ink">
                        Kata Sandi
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-tertiary">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <input
                            type="password"
                            id="sandi"
                            name="sandi"
                            required
                            autocomplete="current-password"
                            placeholder="margamulya2026"
                            class="cms-input pl-10 pr-12 h-11 text-base sm:text-sm"
                        >
                        <button
                            type="button"
                            onclick="togglePasswordVisibility()"
                            class="absolute inset-y-0 right-0 w-11 flex items-center justify-center text-tertiary hover:text-ink cursor-pointer transition-colors"
                            aria-label="Tampilkan sandi"
                        >
                            <svg id="eye-icon" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                    <p class="text-[12.5px] text-secondary mt-1">Sandi demo: <strong class="text-ink select-all">margamulya2026</strong></p>
                </div>

                <!-- Submit Button -->
                <button
                    type="submit"
                    class="w-full mt-2 h-11 rounded-xl bg-ink text-white font-semibold text-sm hover:bg-neutral-800 transition-all shadow-sm active:scale-[0.99] flex items-center justify-center gap-2 cursor-pointer"
                >
                    <span>Masuk ke Panel</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </button>
            </form>

            <!-- Divider -->
            <div class="my-6 pt-6 border-t border-line flex flex-col items-center gap-3 text-center">
                <a
                    href="<?= url('/') ?>"
                    class="inline-flex items-center gap-1.5 text-[13px] font-medium text-secondary hover:text-ink transition-colors"
                >
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    <span>Kembali ke Situs Publik</span>
                </a>
            </div>
        </div>

        <!-- Village Footer Info -->
        <div class="mt-6 text-center text-[12.5px] text-tertiary">
            Pemerintah Desa Marga Mulya &middot; Kabupaten Tangerang
        </div>
    </div>
</div>

<script>
    function togglePasswordVisibility() {
        const input = document.getElementById('sandi');
        const icon = document.getElementById('eye-icon');
        if (!input || !icon) return;

        if (input.type === 'password') {
            input.type = 'text';
            icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />';
        } else {
            input.type = 'password';
            icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>';
        }
    }
</script>
