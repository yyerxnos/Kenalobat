// KenalObat Frontend App Controller.
// Satu sumber data (REST API lewat Service -> DataRepository) dan satu renderer (UIComponents).
// Halaman publik tidak dapat jatuh ke data contoh: kegagalan selalu jadi error state,
// data kosong selalu jadi empty state, ID tidak ditemukan selalu jadi not-found state.

class AppController {
  static init() {
    document.addEventListener('DOMContentLoaded', () => {
      AppController.initSidebarNavigation();
      AppController.initSidebarFallback();

      const page = AppController.getCurrentPage();
      switch (page) {
        case 'index':
          AppController.initHome();
          break;
        case 'daftar-obat':
          AppController.initCatalog();
          break;
        case 'detail-obat':
          AppController.initDetail();
          break;
        case 'edukasi':
          AppController.initEducation();
          break;
        case 'detail-edukasi':
          AppController.initEducationDetail();
          break;
        default:
          break;
      }
    });
  }

  static getCurrentPage() {
    const path = window.location.pathname.split('/').pop();
    if (!path || path === '' || path === 'index.html' || path === 'index.php') return 'index';
    return path.replace(/\.(html|php)$/, '');
  }

  // ---------------------------------------------------------------
  // Helper state
  // ---------------------------------------------------------------

  // Empty state untuk daftar kosong (HTTP 200 + data []).
  static emptyMessage(kind, context) {
    const messages = {
      category: ['Belum ada kategori', 'Kategori obat akan tampil setelah ditambahkan melalui Dashboard Admin.'],
      medicine: ['Belum ada obat', 'Data obat akan tampil setelah ditambahkan melalui Dashboard Admin.'],
      featured: ['Belum ada obat pilihan', 'Obat pilihan akan tampil setelah ditandai sebagai unggulan melalui Dashboard Admin.'],
      education: ['Belum ada artikel edukasi', 'Artikel akan tampil setelah diterbitkan melalui Dashboard Admin.'],
      search: ['Tidak ada hasil', 'Coba kata kunci lain atau pilih kategori berbeda.']
    };
    if (context === 'search' && (kind === 'medicine' || kind === 'education')) return messages.search;
    return messages[kind] || ['Belum ada data', 'Data belum tersedia.'];
  }

  // Empty state yang selalu memenuhi lebar grid induk.
  static renderEmptyBlock(kind, context) {
    return `<div class="empty-block" style="grid-column:1/-1;flex:1 1 100%;width:100%;">${UIComponents.renderEmptyState(...AppController.emptyMessage(kind, context))}</div>`;
  }

  // Error state dari kegagalan request (network/http/contract). Tidak pernah berupa data contoh.
  static renderFailure(result, container, retry) {
    if (!container) return;
    const kind = result && result.error ? result.error.kind : 'contract';
    const title = kind === 'contract'
      ? 'Data dari server tidak dapat digunakan'
      : 'Data belum dapat dimuat';
    const button = `<button type="button" class="btn btn-sm btn-outline-danger" data-retry="1">Coba Lagi</button>`;
    container.innerHTML = `
      <div class="alert alert-danger d-flex align-items-center justify-content-between my-3 rounded-3 shadow-sm w-100" role="alert" style="grid-column: 1 / -1;">
        <div class="d-flex align-items-center gap-2">
          <i class="bi bi-exclamation-triangle-fill fs-5"></i>
          <div><strong>${title}.</strong> Silakan coba lagi beberapa saat lagi.</div>
        </div>
        ${button}
      </div>`;
    const retryButton = container.querySelector('[data-retry]');
    if (retryButton && typeof retry === 'function') retryButton.addEventListener('click', () => retry());
  }

  // ---------------------------------------------------------------
  // Navigasi sidebar (perilaku lama dipertahankan)
  // ---------------------------------------------------------------
  static initSidebarNavigation() {
    const drawer = document.querySelector('#siteMenu');
    if (!drawer) return;
    drawer.querySelectorAll('a[href]').forEach(link => link.addEventListener('click', (event) => {
      const href = link.getAttribute('href');
      if (!href || href === '#') return;
      event.preventDefault();
      event.stopImmediatePropagation();
      window.location.href = new URL(href, document.baseURI).href;
    }, true));
  }

  static initSidebarFallback() {
    const drawer = document.querySelector('#siteMenu');
    const trigger = document.querySelector('[data-bs-target="#siteMenu"]');
    if (!drawer || !trigger || window.bootstrap) return;
    trigger.addEventListener('click', () => drawer.classList.toggle('show'));
    drawer.classList.add('fallback-drawer');
  }

  // ---------------------------------------------------------------
  // 1. BERANDA
  // ---------------------------------------------------------------
  static async initHome() {
    const categoryGrid = document.querySelector('#categoryGrid');
    const medicineGrid = document.querySelector('#featuredMedicineGrid, #medicineGrid');

    if (categoryGrid) {
      categoryGrid.innerHTML = UIComponents.renderCategorySkeleton(4);
      const res = await CategoryService.getAll();
      if (!res.success) {
        AppController.renderFailure(res, categoryGrid, () => AppController.initHome());
      } else if (res.data.length === 0) {
        categoryGrid.innerHTML = AppController.renderEmptyBlock('category');
      } else {
        categoryGrid.innerHTML = res.data.map(category => UIComponents.renderCategoryCard(category)).join('');
      }
    }

    if (medicineGrid) {
      medicineGrid.innerHTML = UIComponents.renderSkeletonCards(CONFIG.HOME_FEATURED_LIMIT || 3);
      const res = await MedicineService.getAll({ featured: true, limit: CONFIG.HOME_FEATURED_LIMIT || 3 });
      if (!res.success) {
        AppController.renderFailure(res, medicineGrid, () => AppController.initHome());
      } else {
        // Hanya obat dengan is_featured aktif; tidak ada fallback ke obat lain.
        const featured = res.data.filter(item => item.is_featured === true || Number(item.is_featured) === 1 || item.is_featured === '1');
        if (featured.length === 0) {
          medicineGrid.innerHTML = AppController.renderEmptyBlock('featured');
        } else {
          medicineGrid.innerHTML = featured
            .slice(0, CONFIG.HOME_FEATURED_LIMIT || 3)
            .map(item => UIComponents.renderMedicineCard(item))
            .join('');
        }
      }
    }
  }

  // ---------------------------------------------------------------
  // 2. DAFTAR OBAT (+ pagination dari metadata API)
  // ---------------------------------------------------------------
  static async initCatalog() {
    const grid = document.querySelector('#medicineGrid');
    if (!grid || grid.dataset.catalogInitialized === 'true') return;
    grid.dataset.catalogInitialized = 'true';

    const searchInput = document.querySelector('#searchMedicine');
    const emptyState = document.querySelector('#emptyState');
    const activeCategory = document.querySelector('#activeCategory');
    const filterToggle = document.querySelector('#filterToggle');
    const filterPanel = document.querySelector('#categoryFilterPanel');
    const filterOptions = document.querySelector('#categoryFilterOptions');

    const params = new URLSearchParams(window.location.search);
    let category = (params.get('category') || 'all').trim().toLowerCase();
    let currentPage = Math.max(1, Number(params.get('page')) || 1);
    let categories = [];

    if (searchInput && params.has('q')) searchInput.value = params.get('q');

    const escapeHtml = value => UIComponents.escapeHtml(value);
    const syncUrl = ({ push = false } = {}) => {
      const nextParams = new URLSearchParams(window.location.search);
      const query = (searchInput?.value || '').trim();
      if (query) nextParams.set('q', query); else nextParams.delete('q');
      if (category && category !== 'all') nextParams.set('category', category); else nextParams.delete('category');
      if (currentPage > 1) nextParams.set('page', String(currentPage)); else nextParams.delete('page');
      const queryString = nextParams.toString();
      const url = `${window.location.pathname}${queryString ? `?${queryString}` : ''}`;
      if (push) window.location.href = url;
      else window.history.replaceState({}, '', url);
    };

    const renderActiveCategory = () => {
      if (!activeCategory) return;
      const selected = categories.find(item => String(item.slug).toLowerCase() === category);
      if (!selected || category === 'all') {
        activeCategory.hidden = true;
        activeCategory.innerHTML = '';
        return;
      }
      activeCategory.hidden = false;
      activeCategory.innerHTML = `Kategori: <strong>${escapeHtml(selected.nama_kategori)}</strong> <a href="${window.location.pathname}${searchInput && searchInput.value.trim() ? `?q=${encodeURIComponent(searchInput.value.trim())}` : ''}">Hapus filter</a>`;
    };

    const renderFilterOptions = () => {
      if (!filterOptions) return;
      const all = `<button type="button" class="category-filter-option${category === 'all' ? ' is-active' : ''}" role="menuitem" data-category-slug="all">Semua Kategori</button>`;
      const rest = categories.filter(item => item.slug).map(item => `<button type="button" class="category-filter-option${String(item.slug).toLowerCase() === category ? ' is-active' : ''}" role="menuitem" data-category-slug="${escapeHtml(item.slug)}">${escapeHtml(item.nama_kategori)}</button>`);
      filterOptions.innerHTML = [all, ...rest].join('');
    };

    // Kategori untuk filter: kegagalan tidak memblokir daftar obat.
    const categoryRes = await CategoryService.getAll();
    if (categoryRes.success) categories = categoryRes.data;
    renderFilterOptions();
    renderActiveCategory();

    if (filterToggle && filterPanel) {
      filterToggle.addEventListener('click', () => {
        const isOpen = filterToggle.getAttribute('aria-expanded') === 'true';
        filterToggle.setAttribute('aria-expanded', String(!isOpen));
        filterPanel.hidden = isOpen;
      });
      filterPanel.addEventListener('click', event => {
        const option = event.target.closest('[data-category-slug]');
        if (!option) return;
        category = String(option.dataset.categorySlug || 'all').toLowerCase();
        currentPage = 1;
        filterToggle.setAttribute('aria-expanded', 'false');
        filterPanel.hidden = true;
        renderFilterOptions();
        renderActiveCategory();
        syncUrl();
        render();
      });
      filterPanel.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
          filterToggle.setAttribute('aria-expanded', 'false');
          filterPanel.hidden = true;
          filterToggle.focus();
        }
      });
    }

    let paginationHost = document.querySelector('.pagination-wrap');
    const renderPagination = meta => {
      if (!paginationHost) return;
      const next = UIComponents.renderPagination(meta, page => {
        currentPage = page;
        syncUrl();
        render();
        grid.scrollIntoView({ block: 'start', behavior: 'smooth' });
      });
      paginationHost.replaceWith(next);
      paginationHost = next;
    };

    const render = async () => {
      grid.innerHTML = UIComponents.renderSkeletonCards(CONFIG.PAGE_SIZE || 6);
      if (emptyState) emptyState.classList.add('d-none');

      const query = (searchInput?.value || '').trim();
      const res = await MedicineService.getAll({
        search: query,
        category,
        page: currentPage,
        limit: CONFIG.PAGE_SIZE || 6
      });

      if (!res.success) {
        grid.innerHTML = '';
        if (emptyState) emptyState.classList.add('d-none');
        AppController.renderFailure(res, grid, () => render());
        const staleHost = document.querySelector('.pagination-wrap');
        if (staleHost) staleHost.hidden = true;
        return;
      }

      const meta = res.meta || { total: 0, page: 1, limit: CONFIG.PAGE_SIZE || 6, total_pages: 0 };

      if (res.data.length === 0) {
        grid.innerHTML = '';
        if (emptyState) {
          emptyState.classList.remove('d-none');
          emptyState.innerHTML = UIComponents.renderEmptyState(...AppController.emptyMessage(query || category !== 'all' ? 'search' : 'medicine', query || category !== 'all' ? 'search' : 'medicine'));
        }
        renderPagination({ ...meta, total_pages: 0 });
        return;
      }

      if (emptyState) emptyState.classList.add('d-none');
      grid.innerHTML = res.data.map(item => UIComponents.renderMedicineCard(item)).join('');
      renderPagination(meta);
    };

    let searchTimer = null;
    searchInput?.addEventListener('input', () => {
      clearTimeout(searchTimer);
      searchTimer = setTimeout(() => {
        currentPage = 1;
        syncUrl();
        render();
      }, 320);
    });

    render();
  }

  // ---------------------------------------------------------------
  // 3. DETAIL OBAT
  // ---------------------------------------------------------------
  static async initDetail() {
    const heading = document.querySelector('.detail-summary h1');
    if (!heading || heading.dataset.detailInitialized === 'true') return;
    heading.dataset.detailInitialized = 'true';

    const params = new URLSearchParams(window.location.search);
    const identifier = params.get('id') || params.get('medicine');
    const categoryPill = document.querySelector('.category-pill');
    const breadcrumb = document.querySelector('.small-breadcrumb span');
    const summary = document.querySelector('.detail-summary p');
    const visual = document.querySelector('.product-visual');

    const showNotFound = (title, text) => {
      document.title = 'Obat Tidak Ditemukan — KenalObat';
      heading.textContent = title;
      if (summary) summary.textContent = text;
      if (categoryPill) {
        categoryPill.hidden = true;
        categoryPill.textContent = '';
      }
      if (breadcrumb) breadcrumb.textContent = 'Obat tidak ditemukan';
      if (visual) {
        visual.innerHTML = '';
        UIComponents.showImagePlaceholder(visual);
      }
      const infoPanel = document.querySelector('.info-panel');
      if (infoPanel) infoPanel.hidden = true;
      const pregnancy = document.querySelector('#pregnancyWarning');
      if (pregnancy) pregnancy.hidden = true;
    };

    if (!identifier) {
      showNotFound('Pilih Obat', 'Pilih obat dari katalog untuk melihat informasinya.');
      return;
    }

    const res = await MedicineService.getById(identifier);

    if (!res.success) {
      if (res.error && res.error.kind === 'notfound') {
        showNotFound('Obat Tidak Ditemukan', 'Informasi obat yang Anda cari tidak tersedia di katalog KenalObat.');
        return;
      }
      document.title = 'Gagal Memuat Obat — KenalObat';
      heading.textContent = 'Data belum dapat dimuat';
      if (summary) summary.textContent = 'Informasi obat belum dapat dimuat. Silakan coba lagi.';
      if (categoryPill) categoryPill.hidden = true;
      if (breadcrumb) breadcrumb.textContent = 'Gagal memuat';
      if (visual) {
        visual.innerHTML = '';
        UIComponents.showImagePlaceholder(visual);
      }
      const reload = document.createElement('button');
      reload.type = 'button';
      reload.className = 'btn btn-outline-teal mt-3';
      reload.textContent = 'Coba Lagi';
      reload.addEventListener('click', () => window.location.reload());
      summary?.insertAdjacentElement('afterend', reload);
      return;
    }

    const item = res.data;
    document.title = `${item.nama_obat} — KenalObat`;

    heading.textContent = item.nama_obat;
    if (categoryPill) {
      const categoryLabel = item.nama_kategori || '';
      categoryPill.hidden = categoryLabel === '';
      categoryPill.textContent = categoryLabel;
    }
    if (breadcrumb) breadcrumb.textContent = item.nama_obat;
    if (summary) summary.textContent = item.deskripsi_singkat || '';

    const activeSubstance = document.querySelector('.active-substance strong');
    if (activeSubstance) activeSubstance.textContent = item.zat_aktif || '-';

    const dosage = document.querySelector('.medicine-dosage strong');
    if (dosage) dosage.textContent = item.dosis_atau_kekuatan || '-';

    const pregnancyWarning = document.querySelector('#pregnancyWarning');
    const pregnancyText = item.peringatan_ibu_hamil || item.peringatan_untuk_ibu_hamil || '';
    if (pregnancyWarning) {
      pregnancyWarning.hidden = !String(pregnancyText).trim();
      const paragraph = pregnancyWarning.querySelector('p');
      if (paragraph) paragraph.textContent = pregnancyText;
    }

    const detailParagraphs = document.querySelectorAll('.info-list article p');
    if (detailParagraphs.length >= 4) {
      detailParagraphs[0].textContent = item.manfaat_obat || '-';
      detailParagraphs[1].textContent = item.aturan_pakai || '-';
      detailParagraphs[2].textContent = item.efek_samping || '-';
      detailParagraphs[3].textContent = item.peringatan_obat || '-';
    }

    // Mekanisme gambar Batch 4 dipertahankan: guard, resolve, fallback maksimum satu kali.
    const hasImage = UIComponents.hasImageSource(item.gambar_obat);
    let img = visual?.querySelector('img');

    if (visual && !hasImage) {
      if (img) UIComponents.hideBrokenImage(img, visual);
      else UIComponents.showImagePlaceholder(visual);
    } else if (visual) {
      if (!img) {
        visual.innerHTML = '<img width="332" height="220" loading="lazy">';
        img = visual.querySelector('img');
      }
      img.hidden = false;
      img.src = UIComponents.resolveAssetUrl(item.gambar_obat);
      img.alt = `Kemasan ${item.nama_obat}`;
      const placeholder = visual.querySelector('.product-placeholder');
      if (placeholder) placeholder.hidden = true;
    }
  }

  // ---------------------------------------------------------------
  // 4. EDUKASI
  // ---------------------------------------------------------------
  static async initEducation() {
    const featuredCard = document.querySelector('#featuredArticle');
    const grid = document.querySelector('#education-list, #educationGrid');
    const searchInput = document.querySelector('#searchEducation');
    if (!grid && !featuredCard) return;
    if (grid?.dataset.educationInitialized === 'true') return;
    if (grid) grid.dataset.educationInitialized = 'true';

    let currentPage = 1;
    const pageSize = CONFIG.EDUCATION_PAGE_SIZE || 12;
    let paginationHost = document.querySelector('#educationPagination');

    // Markup tidak lagi memuat <img> statis: gambar dibuat hanya saat ada data valid.
    const ensureFeaturedImage = () => {
      if (!featuredCard) return { img: null, wrap: null };
      const wrap = featuredCard.querySelector('.featured-img-wrap');
      let img = featuredCard.querySelector('.article-thumb');
      if (!img && wrap) {
        img = document.createElement('img');
        img.className = 'article-thumb img-fluid w-100 h-100';
        img.setAttribute('loading', 'lazy');
        img.style.objectFit = 'cover';
        img.style.minHeight = '350px';
        wrap.appendChild(img);
      }
      return { img, wrap };
    };

    const hideFeatured = () => {
      if (!featuredCard) return;
      featuredCard.hidden = true;
      const { img, wrap } = ensureFeaturedImage();
      if (img) UIComponents.hideBrokenImage(img, wrap);
    };

    const renderFeatured = article => {
      if (!featuredCard) return;
      if (!article) {
        hideFeatured();
        return;
      }
      featuredCard.hidden = false;
      const badge = featuredCard.querySelector('.article-badge');
      if (badge) badge.textContent = article.kategori_artikel || 'Edukasi';
      const title = featuredCard.querySelector('.article-title');
      if (title) title.textContent = article.judul_artikel || '';
      const desc = featuredCard.querySelector('.article-desc');
      if (desc) desc.textContent = article.deskripsi_singkat || '';
      const date = featuredCard.querySelector('.article-date');
      if (date) date.textContent = article.tanggal_publikasi || '';
      const link = featuredCard.querySelector('a');
      if (link) link.href = `${UIComponents.assetBasePath}/pages/detail-edukasi.php?id=${encodeURIComponent(article.id)}`;

      const { img, wrap } = ensureFeaturedImage();
      if (img) {
        if (UIComponents.hasImageSource(article.gambar_thumbnail)) {
          img.hidden = false;
          // Tidak ada substitusi gambar hero: gambar gagal muat -> placeholder (B4 hideBrokenImage).
          delete img.dataset.koFallbackSrc;
          delete img.dataset.koFallbackUsed;
          img.src = UIComponents.resolveAssetUrl(article.gambar_thumbnail);
          img.alt = article.judul_artikel || 'Artikel unggulan';
          const existing = wrap ? wrap.querySelector('.featured-img-placeholder') : null;
          if (existing) existing.remove();
        } else {
          UIComponents.hideBrokenImage(img, wrap);
        }
      }
    };

    const renderSkeleton = () => grid.innerHTML = Array.from({ length: 3 }, () => '<div class="col-lg-4 col-md-6">' + UIComponents.renderSkeletonCards(1) + '</div>').join('');
    const renderBlock = html => grid.innerHTML = `<div class="col-12">${html}</div>`;

    const render = async () => {
      if (grid) renderSkeleton();

      const query = (searchInput?.value || '').trim();
      const res = await EducationService.getAll({ search: query, page: currentPage, limit: pageSize });

      if (!res.success) {
        if (grid) {
          renderBlock('');
          AppController.renderFailure(res, grid.firstElementChild || grid, () => render());
        }
        hideFeatured();
        return;
      }

      if (res.data.length === 0) {
        if (grid) renderBlock(UIComponents.renderEmptyState(...AppController.emptyMessage(query ? 'search' : 'education')));
        hideFeatured();
        renderPagination({ total_pages: 0 });
        return;
      }

      const articles = res.data;
      // Unggulan hanya bila artikel benar-benar ditandai featured.
      const featured = articles.find(a => a.is_featured === true || Number(a.is_featured) === 1 || a.is_featured === '1') || null;
      renderFeatured(featured);

      if (grid) {
        const rest = featured ? articles.filter(a => String(a.id) !== String(featured.id)) : articles;
        const list = rest.length > 0 ? rest : (featured ? [] : articles);
        grid.innerHTML = list.map(item => UIComponents.renderEducationCard(item)).join('');
        if (list.length === 0) {
          renderBlock(UIComponents.renderEmptyState(...AppController.emptyMessage('education')));
        }
      }

      renderPagination(res.meta);
    };

    const renderPagination = meta => {
      if (!grid) return;
      const container = paginationHost || (() => {
        paginationHost = document.createElement('nav');
        paginationHost.id = 'educationPagination';
        grid.insertAdjacentElement('afterend', paginationHost);
        return paginationHost;
      })();
      const next = UIComponents.renderPagination(meta, page => {
        currentPage = page;
        render();
      });
      next.id = 'educationPagination';
      container.replaceWith(next);
      paginationHost = next;
    };

    let searchTimer = null;
    searchInput?.addEventListener('input', () => {
      clearTimeout(searchTimer);
      searchTimer = setTimeout(() => {
        currentPage = 1;
        render();
      }, 320);
    });

    render();
  }

  // ---------------------------------------------------------------
  // 5. DETAIL EDUKASI
  // ---------------------------------------------------------------
  static async initEducationDetail() {
    const titleEl = document.querySelector('#article-title');
    if (!titleEl) return;

    const params = new URLSearchParams(window.location.search);
    const id = params.get('id');
    const breadcrumb = document.querySelector('#article-title-breadcrumb');
    const categoryEl = document.querySelector('#article-category');
    const descEl = document.querySelector('#article-desc');
    const dateEl = document.querySelector('#article-date');
    const timeEl = document.querySelector('#article-time');
    const image = document.querySelector('#article-image');
    const contentEl = document.querySelector('#article-content');

    const showNotFound = () => {
      document.title = 'Artikel Tidak Ditemukan — KenalObat';
      if (breadcrumb) breadcrumb.textContent = 'Artikel tidak ditemukan';
      if (categoryEl) {
        categoryEl.hidden = true;
        categoryEl.textContent = '';
      }
      titleEl.textContent = 'Artikel tidak ditemukan';
      if (descEl) descEl.textContent = 'Artikel edukasi yang Anda cari tidak tersedia.';
      if (dateEl) dateEl.textContent = '';
      if (timeEl) timeEl.textContent = '';
      if (image) {
        image.hidden = true;
        image.removeAttribute('src');
      }
      if (contentEl) contentEl.innerHTML = UIComponents.renderNotFoundState('Artikel tidak ditemukan', 'Kembali ke halaman Edukasi untuk melihat artikel lain.');
    };

    if (!id) {
      showNotFound();
      return;
    }

    const res = await EducationService.getById(id);

    if (!res.success) {
      if (res.error && res.error.kind === 'notfound') {
        showNotFound();
        return;
      }
      document.title = 'Gagal Memuat Artikel — KenalObat';
      if (breadcrumb) breadcrumb.textContent = 'Gagal memuat';
      if (categoryEl) categoryEl.hidden = true;
      titleEl.textContent = 'Data belum dapat dimuat';
      if (descEl) descEl.textContent = 'Artikel belum dapat dimuat. Silakan coba lagi.';
      if (dateEl) dateEl.textContent = '';
      if (timeEl) timeEl.textContent = '';
      if (image) {
        image.hidden = true;
        image.removeAttribute('src');
      }
      if (contentEl) AppController.renderFailure(res, contentEl, () => window.location.reload());
      return;
    }

    const article = res.data;
    document.title = `${article.judul_artikel} — KenalObat`;
    if (breadcrumb) breadcrumb.textContent = article.judul_artikel;
    if (categoryEl) {
      categoryEl.textContent = article.kategori_artikel || 'Edukasi';
      categoryEl.hidden = !article.kategori_artikel;
    }
    titleEl.textContent = article.judul_artikel || '';
    if (descEl) descEl.textContent = article.deskripsi_singkat || '';
    if (dateEl) dateEl.textContent = article.tanggal_publikasi || '';
    if (timeEl) timeEl.textContent = article.waktu_baca || '';

    // Gambar memakai hasImageSource + resolveAssetUrl dari Batch 4; tidak ada src="" dan
    // tidak ada request ke URL halaman.
    if (image) {
      if (UIComponents.hasImageSource(article.gambar_thumbnail)) {
        image.hidden = false;
        image.src = UIComponents.resolveAssetUrl(article.gambar_thumbnail);
        image.alt = article.judul_artikel || 'Gambar artikel';
      } else {
        image.hidden = true;
        image.removeAttribute('src');
      }
    }

    if (contentEl) {
      contentEl.innerHTML = '';
      const paragraphs = String(article.isi_artikel || '').split(/\n{2,}/).map(text => text.trim()).filter(Boolean);
      if (paragraphs.length === 0) {
        contentEl.innerHTML = '<p>Konten artikel belum tersedia.</p>';
      } else {
        paragraphs.forEach(text => {
          const paragraph = document.createElement('p');
          paragraph.textContent = text;
          contentEl.appendChild(paragraph);
        });
      }
    }
  }
}

AppController.init();
if (typeof window !== 'undefined') {
  window.AppController = AppController;
}
