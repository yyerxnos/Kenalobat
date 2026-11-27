// KenalObat Frontend App Controller - Connects Repository/Services with Public and Admin UI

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
        case 'admin-dashboard':
          AppController.initAdminDashboard();
          break;
        case 'admin-kelola-obat':
          AppController.initAdminKelolaObat();
          break;
        case 'admin-tambah-obat':
          AppController.initAdminFormObat();
          break;
        case 'admin-kelola-kategori':
          AppController.initAdminKelolaKategori();
          break;
        case 'admin-tambah-kategori':
          AppController.initAdminFormKategori();
          break;
        case 'admin-kelola-edukasi':
          AppController.initAdminKelolaEdukasi();
          break;
        case 'admin-tambah-edukasi':
          AppController.initAdminFormEdukasi();
          break;
        default:
          break;
      }
    });
  }

  static getCurrentPage() {
    const path = window.location.pathname.split('/').pop();
    if (!path || path === '' || path === 'index.html') return 'index';
    return path.replace('.html', '');
  }

  // Navigation and Sidebar Logic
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

  // 1. BERANDA (index.html)
  static async initHome() {
    const medicineGrid = document.querySelector('#featuredMedicineGrid, #medicineGrid');
    const articleContainer = document.querySelector('#homeEducationGrid');

    if (medicineGrid) {
      medicineGrid.innerHTML = UIComponents.renderSkeletonCards(3);
      try {
        const res = await MedicineService.getAll({ featured: true });
        if (res.success && res.data.length > 0) {
          medicineGrid.innerHTML = res.data.slice(0, 3).map(item => UIComponents.renderMedicineCard(item)).join('');
        } else {
          medicineGrid.innerHTML = UIComponents.renderEmptyState('Belum ada obat pilihan', 'Data obat akan muncul setelah ditambahkan.');
        }
      } catch (err) {
        medicineGrid.innerHTML = UIComponents.renderErrorState('Gagal memuat obat pilihan.', 'AppController.initHome');
      }
    }

    if (articleContainer) {
      try {
        const res = await EducationService.getAll();
        if (res.success && res.data.length > 0) {
          articleContainer.innerHTML = res.data.slice(0, 3).map(item => UIComponents.renderEducationCard(item)).join('');
        }
      } catch (err) {
        console.warn('Gagal memuat artikel beranda', err);
      }
    }
  }

  // 2. DAFTAR OBAT (daftar-obat.html)
  static async initCatalog() {
    const grid = document.querySelector('#medicineGrid');
    if (!grid) return;

    const searchInput = document.querySelector('#searchMedicine');
    const filterSelect = document.querySelector('#categoryFilter');
    const emptyState = document.querySelector('#emptyState');
    const pagination = document.querySelector('.pagination-wrap');

    // Populate Dynamic Category Filter
    if (filterSelect) {
      try {
        const catRes = await CategoryService.getAll();
        if (catRes.success) {
          const currentVal = filterSelect.value || 'all';
          filterSelect.innerHTML = '<option value="all">Semua Kategori</option>' + 
            catRes.data.map(c => `<option value="${c.id}">${c.nama_kategori}</option>`).join('');
          filterSelect.value = currentVal;
        }
      } catch (e) {
        console.warn('Gagal memuat filter kategori', e);
      }
    }

    const pageSize = 6;
    let currentPage = 1;

    const params = new URLSearchParams(window.location.search);
    if (searchInput && params.has('q')) searchInput.value = params.get('q');
    if (filterSelect && params.has('category')) filterSelect.value = params.get('category');

    const render = async () => {
      grid.innerHTML = UIComponents.renderSkeletonCards(4);
      if (emptyState) emptyState.classList.add('d-none');

      const q = (searchInput?.value || '').trim();
      const cat = filterSelect?.value || 'all';

      try {
        const res = await MedicineService.getAll({ search: q, category: cat });
        if (!res.success || res.data.length === 0) {
          grid.innerHTML = '';
          if (emptyState) {
            emptyState.classList.remove('d-none');
            emptyState.innerHTML = UIComponents.renderEmptyState('Obat Tidak Ditemukan', 'Coba kata kunci lain atau pilih kategori berbeda.');
          }
          if (pagination) pagination.hidden = true;
          return;
        }

        if (emptyState) emptyState.classList.add('d-none');

        const totalPages = Math.ceil(res.data.length / pageSize);
        currentPage = Math.min(currentPage, totalPages);
        const start = (currentPage - 1) * pageSize;
        const pageItems = res.data.slice(start, start + pageSize);

        grid.innerHTML = pageItems.map(item => UIComponents.renderMedicineCard(item)).join('');

        // Pagination setup if present
        if (pagination) {
          pagination.hidden = res.data.length <= pageSize;
        }
      } catch (err) {
        grid.innerHTML = UIComponents.renderErrorState('Gagal memuat katalog obat.', 'AppController.initCatalog');
      }
    };

    searchInput?.addEventListener('input', () => { currentPage = 1; render(); });
    filterSelect?.addEventListener('change', () => { currentPage = 1; render(); });
    render();
  }

  // 3. DETAIL OBAT (detail-obat.html)
  static async initDetail() {
    const heading = document.querySelector('.detail-summary h1');
    if (!heading) return;

    const params = new URLSearchParams(window.location.search);
    const identifier = params.get('id') || params.get('medicine');

    if (!identifier) {
      heading.textContent = 'Pilih Obat';
      return;
    }

    try {
      const res = await MedicineService.getById(identifier);
      if (!res.success || !res.data) {
        document.title = 'Obat Tidak Ditemukan — KenalObat';
        heading.textContent = 'Obat Tidak Ditemukan';
        const summary = document.querySelector('.detail-summary p');
        if (summary) summary.textContent = 'Informasi obat yang Anda cari tidak tersedia di katalog KenalObat.';
        return;
      }

      const item = res.data;
      document.title = `${item.nama_obat} — KenalObat`;

      heading.textContent = item.nama_obat;
      const categoryPill = document.querySelector('.category-pill');
      if (categoryPill) categoryPill.textContent = item.nama_kategori;

      const breadcrumb = document.querySelector('.small-breadcrumb span');
      if (breadcrumb) breadcrumb.textContent = item.nama_obat;

      const summary = document.querySelector('.detail-summary p');
      if (summary) summary.textContent = item.deskripsi_singkat;

      const activeSubstance = document.querySelector('.active-substance strong');
      if (activeSubstance) activeSubstance.textContent = item.zat_aktif || '-';

      const dosage = document.querySelector('.medicine-dosage strong');
      if (dosage) dosage.textContent = item.dosis_atau_kekuatan || '-';

      // Detail Cards: Manfaat, Aturan, Efek Samping, Peringatan
      const detailParagraphs = document.querySelectorAll('.info-list article p');
      if (detailParagraphs.length >= 4) {
        detailParagraphs[0].textContent = item.manfaat_obat || '-';
        detailParagraphs[1].textContent = item.aturan_pakai || '-';
        detailParagraphs[2].textContent = item.efek_samping || '-';
        detailParagraphs[3].textContent = item.peringatan_obat || '-';
      }

      const img = document.querySelector('.product-visual img');
      if (img) {
        if (item.gambar_obat) {
          img.src = item.gambar_obat;
          img.alt = `Kemasan ${item.nama_obat}`;
          img.onerror = () => {
            img.parentElement.innerHTML = '<div class="product-placeholder d-flex flex-column align-items-center justify-content-center h-100"><i class="bi bi-capsule fs-1 text-muted"></i><span>Gambar tidak tersedia</span></div>';
          };
        } else {
          img.parentElement.innerHTML = '<div class="product-placeholder d-flex flex-column align-items-center justify-content-center h-100"><i class="bi bi-capsule fs-1 text-muted"></i><span>Gambar tidak tersedia</span></div>';
        }
      }
    } catch (err) {
      heading.textContent = 'Gagal Memuat Detail';
    }
  }

  // 4. EDUKASI (edukasi.html)
  static async initEducation() {
    const featuredCard = document.querySelector('#featuredArticle');
    const grid = document.querySelector('#educationGrid');
    const searchInput = document.querySelector('#searchEducation');

    const render = async () => {
      if (grid) grid.innerHTML = UIComponents.renderSkeletonCards(3);

      try {
        const q = (searchInput?.value || '').trim();
        const res = await EducationService.getAll({ search: q });
        if (!res.success || res.data.length === 0) {
          if (grid) grid.innerHTML = UIComponents.renderEmptyState('Belum ada artikel edukasi', 'Artikel edukasi akan muncul setelah diterbitkan.');
          return;
        }

        const articles = res.data;
        const featured = articles.find(a => a.is_featured) || articles[0];

        // Render Featured Article Header if present
        if (featuredCard && featured) {
          featuredCard.querySelector('.article-badge').textContent = featured.kategori_artikel;
          featuredCard.querySelector('.article-title').textContent = featured.judul_artikel;
          featuredCard.querySelector('.article-desc').textContent = featured.deskripsi_singkat;
          featuredCard.querySelector('.article-date').textContent = featured.tanggal_publikasi;
          const img = featuredCard.querySelector('.article-thumb');
          if (img) img.src = featured.gambar_thumbnail || 'assets/edukasi-hero.webp';
        }

        // Render Article Grid
        if (grid) {
          const gridArticles = articles.filter(a => a.id !== featured.id);
          const listToRender = gridArticles.length > 0 ? gridArticles : articles;
          grid.innerHTML = listToRender.map(item => UIComponents.renderEducationCard(item)).join('');
        }
      } catch (err) {
        if (grid) grid.innerHTML = UIComponents.renderErrorState('Gagal memuat artikel edukasi.', 'AppController.initEducation');
      }
    };

    searchInput?.addEventListener('input', () => render());
    render();
  }

  // 5. ADMIN DASHBOARD (admin-dashboard.html)
  static async initAdminDashboard() {
    const totalObatEl = document.querySelector('#statTotalObat');
    const totalKategoriEl = document.querySelector('#statTotalKategori');
    const totalEdukasiEl = document.querySelector('#statTotalEdukasi');
    const activityContainer = document.querySelector('#adminActivityList');
    const chartContainer = document.querySelector('#adminChartBars');

    try {
      const res = await DashboardService.getSummary();
      if (!res.success) return;

      const data = res.data;
      if (totalObatEl) totalObatEl.textContent = data.total_obat;
      if (totalKategoriEl) totalKategoriEl.textContent = data.total_kategori;
      if (totalEdukasiEl) totalEdukasiEl.textContent = data.total_edukasi;

      // Render Dynamic CSS Chart
      if (chartContainer && data.statistik_penambahan_obat) {
        const maxVal = Math.max(...data.statistik_penambahan_obat.map(s => s.total), 1);
        chartContainer.innerHTML = data.statistik_penambahan_obat.map(stat => {
          const heightPx = Math.max(20, Math.round((stat.total / maxVal) * 160));
          return `
            <div class="d-flex flex-column align-items-center flex-grow-1">
              <div style="height: ${heightPx}px; width: 30px; background: var(--ko-primary); border-radius: 4px 4px 0 0;" title="${stat.total} obat"></div>
              <span class="small text-secondary mt-2">${stat.bulan}</span>
            </div>`;
        }).join('');
      }

      // Render Dynamic Recent Activity
      if (activityContainer && data.aktivitas_terbaru) {
        if (data.aktivitas_terbaru.length === 0) {
          activityContainer.innerHTML = '<p class="text-secondary small">Belum ada aktivitas terbaru.</p>';
        } else {
          activityContainer.innerHTML = data.aktivitas_terbaru.map(act => `
            <div class="d-flex gap-3">
              <div class="stat-icon flex-shrink-0" style="width:36px; height:36px; font-size:1rem;"><i class="bi bi-clock-history"></i></div>
              <div>
                <div class="fw-semibold small">${act.judul}</div>
                <div class="text-secondary extra-small" style="font-size: 0.8rem;">${act.deskripsi}</div>
                <div class="text-muted extra-small" style="font-size: 0.75rem;">${act.waktu}</div>
              </div>
            </div>`).join('');
        }
      }
    } catch (err) {
      console.error('Gagal memuat dashboard admin', err);
    }
  }

  // 6. ADMIN KELOLA OBAT (admin-kelola-obat.html)
  static async initAdminKelolaObat() {
    const tableBody = document.querySelector('#adminMedicineTable tbody');
    const searchInput = document.querySelector('#searchAdminMedicine');
    const infoCount = document.querySelector('#adminMedicineCount');

    if (!tableBody) return;

    const render = async () => {
      tableBody.innerHTML = UIComponents.renderSkeletonTable(4, 4);
      try {
        const q = (searchInput?.value || '').trim();
        const res = await MedicineService.getAll({ search: q });
        if (!res.success || res.data.length === 0) {
          tableBody.innerHTML = '<tr><td colspan="4" class="text-center py-4 text-secondary">Belum ada data obat.</td></tr>';
          if (infoCount) infoCount.textContent = 'Menampilkan 0 obat';
          return;
        }

        tableBody.innerHTML = res.data.map(item => `
          <tr>
            <td>
              <div class="d-flex align-items-center gap-2">
                <img src="${item.gambar_obat || 'assets/logo.png'}" width="32" height="32" class="rounded border" style="object-fit:cover;" onerror="this.src='../assets/logo.png'">
                <div>
                  <div class="fw-semibold">${item.nama_obat}</div>
                  <div class="text-muted extra-small">${item.zat_aktif || ''}</div>
                </div>
              </div>
            </td>
            <td><span class="badge bg-light text-dark border">${item.nama_kategori || '-'}</span></td>
            <td><small class="text-secondary">${item.dosis_atau_kekuatan || '-'}</small></td>
            <td>
              <a href="../admin-tambah-obat.php?edit=${item.id}" class="text-primary me-3 text-decoration-none"><i class="bi bi-pencil"></i></a>
              <a href="#" onclick="AppController.deleteMedicine(${item.id}); return false;" class="text-danger text-decoration-none"><i class="bi bi-trash"></i></a>
            </td>
          </tr>
        `).join('');

        if (infoCount) infoCount.textContent = `Menampilkan 1 - ${res.data.length} dari ${res.total} obat`;
      } catch (err) {
        tableBody.innerHTML = '<tr><td colspan="4" class="text-center py-4 text-danger">Gagal memuat data obat.</td></tr>';
      }
    };

    searchInput?.addEventListener('input', () => render());
    render();
  }

  static async deleteMedicine(id) {
    if (confirm('Apakah Anda yakin ingin menghapus obat ini?')) {
      await MedicineService.delete(id);
      AppController.initAdminKelolaObat();
    }
  }

  // 7. ADMIN FORM OBAT (admin-tambah-obat.html)
  static async initAdminFormObat() {
    const form = document.querySelector('#formTambahObat');
    const categorySelect = document.querySelector('#kategoriObatSelect');
    if (!form) return;

    // Populate category dropdown dynamically from CategoryService
    if (categorySelect) {
      try {
        const catRes = await CategoryService.getAll();
        if (catRes.success) {
          categorySelect.innerHTML = '<option value="" selected disabled>Pilih kategori obat</option>' + 
            catRes.data.map(c => `<option value="${c.id}">${c.nama_kategori}</option>`).join('');
        }
      } catch (e) {
        console.warn('Gagal memuat kategori pada form obat', e);
      }
    }

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const payload = {
        nama_obat: form.querySelector('[name="nama_obat"]')?.value,
        kategori_id: form.querySelector('[name="kategori_id"]')?.value,
        zat_aktif: form.querySelector('[name="zat_aktif"]')?.value,
        dosis_atau_kekuatan: form.querySelector('[name="dosis_atau_kekuatan"]')?.value,
        gambar_obat: form.querySelector('[name="gambar_obat"]')?.value || 'assets/obat/paracetamol.png',
        deskripsi_singkat: form.querySelector('[name="deskripsi_singkat"]')?.value,
        manfaat_obat: form.querySelector('[name="manfaat_obat"]')?.value,
        aturan_pakai: form.querySelector('[name="aturan_pakai"]')?.value,
        efek_samping: form.querySelector('[name="efek_samping"]')?.value,
        peringatan_obat: form.querySelector('[name="peringatan_obat"]')?.value
      };

      try {
        const res = await MedicineService.create(payload);
        if (res.success) {
          alert('Obat berhasil disimpan!');
          window.location.href = 'admin-kelola-obat.html';
        }
      } catch (err) {
        alert('Gagal menyimpan obat. Coba lagi.');
      }
    });
  }

  // 8. ADMIN KELOLA KATEGORI (admin-kelola-kategori.html)
  static async initAdminKelolaKategori() {
    const tableBody = document.querySelector('#adminCategoryTable tbody');
    if (!tableBody) return;

    const render = async () => {
      tableBody.innerHTML = UIComponents.renderSkeletonTable(3, 3);
      try {
        const res = await CategoryService.getAll();
        if (!res.success || res.data.length === 0) {
          tableBody.innerHTML = '<tr><td colspan="3" class="text-center py-4 text-secondary">Belum ada kategori.</td></tr>';
          return;
        }

        tableBody.innerHTML = res.data.map(item => `
          <tr>
            <td class="fw-semibold">${item.nama_kategori}</td>
            <td><span class="badge bg-light text-dark border">${item.total_obat || 0} Obat</span></td>
            <td>
              <a href="#" onclick="AppController.deleteCategory(${item.id}); return false;" class="text-danger text-decoration-none"><i class="bi bi-trash"></i> Hapus</a>
            </td>
          </tr>
        `).join('');
      } catch (err) {
        tableBody.innerHTML = '<tr><td colspan="3" class="text-center py-4 text-danger">Gagal memuat kategori.</td></tr>';
      }
    };

    render();
  }

  static async deleteCategory(id) {
    if (confirm('Apakah Anda yakin ingin menghapus kategori ini?')) {
      await CategoryService.delete(id);
      AppController.initAdminKelolaKategori();
    }
  }

  // 9. ADMIN FORM KATEGORI (admin-tambah-kategori.html)
  static async initAdminFormKategori() {
    const form = document.querySelector('#formTambahKategori');
    if (!form) return;

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const nama = form.querySelector('[name="nama_kategori"]')?.value;
      if (!nama) return;

      try {
        const res = await CategoryService.create({ nama_kategori: nama });
        if (res.success) {
          alert('Kategori berhasil disimpan!');
          window.location.href = 'admin-kelola-kategori.html';
        }
      } catch (err) {
        alert('Gagal menyimpan kategori.');
      }
    });
  }

  // 10. ADMIN KELOLA EDUKASI (admin-kelola-edukasi.html)
  static async initAdminKelolaEdukasi() {
    const tableBody = document.querySelector('#adminEducationTable tbody');
    if (!tableBody) return;

    const render = async () => {
      tableBody.innerHTML = UIComponents.renderSkeletonTable(4, 3);
      try {
        const res = await EducationService.getAll();
        if (!res.success || res.data.length === 0) {
          tableBody.innerHTML = '<tr><td colspan="4" class="text-center py-4 text-secondary">Belum ada artikel edukasi.</td></tr>';
          return;
        }

        tableBody.innerHTML = res.data.map(item => `
          <tr>
            <td>
              <div class="fw-semibold">${item.judul_artikel}</div>
              <div class="text-muted extra-small">${item.deskripsi_singkat.substring(0, 50)}...</div>
            </td>
            <td><span class="badge bg-light text-teal border">${item.kategori_artikel}</span></td>
            <td><small class="text-secondary">${item.tanggal_publikasi}</small></td>
            <td>
              <a href="#" onclick="AppController.deleteEducation(${item.id}); return false;" class="text-danger text-decoration-none"><i class="bi bi-trash"></i> Hapus</a>
            </td>
          </tr>
        `).join('');
      } catch (err) {
        tableBody.innerHTML = '<tr><td colspan="4" class="text-center py-4 text-danger">Gagal memuat artikel edukasi.</td></tr>';
      }
    };

    render();
  }

  static async deleteEducation(id) {
    if (confirm('Apakah Anda yakin ingin menghapus artikel ini?')) {
      await EducationService.delete(id);
      AppController.initAdminKelolaEdukasi();
    }
  }

  // 11. ADMIN FORM EDUKASI (admin-tambah-edukasi.html)
  static async initAdminFormEdukasi() {
    const form = document.querySelector('#formTambahEdukasi');
    if (!form) return;

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const payload = {
        judul_artikel: form.querySelector('[name="judul_artikel"]')?.value,
        kategori_artikel: form.querySelector('[name="kategori_artikel"]')?.value || 'Edukasi Obat',
        gambar_thumbnail: form.querySelector('[name="gambar_thumbnail"]')?.value || 'assets/edukasi-hero.webp',
        deskripsi_singkat: form.querySelector('[name="deskripsi_singkat"]')?.value,
        isi_artikel: form.querySelector('[name="isi_artikel"]')?.value,
        waktu_baca: form.querySelector('[name="waktu_baca"]')?.value || '3m baca'
      };

      try {
        const res = await EducationService.create(payload);
        if (res.success) {
          alert('Artikel edukasi berhasil diterbitkan!');
          window.location.href = 'admin-kelola-edukasi.html';
        }
      } catch (err) {
        alert('Gagal menerbitkan artikel.');
      }
    });
  }
}

// Start application controller
AppController.init();
if (typeof window !== 'undefined') {
  window.AppController = AppController;
}
