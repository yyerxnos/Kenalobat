/**
 * Admin Inbox Controller
 * Mengelola list, detail, pencarian, filter, dan perubahan status masukan pengunjung.
 */
document.addEventListener('DOMContentLoaded', () => {
  const tableBody = document.getElementById('inbox-table-body');
  const filterJenis = document.getElementById('filter-jenis');
  const filterStatus = document.getElementById('filter-status');
  const searchInput = document.getElementById('search-input');
  const paginationInfo = document.getElementById('pagination-info');
  const paginationNav = document.getElementById('pagination-nav');

  const stats = {
    total: document.getElementById('stat-total'),
    baru: document.getElementById('stat-baru'),
    proses: document.getElementById('stat-proses'),
    selesai: document.getElementById('stat-selesai')
  };

  let state = {
    items: [],
    meta: { page: 1, limit: 10, total_pages: 0, total: 0 },
    filters: { q: '', jenis: '', status: '' }
  };

  const statusMap = {
    'Baru': 'status-baru',
    'Dibaca': 'status-dibaca',
    'Ditindaklanjuti': 'status-ditindaklanjuti',
    'Selesai': 'status-selesai',
    'Diarsipkan': 'status-diarsipkan'
  };

  async function loadData() {
    renderLoading();
    const result = await FeedbackService.getAll({
      page: state.meta.page,
      limit: state.meta.limit,
      ...state.filters
    });

    if (result.success) {
      state.items = result.data;
      state.meta = result.meta;
      renderTable();
      renderPagination();
      updateSummary();
    } else {
      renderError(result.error.message);
    }
  }

  function renderLoading() {
    tableBody.innerHTML = `
      <tr>
        <td colspan="7" class="text-center py-5 text-secondary">
          <div class="spinner-border spinner-border-sm text-teal mb-2" role="status"></div>
          <p class="mb-0 small">Memuat data masukan...</p>
        </td>
      </tr>
    `;
  }

  function renderError(message) {
    tableBody.innerHTML = `
      <tr>
        <td colspan="7" class="text-center py-5">
          <i class="bi bi-exclamation-circle text-danger fs-3 d-block mb-2"></i>
          <p class="text-danger fw-medium mb-1">Gagal memuat data</p>
          <p class="text-secondary small mb-3">${message}</p>
          <button class="btn btn-sm btn-outline-teal" onclick="location.reload()">Coba Lagi</button>
        </td>
      </tr>
    `;
  }

  function renderTable() {
    if (state.items.length === 0) {
      tableBody.innerHTML = `
        <tr>
          <td colspan="7" class="text-center py-5 text-secondary">
            <i class="bi bi-inbox fs-2 d-block mb-2 opacity-50"></i>
            <p class="mb-0">Tidak ada masukan yang ditemukan.</p>
          </td>
        </tr>
      `;
      return;
    }

    tableBody.innerHTML = state.items.map((item, index) => {
      const startNo = (state.meta.page - 1) * state.meta.limit + index + 1;
      const ringkasan = item.pesan.length > 60 ? item.pesan.substring(0, 60) + '...' : item.pesan;
      const statusClass = statusMap[item.status] || 'bg-light';
      
      return `
        <tr>
          <td>${startNo}</td>
          <td class="fw-semibold text-dark-navy">${item.nama ? escapeHtml(item.nama) : '<em>Anonim</em>'}</td>
          <td><span class="badge bg-light text-dark border">${item.jenis}</span></td>
          <td class="text-secondary" style="max-width: 300px;">${escapeHtml(ringkasan)}</td>
          <td class="small">${formatDate(item.created_at)}</td>
          <td><span class="badge-status ${statusClass}">${item.status}</span></td>
          <td>
            <button class="btn btn-sm btn-outline-primary" onclick="showDetail(${item.id})">
              <i class="bi bi-eye"></i>
            </button>
          </td>
        </tr>
      `;
    }).join('');
  }

  function renderPagination() {
    const { page, total_pages, total } = state.meta;
    paginationInfo.textContent = total > 0 
      ? `Menampilkan ${state.items.length} dari ${total} masukan`
      : 'Tidak ada masukan';

    if (total_pages <= 1) {
      paginationNav.innerHTML = '';
      return;
    }

    let html = '<ul class="pagination pagination-sm mb-0">';
    html += `<li class="page-item ${page === 1 ? 'disabled' : ''}">
      <button class="page-link" onclick="changePage(${page - 1})"><i class="bi bi-chevron-left"></i></button>
    </li>`;

    for (let i = 1; i <= total_pages; i++) {
      html += `<li class="page-item ${page === i ? 'active' : ''}">
        <button class="page-link" onclick="changePage(${i})">${i}</button>
      </li>`;
    }

    html += `<li class="page-item ${page === total_pages ? 'disabled' : ''}">
      <button class="page-link" onclick="changePage(${page + 1})"><i class="bi bi-chevron-right"></i></button>
    </li>`;
    html += '</ul>';
    paginationNav.innerHTML = html;
  }

  async function updateSummary() {
    // Di dunia nyata, ini dari Backend DashboardService.getSummary()
    // Karena kita BLOCKED, kita hitung dari current state jika data tersedia, 
    // atau biarkan DashboardService yang handle.
    const result = await DashboardService.getSummary();
    if (result.success && result.data.inbox) {
      stats.total.textContent = result.data.inbox.total || 0;
      stats.baru.textContent = result.data.inbox.baru || 0;
      stats.proses.textContent = result.data.inbox.proses || 0;
      stats.selesai.textContent = result.data.inbox.selesai || 0;
    }
  }

  window.changePage = (p) => {
    state.meta.page = p;
    loadData();
  };

  window.showDetail = async (id) => {
    const detailBody = document.getElementById('detail-body');
    const detailFooter = document.getElementById('detail-footer');
    detailBody.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-teal"></div></div>';
    detailFooter.innerHTML = '';

    const modal = new bootstrap.Modal(document.getElementById('modalDetail'));
    modal.show();

    const result = await FeedbackService.getById(id);
    if (!result.success) {
      detailBody.innerHTML = `<div class="alert alert-danger">${result.error.message}</div>`;
      return;
    }

    const item = result.data;
    detailBody.innerHTML = `
      <div class="row g-3">
        <div class="col-md-6">
          <label class="small text-secondary mb-1">Pengirim</label>
          <div class="fw-bold">${escapeHtml(item.nama || 'Anonim')}</div>
        </div>
        <div class="col-md-6">
          <label class="small text-secondary mb-1">Email</label>
          <div>${item.email ? escapeHtml(item.email) : '<span class="text-muted small">Tidak tersedia</span>'}</div>
        </div>
        <div class="col-md-6">
          <label class="small text-secondary mb-1">Jenis Masukan</label>
          <div><span class="badge bg-light text-dark border">${item.jenis}</span></div>
        </div>
        <div class="col-md-6">
          <label class="small text-secondary mb-1">Tanggal</label>
          <div>${formatDate(item.created_at, true)}</div>
        </div>
        <div class="col-12 mt-4">
          <label class="small text-secondary mb-2">Pesan Lengkap</label>
          <div class="p-3 bg-light rounded-3 border" style="white-space: pre-wrap; min-height: 100px;">${escapeHtml(item.pesan)}</div>
        </div>
        <div class="col-12 mt-3 d-flex align-items-center gap-2">
          <label class="small text-secondary mb-0">Status Saat Ini:</label>
          <span class="badge-status ${statusMap[item.status] || 'bg-light'}">${item.status}</span>
        </div>
      </div>
    `;

    detailFooter.innerHTML = `
      <div class="dropdown me-auto">
        <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
          Ubah Status
        </button>
        <ul class="dropdown-menu">
          <li><button class="dropdown-item" onclick="updateStatus(${item.id}, 'Baru')">Baru</button></li>
          <li><button class="dropdown-item" onclick="updateStatus(${item.id}, 'Dibaca')">Dibaca</button></li>
          <li><button class="dropdown-item" onclick="updateStatus(${item.id}, 'Ditindaklanjuti')">Ditindaklanjuti</button></li>
          <li><button class="dropdown-item" onclick="updateStatus(${item.id}, 'Selesai')">Selesai</button></li>
        </ul>
      </div>
      <button class="btn btn-outline-danger" onclick="archiveMessage(${item.id})">
        <i class="bi bi-archive me-1"></i>Arsipkan
      </button>
    `;
  };

  window.updateStatus = async (id, status) => {
    const result = await FeedbackService.updateStatus(id, status);
    if (result.success) {
      bootstrap.Modal.getInstance(document.getElementById('modalDetail')).hide();
      loadData();
    } else {
      alert('Gagal mengubah status: ' + result.error.message);
    }
  };

  window.archiveMessage = async (id) => {
    if (!confirm('Arsipkan pesan ini? Pesan akan disembunyikan dari inbox utama.')) return;
    const result = await FeedbackService.archive(id);
    if (result.success) {
      bootstrap.Modal.getInstance(document.getElementById('modalDetail')).hide();
      loadData();
    } else {
      alert('Gagal mengarsipkan: ' + result.error.message);
    }
  };

  // Helper
  function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
  }

  function formatDate(dateStr, includeTime = false) {
    if (!dateStr) return '-';
    const date = new Date(dateStr);
    const options = { year: 'numeric', month: 'short', day: 'numeric' };
    if (includeTime) {
      options.hour = '2-digit';
      options.minute = '2-digit';
    }
    return date.toLocaleDateString('id-ID', options);
  }

  // Event Listeners
  filterJenis.addEventListener('change', (e) => {
    state.filters.jenis = e.target.value;
    state.meta.page = 1;
    loadData();
  });

  filterStatus.addEventListener('change', (e) => {
    state.filters.status = e.target.value;
    state.meta.page = 1;
    loadData();
  });

  let searchTimer;
  searchInput.addEventListener('input', (e) => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => {
      state.filters.q = e.target.value;
      state.meta.page = 1;
      loadData();
    }, 500);
  });

  // Initial load
  loadData();
});
