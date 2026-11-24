/**
 * Desa Marga Mulya — Modern Editorial UI & Interactive System
 * Typography, Slider, Search, Bookmarks, Modals, Lightbox & Accessibility
 */
(function () {
  'use strict';

  // --- 1. State Management (Saved / Bookmarks) ---
  let savedIds = new Set();
  try {
    const raw = localStorage.getItem('desa_saved_kabar');
    if (raw) savedIds = new Set(JSON.parse(raw));
  } catch (e) {}

  function persistSaved() {
    try {
      localStorage.setItem('desa_saved_kabar', JSON.stringify([...savedIds]));
    } catch (e) {}
    const badge = document.getElementById('saved-count-badge');
    if (badge) {
      badge.textContent = savedIds.size;
      if (savedIds.size > 0) {
        badge.classList.remove('hidden');
        badge.classList.add('flex');
      } else {
        badge.classList.add('hidden');
        badge.classList.remove('flex');
      }
    }
    // Update any save buttons on page
    document.querySelectorAll('[data-bookmark-btn]').forEach(btn => {
      const id = btn.dataset.bookmarkBtn;
      const isSaved = savedIds.has(id);
      const svg = btn.querySelector('svg');
      if (svg) {
        if (isSaved) {
          svg.classList.add('fill-ink');
          svg.classList.remove('fill-none');
        } else {
          svg.classList.remove('fill-ink');
          svg.classList.add('fill-none');
        }
      }
    });
  }

  // Toast Function
  window.showToast = function (msg) {
    const toast = document.getElementById('toast');
    const msgEl = document.getElementById('toast-message');
    if (!toast || !msgEl) return;
    msgEl.textContent = msg;
    toast.classList.remove('translate-y-12', 'opacity-0');
    toast.classList.add('translate-y-0', 'opacity-100');
    clearTimeout(window._toastTimer);
    window._toastTimer = setTimeout(() => {
      toast.classList.add('translate-y-12', 'opacity-0');
      toast.classList.remove('translate-y-0', 'opacity-100');
    }, 2400);
  };

  // Toggle Bookmark
  window.toggleBookmark = function (id, event) {
    if (event) event.stopPropagation();
    if (savedIds.has(id)) {
      savedIds.delete(id);
      window.showToast('Dihapus dari daftar tersimpan');
    } else {
      savedIds.add(id);
      window.showToast('Disimpan ke bacaan nanti');
    }
    persistSaved();
    if (typeof window.renderFilteredLatestPosts === 'function') {
      window.renderFilteredLatestPosts();
    }
  };

  window.openBookmarkView = function () {
    const latestSection = document.getElementById('kabar-terkini') || document.getElementById('latest');
    if (latestSection) {
      if (typeof window.filterByTab === 'function') {
        window.filterByTab('Tersimpan');
      }
      latestSection.scrollIntoView({ behavior: 'smooth' });
    } else {
      window.location.href = (window.DESA_BASE_URL || '/') + 'kabar#tersimpan';
    }
  };

  // --- 2. Mobile Menu Navigation ---
  window.toggleMobileMenu = function () {
    const kepala = document.querySelector('[data-kepala]');
    const menu = document.getElementById('mobile-menu') || document.querySelector('[data-menu]');
    const btn = document.getElementById('mobile-menu-btn') || document.querySelector('[data-menu-tombol]');
    const topLine = document.getElementById('ham-top');
    const botLine = document.getElementById('ham-bottom');
    if (!menu || !btn) return;

    const isHidden = menu.classList.contains('hidden');
    if (isHidden) {
      menu.classList.remove('hidden');
      if (kepala) kepala.dataset.terbuka = 'true';
      btn.setAttribute('aria-expanded', 'true');
      if (topLine) {
        topLine.style.top = '5px';
        topLine.style.transform = 'rotate(45deg)';
      }
      if (botLine) {
        botLine.style.bottom = '5px';
        botLine.style.transform = 'rotate(-45deg)';
      }
    } else {
      window.closeMobileMenu();
    }
  };

  window.closeMobileMenu = function () {
    const kepala = document.querySelector('[data-kepala]');
    const menu = document.getElementById('mobile-menu') || document.querySelector('[data-menu]');
    const btn = document.getElementById('mobile-menu-btn') || document.querySelector('[data-menu-tombol]');
    const topLine = document.getElementById('ham-top');
    const botLine = document.getElementById('ham-bottom');
    if (menu) menu.classList.add('hidden');
    if (kepala) kepala.dataset.terbuka = 'false';
    if (btn) btn.setAttribute('aria-expanded', 'false');
    if (topLine) {
      topLine.style.top = '0';
      topLine.style.transform = 'none';
    }
    if (botLine) {
      botLine.style.bottom = '0';
      botLine.style.transform = 'none';
    }
  };

  // --- 3. Live Search Modal ---
  window.openSearchModal = function () {
    const modal = document.getElementById('search-modal');
    if (!modal) return;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';
    const input = document.getElementById('search-input');
    if (input) {
      input.value = '';
      window.handleLiveSearch('');
      setTimeout(() => input.focus(), 60);
    }
  };

  window.closeSearchModal = function () {
    const modal = document.getElementById('search-modal');
    if (!modal) return;
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.style.overflow = '';
  };

  window.handleLiveSearch = function (query) {
    const q = (query || '').trim().toLowerCase();
    const resultsEl = document.getElementById('search-results');
    if (!resultsEl) return;

    const data = window.DESA_SEARCH_INDEX || [];
    const matches = q
      ? data.filter(item =>
          item.judul.toLowerCase().includes(q) ||
          item.ket.toLowerCase().includes(q) ||
          item.tag.toLowerCase().includes(q) ||
          item.tipe.toLowerCase().includes(q)
        )
      : data.slice(0, 6);

    if (matches.length === 0) {
      resultsEl.innerHTML = `
        <div class="p-8 text-center text-[14px] text-secondary">
          Tidak ditemukan hasil untuk "${query}". Coba kata kunci lain seperti "surat", "panen", "bambu", atau "posyandu".
        </div>
      `;
      return;
    }

    resultsEl.innerHTML = matches.map(item => `
      <a
        href="${item.url}"
        class="w-full text-left p-3.5 rounded-xl hover:bg-subtle flex items-center gap-3.5 transition-colors cursor-pointer group"
      >
        <div class="w-10 h-10 rounded-xl bg-subtle flex items-center justify-center shrink-0 border border-line text-ink">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
          </svg>
        </div>
        <div class="min-w-0 flex-1">
          <div class="flex items-center gap-2 text-[11px] text-tertiary mb-0.5">
            <span class="font-medium text-ink">${item.tipe}</span>
            <span>·</span>
            <span>${item.tag}</span>
          </div>
          <div class="font-display text-[15px] font-semibold text-ink group-hover:text-neutral-600 truncate">
            ${item.judul}
          </div>
          <div class="text-[12.5px] text-secondary truncate">
            ${item.ket}
          </div>
        </div>
        <svg class="w-4 h-4 text-tertiary group-hover:text-ink shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
        </svg>
      </a>
    `).join('');
  };

  // --- 4. Quick Article Reader Modal ---
  let currentArticleSlug = '';
  window.openArticleModal = function (slug, judul, kategori, dateAuthor, ringkasan, gambarUrl) {
    const modal = document.getElementById('article-modal');
    if (!modal) {
      if (slug) window.location.href = (window.DESA_BASE_URL || '/') + 'kabar/' + slug;
      return;
    }
    currentArticleSlug = slug;
    document.getElementById('modal-article-cat').textContent = kategori || 'Kabar Desa';

    const isSaved = savedIds.has(slug);
    const bmBtn = document.getElementById('modal-bookmark-btn');
    if (bmBtn) {
      bmBtn.textContent = isSaved ? 'Tersimpan' : 'Simpan';
      bmBtn.onclick = () => {
        window.toggleBookmark(slug);
        bmBtn.textContent = savedIds.has(slug) ? 'Tersimpan' : 'Simpan';
      };
    }

    const contentEl = document.getElementById('article-modal-content');
    contentEl.innerHTML = `
      <div class="px-6 sm:px-10 pt-8 pb-6">
        <div class="flex items-center gap-2 text-[13px] text-secondary mb-3">
          <span>${dateAuthor || 'Marga Mulya'}</span>
          <span>·</span>
          <span class="font-semibold text-ink">${kategori || 'Kabar'}</span>
        </div>
        <h2 class="font-display text-[26px] sm:text-[34px] font-bold tracking-tight leading-[1.15] text-ink mb-4">
          ${judul || ''}
        </h2>
        <p class="text-[15.5px] sm:text-[16.5px] leading-relaxed text-secondary">
          ${ringkasan || ''}
        </p>
      </div>
      ${gambarUrl ? `
        <div class="px-6 sm:px-10 mb-8">
          <div class="w-full aspect-[16/9] rounded-2xl overflow-hidden bg-subtle">
            <img src="${gambarUrl}" alt="${judul}" class="w-full h-full object-cover">
          </div>
        </div>
      ` : ''}
      <div class="px-6 sm:px-10 pb-8 flex flex-col sm:flex-row items-center justify-between gap-4 border-t border-line pt-6">
        <a href="${(window.DESA_BASE_URL || '/') + 'kabar/' + slug}" class="inline-flex items-center gap-2 bg-ink text-white px-5 py-2.5 rounded-full text-[13px] font-medium hover:bg-neutral-800 transition-colors">
          <span>Buka Halaman Lengkap</span>
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </a>
        <button type="button" onclick="closeArticleModal()" class="text-[13px] text-secondary hover:text-ink font-medium cursor-pointer">
          Tutup Pembaca
        </button>
      </div>
    `;

    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.getElementById('article-modal-scroll').scrollTop = 0;
    document.body.style.overflow = 'hidden';
  };

  window.closeArticleModal = function () {
    const modal = document.getElementById('article-modal');
    if (!modal) return;
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.style.overflow = '';
  };

  window.copyArticleLink = function () {
    const url = currentArticleSlug
      ? `${window.location.origin}${window.DESA_BASE_URL || '/'}kabar/${currentArticleSlug}`
      : window.location.href;
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(url).then(() => {
        window.showToast('Tautan kabar berhasil disalin');
      }).catch(() => {
        window.showToast('Tautan kabar disalin');
      });
    } else {
      window.showToast('Tautan kabar disalin');
    }
  };

  // --- 5. Contact & Info Modals ---
  window.openContactModal = function () {
    const modal = document.getElementById('contact-modal');
    if (!modal) return;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';
  };

  window.closeContactModal = function () {
    const modal = document.getElementById('contact-modal');
    if (!modal) return;
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.style.overflow = '';
  };

  window.openInfoModal = function (title) {
    const modal = document.getElementById('info-modal');
    if (!modal) return;
    document.getElementById('info-modal-title').textContent = title;
    const bodyEl = document.getElementById('info-modal-body');

    if (title.includes('Tentang')) {
      bodyEl.innerHTML = `
        <p>Desa Marga Mulya adalah salah satu desa di Kecamatan Mauk, Kabupaten Tangerang, Provinsi Banten.</p>
        <p>Dimekarkan dari Desa Ketapang pada 28 September 1983, desa ini kini menaungi 6 RW dan 25 RT dengan luas wilayah 6,14 kilometer persegi di dataran rendah Mauk.</p>
        <p>Situs resmi ini dibangun untuk menyediakan akses data terbuka, memudahkan pengurusan surat menyurat, dan mempublikasikan potensi unggulan pertanian serta UMKM warga.</p>
      `;
    } else if (title.includes('Privasi')) {
      bodyEl.innerHTML = `
        <p>Pemerintah Desa Marga Mulya berkomitmen melindungi privasi seluruh warga dan pengunjung situs.</p>
        <p>Data pribadi yang dikirimkan melalui formulir kontak atau permohonan surat hanya digunakan untuk keperluan pelayanan administrasi pemerintahan dan tidak pernah dibagikan kepada pihak ketiga.</p>
        <p>Fitur penanda kabar tersimpan dijalankan sepenuhnya di peramban lokal perangkat Anda.</p>
      `;
    } else {
      bodyEl.innerHTML = `
        <p>Seluruh layanan pengurusan surat administrasi di Kantor Desa Marga Mulya tidak dipungut biaya apa pun (gratis).</p>
        <p>Warga diharapkan membawa dokumen asli dan salinan sesuai persyaratan yang tertera pada panduan layanan surat desa.</p>
        <p>Seluruh materi tulisan dan publikasi data statistik terbuka dapat dikutip dengan menyertakan tautan sumber resmi Pemerintah Desa Marga Mulya.</p>
      `;
    }

    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';
  };

  window.closeInfoModal = function () {
    const modal = document.getElementById('info-modal');
    if (!modal) return;
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.style.overflow = '';
  };

  // --- 6. Peta Lahan Interactivity ---
  function initPetaLahan() {
    const peta = document.querySelector('[data-peta]');
    if (!peta) return;
    const ket = peta.querySelector('[data-peta-ket]');
    const asli = ket ? ket.innerHTML : '';

    const tampil = (petak) => {
      if (!ket || !petak) return;
      const label = petak.dataset.label || '';
      const nilai = petak.dataset.nilai || '';
      const persen = petak.dataset.persen || '';
      const rinci = petak.dataset.rinci ? ' ' + petak.dataset.rinci + '.' : '';
      ket.innerHTML = '<span class="peta__ket-isi"><strong>' + label + '</strong> — ' + nilai +
        ' dari total luas desa (' + persen + ' persen).' + rinci + '</span>';
    };

    peta.querySelectorAll('.petak').forEach((petak) => {
      petak.addEventListener('mouseenter', () => tampil(petak));
      petak.addEventListener('click', () => tampil(petak));
      petak.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          tampil(petak);
        }
      });
    });

    peta.addEventListener('focusin', (e) => {
      const petak = e.target.closest('.petak');
      if (petak) tampil(petak);
    });
    peta.addEventListener('focusout', () => { if (ket) ket.innerHTML = asli; });
    peta.addEventListener('mouseleave', () => { if (ket) ket.innerHTML = asli; });
  }

  // --- 7. Akordeon Layanan ---
  function initAkordeon() {
    document.querySelectorAll('[data-akordeon]').forEach((tombol) => {
      tombol.addEventListener('click', () => {
        const targetId = tombol.getAttribute('aria-controls');
        const target = document.getElementById(targetId);
        if (!target) return;
        const terbuka = tombol.getAttribute('aria-expanded') === 'true';
        tombol.setAttribute('aria-expanded', terbuka ? 'false' : 'true');
        target.hidden = terbuka;
      });
    });
  }

  // --- 8. Galeri Lightbox (Bingkai) ---
  function initGaleri() {
    const bingkai = document.querySelector('[data-bingkai]');
    if (!bingkai) return;
    const gambar = bingkai.querySelector('[data-bingkai-gambar]');
    const ket = bingkai.querySelector('[data-bingkai-ket]');
    const tutupTombol = bingkai.querySelector('[data-bingkai-tutup]');
    let terakhir = null;

    const tutup = () => {
      bingkai.hidden = true;
      bingkai.classList.add('hidden');
      bingkai.classList.remove('flex');
      document.body.style.overflow = '';
      if (terakhir) terakhir.focus();
    };

    document.querySelectorAll('[data-galeri]').forEach((tombol) => {
      tombol.addEventListener('click', () => {
        terakhir = tombol;
        gambar.src = tombol.dataset.galeri;
        gambar.alt = tombol.dataset.alt || '';
        ket.textContent = tombol.dataset.keterangan || '';
        bingkai.hidden = false;
        bingkai.classList.remove('hidden');
        bingkai.classList.add('flex');
        document.body.style.overflow = 'hidden';
        if (tutupTombol) tutupTombol.focus();
      });
    });

    if (tutupTombol) tutupTombol.addEventListener('click', tutup);
    bingkai.addEventListener('click', (e) => {
      if (e.target === bingkai) tutup();
    });
  }

  // --- 9. Section Scroll Spy (Indeks) ---
  function initIndeks() {
    const indeks = document.querySelector('[data-indeks]');
    if (indeks && 'IntersectionObserver' in window) {
      const tautan = Array.from(indeks.querySelectorAll('a[href^="#"]'));
      const bagian = tautan
        .map((a) => document.querySelector(a.getAttribute('href')))
        .filter(Boolean);

      const pengamat = new IntersectionObserver((entri) => {
        entri.forEach((e) => {
          if (!e.isIntersecting) return;
          tautan.forEach((a) => {
            a.classList.remove('bg-ink', 'text-white');
            a.classList.add('text-secondary');
            a.removeAttribute('aria-current');
          });
          const aktif = tautan.find((a) => a.getAttribute('href') === '#' + e.target.id);
          if (aktif) {
            aktif.classList.add('bg-ink', 'text-white');
            aktif.classList.remove('text-secondary');
            aktif.setAttribute('aria-current', 'true');
          }
        });
      }, { rootMargin: '-128px 0px -70% 0px', threshold: 0 });

      bagian.forEach((b) => pengamat.observe(b));
    }
  }

  // --- 10. Scroll Entrance Reveal Observer ---
  function initReveal() {
    if (!('IntersectionObserver' in window)) {
      document.querySelectorAll('.reveal').forEach(el => el.classList.add('is-visible'));
      return;
    }
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.08 });
    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
  }

  // --- 11. Global Keyboard Listeners ---
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      window.closeSearchModal();
      window.closeArticleModal();
      window.closeContactModal();
      window.closeInfoModal();
      window.closeMobileMenu();
      const bingkai = document.querySelector('[data-bingkai]');
      if (bingkai && !bingkai.hidden) {
        bingkai.hidden = true;
        bingkai.classList.add('hidden');
        bingkai.classList.remove('flex');
        document.body.style.overflow = '';
      }
    }
  });

  // Modal Backdrop Click Listeners
  ['search-modal', 'article-modal', 'contact-modal', 'info-modal'].forEach(id => {
    const el = document.getElementById(id);
    if (el) {
      el.addEventListener('click', (e) => {
        if (e.target === el) {
          el.classList.add('hidden');
          el.classList.remove('flex');
          document.body.style.overflow = '';
        }
      });
    }
  });

  // Newsletter subscribe demo handler
  window.handleVillageSubscribe = function (e) {
    e.preventDefault();
    const input = document.getElementById('village-newsletter-contact');
    const consent = document.getElementById('village-newsletter-consent');
    const feedback = document.getElementById('village-newsletter-feedback');
    if (!input || !input.value.trim() || (consent && !consent.checked)) {
      if (feedback) {
        feedback.className = 'text-[13px] font-medium px-4 py-2.5 rounded-xl bg-white/10 text-red-300';
        feedback.textContent = 'Harap isi kontak Anda dan setujui ketentuan privasi.';
        feedback.classList.remove('hidden');
      }
      return;
    }
    if (feedback) {
      feedback.className = 'text-[13px] font-medium px-4 py-2.5 rounded-xl bg-white/10 text-white';
      feedback.textContent = `Terima kasih! Kontak ${input.value.trim()} telah terdaftar untuk siaran kabar resmi desa.`;
      feedback.classList.remove('hidden');
    }
    window.showToast('Berhasil berlangganan siaran desa');
    input.value = '';
    if (consent) consent.checked = false;
  };

  // --- Floating Header Scroll & Interactive System ---
  function initHeaderMelayang() {
    const pill = document.getElementById('navbar-pill');
    if (!pill) return;
    let ticking = false;
    const updateScroll = () => {
      if (window.scrollY > 20) {
        pill.classList.add('is-scrolled');
      } else {
        pill.classList.remove('is-scrolled');
      }
      ticking = false;
    };
    window.addEventListener('scroll', () => {
      if (!ticking) {
        window.requestAnimationFrame(updateScroll);
        ticking = true;
      }
    }, { passive: true });
    updateScroll();

    // Close mobile menu when clicking outside
    document.addEventListener('click', (e) => {
      const kepala = document.querySelector('[data-kepala]');
      if (kepala && kepala.dataset.terbuka === 'true') {
        const menu = document.getElementById('mobile-menu');
        const btn = document.getElementById('mobile-menu-btn');
        if (menu && btn && !menu.contains(e.target) && !btn.contains(e.target)) {
          window.closeMobileMenu();
        }
      }
    });

    // Close mobile menu on Escape key
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        const kepala = document.querySelector('[data-kepala]');
        if (kepala && kepala.dataset.terbuka === 'true') {
          window.closeMobileMenu();
        }
      }
    });

    // Dismiss announcement pill handler
    window.tutupPengumuman = function () {
      const el = document.getElementById('pengumuman-bar');
      if (!el) return;
      el.style.opacity = '0';
      el.style.transform = 'translateY(-8px)';
      setTimeout(() => {
        el.style.display = 'none';
      }, 250);
      try {
        sessionStorage.setItem('desa_pengumuman_tertutup', '1');
      } catch (e) {}
    };

    try {
      if (sessionStorage.getItem('desa_pengumuman_tertutup') === '1') {
        const el = document.getElementById('pengumuman-bar');
        if (el) el.style.display = 'none';
      }
    } catch (e) {}
  }

  // --- Initializer ---
  window.addEventListener('DOMContentLoaded', () => {
    persistSaved();
    initHeaderMelayang();
    initPetaLahan();
    initAkordeon();
    initGaleri();
    initIndeks();
    initReveal();
  });
})();
