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
  // Section Kategori Obat di Beranda: carousel horizontal + autoplay
  // Semua kategori dari API dirender apa adanya (tanpa batas jumlah,
  // tanpa duplikasi data). Track memakai scroll native sehingga drag,
  // swipe, dan keyboard tetap ditangani browser.
  // ---------------------------------------------------------------
  static setupHomeCategories(container, categories) {
    if (AppController.categoryCarousel) {
      AppController.categoryCarousel.destroy();
      AppController.categoryCarousel = null;
    }

    const items = Array.isArray(categories) ? categories : [];
    container.classList.toggle('is-empty', !items.length);
    if (!items.length) {
      container.innerHTML = UIComponents.renderEmptyState(
        'Belum ada kategori obat',
        'Kategori akan tampil di sini setelah tersedia.'
      );
      return;
    }

    container.innerHTML = items.map(item => UIComponents.renderCategoryCard(item)).join('');

    const carousel = document.querySelector('#categoryCarousel');
    if (!carousel) return;

    AppController.categoryCarousel = AppController.createCategoryCarousel({
      carousel,
      track: container
    });
  }

  // Carousel kategori: satu baris horizontal, geser manual (wheel/touch/drag/keyboard).
  // Tanpa autoplay, tanpa clone, tanpa infinite loop.
  static createCategoryCarousel({ carousel, track }) {
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
    const state = { dragging: false, dragMoved: false, pointerId: null, startX: 0, startLeft: 0, autoScroll: true, frameId: null, lastTime: null };
    const DRAG_THRESHOLD = 6;
    const SPEED = 30; // px/s
    let timeoutId = null;

    // Clone for infinite loop
    const items = Array.from(track.querySelectorAll('.category-item'));
    const isScrollable = track.scrollWidth > carousel.clientWidth;
    
    if (isScrollable && !reduced.matches) {
      items.forEach(item => {
        const clone = item.cloneNode(true);
        clone.setAttribute('aria-hidden', 'true');
        clone.classList.add('category-clone');
        track.appendChild(clone);
      });
    }

    const animate = (time) => {
      if (!state.autoScroll || reduced.matches) return;
      if (state.lastTime !== null) {
        const delta = (time - state.lastTime) / 1000 * SPEED;
        carousel.scrollLeft += delta;
        if (carousel.scrollLeft >= track.scrollWidth / 2) {
          carousel.scrollLeft -= track.scrollWidth / 2;
        }
      }
      state.lastTime = time;
      state.frameId = requestAnimationFrame(animate);
    };

    if (isScrollable && !reduced.matches) {
      state.frameId = requestAnimationFrame(animate);
    }

    const pauseAutoScroll = () => {
      state.autoScroll = false;
      if (state.frameId) cancelAnimationFrame(state.frameId);
      if (timeoutId) clearTimeout(timeoutId);
    };

    const resumeAutoScroll = () => {
      timeoutId = setTimeout(() => {
        state.autoScroll = true;
        state.lastTime = null;
        state.frameId = requestAnimationFrame(animate);
      }, 3000);
    };

    const onPointerDown = (event) => {
      if (event.pointerType !== 'mouse' || event.button !== 0) return;
      pauseAutoScroll();
      state.dragging = false;
      state.dragMoved = false;
      state.pointerId = event.pointerId;
      state.startX = event.clientX;
      state.startLeft = carousel.scrollLeft;
    };

    const onPointerMove = (event) => {
      if (state.pointerId === null || event.pointerId !== state.pointerId) return;
      const delta = event.clientX - state.startX;
      if (!state.dragMoved && Math.abs(delta) < DRAG_THRESHOLD) return;
      if (!state.dragMoved) {
        state.dragMoved = true;
        state.dragging = true;
        track.classList.add('is-dragging');
        if (carousel.setPointerCapture) {
          try { carousel.setPointerCapture(state.pointerId); } catch (err) {}
        }
      }
      carousel.scrollLeft = state.startLeft - delta;
    };

    const endDrag = () => {
      if (state.pointerId === null) return;
      if (carousel.hasPointerCapture && carousel.hasPointerCapture(state.pointerId)) {
        carousel.releasePointerCapture(state.pointerId);
      }
      state.pointerId = null;
      state.dragging = false;
      track.classList.remove('is-dragging');
      window.setTimeout(() => { state.dragMoved = false; }, 0);
      resumeAutoScroll();
    };

    const onClickCapture = (event) => {
      if (!state.dragMoved) return;
      event.preventDefault();
      event.stopPropagation();
    };

    const onKeyDown = (event) => {
      pauseAutoScroll();
      if (event.key === 'ArrowRight') {
        event.preventDefault();
        carousel.scrollBy({ left: 50, behavior: 'smooth' });
      } else if (event.key === 'ArrowLeft') {
        event.preventDefault();
        carousel.scrollBy({ left: -50, behavior: 'smooth' });
      }
      resumeAutoScroll();
    };

    carousel.addEventListener('pointerdown', onPointerDown);
    carousel.addEventListener('pointermove', onPointerMove);
    carousel.addEventListener('pointerup', endDrag);
    carousel.addEventListener('pointercancel', endDrag);
    carousel.addEventListener('pointerleave', endDrag);
    carousel.addEventListener('click', onClickCapture, true);
    carousel.addEventListener('keydown', onKeyDown);
    
    // Lifecycle visibility
    const onVisibilityChange = () => {
      if (document.hidden) pauseAutoScroll();
      else resumeAutoScroll();
    };
    document.addEventListener('visibilitychange', onVisibilityChange);

    return {
      destroy() {
        if (state.frameId) cancelAnimationFrame(state.frameId);
        if (timeoutId) clearTimeout(timeoutId);
        carousel.removeEventListener('pointerdown', onPointerDown);
        carousel.removeEventListener('pointermove', onPointerMove);
        carousel.removeEventListener('pointerup', endDrag);
        carousel.removeEventListener('pointercancel', endDrag);
        carousel.removeEventListener('pointerleave', endDrag);
        carousel.removeEventListener('click', onClickCapture, true);
        carousel.removeEventListener('keydown', onKeyDown);
        document.removeEventListener('visibilitychange', onVisibilityChange);
        track.classList.remove('is-dragging');
        track.querySelectorAll('.category-clone').forEach(el => el.remove());
      }
    };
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
  // Hero Search Autocomplete: dropdown rekomendasi dari API katalog (bukan mock).
  static initHeroSearch() {
    const form = document.querySelector('.hero-search');
    const input = document.getElementById('home-search');
    const dropdown = document.getElementById('heroSearchDropdown');
    if (!form || !input || !dropdown) return;

    const MIN_CHARS = 2;
    const DEBOUNCE_MS = 300;
    const MAX_RESULTS = 5;

    let timer = null;
    let controller = null;
    let sequence = 0;
    let results = [];
    let activeIndex = -1;

    const isOpen = () => dropdown.classList.contains('is-open');

    const setExpanded = state => {
      input.setAttribute('aria-expanded', state ? 'true' : 'false');
    };

    const clearActive = () => {
      activeIndex = -1;
      results.forEach((_, i) => {
        const node = dropdown.querySelector(`#hero-search-option-${i}`);
        if (node) {
          node.classList.remove('is-active');
          node.setAttribute('aria-selected', 'false');
        }
      });
      input.removeAttribute('aria-activedescendant');
    };

    const close = () => {
      dropdown.classList.remove('is-open');
      setExpanded(false);
      clearActive();
    };

    const open = () => {
      dropdown.classList.add('is-open');
      setExpanded(true);
    };

    const clearDropdown = () => {
      dropdown.textContent = '';
      results = [];
      activeIndex = -1;
      input.removeAttribute('aria-activedescendant');
    };

    const abortPending = () => {
      if (controller) {
        controller.abort();
        controller = null;
      }
    };

    const renderState = (message, kind) => {
      clearDropdown();
      const box = document.createElement('div');
      box.className = kind === 'error' ? 'hero-search-state is-error' : 'hero-search-state';
      box.setAttribute('role', 'status');
      if (kind === 'loading') {
        const spinner = document.createElement('span');
        spinner.className = 'hero-search-spinner';
        spinner.setAttribute('aria-hidden', 'true');
        box.appendChild(spinner);
      }
      const text = document.createElement('span');
      text.textContent = message;
      box.appendChild(text);
      dropdown.appendChild(box);
      open();
    };

    // Highlight kata kunci memakai node <mark> yang dibuat via DOM, bukan innerHTML.
    const buildTitle = (name, keyword) => {
      const wrapper = document.createElement('span');
      wrapper.className = 'option-name';
      const lowerName = name.toLowerCase();
      const lowerKey = keyword.toLowerCase();
      const at = lowerKey ? lowerName.indexOf(lowerKey) : -1;

      if (at < 0 || !lowerKey) {
        wrapper.textContent = name;
        return wrapper;
      }

      wrapper.appendChild(document.createTextNode(name.slice(0, at)));
      const mark = document.createElement('mark');
      mark.textContent = name.slice(at, at + keyword.length);
      wrapper.appendChild(mark);
      wrapper.appendChild(document.createTextNode(name.slice(at + keyword.length)));
      return wrapper;
    };

    const renderOptions = (items, keyword) => {
      clearDropdown();
      if (!items.length) {
        renderState('Tidak ada obat yang cocok dengan pencarian Anda.', 'empty');
        return;
      }

      results = items.slice(0, MAX_RESULTS);
      results.forEach((item, index) => {
        const option = document.createElement('a');
        option.className = 'hero-search-option';
        option.id = `hero-search-option-${index}`;
        option.setAttribute('role', 'option');
        option.setAttribute('aria-selected', 'false');
        option.href = `${CONFIG.ASSET_BASE_PATH}/pages/detail-obat.php?id=${encodeURIComponent(item.id)}`;

        option.appendChild(buildTitle(String(item.nama_obat || ''), keyword));

        const category = document.createElement('span');
        category.className = 'option-category';
        category.textContent = String(item.nama_kategori || 'Tanpa kategori');
        option.appendChild(category);

        const desc = String(item.deskripsi_singkat || '').trim();
        if (desc) {
          const p = document.createElement('p');
          p.className = 'option-desc';
          p.textContent = desc;
          option.appendChild(p);
        }

        option.addEventListener('mousedown', event => event.preventDefault());
        dropdown.appendChild(option);
      });

      open();
    };

    const fetchSuggestions = async keyword => {
      const token = ++sequence;
      abortPending();
      controller = typeof AbortController !== 'undefined' ? new AbortController() : null;

      renderState('Mencari obat...', 'loading');

      const res = await MedicineService.getAll({
        search: keyword,
        limit: MAX_RESULTS,
        signal: controller ? controller.signal : null
      });

      // Response usang: keyword sudah berganti atau request dibatalkan.
      if (token !== sequence || input.value.trim() !== keyword) return;

      const aborted = !res.success && res.error && res.error.kind === 'aborted';
      if (aborted) return;

      if (!res.success) {
        renderState('Pencarian belum dapat dilakukan. Silakan coba kembali.', 'error');
        return;
      }

      renderOptions(res.data, keyword);
    };

    const schedule = () => {
      const keyword = input.value.trim();
      clearTimeout(timer);

      if (keyword.length < MIN_CHARS) {
        abortPending();
        sequence += 1;
        clearDropdown();
        close();
        return;
      }

      timer = setTimeout(() => fetchSuggestions(keyword), DEBOUNCE_MS);
    };

    input.addEventListener('input', () => {
      if (!input.value.trim()) {
        clearTimeout(timer);
        abortPending();
        sequence += 1;
        clearDropdown();
        close();
        return;
      }
      schedule();
    });

    input.addEventListener('focus', () => {
      if (results.length) open();
    });

    input.addEventListener('keydown', event => {
      if (event.key === 'Escape') {
        if (isOpen()) {
          event.preventDefault();
          close();
        }
        return;
      }

      if (!isOpen() || !results.length) return;

      if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
        event.preventDefault();
        const step = event.key === 'ArrowDown' ? 1 : -1;
        const next = activeIndex + step;
        activeIndex = next < 0 ? results.length - 1 : next >= results.length ? 0 : next;

        results.forEach((_, i) => {
          const node = dropdown.querySelector(`#hero-search-option-${i}`);
          if (!node) return;
          const on = i === activeIndex;
          node.classList.toggle('is-active', on);
          node.setAttribute('aria-selected', on ? 'true' : 'false');
        });
        input.setAttribute('aria-activedescendant', `hero-search-option-${activeIndex}`);
        return;
      }

      if (event.key === 'Enter' && activeIndex >= 0) {
        const target = dropdown.querySelector(`#hero-search-option-${activeIndex}`);
        if (target) {
          event.preventDefault();
          window.location.href = target.href;
        }
      }
    });

    // Tab keluar dari input menutup dropdown tanpa memblokir navigasi normal.
    input.addEventListener('blur', () => {
      setTimeout(() => {
        if (!form.contains(document.activeElement)) close();
      }, 120);
    });

    document.addEventListener('click', event => {
      if (!form.contains(event.target)) close();
    });
  }

  static async initHome() {
    AppController.initHeroSearch();
    const categoryGrid = document.querySelector('#categoryGrid');
    const medicineGrid = document.querySelector('#featuredMedicineGrid');

    if (categoryGrid) {
      if (AppController.categoryCarousel) {
        AppController.categoryCarousel.destroy();
        AppController.categoryCarousel = null;
      }
      categoryGrid.innerHTML = UIComponents.renderCategorySkeleton(CONFIG.HOME_CATEGORY_LIMIT);
      const res = await CategoryService.getAll();

      if (!res.success) {
        AppController.renderFailure(res, categoryGrid, () => AppController.initHome());
      } else if (!res.data.length) {
        AppController.setupHomeCategories(categoryGrid, []);
      } else {
        AppController.setupHomeCategories(categoryGrid, res.data);
      }
    }

    if (medicineGrid) {
      medicineGrid.innerHTML = UIComponents.renderSkeletonCards(CONFIG.HOME_POPULAR_LIMIT);
      const res = await MedicineService.getAll({
        popular: true,
        limit: CONFIG.HOME_POPULAR_LIMIT
      });

      if (!res.success) {
        AppController.renderFailure(res, medicineGrid, () => AppController.initHome());
      } else if (!res.data.length) {
        medicineGrid.innerHTML = AppController.renderEmptyBlock('medicine');
      } else {
        medicineGrid.innerHTML = res.data
          .slice(0, CONFIG.HOME_POPULAR_LIMIT)
          .map(item => UIComponents.renderMedicineCard(item))
          .join('');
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
    const filterCategory = document.querySelector('#filterCategory');
    const filterSort = document.querySelector('#filterSort');
    const resetFilter = document.querySelector('#resetFilter');
    const categoryOptions = document.querySelector('#categoryFilterOptions');

    const params = new URLSearchParams(window.location.search);
    let category = (params.get('category') || 'all').trim().toLowerCase();
    let currentPage = Math.max(1, Number(params.get('page')) || 1);
    let sortOrder = String(params.get('sort') || 'asc').toLowerCase() === 'desc' ? 'desc' : 'asc';
    let categories = [];

    if (searchInput && params.has('q')) searchInput.value = params.get('q');

    const escapeHtml = value => UIComponents.escapeHtml(value);
    const syncUrl = ({ push = false } = {}) => {
      const nextParams = new URLSearchParams(window.location.search);
      const query = (searchInput?.value || '').trim();
      if (query) nextParams.set('q', query); else nextParams.delete('q');
      if (category && category !== 'all') nextParams.set('category', category); else nextParams.delete('category');
      if (currentPage > 1) nextParams.set('page', String(currentPage)); else nextParams.delete('page');
      if (sortOrder && sortOrder !== 'asc') nextParams.set('sort', sortOrder); else nextParams.delete('sort');
      const queryString = nextParams.toString();
      const url = `${window.location.pathname}${queryString ? `?${queryString}` : ''}`;
      if (push) window.location.href = url;
      else window.history.replaceState({}, '', url);
    };

    // Panel filter di-anchor ke wrapper tombol (.filter-control), bukan ke baris pencarian.
    // Posisi horizontal dihitung ulang setiap kali panel dibuka agar tetap di dalam viewport.
    const PANEL_MARGIN = 16;
    const clampFilterPanel = () => {
      if (!filterPanel || filterPanel.hidden) return;
      const host = filterPanel.offsetParent || filterPanel.parentElement;
      if (!host) return;
      filterPanel.style.left = '';
      filterPanel.style.right = '';
      const hostRect = host.getBoundingClientRect();
      const panelRect = filterPanel.getBoundingClientRect();
      const maxLeft = window.innerWidth - PANEL_MARGIN - panelRect.width;
      const desiredLeft = hostRect.right - panelRect.width;
      const clampedLeft = Math.max(PANEL_MARGIN, Math.min(desiredLeft, maxLeft));
      filterPanel.style.left = `${Math.round(clampedLeft - hostRect.left)}px`;
      filterPanel.style.right = 'auto';
    };

    const renderActiveCategory = () => {
      if (!activeCategory) return;
      const selected = categories.find(item => String(item.slug).toLowerCase() === category);
      if (!selected || category === 'all') {
        activeCategory.hidden = true;
        activeCategory.innerHTML = '';
        clampFilterPanel();
        return;
      }
      activeCategory.hidden = false;
      activeCategory.innerHTML = `Kategori: <strong>${escapeHtml(selected.nama_kategori)}</strong> <a href="${window.location.pathname}${searchInput && searchInput.value.trim() ? `?q=${encodeURIComponent(searchInput.value.trim())}` : ''}">Hapus filter</a>`;
      clampFilterPanel();
    };

    // Isi <select> kategori dari data API. Semua kategori ditampilkan (tidak ada yang disembunyikan).
    const populateCategoryFilter = () => {
      if (!filterCategory) return;
      filterCategory.innerHTML = '<option value="all">Semua Kategori</option>';
      
      // Render custom options for better UI/refinement
      if (categoryOptions) {
        categoryOptions.innerHTML = '';
        const allBtn = document.createElement('button');
        allBtn.type = 'button';
        allBtn.className = `category-filter-option${category === 'all' ? ' is-active' : ''}`;
        allBtn.dataset.value = 'all';
        allBtn.textContent = 'Semua Kategori';
        categoryOptions.appendChild(allBtn);
        
        categories.forEach(item => {
          if (!item.slug) return;
          
          // Native select sync
          const opt = document.createElement('option');
          opt.value = String(item.slug).toLowerCase();
          opt.textContent = item.nama_kategori || item.slug;
          filterCategory.appendChild(opt);
          
          // Custom options
          const btn = document.createElement('button');
          btn.type = 'button';
          btn.className = `category-filter-option${String(item.slug).toLowerCase() === category ? ' is-active' : ''}`;
          btn.dataset.value = String(item.slug).toLowerCase();
          btn.textContent = item.nama_kategori || item.slug;
          categoryOptions.appendChild(btn);
        });
      } else {
        categories.forEach(item => {
          if (!item.slug) return;
          const opt = document.createElement('option');
          opt.value = String(item.slug).toLowerCase();
          opt.textContent = item.nama_kategori || item.slug;
          filterCategory.appendChild(opt);
        });
      }
      
      filterCategory.value = category || 'all';
      if (filterSort) filterSort.value = sortOrder;
    };

    // Listen for custom category selection
    categoryOptions?.addEventListener('click', (e) => {
      const btn = e.target.closest('.category-filter-option');
      if (!btn) return;
      
      category = btn.dataset.value;
      if (filterCategory) filterCategory.value = category;
      
      // Update UI active state
      categoryOptions.querySelectorAll('.category-filter-option').forEach(el => el.classList.remove('is-active'));
      btn.classList.add('is-active');
      
      currentPage = 1;
      syncUrl();
      renderActiveCategory();
      render();
    });

    // Kategori untuk filter: kegagalan tidak memblokir daftar obat.
    const categoryRes = await CategoryService.getAll();
    if (categoryRes.success) categories = categoryRes.data;
    populateCategoryFilter();
    renderActiveCategory();

    // Kontrol panel filter (di dalam scope initCatalog agar state tersedia).
    filterCategory?.addEventListener('change', (e) => {
      category = String(e.target.value || 'all').trim().toLowerCase();
      currentPage = 1;
      syncUrl();
      renderActiveCategory();
      render();
    });

    filterSort?.addEventListener('change', (e) => {
      sortOrder = e.target.value === 'desc' ? 'desc' : 'asc';
      currentPage = 1;
      syncUrl();
      render();
    });

    resetFilter?.addEventListener('click', () => {
      category = 'all';
      sortOrder = 'asc';
      currentPage = 1;
      if (searchInput) searchInput.value = '';
      if (filterCategory) filterCategory.value = 'all';
      if (filterSort) filterSort.value = 'asc';
      if (categoryOptions) {
        categoryOptions.querySelectorAll('.category-filter-option').forEach(el => el.classList.remove('is-active'));
        categoryOptions.querySelector('[data-value="all"]')?.classList.add('is-active');
      }
      syncUrl();
      renderActiveCategory();
      render();
    });


    // Kontrol buka/tutup panel filter + penutupan di luar panel dan via Escape.
    if (filterToggle && filterPanel) {
      filterToggle.addEventListener('click', (e) => {
        e.stopPropagation();
        const isOpen = filterPanel.hidden === false;
        filterPanel.hidden = isOpen;
        filterToggle.setAttribute('aria-expanded', String(!isOpen));
        if (!isOpen) clampFilterPanel();
      });

      document.addEventListener('click', (e) => {
        if (!filterToggle.contains(e.target) && !filterPanel.contains(e.target)) {
          filterPanel.hidden = true;
          filterToggle.setAttribute('aria-expanded', 'false');
        }
      });

      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && filterPanel.hidden === false) {
          filterPanel.hidden = true;
          filterToggle.setAttribute('aria-expanded', 'false');
          filterToggle.focus();
        }
      });

      window.addEventListener('resize', () => { if (filterPanel.hidden === false) clampFilterPanel(); });
      window.addEventListener('scroll', () => { if (filterPanel.hidden === false) clampFilterPanel(); }, { passive: true });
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
        limit: CONFIG.PAGE_SIZE || 6,
        sort: sortOrder
      });

      if (!res.success) {
        grid.innerHTML = '';
        if (emptyState) emptyState.classList.add('d-none');
        AppController.renderFailure(res, grid, () => render());
        const staleHost = document.querySelector('.pagination-wrap');
        if (staleHost) staleHost.hidden = true;
        return;
      }

      const meta = res.meta;

      if (currentPage !== meta.page) {
        currentPage = meta.page;
        syncUrl();
      }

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

            const detailFields = {
      detailDeskripsiObat: item.deskripsi_obat,
      detailManfaatObat: item.manfaat_obat,
      detailAturanPakai: item.aturan_pakai,
      detailEfekSamping: item.efek_samping,
      detailPeringatanObat: item.peringatan_obat
    };

    for (const [id, value] of Object.entries(detailFields)) {
      const paragraph = document.getElementById(id);
      if (paragraph) paragraph.textContent = value || '-';
    }

    const pregnancyWarning = document.getElementById('pregnancyWarning');

    if (pregnancyWarning) {
      const paragraph = pregnancyWarning.querySelector('p');
      const specificWarning = String(item.peringatan_ibu_hamil ?? '').trim();

      if (specificWarning && paragraph) {
        paragraph.textContent = specificWarning;
      }

      pregnancyWarning.hidden = false;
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
