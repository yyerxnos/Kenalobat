// UI Helpers & Reusable Component Renderers for KenalObat

class UIComponents {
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

  // Medicine Card UI Renderer with Fallback Image handling
  static renderMedicineCard(item) {
    const defaultPlaceholder = `<div class="medicine-placeholder d-flex flex-column align-items-center justify-content-center text-muted h-100" style="background:#f1f5f9;"><i class="bi bi-capsule fs-2 mb-1"></i><span class="small">Gambar belum tersedia</span></div>`;
    
    const visual = item.gambar_obat
      ? `<img src="${item.gambar_obat}" alt="Kemasan ${item.nama_obat}" loading="lazy" onerror="this.onerror=null; this.parentElement.innerHTML='${defaultPlaceholder.replace(/'/g, "\\'")}';">`
      : defaultPlaceholder;

    return `
      <article class="medicine-card h-100 d-flex flex-column">
        <div class="medicine-image" style="height: 160px; overflow: hidden; background: #f8fafc;">
          ${visual}
        </div>
        <div class="medicine-body p-3 d-flex flex-column flex-grow-1">
          <span class="medicine-category badge bg-light text-teal mb-2 align-self-start border" style="color: var(--ko-primary);">${item.nama_kategori || 'Umum'}</span>
          <h3 class="fs-5 fw-bold mb-1" style="color: var(--ko-navy);">${item.nama_obat}</h3>
          <p class="text-secondary small mb-3 flex-grow-1">${item.deskripsi_singkat || ''}</p>
          <a class="card-link mt-auto fw-semibold text-decoration-none" style="color: var(--ko-primary);" href="../../detail-obat.php?id=${item.id}">
            Lihat detail <i class="bi bi-arrow-right"></i>
          </a>
        </div>
      </article>`;
  }

  // Education Card UI Renderer
  static renderEducationCard(item) {
    const thumbnail = item.gambar_thumbnail || 'assets/edukasi-hero.webp';
    return `
      <article class="edu-card card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
        <img src="${thumbnail}" class="card-img-top" alt="${item.judul_artikel}" style="height: 180px; object-fit: cover;" onerror="this.src='assets/edukasi-hero.webp'">
        <div class="card-body p-4 d-flex flex-column">
          <div class="d-flex align-items-center gap-2 mb-2">
            <span class="badge bg-teal-subtle text-teal fw-medium px-2 py-1 small">${item.kategori_artikel || 'Edukasi'}</span>
            <small class="text-secondary">• ${item.waktu_baca || '3m baca'}</small>
          </div>
          <h4 class="card-title fs-5 fw-bold mb-2">${item.judul_artikel}</h4>
          <p class="card-text text-secondary small mb-3 flex-grow-1">${item.deskripsi_singkat}</p>
          <div class="d-flex align-items-center justify-content-between mt-auto pt-2 border-top">
            <small class="text-muted"><i class="bi bi-calendar3 me-1"></i>${item.tanggal_publikasi}</small>
            <a href="../../detail-edukasi.php?id=${item.id}" class="text-teal fw-semibold text-decoration-none small">Baca Selengkapnya &rarr;</a>
          </div>
        </div>
      </article>`;
  }
}

if (typeof window !== 'undefined') {
  window.UIComponents = UIComponents;
}
