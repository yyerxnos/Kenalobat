// Service data KenalObat Frontend.
// Semua baca/tulis melalui DataRepository (REST API). Tidak ada mock, tidak ada localStorage.
// Endpoint mengikuti kontrak Backend di PLAN-FE-B5-PUBLIC-DATA-EA3D5D.

const KO_API_ROOT = (() => {
  if (typeof CONFIG !== 'undefined' && CONFIG && typeof CONFIG.API_BASE_URL === 'string') {
    return CONFIG.API_BASE_URL.replace(/\/+$/, '');
  }
  return '/api';
})();

// URL gambar publik: pakai field dari API bila ada, jika kosong gunakan endpoint gambar Backend.
function koImageUrl(relativeField, jenis, id) {
  const value = typeof relativeField === 'string' ? relativeField.trim() : '';
  if (value !== '') return value;
  if (id === undefined || id === null || id === '') return '';
  return `${KO_API_ROOT}/gambar/${jenis}/${encodeURIComponent(id)}`;
}

// -------------------------------------------------------------
// Medicine Service
// -------------------------------------------------------------
class MedicineService {
  // params: { search, category (slug), page, limit, featured }
  static async getAll(params = {}) {
    const query = {};
    if (params.search) query.q = params.search;
    if (params.category && params.category !== 'all') query.kategori = params.category;
    if (params.page) query.page = params.page;
    if (params.limit) query.limit = params.limit;
    if (params.featured) query.featured = 1;

    const result = await DataRepository.list('/obat', { query });
    if (!result.success) return result;
    return {
      ...result,
      data: result.data.map(item => ({
        ...item,
        gambar_obat: koImageUrl(item.gambar_obat, 'obat', item.id)
      }))
    };
  }

  static async getById(id) {
    const result = await DataRepository.item(`/obat/${encodeURIComponent(id)}`);
    if (!result.success) return result;
    return {
      ...result,
      data: { ...result.data, gambar_obat: koImageUrl(result.data.gambar_obat, 'obat', result.data.id) }
    };
  }

  static async create(payload) {
    return DataRepository.request('/obat', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    }).then(body => ({ success: true, data: body.data })).catch(err => DataRepository.failure(err));
  }

  static async update(id, payload) {
    return DataRepository.request(`/obat/${encodeURIComponent(id)}`, {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    }).then(body => ({ success: true, data: body.data })).catch(err => DataRepository.failure(err));
  }

  static async delete(id) {
    return DataRepository.request(`/obat/${encodeURIComponent(id)}`, { method: 'DELETE' })
      .then(() => ({ success: true }))
      .catch(err => DataRepository.failure(err));
  }
}

// -------------------------------------------------------------
// Category Service
// -------------------------------------------------------------
class CategoryService {
  static async getAll() {
    const result = await DataRepository.list('/kategori', { requireMeta: false });
    if (!result.success) return result;
    // Halaman publik hanya memakai id, nama_kategori, slug. Jumlah obat tidak ditampilkan.
    return {
      ...result,
      data: result.data.map(item => ({
        id: item.id,
        nama_kategori: item.nama_kategori,
        slug: item.slug || String(item.nama_kategori || '').toLowerCase().replace(/\s+/g, '-')
      }))
    };
  }

  static async create(payload) {
    return DataRepository.request('/kategori', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    }).then(body => ({ success: true, data: body.data })).catch(err => DataRepository.failure(err));
  }

  static async delete(id) {
    return DataRepository.request(`/kategori/${encodeURIComponent(id)}`, { method: 'DELETE' })
      .then(() => ({ success: true }))
      .catch(err => DataRepository.failure(err));
  }
}

// -------------------------------------------------------------
// Education Service
// -------------------------------------------------------------
class EducationService {
  static async getAll(params = {}) {
    const query = {};
    if (params.search) query.q = params.search;
    if (params.page) query.page = params.page;
    if (params.limit) query.limit = params.limit;

    const result = await DataRepository.list('/edukasi', { query });
    if (!result.success) return result;
    // Hanya artikel berstatus publikasi terbit yang boleh tampil.
    const published = result.data.filter(item => !item.status_publikasi || item.status_publikasi === 'published');
    return {
      ...result,
      data: published.map(item => ({
        ...item,
        gambar_thumbnail: koImageUrl(item.gambar_thumbnail, 'edukasi', item.id)
      }))
    };
  }

  static async getById(id) {
    const result = await DataRepository.item(`/edukasi/${encodeURIComponent(id)}`);
    if (!result.success) return result;
    if (result.data.status_publikasi && result.data.status_publikasi !== 'published') {
      return { success: false, data: null, meta: null, error: { kind: 'notfound', message: 'Data tidak ditemukan.' } };
    }
    return {
      ...result,
      data: { ...result.data, gambar_thumbnail: koImageUrl(result.data.gambar_thumbnail, 'edukasi', result.data.id) }
    };
  }

  static async create(payload) {
    return DataRepository.request('/edukasi', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    }).then(body => ({ success: true, data: body.data })).catch(err => DataRepository.failure(err));
  }

  static async delete(id) {
    return DataRepository.request(`/edukasi/${encodeURIComponent(id)}`, { method: 'DELETE' })
      .then(() => ({ success: true }))
      .catch(err => DataRepository.failure(err));
  }
}

// -------------------------------------------------------------
// Dashboard Service (dipakai halaman admin berbasis JS, bukan halaman publik)
// -------------------------------------------------------------
class DashboardService {
  static async getSummary() {
    return DataRepository.item('/dashboard/summary');
  }
}

if (typeof window !== 'undefined') {
  window.MedicineService = MedicineService;
  window.CategoryService = CategoryService;
  window.EducationService = EducationService;
  window.DashboardService = DashboardService;
}
