// UI Helpers & Reusable Component Renderers for KenalObat

// Base path aset diturunkan sekali saat modul dimuat (tanpa literal base yang diulang di setiap fungsi).
const KO_ASSET_BASE_PATH = (() => {
  const strip = value => String(value || '').replace(/[?#].*$/, '').replace(/\/+$/, '');

  const fromScriptPath = path => {
    const base = strip(path);
    const marker = '/assets/js/components/uiComponents.js';
    if (base.endsWith(marker)) return base.slice(0, base.length - marker.length);
    const idx = base.indexOf('/assets/');
    if (idx >= 0) return base.slice(0, idx);
    return '';
  };

  try {
    if (typeof CONFIG !== 'undefined' && CONFIG) {
      const configured = CONFIG.ASSET_BASE_PATH || CONFIG.BASE_PATH;
      if (typeof configured === 'string' && configured.trim() !== '') return strip(configured.trim());
    }
  } catch (err) {
    // Konfigurasi opsional: lanjut ke turunan runtime.
  }

  if (typeof document !== 'undefined' && typeof window !== 'undefined') {
    const resolvePath = src => {
      try {
        return new URL(src, window.location.href).pathname;
      } catch (err) {
        return '';
      }
    };

    if (document.currentScript && document.currentScript.src) {
      const base = fromScriptPath(resolvePath(document.currentScript.src));
      if (base) return base;
    }

    const scriptTag = document.querySelector('script[src*="assets/js/components/uiComponents.js"]');
    if (scriptTag && scriptTag.src) {
      const base = fromScriptPath(resolvePath(scriptTag.src));
      if (base) return base;
    }

    let fallback = window.location.pathname.replace(/\/[^/]*$/, '');
    fallback = fallback.replace(/\/(pages|admin)$/, '');
    return strip(fallback);
  }

  return '';
})();

class UIComponents {
  // Base path aplikasi (dipakai controller untuk menyusun URL halaman).
  static get assetBasePath() {
    return KO_ASSET_BASE_PATH;
  }

  // Skeleton loader for cards / lists
  static renderSkeletonCards(count = 4) {
    let cards = '';
    for (let i = 0; i < count; i++) {
      cards += `
        <article class="medicine-card placeholder-glow" style="min-height: 280px; opacity: 0.7;">
          <div class="medicine-image bg-secondary-subtle d-flex align-items-center justify-content-center" style="height: 160px;">
            <div class="spinner-border text-teal spinner-border-sm" role="status"></div>
          </div>
          <div class="medicine-body p-3">
            <span class="placeholder col-4 mb-2 rounded"></span>
            <h3 class="placeholder col-8 mb-2 rounded fs-5"></h3>
            <p class="placeholder col-12 rounded"></p>
          </div>
        </article>`;
    }
    return cards;
  }

  // Skeleton loader for home category cards
  static renderCategorySkeleton(count = 4) {
    return Array.from({ length: count }, () => '<div class="category-item placeholder-glow" aria-hidden="true"><span class="placeholder col-8 rounded"></span></div>').join('');
  }

  // Category card renderer; hanya ikon + nama kategori (tanpa jumlah obat).
  static renderCategoryCard(item) {
    const icon = UIComponents.categoryIcon(item);
    const name = UIComponents.escapeHtml(item.nama_kategori || 'Kategori obat');
    const slug = encodeURIComponent(item.slug || '');

    return `
      <a class="category-item" href="${KO_ASSET_BASE_PATH}/pages/daftar-obat.php?category=${slug}">
        <i class="bi ${icon}" aria-hidden="true"></i>
        <span class="category-name">${name}</span>
      </a>`;
  }

  // Ikon kategori dipilih dari nama (bukan rotasi id) agar ikon mewakili makna label.
  static categoryIcon(item) {
    const name = String((item && item.nama_kategori) || '').toLowerCase();
    const rules = [
      [/analgesik|nyeri|sakit kepala|pusing/, 'bi-capsule-pill'],
      [/antibiotik|infeksi/, 'bi-capsule'],
      [/antihistamin|alergi|gatal/, 'bi-droplet-half'],
      [/vitamin|suplemen|multivitamin/, 'bi-prescription2'],
      [/balsem|salep|krim|topikal|oles/, 'bi-bandaid'],
      [/batuk|flu|pilek|tenggorokan/, 'bi-lungs'],
      [/maag|lambung|pencernaan|diare|sembelit/, 'bi-activity'],
      [/mata|tetes mata/, 'bi-eye'],
      [/kulit|jerawat|jamur/, 'bi-moisture'],
      [/demam|penurun panas/, 'bi-thermometer-half'],
      [/kolesterol|jantung|darah|tekanan/, 'bi-heart-pulse'],
      [/diabetes|gula/, 'bi-clipboard2-pulse']
    ];
    for (const [pattern, icon] of rules) {
      if (pattern.test(name)) return icon;
    }
    return 'bi-capsule';
  }

  // Pagination dinamis dari metadata server: { total, page, limit, total_pages }.
  static renderPagination(meta, onSelect) {
    const totalPages = Math.max(0, Number(meta && meta.total_pages) || 0);
    const currentPage = Math.min(Math.max(1, Number(meta && meta.page) || 1), Math.max(1, totalPages));

    const wrap = document.createElement('nav');
    wrap.className = 'pagination-wrap';
    wrap.setAttribute('aria-label', 'Pagination daftar obat');

    if (totalPages <= 1) {
      wrap.hidden = true;
      return wrap;
    }

    const makeButton = (label, page, extra = {}) => {
      const button = document.createElement('button');
      button.type = 'button';
      button.className = 'page-control';
      if (extra.icon) {
        button.setAttribute('aria-label', extra.label);
        button.innerHTML = `<i class="bi ${extra.icon}" aria-hidden="true"></i>`;
      } else {
        button.textContent = label;
        button.dataset.page = String(page);
      }
      if (extra.disabled) button.disabled = true;
      if (extra.active) {
        button.classList.add('active');
        button.setAttribute('aria-current', 'page');
      }
      return button;
    };

    wrap.appendChild(makeButton('', currentPage - 1, {
      icon: 'bi-chevron-left',
      label: 'Halaman sebelumnya',
      disabled: currentPage <= 1
    }));

    for (let page = 1; page <= totalPages; page += 1) {
      const button = makeButton(String(page), page, { active: page === currentPage });
      button.addEventListener('click', () => {
        if (page !== currentPage && typeof onSelect === 'function') onSelect(page);
      });
      wrap.appendChild(button);
    }

    wrap.appendChild(makeButton('', currentPage + 1, {
      icon: 'bi-chevron-right',
      label: 'Halaman berikutnya',
      disabled: currentPage >= totalPages
    }));

    const controls = [...wrap.children];
    const previous = controls[0];
    const next = controls[controls.length - 1];
    if (previous) {
      previous.addEventListener('click', () => {
        if (currentPage > 1 && typeof onSelect === 'function') onSelect(currentPage - 1);
      });
    }
    if (next) {
      next.addEventListener('click', () => {
        if (currentPage < totalPages && typeof onSelect === 'function') onSelect(currentPage + 1);
      });
    }

    return wrap;
  }

  // Skeleton loader for admin table rows
  static renderSkeletonTable(columns = 3, rows = 4) {
    let html = '';
    for (let r = 0; r < rows; r++) {
      html += '<tr>';
      for (let c = 0; c < columns; c++) {
        html += '<td><span class="placeholder col-8 rounded"></span></td>';
      }
      html += '</tr>';
    }
    return html;
  }

  // Empty state UI component
  static renderEmptyState(message = 'Data tidak ditemukan', subtext = 'Coba kata kunci atau filter lain.') {
    return `
      <div class="text-center py-5 my-4 w-100">
        <div class="mb-3" style="font-size: 2.5rem; color: var(--ko-secondary, #64748B);">
          <i class="bi bi-inbox" aria-hidden="true"></i>
        </div>
        <h5 class="fw-bold mb-1" style="color: var(--ko-navy, #142338);">${message}</h5>
        <p class="text-secondary small mb-0">${subtext}</p>
      </div>`;
  }

  // Not-found state (ID tidak ditemukan) — berbeda dari empty state dan error state.
  static renderNotFoundState(message = 'Data tidak ditemukan', subtext = 'Konten yang Anda cari tidak tersedia.') {
    return `
      <div class="text-center py-5 my-4 w-100">
        <div class="mb-3" style="font-size: 2.5rem; color: var(--ko-secondary, #64748B);">
          <i class="bi bi-file-earmark-x" aria-hidden="true"></i>
        </div>
        <h5 class="fw-bold mb-1" style="color: var(--ko-navy, #142338);">${message}</h5>
        <p class="text-secondary small mb-0">${subtext}</p>
      </div>`;
  }

  // Error state UI component
  static renderErrorState(message = 'Gagal memuat data dari server.', onRetryFnName = null) {
    return `
      <div class="alert alert-danger d-flex align-items-center justify-content-between my-3 rounded-3 shadow-sm" role="alert">
        <div class="d-flex align-items-center gap-2">
          <i class="bi bi-exclamation-triangle-fill fs-5"></i>
          <div><strong>Kesalahan:</strong> ${message}</div>
        </div>
        ${onRetryFnName ? `<button class="btn btn-sm btn-outline-danger" onclick="${onRetryFnName}()">Coba Lagi</button>` : ''}
      </div>`;
  }

  // Sumber gambar valid hanya bila string tidak kosong (null/undefined/''/'   ' ditolak).
  static hasImageSource(value) {
    return typeof value === 'string' && value.trim() !== '';
  }

  // Ubah path aset relatif menjadi path yang benar dari halaman mana pun.
  static resolveAssetUrl(path) {
    if (!UIComponents.hasImageSource(path)) return '';
    const value = path.trim();
    if (/^(?:[a-z][a-z0-9+.-]*:|\/\/)/i.test(value)) return value;
    if (value.charAt(0) === '/') return value;
    const relative = value.replace(/^\.\//, '');
    return `${KO_ASSET_BASE_PATH}/${relative}`;
  }

  // Tampilkan placeholder milik slot gambar; buat bila belum ada.
  static showImagePlaceholder(slot) {
    if (!slot) return null;
    let placeholder = slot.querySelector(':scope > .medicine-placeholder, :scope > .edu-card-placeholder, :scope > .featured-img-placeholder, :scope > .product-placeholder');
    const isNew = !placeholder;

    if (!placeholder) {
      placeholder = document.createElement('div');
      slot.appendChild(placeholder);
    }

    if (isNew || placeholder.dataset.koPlaceholder !== '1') {
      if (placeholder.classList.contains('medicine-placeholder') || slot.classList.contains('medicine-image')) {
        placeholder.className = 'medicine-placeholder d-flex flex-column align-items-center justify-content-center text-muted';
        placeholder.innerHTML = '<i class="bi bi-capsule fs-2 mb-1"></i><span class="small">Gambar belum tersedia</span>';
      } else if (placeholder.classList.contains('edu-card-placeholder') || slot.classList.contains('edu-card')) {
        placeholder.className = 'edu-card-placeholder';
        placeholder.innerHTML = '<i class="bi bi-image fs-2"></i><span>Gambar belum tersedia</span>';
      } else if (placeholder.classList.contains('featured-img-placeholder') || slot.classList.contains('featured-img-wrap')) {
        placeholder.className = 'featured-img-placeholder';
        placeholder.innerHTML = '<i class="bi bi-image fs-1"></i><span>Gambar belum tersedia</span>';
      } else {
        placeholder.className = 'product-placeholder d-flex flex-column align-items-center justify-content-center h-100';
        placeholder.innerHTML = '<i class="bi bi-capsule fs-1 text-muted"></i><span>Gambar tidak tersedia</span>';
      }
      placeholder.dataset.koPlaceholder = '1';
    }

    placeholder.hidden = false;
    placeholder.style.display = '';
    return placeholder;
  }

  // Sembunyikan elemen gambar rusak lalu tampilkan placeholder slot.
  static hideBrokenImage(img, slot) {
    if (img) {
      img.removeAttribute('src');
      img.removeAttribute('srcset');
      img.hidden = true;
    }
    return UIComponents.showImagePlaceholder(slot);
  }

  // Satu handler capture untuk error gambar: fallback maksimum satu kali, lalu placeholder.
  static initImageFallbacks() {
    if (UIComponents.imageFallbackBound || typeof document === 'undefined') return;
    UIComponents.imageFallbackBound = true;

    document.addEventListener('error', event => {
      const img = event.target;
      if (!(img instanceof HTMLImageElement)) return;

      const slot = img.closest('.medicine-image, .edu-card, .featured-img-wrap, .product-visual');
      if (!slot) return;

      const fallbackSrc = img.dataset.koFallbackSrc || '';
      const currentSrc = img.getAttribute('src') || '';

      if (fallbackSrc && img.dataset.koFallbackUsed !== '1' && currentSrc !== fallbackSrc) {
        img.dataset.koFallbackUsed = '1';
        img.setAttribute('src', fallbackSrc);
        return;
      }

      UIComponents.hideBrokenImage(img, slot);
    }, true);
  }

  // Escape teks dari API sebelum masuk markup kartu.
  static escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, character => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' })[character]);
  }

  // Medicine Card UI Renderer
    static renderMedicineCard(item) {
    const name = UIComponents.escapeHtml(item.nama_obat);
    const category = UIComponents.escapeHtml(item.nama_kategori || 'Umum');
    const description = UIComponents.escapeHtml(item.deskripsi_singkat || '');
    const detailUrl = `${KO_ASSET_BASE_PATH}/pages/detail-obat.php?id=${encodeURIComponent(item.id)}`;

    const image = UIComponents.hasImageSource(item.gambar_obat)
      ? `<img src="${UIComponents.escapeHtml(UIComponents.resolveAssetUrl(item.gambar_obat))}"
              alt="Kemasan ${name}" loading="lazy">`
      : `<div class="medicine-placeholder">
           <i class="bi bi-capsule" aria-hidden="true"></i>
           <span>Gambar belum tersedia</span>
         </div>`;

    return `
      <article class="medicine-card h-100 d-flex flex-column">
        <div class="medicine-image" style="height: 160px; overflow: hidden;">
          ${image}
        </div>
        <div class="medicine-body p-3 d-flex flex-column flex-grow-1">
          <span class="medicine-category badge bg-light mb-2 align-self-start border">${category}</span>
          <h3 class="fs-5 fw-bold mb-1">${name}</h3>
          <p class="text-secondary small mb-3 flex-grow-1">${description}</p>
          <a href="${detailUrl}" class="card-link mt-auto">
            Lihat deskripsi <i class="bi bi-arrow-right" aria-hidden="true"></i>
          </a>
        </div>
      </article>`;
  }
  // Education Card UI Renderer
  static renderEducationCard(item) {
    const hasImage = UIComponents.hasImageSource(item.gambar_thumbnail);
    const image = hasImage
      ? `<img src="${UIComponents.resolveAssetUrl(item.gambar_thumbnail)}" class="card-img-top" alt="${UIComponents.escapeHtml(item.judul_artikel)}" style="height: 180px; object-fit: cover;">`
      : '<div class="edu-card-placeholder"><i class="bi bi-image fs-2"></i><span>Gambar belum tersedia</span></div>';

    return `
      <div class="col-lg-4 col-md-6">
      <article class="edu-card card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
        ${image}
        <div class="card-body p-4 d-flex flex-column">
          <div class="d-flex align-items-center gap-2 mb-2">
            <span class="badge bg-teal-subtle text-teal fw-medium px-2 py-1 small">${UIComponents.escapeHtml(item.kategori_artikel || 'Edukasi')}</span>
            <small class="text-secondary">• ${UIComponents.escapeHtml(item.waktu_baca || '')}</small>
          </div>
          <h4 class="card-title fs-5 fw-bold mb-2">${UIComponents.escapeHtml(item.judul_artikel)}</h4>
          <p class="card-text text-secondary small mb-3 flex-grow-1">${UIComponents.escapeHtml(item.deskripsi_singkat || '')}</p>
          <div class="d-flex align-items-center justify-content-between mt-auto pt-2 border-top">
            <small class="text-muted"><i class="bi bi-calendar3 me-1"></i>${UIComponents.escapeHtml(item.tanggal_publikasi || '')}</small>
            <a href="${KO_ASSET_BASE_PATH}/pages/detail-edukasi.php?id=${encodeURIComponent(item.id)}" class="text-teal fw-semibold text-decoration-none small">Baca Selengkapnya &rarr;</a>
          </div>
        </div>
      </article>
      </div>`;
  }
}

if (typeof window !== 'undefined') {
  window.UIComponents = UIComponents;
  UIComponents.initImageFallbacks();
}
